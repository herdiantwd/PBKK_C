// Node.js 22+ dan Chrome. Jalankan setelah server lokal aktif.
// Mengambil screenshot dan memeriksa route halaman publik; tidak mengubah data.
import { spawn } from 'node:child_process';
import { mkdir, mkdtemp, readFile, writeFile, rm } from 'node:fs/promises';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import assert from 'node:assert/strict';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const base = process.env.STORE_URL || 'http://127.0.0.1:8091';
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
  await viewport(1440, 1000); await go('/'); await shot('beranda-desktop');
  assert(await evaluate("document.querySelectorAll('.product-card').length === 6"));
  await viewport(390, 844, true); await go('/'); await shot('beranda-mobile');
  await viewport(320, 740, true); await go('/');
  assert(await evaluate('document.documentElement.scrollWidth <= innerWidth'), 'Overflow pada 320px');
  await viewport(1440, 1000); await go('/kategori/elektronik'); await shot('kategori-elektronik');
  assert(await evaluate("document.querySelectorAll('.product-card').length === 2"));
  await go('/tentang'); await shot('tentang');
  await viewport(390, 844, true); await go('/tentang');
  assert(await evaluate('document.documentElement.scrollWidth <= innerWidth'), 'Overflow tentang mobile');
  for (const path of ['/rute-tidak-ada', '/kategori/tidak-ada', '/login', '/register', '/keranjang']) {
    const status = await evaluate(`fetch(${JSON.stringify(path)}).then(r => r.status)`);
    assert.equal(status, 404, path);
  }
  const checks = await evaluate(`Promise.all([
    fetch('/?q=keyboard').then(r => r.text()).then(s => s.includes('1 produk contoh')),
    fetch('/?q=tidak-ada').then(r => r.text()).then(s => s.includes('Belum menemukan')),
    fetch('/kategori/elektronik?q=headphone').then(r => r.text()).then(s => s.includes('1 produk contoh')),
    fetch('/?q=%3Cscript%3E').then(r => r.text()).then(s => s.includes('&lt;script&gt;') && !s.includes('<script>'))
  ])`);
  assert(checks.every(Boolean), 'Pencarian, kategori, hasil kosong, atau escaping gagal');
  assert.equal(errors.length, 0, errors.join('\n'));
  console.log('PASS: beranda, kategori, tentang, pencarian, 404, escaping, dan layout desktop/mobile.');
  await call('Browser.close');
} finally {
  if (socket) socket.close();
  browser.kill();
  // Beri waktu Chrome menutup berkas profil di Windows.
  await pause(1000);
  await rm(profile, { recursive: true, force: true, maxRetries: 5, retryDelay: 300 });
}
