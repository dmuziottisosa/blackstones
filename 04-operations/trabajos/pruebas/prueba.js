// Prueba /trabajos/ entera: la galería y la página de cada material, en celular, tablet y computadora.
// Compara lo que se ve con datos.json: textos, links, fotos, medidas, contraste, sitemap y que la landing no cambió.
//
// Uso (después de armar.py, desde cualquier carpeta):
//   NODE_PATH=$(npm root -g) node 04-operations/trabajos/pruebas/prueba.js
// Levanta sola un servidor local con site/public_html. Termina con 0 si todo dio bien.
const fs = require('fs'), cp = require('child_process');
const { chromium, REPO, WEB, VISTAS, servir, abrir } = require('./comun.js');

const SITIO = 'https://blackstones.com.ar';
const D = JSON.parse(fs.readFileSync(REPO + '/04-operations/trabajos/datos.json', 'utf8'));
const TEL = fs.readFileSync(WEB + '/index.html', 'utf8').match(/https:\/\/wa\.me\/(\d+)\?/)[1];
const MAT = Object.fromEntries(D.materiales.map(m => [m.slug, m]));
const de = s => D.trabajos.filter(t => t.material === s);
const conFotos = D.materiales.filter(m => de(m.slug).length);

let ok = 0, mal = 0; const fallas = [];
function ver(cond, que) { if (cond) ok++; else { mal++; fallas.push(que); console.log('   MAL: ' + que); } }
const igual = (a, b, que) => ver(a === b, `${que}: «${a}» y se esperaba «${b}»`);
const cerca = (a, b, tol, que) => ver(Math.abs(a - b) <= tol, `${que}: ${a} y se esperaba ${b} (±${tol})`);

// El contraste de todo el texto propio de la página. El botón verde, el menú, el cierre y el pie vienen de la landing.
const CONTRASTE = `(() => {
  const lum = c => { const f = v => { v /= 255; return v <= .03928 ? v / 12.92 : Math.pow((v + .055) / 1.055, 2.4); }; return .2126 * f(c[0]) + .7152 * f(c[1]) + .0722 * f(c[2]); };
  const parse = s => { const m = s.match(/rgba?\\(([^)]+)\\)/); if (!m) return [0, 0, 0, 0]; const p = m[1].split(/[,\\s\\/]+/).filter(Boolean).map(Number); return [p[0], p[1], p[2], p.length > 3 ? p[3] : 1]; };
  const fondo = el => { const capas = []; let n = el; while (n && n.nodeType === 1) { const c = parse(getComputedStyle(n).backgroundColor); if (c[3] > 0) capas.push(c); if (c[3] >= 1) break; n = n.parentElement; } let b = [255, 255, 255]; for (let i = capas.length - 1; i >= 0; i--) { const c = capas[i]; b = [0, 1, 2].map(k => c[k] * c[3] + b[k] * (1 - c[3])); } return b; };
  const res = [];
  for (const z of document.querySelectorAll('main, .m-otros')) for (const el of z.querySelectorAll('*')) {
    if (el.closest('.btn-wa')) continue;
    if (![...el.childNodes].some(n => n.nodeType === 3 && n.textContent.trim())) continue;
    const r = el.getBoundingClientRect(); if (!r.width || !r.height) continue;
    const f = fondo(el), c = parse(getComputedStyle(el).color), t = [0, 1, 2].map(k => c[k] * c[3] + f[k] * (1 - c[3]));
    const a = lum(t), b = lum(f);
    res.push([Math.round((Math.max(a, b) + .05) / (Math.min(a, b) + .05) * 100) / 100, el.tagName.toLowerCase() + (el.className ? '.' + String(el.className).split(' ')[0] : ''), el.textContent.trim().slice(0, 30)]);
  }
  return res;
})()`;

