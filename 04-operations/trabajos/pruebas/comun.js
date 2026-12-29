// Lo que comparten las pruebas de /trabajos/: un servidor local con el sitio del repo y cómo se abre una página.
const { chromium } = require('playwright');
const cp = require('child_process'), net = require('net'), path = require('path');

const REPO = path.resolve(__dirname, '..', '..', '..');
const WEB = path.join(REPO, 'site', 'public_html');
// celular (pantalla ×3: baja las copias de 1080), tablet y computadora
const VISTAS = [['celular', 390, 844, 3, true], ['tablet', 820, 1180, 2, true], ['computadora', 1440, 900, 1, false]];

function puertoLibre() {
  return new Promise((res, rej) => { const s = net.createServer(); s.once('error', rej); s.listen(0, '127.0.0.1', () => { const p = s.address().port; s.close(() => res(p)); }); });
}

/** Sirve site/public_html en 127.0.0.1 y devuelve { base, cerrar }. */
async function servir() {
  const puerto = await puertoLibre();
  const proc = cp.spawn('python3', ['-m', 'http.server', String(puerto), '--bind', '127.0.0.1', '--directory', WEB], { stdio: 'ignore' });
  const base = 'http://127.0.0.1:' + puerto;
  for (let i = 0; i < 50; i++) {
    try { const r = await fetch(base + '/trabajos/'); if (r.ok) return { base, cerrar: () => proc.kill() }; } catch (e) {}
    await new Promise(r => setTimeout(r, 100));
  }
  proc.kill(); throw new Error('no arrancó el servidor local');
}

/** Abre una página, espera las letras y la recorre entera para que carguen las fotos que se piden al llegar.
    `antes`: si se pasa un HTML, la dirección responde con ese (para comparar con lo que estaba). */
async function abrir(navegador, base, vista, ruta, antes) {
  const [, w, h, esc, tactil] = vista;
  const ctx = await navegador.newContext({ viewport: { width: w, height: h }, deviceScaleFactor: esc, hasTouch: tactil, locale: 'es-AR' });
  const pg = await ctx.newPage();
  pg.malos = []; pg.errores = []; pg.bytes = 0;
  pg.on('response', async r => { if (r.url().startsWith(base)) { if (r.status() >= 400) pg.malos.push(r.status() + ' ' + r.url().replace(base, '')); try { const n = (await r.body()).length; pg.bytes += n; } catch (e) {} } });   // primero se espera y después se suma: varios pedidos llegan a la vez
  pg.on('requestfailed', r => { if (r.url().startsWith(base)) pg.malos.push('falló ' + r.url().replace(base, '')); });
  pg.on('pageerror', e => pg.errores.push(String(e.message || e)));
  pg.on('console', m => { if (m.type() === 'error' && !/favicon/.test(m.text())) pg.errores.push('consola: ' + m.text()); });
  if (antes !== undefined) await pg.route(base + ruta, r => r.fulfill({ status: 200, contentType: 'text/html; charset=utf-8', body: antes }));
  const resp = await pg.goto(base + ruta, { waitUntil: 'networkidle' });
  await pg.evaluate(() => document.fonts.ready);
  await pg.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 300) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 60)); } window.scrollTo(0, 0); });
  await pg.waitForLoadState('networkidle'); await pg.waitForTimeout(400);
  return { ctx, pg, status: resp.status() };
}

module.exports = { chromium, REPO, WEB, VISTAS, servir, abrir };
