"""Tes integrasi autentikasi memakai server dan SQLite sementara, tanpa dependency Python."""
import argparse
from contextlib import closing
import http.cookiejar
import os
from pathlib import Path
import re
import secrets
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
        self.cookies = http.cookiejar.CookieJar()
        self.http = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(self.cookies))

    def request(self, path, fields=None):
        payload = None if fields is None else urllib.parse.urlencode(fields).encode()
        try:
            response = self.http.open(self.base + path, payload, timeout=15)
        except urllib.error.HTTPError as error:
            response = error
        return response.code, response.read().decode(), response.url, response.headers

    def post(self, path, fields, source='/login'):
        page = self.request(source)[1]
        token = re.search(r'name="csrf_test_name" value="([^"]+)"', page)
        assert token, 'Token CSRF tidak tersedia'
        return self.request(path, dict(fields, csrf_test_name=token[1]))

    def session_id(self):
        return next((c.value for c in self.cookies if c.name == 'shopease_crud_session'), None)


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument('--php', default='php')
    parser.add_argument('--ini', default=str(ROOT / 'writable/runtime/php.ini'))
    args = parser.parse_args()
    php = [args.php]
    if Path(args.ini).is_file():
        php += ['-c', str(Path(args.ini).resolve())]
    with tempfile.TemporaryDirectory(prefix='auth-test-', dir=ROOT / 'writable') as tmp:
        database = Path(tmp) / 'test.sqlite'
        with socket.socket() as sock:
            sock.bind(('127.0.0.1', 0))
            port = sock.getsockname()[1]
        base = f'http://127.0.0.1:{port}'
        password = 'Demo-' + secrets.token_hex(10)
        env = dict(os.environ, CI_ENVIRONMENT='development', SHOPEASE_TEST_DATABASE=str(database),
                   SHOPEASE_TEST_BASEURL=base + '/', SHOPEASE_TEST_PASSWORD=password)
        bootstrap = """<?php
$_ENV['database.default.DBDriver'] = 'SQLite3';
$_ENV['database.default.database'] = getenv('SHOPEASE_TEST_DATABASE');
$_ENV['app.baseURL'] = getenv('SHOPEASE_TEST_BASEURL');
$_ENV['shopease.demoPassword'] = getenv('SHOPEASE_TEST_PASSWORD');
"""
        runner = Path(tmp) / 'runner.php'
        runner.write_text(bootstrap + "require '" + (ROOT / 'spark').as_posix() + "';", encoding='utf-8')
        router = Path(tmp) / 'router.php'
        router.write_text(bootstrap + "return require '" + (ROOT / 'vendor/codeigniter4/framework/system/rewrite.php').as_posix() + "';", encoding='utf-8')
        for command in [['migrate'], ['db:seed', 'DemoUserSeeder'], ['db:seed', 'EmployeeSeeder']]:
            result = subprocess.run(php + [str(runner)] + command, cwd=ROOT, env=env, capture_output=True, text=True)
            if result.returncode:
                raise RuntimeError(result.stdout + result.stderr)
        with open(Path(tmp) / 'server.log', 'w') as log:
            server = subprocess.Popen(php + ['-S', f'127.0.0.1:{port}', '-t', 'public', str(router)],
                                      cwd=ROOT, env=env, stdout=log, stderr=log,
                                      creationflags=getattr(subprocess, 'CREATE_NO_WINDOW', 0))
            try:
                client = Client(base)
                for _ in range(50):
                    try:
                        status, page, _, _ = client.request('/login')
                        break
                    except urllib.error.URLError:
                        time.sleep(.1)
                else:
                    raise RuntimeError('Server tes tidak tersedia')
                assert status == 200 and 'Masuk ke akun' in page
                assert 'text/css' in client.request('/assets/style.css')[3].get('Content-Type', '')
                assert len(client.request('/assets/app.js')[1]) > 100
                assert client.request('/register')[0] == 200
                assert client.request('/akun')[2].endswith('/login')
                assert client.request('/admin')[2].endswith('/login')
                assert client.request('/login', {'email': 'a@b.test', 'password': 'password'})[0] == 403
                fields = dict(name='Pembeli Contoh', email='  PEMBELI@EXAMPLE.TEST  ',
                              password=password, password_confirmation=password,
                              role='admin', is_active='0', id='99')
                result = client.post('/register', dict(fields, email='bukan-email', password='abc', password_confirmation='beda'), '/register')
                assert 'Format email belum benar' in result[1] and 'Kata sandi minimal' in result[1]
                assert f'value="{password}"' not in result[1]
                assert 'Konfirmasi kata sandi tidak sama' in result[1]
                result = client.post('/register', fields, '/register')
                assert result[2].endswith('/login') and 'Akun berhasil dibuat' in result[1], result[1][:1000]
                with closing(sqlite3.connect(database)) as db:
                    user = db.execute('SELECT id,name,email,password_hash,role,is_active,created_at,updated_at FROM users WHERE email=?', ('pembeli@example.test',)).fetchone()
                    assert user and user[3] != password and user[3].startswith('$2y$')
                    assert user[4:6] == ('customer', 1) and user[6] and user[7]
                    count = db.execute('SELECT count(*) FROM users').fetchone()[0]
                assert 'Email sudah digunakan' in client.post('/register', fields, '/register')[1]
                with closing(sqlite3.connect(database)) as db:
                    assert db.execute('SELECT count(*) FROM users').fetchone()[0] == count
                wrong = client.post('/login', {'email': 'pembeli@example.test', 'password': 'wrong'})[1]
                unknown = client.post('/login', {'email': 'unknown@example.test', 'password': 'wrong'})[1]
                generic = 'Email atau kata sandi tidak sesuai, atau akun tidak aktif.'
                assert generic in wrong and generic in unknown
                session_before = client.session_id()
                result = client.post('/login', {'email': 'PEMBELI@EXAMPLE.TEST', 'password': password})
                assert result[2].endswith('/akun') and 'Pembeli Contoh' in result[1]
                assert client.session_id() != session_before
                assert result[3].get('Cache-Control') == 'no-store, private'
                assert 'password_hash' not in result[1] and password not in result[1]
                assert client.request('/login')[2].endswith('/akun')
                assert client.request('/admin')[0] == 403
                assert client.request('/operator')[0] == 403
                assert client.request('/logout')[0] == 404
                client.post('/logout', {}, '/akun')
                assert client.request('/akun')[2].endswith('/login')
                for role, allowed, forbidden in [('admin', '/admin', '/operator'), ('operator', '/operator', '/admin')]:
                    account = Client(base)
                    assert account.post('/login', {'email': role + '@shopease.test', 'password': password})[2].endswith('/akun')
                    assert account.request(allowed)[0] == 200
                    assert account.request(forbidden)[0] == 403
                admin = Client(base)
                admin.post('/login', {'email':'admin@shopease.test', 'password':password})
                assert 'Data karyawan' in admin.request('/admin/karyawan')[1]
                assert client.request('/admin/karyawan')[2].endswith('/login')
                operator = Client(base)
                operator.post('/login', {'email':'operator@shopease.test', 'password':password})
                assert operator.request('/admin/karyawan')[0] == 403
                employee = dict(employee_code=' se-004 ', name='Bima Santoso', email=' BIMA@EXAMPLE.TEST ', position='Administrasi', phone='081234567890', status='active', id='888', created_at='2000-01-01 00:00:00')
                assert operator.post('/admin/karyawan',employee, '/akun')[0] == 403
                assert admin.request('/admin/karyawan',employee)[0] == 403  # CSRF tidak disertakan
                invalid = admin.post('/admin/karyawan',dict(employee, name='A',email='salah',status='hacked'), '/admin/karyawan/tambah')
                assert 'Nama minimal' in invalid[1] and 'Format email' in invalid[1] and 'Status karyawan tidak valid' in invalid[1]
                created = admin.post('/admin/karyawan', employee, '/admin/karyawan/tambah')
                assert 'Karyawan berhasil ditambahkan' in created[1], created[1][:1000]
                path = urllib.parse.urlparse(created[2]).path
                employee_id = int(path.rsplit('/',1)[-1])
                with closing(sqlite3.connect(database)) as db:
                    row=db.execute('SELECT employee_code,email,name,created_at FROM employees WHERE id=?',(employee_id,)).fetchone()
                    assert row[:3] == ('SE-004','bima@example.test','Bima Santoso')
                    assert row[3] != employee['created_at'] and employee_id != 888
                duplicate = admin.post('/admin/karyawan',employee, '/admin/karyawan/tambah')
                assert 'Kode karyawan sudah digunakan' in duplicate[1] and 'Email karyawan sudah digunakan' in duplicate[1]
                edited=dict(employee,name='Bima Setiawan',status='inactive',id='999')
                changed=admin.post(path+'/ubah',edited,path+'/ubah')
                assert 'Data karyawan berhasil diperbarui' in changed[1] and 'Bima Setiawan' in changed[1],changed[1][:2000]
                assert admin.request('/admin/karyawan/999999')[0] == 404
                assert admin.request('/admin/karyawan/999999/ubah')[0] == 404
                assert admin.post('/admin/karyawan/999999/hapus',{},'/akun')[0] == 404
                collision=admin.post(path+'/ubah',dict(edited,employee_code='SE-001'),path+'/ubah')
                assert 'Kode karyawan sudah digunakan' in collision[1]
                assert admin.request(path+'/hapus')[0] == 200
                with closing(sqlite3.connect(database)) as db:
                    assert db.execute('SELECT name,status FROM employees WHERE id=?',(employee_id,)).fetchone() == ('Bima Setiawan','inactive')
                assert operator.post(path+'/hapus',{},'/akun')[0] == 403
                deleted=admin.post(path+'/hapus',{},path+'/hapus')
                assert 'Data karyawan berhasil dihapus' in deleted[1]
                assert admin.request(path)[0] == 404
                with closing(sqlite3.connect(database)) as db:
                    assert db.execute('SELECT count(*) FROM employees').fetchone()[0] == 3
                # Escaping data karyawan dan keadaan daftar kosong.
                markup=dict(employee,employee_code='SE-005',email='markup@example.test',name='<script>alert(1)</script>')
                safe=admin.post('/admin/karyawan',markup,'/admin/karyawan/tambah')
                assert '&lt;script&gt;' in safe[1] and '<script>alert(1)</script>' not in safe[1]
                with closing(sqlite3.connect(database)) as db:
                    db.execute('DELETE FROM employees');db.commit()
                assert 'Belum ada data karyawan' in admin.request('/admin/karyawan')[1]
                print('PASS CRUD: create/read/update/delete, validasi, kode/email unik, ID route, timestamps,')
                print('konfirmasi GET tanpa mutasi, 404, data kosong, escaping, CSRF, dan otorisasi admin.')
                # Penonaktifan langsung berlaku pada login maupun sesi yang sudah aktif.
                client.post('/login', {'email': 'pembeli@example.test', 'password': password})
                with closing(sqlite3.connect(database)) as db:
                    db.execute('UPDATE users SET is_active=0 WHERE id=?', (user[0],)); db.commit()
                assert client.request('/akun')[2].endswith('/login')
                assert generic in client.post('/login', {'email': 'pembeli@example.test', 'password': password})[1]
                # Nama yang berisi markup tetap ditampilkan sebagai teks.
                xss = dict(fields, name='<script>alert(1)</script>', email='safe@example.test')
                client.post('/register', xss, '/register')
                result = client.post('/login', {'email': 'safe@example.test', 'password': password})
                assert '&lt;script&gt;' in result[1] and '<script>alert(1)</script>' not in result[1]
                print('PASS: registrasi, normalisasi/keunikan email, validasi, hashing, role injection,')
                print('login generik, regenerasi sesi, logout, filter role, akun nonaktif, CSRF, XSS, no-store.')
            finally:
                server.terminate(); server.wait(timeout=10)


if __name__ == '__main__':
    main()