(async () => {
  const sitio = await servir(), BASE = sitio.base;
  const b = await chromium.launch();
  const nueva = D.trabajos[0], matNueva = MAT[nueva.material];
  try {
    for (const v of VISTAS) {
      const [nom, w] = v;
      console.log(`\n== ${nom} (${w} px)`);

      // ------------------------------------------------------------ la galería
      {
        const { ctx, pg, status } = await abrir(b, BASE, v, '/trabajos/');
        igual(status, 200, `${nom} galería: responde`);
        igual(await pg.title(), 'Trabajos — BlackStones Marmolería', `${nom} galería: título de la pestaña`);
        const g = await pg.evaluate(() => ({
          cards: [...document.querySelectorAll('.t-card')].map(a => {
            const i = a.querySelector('.t-foto img'), m = a.querySelector('.muestra'), r = a.querySelector('.t-foto').getBoundingClientRect(), q = m.getBoundingClientRect();
            return { href: a.getAttribute('href'), nombre: a.querySelector('.t-txt strong').textContent, tipo: a.querySelector('.t-txt span').textContent, alt: i.alt, cargo: i.complete && i.naturalWidth > 0,
              tex: m.getAttribute('src'), texCargo: m.complete && m.naturalWidth > 0, x: Math.round(r.left), fw: r.width, fh: r.height, fl: r.left, fb: r.bottom, mw: q.width, mh: q.height, mt: q.top, mr: q.right,
              usada: i.currentSrc, prio: i.getAttribute('fetchpriority'), lazy: i.getAttribute('loading') };
          }),
          og: document.querySelector('meta[property="og:image"]').content, canon: document.querySelector('link[rel=canonical]').href,
          h1: document.querySelector('h1').textContent, actual: (document.querySelector('.nav-links a[aria-current]') || {}).textContent || null,
          desborda: document.documentElement.scrollWidth > window.innerWidth,
          imgs: [...document.images].filter(i => !(i.complete && i.naturalWidth > 0)).map(i => i.getAttribute('src')),
        }));
        igual(g.cards.length, D.trabajos.length, `${nom} galería: cantidad de fotos`);
        igual(g.h1, 'Cada mesada, con su piedra.', `${nom} galería: título`);
        igual(g.og, `${SITIO}/trabajos/f/${nueva.foto}-og.jpg`, `${nom} galería: imagen del link`);
        igual(g.canon, SITIO + '/trabajos/', `${nom} galería: dirección canónica`);
        ver(!g.desborda, `${nom} galería: nada desborda de costado`);
        igual(g.imgs.length, 0, `${nom} galería: imágenes sin cargar (${g.imgs.join(', ')})`);
        igual(new Set(g.cards.map(c => c.x)).size, Math.min(D.trabajos.length, w < 640 ? 1 : w < 1000 ? 2 : 3), `${nom} galería: columnas`);
        if (w >= 900) igual(g.actual, 'Trabajos', `${nom} galería: el menú marca Trabajos`);
        D.trabajos.forEach((t, i) => {
          const c = g.cards[i], m = MAT[t.material], T = `${nom} galería, foto ${i + 1}`; if (!c) return;
          igual(c.href, `/trabajos/${m.slug}/` + (de(m.slug).length > 1 ? '#' + t.foto : ''), `${T}: a dónde lleva`);
          igual(c.nombre, m.nombre, `${T}: nombre`); igual(c.tipo, D.tipos[m.tipo].nombre, `${T}: tipo`); igual(c.alt, t.alt, `${T}: texto alternativo`);
          ver(c.cargo && c.texCargo, `${T}: cargan la foto y el cuadrito`); igual(c.tex, m.textura, `${T}: textura`);
          cerca(c.fw, c.fh, 0.6, `${T}: cuadrada`);
          cerca(c.mw, 100, 0.1, `${T}: ancho del cuadrito`); cerca(c.mh, 100, 0.1, `${T}: alto del cuadrito`);
          cerca(c.mt, c.fb - 50, 0.6, `${T}: el cuadrito, montado por la mitad`);
          ver(c.mr < c.fl + c.fw * 0.5, `${T}: el cuadrito queda a la izquierda (no tapa el logo)`);
        });
        igual(g.cards[0].prio, 'high', `${nom} galería: la primera foto se pide primero`);
        if (g.cards[1]) igual(g.cards[1].lazy, 'lazy', `${nom} galería: la segunda se pide al llegar`);
        ver(new RegExp(`${nueva.foto}-${w === 1440 ? '720' : '1080'}\\.webp$`).test(g.cards[0].usada), `${nom} galería: copia que baja de la foto más nueva (${g.cards[0].usada.split('/').pop()})`);
        const con = await pg.evaluate(CONTRASTE), bajo = con.filter(c => c[0] < 4.5);
        igual(bajo.length, 0, `${nom} galería: textos con menos de 4,5 a 1 (${JSON.stringify(bajo.slice(0, 3))})`);
        igual(pg.malos.length, 0, `${nom} galería: pedidos que fallan (${pg.malos.join(', ')})`);
        igual(pg.errores.length, 0, `${nom} galería: errores (${pg.errores.join(' | ')})`);
        console.log(`   galería: ${g.cards.length} fotos · pesa ${Math.round(pg.bytes / 1024)} KB sin las letras · contraste mínimo ${Math.min(...con.map(c => c[0]))}`);
        // tocar la foto más nueva abre su material
        await Promise.all([pg.waitForURL(u => new URL(u).pathname === `/trabajos/${matNueva.slug}/`), pg.click('.t-card >> nth=0')]);
        igual((await pg.textContent('h1')).trim(), `${D.tipos[matNueva.tipo].nombre} ${matNueva.nombre}`, `${nom} galería: tocar la foto más nueva abre su material`);
        await ctx.close();
      }

      // ------------------------------------------------------------ la página de cada material
      for (const m of conFotos) {
        const obras = de(m.slug), tipo = D.tipos[m.tipo], T = `${nom} ${m.slug}`;
        const { ctx, pg, status } = await abrir(b, BASE, v, `/trabajos/${m.slug}/`);
        igual(status, 200, `${T}: responde`);
        igual(await pg.title(), `${tipo.nombre} ${m.nombre} — Trabajos | BlackStones Marmolería`, `${T}: título de la pestaña`);
        const p = await pg.evaluate(() => {
          const caja = e => { const r = e.getBoundingClientRect(); return { l: r.left, t: r.top, r: r.right, b: r.bottom, w: r.width, h: r.height }; };
          const f = document.getElementById('mFoto'), mu = document.querySelector('.m-banda .muestra'), wa = document.querySelector('.m-info .btn-wa'), fl = document.querySelector('.sticky-wa');
          return {
            miga: document.querySelector('.m-miga').textContent.trim(), migaHref: document.querySelector('.m-miga a').getAttribute('href'),
            h1: document.querySelector('h1').textContent.trim(), desc: document.querySelector('.m-desc').textContent, metaDesc: document.querySelector('meta[name=description]').content,
            datos: [...document.querySelectorAll('.m-datos > div')].map(d => [d.querySelector('dt').textContent, d.querySelector('dd').textContent]),
            rotulo: document.querySelector('.m-rotulo').textContent,
            car: [...document.querySelectorAll('.m-car li')].map(li => { const c = li.querySelector('.m-clave b'), q = li.querySelector('.m-que'); return { clave: c.textContent, que: q.textContent, c: caja(c), q: caja(q) }; }),
            wa: wa.href, waTxt: wa.textContent.trim(), mas: document.querySelector('.m-mas').getAttribute('href'),
            foto: { src: f.getAttribute('src'), alt: f.alt, cargo: f.complete && f.naturalWidth > 0, usada: f.currentSrc, ...caja(document.querySelector('.m-foto')) },
            mu: { src: mu.getAttribute('src'), alt: mu.alt, cargo: mu.complete && mu.naturalWidth > 0, ...caja(mu) },
            minis: document.querySelectorAll('.m-mini').length,
            chips: [...document.querySelectorAll('.m-chip')].map(a => { const i = a.querySelector('img'), r = i.getBoundingClientRect(); return { href: a.getAttribute('href'), nombre: a.querySelector('strong').textContent, tipo: a.querySelector('small').textContent, tex: i.getAttribute('src'), cargo: i.complete && i.naturalWidth > 0, raya: getComputedStyle(i).boxShadow, borde: getComputedStyle(a).borderTopColor, w: r.width, h: r.height }; }),
            og: document.querySelector('meta[property="og:image"]').content, canon: document.querySelector('link[rel=canonical]').href,
            head: caja(document.querySelector('.m-head')), info: caja(document.querySelector('.m-info')), fotos: caja(document.querySelector('.m-fotos')),
            desborda: document.documentElement.scrollWidth > window.innerWidth,
            imgs: [...document.images].filter(i => !(i.complete && i.naturalWidth > 0)).map(i => i.getAttribute('src')),
            flotante: fl.href, flotanteVe: getComputedStyle(fl).display !== 'none',
          };
        });
        igual(p.miga, 'Trabajos / ' + tipo.nombre, `${T}: la miga`); igual(p.migaHref, '/trabajos/', `${T}: la miga vuelve a la galería`);
        igual(p.h1, `${tipo.nombre} ${m.nombre}`, `${T}: título`);
        igual(p.desc, m.descripcion, `${T}: descripción`); igual(p.metaDesc, m.descripcion, `${T}: descripción para Google`);
        ver(m.descripcion.split(/\s+/).length <= 30, `${T}: la descripción no pasa de 30 palabras`);
        igual(JSON.stringify(p.datos), JSON.stringify([['Espesor', tipo.espesor_mm + ' mm'], m.dato]), `${T}: espesor y dato`);
        igual(p.rotulo, 'Cómo es el ' + tipo.nombre.toLowerCase(), `${T}: rótulo de las características`);
        igual(p.car.length, tipo.caracteristicas.length, `${T}: cantidad de características`);
        tipo.caracteristicas.forEach((c, i) => {
          const x = p.car[i]; if (!x) return;
          igual(x.clave, c[0], `${T}: clave ${i + 1}`); igual(x.que, c[1], `${T}: línea ${i + 1}`);
          // en el celular, la píldora arriba y el texto abajo; desde 640 px, en el mismo renglón y los textos alineados
          if (w < 640) ver(x.q.t >= x.c.b - 0.5 && Math.abs(x.q.l - p.car[0].q.l) < 0.6, `${T}: característica ${i + 1}, la píldora arriba y el texto abajo`);
          else {
            ver(Math.abs((x.c.t + x.c.b) / 2 - (x.q.t + x.q.b) / 2) < 1.6 && x.q.l > x.c.r, `${T}: característica ${i + 1}, la píldora y el texto en el mismo renglón`);
            cerca(x.q.l, p.car[0].q.l, 0.6, `${T}: característica ${i + 1}, los textos arrancan a la misma altura`);
          }
        });
        const marca = m.dato && m.dato[0] === 'Marca' ? ' ' + m.dato[1] : '';
        const u = new URL(p.wa);
        igual(u.origin + u.pathname, 'https://wa.me/' + TEL, `${T}: el botón va al WhatsApp de la landing`);
        igual(u.searchParams.get('text'), `Hola, vi en la página los trabajos en ${tipo.nombre.toLowerCase()}${marca} ${m.nombre} y me gustaría cotizar una mesada`, `${T}: mensaje de WhatsApp`);
        igual(p.waTxt, 'Cotizar en ' + m.nombre, `${T}: texto del botón`); igual(p.flotante, p.wa, `${T}: el botón flotante manda el mismo mensaje`);
        igual(p.flotanteVe, w < 900, `${T}: el botón flotante se ve solo en celular y tablet`);
        igual(p.mas, '/trabajos/', `${T}: "Todos los trabajos" vuelve a la galería`);
        igual(p.foto.src, `/trabajos/f/${obras[0].foto}-720.webp`, `${T}: la foto grande es la más nueva`); igual(p.foto.alt, obras[0].alt, `${T}: texto alternativo de la foto`);
        ver(p.foto.cargo, `${T}: carga la foto`); cerca(p.foto.w, p.foto.h, 0.6, `${T}: la foto, cuadrada`);
        igual(p.mu.src, m.textura, `${T}: textura del cuadrito`); ver(p.mu.cargo, `${T}: carga el cuadrito`);
        igual(p.mu.alt, `Textura del ${tipo.nombre.toLowerCase()} ${m.nombre}`, `${T}: texto alternativo del cuadrito`);
        cerca(p.mu.w, 112, 0.1, `${T}: ancho del cuadrito`); cerca(p.mu.h, 112, 0.1, `${T}: alto del cuadrito`);
        cerca(p.mu.t, p.foto.b - 56, 0.6, `${T}: el cuadrito, montado por la mitad`);
        ver(p.mu.r < p.foto.l + p.foto.w * 0.5, `${T}: el cuadrito queda a la izquierda (no tapa el logo)`);
        igual(p.minis, obras.length > 1 ? obras.length : 0, `${T}: miniaturas de la colección`);
        const otros = conFotos.filter(o => o.slug !== m.slug);
        igual(p.chips.length, otros.length, `${T}: pastillas de otros materiales`);
        otros.forEach((o, i) => {
          const c = p.chips[i]; if (!c) return;
          igual(c.href, `/trabajos/${o.slug}/`, `${T}: pastilla ${i + 1}, a dónde lleva`);
          igual(c.nombre + ' · ' + c.tipo, o.nombre + ' · ' + D.tipos[o.tipo].nombre, `${T}: pastilla ${i + 1}, nombre y tipo`);
          igual(c.tex, o.textura, `${T}: pastilla ${i + 1}, textura`); ver(c.cargo, `${T}: pastilla ${i + 1}, carga el circulito`);
          ver(c.w === 44 && c.h === 44, `${T}: pastilla ${i + 1}, el circulito mide 44`);
          // la raya del circulito es la del borde de la pastilla: sin ella un material blanco liso no se ve
          ver(c.raya.includes(c.borde) && /0px 0px 0px 1px/.test(c.raya), `${T}: pastilla ${i + 1}, la raya del circulito es la del borde de la pastilla (${c.raya})`);
        });
        igual(p.og, `${SITIO}/trabajos/f/${obras[0].foto}-og.jpg`, `${T}: imagen del link`); igual(p.canon, `${SITIO}/trabajos/${m.slug}/`, `${T}: dirección canónica`);
        if (w >= 900) ver(p.fotos.r <= p.info.l && p.fotos.r <= p.head.l && Math.abs(p.fotos.t - p.head.t) < 1, `${T}: la foto a la izquierda y lo demás a la derecha`);
        else ver(p.head.b <= p.fotos.t + 0.5 && p.fotos.b <= p.info.t + 0.5, `${T}: título, foto y datos, uno debajo del otro`);
        ver(!p.desborda, `${T}: nada desborda de costado`); igual(p.imgs.length, 0, `${T}: imágenes sin cargar (${p.imgs.join(', ')})`);
        const con = await pg.evaluate(CONTRASTE), bajo = con.filter(c => c[0] < 4.5);
        igual(bajo.length, 0, `${T}: textos con menos de 4,5 a 1 (${JSON.stringify(bajo.slice(0, 3))})`);
        igual(pg.malos.length, 0, `${T}: pedidos que fallan (${pg.malos.join(', ')})`); igual(pg.errores.length, 0, `${T}: errores (${pg.errores.join(' | ')})`);
        const peso = pg.bytes;   // antes de pedir la imagen del link: una visita común no la baja
        // la imagen que muestra WhatsApp existe y mide 1200 x 630
        const og = await pg.evaluate(async src => { const i = new Image(); i.src = src; await i.decode(); return i.naturalWidth + 'x' + i.naturalHeight; }, `/trabajos/f/${obras[0].foto}-og.jpg`);
        igual(og, '1200x630', `${T}: medida de la imagen del link`);
        if (m.slug === matNueva.slug) {
          console.log(`   ${m.slug}: baja ${p.foto.usada.split('/').pop()} · la página pesa ${Math.round(peso / 1024)} KB sin las letras · contraste mínimo ${Math.min(...con.map(c => c[0]))} (${con.length} textos)`);
          // ir a otro material por su pastilla, volver por la pastilla de este y salir por "Todos los trabajos"
          if (otros.length) {
            await Promise.all([pg.waitForURL(u2 => new URL(u2).pathname === `/trabajos/${otros[0].slug}/`), pg.click('.m-chip >> nth=0')]);
            igual(new URL(pg.url()).pathname, `/trabajos/${otros[0].slug}/`, `${T}: la primera pastilla abre ${otros[0].nombre}`);
            await Promise.all([pg.waitForURL(u2 => new URL(u2).pathname === `/trabajos/${m.slug}/`), pg.click(`.m-chip[href="/trabajos/${m.slug}/"]`)]);
            igual(new URL(pg.url()).pathname, `/trabajos/${m.slug}/`, `${T}: desde ${otros[0].nombre}, su pastilla vuelve`);
          }
          await Promise.all([pg.waitForURL(u2 => new URL(u2).pathname === '/trabajos/'), pg.click('.m-mas')]);
          igual(new URL(pg.url()).pathname, '/trabajos/', `${T}: "Todos los trabajos" abre la galería`);
        }
        await ctx.close();
      }
    }

    // ------------------------------------------------------------ el sitemap, los archivos y la landing
    console.log('\n== sitemap, archivos y landing');
    const sm = fs.readFileSync(WEB + '/sitemap.xml', 'utf8');
    const locs = [...sm.matchAll(/<loc>([^<]+)<\/loc>/g)].map(x => x[1]).filter(u => u.includes('/trabajos/'));
    igual(JSON.stringify(locs), JSON.stringify(['/trabajos/'].concat(conFotos.map(m => `/trabajos/${m.slug}/`)).map(r => SITIO + r)), 'sitemap: las direcciones de /trabajos/');
    for (const u of locs) { const r = u.replace(SITIO, ''); ver(fs.existsSync(WEB + r + 'index.html'), `sitemap: existe ${r}`); igual((await fetch(BASE + r)).status, 200, `sitemap: responde ${r}`); }
    ver(/^<\?xml[^]*<\/urlset>\s*$/.test(sm) && (sm.match(/<url>/g) || []).length === (sm.match(/<\/url>/g) || []).length, 'sitemap: bien formado');
    for (const t of D.trabajos) {
      for (const c of ['1440.webp', '1080.webp', '720.webp', '160.webp', 'og.jpg']) ver(fs.existsSync(`${WEB}/trabajos/f/${t.foto}-${c}`), `archivo: ${t.foto}-${c}`);
      ver(!/^\d{3,}/.test(t.foto), `${t.foto}: el nombre no empieza con un N° de presupuesto`);
    }
    let landing = 'igual'; try { cp.execSync('git diff --quiet HEAD -- site/public_html/index.html', { cwd: REPO }); } catch (e) { landing = 'CAMBIÓ'; }
    igual(landing, 'igual', 'la landing quedó como estaba');
  } finally { await b.close(); sitio.cerrar(); }
  console.log(`\n${ok + mal} comprobaciones: ${ok} bien, ${mal} mal`);
  if (mal) console.log(fallas.map(f => ' - ' + f).join('\n'));
  process.exit(mal ? 1 : 0);
})().catch(e => { console.error('FALLO', e); process.exit(2); });
