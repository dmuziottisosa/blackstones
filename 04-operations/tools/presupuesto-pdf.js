#!/usr/bin/env node
// Presupuesto en PDF con el diseño del PDF de la calculadora, ordenado por pieza.
//
// Uso:  node 04-operations/tools/presupuesto-pdf.js <datos.json> <salida.pdf>
// Ejemplo de datos (ficticios): 04-operations/tools/presupuesto-pdf.ejemplo.json
//
// El diseño es el de generarPDF() en site/public_html/calculadora/calc.html (cabecera,
// tabla, colores, condiciones). Lo que cambia es el orden: cada mesada o vanitory es un
// grupo, cada renglón dice qué pieza es, el material va una vez en el título de la
// sección, un monto no se parte en dos renglones, un grupo no queda partido entre dos
// hojas y los otros colores van al final con un renglón por grupo. Por qué y cómo se
// cuenta: 02-marketing/whatsapp/como-cotizamos.md, "Si el dueño pide el PDF".
//
// Con "opcion" en el JSON, la franja del N° la dice ("Presupuesto N° 0000 · Vanitorys en
// Carrara"): sirve cuando cada material va en su propio PDF, sin alternativas al final.
//
// Los datos del cliente van en el JSON, que NO se sube al repo: se arma fuera (en el
// scratchpad de la sesión). Necesita Playwright (en las sesiones en la nube ya está).
//
// La cuenta: m² = (largo + regrueso) × (ancho + regrueso) de cada pieza, por la
// cantidad; precio por m² del material; más USD por traforo. Todo en enteros (cm² y
// centavos), redondeado al centavo, mitad para arriba. El regrueso lo dice el material
// ("regrueso_cm": 4 en un sinterizado, 0 en el resto). En las alternativas cada grupo se
// cuenta entero, con las mismas piezas y el regrueso del material alternativo.
//
// Bacha armada (la bacha hecha en el mismo material): un séptimo dato en la pieza,
// {"bacha": [largo, ancho]} en cm. Es la cuenta de la calculadora (sección Baño, "Bacha
// armada"): la tapa, más el interior de la bacha, más 0,60 m² fijos por cada una. No lleva
// traforo. Ej.: [2, "Mesada", "+ bacha armada de 0,50 × 0,40", 60, 50, 0, {"bacha": [50, 40]}]
const fs = require('fs');
const { chromium } = require('playwright');

const [, , ENTRADA, SALIDA] = process.argv;
if (!ENTRADA || !SALIDA) { console.error('Uso: node presupuesto-pdf.js <datos.json> <salida.pdf>'); process.exit(2); }
const D = JSON.parse(fs.readFileSync(ENTRADA, 'utf8'));

