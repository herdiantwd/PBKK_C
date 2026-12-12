// Node.js 22+ dan Chrome. Jalankan setelah server lokal aktif.
// Hanya menambah keranjang sesi browser sementara, tidak membuat pesanan.
import { spawn } from 'node:child_process';
import { mkdir, mkdtemp, readFile, writeFile, rm } from 'node:fs/promises';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import assert from 'node:assert/strict';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const base = process.env.STORE_URL || 'http://127.0.0.1:8089';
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
    assert(await evaluate('document.documentElement.scrollWidth <= innerWidth'), `${name}: halaman melebar`);
    const { cssContentSize } = await call('Page.getLayoutMetrics');
    const { data } = await call('Page.captureScreenshot', { format: 'png', captureBeyondViewport: true,
      clip: { x: 0, y: 0, width: cssContentSize.width, height: cssContentSize.height, scale: 1 } });
    await writeFile(resolve(root, '../screenshots', name + '.png'), Buffer.from(data, 'base64'));
    console.log(`${name}: ${cssContentSize.width} x ${cssContentSize.height}`);
  }
  await call('Page.enable'); await call('Runtime.enable');
  await mkdir(resolve(root, '../screenshots'), { recursive: true });
  await viewport(1440, 1000); await go('/'); await shot('desktop');
  await viewport(390, 844, true); await go('/'); await shot('mobile');
  await viewport(320, 740, true); await go('/');
  assert(await evaluate('document.documentElement.scrollWidth <= innerWidth'), 'Overflow pada 320px');
  await viewport(1440, 1000); await go('/produk/2'); await shot('detail');
  await evaluate(`document.querySelector('.add-form').requestSubmit()`); await ready('/keranjang');
  await go('/produk/3');
  await evaluate(`document.querySelector('#quantity').value='2'; document.querySelector('.add-form').requestSubmit()`);
  await ready('/keranjang'); await shot('keranjang');
  assert(await evaluate(`document.querySelector('.summary').innerText.includes('Rp307.000')`));
  await go('/checkout'); await shot('checkout');
  await viewport(390, 844, true); await go('/checkout');
  assert(await evaluate('document.documentElement.scrollWidth <= innerWidth'), 'Overflow checkout mobile');
  assert.equal(errors.length, 0, errors.join('\n'));
  console.log('PASS: katalog 1440/390/320px, detail, keranjang, checkout desktop/mobile; tanpa error JavaScript.');
  await call('Browser.close');
} finally {
  if (socket) socket.close();
  browser.kill();
  // Beri waktu Chrome menutup berkas profil di Windows.
  await pause(1000);
  await rm(profile, { recursive: true, force: true, maxRetries: 5, retryDelay: 300 });
}
