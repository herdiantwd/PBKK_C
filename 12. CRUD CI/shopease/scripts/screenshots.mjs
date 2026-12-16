// Node.js 22+ dan Chrome. Jalankan setelah server lokal aktif.
// Screenshot desktop CRUD. Gunakan akun administrator dan database demonstrasi.
import { spawn } from 'node:child_process';
import { mkdir, mkdtemp, readFile, writeFile, rm } from 'node:fs/promises';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import assert from 'node:assert/strict';
import { randomBytes } from 'node:crypto';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const base = process.env.STORE_URL || 'http://127.0.0.1:8092';
const chrome = process.argv[2] || 'C:/Program Files/Google/Chrome/Application/chrome.exe';
const profile = await mkdtemp(resolve(root, 'writable/chrome-'));
const browser = spawn(chrome, ['--headless=new', '--no-first-run', '--no-default-browser-check',
  '--disable-extensions', '--remote-debugging-port=0', `--user-data-dir=${profile}`, 'about:blank'],
  { windowsHide: true, stdio: 'ignore' });
const pause = ms => new Promise(r => setTimeout(r, ms));
let socket;
try {
  let port;
  for (let i = 0; i < 100; i++) {
    try { port = (await readFile(resolve(profile, 'DevToolsActivePort'), 'utf8')).split('\n')[0]; break; }
    catch { await pause(100); }
  }
  assert(port, 'Chrome tidak dapat dijalankan');
  const targets = await (await fetch(`http://127.0.0.1:${port}/json/list`)).json();
  socket = new WebSocket(targets.find(t => t.type === 'page').webSocketDebuggerUrl);
  await new Promise((ok, no) => { socket.onopen = ok; socket.onerror = no; });
  let id = 0;
  const pending = new Map();
  const errors = [];
  socket.onmessage = event => {
    const message = JSON.parse(event.data);
    if (message.method === 'Runtime.exceptionThrown') errors.push(message.params.exceptionDetails.text);
    if (pending.has(message.id)) {
      const { ok, no, timer } = pending.get(message.id);
      clearTimeout(timer); pending.delete(message.id);
      if (message.error) no(new Error(JSON.stringify(message.error))); else ok(message.result);
    }
  };
  function call(method, params = {}) {
    const key = ++id;
    return new Promise((ok, no) => {
      const timer = setTimeout(() => { pending.delete(key); no(new Error(`Timeout: ${method}`)); }, 15000);
      pending.set(key, { ok, no, timer });
      socket.send(JSON.stringify({ id: key, method, params }));
    });
  }
  async function evaluate(expression) {
    const response = await call('Runtime.evaluate', { expression, awaitPromise: true, returnByValue: true });
    if (response.exceptionDetails) throw new Error(JSON.stringify(response.exceptionDetails));
    return response.result.value;
  }
  async function ready(path) {
    for (let i = 0; i < 80; i++) {
      try {
        if (await evaluate(`location.pathname === ${JSON.stringify(path)} && document.readyState === 'complete' && !!document.querySelector('footer')`)) {
          await evaluate(`Promise.all([...document.images].map(i => { i.loading = 'eager'; return i.decode().catch(() => {}); }))`);
          return;
        }
      } catch { /* execution context sedang berpindah */ }
      await pause(100);
    }
    throw new Error(`Halaman belum siap: ${path}`);
  }
  async function go(path) {
    await call('Page.navigate', { url: base + path });
    await ready(path);
  }
  async function viewport(width, height, mobile = false) {
    await call('Emulation.setDeviceMetricsOverride', { width, height, deviceScaleFactor: 1, mobile });
  }
  async function shot(name) {
    assert(await evaluate("getComputedStyle(document.body).fontFamily.includes('Segoe')"), `${name}: stylesheet tidak termuat`);
    assert(await evaluate('[...document.images].every(i => i.naturalWidth > 0)'), `${name}: gambar tidak termuat`);
    assert(await evaluate('document.documentElement.scrollWidth <= innerWidth'), `${name}: halaman melebar`);
    const { cssContentSize } = await call('Page.getLayoutMetrics');
    const { data } = await call('Page.captureScreenshot', { format: 'png', captureBeyondViewport: true,
      clip: { x: 0, y: 0, width: cssContentSize.width, height: cssContentSize.height, scale: 1 } });
    await writeFile(resolve(root, '../screenshots', name + '.png'), Buffer.from(data, 'base64'));
    console.log(`${name}: ${cssContentSize.width} x ${cssContentSize.height}`);
  }
  await call('Page.enable'); await call('Runtime.enable');
  await mkdir(resolve(root, '../screenshots'), { recursive: true });
  const password = process.env.SHOPEASE_SCREENSHOT_PASSWORD;
  assert(password, 'Isi environment SHOPEASE_SCREENSHOT_PASSWORD dengan password admin demonstrasi.');
  async function fill(values) {
    await evaluate(`Object.entries(${JSON.stringify(values)}).forEach(([name,value]) => document.getElementById(name).value=value)`);
  }
  async function until(expression) {
    for(let i=0;i<100;i++) {
      try { if(await evaluate(expression)) return; } catch {}
      await pause(100);
    }
    throw new Error('Kondisi halaman tidak terpenuhi: '+expression);
  }
  await viewport(1440,1000); await go('/login');
  await fill({email:process.env.SHOPEASE_SCREENSHOT_EMAIL || 'admin@shopease.test',password});
  await evaluate("document.querySelector('.account-form').requestSubmit()");await ready('/akun');
  await go('/admin/karyawan');await shot('karyawan-daftar');
  await go('/admin/karyawan/tambah');await shot('karyawan-tambah');
  await fill({employee_code:'!',name:'A',email:'salah',position:'A',phone:'x',status:'active'});
  await evaluate("document.querySelector('.employee-form').noValidate=true;document.querySelector('.employee-form').requestSubmit()");
  await until("!!document.querySelector('.alert-danger')");await ready('/admin/karyawan/tambah');await shot('karyawan-validasi');
  await go('/admin/karyawan/tambah');
  const suffix=randomBytes(3).toString('hex').toUpperCase();
  await fill({employee_code:'SE-'+suffix,name:'Bima Santoso',email:'bima.'+suffix.toLowerCase()+'@example.test',position:'Administrasi',phone:'081234567890',status:'active'});
  await evaluate("document.querySelector('.employee-form').requestSubmit()");
  await until("/^\\/admin\\/karyawan\\/[0-9]+$/.test(location.pathname) && !!document.querySelector('.employee-detail')");
  const detail=await evaluate('location.pathname');await ready(detail);await shot('karyawan-detail');
  await go(detail+'/ubah');await shot('karyawan-ubah');
  await fill({name:'Bima Setiawan',position:'Operator Gudang',status:'inactive'});
  await evaluate("document.querySelector('.employee-form').requestSubmit()");await ready(detail);
  assert(await evaluate("document.body.innerText.includes('Data karyawan berhasil diperbarui') && document.body.innerText.includes('Bima Setiawan')"));
  await go(detail+'/hapus');await shot('karyawan-konfirmasi-hapus');
  await evaluate("document.querySelector('.delete-confirmation form').requestSubmit()");await ready('/admin/karyawan');await shot('karyawan-terhapus');
  assert(await evaluate("document.body.innerText.includes('Data karyawan berhasil dihapus')"));
  assert.equal(errors.length,0,errors.join('\n'));
  console.log('PASS browser desktop: login admin, daftar, tambah, validasi, detail, ubah, konfirmasi, hapus.');
  await call('Browser.close');
} finally {
  if (socket) socket.close();
  browser.kill();
  // Beri waktu Chrome menutup berkas profil di Windows.
  await pause(1000);
  await rm(profile, { recursive: true, force: true, maxRetries: 5, retryDelay: 300 });
}
