// Compara /trabajos/ como quedó armada contra como estaba en un commit (por defecto, HEAD): qué cambió y qué no.
// Sirve al sumar un material o una foto: lo que ya estaba publicado no se tiene que mover.
//
// Uso (después de armar.py y antes del commit):
//   NODE_PATH=$(npm root -g) node 04-operations/trabajos/pruebas/comparar.js [commit]
//
// Qué exige, en celular, tablet y computadora:
//   - En la página de un material que no sumó fotos: el menú y todo lo de arriba de "Otros materiales" mide y está donde
//     estaba (cada caja, y la imagen píxel a píxel); las pastillas que ya estaban no se mueven; las de los materiales
//     nuevos van al final; el pie mide lo mismo; la página crece solo lo que crece "Otros materiales".
//   - En la galería: el menú y la cabecera, donde estaban; las fotos nuevas van primero; las que estaban miden lo mismo y
//     corren esos lugares; cada lugar de la grilla mide y está donde estaba.
// Dos cargas de la misma página a veces miden el menú con centésimas de diferencia: cada página se compara hasta tres
// veces y una diferencia que no se repite se cuenta como ruido del navegador, no como cambio.
const cp = require('child_process');
const { chromium, REPO, VISTAS, servir, abrir } = require('./comun.js');

const REF = process.argv[2] || 'HEAD';
const git = ruta => { try { return cp.execSync(`git show ${REF}:${ruta}`, { cwd: REPO, encoding: 'utf8', maxBuffer: 64 << 20, stdio: ['ignore', 'pipe', 'ignore'] }); } catch (e) { return null; } };
const A = JSON.parse(git('04-operations/trabajos/datos.json')), D = JSON.parse(require('fs').readFileSync(REPO + '/04-operations/trabajos/datos.json', 'utf8'));
const fotos = (X, s) => X.trabajos.filter(t => t.material === s).map(t => t.foto).join(',');
const conFotos = X => X.materiales.filter(m => fotos(X, m.slug));
const nuevos = conFotos(D).filter(m => !fotos(A, m.slug)).map(m => m.nombre);
const fotosNuevas = D.trabajos.filter(t => !A.trabajos.some(x => x.foto === t.foto)).length;
const iguales = conFotos(A).filter(m => fotos(A, m.slug) === fotos(D, m.slug));

let ok = 0, mal = 0, ruido = 0;
let callar = false;
const ver = (c, q) => { if (c) ok++; else { mal++; if (!callar) console.log('   MAL: ' + q); } };

// la caja de cada elemento de una zona: etiqueta, clase, izquierda, arriba, ancho y alto
const CAJAS = `(sel, sinArriba) => [...document.querySelectorAll(sel)].flatMap(z => [z, ...z.querySelectorAll('*')]).map(el => { const r = el.getBoundingClientRect(); const c = [el.tagName, typeof el.className === 'string' ? el.className : '', r.left.toFixed(2), (r.top + scrollY).toFixed(2), r.width.toFixed(2), r.height.toFixed(2)]; if (sinArriba) c.splice(3, 1); return c.join('|'); }).join('\\n')`;

