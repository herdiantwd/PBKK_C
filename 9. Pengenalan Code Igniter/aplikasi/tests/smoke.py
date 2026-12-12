"""Tes HTTP dengan database sementara; tidak mengubah data toko lokal."""
import argparse
from contextlib import closing
import http.cookiejar
import os
from pathlib import Path
import re
import socket
import sqlite3
import subprocess
import tempfile
import time
import urllib.error
import urllib.parse
import urllib.request

ROOT = Path(__file__).resolve().parents[1]


class Client:
    def __init__(self, base):
        self.base = base
        self.http = urllib.request.build_opener(
            urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))

    def request(self, path, data=None):
        payload = None if data is None else urllib.parse.urlencode(data).encode()
        try:
            response = self.http.open(self.base + path, payload, timeout=10)
        except urllib.error.HTTPError as error:
            response = error
        return response.code, response.read().decode(), response.url

    def form(self, path, fields, source=None):
        _, page, _ = self.request(source or '/keranjang')
        token = re.search(r'name="csrf_test_name" value="([^"]+)"', page)
        assert token, 'Token CSRF tidak ditemukan'
        return self.request(path, dict(fields, csrf_test_name=token[1]))


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument('--php', default='php')
    parser.add_argument('--ini', default=str(ROOT / 'writable/runtime/php.ini'))
    args = parser.parse_args()
    php = [args.php, '-d', 'variables_order=EGPCS']
    if Path(args.ini).is_file():
        php += ['-c', args.ini]
    with tempfile.TemporaryDirectory(prefix='store-test-', dir=ROOT / 'writable') as tmp:
        database = Path(tmp) / 'test.sqlite'
        with socket.socket() as sock:
            sock.bind(('127.0.0.1', 0))
            port = sock.getsockname()[1]
        base = f'http://127.0.0.1:{port}'
        env = dict(os.environ, CI_ENVIRONMENT='development')
        env['database.default.database'] = str(database)
        env['app.baseURL'] = base + '/'
        env['STORE_TEST_BASEURL'] = base + '/'
        # Windows PHP dapat menormalkan nama environment bertitik. Tetapkan
        # baseURL eksplisit sebelum DotEnv agar redirect tetap di server tes.
        router = Path(tmp) / 'router.php'
        rewrite = (ROOT / 'vendor/codeigniter4/framework/system/rewrite.php').as_posix()
        router.write_text("<?php $_ENV['app.baseURL'] = getenv('STORE_TEST_BASEURL'); "
                          + "require '" + rewrite + "';", encoding='utf-8')
        for command in [['migrate'], ['db:seed', 'ProductSeeder']]:
            subprocess.run(php + ['spark'] + command, cwd=ROOT, env=env, check=True,
                           stdout=subprocess.DEVNULL)
        with open(Path(tmp) / 'server.log', 'w') as log:
            server = subprocess.Popen(php + ['-S', f'127.0.0.1:{port}', '-t', 'public',
                str(router)], cwd=ROOT, env=env,
                stdout=log, stderr=log, creationflags=getattr(subprocess, 'CREATE_NO_WINDOW', 0))
            try:
                client = Client(base)
                for _ in range(50):
                    try:
                        status, page, _ = client.request('/')
                        break
                    except urllib.error.URLError:
                        time.sleep(.1)
                else:
                    raise RuntimeError('Server pengujian tidak tersedia')
                assert status == 200 and page.count('class="product-card"') == 8
                assert client.request('/?q=K68')[1].count('class="product-card"') == 1
                assert client.request('/?kategori=Elektronik')[1].count('class="product-card"') == 2
                assert 'Belum menemukan' in client.request('/?q=tidak-ada')[1]
                sorted_page = client.request('/?urut=termurah')[1]
                assert sorted_page.index('Pen Set Monochrome</a>') < sorted_page.index('Keyboard Mekanikal K68</a>')
                escaped = client.request('/?q=' + urllib.parse.quote('<script>alert(1)</script>'))[1]
                assert '<script>alert(1)</script>' not in escaped and '&lt;script&gt;' in escaped
                assert client.request('/produk/9999')[0] == 404
                assert 'Keranjangmu kosong' in client.request('/checkout')[1]
                assert client.request('/keranjang/tambah/1', {'quantity': '1'})[0] == 403
                for quantity in ['0', '-1', '1.5', '100', '999']:
                    assert 'Jumlah harus' in client.form('/keranjang/tambah/1', {'quantity': quantity}, '/produk/1')[1]
                assert 'Jumlah harus' in client.form('/keranjang/tambah/8', {'quantity': '1'}, '/produk/1')[1]
                client.form('/keranjang/tambah/3', {'quantity': '1'}, '/produk/3')
                assert 'Rp74.000' in client.request('/keranjang')[1]  # 59.000 + 15.000
                client.form('/keranjang/ubah/3', {'quantity': '2'})
                assert 'Rp133.000' in client.request('/keranjang')[1]
                client.form('/keranjang/hapus/3', {})
                assert 'Keranjangmu kosong' in client.request('/keranjang')[1]
                client.form('/keranjang/tambah/1', {'quantity': '2'}, '/produk/1')
                _, checkout, _ = client.request('/checkout')
                nonce = re.search(r'name="checkout_token" value="([^"]+)"', checkout)[1]
                fields = dict(customer_name='Pembeli Contoh', email='contoh@example.test',
                              phone='081234567890', address='Jalan Kampus Nomor 9, Surabaya',
                              checkout_token=nonce, total='1', price='1')
                invalid = client.form('/checkout', dict(fields, email='email-salah'), '/checkout')
                assert 'Periksa kembali data penerima' in invalid[1]
                _, receipt, receipt_url = client.form('/checkout', fields, '/checkout')
                assert 'Pesananmu sudah tercatat' in receipt and 'Rp918.000' in receipt, (receipt_url, re.sub('<[^>]+>', ' ', receipt)[-4500:])
                assert Client(base).request(urllib.parse.urlparse(receipt_url).path)[0] == 404
                assert 'Keranjangmu kosong' in client.request('/keranjang')[1]
                with closing(sqlite3.connect(database)) as db:
                    assert db.execute('SELECT stock FROM products WHERE id=1').fetchone()[0] == 16
                    assert db.execute('SELECT total, shipping FROM orders').fetchone() == (918000, 0)
                    assert db.execute('SELECT quantity FROM order_items').fetchone()[0] == 2
                # Kirim ulang checkout lama dengan CSRF baru: tidak membuat pesanan kedua.
                client.form('/checkout', fields, '/produk/1')
                with closing(sqlite3.connect(database)) as db:
                    assert db.execute('SELECT count(*) FROM orders').fetchone()[0] == 1
                # Stok produk kedua berubah setelah keranjang dibuat; perubahan produk pertama di-rollback.
                client.form('/keranjang/tambah/1', {'quantity': '1'}, '/produk/1')
                client.form('/keranjang/tambah/2', {'quantity': '1'}, '/produk/2')
                with closing(sqlite3.connect(database)) as db:
                    db.execute('UPDATE products SET stock=0 WHERE id=2')
                    db.commit()
                _, checkout, _ = client.request('/checkout')
                fields['checkout_token'] = re.search(r'name="checkout_token" value="([^"]+)"', checkout)[1]
                assert 'Stok berubah' in client.form('/checkout', fields, '/checkout')[1]
                with closing(sqlite3.connect(database)) as db:
                    assert db.execute('SELECT stock FROM products WHERE id=1').fetchone()[0] == 16
                    assert db.execute('SELECT count(*) FROM orders').fetchone()[0] == 1
                print('PASS: katalog, filter, urutan, XSS, 404, CSRF, jumlah, stok habis, keranjang,')
                print('ongkir, validasi, checkout, harga server, isolasi sesi, replay, dan rollback stok.')
            finally:
                server.terminate()
                server.wait(timeout=10)


if __name__ == '__main__':
    main()