// ---------- cuentas ----------
const cent = usd => Math.round(usd * 100);
const TRAFORO = cent(D.traforo_usd == null ? 80 : D.traforo_usd);
const MAT = {};
for (const [k, v] of Object.entries(D.materiales)) MAT[k] = { color: v.color, mat: v.material, p: cent(v.usd_m2), reg: v.regrueso_cm || 0 };
const area = (l, a, reg) => (l + reg) * (a + reg);                     // cm²
const redondeo = (n, d) => Math.floor((n + d / 2) / d);                // mitad para arriba
const piedra = (cm2, p) => redondeo(cm2 * p, 10000);                   // centavos
const m = cm => String(cm / 100);                                      // 240 → "2.4", como la calculadora
const USD = c => 'USD ' + (c / 100).toLocaleString('es-AR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
const ARS = n => '$ ' + n.toLocaleString('es-AR', { maximumFractionDigits: 0 });
const FLETE = D.flete && D.flete.monto > 0 ? D.flete.monto : 0;

const bacha = x => x && x.bacha ? x.bacha[0] * x.bacha[1] + 6000 : 0;  // cm²: interior + 0,60 m²
function fila([cant, nombre, nota, l, a, tr, x], M) {
  const cm2 = (area(l, a, M.reg) + bacha(x)) * cant;
  return { cant, nombre, nota, l, a, cm2, total: piedra(cm2, M.p) + (tr || 0) * TRAFORO };
}
function grupoEntero(g, M) {
  const cm2 = g.piezas.reduce((s, [c, , , l, a, , x]) => s + (area(l, a, M.reg) + bacha(x)) * c, 0);
  const tr = g.piezas.reduce((s, p) => s + (p[5] || 0), 0);
  return { cm2, total: piedra(cm2, M.p) + tr * TRAFORO };
}

// ---------- HTML (estilos de generarPDF() en calc.html) ----------
const TD = 'text-align:center;vertical-align:top;padding:9px 6px';
const TDN = TD + ';white-space:nowrap';
const NW = 'white-space:nowrap;';
const corte = () => '</tbody><tbody class="g">';
const gris = '<span style="color:#A89580">—</span>';
const matSpan = M => ` <span style="color:#7A6649;font-style:italic;font-size:10.5px;font-weight:400">(${M.mat})</span>`;
const subLinea = t => t ? `<div style="font-size:10px;color:#7A6649;font-style:italic;margin-top:2px;line-height:1.35;font-weight:400">${t}</div>` : '';
const m2Celda = (a, cm2) => `<div>${a}</div><div style="font-size:9px;color:#A89580;margin-top:2px;letter-spacing:.02em">${(cm2 / 10000).toFixed(2)} m²</div>`;
const arsCelda = n => n > 0 ? ARS(n) : '';

let items = '';
const subtot = [];                                                      // [{nombre, total}]
const resumen = [];

D.secciones.forEach(sec => {
  const M = MAT[sec.material];
  items += corte() + `<tr style="background:#F2EDE3"><td style="text-align:center;color:#7A6649;vertical-align:top;padding-top:7px">●</td><td colspan="5" style="font-weight:700;padding:6px 10px">${sec.nombre} <span style="color:#A89580;font-weight:400">·</span> <strong style="color:#1A1816">${M.color}</strong>${matSpan(M)}${subLinea(sec.nota)}</td></tr>`;
  let tot = 0;
  sec.grupos.forEach((g, i) => {
    if (i > 0) items += corte();
    items += `<tr><td></td><td colspan="5" style="padding:8px 0 4px 28px;font-size:10px;font-style:italic;color:#7A6649;font-weight:600;letter-spacing:.02em">▸ ${g.titulo}${g.detalle ? ` <span style="font-weight:400">· ${g.detalle}</span>` : ''}</td></tr>`;
    let gt = 0;
    g.piezas.map(p => fila(p, M)).forEach(x => {
      gt += x.total;
      items += `<tr style="border-bottom:1px solid #F0ECE6"><td style="${TD}">${x.cant}</td><td style="vertical-align:top;padding:9px 10px;line-height:1.4"><strong style="color:#1A1816">${x.nombre}</strong>${subLinea(x.nota)}</td><td style="${TD}">${m(x.l)}</td><td style="${TD}">${m2Celda(m(x.a), x.cm2)}</td><td style="${TDN}"><span style="color:#1A1816;font-weight:700">${USD(x.total)}</span></td><td style="${TD}">${gris}</td></tr>`;
    });
    // Con un solo grupo, el subtotal de la sección (justo debajo) dice lo mismo: no se repite.
    if (sec.grupos.length > 1) items += `<tr style="background:#F5EFE2"><td colspan="4" style="text-align:right;font-style:italic;color:#8B7960;padding:5px 12px;font-size:9.5px;font-weight:500">Subtotal · ${g.titulo.split(' · ')[0]}</td><td style="${NW}text-align:center;font-weight:600;color:#7A6649;font-size:9.5px">${USD(gt)}</td><td></td></tr>`;
    resumen.push([sec.nombre + ' / ' + g.titulo + ' (' + M.color + ')', gt]);
    tot += gt;
  });
  items += `<tr style="background:#EDE5D0;border-top:1.5px solid #C4A77D"><td colspan="4" style="text-align:right;font-style:italic;color:#5A4A35;padding:7px 12px;font-size:10px;font-weight:600">Subtotal · ${sec.nombre}</td><td style="${NW}text-align:center;font-weight:700;color:#5A4A35">${USD(tot)}</td><td></td></tr>`;
  subtot.push({ nombre: sec.nombre, total: tot });
});
const totU = subtot.reduce((s, x) => s + x.total, 0);

// servicios y total
if (D.flete) {
  items += corte() + `<tr style="background:#F2EDE3"><td style="text-align:center;color:#7A6649">●</td><td colspan="5" style="font-weight:700;padding:6px 10px">Servicios adicionales</td></tr>`;
  items += FLETE > 0
    ? `<tr style="border-bottom:1px solid #F0ECE6"><td style="${TD}">1</td><td colspan="3" style="vertical-align:top;padding:9px 10px;font-weight:600;color:#1A1816">Flete y colocación: ${D.flete.texto || ''}</td><td style="${TDN}">${gris}</td><td style="${TDN};font-weight:700;color:#1A1816">${ARS(FLETE)}</td></tr>`
    : `<tr style="border-bottom:1px solid #F0ECE6"><td style="${TD}"></td><td colspan="3" style="vertical-align:top;padding:9px 10px;font-weight:600;color:#1A1816">Flete y colocación</td><td style="${TDN}">${gris}</td><td style="${TDN};font-style:italic;color:#A89580">Sin flete cotizado</td></tr>`;
} else items += corte();
items += `<tr style="background:#F2EDE3"><td colspan="4" style="font-weight:700;padding-left:12px">Subtotal</td><td style="${NW}text-align:center;font-weight:700;color:#1A1816">${USD(totU)}</td><td style="${NW}text-align:center;font-weight:700;color:#1A1816">${arsCelda(FLETE)}</td></tr>`;
items += `<tr style="background:#1A1816;color:#FAF8F4"><td colspan="4" style="font-weight:700;font-size:13px;padding-left:12px">TOTAL${D.total_nota ? `<div style="font-size:9px;color:#A89580;font-weight:400;margin-top:2px">${D.total_nota}</div>` : ''}</td><td style="${NW}text-align:center;font-weight:700;color:#25D366;font-size:13px">${USD(totU)}</td><td style="${NW}text-align:center;font-weight:700;color:#0EA5E9;font-size:13px">${arsCelda(FLETE)}</td></tr>`;
resumen.push(['TOTAL', totU]);

// alternativas: un renglón por grupo (las piezas son las de arriba)
let nVar = 0;
D.secciones.filter(s => s.alternativas).forEach(sec => {
  const A = sec.alternativas;
  const otras = subtot.filter(x => x.nombre !== sec.nombre);
  const otrasU = otras.reduce((s, x) => s + x.total, 0);
  items += corte() + `<tr style="background:#1A1816;color:#FAF8F4"><td style="text-align:center;color:#C4A77D">◆</td><td colspan="5" style="font-weight:600;font-style:italic;letter-spacing:.04em;font-family:'Fraunces',serif;padding:6px 10px">Alternativas de color${A.titulo ? ' ' + A.titulo : ''} · referenciales (no suman al total)</td></tr>`;
  A.materiales.forEach((k, j) => {
    const M = MAT[k];
    nVar++;
    if (j > 0) items += corte();
    items += `<tr style="background:#F2EDE3"><td></td><td colspan="5" style="font-weight:700;font-style:italic;color:#7A6649;padding:6px 12px"><strong>Variante ${nVar}:</strong> ${M.color} <span style="color:#A89580">(${M.mat})</span> <span style="color:#A89580">→ aplicada a ${A.aplicada || sec.nombre.toLowerCase()}</span></td></tr>`;
    let vt = 0;
    sec.grupos.forEach(g => {
      const r = grupoEntero(g, M), t = g.piezas[0];
      vt += r.total;
      const [cab, resto] = g.titulo.split(' · ');
      items += `<tr style="border-bottom:1px solid #F0ECE6"><td style="${TD}">1</td><td style="vertical-align:top;padding:9px 10px;line-height:1.4"><strong style="color:#1A1816">${cab}</strong>${resto ? ' · ' + resto : ''}${subLinea(g.resumen ? 'Mismas piezas: ' + g.resumen : '')}</td><td style="${TD}">${m(t[3])}</td><td style="${TD}">${m2Celda(m(t[4]), r.cm2)}</td><td style="${TDN}"><span style="color:#1A1816;font-weight:700">${USD(r.total)}</span></td><td style="${TD}">${gris}</td></tr>`;
      resumen.push([sec.nombre + ' / ' + g.titulo + ' (' + M.color + ')', r.total]);
    });
    const corto = A.corto || sec.nombre.toLowerCase();
    items += `<tr style="background:#EDE5D0;border-top:1.5px solid #C4A77D"><td colspan="4" style="text-align:right;font-style:italic;color:#5A4A35;padding:7px 12px;font-weight:600;font-size:10px">Subtotal Variante ${nVar} · ${corto}</td><td style="${NW}text-align:center;font-weight:600;color:#5A4A35">${USD(vt)}</td><td></td></tr>`;
    items += `<tr style="background:#E6DCC4"><td colspan="4" style="text-align:right;color:#1A1816;padding:8px 12px;font-weight:700;font-size:10.5px;letter-spacing:.02em">TOTAL ELIGIENDO VARIANTE ${nVar}</td><td style="${NW}text-align:center;font-weight:700;color:#1A1816;font-size:11px">${USD(otrasU + vt)}</td><td style="${NW}text-align:center;font-weight:700;color:#1A1816;font-size:11px">${arsCelda(FLETE)}</td></tr>`;
    const cuenta = [corto + ' ' + USD(vt)].concat(otras.map(x => x.nombre.toLowerCase() + ' ' + USD(x.total)));
    if (FLETE > 0) cuenta.push('flete y colocación ' + ARS(FLETE));
    items += `<tr><td colspan="6" style="text-align:right;font-size:9px;font-style:italic;color:#7A6649;padding:4px 12px 9px;line-height:1.4">= ${cuenta.join(' + ')}</td></tr>`;
    resumen.push(['TOTAL eligiendo variante ' + nVar + ' (' + M.color + ')', otrasU + vt]);
  });
});

const fechaDMY = (D.fecha || '').split('-').reverse().join('/');
// Sin N° (se cotizó por el chat, sin pasar por la calculadora) dice solo "Presupuesto": no se inventa un N°.
const TITULO = D.nro ? 'Presupuesto N° ' + D.nro : 'Presupuesto';
const B = '<b style="color:#C4A77D">●</b>';
const H = (t, primero) => `<div style="font-family:'Fraunces',serif;font-weight:600;color:#1A1816;font-size:11px;letter-spacing:.04em;margin:${primero ? '0 0 6px' : '14px 0 6px'};border-bottom:1px solid rgba(196,167,125,.35);padding-bottom:4px">${t}</div>`;
const html = `<!DOCTYPE html><html><head><meta charset="UTF-8"><title>BlackStones · ${TITULO}</title>
<style>
@page{size:A4 portrait;margin:10mm}
*{margin:0;padding:0;box-sizing:border-box;-webkit-print-color-adjust:exact !important;print-color-adjust:exact !important}
body{font-family:Arial,sans-serif;color:#1A1816;font-size:11px;background:#fff}
table{width:100%;border-collapse:collapse;break-inside:auto}
td,th{padding:5px 8px}
tr{break-inside:avoid;page-break-inside:avoid}
tbody.g{break-inside:avoid;page-break-inside:avoid}
.notes-block{break-inside:avoid;page-break-inside:avoid}
.cierre{break-inside:avoid;page-break-inside:avoid}
</style></head><body>
<div style="background:#1A1816;padding:16px 20px">
  <div style="font-size:20px;font-weight:700;color:#FAF8F4">BlackStones</div>
  <div style="font-size:9px;color:#C4A77D;margin-top:2px">M A R M O L E R Í A  ·  Av. Juan Bautista Alberdi 3575 · CABA  ·  +54 9 11 2468-5820  ·  contacto@blackstones.com.ar  ·  blackstones.com.ar</div>
</div>
<div style="height:3px;background:#C4A77D"></div>
<div style="background:#FAF8F4;padding:8px 12px;font-size:11px;display:flex;justify-content:space-between">${D.opcion ? `<div><b>${TITULO}</b> <span style="color:#7A6649">· ${D.opcion}</span></div>` : `<b>${TITULO}</b>`}<span>${D.fecha}</span></div>
<table style="margin:8px 0"><tr><td><b>CLIENTE:</b> ${D.cliente || '—'}</td><td><b>DNI/CUIT:</b> ${D.dni || '—'}</td></tr><tr><td><b>DIRECCIÓN:</b> ${D.direccion || '—'}</td><td><b>CELULAR:</b> ${D.celular || '—'}</td></tr></table>
<table><thead><tr style="background:#1A1816;color:#FAF8F4"><th style="text-align:center;font-size:10px;width:6%">CANT</th><th style="text-align:left;font-size:10px;width:44%;padding-left:10px">DETALLE</th><th style="text-align:center;font-size:10px;width:10%">L (m)</th><th style="text-align:center;font-size:10px;width:12%">A (m)</th><th style="text-align:center;font-size:10px;width:15%">USD</th><th style="text-align:center;font-size:10px;width:13%">PESOS $</th></tr></thead><tbody>${items}</tbody></table>
<div style="margin-top:12px;padding:8px;background:#FAF8F4;border-radius:4px;font-size:10px"><b>Tipo de cambio referencia${D.dolar > 0 ? ' al ' + fechaDMY : ''}:</b> ${D.dolar > 0 ? `USD 1 = ${ARS(D.dolar)} (Dólar Oficial Venta). Los importes en USD se convierten a esta cotización; sujeto al valor del día de pago.` : 'consultar al momento del pago'}</div>
<div class="cierre">
<div class="notes-block" style="margin-top:12px;padding:14px 16px;background:#FAF8F4;border-radius:4px;font-size:10px;color:#3A332E;line-height:1.5">
  ${H('FORMA DE PAGO Y PLAZOS', true)}
  <div style="margin-bottom:4px"><b>Con muebles listos para medir: seña del 50 %.</b> <b>Sin muebles listos: seña del 70 %.</b> Saldo restante contra entrega en obra.<br><span style="color:#6B6560;font-style:italic">La fabricación se inicia una vez acreditada la seña.</span></div>
  <div style="margin-bottom:4px">${B} Si transcurren <b>30 días desde la seña</b> y los muebles aún no están instalados y nivelados, deberá abonarse el saldo pendiente del material.</div>
  <div style="margin-bottom:4px">${B} <b>Cancelación por parte del cliente:</b> la devolución de la seña estará sujeta al estado del pedido. Se descontarán los gastos efectivamente generados (reserva/compra de material, traslados, medición, fabricación o almacenamiento).</div>
  <div>${B} Los servicios pendientes podrán actualizarse si el trabajo se demora por causas atribuibles al cliente.</div>
  ${H('ALCANCE DEL PRESUPUESTO')}
  <div style="margin-bottom:4px">${B} Incluye la <b>fabricación</b> de los trabajos detallados <b>(con las medidas indicadas)</b> y <b>zócalos perimetrales de hasta 5 cm</b> de altura si el cliente lo requiere.</div>
  <div style="margin-bottom:4px">${B} El <b>traslado e instalación</b> quedan cubiertos únicamente si están <b>detallados en este presupuesto</b>; de no figurar, se cotizan aparte según la zona.</div>
  <div style="margin-bottom:4px">${B} No incluye trabajos de plomería ni instalación de equipos eléctricos como anafes, campanas, hornos u otros artefactos.</div>
  <div>${B} No incluye subida de piezas por escalera; este servicio se cotiza por separado en función del piso y la complejidad de acceso.</div>
  ${H('MEDICIONES Y AJUSTES')}
  <div style="margin-bottom:4px">${B} Cuando las medidas son provistas por el cliente, los valores quedan sujetos a verificación. Toda diferencia de superficie detectada en obra se ajustará en el presupuesto final según los m² reales.</div>
  <div>${B} La medición técnica en obra se realiza con los muebles bajo mesada ya instalados y nivelados, y los trabajos de albañilería de la cocina finalizados. Si al concurrir no se reúnen estas condiciones, una segunda visita de medición se factura por separado.</div>
  ${H('MATERIALES Y MUESTRAS')}
  <div style="margin-bottom:4px">${B} El granito y el mármol son rocas naturales y, como tales, presentan variaciones de color, tono, vetas, poros y otras características inherentes a su formación geológica. Estas variaciones <b>no constituyen defectos</b> de fabricación ni de calidad, y son parte del valor estético del material.</div>
  <div style="margin-bottom:4px">${B} Las muestras físicas y digitales son orientativas: representan a escala reducida un sector de la placa y no implican uniformidad estricta con el suministro real.</div>
  <div>${B} El <b>granito no cuenta con garantía de fábrica</b> por sus características naturales. Las piedras industrializadas (cuarzo, sinterizadas) mantienen las garantías otorgadas por el fabricante de origen.</div>
  ${H('INSTALACIÓN')}
  <div style="margin-bottom:4px">${B} Las instalaciones se realizan en <b>horario laboral, de lunes a viernes</b>.</div>
  <div>${B} Si por causas atribuibles al cliente la instalación no puede concluirse en la fecha pactada, la reprogramación implica un costo adicional de visita.</div>
</div>
<div style="text-align:center;font-size:8px;color:#6B6560;margin-top:12px;padding-top:8px;border-top:1px solid #F2EDE3">BlackStones Marmolería  ·  Cel: 11 2468-5820  ·  Of: 7536-1961  ·  contacto@blackstones.com.ar  ·  Av. J.B. Alberdi 3575, CABA  ·  blackstones.com.ar</div>
</div>
</body></html>`;

// El pie va pegado a las condiciones, así nunca queda solo en una hoja. Y si achicando
// apenas (hasta el 95 %) el presupuesto entra en una hoja menos, sale achicado: no queda
// una última hoja casi vacía.
const hojas = pdf => (pdf.toString('latin1').match(/\/Type\s*\/Page\b/g) || []).length;
(async () => {
  const b = await chromium.launch();
  const p = await b.newPage();
  await p.setContent(html, { waitUntil: 'load' });
  const imprimir = scale => p.pdf({ printBackground: true, preferCSSPageSize: true, scale });
  let escala = 1, pdf = await imprimir(1);
  const n = hojas(pdf);
  for (let s = 99; n > 1 && s >= 95; s--) {
    const otro = await imprimir(s / 100);
    if (hojas(otro) < n) { pdf = otro; escala = s / 100; break; }
  }
  fs.writeFileSync(SALIDA, pdf);
  await b.close();
  for (const [k, v] of resumen) console.log(k.padEnd(60), USD(v));
  if (FLETE > 0) console.log('Flete y colocación'.padEnd(60), ARS(FLETE));
  console.log(`${hojas(pdf)} hojas` + (escala < 1 ? `, achicado al ${Math.round(escala * 100)} %` : ''));
})().catch(e => { console.error(e); process.exit(1); });