(async () => {
  const sitio = await servir(), BASE = sitio.base, b = await chromium.launch();
  console.log(`Contra ${REF}: ${fotosNuevas} foto(s) nueva(s)${nuevos.length ? ' · material(es) nuevo(s): ' + nuevos.join(', ') : ''} · ${iguales.length} página(s) de materiales que no sumaron fotos`);
  try {
    for (const v of VISTAS) {
      const [nom, w] = v;
      console.log(`== ${nom} (${w} px)`);
      for (const m of iguales) {
        const ruta = `/trabajos/${m.slug}/`, antes = git(`site/public_html/trabajos/${m.slug}/index.html`);
        if (antes === null) continue;
        for (let pasada = 1; ; pasada++) {
          const ok0 = ok, mal0 = mal; callar = pasada < 3;
          const d = {};
          for (const cual of ['antes', 'ahora']) {
            const { ctx, pg } = await abrir(b, BASE, v, ruta, cual === 'antes' ? antes : undefined);
            d[cual] = await pg.evaluate(C => { const f = eval(C), o = document.querySelector('.m-otros').getBoundingClientRect(), pie = document.querySelector('.site-footer').getBoundingClientRect();
              return { arriba: f('nav.nav, main'), pie: f('.site-footer', true), otrosTop: o.top + scrollY, otrosAlto: o.height, pieTop: pie.top + scrollY, alto: document.documentElement.scrollHeight,
                chips: [...document.querySelectorAll('.m-chip')].map(a => { const r = a.getBoundingClientRect(); return [a.querySelector('strong').textContent, r.left.toFixed(1), (r.top + scrollY).toFixed(1), r.width.toFixed(1), r.height.toFixed(1)].join('|'); }) }; }, CAJAS);
            d[cual].foto = await pg.screenshot({ clip: { x: 0, y: 0, width: w, height: Math.floor(d[cual].otrosTop) }, fullPage: true, animations: 'disabled' });
            await ctx.close();
          }
          const X = d.antes, Y = d.ahora, T = `${nom} ${m.slug}`, crece = Y.otrosAlto - X.otrosAlto;
          ver(X.arriba === Y.arriba, `${T}: el menú y todo lo de arriba de "Otros materiales" mide y está donde estaba`);
          ver(Buffer.compare(X.foto, Y.foto) === 0, `${T}: de arriba hasta "Otros materiales", la imagen es idéntica píxel a píxel`);
          ver(X.otrosTop === Y.otrosTop, `${T}: "Otros materiales" empieza a la misma altura`);
          ver(Y.chips.length === X.chips.length + nuevos.length && X.chips.every((c, i) => c === Y.chips[i]), `${T}: las pastillas que ya estaban no se mueven ni cambian de tamaño`);
          ver(nuevos.every((n, i) => (Y.chips[X.chips.length + i] || '').startsWith(n + '|')), `${T}: las pastillas nuevas van al final`);
          ver(X.pie === Y.pie, `${T}: el pie mide lo mismo`);
          ver(Math.abs((Y.pieTop - X.pieTop) - crece) < 0.02 && Math.abs((Y.alto - X.alto) - crece) < 1, `${T}: la página crece solo lo que crece "Otros materiales"`);
          if (mal > mal0 && pasada < 3) { ok = ok0; mal = mal0; ruido++; continue; }
          callar = false;
          console.log(`   ${m.slug.padEnd(16)} "Otros materiales": ${X.otrosAlto.toFixed(0)} → ${Y.otrosAlto.toFixed(0)} px (${crece > 1 ? 'se abre un renglón más' : crece < -1 ? 'un renglón menos' : 'entra en los renglones que había'}) · página ${X.alto} → ${Y.alto} px${pasada > 1 ? ' · a la pasada ' + pasada : ''}`);
          break;
        }
      }
      // la galería
      const antes = git('site/public_html/trabajos/index.html'), g = {};
      for (const cual of ['antes', 'ahora']) {
        const { ctx, pg } = await abrir(b, BASE, v, '/trabajos/', cual === 'antes' ? antes : undefined);
        g[cual] = await pg.evaluate(C => { const f = eval(C); return { arriba: f('nav.nav, .t-head'), cards: [...document.querySelectorAll('.t-card')].map(a => { const r = a.getBoundingClientRect(); return { n: a.querySelector('strong').textContent, f: a.querySelector('.t-foto img').getAttribute('src'), l: r.left.toFixed(1), t: (r.top + scrollY).toFixed(1), w: r.width, h: r.height }; }) }; }, CAJAS);
        await ctx.close();
      }
      const X = g.antes.cards, Y = g.ahora.cards, casi = (p, q) => Math.abs(p - q) < 0.02;   // cada columna de la grilla mide una centésima distinta
      ver(g.antes.arriba === g.ahora.arriba, `${nom} galería: el menú y la cabecera, donde estaban`);
      ver(Y.length === X.length + fotosNuevas, `${nom} galería: se suman ${fotosNuevas} foto(s)`);
      ver(X.every((c, i) => { const d = Y[i + fotosNuevas]; return d && d.f === c.f && d.n === c.n && casi(d.w, c.w) && casi(d.h, c.h); }), `${nom} galería: las que estaban miden lo mismo y corren ${fotosNuevas} lugar(es)`);
      ver(X.every((c, i) => Y[i].l === c.l && Y[i].t === c.t && casi(Y[i].w, c.w) && casi(Y[i].h, c.h)), `${nom} galería: cada lugar de la grilla mide y está donde estaba`);
      console.log(`   galería: ${X.length} → ${Y.length} fotos`);
    }
  } finally { await b.close(); sitio.cerrar(); }
  console.log(`\n${ok + mal} comparaciones: ${ok} bien, ${mal} mal · pasadas repetidas por ruido del navegador: ${ruido}`);
  process.exit(mal ? 1 : 0);
})().catch(e => { console.error('FALLO', e); process.exit(2); });
