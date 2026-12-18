<?php
// ============================================================
// /presupuestos/tablero.php — Tablero de obras
// ============================================================
// Las obras entran solas: una tarjeta por cada presupuesto "aprobado".
// Cinco etapas, una a la vez, con sus pestañas arriba (desde el 17/12/2026 no hay
// vista en columnas). La tarjeta se arrastra a la pestaña de otra etapa, o se
// avanza con el botón Siguiente.
// Datos y reglas: /calculadora/api/tablero.php
//
// Acceso: sesión de auth_check.php + permiso 'tablero' (ver AUTH_PERMISOS).
// ============================================================

require_once __DIR__ . '/../calculadora/auth_check.php';

// Sin sesión va al login; con sesión pero sin permiso, a la primera pantalla de su rol.
auth_exigir_pagina('tablero');

header('Cache-Control: no-cache, no-store, must-revalidate');
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<title>BlackStones · Tablero de obras</title>

<link rel="icon" type="image/png" sizes="96x96" href="../favicon/favicon-96x96.png" />
<link rel="icon" type="image/svg+xml" href="../favicon/favicon.svg" />
<link rel="apple-touch-icon" sizes="180x180" href="../favicon/apple-touch-icon.png" />
<link rel="shortcut icon" href="../favicon/favicon.ico" />
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;1,9..144,400&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}

/* === DESIGN TOKENS (los mismos del hub de presupuestos) === */
:root{
  --bg:#FAF8F4;--card:#FFFFFF;--card-alt:#F5F0E5;
  --text:#1A1816;--text2:#5A4A35;--text3:#7A6850;
  --border:#E5DECF;--border-soft:#F0EAD8;
  --dk:#1A1816;--dk2:#2A2522;--gd:#C4A77D;--gdd:#7A6649;
  --gr:#1A7A3C;--gr-soft:#E4F4E8;--cr:#FAF8F4;
  --red:#B03A3A;--red-soft:#FBEAEA;--amb:#8A5A0B;--amb-soft:#FBF1DC;
  --gd-soft:rgba(196,167,125,.10);
  --shadow-sm:0 1px 2px rgba(26,24,22,.04);
  --shadow:0 2px 10px rgba(26,24,22,.06);
  --shadow-lg:0 12px 32px rgba(26,24,22,.14);
  --radius:10px;--radius-sm:6px;
}
[data-theme="dark"]{
  --bg:#0A0907;--card:#16140F;--card-alt:#1F1B14;
  --text:#F5F0E5;--text2:#C4B596;--text3:#9C8A6E;
  --border:#2D2820;--border-soft:#221E18;
  --gr:#34D670;--gr-soft:#0E2A18;
  --red:#E26666;--red-soft:#2A1414;--amb:#E8B95C;--amb-soft:#3A2A14;
  --gd-soft:rgba(196,167,125,.12);
  --shadow-sm:0 1px 2px rgba(0,0,0,.4);
  --shadow:0 2px 10px rgba(0,0,0,.5);
  --shadow-lg:0 12px 32px rgba(0,0,0,.6);
}

body{font-family:'Manrope',sans-serif;background:var(--bg);color:var(--text);font-size:14px;line-height:1.45;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}
html{overflow-x:hidden}
button{font-family:inherit;color:inherit}
/* Al tocar: sin el destello gris del navegador ni la espera del doble toque. */
a,button,input,.toggle{-webkit-tap-highlight-color:transparent;touch-action:manipulation}
/* Con teclado, se ve dónde está el foco. */
button:focus-visible,a:focus-visible,.toggle:focus-visible{outline:2px solid var(--gd);outline-offset:2px}

/* === HEADER + TABS (idénticos al hub) === */
.header{background:var(--dk);padding:16px 24px;display:flex;justify-content:space-between;align-items:center}
.header h1{font-family:'Fraunces',serif;color:var(--cr);font-size:1.4rem;font-weight:600}
.header span{color:var(--gd);font-size:.65rem;font-weight:600;letter-spacing:.12em;text-transform:uppercase}
.header .h-right{display:flex;align-items:center;gap:16px}
.gold-line{height:3px;background:var(--gd)}
.toggle{width:50px;height:28px;background:var(--dk2);border-radius:14px;cursor:pointer;position:relative;border:1px solid var(--gd)}
.toggle::after{content:'☀️';position:absolute;left:3px;top:2px;width:22px;height:22px;font-size:13px;display:flex;align-items:center;justify-content:center;transition:transform .3s;background:var(--card);border-radius:50%}
[data-theme="dark"] .toggle::after{content:'🌙';transform:translateX(22px)}
.logout-link{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;color:var(--gd);opacity:.5;text-decoration:none;border-radius:50%}
.logout-link svg{width:14px;height:14px}
/* Los efectos al pasar el mouse van solo donde hay mouse: en pantallas táctiles quedaban "pegados" después de tocar. */
@media(hover:hover){.logout-link:hover{opacity:1;color:var(--cr)}}
.h-tabs{background:var(--dk);display:flex;align-items:center;padding:0 24px;border-top:1px solid rgba(196,167,125,.12);overflow-x:auto;scrollbar-width:thin;scrollbar-color:var(--gd) transparent}
.h-tabs a{color:var(--gd);opacity:.55;text-decoration:none;font-size:.7rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;padding:11px 18px;white-space:nowrap;border-bottom:2px solid transparent}
@media(hover:hover){.h-tabs a:hover{opacity:1;color:var(--cr)}}
.h-tabs a.active{opacity:1;color:var(--gd);border-bottom-color:var(--gd)}
/* Encabezado en celulares angostos: el nombre no empuja a los botones fuera de la pantalla. */
.header>div{min-width:0}
.header h1{white-space:nowrap}
@media(max-width:380px){
  .header h1{font-size:1.15rem}
  .header img{height:30px!important}
  .header .h-right{gap:8px}
}

/* === TABLERO === */
.wrap{max-width:1480px;margin:0 auto;padding:20px 20px 60px}
.aviso{color:var(--text2);font-size:13.5px;padding:40px 16px;text-align:center;line-height:1.6}
.aviso b{color:var(--text)}

/* === MODO UNA FICHA (embebida en el calendario): sin encabezado, sin columnas, solo la ficha === */
.solo body{background:var(--card)}
.solo .header,.solo .h-tabs,.solo .gold-line,.solo .tope,.solo .avisos-g,.solo .col-tabs,
.solo .col-h,.solo .col-barra,.solo .col-filtros,.solo .col-sep,.solo .col-sem,.solo .c-prox{display:none!important}
.solo .board .col{max-height:none;overflow:visible}
.solo .wrap{padding:0;max-width:none}
.solo .board{display:block;overflow:visible;padding:0}
.solo .col{display:block!important;background:none;border:none;padding:0;min-height:0}
.solo .card{margin:0;box-shadow:none;cursor:default}
.solo .aviso{padding:30px 10px}
/* En el calendario el historial va a la izquierda de la ficha, siempre a la vista: acá adentro no se repite. */
.solo .c-hist{display:none}
/* Las notas de la ficha y de su contrato, debajo de la ficha (dueño, 10/12/2026). Un recuadro como el del historial de
   esa ventana, con sus mismos rótulos chicos en mayúsculas; el texto, del tamaño del de la ficha, un renglón por línea. */
.solo-notas{margin-top:14px;padding:12px 14px;border:1px solid var(--border-soft);border-radius:var(--radius-sm)}
.solo-notas .sn-t{font-size:11px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:var(--text3)}
.solo-notas .sn-x{margin-top:5px;font-size:14px;font-weight:500;line-height:1.5;color:var(--text);overflow-wrap:anywhere}
.solo-notas .sn-x div+div{margin-top:3px}
.solo-notas .sn-x+.sn-t{margin-top:14px}

/* === BUSCADOR === */
.tope{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:16px}
.tope-d{display:flex;align-items:center;gap:16px}
.tope-b{display:flex;align-items:center;gap:8px}
.vista-b{padding:7px 12px;border:1px solid var(--border);border-radius:999px;background:var(--card);font-size:12.5px;font-weight:700;color:var(--text2);cursor:pointer;white-space:nowrap}
@media(hover:hover){.vista-b:hover{border-color:var(--gd);color:var(--text)}}
.hoy{font-size:13.5px;color:var(--text3);white-space:nowrap}
.hoy b{font-weight:600;color:var(--text2)}
/* "Abrir todas / Plegar": sin marco (hasta el 17/12/2026 el único control con marco era el interruptor de vista). */
.vista-b.quieto{border-color:transparent;background:none;padding-left:8px;padding-right:8px}
/* "⋯" de la barra: lo que se usa de vez en cuando (exportar, archivadas, papelera). */
.tope-mas{position:relative}
.tope-mas-b{display:inline-flex;align-items:center;justify-content:center;gap:3px;width:32px;height:32px;padding:0;border:none;border-radius:50%;background:none;cursor:pointer}
.tope-mas-b[hidden]{display:none} /* sin esto, el display de arriba le gana al atributo hidden */
.tope-mas-b i{width:3.5px;height:3.5px;border-radius:50%;background:var(--text3)}
.tope-mas-b[aria-expanded="true"]{background:var(--card-alt)}
.tope-mas-b[aria-expanded="true"] i{background:var(--text)}
@media(hover:hover){.tope-mas-b:hover{background:var(--card-alt)}.tope-mas-b:hover i{background:var(--text)}.vista-b.quieto:hover{border-color:transparent;color:var(--text)}}
.tope-menu{position:absolute;right:0;top:calc(100% + 6px);z-index:60;min-width:200px;padding:6px;border:1px solid var(--border);border-radius:var(--radius);background:var(--card);box-shadow:var(--shadow-lg)}
.tope-menu[hidden]{display:none}
.tope-menu button{display:block;width:100%;padding:9px 12px;border:none;border-radius:var(--radius-sm);background:none;font-family:inherit;font-size:13.5px;font-weight:600;color:var(--text);text-align:left;white-space:nowrap;cursor:pointer}
.tope-menu button[hidden]{display:none}
@media(hover:hover){.tope-menu button:hover{background:var(--card-alt)}}
/* Fecha de hoy y semana en curso: versión larga en pantallas anchas, corta en celular. */
.hoy .f-c,.hoy .s-c{display:none}
.hoy .sem{color:var(--text3);font-weight:500}
/* "Sin conexión" (tablero en vivo, 17/12/2026): va en el lugar de la semana mientras el servidor no contesta. Rojo, porque
   frena: lo que se ve puede estar viejo y lo que se toque no se guarda. */
.hoy .vivo-off{color:var(--red);font-weight:700}
@media(max-width:699px){
  .hoy .f-l,.hoy .s-l{display:none}
  .hoy .f-c,.hoy .s-c{display:inline}
}
.buscar{display:flex;align-items:center;gap:10px;flex:1;min-width:0;position:relative}
.buscar input{width:100%;max-width:380px;padding:10px 38px 10px 14px;border:1px solid var(--border);border-radius:999px;background:var(--card);color:var(--text);font-family:inherit;font-size:14px;outline:none;-webkit-appearance:none;appearance:none}
.buscar input::-webkit-search-cancel-button{display:none}
.buscar input:focus{border-color:var(--gd);box-shadow:0 0 0 3px var(--gd-soft)}
.buscar input.activo{border-color:var(--gd);background:var(--gd-soft);font-weight:600}
.buscar button{margin-left:-46px;width:30px;height:30px;border:none;border-radius:50%;background:none;font-size:20px;line-height:1;color:var(--text3);cursor:pointer;flex-shrink:0}
@media(hover:hover){.buscar button:hover{color:var(--text)}}
.buscar span{font-size:12.5px;color:var(--text3);font-weight:600;white-space:nowrap}

/* === COLOR DE CADA ETAPA ===
   El mismo color en la columna, la tarjeta, la pestaña del celular y el
   botón que lleva a esa etapa. Se aprende una vez y se reconoce de lejos. */
:root{--et:var(--gd);--et-soft:var(--gd-soft);--et-on:#fff}
[data-theme="dark"]{--et-on:#14110D}
/* Contraste medido (WCAG 1.4.3, 20/11/2026): Por fabricar y Por archivar se oscurecieron apenas para que el
   texto blanco sobre el color de la etapa llegue a 4,5:1 (antes 4,24 y 4,14). El color de la etapa no se usa
   como texto sobre el carril teñido: ahí no llega. */
.et-medir{--et:#2F6DB5;--et-soft:rgba(47,109,181,.11)}
.et-cortar{--et:#4B5563;--et-soft:rgba(75,85,99,.12)}
.et-fabricar{--et:#AC6309;--et-soft:rgba(172,99,9,.12)}
.et-instalar{--et:#7A52B3;--et-soft:rgba(122,82,179,.11)}
.et-archivar{--et:#1A7A3C;--et-soft:rgba(26,122,60,.11)}
.et-retiro{--et:#14808A;--et-soft:rgba(20,128,138,.11)}
[data-theme="dark"] .et-medir{--et:#6AA5E8;--et-soft:rgba(106,165,232,.14)}
[data-theme="dark"] .et-cortar{--et:#A8B3C4;--et-soft:rgba(168,179,196,.14)}
[data-theme="dark"] .et-fabricar{--et:#E8A548;--et-soft:rgba(232,165,72,.14)}
[data-theme="dark"] .et-instalar{--et:#B594E6;--et-soft:rgba(181,148,230,.14)}
[data-theme="dark"] .et-archivar{--et:#34D670;--et-soft:rgba(52,214,112,.13)}
[data-theme="dark"] .et-retiro{--et:#4FC4C4;--et-soft:rgba(79,196,196,.13)}

.col-tabs{display:none}
.board{display:grid;grid-template-columns:repeat(var(--ncols,5),minmax(200px,1fr));gap:16px;align-items:start;overflow-x:auto;padding-bottom:4px}
/* CADA ETAPA, SU CARRIL (comentario del dueño, 19/11/2026: "si todas las etapas tienen el mismo color, todo parece parte
   de lo mismo y hay que forzar el orden en vez de que venga natural"). El color de la etapa tiñe la columna entera, muy
   suave, y vuelve en su línea de arriba y en su contador. Así el ojo separa cinco carriles sin leer nada; las fichas
   siguen blancas y sin color propio, que es lo que evitaba el empaste. La primera línea es para navegadores sin color-mix.
   Desde el 17/12/2026 no hay vista en columnas (dueño: "sacamos la vista kanban"): el tablero se ve siempre por etapa
   y el carril no se ve en ninguna pantalla (lo tapan las reglas de la vista por etapa, más abajo, y las del modo una
   ficha). Queda como la base que esas reglas pisan; el color de la etapa lo dice su pestaña. */
.col{background:var(--card-alt);background:color-mix(in srgb,var(--et) 11%,var(--bg));border-top:3px solid var(--et);border-radius:var(--radius);padding:12px;min-height:120px;transition:background .15s,opacity .15s}
[data-theme="dark"] .col{background:color-mix(in srgb,var(--et) 13%,var(--bg))}
.col-h{display:flex;align-items:center;justify-content:space-between;padding:2px 4px 12px}
.col .card:last-child{margin-bottom:0}
/* Papelera: lista de fichas borradas, cada una con su botón para recuperarla */
.pap{margin-top:12px;border:1px solid var(--border);border-radius:var(--radius-sm);max-height:52vh;overflow-y:auto}
.pap-f{display:flex;align-items:center;gap:12px;padding:10px 12px;border-top:1px solid var(--border-soft)}
.pap-f:first-child{border-top:none}
.pap-f>div{flex:1;min-width:0}
.pap-f b{display:block;font-size:14px;color:var(--text);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.pap-f small{display:block;margin-top:2px;font-size:12px;color:var(--text3);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.pap-f button{flex-shrink:0;padding:8px 14px;border:1px solid var(--gr);border-radius:999px;background:var(--card);font-family:inherit;font-size:13px;font-weight:700;color:var(--gr);cursor:pointer}
.pap-f button:disabled{opacity:.6;cursor:default}
/* Notebooks chicas: el margen de la página, un poco más chico. (Se pensó para las columnas angostas de la vista en
   columnas, que ya no existe, y se dejó para que nada cambie de medida. El mismo bloque achicaba el relleno de la
   ficha, pero la regla de .card de más abajo lo pisaba y no aplicaba: medido el 17/12/2026, se sacó.) */
@media(min-width:1100px) and (max-width:1279px){
  .wrap{padding:16px 16px 48px}
}
/* EL ORDEN DE LECTURA DEL TABLERO (barrido de diseño, 19/11/2026). Tres escalones, y cada uno pesa distinto:
     1. la etapa: el título de la columna, lo más grande de la pantalla, con su contador;
     2. el tramo de la cola: un rótulo en tinta con una raya ("Ya medidas", "Necesitan medirse", cada semana de entrega);
     3. la ficha: quién, qué, cómo está. La próxima de cada etapa lleva el único marco de color.
   El color de la etapa va una sola vez por columna (la línea de arriba) y en la ficha próxima. */
.col-h h2{font-family:'Fraunces',serif;font-size:18px;font-weight:600;letter-spacing:-.01em;line-height:1.2}
.col-n{min-width:26px;padding:1px 8px;border-radius:999px;background:color-mix(in srgb,var(--et) 16%,transparent);color:var(--text);font-size:13px;font-weight:800;text-align:center;font-variant-numeric:tabular-nums}
.col-vacia{color:var(--text2);font-size:13px;text-align:center;padding:22px 8px}

/* === ARRASTRE: qué se ve mientras hay una tarjeta en el aire ===
   puede  → columna a la que se puede soltar: se enciende en su color
   bloq   → falta algún tilde para llegar ahí: se apaga, y en rojo si se pasa por encima
   origen → de dónde salió */
.col.puede{background:var(--et-soft);outline:2px dashed var(--et);outline-offset:2px}
.col.puede.drop{outline:3px solid var(--et);background:color-mix(in srgb,var(--et) 20%,var(--card-alt))}
.col.bloq{opacity:.5}
.col.bloq.drop{opacity:1;outline:3px solid var(--red);outline-offset:2px;background:var(--red-soft)}
.col.origen{opacity:.8}
.slot{border:2px dashed var(--et);border-radius:var(--radius);padding:14px 10px;margin-bottom:10px;text-align:center;font-size:13px;font-weight:700;color:var(--text);background:var(--card)}
.slot.bloq{border-color:var(--red);color:var(--red);background:var(--card)}

/* Retiro en local: cuadro aparte, debajo de las columnas */
#aparte{margin-top:14px}
#aparte .col{min-height:0}
#aparte .cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(290px,1fr));gap:10px;align-items:start}
#aparte .card{margin-bottom:0}

/* === TARJETA === */
.card{position:relative;background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:14px;margin-bottom:8px;box-shadow:var(--shadow-sm);cursor:grab;user-select:none;-webkit-user-select:none;-webkit-touch-callout:none;transition:border-color .12s,box-shadow .12s}
/* FICHA PLEGADA: dos o tres renglones. Se abre al tocarla; la flechita de la abierta la vuelve a plegar. */
.card.plegada{padding:12px 14px;cursor:pointer}
.card.plegada .c-id{font-size:14.5px;letter-spacing:-.005em}
/* LAS VOCES DE LA FICHA CERRADA. Cada renglón tiene la suya, para que no se lea todo igual:
     1. quién     → N° y nombre: tinta, negrita, lo más grande de la ficha;
     2. qué       → material: tinta, liso, un punto menos;
     3. cómo está → una fila corta: la fecha en texto, y pastilla solo si algo pide atención.
   La nota fue la cuarta voz hasta el 25/11/2026. Desde ese día se lee con "Ver notas", en los tres puntitos, o
   tocando la notita que va a su lado cuando hay alguna, y la ficha no la muestra: ni cerrada ni abierta. */
.card.plegada .c-mat{color:var(--text);font-size:12.5px;font-weight:500;margin-top:2px}
.c-mat.falta{color:var(--text3)}
/* LA FILA DE ETIQUETAS (barrido de diseño, 19/11/2026). Tres voces, de menos a más:
     dato      → texto liso: la fecha, el contador de tildes;
     hecho     → verde con tilde, sin fondo;
     atención  → pastilla suave, ámbar (falta confirmar, vence pronto) o roja (atrasada, sin turno, plazo vencido).
   El fondo de color queda solo para lo que pide una acción: así se ve qué ficha tiene algo, no un tablero entero pintado. */
.c-res{display:flex;flex-wrap:wrap;align-items:center;gap:5px 9px;margin-top:8px}
.c-res .r{max-width:100%;overflow:hidden;text-overflow:ellipsis;color:var(--text2);font-size:12px;font-weight:600;line-height:20px;white-space:nowrap;font-variant-numeric:tabular-nums}
.c-res .r.rojo,.c-res .r.amb.pide,.c-res .r.hoy,.c-res .r.lista{padding:0 8px;border-radius:999px;font-weight:700}
.c-res .r.rojo{background:var(--red-soft);color:var(--red)}
.c-res .r.amb{color:var(--amb);font-weight:700}          /* "Vence el…": un dato en ámbar, sin fondo */
.c-res .r.amb.pide{background:var(--amb-soft)}           /* "Falta confirmar": pide una acción, lleva pastilla */
/* "Hoy" va en tinta (el contraste más fuerte de la ficha), no en dorado: el dorado es de la misma familia que el ámbar
   de "atención" y que el naranja de Por fabricar, y tres avisos distintos en un mismo tono no se distinguen de un vistazo. */
.c-res .r.hoy{background:var(--dk);color:var(--cr)}
[data-theme="dark"] .c-res .r.hoy{background:var(--cr);color:#1A1816}
/* Lo hecho es lo normal: letra en tinta y solo el tilde en verde. El verde con fondo queda para "Lista para pasar". */
.c-res .r.ok{color:var(--text2);font-weight:600}
.c-res .r.ok:not(.lista)::before{content:'✓';margin-right:5px;color:var(--gr);font-weight:800}
.c-res .r.lista{background:var(--gr-soft);color:var(--gr)}

.c-plegar{position:absolute;top:8px;right:8px;width:28px;height:28px;border:none;border-radius:50%;background:none;cursor:pointer;z-index:1}
.c-plegar::before{content:'';position:absolute;left:10px;top:12px;width:7px;height:7px;border-left:2px solid var(--text3);border-top:2px solid var(--text3);transform:rotate(45deg)}
@media(hover:hover){.c-plegar:hover{background:var(--card-alt)}}
.card:not(.plegada) .c-id{padding-right:28px}
.fantasma .c-plegar{display:none}
/* Tres puntitos arriba a la derecha (dueño, 18/11/2026): abren un menú para copiar el N°, el teléfono o la dirección.
   No ocupan lugar en la ficha. En la ficha abierta van al lado del botón de plegar. */
.c-menu{position:absolute;top:8px;right:8px;width:28px;height:28px;padding:0;border:none;border-radius:50%;background:none;cursor:pointer;z-index:1;display:inline-flex;align-items:center;justify-content:center;gap:3px}
.c-menu i{width:3.5px;height:3.5px;border-radius:50%;background:var(--text3)}
@media(hover:hover){.c-menu:hover{background:var(--card-alt)}.c-menu:hover i{background:var(--text)}}
.card:not(.plegada) .c-menu{right:38px}
.card.plegada .c-id{padding-right:28px}
.card.con-menu:not(.plegada) .c-id{padding-right:62px}
.fantasma .c-menu{display:none}
/* La ficha tiene notas (la suya o la de su contrato): una notita al lado de los tres puntitos. Tocarla abre las
   notas directo, sin pasar por el menú. Las notas ya no se leen en la ficha (dueño, 25/11/2026). Primero fue un
   punto negro sobre los tres puntitos; el dueño pidió algo mejor y eligió esta entre tres propuestas. */
.c-nt{position:absolute;top:8px;right:38px;width:28px;height:28px;padding:0;border:none;border-radius:50%;background:none;color:var(--text2);cursor:pointer;z-index:1;display:inline-flex;align-items:center;justify-content:center}
.c-nt svg{width:16px;height:16px;display:block}
@media(hover:hover){.c-nt:hover{background:var(--card-alt);color:var(--text)}}
.card:not(.plegada) .c-nt{right:68px}
.card.con-nt.plegada .c-id{padding-right:58px}
.card.con-nt:not(.plegada) .c-id{padding-right:92px}
.fantasma .c-nt{display:none}
.menu-c{position:fixed;z-index:60;min-width:230px;max-width:min(330px,calc(100vw - 16px));max-height:calc(100vh - 16px);max-height:calc(100dvh - 16px);overflow-y:auto;padding:6px;border:1px solid var(--border);border-radius:var(--radius);background:var(--card);box-shadow:var(--shadow-lg)}
.menu-c[hidden]{display:none}
.menu-c .mt{padding:6px 10px 4px;font-size:11px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:var(--text3)}
.menu-c button{display:grid;grid-template-columns:minmax(0,1fr) 18px;align-items:center;gap:1px 12px;width:100%;padding:9px 10px;border:none;border-radius:var(--radius-sm);background:none;font-family:inherit;text-align:left;color:var(--text);cursor:pointer}
.menu-c button span{grid-column:1;font-size:11.5px;color:var(--text3)}
.menu-c button b{grid-column:1;font-size:14px;font-weight:600;overflow-wrap:anywhere}
.menu-c button svg{grid-column:2;grid-row:1/3;width:16px;height:16px;color:var(--text3)}
@media(hover:hover){.menu-c button:hover{background:var(--card-alt)}.menu-c button:hover svg{color:var(--text)}}
.menu-c a.ir{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:10px;border-radius:var(--radius-sm);font-size:14px;font-weight:700;color:var(--text);text-decoration:none}
.menu-c button:not(.ac)+a.ir{margin-top:4px;border-top:1px solid var(--border-soft);border-radius:0;padding-top:12px}
.menu-c button:not(.ac)+a.ir:last-child{border-radius:0 0 var(--radius-sm) var(--radius-sm)} /* con "Ir a Relación-Contrato" debajo (15/12/2026), el de arriba no redondea abajo */
.menu-c a.ir span{color:var(--text3)}
/* "Ver notas": lo primero del menú */
.menu-c button.nt{display:block;padding:10px;font-size:14px;font-weight:700}
.menu-c button.nt+.mt,.menu-c button.nt+a.ir,.menu-c button.sw+.mt{margin-top:4px;border-top:1px solid var(--border-soft);border-radius:0;padding-top:12px}
/* "Cortando ahora" (dueño, 17/12/2026: "un switch binario", "abajo de la opción agregar notas"), y "Fabricando ahora" en
   Por fabricar (dueño, mismo día): se lee como "Ver notas" y a la derecha lleva el interruptor. Apagado, un riel con borde y la perilla a la izquierda; prendido, el riel lleno,
   en tinta (en crema con el tema oscuro, como la ficha prendida) y la perilla a la derecha. Entre "Ver notas" y este no
   va raya: los dos son de la ficha; la raya va debajo, como siempre. */
.menu-c button.sw{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:10px;font-size:14px;font-weight:700} /* el alto de renglón, el de "Ver notas": los dos renglones miden lo mismo */
.menu-c button.sw i{position:relative;flex:none;width:30px;height:18px;margin-right:-2px;border:1.5px solid var(--text3);border-radius:999px;transition:background-color .15s,border-color .15s}
.menu-c button.sw i::after{content:'';position:absolute;top:2px;left:2px;width:11px;height:11px;border-radius:50%;background:var(--text3);transition:transform .15s,background-color .15s}
.menu-c button.sw.on i{background:#1A1816;border-color:#1A1816}
.menu-c button.sw.on i::after{transform:translateX(12px);background:#FAF8F4}
[data-theme="dark"] .menu-c button.sw.on i{background:#FAF8F4;border-color:#FAF8F4}
[data-theme="dark"] .menu-c button.sw.on i::after{background:#1A1816}
@media(prefers-reduced-motion:reduce){.menu-c button.sw i,.menu-c button.sw i::after{transition:none}}
@media(hover:hover){.menu-c a.ir:hover{background:var(--card-alt)}}
/* "Imprimir plano" (dueño, 7/12/2026: "en los 3 puntitos del tablero agregar: copiar material, imprimir plano"). El
   material es un renglón más de "Copiar". Imprimir es una acción, como "Ir al calendario": las dos van juntas al
   final, con una sola raya arriba que las separa de lo que se copia. "Plazo de entrega" (dueño, 15/12/2026) es una
   acción más y va primera en ese grupo, e "Ir a Relación-Contrato" (mismo día) va última, debajo de "Ir al
   calendario": la raya va arriba de la primera acción, no entre una acción y otra. */
.menu-c button.ac{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:10px;font-size:14px;font-weight:700;line-height:inherit} /* el alto de renglón de "Ir al calendario": un botón no lo hereda solo, y sin las tipografías del sitio quedaba 3 px más bajo */
.menu-c button.ac svg{flex:none;margin-right:2px}
.menu-c button:not(.ac)+button.ac{margin-top:4px;border-top:1px solid var(--border-soft);border-radius:0;padding-top:12px}
.menu-c button:not(.ac)+button.ac:last-child{border-radius:0 0 var(--radius-sm) var(--radius-sm)}
/* Las hojas que se mandan a imprimir (imprimirPlanos). En la pantalla no existen; al imprimir, son lo único que sale:
   un plano por hoja, con un renglón arriba que dice de quién es. La hoja va acostada o parada según el plano (la
   orientación la pone imprimirPlanos, con @page) y el plano la llena: se achica o se agranda hasta entrar, sin
   deformarse (en papel, un plano chico agrandado se lee mejor que uno chico).
   El alto del plano: con todas las hojas para el mismo lado (.una, lo común: un solo plano), lo que deja una hoja A4,
   que es el papel de acá (190 mm útiles acostada y 277 parada, con 10 de margen, menos el renglón de arriba), y la
   segunda cuenta lo baja sola si el papel es más chico (al imprimir, 100vh es el alto útil de la primera hoja). Con
   hojas acostadas y paradas mezcladas esa cuenta no sirve, y va un alto fijo que entra también en papel carta. */
#hojas{display:none}
@media print{
  html.imprime,html.imprime body{background:#fff!important;margin:0!important;padding:0!important;height:auto!important;min-height:0!important;overflow:visible!important}
  html.imprime body>*:not(#hojas){display:none!important}
  html.imprime #hojas{display:block}
  #hojas .hoja{break-inside:avoid;page-break-inside:avoid;break-after:page;page-break-after:always}
  #hojas .hoja:last-child{break-after:auto;page-break-after:auto}
  #hojas .hoja[data-hoja="ac"]{page:hoja-ac}
  #hojas .hoja[data-hoja="pa"]{page:hoja-pa}
  #hojas .dato{display:flex;justify-content:space-between;gap:8mm;margin:0 0 3mm;font:500 10pt/1.3 'Manrope',Arial,sans-serif;color:#000;white-space:nowrap}
  #hojas .dato b{min-width:0;font-weight:700;overflow:hidden;text-overflow:ellipsis}
  #hojas .dato span{flex:none;display:flex;max-width:60%;min-width:0}
  #hojas .dato i{font-style:normal;min-width:0;overflow:hidden;text-overflow:ellipsis} /* el material: si no entra, se acorta él */
  #hojas .dato em{flex:none;font-style:normal} /* "Plano 2 de 3 · pág. 1 de 4": entero siempre */
  #hojas img{display:block;width:100%;object-fit:contain;object-position:center top}
  #hojas .hoja[data-hoja="ac"] img{height:178mm}
  #hojas .hoja[data-hoja="pa"] img{height:245mm}
  #hojas.una .hoja[data-hoja="ac"] img{height:min(178mm,calc(100vh - 12mm))}
  #hojas.una .hoja[data-hoja="pa"] img{height:min(262mm,calc(100vh - 12mm))}
}
@media(hover:hover){.card:hover{border-color:var(--gd);box-shadow:var(--shadow)}}
/* UNA SOLA MARCA POR FICHA (barrido de diseño, 19/11/2026). El borde izquierdo ya no repite el color de la etapa
   (la ficha está adentro de su columna): queda libre para decir una sola cosa. Algo la frena (atrasada, sin turno,
   se pisa) → barra roja a la izquierda; el motivo sigue en las etiquetas. */
.card.alerta,.card.sin-turno,.card.choque{box-shadow:inset 3px 0 0 var(--red),var(--shadow-sm)}
@media(hover:hover){.card.alerta:hover,.card.sin-turno:hover,.card.choque:hover{box-shadow:inset 3px 0 0 var(--red),var(--shadow)}}
/* el hueco que deja la tarjeta mientras viaja */
.card.arrastrando{background:var(--et-soft);border:2px dashed var(--et);box-shadow:none}
.card.arrastrando>*{visibility:hidden}
/* la tarjeta en el aire: toma el color de la etapa sobre la que está */
.fantasma{position:fixed;left:0;top:0;z-index:800;pointer-events:none;margin:0;border:2px solid var(--et);box-shadow:var(--shadow-lg);cursor:grabbing;transition:border-color .12s}
.fantasma .f-aviso{display:none;margin:-14px -14px 12px -14px;padding:7px 12px;border-radius:7px 7px 0 0;background:var(--et);color:var(--et-on);font-size:12.5px;font-weight:700}
.fantasma.va .f-aviso,.fantasma.bloq .f-aviso{display:block}
.fantasma.bloq{border-color:var(--red)}
.fantasma.bloq .f-aviso{background:var(--red);color:#fff}
/* con el dedo viaja una versión chica, debajo del dedo, para no tapar las pestañas */
.fantasma.mini>*:not(.f-aviso){display:none}
.fantasma.mini>.c-id,.fantasma.mini>.c-mat{display:block}
body.arrastre,body.arrastre *{cursor:grabbing!important}
/* al llegar a la etapa nueva, late una vez en el color de esa etapa; si no pudo pasar, sacude */
@keyframes llego{0%{transform:scale(1.04);box-shadow:0 0 0 0 var(--et)}55%{transform:none;box-shadow:0 0 0 9px transparent}100%{box-shadow:var(--shadow-sm)}}
@keyframes nope{0%,100%{transform:none}20%,60%{transform:translateX(-7px)}40%,80%{transform:translateX(7px)}}
.card.llego{animation:llego 1s ease-out;background:var(--et-soft)}
.card.nope{animation:nope .45s;border-color:var(--red)}
@media(prefers-reduced-motion:reduce){.card.llego,.card.nope{animation:none}}
/* EN VIVO (17/12/2026): la ficha que cambió en otra pantalla se marca un instante con el color de su etapa, un anillo que
   se abre y se apaga sin tocar su fondo ni sus marcas (por eso es un contorno y no una sombra). El color sale de la
   columna (--anillo), así también la que está en tinta lo lleva igual que las demás. Deslizarse a su lugar y aparecer lo
   hace la página (dibujarVivo). Con "reducir movimiento", nada se mueve ni se marca. */
.col{--anillo:var(--et)}
.card.vivo{animation:vivo .9s ease-out}
@keyframes vivo{0%{outline:2px solid var(--anillo);outline-offset:0}100%{outline:2px solid transparent;outline-offset:8px}}
@media(prefers-reduced-motion:reduce){.card.vivo{animation:none}}
.c-id{font-size:15px;font-weight:600;line-height:1.3;overflow-wrap:anywhere}
/* Lugar en la cola: 1, 2, 3… La 1 es la próxima a atender y va enmarcada en el color de la etapa. */
.c-pos{display:inline-flex;align-items:center;justify-content:center;min-width:20px;height:20px;padding:0 5px;margin-right:7px;border-radius:999px;border:1px solid var(--border);color:var(--text3);font-size:11.5px;font-weight:700;font-variant-numeric:tabular-nums;vertical-align:1px}
/* La próxima de la cola: el único marco en el color de la etapa, con un halo suave, y su número lleno.
   Si además algo la frena, conserva la barra roja. */
.card.primera{border-color:var(--et);box-shadow:0 0 0 3px var(--et-soft),var(--shadow-sm)}
.card.primera.alerta,.card.primera.sin-turno,.card.primera.choque{box-shadow:inset 3px 0 0 var(--red),0 0 0 3px var(--et-soft),var(--shadow-sm)}
@media(hover:hover){.card.primera:hover{border-color:var(--et)}}
.card.primera .c-pos{background:var(--et);border-color:var(--et);color:var(--et-on)}
.c-prox{margin-bottom:5px;color:var(--text2);font-size:10px;font-weight:800;letter-spacing:.1em;line-height:1.2;text-transform:uppercase}
.fantasma .c-prox{display:none}
/* "CORTANDO AHORA" (dueño, 17/12/2026: "si es on, la ficha cambia de color, al menos en el sin desplegar"; "cuidar siempre
   la estética en el cambio de color"; "debe ser distintivo para ubicar rápidamente cuál está en mesa de corte").
   La ficha cerrada se invierte entera: en claro va en tinta con la letra crema (la voz de "Hoy", que en el tablero ya es
   la del ahora) y en oscuro, en crema con la letra en tinta. No suma un color: adentro, rojo, ámbar y verde dicen lo
   suyo con los valores de su par (los del tema oscuro sobre la tinta, los del claro sobre la crema), medidos a 4,5:1.
   La ficha abierta lleva la misma inversión en su cabeza (N°, nombre y material, envueltos en .c-cab) y un marco del
   mismo color; el resto queda como siempre. Se prende y se apaga en los tres puntitos, y se apaga solo al marcar
   "Cortado" (dueño, mismo día: "cuando la ficha se marque como ya cortada, entonces debería volver a su color normal";
   "o sea, se desactivaría el switch on de cortando ahora") y al salir de Por cortar. El hueco que deja mientras se
   arrastra y la ficha en el aire se ven como los de cualquier ficha.
   "FABRICANDO AHORA" (dueño, mismo día: "lo del on/off que hicimos para por cortar también lo quiero para fabricar; en
   vez de cortando ahora, sería fabricando ahora") es lo mismo en Por fabricar: la clase .ahora pinta a las dos, y
   .cortando o .fabricando dicen cuál es. Se apaga solo al marcar "Fabricado" y al salir de Por fabricar. El color de la
   etapa adentro de la ficha (el número de la próxima) sigue la misma regla que el resto: sobre la tinta, el de la etapa
   en el tema oscuro (--et-tinta); sobre la crema, el del claro (--et-crema). */
.et-cortar{--et-tinta:#A8B3C4;--et-crema:#4B5563}
.et-fabricar{--et-tinta:#E8A548;--et-crema:#AC6309}
.card.ahora.plegada:not(.arrastrando),.card.ahora>.c-cab,.card.ahora:not(.plegada)>.c-plegar,.card.ahora:not(.plegada)>.c-menu,.card.ahora:not(.plegada)>.c-nt{
  --card:#1A1816;--card-alt:#2A2522;--text:#F5F0E5;--text2:#C4B596;--text3:#9C8A6E;--border:#2D2820;--border-soft:#221E18;
  --gr:#34D670;--gr-soft:#0E2A18;--red:#E26666;--red-soft:#2A1414;--amb:#E8B95C;--amb-soft:#3A2A14;--et:var(--et-tinta,#A8B3C4);--et-on:#14110D}
[data-theme="dark"] .card.ahora.plegada:not(.arrastrando),[data-theme="dark"] .card.ahora>.c-cab,[data-theme="dark"] .card.ahora:not(.plegada)>.c-plegar,[data-theme="dark"] .card.ahora:not(.plegada)>.c-menu,[data-theme="dark"] .card.ahora:not(.plegada)>.c-nt{
  --card:#FAF8F4;--card-alt:#F0EAD8;--text:#1A1816;--text2:#5A4A35;--text3:#7A6850;--border:#E5DECF;--border-soft:#F0EAD8;
  --gr:#1A7A3C;--gr-soft:#E4F4E8;--red:#B03A3A;--red-soft:#FBEAEA;--amb:#8A5A0B;--amb-soft:#FBF1DC;--et:var(--et-crema,#4B5563);--et-on:#fff}
.card.ahora.plegada:not(.arrastrando){color:var(--text)}
.card.ahora.plegada .c-res .r.hoy{background:#FAF8F4;color:#1A1816}
[data-theme="dark"] .card.ahora.plegada .c-res .r.hoy{background:#1A1816;color:#FAF8F4}
.card.ahora>.c-cab{margin:-14px -14px 12px;padding:14px 14px 12px;border-radius:calc(var(--radius) - 1px) calc(var(--radius) - 1px) 0 0;background:var(--card);color:var(--text)}
.card.ahora:not(.plegada):not(.arrastrando){border-color:#1A1816}
[data-theme="dark"] .card.ahora:not(.plegada):not(.arrastrando){border-color:#FAF8F4}
@media(hover:hover){.card.ahora:not(.plegada):not(.arrastrando):hover{border-color:var(--gd)}}
.card.ahora.nope:not(.plegada),[data-theme="dark"] .card.ahora.nope:not(.plegada){border-color:var(--red)}
.fantasma.mini>.c-cab{display:block}
/* Lo que se lee y no se ve: "Cortando ahora" o "Fabricando ahora", para quien usa un lector de pantalla. */
.sr{position:absolute;width:1px;height:1px;margin:-1px;padding:0;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;border:0}
.c-id b{font-weight:700;font-variant-numeric:tabular-nums}
.c-id .zona{color:var(--text3);font-weight:500}
.c-id .zona.nb{white-space:nowrap} /* "· Retira": si no entra al lado del nombre, baja entero */
.c-id b.sin-nro{color:var(--text3);font-weight:700}
.c-mat{color:var(--text2);font-size:13px;margin-top:3px;overflow-wrap:anywhere;display:flow-root}
/* Cuántos días lleva la ficha en su etapa (dueño, 4/12/2026). Se ve solo donde se mira una etapa a la vez (lo decide
   diasHtml, en el script). Va al final del renglón del material, en gris y del mismo tamaño que el material: apoya en su
   misma línea y no suma renglón, color ni etiqueta. Flota a la derecha, así solo le saca lugar al primer renglón de un
   material largo y no a todos. */
.c-dias{float:right;margin-left:12px;color:var(--text3);font-weight:500;font-variant-numeric:tabular-nums;white-space:nowrap}
.fantasma .c-dias{display:none}
.c-contrato{display:inline-flex;align-items:center;gap:5px;margin-top:7px;padding:3px 0;font-size:10.5px;font-weight:800;letter-spacing:.07em;text-transform:uppercase;color:var(--text3);text-decoration:none;white-space:nowrap}
@media(hover:hover){.c-contrato:hover{color:var(--text)}}
.c-contrato svg{width:12px;height:12px;flex-shrink:0}
.c-contrato:hover,.c-contrato:focus-visible{text-decoration:underline}

.c-fecha{display:inline-flex;align-items:center;gap:6px;margin-top:9px;padding:6px 10px;border-radius:var(--radius-sm);border:1px solid var(--border);background:var(--card);font-size:12.5px;font-weight:600;color:var(--text2);cursor:pointer}
@media(hover:hover){.c-fecha:hover{border-color:var(--gd)}}
.c-fecha.vacia{border-style:dashed;color:var(--gdd);background:var(--gd-soft)}
[data-theme="dark"] .c-fecha.vacia{color:var(--gd)}
.c-fecha.hoy{background:var(--gd);border-color:var(--gd);color:#1A1816}
.c-fecha.atrasada{background:var(--red-soft);border-color:var(--red);color:var(--red)}
/* MEDIDO: botón para marcar la medición hecha, y cómo queda después */
.c-turno{display:flex;flex-wrap:wrap;align-items:center;gap:6px;margin-top:10px}
.c-turno .c-fecha{margin-top:0}
.c-hecho{display:block;width:100%;margin-top:12px;padding:12px;border-radius:var(--radius-sm);border:2px solid var(--et);background:var(--et);color:var(--et-on);font-size:15px;font-weight:800;letter-spacing:.01em;text-align:center;cursor:pointer;box-shadow:var(--shadow-sm)}
@media(hover:hover){.c-hecho:hover{filter:brightness(1.08)}}
.c-hecho.listo{background:var(--gr);border-color:var(--gr);color:#fff}
[data-theme="dark"] .c-hecho.listo{color:#04220F}
.c-hecho.listo::before{content:'✓  '}
/* Títulos de sección dentro de una columna.
   Lo que falta hacer: texto gris con una línea punteada arriba (separa sin gritar). */
/* Los tramos de la cola: un solo estilo para los tres (lo ya hecho, lo que falta, cada semana de entrega).
   Rótulo en tinta, una raya fina que lo separa del anterior y, a la derecha, el dato: cuántas son o cómo viene
   la semana. Sin cajas. El color queda para lo que lo necesita: "vencida" y el tilde de lo ya hecho. */
.col-sep,.col-sem{display:flex;align-items:center;gap:7px;margin:18px 4px 9px;font-size:11.5px;font-weight:700;line-height:1.3;color:var(--text)}
.col-sep .t,.col-sem .t{flex:0 1 auto;min-width:0}
.col-sep::after,.col-sem::after{content:'';order:2;flex:1 1 6px;min-width:6px;height:1px;background:color-mix(in srgb,var(--et) 28%,transparent)}
.col-sep b,.col-sem em{order:3;flex-shrink:0;font-style:normal;font-weight:500;color:var(--text2);font-variant-numeric:tabular-nums}
.col-sem.rojo em{color:var(--red);font-weight:700}
.col-sem i{display:none} /* el " · " del texto corrido: en pantalla lo reemplaza la raya */
/* Lo ya hecho que espera pasar de etapa: va primero en la columna, con su tilde verde. */
.col-sep.arriba{margin-top:2px}
.col-sep.arriba::before{content:'✓';flex-shrink:0;color:var(--gr);font-weight:800}
.col-barra+.col-sem,.col-barra+.col-sep:not(.arriba),.col-filtros+.col-sem,.col-filtros+.col-sep:not(.arriba),.col-h+.col-sem,.col-h+.col-sep:not(.arriba){margin-top:4px}
/* AVISO "!" en rojo: la obra no tiene fecha (Por medir) o turno (Por instalar). Sin fecha no hay
   plazo, y lo que no tiene plazo se queda olvidado: se marca igual de fuerte que lo atrasado. */
.c-fecha.aviso{background:var(--red-soft);border:1.5px solid var(--red);color:var(--red);font-weight:700}
.c-fecha.aviso::before,.c-choque::before{content:'!';display:inline-flex;align-items:center;justify-content:center;width:17px;height:17px;border-radius:50%;background:var(--red);color:var(--card);font-size:12px;font-weight:800;line-height:1;flex-shrink:0}
/* Debajo del título de la columna: lo que hay para hacer (a la izquierda) y "Filtrar" (a la derecha), en un renglón. */
.col-barra{display:flex;align-items:flex-start;gap:10px;padding:0 4px 10px}
.col-avisos{display:flex;flex-wrap:wrap;align-items:baseline;gap:2px 14px;flex:1;min-width:0}
/* Avisos de todo el tablero (plazo prometido al cliente). Tocarlos deja a la vista solo esas fichas. */
.avisos-g{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px;scrollbar-width:none}
.avisos-g::-webkit-scrollbar{display:none}
.avisos-g:empty{display:none}
/* UN SOLO LENGUAJE PARA TODO LO QUE FILTRA (regla del dueño del 16/11, ahora también acá): apagado, blanco con
   borde gris y lo urgente lo marca solo el número; prendido, relleno. Antes estos avisos iban pintados de rojo
   aunque estuvieran apagados. */
.aviso-g{display:inline-block;flex-shrink:0;border:1px solid var(--border);font-family:inherit;cursor:pointer;padding:6px 13px;border-radius:999px;background:var(--card);color:var(--text2);font-size:12.5px;font-weight:600;line-height:1.45;white-space:nowrap}
.aviso-g b{margin-right:2px;font-weight:800;color:var(--red);font-variant-numeric:tabular-nums}
.aviso-g.cerca b{color:var(--amb)}
.aviso-g.on{background:var(--red);border-color:var(--red);color:var(--card)}
.aviso-g.on b{color:inherit}
@media(hover:hover){.aviso-g:not(.on):hover{border-color:var(--gd);color:var(--text)}}
/* Limpiar filtros: oscuro, para que no se confunda con un aviso rojo ni con un filtro. */
.limpiar-f{display:inline-flex;align-items:center;gap:7px;flex-shrink:0;border:1px solid var(--dk);font-family:inherit;cursor:pointer;padding:6px 13px 6px 10px;border-radius:999px;background:var(--dk);color:var(--cr);font-size:12.5px;font-weight:700;white-space:nowrap}
.limpiar-f::before{content:'×';font-size:18px;line-height:.8;font-weight:600}
[data-theme="dark"] .limpiar-f{background:var(--gd);border-color:var(--gd);color:#1A1816}
.aviso-g.cerca.on{background:var(--amb);border-color:var(--amb);color:var(--card)}
/* Dos instalaciones que comparten instalador el mismo día, casi a la misma hora. */
.c-choque{display:flex;align-items:flex-start;gap:6px;margin-top:8px;font-size:12.5px;font-weight:700;color:var(--red);overflow-wrap:anywhere}
/* Los avisos de la columna: un renglón de texto con cada número en rojo. Dicen el motivo concreto ("8 atrasadas ·
   3 ya medidas", "9 sin entregar") y tocarlos prende su filtro. */
.col-aviso{border:none;background:none;padding:1px 0;font-family:inherit;font-size:12px;font-weight:500;color:var(--text2);text-align:left;cursor:pointer}
.col-aviso b{font-weight:800;color:var(--red);font-variant-numeric:tabular-nums}
@media(hover:hover){.col-aviso:hover{color:var(--text);text-decoration:underline;text-underline-offset:3px}}

.c-promesa{font-size:12.5px;color:var(--text3);margin-top:8px;line-height:1.5}
.c-promesa.cerca{color:var(--amb);font-weight:600}
.c-promesa.vencida{color:var(--red);font-weight:700}
/* La entrega estimada de la ficha (dueño, 18/11/2026): más grande y en negrita, para que se distinga del resto. */
.c-promesa.entrega{font-size:14px;font-weight:700;color:var(--text);margin-top:10px}
.c-promesa.entrega.cerca{color:var(--amb)}
.c-promesa.entrega.vencida{color:var(--red)}
.c-promesa.orig{margin-top:2px}
/* Quien opera toca ese renglón para cambiar el plazo de entrega (dueño, 15/12/2026). Se ve igual que antes. */
button.c-promesa{display:block;max-width:100%;padding:0;border:none;background:none;text-align:left;cursor:pointer}
@media(hover:hover){button.c-promesa:hover{text-decoration:underline;text-underline-offset:3px}}
/* La nota ya no va adentro de la ficha en ningún lado: en el tablero se lee con "Ver notas" (25/11/2026; ver .nt-x,
   más abajo) y en la ventana de la ficha que abre el calendario, debajo de la ficha (10/12/2026; ver .solo-notas). */

.c-checks{display:flex;flex-wrap:wrap;gap:7px;margin-top:12px}
.chk{display:inline-flex;align-items:center;gap:7px;padding:7px 11px 7px 8px;border-radius:999px;border:1px solid var(--border);background:var(--card);font-size:12.5px;font-weight:600;color:var(--text2);cursor:pointer;text-align:left}
.chk::before{content:'';flex-shrink:0;width:16px;height:16px;border-radius:5px;border:1.5px solid var(--text3);display:flex;align-items:center;justify-content:center;font-size:11px;line-height:1;color:#fff}
@media(hover:hover){.chk:hover{border-color:var(--gd)}}
/* Lo ya tildado se apaga (fondo neutro, solo el cuadrito en verde): lo que resalta es lo que falta. */
.chk.on{background:var(--card-alt);border-color:var(--border-soft);color:var(--text)}
.chk.on::before{content:'✓';background:var(--gr);border-color:var(--gr)}
[data-theme="dark"] .chk.on::before{color:#04220F}

/* el botón lleva el color de la etapa a la que manda */
.c-avanzar{display:block;width:100%;margin-top:14px;padding:10px 12px;border:1px solid var(--et);border-radius:var(--radius-sm);background:var(--et);color:var(--et-on);font-size:13.5px;font-weight:700;cursor:pointer}
@media(hover:hover){.c-avanzar:hover{filter:brightness(1.08)}}
.c-avanzar.falta{background:none;color:var(--text2);border:1px dashed var(--border);font-weight:600}
@media(hover:hover){.c-avanzar.falta:hover{filter:none;color:var(--text);border-color:var(--et)}}

.c-mas{display:block;margin:10px auto -2px;padding:4px 10px;border:none;background:none;font-size:12px;font-weight:600;color:var(--text3);cursor:pointer}
@media(hover:hover){.c-mas:hover{color:var(--text)}}
.c-det{margin-top:10px;padding-top:12px;border-top:1px solid var(--border-soft);font-size:13px;display:grid;gap:7px;cursor:auto;user-select:text;-webkit-user-select:text}
.c-det .fila{display:flex;gap:8px}
.c-det .fila span{color:var(--text3);flex:0 0 74px}
/* Hitos: lo ya hecho en etapas anteriores, con su fecha, a la vista en la ficha */
.c-hitos{display:flex;flex-wrap:wrap;gap:3px 12px;margin-top:9px}
.c-hitos span{color:var(--text2);font-size:12px;font-weight:600;white-space:nowrap}
.c-hitos span::before{content:'✓';margin-right:5px;color:var(--gr);font-weight:800}
.c-hitos b{font-weight:700;color:var(--text3);font-variant-numeric:tabular-nums}
/* Historial completo, en "Más" */
.c-hist{font-size:12.5px;border:1px solid var(--border-soft);border-radius:var(--radius-sm);padding:8px 10px}
.c-hist .t{font-size:11px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:var(--text3);margin-bottom:2px}
.c-hist .e{margin-top:7px;color:var(--text)}
.c-hist .e span{color:var(--text3);font-weight:500}
.c-hist .i{display:flex;justify-content:space-between;gap:10px;padding:2px 0 2px 10px;color:var(--text2)}
.c-hist .i span:last-child{color:var(--text3);white-space:nowrap;font-variant-numeric:tabular-nums}
.c-det .fila div{flex:1;min-width:0;overflow-wrap:anywhere}
.c-det a{color:var(--gdd);font-weight:600}
[data-theme="dark"] .c-det a{color:var(--gd)}
.c-det input{width:100%;padding:8px 10px;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--card);color:var(--text);font-family:inherit;font-size:13px;outline:none}
.c-det input:focus{border-color:var(--gd);box-shadow:0 0 0 3px var(--gd-soft)}
.c-det .acciones{display:flex;flex-wrap:wrap;gap:14px;margin-top:2px}
.c-det .lnk{border:none;background:none;padding:0;font-size:12.5px;font-weight:600;color:var(--text2);cursor:pointer;text-decoration:underline}

#dp{position:absolute;opacity:0;pointer-events:none;width:1px;height:1px;border:0;padding:0}

/* === MODAL + TOAST === */
.modal-bg{position:fixed;inset:0;background:rgba(10,9,7,.55);display:none;align-items:center;justify-content:center;padding:16px;z-index:900}
.modal-bg.show{display:flex}
.modal{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-lg);--mp:24px;padding:var(--mp);max-width:440px;width:100%;max-height:calc(100vh - 32px);max-height:calc(100dvh - 32px);overflow-y:auto} /* dvh: en el iPad y en Android, el alto que se ve de verdad, con las barras del navegador (17/12/2026) */
.modal h3{font-family:'Fraunces',serif;font-size:20px;font-weight:600;margin-bottom:16px}
.modal p{color:var(--text2);font-size:13.5px;line-height:1.55;margin-bottom:8px}
.modal .sena{display:flex;gap:8px;margin-top:4px}
.modal .sena input{flex:1;min-width:0;padding:11px 12px;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--card);color:var(--text);font-family:inherit;font-size:17px;font-weight:700;outline:none;font-variant-numeric:tabular-nums}
.modal .sena input:focus{border-color:var(--gd);box-shadow:0 0 0 3px var(--gd-soft)}
.modal .sena button{padding:11px 14px;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--card);font-size:14px;font-weight:700;color:var(--text2);cursor:pointer}
.modal .sena button.on{background:var(--dk);color:var(--cr);border-color:var(--dk)}
.modal .sena{flex-wrap:wrap}
/* La cotización de la seña en dólares: su rótulo y, en un renglón, los dos caminos y el número (8/12/2026). */
.modal .cot-t{margin:14px 0 0;font-size:13px;color:var(--text2)}
.modal .cot-t span{color:var(--text3)}
.modal .sena.cot{margin-top:6px}
.modal .sena.cot button{white-space:nowrap;min-height:44px}
@media(max-width:480px){.modal .sena.cot button{flex:1 1 auto}.modal .sena.cot input{flex:1 1 100%}}
.modal .sena.cot button:disabled{cursor:default;opacity:.75}
.modal .sena.cot input{flex:1 1 90px}
.modal .sena input[type=date],.modal .sena input[type=time]{flex:1 1 130px;font-size:16px;font-weight:600}
.modal .sena [data-op]{flex:1 1 28%;white-space:nowrap}
[data-theme="dark"] .modal .sena button.on{background:var(--gd);color:#1A1816;border-color:var(--gd)}
.modal .lnk{background:none;border:none;padding:0;font-size:12.5px;font-weight:700;color:var(--red);text-decoration:underline;cursor:pointer}
.modal .lnk.suave{color:var(--text2)} /* "Volver al plazo normal": no borra nada, va en gris como en el calendario */
.modal .lnk[hidden]{display:none} /* en tablet y celular el estilo que lo agranda para el dedo le ganaba al atributo */
.modal .m-error{margin:16px 0 0;padding:10px 12px;border-radius:var(--radius-sm);background:var(--red-soft);color:var(--red);font-weight:700}
.modal .btns button:disabled{opacity:.6;cursor:default}
/* LA CONFIRMACIÓN de un dato que la ficha comparte con su contrato (dueño, 11/12/2026: "siempre con confirmación").
   Va al final de la ventana, arriba de los botones. En ámbar porque pide una acción; lo que cambia se lee en letra
   común: lo que decía, una flecha y lo que pasa a decir. Es la misma caja que en Relación-Contrato. */
.modal .conf{margin:16px 0 0;padding:12px;border:1px solid color-mix(in srgb,var(--amb) 28%,var(--amb-soft));border-radius:var(--radius-sm);background:var(--amb-soft);font-size:12.5px;line-height:1.5;color:var(--text)}
.modal .conf>b{display:block;color:var(--amb);font-weight:700}
.modal .conf ul{list-style:none;margin:6px 0 0;padding:0}
.modal .conf li{display:flex;gap:10px;padding:2px 0}
.modal .conf li>span{flex:0 0 66px;color:var(--text2);font-size:12px;font-weight:700}
.modal .conf li>div{min-width:0;overflow-wrap:anywhere}
.modal .conf li i{font-style:normal;color:var(--text2)}
.modal .conf li b{font-weight:700}
.modal .conf>ul:first-child{margin-top:0} /* la caja de los planos que no entran, cuando va sin título (avisoPlanos) */
.modal .conf a{color:inherit;font-weight:700;text-decoration:underline;text-underline-offset:2px}
.modal .btns{display:flex;gap:10px;justify-content:flex-end;position:sticky;bottom:calc(-1*var(--mp));z-index:1;background:var(--card);margin:12px calc(-1*var(--mp)) calc(-1*var(--mp));padding:14px var(--mp) var(--mp);border-radius:0 0 var(--radius) var(--radius)}
.modal .btns button{padding:9px 16px;border-radius:var(--radius-sm);font-size:13.5px;font-weight:700;cursor:pointer;border:1px solid var(--border);background:var(--card)}
.modal .btns .ok{background:var(--dk);color:var(--cr);border-color:var(--dk)}
[data-theme="dark"] .modal .btns .ok{background:var(--gd);color:#1A1816;border-color:var(--gd)}
.modal .btns .ok.peligro,[data-theme="dark"] .modal .btns .ok.peligro{background:var(--red);border-color:var(--red);color:#fff}
.c-det .lnk.rojo{color:var(--red)}
.toast{position:fixed;left:50%;bottom:24px;transform:translate(-50%,20px);background:var(--dk);color:var(--cr);padding:11px 16px;border-radius:var(--radius-sm);border-left:3px solid var(--red);box-shadow:var(--shadow-lg);font-size:13px;font-weight:600;opacity:0;pointer-events:none;transition:opacity .2s,transform .2s;z-index:1000;max-width:calc(100vw - 32px)}
.toast.show{opacity:1;transform:translate(-50%,0)}
.toast.ok{border-left-color:var(--gr)}

/* === CARGAR OBRA A MANO (botón de la columna Por medir) === */
.col-acc{flex-shrink:0;margin-left:auto}
.col-fb{padding:1px 0;border:none;background:none;font-size:12px;font-weight:600;color:var(--text2);cursor:pointer;white-space:nowrap}
.col-fb::after{content:'';display:inline-block;margin-left:6px;width:5px;height:5px;border-right:1.5px solid currentColor;border-bottom:1.5px solid currentColor;transform:translateY(-3px) rotate(45deg)}
.col-fb.on::after{transform:translateY(0) rotate(-135deg)}
.col-fb.on{color:var(--text);font-weight:800}
@media(hover:hover){.col-fb:hover{color:var(--text)}}
.modal .campo{display:block;margin-bottom:16px;font-size:12px;font-weight:700;color:var(--text2)}
.modal .campo+.sena{margin:-10px 0 0}
.modal .campo[hidden]{display:none}
.modal .sena+.campo{margin-top:16px}
.modal .campo.aire{margin-top:24px}
.modal .campo+p{margin:-10px 0 16px;font-size:12px}
.modal .campo input{display:block;width:100%;margin-top:6px;padding:10px 12px;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--card);color:var(--text);font-family:inherit;font-size:15px;font-weight:500;outline:none}
.modal .campo input:focus{border-color:var(--gd);box-shadow:0 0 0 3px var(--gd-soft)}
/* La ventana de las notas de una ficha: la suya (se escribe ahí) y la de su contrato (se lee). */
.modal .campo textarea{display:block;width:100%;min-height:86px;margin-top:6px;padding:10px 12px;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--card);color:var(--text);font-family:inherit;font-size:15px;font-weight:500;line-height:1.45;outline:none;resize:vertical}
.modal .campo textarea:focus{border-color:var(--gd);box-shadow:0 0 0 3px var(--gd-soft)}
.modal .nt-t{margin-top:4px;font-size:12px;font-weight:700;color:var(--text2)}
.modal .nt-x{margin:6px 0 16px;padding-left:10px;border-left:2px solid color-mix(in srgb,var(--text3) 38%,transparent);color:var(--text);font-size:14.5px;font-weight:500;line-height:1.5;white-space:pre-line;overflow-wrap:anywhere}
.modal .nt-x+.nt-ir{display:inline-block;margin:-8px 0 16px;font-size:12.5px;font-weight:700;color:var(--text2)}
.modal .nt-v{margin-bottom:8px;color:var(--text2);font-size:13.5px}

/* Sugerencias de material (catálogo de la calculadora) */
.modal .mat-wrap{position:relative}
.mat-caja{display:none;position:absolute;left:0;right:0;top:100%;z-index:60;margin-top:4px;max-height:232px;overflow-y:auto;background:var(--card);border:1px solid var(--border);border-radius:var(--radius-sm);box-shadow:var(--shadow-lg)}
.mat-caja.open{display:block}
.mat-item{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:9px 12px;font-size:13.5px;font-weight:600;color:var(--text);cursor:pointer;border-bottom:1px solid var(--border-soft)}
.mat-item:last-child{border-bottom:none}
.mat-item.active{background:var(--gd-soft)}
@media(hover:hover){.mat-item:hover{background:var(--gd-soft)}}
.mat-item i{font-style:normal;font-size:11px;font-weight:700;color:var(--text2);background:var(--card-alt);padding:2px 8px;border-radius:999px;white-space:nowrap}
.mat-nada{padding:10px 12px;font-size:12.5px;font-weight:500;color:var(--text3)}
/* Dónde empieza cada semana de entrega, en las colas sin turno */


/* Filtros de Por medir: fichas sin plano / sin foto de bacha */
.col-filtros{display:flex;flex-wrap:wrap;gap:6px;margin:0 2px 12px}
.col-filtros button{padding:6px 10px;border:1px solid var(--border);border-radius:999px;background:var(--card);font-size:12px;font-weight:700;color:var(--text2);cursor:pointer}
.col-filtros button i{font-style:normal;opacity:.7;font-variant-numeric:tabular-nums}
.col-filtros button.on{background:var(--et);border-color:var(--et);color:var(--et-on)}
/* Filtros con algo urgente adentro ("Necesitan continuar", "Sin fecha", "Sin turno", "Se pisan"):
   sin prender se ven igual que los demás, y lo urgente lo marca solo el número en rojo. Antes iban
   pintados de rojo y parecían ya seleccionados. Prendido hay un solo aspecto para todos: relleno
   en el color de la etapa. */
.col-filtros button.urg i,.col-filtros button.avi i{opacity:1;color:var(--red);font-weight:800}
.col-filtros button.on i,.col-filtros button.urg.on i,.col-filtros button.avi.on i{color:inherit;opacity:.85}

/* === ADJUNTOS: foto de bacha y plano === */
.c-adj{display:flex;flex-wrap:wrap;gap:7px;margin-top:12px}
.adj{position:relative;width:60px;height:60px;border-radius:8px;border:1px solid var(--border);background:var(--card-alt);padding:0;overflow:hidden;cursor:pointer;flex-shrink:0}
@media(hover:hover){.adj:hover{border-color:var(--et)}}
.adj img{width:100%;height:100%;object-fit:cover;display:block}
.adj span{position:absolute;left:0;right:0;bottom:0;background:rgba(20,17,13,.74);color:#fff;font-size:9.5px;font-weight:700;line-height:1.6;text-align:center;letter-spacing:.02em}
.adj.pdf,.adj.link{font-size:13px;font-weight:800;color:var(--text2);padding-bottom:14px}
.adj.link{font-size:12px;color:var(--gdd)}
[data-theme="dark"] .adj.link{color:var(--gd)}
.visor-link{margin:0 0 14px;padding:12px;border-radius:var(--radius-sm);background:var(--card-alt);font-size:13px;color:var(--text2);word-break:break-all}
.modal .adjuntar.subir{margin-top:0;border-style:solid;color:var(--text)}
.modal .adj-o{margin:14px 0;text-align:center;font-size:12px;font-weight:700;color:var(--text2);text-transform:uppercase;letter-spacing:.08em}
.adj.mas{border:1.5px dashed var(--et);background:var(--et-soft);color:var(--text);font-size:10.5px;font-weight:700;line-height:1.25;padding:3px}
.visor img,.visor canvas{display:block;max-width:100%;max-height:60vh;margin:0 auto 12px;border-radius:6px;background:var(--card-alt)}
/* La foto abierta se ve tan grande como entra en la pantalla (dueño, 7/12/2026: "cuando giro la imagen de un plano o
   una bacha, horizontal queda muy chiquita"). La ventana medía 440 px para todo, así que una foto acostada no pasaba
   de 390 px de ancho en ninguna pantalla: un plano A4 apaisado se veía de 390 × 276 hasta en un monitor grande.
   Con una foto adentro (.m-foto), la ventana toma el ancho que la foto necesite, hasta el de la pantalla, y la foto
   crece hasta donde entra sin que la ventana tenga que correrse. Para el título y los botones se dejan 270 px:
   ocupan 204 en computadora y 212 en la tablet (medido), más los 32 del margen de la ventana y un resto por si el
   título baja a dos renglones. Nunca más angosta que la ventana común, y nunca se agranda la foto por encima de su
   tamaño real. El segundo tope (dvh) es el mismo, contado sobre el alto que se ve de verdad en el celular, donde la
   barra del navegador le saca alto a la pantalla; el navegador que no lo conoce se queda con el primero. */
.modal.m-foto{width:-webkit-fit-content;width:-moz-fit-content;width:fit-content;min-width:min(440px,100%);max-width:100%}
.modal.m-foto .visor img,.modal.m-foto .visor canvas{max-height:max(60vh,calc(100vh - 270px));max-height:max(60dvh,calc(100dvh - 270px))}
/* En el celular la pantalla es lo que limita: la foto llega de borde a borde de la ventana, para ganar lo que se pueda. */
@media(max-width:639px){
  .modal.m-foto .lienzo{margin:0 calc(-1*var(--mp))}
  .modal.m-foto .visor img,.modal.m-foto .visor canvas{border-radius:0}
}
.visor .girar{border:1px solid var(--border);border-radius:999px;background:var(--card);padding:6px 14px;font-family:inherit;font-size:13px;font-weight:700;color:var(--text2);cursor:pointer}
.visor .girar::before{content:'↻';margin-right:6px;font-size:14px}
.visor .acciones{display:flex;justify-content:space-between;align-items:center;gap:12px;font-size:13.5px}
.visor a{color:var(--gdd);font-weight:700}
[data-theme="dark"] .visor a{color:var(--gd)}
.visor .borrar{border:none;background:none;padding:0;font-size:13.5px;font-weight:700;color:var(--red);cursor:pointer;text-decoration:underline}
.modal .adjuntar{display:block;width:100%;margin-top:12px;padding:11px;border:1.5px dashed var(--border);border-radius:var(--radius-sm);background:none;font-size:13.5px;font-weight:700;color:var(--text2);cursor:pointer}
@media(hover:hover){.modal .adjuntar:hover{border-color:var(--gd);color:var(--text)}}

/* === PANTALLAS TÁCTILES: todo lo que se toca mide lo que mide un dedo ===
   Vale para celular y tablet, también acostada, aunque mida lo que una computadora.
   Desde el 17/12/2026 (dueño: "el supervisor usa tablet; asegurate que para tablet esté perfecto, en todo sentido,
   sobre todo el tablero") lo que se toca mide 44 px como mínimo, lo que pide Apple para un dedo (hasta ese día, 36 a
   42). Se agranda lo que se toca, no el dibujo: los tres botones de la esquina de la ficha son transparentes y su
   dibujo queda donde estaba (el de la derecha, en el mismo lugar; los otros dos se corren 6 y 12 px para que las
   zonas no se pisen); el link "Con contrato" y el renglón de la entrega crecen hacia arriba y hacia abajo sin mover
   nada. La computadora, con mouse, no cambia. */
@media(max-width:1099px),(pointer:coarse){
  .chk{min-height:44px;padding:10px 13px 10px 10px;font-size:13px}
  .chk::before{width:18px;height:18px}
  .c-hecho{padding:14px 12px;font-size:16px}
  .c-fecha{min-height:44px;padding:9px 12px;font-size:13px}
  .c-avanzar{padding:13px 12px;font-size:14px}
  .c-mas{min-height:44px;padding:10px 16px;font-size:13px}
  .c-plegar{width:44px;height:44px;top:0;right:0}
  .c-plegar::before{left:18px;top:20px}
  .c-menu{width:44px;height:44px;top:0;right:0}
  .card:not(.plegada) .c-menu{right:44px}
  .card.plegada .c-id{padding-right:34px}
  .card.con-menu:not(.plegada) .c-id{padding-right:82px}
  .c-nt{width:44px;height:44px;top:0;right:44px}
  .c-nt svg{width:18px;height:18px}
  .card:not(.plegada) .c-nt{right:88px}
  .menu-c button{padding:12px 10px}
  .menu-c button.nt,.menu-c button.sw{padding:14px 10px}
  .menu-c a.ir{padding:14px 10px}
  .menu-c button.ac{padding:14px 10px}
  .card:not(.plegada) .c-id{padding-right:34px}
  .card.con-nt.plegada .c-id{padding-right:82px}
  .card.con-nt:not(.plegada) .c-id{padding-right:128px}
  /* "Con contrato" crece para arriba, sobre el renglón del material, que no se toca; para abajo, nada: el botón de la
     etapa queda libre. El renglón de la entrega ocupa todo el hueco entre el botón de arriba y lo de abajo, sin pisar
     ninguno: su texto baja 1,5 px y lo de abajo, 1. */
  .c-contrato{padding:26px 0 3px;margin:-16px 0 0}
  button.c-promesa.entrega{min-height:44px;margin:0 0 -12px}
  .c-det .lnk{min-height:44px;padding:11px 0;font-size:13.5px}
  .c-det .acciones{gap:6px 20px}
  /* El teléfono (abre WhatsApp) y la dirección (abre el mapa): el renglón entero se toca, a lo ancho y con 44 de alto.
     Dos seguidos se tocan sin pisarse ni dejar hueco: el margen se come el espacio de 7 entre renglones. El primero
     sube hasta la raya, así su texto queda donde estaba. */
  .c-det .fila.tl{align-items:center;margin:-3.5px 0}
  .c-det>.fila.tl:first-child{margin-top:-12px}
  .c-det .fila.tl a{display:flex;align-items:center;min-height:44px;padding:6px 0}
  .c-det input{min-height:44px}
  .h-tabs a{min-height:44px;display:flex;align-items:center}
  #bsLinea{min-height:44px;position:relative} /* quién está trabajando (lo dibuja el menú común: acá solo se le da el alto del dedo) */
  #bsLinea::after{content:'';position:absolute;top:0;bottom:0;right:-7px;width:max(100%,44px)} /* y el ancho: el círculo mide 26 o 32 y se toca en 44, sin correrse; a la derecha crece hasta 7, y el interruptor está a 8 */
  .vista-b{min-height:44px;padding:9px 14px;font-size:13px}
  .tope-mas-b{width:44px;height:44px}
  .tope-menu button{padding:13px 14px;font-size:14px}
  .col-fb{min-height:44px;padding:10px 0 10px 14px;font-size:13px}
  .col-filtros button{min-height:44px;padding:8px 13px;font-size:12.5px}
  .col-aviso{min-height:44px;padding:8px 0;font-size:13px} /* para el dedo (auditoría de tablet, 18/11/2026; 44 desde el 17/12/2026) */
  .col-barra{align-items:center}
  .aviso-g{min-height:44px;padding:9px 15px}
  .limpiar-f{min-height:44px;padding:9px 15px 9px 11px}
  .modal .btns button{min-height:44px;padding:11px 18px;font-size:14px}
  .modal .sena button,.modal .adjuntar{min-height:44px} /* las opciones de las ventanas (cómo sube, la bacha, quién midió) y "Adjuntar foto" */
  .buscar input{min-height:44px;padding-right:48px}
  .buscar button{width:44px;height:44px;margin-left:-58px}
  .modal .lnk,.visor .borrar,.visor a{padding:8px 0;display:inline-block}
  .modal .conf a{display:table;padding:6px 0 7px} /* los planos que no entran (avisoPlanos): el link, en su renglón, para el dedo; adentro del renglón lo corría y "Plano 2" quedaba más arriba que su texto */
  /* Con menos de 16 px, el iPhone y el iPad hacen zoom solos al tocar un campo. */
  .modal .campo input,.modal .campo textarea,.c-det input,.buscar input{font-size:16px}
  .toggle{width:54px;height:30px}
  .toggle::after{top:3px}
  .toggle::before{content:'';position:absolute;left:50%;top:50%;width:max(100%,44px);height:44px;transform:translate(-50%,-50%)} /* claro/oscuro: mide 30 de alto y se toca en 44 */
  .logout-link{width:44px;height:44px;opacity:.7}
  .logout-link svg{width:16px;height:16px}
}

/* === CELULAR Y TABLET PARADA: una etapa a la vez, con pestañas === */
/* Pestañas de etapa: cómo se ven. Aparecen donde la vista es "una etapa a la vez", que desde el 17/12/2026 es en todas
   las pantallas (hasta ese día, en computadora, solo si se elegía "Por etapa"). */
.col-tabs button{min-height:44px}
.col-tabs button{flex:1 1 0;min-width:0;padding:7px 2px 6px;border-radius:var(--radius-sm);border:1px solid var(--border);background:var(--card);font-size:10.5px;letter-spacing:-.01em;font-weight:700;color:var(--text2);cursor:pointer;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;line-height:1.25}
.col-tabs button{border-bottom:3px solid var(--et)}
.col-tabs button.on{background:var(--et);color:var(--et-on);border-color:var(--et)}
.col-tabs button.con-aviso::after{content:'!';position:absolute;top:-5px;right:-3px;width:16px;height:16px;border-radius:50%;background:var(--red);color:var(--card);font-size:11px;font-weight:800;line-height:16px;text-align:center}
.col-tabs button{position:relative;overflow:visible}
.col-tabs button i{display:block;font-style:normal;font-size:13px;font-variant-numeric:tabular-nums}
.col-tabs button.puede{background:var(--et-soft);color:var(--text);border-color:var(--et);border-style:dashed dashed solid}
.col-tabs button.puede.drop{background:var(--et);color:var(--et-on);border-style:solid;transform:scale(1.07)}
.col-tabs button.bloq{opacity:.45}
.col-tabs button.bloq.drop{opacity:1;background:var(--red-soft);color:var(--red);border-color:var(--red)}
@keyframes tabllego{0%{transform:scale(1.14);box-shadow:0 0 0 0 var(--et)}100%{transform:none;box-shadow:0 0 0 9px transparent}}
.col-tabs button.llego{animation:tabllego .9s ease-out}
@media(max-width:1099px){
  .header{padding:12px max(14px,env(safe-area-inset-right)) 12px max(14px,env(safe-area-inset-left))}
  .header .h-right > span{display:none}
  .h-tabs{padding:0 8px;scrollbar-width:none}
  .h-tabs::-webkit-scrollbar{display:none}
  .h-tabs a{padding:12px 12px;font-size:.62rem;letter-spacing:.06em}
  .wrap{padding:0 max(12px,env(safe-area-inset-right)) calc(60px + env(safe-area-inset-bottom)) max(12px,env(safe-area-inset-left))}
  /* Arriba: la fecha y los botones en un renglón, el buscador en el siguiente. */
  .tope{flex-direction:column-reverse;align-items:stretch;gap:10px;margin:12px 0 0}
  .tope-d{justify-content:space-between;flex-wrap:wrap;gap:8px}
  .card{padding:14px}
  .modal{--mp:20px}
  /* Los avisos van en un solo renglón que se desliza de costado: no le comen alto al tablero. */
  .avisos-g{margin:10px -12px 0;padding:0 12px;flex-wrap:nowrap;overflow-x:auto}
  .aviso-g{flex-shrink:0}
  .buscar input{max-width:none}
  .toast{bottom:calc(20px + env(safe-area-inset-bottom))}
  .col-tabs{display:flex;gap:4px;position:sticky;top:0;z-index:50;background:var(--bg);padding:10px 0;margin-bottom:2px}
  .col,.col.puede,.col.bloq,.col.origen{border-top:none;outline:none;opacity:1;background:none}
  #aparte{margin-top:0}
  #aparte .cards{grid-template-columns:1fr}
  .board{grid-template-columns:minmax(0,1fr);overflow-x:visible;padding-bottom:0}
  .col{display:none;background:none;border:none;padding:0;min-width:0}
  .col.on{display:block}
  .col-h{display:none}
  .col-barra{padding:0 0 10px}
}
/* Celular: los textos de la barra se acortan para que entren en un renglón. */
@media(max-width:699px){
  .sob{display:none}
  .hoy{font-size:13px}
  .vista-b{padding:8px 12px}
}
/* Tablet angosta (600 a 699 px parada: muchas Android de 8 a 11 pulgadas, o un iPad con la pantalla agrandada). Va
   como el celular, con las fichas en una columna, pero las pestañas de etapa y el menú de arriba llevan la letra de
   la tablet: las del celular (10,5 y 9,9 px) quedaban chicas en pestañas de 110 px (17/12/2026). */
@media(min-width:600px) and (max-width:699px){
  .h-tabs a{font-size:.68rem;padding:12px 14px}
  .col-tabs{gap:8px;padding:12px 0}
  .col-tabs button{padding:9px 4px 8px;font-size:12.5px;letter-spacing:0}
  .col-tabs button i{font-size:15px}
}
/* === TABLET (parada, o acostada chica): las fichas de la etapa van en 2 o 3 columnas ===
   Se leen de izquierda a derecha y de arriba abajo, en el orden de la cola. */
@media(min-width:700px) and (max-width:1099px){
  .wrap{padding:0 max(20px,env(safe-area-inset-right)) calc(60px + env(safe-area-inset-bottom)) max(20px,env(safe-area-inset-left))}
  .header{padding:14px 20px}
  .h-tabs{padding:0 12px}
  .h-tabs a{font-size:.68rem;padding:12px 14px}
  /* como en celular: botones y fecha arriba, el buscador en su propio renglón (con la semana ya no entran en uno) */
  .tope{margin:16px 0 0}
  .buscar input{max-width:420px}
  .hoy .sob{display:none}
  .avisos-g{margin:12px -20px 0;padding:0 20px}
  .col-tabs{gap:8px;padding:12px 0}
  .col-tabs button{padding:9px 4px 8px;font-size:12.5px;letter-spacing:0}
  .col-tabs button i{font-size:15px}
  .col.on{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;align-items:start}
  .col.on>*{grid-column:1/-1;margin-bottom:0}
  .col.on>.card{grid-column:auto}
  .col.on>.col-sep{margin:8px 2px 0}
  .col.on>.col-sep.arriba{margin:8px 0 0}
}
@media(min-width:960px) and (max-width:1099px){
  .col.on{grid-template-columns:repeat(3,minmax(0,1fr))}
}
/* Tablet acostada (900 a 1099 px de ancho: el iPad y casi todas las Android acostadas): el buscador, la fecha y los
   botones vuelven a un solo renglón, como en la computadora. En dos renglones, el buscador quedaba con más de la mitad
   del renglón vacío y la barra se comía 54 px de una pantalla que acostada mide 640 a 820 de alto (17/12/2026). */
@media(min-width:900px) and (max-width:1099px){
  .tope{flex-direction:row;align-items:center;gap:16px}
  .tope-d{flex-wrap:nowrap;gap:16px}
}
/* === VISTA POR ETAPA EN COMPUTADORA (dueño, 19/11/2026; la única desde el 17/12/2026) ===
   La misma vista de la tablet: una etapa a la vez con sus pestañas, y las fichas en varias columnas. Hasta el
   17/12/2026 se elegía con un interruptor "Columnas | Por etapa"; ese día el dueño sacó la de columnas ("sacamos
   la vista kanban; la vista que quedará por defecto es la de por etapa"). La clase .por-etapa la pone el script
   siempre, menos en la ficha suelta que abre el calendario; estas reglas valen desde 1100 px: por debajo de eso
   la vista ya es esta. */
@media(min-width:1100px){
  .por-etapa .col-tabs{display:flex;gap:8px;position:sticky;top:0;z-index:50;background:var(--bg);padding:12px 0;margin-bottom:2px}
  .por-etapa .col-tabs button{padding:9px 4px 8px;font-size:13px;letter-spacing:0}
  .por-etapa .col-tabs button i{font-size:15px}
  .por-etapa .board{grid-template-columns:minmax(0,1fr);overflow-x:visible;padding-bottom:0}
  .por-etapa .board .col,.por-etapa .board .col.puede,.por-etapa .board .col.bloq,.por-etapa .board .col.origen{display:none;min-width:0;min-height:0;max-height:none;overflow:visible;padding:0;border:none;outline:none;opacity:1;background:none}
  .por-etapa .board .col.on{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:14px;align-items:start}
  .por-etapa .board .col.on>*{grid-column:1/-1;margin-bottom:0}
  .por-etapa .board .col.on>.card{grid-column:auto}
  .por-etapa .board .col.on>.col-sep{margin:8px 2px 0}
  .por-etapa .board .col.on>.col-sep.arriba{margin:8px 0 0}
  .por-etapa .board .col-h{display:none}
  .por-etapa .col-barra{padding:0 0 10px}
}
/* Rol que solo adjunta fotos: la ficha se ve entera pero no se cambia. */
.solo-fotos .c-hecho,.solo-fotos .c-fecha,.solo-fotos .chk{pointer-events:none}
.solo-fotos .c-avanzar,.solo-fotos input[data-nota],.solo-fotos .c-det .acciones,.solo-fotos #exportB,.solo-fotos .c-fecha.vacia{display:none}
.solo-fotos .c-hecho:not(.listo){display:none} /* el botón grande de la etapa no se le muestra a quien no puede usarlo */
.solo-fotos .chk{opacity:.8}
.solo-fotos .card{cursor:default}
.solo-fotos .card.plegada{cursor:pointer}
.adj.bacha-b{width:auto;max-width:100%;min-width:0;flex-shrink:1;padding:0 12px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
</style>
</head>
<body<?= auth_puede('tablero_operar') ? '' : ' class="solo-fotos"' ?>>

<div class="header">
  <div style="display:flex;align-items:center;gap:12px">
    <img src="../logo/logo_isotipo.png" alt="BlackStones" style="height:36px;width:auto">
    <div><h1>BlackStones</h1><span>Tablero de obras</span></div>
  </div>
  <div class="h-right">
    <?= auth_quien_html() ?>
    <div class="toggle" onclick="toggleTheme()" title="Modo claro / oscuro"></div>
    <a href="/calculadora/logout.php" class="logout-link" title="Cerrar sesión" aria-label="Cerrar sesión">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
    </a>
  </div>
</div>
<?= auth_nav_html('tablero') ?>
<div class="gold-line"></div>

<div class="wrap">
  <div class="tope">
    <div class="buscar">
      <input type="search" id="buscar" placeholder="Buscar cliente, N° o material" autocomplete="off" enterkeyhint="search" aria-label="Buscar obra">
      <button type="button" id="buscarX" aria-label="Borrar búsqueda" hidden>×</button>
      <span id="buscarN"></span>
    </div>
    <!-- Barra de arriba (dueño, 19/11/2026: "organizar esto mejor, orden y desaturación"): la fecha, y a la derecha lo
         que se usa todo el tiempo (abrir/plegar; hasta el 17/12/2026, también la vista). Lo de vez en cuando (exportar,
         archivadas, papelera) va en "⋯". -->
    <div class="tope-d">
      <div class="hoy" id="hoyTxt"></div>
      <div class="tope-b">
        <button type="button" class="vista-b quieto" id="vistaB"></button>
        <div class="tope-mas">
          <button type="button" class="tope-mas-b" id="topeMas" aria-haspopup="menu" aria-expanded="false" aria-controls="topeMenu" aria-label="Más acciones del tablero: exportar, archivadas y papelera"><i></i><i></i><i></i></button>
          <div class="tope-menu" id="topeMenu" role="menu" hidden>
            <button type="button" role="menuitem" id="exportB">Exportar tablero</button>
            <button type="button" role="menuitem" id="archB" hidden></button>
            <button type="button" role="menuitem" id="papB" hidden></button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="avisos-g" id="avisosG"></div>
  <div class="col-tabs" id="colTabs"></div>
  <div class="board" id="board"><div class="aviso">Cargando…</div></div>
  <div id="aparte"></div>
</div>

<input type="date" id="dp" tabindex="-1" aria-hidden="true">

<div class="modal-bg" id="modalBg">
  <div class="modal" role="dialog" aria-modal="true">
    <h3 id="mTitulo"></h3>
    <div id="mCuerpo"></div>
    <div class="btns">
      <button type="button" id="mCancelar">Cancelar</button>
      <button type="button" class="ok" id="mOk">Archivar</button>
    </div>
  </div>
</div>
<div class="menu-c" id="menuC" role="menu" hidden></div>
<div class="toast" id="toast"></div>
<div class="sr" id="vivoSr" role="status" aria-live="polite"></div>
<div id="hojas" aria-hidden="true"></div>

<script>
// === THEME TOGGLE (mismo que calc y hub) ===
function toggleTheme(){
  const html=document.documentElement;
  const isDark=html.getAttribute('data-theme')==='dark';
  html.setAttribute('data-theme',isDark?'light':'dark');
  localStorage.setItem('bs-theme',isDark?'light':'dark');
}
(function(){
  if(localStorage.getItem('bs-theme')==='dark')document.documentElement.setAttribute('data-theme','dark');
})();

// ============================================================
// Tablero de obras
// ============================================================
// Quién entró y qué puede (el servidor igual rechaza lo que el rol no puede).
const YO=<?= auth_permisos_js() ?>;
const OPERA=!!YO.puede.tablero_operar; // sin esto la ficha solo se mira y se le adjuntan fotos
const SOLO_BACHA=!OPERA&&!!YO.puede.tablero_bacha; // no opera, pero anota de quién es la bacha y su modelo
const API='/calculadora/api/tablero.php';
// La versión de esta página: cuándo se subió y cuánto pesa. Si la del servidor cambia, hay una nueva y la pantalla se
// recarga sola (ver "EL TABLERO EN VIVO"). La misma cuenta la hace bs_tablero_sello_pagina(), en _tablero.php.
const PAGINA_V=<?= json_encode(@filemtime(__FILE__) . '-' . @filesize(__FILE__)) ?>;
const API_ESTADO='/calculadora/api/state.php';
const API_ADJ='/calculadora/api/tablero-adjunto.php';
const API_CARGAR='/calculadora/api/tablero-cargar.php';
const API_EDITAR='/calculadora/api/tablero-editar.php';
const API_BORRAR='/calculadora/api/delete.php';
const API_PAPELERA='/calculadora/api/tablero-papelera.php';
const ADJ={bacha:'Bacha',plano:'Plano',entrega:'Entrega'}; // tipos de adjunto
const ADJ_L={bacha:'Foto de la bacha',plano:'Plano',entrega:'Foto de entrega'}; // cómo se nombran en ventanas y avisos
const ADJ_OK={bacha:'Foto de bacha guardada',plano:'Plano guardado',entrega:'Foto de entrega guardada'};
// Links que se aceptan en vez de subir el archivo (misma lista que el server).
const LINK_HOSTS=['drive.google.com','docs.google.com','photos.app.goo.gl','photos.google.com'];
function linkValido(t){
  t=String(t||'').trim();
  if(!t||t.length>600||/[\s"'<>\\]/.test(t))return '';
  let u=null;
  try{u=new URL(t);}catch(e){return '';}
  if(u.protocol!=='https:'||u.username||u.password||u.port||LINK_HOSTS.indexOf(u.hostname.toLowerCase())<0)return '';
  return t;
}

let ETAPAS=[];      // definición de etapas (viene del server)
// "Se retira" (dueño, 4/12/2026): el cliente pasa a buscar la mesada. El dato es del contrato y viaja a la ficha
// (c.retira). No es otra columna: la ficha hace el mismo camino, con otros tildes en Por medir y en Por instalar.
// ETAPAS_RET trae esas etapas ya completas; defDe(c) elige la que le toca a cada ficha.
let ETAPAS_RET={};  // id de etapa → su definición para una ficha que se retira (viene del server)
let SIN_MED='Sin medición'; // la opción que se suma a los medidores en una ficha que se retira (viene del server)
let PLAZO_RET=12;   // días corridos que se proponen como plazo de una que se retira (viene del server)
let INSTALADORES=[];// quiénes instalan (viene del server)
let FABRICADORES=[];// quiénes fabrican (viene del server)
let CORTADORES=[];  // quiénes cortan (viene del server)
let MEDIDORES=[];   // quiénes miden (viene del server)
let APROB=[];       // tildes que son aprobaciones: muestran quién las dio (viene del server)
let PUEDE_APROBAR=false; // si el que mira puede dar aprobaciones
// Tildes que piden elegir personas: uno o varios nombres de una lista.
const PERSONAS={
  medidor:{campo:'medidor',lista:()=>MEDIDORES,titulo:'Medidor',pregunta:'¿Quién va a medir?',rotulo:'Mide: '},
  equipo:{campo:'equipo',lista:()=>INSTALADORES,titulo:'Instaladores',pregunta:'¿Quiénes instalan?',rotulo:'Instalan: '},
  cortador:{campo:'cortador',lista:()=>CORTADORES,titulo:'Cortador',pregunta:'¿Quién corta?',rotulo:'Corta: '},
  fabrica:{campo:'fabrica',lista:()=>FABRICADORES,titulo:'Fabricadores',pregunta:'¿Quiénes la fabrican?',rotulo:'Fabrican: '}
};
let CARDS=[];       // tarjetas
let HOY='';         // YYYY-MM-DD según el server
let abierta='';     // key de la tarjeta con el detalle abierto
// El N° que se muestra es el del presupuesto. Una ficha cargada a mano no tiene presupuesto:
// dice "Sin N°" (su número interno no se muestra) hasta que se le ponga uno desde "Editar obra".
// Si está enlazada con un contrato que tiene N°, muestra ese (lo escribe Relación-Contrato).
const nroB=c=>!c.manual?'<b>'+esc(c.cliente_nro)+'-'+c.sub+'</b>'
  :(c.nro_contrato?'<b>'+esc(c.nro_contrato)+'</b>'
  :'<b class="sin-nro">Sin N°</b>');
// Lo mismo, en texto, para títulos de ventanas y avisos (barrido del 18/11/2026: ahí se veía el
// número interno de la ficha a mano, y alguien lo podía copiar como N° en el contrato).
const nroTxt=c=>!c.manual?c.cliente_nro+'-'+c.sub:(c.nro_contrato||'Sin N°');
// Qué fichas tienen contrato en Relación-Contrato (ficha → contrato). Lo dice Relación-Contrato;
// si no existe o no contesta, queda vacío y la ficha simplemente no muestra la marca.
let ENLACES={},ENLACES_OK=false,soloSinCto=false; // soloSinCto: filtro "Sin contrato" (dueño, 18/11/2026)
// La nota que cada contrato tiene escrita en Relación-Contrato (ficha → texto), para verla también en su ficha
// (dueño, 25/11/2026: "debería poder ver las notas que pongo en relación de contrato, en tablero y viceversa").
// Llega con los enlaces y no se guarda en la ficha: si allá se borra, acá deja de verse. Al revés ya pasaba:
// la nota de la ficha llega al contrato como el renglón "Tablero: ...".
let NOTAS_C={};
// Lo que se muestra de esa nota en la ficha: sus renglones, sin los vacíos y sin el que diga lo mismo que la
// nota de la ficha (no se lee dos veces lo mismo).
function notaCto(c){
  const t=String(NOTAS_C[c.key]||'');
  if(!t)return '';
  const junto=x=>plano(x).replace(/\s+/g,' ').trim(),mia=junto(c.nota);
  return t.split('\n').map(l=>l.trim()).filter(l=>l&&!(mia&&junto(l)===mia)).join('\n');
}
// ¿La ficha tiene algo para leer en "Ver notas"? (su nota, o la de su contrato)
const hayNotas=c=>!!(String(c.nota||'').trim()||notaCto(c));
// Las notas en la ventana de la ficha que abre el calendario (dueño, 10/12/2026, con el hueco vacío de debajo de la
// ficha marcado: "ahí en esa zona, ordenadamente, sería bueno que se pudieran ver las notas de esa ficha/cliente, si
// las tiene"). Hasta ese día iban adentro de la ficha, como dos citas chicas. Ahora van debajo, en un bloque propio:
// la nota de la ficha y la de su contrato, cada una con su rótulo (los de "Ver notas") y un renglón por línea. Sin
// notas no hay bloque. Es solo para leer: la nota de la ficha se sigue escribiendo en "Más". El calendario sigue sin
// leer nada de contratos: la del contrato la trae esta página, como para "Ver notas".
function notasSolo(c){
  const renglones=t=>String(t||'').split('\n').map(l=>l.trim()).filter(Boolean).map(l=>'<div>'+esc(l)+'</div>').join('');
  const f=renglones(c.nota),nc=renglones(notaCto(c));
  if(!f&&!nc)return '';
  return '<div class="solo-notas" id="soloNotas">'
    +(f?'<div class="sn-t">Nota de la ficha</div><div class="sn-x" id="snFicha">'+f+'</div>':'')
    +(nc?'<div class="sn-t">Nota del contrato</div><div class="sn-x" id="snCto">'+nc+'</div>':'')
    +'</div>';
}
// Copiar datos de una ficha (dueño, 18/11/2026): tres puntitos arriba a la derecha abren un menú con el N° de
// presupuesto, el teléfono y la dirección. Tocar uno lo copia tal cual figura. No ocupa lugar en la ficha.
const ICO_COPIAR='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V6a2 2 0 0 1 2-2h9"/></svg>';
// Lo que se puede copiar de esa ficha: [valor, rótulo, cómo se nombra en el aviso]. Lo que falta no aparece.
// El material (dueño, 7/12/2026) es el de la ficha, "material y color", sin el ambiente que lo acompaña en el renglón.
function queCopiar(c){
  const n=nroTxt(c);
  return [[n==='Sin N°'?'':n,'N° de presupuesto','el N° de presupuesto'],[String(c.celular||'').trim(),'Teléfono','el teléfono'],[String(c.direccion||'').trim(),'Dirección','la dirección'],[String(c.material||'').trim(),'Material','el material']].filter(x=>x[0]);
}
// Los planos de la ficha: fotos, PDF o links de Drive. Con alguno, el menú ofrece "Imprimir plano".
const planosDe=c=>(c.adjuntos||[]).filter(a=>a.tipo==='plano');
const ICO_IMPRIMIR='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9V3h12v6"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="7"/></svg>';
// "Plazo de entrega" (dueño, 15/12/2026): el plazo de la ficha también se define desde el tablero (pedirPlazo). Lo tiene
// quien opera el tablero, en cualquier etapa (dueño, mismo día: "en tablero en cualquier etapa debo poder modificar el
// plazo de entrega"; también en Por archivar, donde la ficha ya no muestra el renglón de la entrega).
const plazoEnMenu=c=>OPERA&&!SOLO;
const ICO_PLAZO='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>';
// "Ir al calendario" (dueño, 18/11/2026) va en el mismo menú, para quien tiene acceso al calendario. Debajo, "Ir a
// Relación-Contrato" (dueño, 15/12/2026: "bajo de ir al calendario poner ir a relación contrato"), para quien ve los
// contratos y si esa página existe (sin Relación-Contrato el tablero sigue andando). Es el mismo link que el botón
// "Relación-Contrato →" de la ventana del calendario: manda la clave de la ficha y allá se abre su contrato (o, si
// no tiene, la ventana para crearlo).
const VE_CALENDARIO=!!YO.puede.calendario;
const VE_CONTRATOS=<?= auth_puede('contratos') && is_file(__DIR__ . '/relacion-contrato.php') ? 'true' : 'false' ?>;
// "Ver notas" (dueño, 25/11/2026) es lo primero del menú: las notas ya no se leen en la ficha, para no saturarla ni
// tener que abrir "Más" y buscarlas abajo. Si la ficha tiene alguna, al lado de los tres puntitos va una notita que
// las abre directo (el dueño la eligió entre tres propuestas, en lugar del punto negro de la primera versión). Quien
// opera tiene el menú siempre (puede agregar una nota); quien solo mira, si hay algo para copiar o para leer.
const ICO_NOTA='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 3h14a2 2 0 0 1 2 2v9l-7 7H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/><path d="M14 21v-5a2 2 0 0 1 2-2h5"/><path d="M7.5 8.5h9M7.5 12.5h5"/></svg>';
const conNotita=c=>!SOLO&&hayNotas(c); // la ficha lleva la notita (le hace lugar en el renglón del nombre)
// "Cortando ahora" (dueño, 17/12/2026: "en los 3 puntos necesito agregar una opción que diga cortando ahora; ese botón es
// un switch binario"; "yo pondría abajo de la opción agregar notas"): pinta la ficha para ubicar de un vistazo cuál está
// en la mesa de corte. Va debajo de "Ver notas", solo en Por cortar y mientras no está "Cortado", para quien opera el
// tablero; no en la ficha suelta que abre el calendario, que no tiene menú. Se apaga solo al marcar "Cortado" (dueño,
// mismo día: "o sea, se desactivaría el switch on de cortando ahora") y al pasar de etapa: lo hace el servidor, y la
// pantalla lo adelanta (en el tilde y en mover). Pueden estar prendidas varias a la vez, y no cambia el orden de la cola.
// "Fabricando ahora" (dueño, mismo día: "lo del on/off que hicimos para por cortar también lo quiero para fabricar; en vez
// de cortando ahora, sería fabricando ahora") es el mismo interruptor en Por fabricar, mientras no está "Fabricado".
const AHORA={
  cortar:{campo:'cortando',tilde:'cortado',txt:'Cortando ahora',menu:'marcar si se está cortando'},
  fabricar:{campo:'fabricando',tilde:'fabricado',txt:'Fabricando ahora',menu:'marcar si se está fabricando'}};
const ahoraEnMenu=c=>{const a=AHORA[c.etapa];return OPERA&&!SOLO&&a&&!c.checks[a.tilde]?a:null;};
const ahoraDe=c=>c.cortando?AHORA.cortar:(c.fabricando?AHORA.fabricar:null); // la que está prendida
const ahoraSr=c=>{const a=ahoraDe(c);return a?'<span class="sr">'+a.txt+'. </span>':'';}; // la ficha lo dice con el color; esto, para un lector de pantalla
function marcarAhora(c,a,v){guardar(c,{accion:a.campo,valor:v},()=>{c[a.campo]=v;});}
const botonMenu=c=>{
  if(SOLO)return '';
  const hay=hayNotas(c);
  if(!hay&&!OPERA&&!queCopiar(c).length&&!planosDe(c).length&&!VE_CALENDARIO&&!VE_CONTRATOS)return '';
  return (hay?'<button type="button" class="c-nt" data-act="notas" aria-label="Ver las notas de la ficha">'+ICO_NOTA+'</button>':'')
    +'<button type="button" class="c-menu" data-act="menu" aria-haspopup="menu" aria-label="Más acciones de la ficha: '+(hay?'ver sus notas, ':(OPERA?'agregar una nota, ':''))+(ahoraEnMenu(c)?ahoraEnMenu(c).menu+', ':'')+'copiar N°, teléfono, dirección o material'+(plazoEnMenu(c)?', cambiar el plazo de entrega':'')+(planosDe(c).length?', imprimir el plano':'')+(VE_CALENDARIO||VE_CONTRATOS?', e ir '+[VE_CALENDARIO?'al calendario':'',VE_CONTRATOS?'a Relación-Contrato':''].filter(Boolean).join(' o '):'')+'"><i></i><i></i><i></i></button>';
};
let menuAbiertoAt=0; // cuándo se abrió: un desplazamiento que venía de antes no lo cierra
function cerrarMenu(){const m=$('menuC');if(!m.hidden){m.hidden=true;m.innerHTML='';m.dataset.key='';}}
function abrirMenu(b,c){
  const m=$('menuC');
  if(!m.hidden&&m.dataset.key===c.key){cerrarMenu();return;} // tocar los puntitos otra vez lo cierra
  m.dataset.key=c.key;
  const q=queCopiar(c),hay=hayNotas(c),pl=planosDe(c),papel=pl.filter(a=>!a.link).length; // se imprimen las fotos y los PDF; un link de Drive se abre
  const ah=ahoraEnMenu(c),ahOn=!!(ah&&c[ah.campo]); // "Cortando ahora" o "Fabricando ahora"
  m.innerHTML=(hay||OPERA?'<button type="button" class="nt" role="menuitem" data-notas>'+(hay?'Ver notas':'Agregar nota')+'</button>':'')
    +(ah?'<button type="button" class="sw'+(ahOn?' on':'')+'" role="menuitemcheckbox" aria-checked="'+(ahOn?'true':'false')+'" data-'+ah.campo+'>'+ah.txt+'<i aria-hidden="true"></i></button>':'')
    +(q.length?'<div class="mt">Copiar</div>'+q.map(x=>'<button type="button" role="menuitem" data-copiar="'+esc(x[0])+'" data-que="'+x[2]+'"><span>'+x[1]+'</span><b>'+esc(x[0])+'</b>'+ICO_COPIAR+'</button>').join(''):'')
    +(plazoEnMenu(c)?'<button type="button" class="ac" role="menuitem" data-plazo-ficha>Plazo de entrega'+ICO_PLAZO+'</button>':'')
    +(pl.length?'<button type="button" class="ac" role="menuitem" data-imprimir>'+(papel>1?'Imprimir los '+papel+' planos':'Imprimir plano')+ICO_IMPRIMIR+'</button>':'')
    // abre el calendario en el mes de esa obra, con su ficha abierta
    +(VE_CALENDARIO?'<a class="ir" role="menuitem" href="/presupuestos/calendario.php?ficha='+encodeURIComponent(c.key)+'">Ir al calendario <span>→</span></a>':'')
    // y su contrato, en Relación-Contrato (allá se busca por la clave de la ficha)
    +(VE_CONTRATOS?'<a class="ir" role="menuitem" href="/presupuestos/relacion-contrato.php?ficha='+encodeURIComponent(c.key)+'">Ir a Relación-Contrato <span>→</span></a>':'');
  m.hidden=false;menuAbiertoAt=Date.now();
  // debajo de los puntitos, alineado a su derecha; si no entra, arriba. Siempre adentro de la pantalla.
  const r=b.getBoundingClientRect(),w=m.offsetWidth,al=m.offsetHeight;
  m.style.left=Math.max(8,Math.min(innerWidth-w-8,r.right-w))+'px';
  m.style.top=(r.bottom+6+al>innerHeight-8?Math.max(8,r.top-al-6):r.bottom+6)+'px';
}
async function copiarTexto(txt,que){
  let ok=false;
  try{await navigator.clipboard.writeText(txt);ok=true;}catch(e){
    // sin permiso o en un navegador viejo: el camino de antes
    const t=document.createElement('textarea');t.value=txt;t.setAttribute('readonly','');t.style.cssText='position:fixed;top:0;left:0;opacity:0';
    document.body.appendChild(t);t.select();try{ok=document.execCommand('copy');}catch(e2){}t.remove();
  }
  toast(ok?'Se copió '+que+': '+txt:'No se pudo copiar.',ok);
}
document.getElementById('menuC').addEventListener('click',ev=>{ // ($ se define más abajo)
  if(ev.target.closest('[data-notas]')){const c=cardDe(document.getElementById('menuC').dataset.key);cerrarMenu();if(c)verNotas(c);return;}
  // el menú se cierra en el acto: lo que cambia es la ficha, y queda a la vista
  if(ev.target.closest('[data-cortando],[data-fabricando]')){const c=cardDe(document.getElementById('menuC').dataset.key);cerrarMenu();const a=c&&ahoraEnMenu(c);if(a)marcarAhora(c,a,!c[a.campo]);return;}
  if(ev.target.closest('[data-plazo-ficha]')){const c=cardDe(document.getElementById('menuC').dataset.key);cerrarMenu();if(c)pedirPlazo(c);return;}
  if(ev.target.closest('[data-imprimir]')){const c=cardDe(document.getElementById('menuC').dataset.key);cerrarMenu();if(c)imprimirPlanos(c);return;}
  const b=ev.target.closest('[data-copiar]');if(!b)return;
  copiarTexto(b.dataset.copiar,b.dataset.que);cerrarMenu();
});
// Se cierra al tocar afuera, con Escape, o si la pantalla se mueve (el menú quedaría lejos de su ficha).
document.addEventListener('click',ev=>{if(!ev.target.closest('#menuC,.c-menu'))cerrarMenu();});
document.addEventListener('keydown',ev=>{if(ev.key==='Escape')cerrarMenu();});
window.addEventListener('scroll',ev=>{if(ev.target&&ev.target.id==='menuC')return;if(Date.now()-menuAbiertoAt>350)cerrarMenu();},true);window.addEventListener('resize',cerrarMenu); // deslizar el menú mismo (en una pantalla baja no entra entero) no lo cierra
// "Imprimir plano" (dueño, 7/12/2026): manda a la impresora los planos de la ficha, uno por hoja, cada uno tan grande
// como entra, con la hoja acostada o parada según el plano. Arriba de cada hoja, un renglón dice de quién es: N°,
// nombre y material. No abre otra ventana: arma las hojas en esta misma página, donde no se ven, y al imprimir sale
// solo eso (los estilos de #hojas).
// Los PDF también (dueño, 16/12/2026: "si la ficha tiene más de 1 plano creo que solo toma 1"; hasta ese día un PDF se
// abría en otra pestaña y, de varios, solo el primero). Cada página pasa a imagen con PDF.js, una copia que vive en el
// sistema (presupuestos/pdfjs-6.5.438/, se carga la primera vez que hace falta), y sale en su hoja, con las fotos, en
// la misma impresión. Lo que no se puede traer (un link de Drive, un PDF que no abre, uno muy largo) no queda afuera
// callado: antes de imprimir, una ventana dice cuál es, con su link para abrirlo e imprimirlo desde ahí.
const PDFJS='/presupuestos/pdfjs-6.5.438/';
const PDF_MAX_PAGS=30; // un PDF más largo (el juego entero de planos de una obra) se abre e imprime desde ahí
const HOJAS_MAX=60;    // tope de hojas de una impresión: el PDF que lo pasa va a la ventana, con su link
const PDF_ESPERA=60000; // ms: un paso de PDF.js que tarda más se da por fallado (un navegador viejo puede no contestar nunca)
let imprimiendo=false,tituloDeAntes=null,urlsHojas=[],pdfjsCarga=null;
function aTiempo(p,ms){let t;return Promise.race([p,new Promise((_,no)=>{t=setTimeout(()=>no(new Error('tardó demasiado')),ms);})]).finally(()=>clearTimeout(t));}
function cargarPdfjs(){
  if(!pdfjsCarga)pdfjsCarga=import(PDFJS+'pdf.min.js').then(m=>{m.GlobalWorkerOptions.workerSrc=PDFJS+'pdf.worker.min.js';return m;},e=>{pdfjsCarga=null;throw e;});
  return pdfjsCarga;
}
function soltarHojas(){
  document.documentElement.classList.remove('imprime');
  document.getElementById('hojas').innerHTML='';
  const s=document.getElementById('hojasPag');if(s)s.remove();
  if(tituloDeAntes!==null){document.title=tituloDeAntes;tituloDeAntes=null;}
  urlsHojas.forEach(u=>URL.revokeObjectURL(u));urlsHojas=[];
}
const cargarImg=src=>new Promise(res=>{const i=new Image();i.onload=()=>res(i);i.onerror=()=>res(null);i.alt='';i.src=src;});
// Las páginas de un PDF ya abierto, cada una en una imagen con su lado más largo de `lado` píxeles (unos 270 por
// pulgada en una hoja A4), sin pasar de 12 millones de píxeles (el lienzo de un iPhone llega a 16,7).
async function paginasDePdf(doc,lado,avance){
  const out=[];
  for(let p=1;p<=doc.numPages;p++){
    const pg=await aTiempo(doc.getPage(p),PDF_ESPERA),v1=pg.getViewport({scale:1});
    const v=pg.getViewport({scale:Math.min(lado/Math.max(v1.width,v1.height),Math.sqrt(12e6/(v1.width*v1.height)))});
    const cv=document.createElement('canvas');
    cv.width=Math.max(1,Math.round(v.width));cv.height=Math.max(1,Math.round(v.height));
    const t=pg.render({canvas:cv,viewport:v,intent:'print'});
    try{await aTiempo(t.promise,PDF_ESPERA);}catch(e){try{t.cancel();}catch(e2){}cv.width=cv.height=0;throw e;}
    pg.cleanup();
    let b=await new Promise(res=>cv.toBlob(res,'image/png')); // un plano dibujado: sin perder nada
    if(b&&b.size>4e6)b=await new Promise(res=>cv.toBlob(res,'image/jpeg',.9)); // uno escaneado es una foto: en JPEG pesa mucho menos
    cv.width=cv.height=0; // suelta la memoria del lienzo
    const u=b?URL.createObjectURL(b):'';if(u)urlsHojas.push(u);
    const i=u?await cargarImg(u):null;
    if(!i)throw new Error('No se pudo pasar a imagen la página '+p);
    out.push(i);avance();
  }
  return out;
}
async function imprimirPlanos(c){
  const pl=planosDe(c),papel=pl.filter(a=>!a.link).length; // fotos y PDF: lo que entra en la impresión
  if(!pl.length)return;
  if(imprimiendo){toast('Los planos ya se están preparando para imprimir.',true);return;}
  if(!papel){
    if(pl.length===1){ // un solo plano, en Drive: se abre (el navegador deja abrir una sola pestaña por toque)
      window.open(pl[0].link,'_blank','noopener,noreferrer');
      toast('El plano está en Drive: se abrió en otra pestaña para imprimirlo desde ahí.',true);
    }else avisoPlanos(c,pl.map((a,k)=>({a,k,falta:'drive'})),[]); // varios en Drive: la ventana, con un link para cada uno
    return;
  }
  imprimiendo=true;
  soltarHojas();
  toast(papel>1?'Preparando los planos para imprimir…':'Preparando el plano para imprimir…',true);
  try{
    // falta: por qué un plano no entra ('drive', 'foto' que no carga, 'pdf' que no abre, 'largo')
    const res=pl.map((a,k)=>({a,k,imgs:[],falta:a.link?'drive':'',pags:0}));
    const fotos=res.filter(r=>!r.a.link&&!r.a.pdf),pdfs=res.filter(r=>r.a.pdf);
    // las fotos, todas a la vez (ya están achicadas)
    await Promise.all(fotos.map(async r=>{const i=await cargarImg(urlAdj(c,r.a));if(i)r.imgs=[i];else r.falta='foto';}));
    if(pdfs.length){
      let pdfjs=null,wk=null;const tareas=[];
      try{
        try{pdfjs=await aTiempo(cargarPdfjs(),PDF_ESPERA);wk=new pdfjs.PDFWorker({verbosity:0});}catch(e){pdfs.forEach(r=>{r.falta='pdf';});}
        // Primero se abren todos, para saber cuántas hojas son: cuantas más, cada una sale un poco más liviana.
        if(wk)for(const r of pdfs){
          try{
            const resp=await fetch(urlAdj(c,r.a),{credentials:'same-origin'});
            if(!resp.ok)throw new Error('HTTP '+resp.status);
            const tarea=pdfjs.getDocument({data:new Uint8Array(await resp.arrayBuffer()),worker:wk,wasmUrl:PDFJS+'wasm/',verbosity:0,disableWorkerRendering:true});
            tareas.push(tarea);
            r.doc=await aTiempo(tarea.promise,PDF_ESPERA);r.pags=r.doc.numPages;
            if(r.pags>PDF_MAX_PAGS)r.falta='largo';
          }catch(e){r.falta='pdf';}
        }
        let total=fotos.filter(r=>!r.falta).length;
        pdfs.forEach(r=>{if(!r.falta){if(total+r.pags>HOJAS_MAX)r.falta='largo';else total+=r.pags;}});
        let hechas=fotos.filter(r=>!r.falta).length;
        const avance=()=>{hechas++;toast('Preparando los planos para imprimir… '+hechas+' de '+total+' hojas',true);};
        for(const r of pdfs){
          if(r.falta)continue;
          try{r.imgs=await paginasDePdf(r.doc,total>30?1600:total>10?2200:3000,avance);}catch(e){r.imgs=[];r.falta='pdf';}
        }
      }finally{
        tareas.forEach(t=>{try{t.destroy();}catch(e){}});
        if(wk)try{wk.destroy();}catch(e){}
        pdfs.forEach(r=>{delete r.doc;});
      }
    }
    const hojas=[];
    res.forEach(r=>{if(!r.falta)r.imgs.forEach((img,p)=>hojas.push({img,k:r.k,pag:p+1,de:r.imgs.length}));});
    const faltan=res.filter(r=>r.falta);
    if(!hojas.length){
      if(faltan.every(r=>r.falta==='foto'))toast(pl.length>1?'No se pudieron cargar los planos. Probá de nuevo.':'No se pudo cargar el plano. Probá de nuevo.');
      else avisoPlanos(c,faltan,[]);
      return;
    }
    const base=armarHojas(c,hojas,pl.length);
    // Si alguno no entra, o el navegador ya no deja imprimir sin otro toque (en el celular, después de una espera
    // larga), la ventana pregunta antes; si no, sale directo, como siempre.
    const activo=!navigator.userActivation||navigator.userActivation.isActive;
    if(faltan.length||!activo)avisoPlanos(c,faltan,hojas,base);
    else imprimirHojas(c,new Set(hojas.map(x=>x.k)).size,base);
  }catch(e){
    soltarHojas();toast(pl.length>1?'No se pudieron preparar los planos. Probá de nuevo.':'No se pudo preparar el plano. Probá de nuevo.');
  }finally{imprimiendo=false;}
}
// Las hojas, una por foto o por página de PDF, en #hojas (en la pantalla no se ven). Devuelve para qué lado va la
// mayoría. La hoja de cada plano va acostada si el plano es más ancho que alto; si el navegador no sabe darle a cada
// hoja su orientación, van todas como la mayoría, y el tope de alto de cada plano es el de la hoja en la que sale.
function armarHojas(c,hojas,n){
  const nr=nroTxt(c),quien=[nr==='Sin N°'?'':'N° '+nr,String(c.nombre||'').trim()].filter(Boolean).join(' · '),mat=[c.material,c.concepto].filter(Boolean).join(' · ');
  const lado=i=>i.naturalWidth>i.naturalHeight?'ac':'pa',imgs=hojas.map(x=>x.img),base=imgs.filter(i=>lado(i)==='ac').length*2>=imgs.length?'ac':'pa';
  const porHoja=!!(window.CSS&&CSS.supports&&CSS.supports('page','hoja-ac'));
  const h=document.getElementById('hojas');
  h.classList.toggle('una',!porHoja||imgs.every(i=>lado(i)===base)); // todas las hojas para el mismo lado
  // Qué plano es, si la ficha tiene varios, y qué página, si es un PDF de varias. Va al final del renglón y no se
  // corta nunca: si no entra, lo que se acorta es el material.
  const cual=x=>{const t=[n>1?'Plano '+(x.k+1)+' de '+n:'',x.de>1?'pág. '+x.pag+' de '+x.de:''].filter(Boolean).join(' · ');return t.charAt(0).toUpperCase()+t.slice(1);};
  h.innerHTML=hojas.map(x=>{const q=cual(x);return '<div class="hoja" data-hoja="'+(porHoja?lado(x.img):base)+'"><div class="dato"><b>'+esc(quien)+'</b><span>'+(mat?'<i>'+esc(mat)+'</i>':'')+(q?'<em>'+(mat?'\u00a0· ':'')+esc(q)+'</em>':'')+'</span></div></div>';}).join('');
  [...h.children].forEach((d,k)=>d.appendChild(hojas[k].img));
  return base;
}
function imprimirHojas(c,np,base){ // np: cuántos planos salen (un PDF de varias páginas es un plano)
  const st=document.createElement('style');st.id='hojasPag';
  st.textContent='@page{size:'+(base==='ac'?'landscape':'portrait')+';margin:10mm}@page hoja-ac{size:landscape;margin:10mm}@page hoja-pa{size:portrait;margin:10mm}';
  document.head.appendChild(st);
  document.documentElement.classList.add('imprime');
  toastFuera();
  // el título de la página es el nombre que el navegador le propone al archivo si se guarda como PDF
  const n=nroTxt(c);
  tituloDeAntes=document.title;document.title=(np>1?'Planos ':'Plano ')+[n==='Sin N°'?'':n,String(c.nombre||'').trim()].filter(Boolean).join(' - ');
  window.print();
  // Las hojas se sacan al primer toque o tecla de después, no apenas vuelve print(): en el celular print() vuelve
  // antes de que la hoja esté armada, y sacarlas ahí la dejaría en blanco.
  const soltar=()=>{document.removeEventListener('pointerdown',soltar,true);document.removeEventListener('keydown',soltar,true);soltarHojas();};
  setTimeout(()=>{if(document.getElementById('hojasPag')===st){document.addEventListener('pointerdown',soltar,true);document.addEventListener('keydown',soltar,true);}},600);
}
// La ventana de antes de imprimir. Dice qué plano no entra y por qué, con su link para abrirlo e imprimirlo desde ahí
// (tocar un link abre la pestaña: es un toque). Con hojas armadas, "Imprimir" las manda; cerrarla de cualquier otra
// forma las suelta. Sin hojas (todos en Drive, o ninguno se pudo preparar) solo informa.
function avisoPlanos(c,faltan,hojas,base){
  const n=planosDe(c).length,sale=new Set(hojas.map(x=>x.k)).size;
  toastFuera(); // el "Preparando…" ya terminó: que no quede abajo de la ventana
  const POR={drive:'Está en Drive.',foto:'La foto no se pudo cargar.',pdf:'El PDF no se pudo abrir acá.'};
  const li=faltan.map(r=>'<li><span>Plano'+(n>1?' '+(r.k+1):'')+'</span><div>'+(r.falta==='largo'?'Es un PDF de '+r.pags+' páginas: se imprime desde ahí, con las que hagan falta.':POR[r.falta])+' <a href="'+esc(r.a.link||urlAdj(c,r.a))+'" target="_blank" rel="noopener noreferrer">'+(r.falta==='drive'?'Abrir en Drive':r.falta==='foto'?'Abrirla':'Abrirlo')+'</a></div></li>').join('');
  const caja=b=>'<div class="conf">'+b+'<ul>'+li+'</ul></div>';
  const titulo=(n>1?'Planos · ':'Plano · ')+nroTxt(c);
  if(!hojas.length){
    abrirModal(titulo,'<p>'+(faltan.every(r=>r.falta==='drive')?'Los planos están en Drive: se imprimen desde ahí.':(n>1?'No se pudo preparar ningún plano para imprimir.':'No se pudo preparar el plano para imprimir.'))+'</p>'+caja(''),'Cerrar',cerrarModal);
    $('mCancelar').style.display='none';
    return;
  }
  const p=!faltan.length?(hojas.length>1?'Las '+hojas.length+' hojas están listas.':'La hoja está lista.')
    :(sale>1?'Se imprimen '+sale:'Se imprime '+sale)+' de los '+n+' planos'+(hojas.length>sale?' ('+hojas.length+' hojas)':'')+'.';
  abrirModal(titulo,'<p>'+p+'</p>'+(faltan.length?caja('<b>'+(faltan.length>1?'No entran en esta impresión':'No entra en esta impresión')+'</b>'):''),'Imprimir',()=>{modalAlCerrar=null;cerrarModal();imprimirHojas(c,sale,base);});
  modalAlCerrar=soltarHojas;
}
const ICO_ENL='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 007.07 0l3-3a5 5 0 00-7.07-7.07l-1.5 1.5"/><path d="M14 11a5 5 0 00-7.07 0l-3 3a5 5 0 007.07 7.07l1.5-1.5"/></svg>';
async function cargarEnlaces(o){ // o.vivo: lo pide el tablero en vivo (redibuja sin que salte lo que está a la vista)
  if(!YO.puede.contratos)return; // sin acceso a Relación-Contrato no hay marca que mostrar
  let n={},nt={},ok=false;
  try{
    const r=await fetch('/calculadora/api/contratos.php?enlaces=1',{credentials:'same-origin',cache:'no-store'});
    const j=r.ok?await r.json():null;
    if(j&&j.ok&&j.enlaces&&typeof j.enlaces==='object'){n=j.enlaces;ok=true;if(j.notas&&typeof j.notas==='object')nt=j.notas;}
  }catch(e){}
  if(JSON.stringify(n)===JSON.stringify(ENLACES)&&JSON.stringify(nt)===JSON.stringify(NOTAS_C)&&ok===ENLACES_OK)return;
  ENLACES=n;NOTAS_C=nt;ENLACES_OK=ok;
  CARDS.forEach(c=>{c._txt='';}); // el buscador también encuentra lo que dice la nota del contrato
  if(o&&o.vivo){VIVO.redib=true;vivoAplicar();} // en vivo: cuando nadie esté haciendo nada
  else if(!drag&&libre())dibujar();
}
let colMovil=localStorage.getItem('bs-tablero-col')||'medir';
let ocupado=false;  // hay un guardado en curso
let fechaKey='';    // tarjeta a la que se le está eligiendo fecha
let drag=null;      // arrastre en curso
let buscado=[];     // palabras del buscador, ya sin mayúsculas ni acentos
let buscadoTel=null; // si lo escrito entero es un teléfono, sus formas (ver telFormas)
// FICHAS PLEGADAS: para que una columna no sea infinita hacia abajo, cada ficha se ve en dos o tres
// renglones (quién, qué, y en qué está) y se abre al tocarla. De entrada vienen todas plegadas: así
// se ve la cola entera de un vistazo. El botón de arriba ("Abrir todas") las muestra completas.
let vistaTodas=false;
try{vistaTodas=localStorage.getItem('bs-tablero-vista')==='completas';}catch(e){}
let VISTA={};        // lo que se abrió o plegó a mano: key → true / false
let UNICA='';        // key de la única ficha que deja el buscador, si es una sola
let ultimoArrastre=0;// para que soltar una ficha arrastrada no cuente como "tocarla"
// Modo "una sola ficha" (?solo=0042-1): lo usa el calendario para mostrar la ficha completa adentro
// de su ventana. Es esta misma página sin encabezado ni columnas: una única ficha, con todo lo suyo.
const SOLO=(()=>{const k=new URLSearchParams(location.search).get('solo')||'';return /^\d{4,}-\d+$/.test(k)?k:'';})();
if(SOLO)document.documentElement.classList.add('solo');
// Vista del tablero: una etapa a la vez, con sus pestañas, en todas las pantallas (dueño, 17/12/2026: "sacamos la
// vista kanban; la vista que quedará por defecto es la de por etapa"). Hasta ese día la computadora tenía además la
// vista en columnas (las cinco etapas juntas), con su interruptor, etapas que se plegaban y un alto fijo por columna;
// lo que este navegador recordaba de eso ('bs-tablero-disposicion', 'bs-tablero-cerradas') ya no se lee. La ficha
// suelta que abre el calendario (SOLO) no lleva pestañas.
if(!SOLO)document.documentElement.classList.add('por-etapa');
// Los filtros de cada etapa vienen guardados detrás del botón "Filtrar", para que el encabezado no
// se coma la etapa. Lo que se abre queda recordado; un filtro prendido siempre se ve.
let filtrosAb={};
try{(JSON.parse(localStorage.getItem('bs-tablero-filtros')||'[]')||[]).forEach(k=>{filtrosAb[k]=true;});}catch(e){}
const falta={}; // filtros "le falta…" encendidos: plano, foto de bacha y fecha (Por medir), turno (Por instalar)
let recien=null;    // última tarjeta movida (o rebotada), para animarla: {key,tipo,t}
// El tablero en vivo (17/12/2026; ver "EL TABLERO EN VIVO", más abajo). v y vc: los sellos de lo último que se dibujó;
// crudo: lo último que mandó el servidor, para no redibujar si no cambió nada que se vea; marca: sube con cada guardado y
// cada carga común, y una carga en vivo que la ve cambiar en el camino se descarta (podría traer algo de antes).
const VIVO={v:'',vc:'',crudo:'',t:0,tA:0,enVuelo:false,pend:false,pendC:false,redib:false,fallos:0,caido:false,pregunto:0,
  toque:Date.now(),abajo:0,miScroll:0,marca:0,cargando:0,escribiendo:0,noAntes:0,fallosCarga:0,pag:'',pagDesde:0};
let FIRMAS={};      // key → cómo vino la ficha la última vez: así se sabe cuál cambió en otra pantalla
const slot=document.createElement('div'); // "Soltar acá", viaja de columna en columna

const $=id=>document.getElementById(id);
const esc=s=>String(s==null?'':s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const DIAS=['dom','lun','mar','mié','jue','vie','sáb'];

function partes(iso){const p=iso.split('-').map(Number);return new Date(p[0],p[1]-1,p[2]);}
const MESES=['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
const DIAS_L=['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];
// La semana en curso, de lunes a viernes: "Semana 16-20 de noviembre" (o "Semana 30 nov - 4 dic" si cruza de mes).
function semanaTxt(iso,corto){
  const l=partes(iso);l.setDate(l.getDate()-((l.getDay()+6)%7));
  const v=new Date(l);v.setDate(l.getDate()+4);
  const m=d=>MESES[d.getMonth()],mismo=l.getMonth()===v.getMonth();
  if(corto)return 'Sem '+l.getDate()+(mismo?'':' '+m(l).slice(0,3))+'-'+v.getDate()+(mismo?'':' '+m(v).slice(0,3));
  return 'Semana '+(mismo?l.getDate()+'-'+v.getDate()+' de '+m(l):l.getDate()+' '+m(l).slice(0,3)+' - '+v.getDate()+' '+m(v).slice(0,3));
}
function fechaLarga(iso){const d=partes(iso);return DIAS_L[d.getDay()]+' '+d.getDate()+' de '+MESES[d.getMonth()];}
// Cuánto tiempo estuvo la ficha en una etapa (dueño, 18/11/2026). Los días los cuenta el servidor.
const estuvoTxt=n=>n===0?'menos de un día':(n===1?'1 día':n+' días');
const haceTxt=n=>n===0?'entró hoy':(n===1?'está hace 1 día':'está hace '+n+' días');
function ddmm(iso){const p=iso.split('-');return p[2]+'/'+p[1];}
function fechaCorta(iso){return DIAS[partes(iso).getDay()]+' '+ddmm(iso);}
function lunesDe(iso){ // lunes de la semana de esa fecha, YYYY-MM-DD
  const d=partes(iso);
  d.setDate(d.getDate()-((d.getDay()+6)%7));
  return d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0');
}
function nombreCorto(n){
  const t=String(n||'').trim().split(/\s+/).filter(Boolean);
  if(t.length<2||!/[a-záéíóúñ]/i.test(t[0]))return t.join(' ');
  return t[0]+' '+t[t.length-1].charAt(0).toUpperCase()+'.';
}
function plataSena(sn){
  return (sn.moneda==='USD'?'USD ':'$ ')+Number(sn.monto).toLocaleString('es-AR',{maximumFractionDigits:2});
}
const BACHA={nuestra:'nuestra',cliente:'del cliente',no:'no lleva'};
function textoAcceso(a){
  if(a.modo==='pb')return 'planta baja';
  if(a.modo==='ascensor')return 'por ascensor';
  return 'por escalera, '+a.pisos+(a.pisos===1?' piso':' pisos');
}
function leerMonto(txt){ // "250.000" → 250000 · "1.250,50" → 1250.5 · "1500.5" → 1500.5
  let t=String(txt).replace(/[^\d.,]/g,'');
  if(t.indexOf(',')>=0)t=t.replace(/\./g,'').replace(',','.');
  else if(/^\d{1,3}(\.\d{3})+$/.test(t))t=t.replace(/\./g,'');
  const n=parseFloat(t);
  return isFinite(n)?n:0;
}
function waLink(cel){
  let d=String(cel||'').replace(/\D/g,'');
  if(d.length<8)return '';
  if(d.indexOf('54')!==0)d='549'+d.replace(/^0/,'');
  return 'https://wa.me/'+d;
}
function toast(msg,ok){ // ok=true: aviso bueno (verde); si no, algo falta o falló (rojo)
  const t=$('toast');t.textContent=msg;t.classList.toggle('ok',!!ok);t.classList.add('show');
  clearTimeout(toast._t);toast._t=setTimeout(()=>t.classList.remove('show'),4500);
}
function toastFuera(){clearTimeout(toast._t);$('toast').classList.remove('show');}

async function pedir(url,body){
  // keepalive: un guardado que ya salió termina aunque la página o la ventana del calendario se cierre enseguida.
  const opt=body?{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(body),keepalive:true}:{};
  opt.credentials='same-origin';
  // Mientras un guardado va y vuelve, el tablero en vivo no redibuja, y lo que traiga de antes se descarta.
  if(body){VIVO.escribiendo++;VIVO.marca++;}
  try{
    const r=await fetch(url,opt);
    if(r.status===401){location.href='/calculadora/login.php';throw new Error('Sesión vencida');}
    let j=null;
    try{j=await r.json();}catch(e){}
    if(!j||!j.ok)throw new Error((j&&j.error)||'No se pudo conectar con el servidor');
    return j;
  }finally{
    if(body){VIVO.escribiendo--;VIVO.marca++;}
  }
}

// Cómo vino una ficha, sin lo que cambia solo con el día (los días en la etapa y el historial).
const firma=c=>JSON.stringify(c,(k,v)=>k==='etapa_dias'||k==='historia'?undefined:v);
// o.vivo: la trae el tablero en vivo porque algo cambió en otra pantalla (ver "EL TABLERO EN VIVO").
async function cargar(o){
  const vivo=!!(o&&o.vivo);
  const marca=vivo?VIVO.marca:++VIVO.marca; // una carga común deja sin efecto a una en vivo que esté en camino
  VIVO.cargando++;
  try{
    const j=await pedir(API);
    if(drag){if(vivo)VIVO.pend=true;return;} // no redibujar con una tarjeta en el aire
    // En vivo, si en el camino se guardó algo o arrancó otra carga, lo que llegó puede ser de antes: se descarta y lo trae
    // la próxima pregunta. Si la persona empezó a hacer algo, no se le redibuja encima: se aplica cuando termine.
    if(vivo&&(marca!==VIVO.marca||!libreVivo())){if(marca===VIVO.marca){VIVO.pend=true;vivoAplicar();}return;}
    VIVO.v=j.v||'';VIVO.vc=j.vc||'';VIVO.fallosCarga=0;VIVO.noAntes=0;
    const {v,vc,...resto}=j,crudo=JSON.stringify(resto),primera=!VIVO.crudo;
    if(vivo&&crudo===VIVO.crudo){cargarEnlaces({vivo:true});if(VIVO.redib)vivoAplicar();return;} // cambió el sello, pero nada de lo que se ve
    VIVO.crudo=crudo;
    const antes={firmas:FIRMAS,etapas:{}};
    CARDS.forEach(c=>{antes.etapas[c.key]=c.etapa;});
    FIRMAS={};(j.cards||[]).forEach(c=>{FIRMAS[c.key]=firma(c);});
    ETAPAS=j.etapas;CARDS=j.cards;HOY=j.hoy;
    ETAPAS_RET={};(j.etapas_retira||[]).forEach(e=>{ETAPAS_RET[e.id]=e;});SIN_MED=j.sin_medicion||SIN_MED;PLAZO_RET=j.plazo_retira||PLAZO_RET;
    cargarEnlaces(vivo?{vivo:true}:null); // aparte y sin esperar: el tablero no depende de esto
    $('papB').hidden=!j.papelera;$('papB').textContent='Papelera · '+(j.papelera||0);
    $('archB').hidden=!j.archivadas;$('archB').textContent='Archivadas · '+(j.archivadas||0);ajustarTopeMenu();INSTALADORES=j.instaladores||[];FABRICADORES=j.fabricadores||[];CORTADORES=j.cortadores||[];APROB=j.aprobaciones||[];PUEDE_APROBAR=!!j.puede_aprobar;MEDIDORES=j.medidores||[];
    if(vivo&&!primera)dibujarVivo(antes);else dibujar();
  }catch(e){
    // En vivo no se avisa nada: si el servidor sigue sin contestar, lo dice "Sin conexión". Se vuelve a probar, cada vez
    // más espaciado (hasta 30 segundos) si lo que falla es la carga y no la pregunta.
    if(vivo){VIVO.pend=true;VIVO.fallosCarga++;VIVO.noAntes=Date.now()+Math.min(30000,1500*Math.pow(2,VIVO.fallosCarga));return;}
    if(!CARDS.length)$('board').innerHTML='<div class="aviso" style="grid-column:1/-1">'+esc(e.message)+'</div>';
    else toast(e.message);
  }finally{
    VIVO.cargando--;
  }
}

const etapaDe=id=>ETAPAS.find(e=>e.id===id);
// La etapa PARA ESA FICHA: la común o, si la mesada se retira, la suya (mismo id, otros tildes y otros textos).
// Todo lo que mira los tildes, la fecha o el botón de una ficha pasa por acá. Lo que es de la columna (título,
// filtros, avisos) sigue saliendo de etapaDe().
const defEn=(c,id)=>(c&&c.retira&&ETAPAS_RET[id])||etapaDe(id);
const defDe=c=>defEn(c,c.etapa);
// ¿El medidor de la ficha es "Sin medición"? (el cliente trae las medidas: la obra queda como ya medida)
const sinMed=c=>c.medidor.length===1&&c.medidor[0]===SIN_MED;
const cardDe=key=>CARDS.find(c=>c.key===key);
const columnas=()=>ETAPAS.filter(e=>!e.aparte); // las columnas, en orden
// Qué le falta a la tarjeta para salir de su etapa: los tildes del trabajo. Mismas reglas que el servidor.
// No frenan el pase (dueño, 18/11/2026): el día y la hora del turno, ni "Turno confirmado".
const liberado=(c,e,k)=>!!e.confirma&&k.id===e.confirma;
function faltanDe(c,e){
  e=defEn(c,e.id); // aunque llegue la etapa de la columna, se miran los tildes de ESA ficha
  return e.checks.filter(k=>!c.checks[k.id]&&!liberado(c,e,k)).map(k=>k.label);
}
// A la obra le falta el turno que su etapa exige para salir (Por instalar: día y hora).
function sinTurno(c){
  const e=defDe(c);
  if(e.exige_fecha)return !hecho(c)&&(!c.fecha||!!(e.pide_hora&&!c.hora)); // Por instalar: falta el día o la hora (ya instalada, no aplica)
  if(e.avisa_fecha)return !c.fecha&&!hecho(c);                // Por medir: sin fecha acordada (si ya se midió, no aplica)
  return false;
}
// La obra ya cumplió el paso principal de su etapa (en Por medir: ya se midió).
function hecho(c){
  const e=defDe(c);
  return !!(e.boton&&c.checks[e.boton]);
}
// "Por avanzar": la ficha necesita que alguien haga algo YA para no quedarse parada.
//   - ya está hecha (medida, cortada, fabricada) y sigue en la columna
//   - tenía fecha y se le pasó sin hacerse
//   - le falta un paso que la etapa marca como urgente (Por cortar: entregarla al cortador)
function urgente(c){
  const e=defDe(c);
  if(!e.boton)return false;
  return hecho(c)||atrasada(c)||(e.urge||[]).some(k=>!c.checks[k]);
}
// Detalle del aviso "N por avanzar": cuántas por cada motivo. Cada ficha cuenta una sola vez,
// por su motivo más avanzado (hecha > atrasada > le falta el tilde de "urge"), así la suma da N.
// Con html=true devuelve lo mismo con cada número en negrita: es el texto del aviso de la columna.
function motivosAvanzar(e,cards,html){
  let h=0,a=0,u=0;
  cards.filter(urgente).forEach(c=>{if(hecho(c))h++;else if(atrasada(c))a++;else u++;});
  const t=e.hecha_txt||[],p=[];
  if(u)p.push([u,e.urge_txt||'sin empezar']);
  if(a)p.push([a,a===1?'atrasada':'atrasadas']);
  if(h)p.push([h,h===1?(t[0]||'hecha'):(t[1]||'hechas')]);
  return p.map(x=>html?'<b>'+x[0]+'</b> '+esc(x[1]):x[0]+' '+x[1]).join(' · ');
}
// Plazo prometido al cliente (semana estimada de entrega): '' | 'cerca' (vence hoy o en los próximos 6 días) | 'vencida'.
// Son días corridos desde la medición: vence el día exacto (c.limite), no al terminar la semana.
// Una obra ya instalada no vence más (dueño, 19/11/2026): el plazo es para entregar, y ya se entregó.
function plazo(c){
  if(!c.limite||c.etapa==='archivar'||(defDe(c).boton==='instalado'&&c.checks.instalado))return '';
  return c.limite<HOY?'vencida':(c.limite<=masDias(HOY,6)?'cerca':'');
}
function masDias(iso,n){const d=partes(iso);d.setDate(d.getDate()+n);return d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0');}
let plazoF=''; // aviso general prendido ('atrasada' | 'vencida' | 'cerca'): muestra solo esas fichas
// Instalaciones que se pisan: mismo día, mismo instalador y menos de CHOQUE_MIN minutos entre una y otra.
const CHOQUE_MIN=120;
let CHOQUES={}; // key → ["David también instala 10:00 hs · 0041 Carolina P.", …]
function minutos(h){const m=/^(\d\d):(\d\d)$/.exec(h||'');return m?m[1]*60+(+m[2]):null;}
function calcularChoques(){
  CHOQUES={};
  const l=CARDS.filter(c=>defDe(c).exige_fecha&&c.fecha&&c.fecha>=HOY&&c.hora&&c.equipo.length); // la que se retira no lleva instaladores
  const anotar=(a,b,quien)=>{(CHOQUES[a.key]=CHOQUES[a.key]||[]).push(quien.join(', ')+(quien.length>1?' también instalan ':' también instala ')+b.hora+' hs · '+(b.manual?(b.nro_contrato?b.nro_contrato+' ':''):b.cliente_nro+' ')+(nombreCorto(b.nombre)||''));};
  for(let i=0;i<l.length;i++)for(let j=i+1;j<l.length;j++){
    const a=l[i],b=l[j];
    if(a.fecha!==b.fecha||Math.abs(minutos(a.hora)-minutos(b.hora))>=CHOQUE_MIN)continue;
    const quien=a.equipo.filter(x=>b.equipo.indexOf(x)>=0);
    if(quien.length){anotar(a,b,quien);anotar(b,a,quien);}
  }
}
const sePisa=c=>!!CHOQUES[c.key];
function atrasada(c){ // la fecha pasó y no se cumplió (o la tarjeta sigue en la columna)
  const e=defDe(c);
  return !!(e.fecha&&c.fecha&&c.fecha<HOY&&!(e.cierra&&c.checks[e.cierra]));
}
// Qué falta para llevar la tarjeta a esa etapa (misma regla que el server):
// hacia atrás o hacia Retiro, nada; hacia adelante, los tildes de todo lo de atrás.
function faltaPara(c,destino){
  const d=etapaDe(destino);
  if(d&&d.oculta&&c.etapa!==destino)return ['"'+d.titulo+'" está desactivado por ahora'];
  const cols=columnas();
  const i=cols.findIndex(e=>e.id===c.etapa),j=cols.findIndex(e=>e.id===destino);
  if(j<0||(i>=0&&j<i))return [];
  let f=[];
  // desde la etapa en la que está (o desde el principio, si viene de Retiro) hasta la anterior al destino
  for(let n=Math.max(i,0);n<j;n++)f=f.concat(faltanDe(c,cols[n]));
  return f;
}

const urlAdj=(c,a)=>API_ADJ+'?nro='+encodeURIComponent(c.cliente_nro)+'&sub='+c.sub+'&id='+a.id;
function htmlAdjuntos(c,desplegada){
  let h='';
  c.adjuntos.forEach(a=>{
    h+='<button type="button" class="adj'+(a.pdf?' pdf':'')+(a.link?' link':'')+'" data-act="ver" data-id="'+esc(a.id)+'" aria-label="'+ADJ[a.tipo]+(a.link?' (link de Drive)':'')+'">'+
      (a.link?'Drive':(a.pdf?'PDF':'<img loading="lazy" alt="" src="'+esc(urlAdj(c,a))+'&t=1">'))+'<span>'+ADJ[a.tipo]+'</span></button>';
  });
  // Bacha y plano se suman en Por medir (o desde "Más"); la foto de entrega, cuando se instala.
  if(c.etapa==='medir'||desplegada||!OPERA){ // quien solo adjunta los tiene siempre a mano
    h+='<button type="button" class="adj mas" data-act="adjuntar" data-tipo="bacha">+ Foto bacha</button>';
    h+='<button type="button" class="adj mas" data-act="adjuntar" data-tipo="plano">+ Plano</button>';
  }
  if(c.etapa==='instalar'||c.etapa==='archivar'){
    h+='<button type="button" class="adj mas" data-act="adjuntar" data-tipo="entrega">+ Foto entrega</button>';
  }
  // Quien no opera el tablero carga o corrige desde acá de quién es la bacha y su modelo.
  if(SOLO_BACHA)h+='<button type="button" class="adj mas bacha-b" data-act="bacha">'+(c.bacha?'Bacha: '+esc(c.bacha==='no'?'no lleva':BACHA[c.bacha]+(c.bacha_modelo?' · '+c.bacha_modelo:' · sin modelo')):'+ Modelo de bacha')+'</button>';
  return h?'<div class="c-adj">'+h+'</div>':'';
}

// --- buscar por teléfono, como venga (dueño, 20/11/2026) ---
// "+54 9 11 5555-1234" (como se copia de WhatsApp), "9 11 5555-1234", "011 15 5555-1234" y "1155551234" son el
// mismo número. telFormas() devuelve las formas de buscar lo escrito, en dígitos, o null si no es un teléfono:
// le va sacando lo que no es del número (el país, el 9 del celular, el 0, el 15). Con el "+" adelante se sacan
// siempre; sin el "+", solo si lo que queda sigue siendo largo: así un N° corto se sigue buscando como texto.
// Esta función está igual en el tablero y en Relación-Contrato: si se toca una, se toca la otra.
function telFormas(q){
  const s=String(q==null?'':q).replace(/[‎‏‪-‮]/g,'').trim();
  if(!s||!/^[\d\s+()\-.‐-― ]+$/.test(s))return null;
  const mas=/^\(?\s*\+/.test(s),d=s.replace(/\D/g,'');
  if(!mas&&d.length<6)return null;
  const f=[d],ult=()=>f[f.length-1];
  const sacar=(pre,min)=>{const u=ult();if(u.indexOf(pre)===0&&u.length-pre.length>=min)f.push(u.slice(pre.length));};
  if(mas){sacar('54',0);sacar('9',0);}
  else{sacar('00',8);sacar('54',8);sacar('9',/^911/.test(ult())?4:6);}
  sacar('0',6);
  const u=ult(),m=/^(11|[23]\d{2,3})15(\d{6,8})$/.exec(u);
  if(m&&u.length===12)f.push(m[1]+m[2]);          // 11 15 5555-1234
  else if(/^15\d{8}$/.test(u))f.push(u.slice(2)); // 15 5555-1234, sin característica
  return f;
}
// ¿El teléfono guardado es el que se busca? Alcanza con que una forma de lo escrito esté adentro de una del guardado.
function telCoincide(formas,guardado){
  const g=telFormas(guardado)||[String(guardado==null?'':guardado).replace(/\D/g,'')];
  if(formas.some(x=>g.some(y=>y.indexOf(x)>=0)))return true;
  const a=formas[formas.length-1],b=g[g.length-1];             // lo más pelado de cada uno
  return a.length>=8&&b.length>=8&&a.slice(-8)===b.slice(-8);   // el mismo número, guardado sin la característica o con otra forma
}
// Buscador: sin mayúsculas ni acentos, y tienen que estar todas las palabras.
const plano=t=>String(t==null?'':t).toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'');
function coincide(c){
  if(!buscado.length)return true;
  // Lo escrito entero es un teléfono: se busca como teléfono, en cualquiera de sus formas (antes "+54 9 11 …" se
  // partía en palabras y no encontraba nada). Si no coincide, sigue la búsqueda de siempre.
  if(buscadoTel&&telCoincide(buscadoTel,c.celular))return true;
  if(!c._txt)c._txt=plano([c.cliente_nro+'-'+c.sub,c.nro_contrato||'',c.nombre,c.material,c.concepto,c.zona,c.direccion,c.celular,String(c.celular||'').replace(/\D/g,''),c.nota,NOTAS_C[c.key]||'',c.bacha_modelo,c.equipo.join(' '),c.fabrica.join(' '),c.medidor.join(' '),c.cortador.join(' '),c.retira?'retira se retira':''].join(' '));
  return buscado.every(w=>c._txt.indexOf(w)>=0);
}

// ¿Le falta ese adjunto? La foto de bacha no se pide si la obra no lleva bacha.
function sinAdjunto(c,tipo){
  if(tipo==='bacha'&&c.bacha==='no')return false;
  return !c.adjuntos.some(a=>a.tipo===tipo);
}

// ============================================================
// Material y color: el catálogo de la calculadora
// ============================================================
// calc.html es la única fuente de los colores; /api/colors-db.php los sirve (lo mismo que usa
// Presupuestos). Acá sirve para dos cosas: sugerir el material al cargar o editar una obra, con el
// formato "Marca · Color", y reconocer el color de cada ficha aunque esté escrito a mano
// ("Negro Boreal Pulido", "gris mara granito"), para poder juntar en la cola las del mismo color.
let CATALOGO=[];
const suelto=t=>String(t==null?'':t).toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/[^a-z0-9]+/g,' ').trim();
async function cargarCatalogo(){
  try{
    const r=await fetch('/calculadora/api/colors-db.php',{credentials:'same-origin'});
    const d=await r.json();
    if(!d.ok)throw new Error(d.error||'colors-db');
    d.colors.forEach(c=>{
      c._h=suelto(c.full);
      c._n=suelto(String(c.n).replace(/\([^)]*\)/g,' ').replace(/\*/g,' ')); // "Blanco Cana 24 (N y J)" → "blanco cana 24"
      c._m=suelto(c.marca_label);
    });
    CATALOGO=d.colors.filter(c=>c._n);
    MATCACHE={};
    if(CARDS.length)dibujar(); // con el catálogo ya se puede agrupar por color
  }catch(e){CATALOGO=[];} // sin catálogo no hay sugerencias; el texto se guarda igual
}
// El color de catálogo que corresponde a un texto de material: {c: entrada del catálogo, marca: true
// si la marca es segura}, o null si no se reconoce. Es una lectura del texto, no cambia la ficha.
// La marca importa: "Taj Mahal" existe en cuarcita y en Suprastone, y no son la misma placa.
let MATCACHE={};
function colorDe(texto){
  const t=suelto(texto);
  if(!t)return null;
  if(t in MATCACHE)return MATCACHE[t];
  const p=' '+t+' ';
  const nombra=x=>p.indexOf(' '+x._m+' ')>=0||(x._m==='suprastone'&&p.indexOf(' supra ')>=0); // el texto dice la marca
  let l=CATALOGO.filter(c=>c._h===t),exacto=l.length>0;          // 1) elegido de la lista: "Marca · Color"
  if(!l.length){
    // 2) el texto nombra un color del catálogo ("negro boreal pulido" → Negro Boreal): gana el nombre más largo
    const c=CATALOGO.filter(x=>p.indexOf(' '+x._n+' ')>=0).sort((x,y)=>y._n.length-x._n.length);
    if(c.length)l=c.filter(x=>x._n===c[0]._n);
  }
  if(!l.length&&t.length>=4){
    // 3) el texto es parte de un solo color ("suggar" → Blanco Suggar)
    const c=CATALOGO.filter(x=>(' '+x._n+' ').indexOf(' '+t+' ')>=0);
    if(c.length&&c.every(x=>x._n===c[0]._n))l=c;
  }
  let r=null;
  if(l.length){
    const dicha=l.filter(nombra);
    // la marca es segura si se eligió de la lista, si el color existe en una sola marca, o si el texto la nombra
    r=exacto||l.length===1?{c:l[0],marca:true}:(dicha.length===1?{c:dicha[0],marca:true}:{c:l[0],marca:false});
    // si el texto nombra OTRA marca que la del catálogo, la marca no es segura
    if(!exacto&&r.marca&&!nombra(r.c)&&CATALOGO.some(nombra))r.marca=false;
  }
  return MATCACHE[t]=r;
}
// Clave para juntar fichas del mismo color. Con marca segura, color + marca; si no, solo el color
// (se junta con las otras del mismo nombre que tampoco dicen la marca). Sin reconocer, el texto tal cual.
const claveColor=c=>{const k=colorDe(c.material);return k?k.c._n+'|'+(k.marca?k.c._m:'?'):suelto(c.material);};

const MAT_POR_DEFINIR='Por definir';
// Sugerencias de material en un campo de texto (Cargar obra, Editar obra).
function conCatalogo(idInput,idCaja){
  const input=$(idInput),caja=$(idCaja);
  if(!input||!caja)return;
  const pintar=()=>{
    const q=suelto(input.value);
    // "Por definir" va siempre primero (dueño, 18/11/2026): la obra se puede cargar aunque el cliente todavía no haya elegido el color.
    const pd=!q||suelto(MAT_POR_DEFINIR).indexOf(q)>=0?[{full:MAT_POR_DEFINIR,n:MAT_POR_DEFINIR,marca_label:'el cliente todavía no eligió'}]:[];
    const l=pd.concat(q?CATALOGO.filter(c=>c._h.indexOf(q)>=0):CATALOGO).slice(0,12);
    caja.innerHTML=l.length?l.map((c,i)=>'<div class="mat-item'+(i===0?' active':'')+'" data-full="'+esc(c.full)+'"><span>'+esc(c.n)+'</span><i>'+esc(c.marca_label)+'</i></div>').join('')
      :(CATALOGO.length?'<div class="mat-nada">No está en el catálogo de la calculadora. Se guarda igual, como lo escribiste.</div>':'');
    if(!l.length&&!CATALOGO.length){caja.classList.remove('open');return;}
    caja.classList.add('open');
  };
  // elegir del catálogo cambia el dato sin que el campo avise: si la confirmación estaba a la vista, se quita
  const elegir=el=>{input.value=el.dataset.full;caja.classList.remove('open');if(confFirma)confQuitar();};
  input.addEventListener('focus',pintar);
  input.addEventListener('input',pintar);
  input.addEventListener('keydown',ev=>{
    if(!caja.classList.contains('open'))return;
    const items=[...caja.querySelectorAll('.mat-item')];
    if(!items.length)return;
    let i=items.findIndex(x=>x.classList.contains('active'));
    if(ev.key==='ArrowDown'||ev.key==='ArrowUp'){
      ev.preventDefault();
      if(i>=0)items[i].classList.remove('active');
      i=ev.key==='ArrowDown'?(i+1)%items.length:(i<=0?items.length-1:i-1);
      items[i].classList.add('active');items[i].scrollIntoView({block:'nearest'});
    }else if(ev.key==='Enter'&&i>=0&&suelto(input.value)){ev.preventDefault();ev.stopPropagation();elegir(items[i]);}
    else if(ev.key==='Escape'){ev.stopPropagation();caja.classList.remove('open');}
  });
  // pointerdown: sirve igual con mouse y con dedo, y llega antes de que el campo pierda el foco
  caja.addEventListener('pointerdown',ev=>{const it=ev.target.closest('.mat-item');if(it){ev.preventDefault();elegir(it);}});
  input.addEventListener('blur',()=>setTimeout(()=>caja.classList.remove('open'),180));
}
// Lo escrito, llevado al formato del catálogo cuando se reconoce sin dudas (mismo texto que una opción).
function materialNormal(texto){
  const t=suelto(texto);
  if(!t)return '';
  const c=CATALOGO.find(x=>x._h===t)||(()=>{const l=CATALOGO.filter(x=>x._n===t);return l.length===1?l[0]:null;})();
  return c?c.full:String(texto).trim().replace(/\s+/g,' ');
}

// Orden de la cola dentro de una etapa.
// En las etapas con turno (medir, instalar) manda la fecha. En las que no tienen turno (cortar,
// fabricar) manda la semana en que hay que entregar, y dentro de la semana van juntas las del mismo
// color: así dos Negro Boreal de la misma semana se cortan una atrás de la otra. En Por instalar,
// a igual turno y entre las que todavía no lo tienen, va primero la que vence antes (15/12/2026).
// key de ficha → su grupo (semana + color). De lo que falta hacer: {lim, des}, el vencimiento y la llegada más
// tempranos. De lo ya hecho (cortado, fabricado): {n, hlim, hat}, cuántas son, y su vencimiento y su día más tempranos.
// {p}: cuántas faltan hacer. {ord}: el lugar del color dentro de su semana (0 = el primero).
let GRUPO={};
// Entre los colores de una misma semana, antes de mirar las semanas de al lado: el color que ya se empezó (tiene
// cortadas) va primero; después, los que no se empezaron: el suelto antes que el que son varios (el ejemplo del
// dueño, 27/11/2026: el boreal solo "se pone de primero", arriba de los dos suggar) y, a igual cantidad, el que
// vence antes. Todas se entregan esa semana: el día exacto pesa menos que no cortar un color de a pedazos.
function ordenColores(ga,gb){
  if(!!ga.n!==!!gb.n)return ga.n?-1:1;
  if(ga.n){
    if(ga.hlim!==gb.hlim)return ga.hlim<gb.hlim?-1:1;
    if(ga.hat!==gb.hat)return ga.hat<gb.hat?-1:1;
  }else{
    if(ga.p!==gb.p)return ga.p-gb.p;
    if(ga.lim!==gb.lim)return ga.lim<gb.lim?-1:1;
    if(ga.des!==gb.des)return ga.des<gb.des?-1:1;
  }
  return ga.color<gb.color?-1:(ga.color>gb.color?1:0);
}
function prepararColas(){
  GRUPO={};
  const g={},etapas={};
  CARDS.forEach(c=>{
    const e=etapaDe(c.etapa);
    if(!e||e.fecha)return;
    const color=claveColor(c),sem=c.semana||'',k=c.etapa+'|'+sem+'|'+color;
    let x=g[k];
    if(!x){
      x=g[k]={lim:'9999',des:'9999',n:0,p:0,hlim:'9999',hat:'9999',color:color,ord:0};
      const s=etapas[c.etapa]=etapas[c.etapa]||{};
      (s[sem]=s[sem]||[]).push(x);
    }
    if(hecho(c)){
      x.n++;
      if(c.limite&&c.limite<x.hlim)x.hlim=c.limite;
      if(c.boton_at&&c.boton_at<x.hat)x.hat=c.boton_at;
    }else{
      x.p++;
      if(c.limite&&c.limite<x.lim)x.lim=c.limite;
      if(c.desde&&c.desde<x.des)x.des=c.desde;
    }
    GRUPO[c.key]=x;
  });
  // El mismo color, pegado de una semana a la otra (dueño, 27/11/2026: "había una oportunidad para que blanco puro
  // de la semana anterior quede pegado a blanco puro de la siguiente"). Cada semana arranca con el color con el que
  // terminó la anterior, si lo tiene, y termina con uno que sigue en la siguiente. Lo demás queda como estaba.
  // Un color ya empezado no se manda al final: se termina primero. "Sin plazo todavía" no engancha con nadie.
  Object.keys(etapas).forEach(et=>{
    const sems=Object.keys(etapas[et]).sort((a,b)=>(a||'9999')<(b||'9999')?-1:1);
    let antes=null;
    sems.forEach((s,i)=>{
      const l=etapas[et][s].sort(ordenColores);
      if(s){
        const a=antes===null?-1:l.findIndex(x=>x.color===antes);
        if(a>0)l.unshift(l.splice(a,1)[0]);
        const sig=sems[i+1]?etapas[et][sems[i+1]].map(x=>x.color):[];
        let z=-1;
        for(let j=l.length-1;j>=0&&z<0;j--)if(sig.indexOf(l[j].color)>=0&&!l[j].n&&!(a>=0&&j===0))z=j;
        if(z>=0&&z<l.length-1)l.push(l.splice(z,1)[0]);
        antes=l[l.length-1].color;
      }
      l.forEach((x,j)=>{x.ord=j;});
    });
  });
}
function ordenCola(a,b){
  const ha=hecho(a),hb=hecho(b);
  // En las colas sin turno (cortar, fabricar) manda el calendario: primero la semana de entrega,
  // esté hecha o no. Una obra NO sube por estar cortada: queda en su semana.
  if(!etapaDe(a.etapa).fecha){
    const sa=a.semana||'9999',sb=b.semana||'9999';
    if(sa!==sb)return sa<sb?-1:1;
    // Dentro de la semana, el mismo color va todo junto, esté cortado o no (dueño, 27/11/2026: "si son de la misma
    // semana y el mismo material", la que falta tiene que ser la siguiente). Antes se juntaban solo las que faltaban
    // cortar: al cortarse dos de tres, la tercera quedaba lejos. El lugar de cada color en su semana lo deja
    // calculado prepararColas().
    const ga=GRUPO[a.key],gb=GRUPO[b.key];
    if(ga&&gb&&ga!==gb){
      if(ga.ord!==gb.ord)return ga.ord-gb.ord;
      if(ga.color!==gb.color)return ga.color<gb.color?-1:1;
    }
  }
  // Dentro de lo mismo (en las colas sin turno: el mismo color de la misma semana), lo ya hecho (medida,
  // cortada, fabricada) que espera el control del gerente va primero. Entre ellas, la que vence antes.
  if(ha!==hb)return ha?-1:1;
  if(ha){
    const la=a.limite||'9999',lb=b.limite||'9999';
    if(la!==lb)return la<lb?-1:1;
    if(a.boton_at!==b.boton_at)return a.boton_at<b.boton_at?-1:1;
  }
  if(!!a.fecha!==!!b.fecha)return a.fecha?-1:1;          // con turno primero
  if(a.fecha!==b.fecha)return a.fecha<b.fecha?-1:1;      // el turno más próximo arriba
  if(a.hora!==b.hora){                                   // mismo día: el más temprano; sin hora, al final
    if(!a.hora)return 1;
    if(!b.hora)return -1;
    return a.hora<b.hora?-1:1;
  }
  if(!ha&&!etapaDe(a.etapa).fecha){                      // sin turno: semana de entrega → color → vencimiento
    const sa=a.semana||'9999',sb=b.semana||'9999';
    if(sa!==sb)return sa<sb?-1:1;                        // la semana que vence antes, arriba
    const la=a.limite||'9999',lb=b.limite||'9999';        // (el color ya se comparó arriba)
    if(la!==lb)return la<lb?-1:1;                        // mismo color: la que vence antes
  }
  // Por instalar: a igual turno (mismo día y hora) y entre las que todavía no tienen turno, la que vence antes; sin
  // plazo, al final (dueño, 15/12/2026: "en Por instalar ahí sí: FIFO, fechas, horas, plazos"). Hasta ese día ahí, después
  // del turno, iba solo el orden de llegada. Las que tienen turno siguen primero, por día y hora. Por medir, como estaba.
  if(!ha&&a.etapa==='instalar'){
    const la=a.limite||'9999',lb=b.limite||'9999';
    if(la!==lb)return la<lb?-1:1;
  }
  if(a.desde!==b.desde)return a.desde<b.desde?-1:1;      // después, la cola: el que entró antes
  return a.key<b.key?-1:1;
}
// Lugar de cada ficha en la cola de su etapa (1 = la próxima a atender). Se cuenta
// sobre TODAS las fichas de la etapa, así el número no cambia al buscar o filtrar.
// Las ya hechas (ya medidas, ya cortadas) no llevan número: esperan el control.
let POS={};
function numerarColas(){
  prepararColas();
  POS={};
  ETAPAS.forEach(e=>{
    CARDS.filter(c=>c.etapa===e.id&&!hecho(c)).sort(ordenCola).forEach((c,i)=>{POS[c.key]=i+1;});
  });
}

function desplegada(c){
  if(SOLO)return true;
  if(c.key in VISTA)return VISTA[c.key];
  return vistaTodas||abierta===c.key||UNICA===c.key; // buscar y que quede una sola: se muestra abierta
}
// Las etapas que no llevan turno (Por cortar, Por fabricar) ordenan su cola por semana de entrega, con un título
// por semana. conSemanas(e) dice si la etapa es de esas; bajoSemanaVencida(c,e), si la ficha queda debajo de un
// título que ya dice "vencida" (las ya hechas van arriba, fuera de las semanas).
const conSemanas=e=>!e.fecha&&!e.aparte&&columnas().indexOf(e)<columnas().length-1;
const bajoSemanaVencida=(c,e)=>!SOLO&&conSemanas(e)&&!hecho(c)&&!!c.semana&&masDias(c.semana,6)<HOY;
// Al lado del nombre, en gris: la zona del flete. Si la mesada se retira, lo dice ahí (no hay flete ni zona):
// es la única marca de "se retira" en la ficha, sin etiqueta ni color nuevos.
const zonaHtml=c=>c.retira?' <span class="zona nb">· Retira</span>':(c.zona?' <span class="zona">· '+esc(c.zona)+'</span>':'');
// Cuántos días lleva la ficha en su etapa (dueño, 4/12/2026: "el tiempo que ha estado una ficha en una etapa, medido por
// días"; "lo que me preocupa es saturar la ficha"). Se ve solo donde se mira una etapa a la vez ("mejor que se vea en la
// vista por etapas, no en la vista de columnas del tablero"; "ahí sí se puede agregar magistralmente sin saturar"), que
// desde el 17/12/2026 es el tablero entero, en cualquier pantalla (la vista de columnas ya no existe). Ahí la ficha es
// ancha y el dato entra al final del renglón del material, en gris: "5 días". En la vista de columnas no iba: la ficha era
// angosta y a las de material largo les sumaba un renglón. El dato ya lo mandaba el servidor (etapa_dias) y sigue estando
// con palabras en el historial de "Más" ("está hace 5 días"). El día en que la ficha entra a la etapa dice "Entró hoy"
// (dueño, mismo día: "los que entraron hoy, debe decir entró hoy"; la primera versión no decía nada): así ninguna ficha
// queda sin el dato. Solo no dice nada la ficha de la que no se sabe desde cuándo está (etapa_dias viene vacío). En la
// ventana de la ficha que abre el calendario tampoco va: ahí el historial está siempre a la vista. El espacio después del
// número es para quien lo lee de corrido (un lector de pantalla, o copiar y pegar): al principio del renglón no ocupa lugar.
const unaEtapa=()=>!SOLO;
const diasTxt=n=>n>0?n+(n===1?' día':' días'):'Entró hoy';
const diasHtml=c=>unaEtapa()&&c.etapa_dias!=null?'<span class="c-dias">'+diasTxt(c.etapa_dias)+'</span> ':'';
// La ficha plegada: N°, cliente, material y una fila de etiquetas con lo que hay que saber de un vistazo.
function htmlPlegada(c,e,cls,estilo,pos){
  let h='<article class="'+cls+(conNotita(c)?' con-nt':'')+' plegada"'+estilo+' data-key="'+esc(c.key)+'" data-act="abrir">';
  h+=botonMenu(c);
  if(pos===1)h+='<div class="c-prox">Próxima</div>';
  h+='<div class="c-id">'+ahoraSr(c)+(pos?'<span class="c-pos" aria-label="Lugar '+pos+' en la cola">'+pos+'</span>':'')+nroB(c)+' · '+esc(nombreCorto(c.nombre)||'Sin nombre');
  h+=zonaHtml(c);
  h+='</div>';
  const mat=[c.material,c.concepto].filter(Boolean).join(' · ');
  // Segundo renglón: qué es (material y trabajo). El contador de tildes ("3 de 8") ya no va en la ficha cerrada: era un
  // número más en cada ficha y no cambiaba ninguna decisión; los tildes se ven al abrirla, y cuando están todos lo dice
  // "Lista para pasar".
  h+='<div class="c-mat'+(mat?'':' falta')+'">'+diasHtml(c)+(esc(mat)||'Sin material')+'</div>';
  const lista=!faltanDe(c,e).length;
  const r=[],et=(txt,tipo)=>r.push('<span class="r'+(tipo?' '+tipo:'')+'">'+esc(txt)+'</span>');
  if(hecho(c)){
    // "Sin medición": no hubo medición que anotar; se dice eso y no "Ya medido".
    et(e.boton==='medido'&&sinMed(c)?SIN_MED:e.boton_listo+(c.boton_at?' · '+fechaCorta(c.boton_at):''),'ok');
  }else if(e.fecha){
    if(!c.fecha){if(e.exige_fecha||e.avisa_fecha)et(e.sin_fecha||(e.exige_fecha?'Sin turno':'Sin fecha'),'rojo');} // la que se retira: "Sin día de retiro"
    else{
      et((c.fecha===HOY?'Hoy':fechaCorta(c.fecha))+(c.hora?' · '+c.hora:'')+(atrasada(c)?' · atrasada':''),atrasada(c)?'rojo':(c.fecha===HOY?'hoy':''));
      if(e.exige_fecha&&e.pide_hora&&!c.hora&&!atrasada(c))et('Falta la hora','rojo');
      // El turno está puesto y el cliente todavía no lo confirmó: se ve sin abrir la ficha (dueño, 19/11/2026).
      // No frena nada; por eso va en ámbar y no en rojo. Con el turno ya pasado, o sin la hora, no se pide.
      else if(e.confirma&&!c.checks[e.confirma]&&!atrasada(c))et('Falta confirmar','amb pide');
    }
  }
  // El paso urgente de la etapa (Por cortar / Por fabricar: entregarle la obra a quien la hace) se ve sin abrir la
  // ficha: la que ya se entregó dice "Entregado", en verde. La que no, no dice nada: en una cola donde casi todas
  // están sin entregar, repetirlo en cada ficha era ruido. Cuántas faltan lo dice el aviso de la columna
  // ("9 sin entregar"), que además las filtra.
  if(!hecho(c)&&(e.urge||[]).length&&e.urge_ok_txt&&!(e.urge||[]).some(k=>!c.checks[k]))et(e.urge_ok_txt,'ok');
  if(sePisa(c))et('Se pisa','rojo');
  const pl=plazo(c);
  // En las colas por semana de entrega, el título de la semana ya dice "vencida": la ficha no lo repite.
  if(pl==='vencida'){if(!bajoSemanaVencida(c,e))et('Plazo vencido','rojo');}
  else if(pl==='cerca')et('Vence '+(c.limite===HOY?'hoy':fechaCorta(c.limite)),'amb');
  // con todos los tildes del trabajo puestos, lo dice: es la que hay que pasar de etapa
  if(lista)et('Lista para pasar','ok lista');
  if(r.length)h+='<div class="c-res">'+r.join('')+'</div>';
  // Las notas (la de la ficha y la de su contrato) no van en la ficha cerrada: se leen con "Ver notas", en los tres
  // puntitos, o tocando la notita que va a su lado cuando hay alguna (dueño, 25/11/2026: "así no saturamos la ficha").
  return h+'</article>';
}
function htmlCard(c){
  const e=defDe(c); // la etapa de ESTA ficha (si se retira, con sus tildes y sus textos)
  const cols=columnas();
  const idx=cols.findIndex(x=>x.id===c.etapa);
  const sig=idx>=0?cols[idx+1]:null;
  const pos=POS[c.key]||0;
  let cls='card'+(atrasada(c)?' alerta':(sinTurno(c)?' sin-turno':(sePisa(c)?' choque':'')))+(pos===1?' primera':'')+(ahoraDe(c)?' ahora '+ahoraDe(c).campo:''),estilo='';
  if(recien&&recien.key===c.key){
    const dt=Math.max(0,Date.now()-recien.t); // si se redibuja en el medio, la animación sigue donde iba
    if(dt<1000){cls+=' '+recien.tipo;estilo=' style="animation-delay:-'+dt+'ms"';}
  }
  if(!desplegada(c))return htmlPlegada(c,e,cls,estilo,pos);
  let h='<article class="'+cls+(botonMenu(c)?' con-menu':'')+(conNotita(c)?' con-nt':'')+'"'+estilo+' data-key="'+esc(c.key)+'">';
  if(!SOLO)h+='<button type="button" class="c-plegar" data-act="plegar" aria-label="Plegar la ficha"></button>';
  h+=botonMenu(c);

  // "Cortando ahora" y "Fabricando ahora": la cabeza de la ficha abierta (lo que se ve de ella cerrada) va en su propio
  // bloque, invertido como la ficha cerrada; el resto de la ficha queda como siempre.
  if(ahoraDe(c))h+='<div class="c-cab">';
  if(pos===1)h+='<div class="c-prox">Próxima</div>';
  h+='<div class="c-id">'+ahoraSr(c)+(pos?'<span class="c-pos" aria-label="Lugar '+pos+' en la cola">'+pos+'</span>':'')+nroB(c)+' · '+esc(nombreCorto(c.nombre)||'Sin nombre');
  h+=zonaHtml(c);
  h+='</div>';
  const mat=[c.material,c.concepto].filter(Boolean).join(' · ');
  // Los días en la etapa van en el mismo lugar que en la ficha cerrada. Si no hay material, el renglón dice lo mismo que
  // dice cerrada ("Sin material"): un número solo en un renglón quedaba suelto.
  const dh=diasHtml(c);
  if(mat||dh)h+='<div class="c-mat'+(mat?'':' falta')+'">'+dh+(esc(mat)||'Sin material')+'</div>';
  if(ahoraDe(c))h+='</div>';
  if(ENLACES[c.key])h+='<a class="c-contrato" href="/presupuestos/relacion-contrato.php?contrato='+encodeURIComponent(ENLACES[c.key])+'" target="_top">'+ICO_ENL+'Con contrato</a>';

  // El botón de la etapa (Medido / Cortado) es lo que más se ve en la tarjeta:
  // dice de un vistazo si ese trabajo ya se hizo o no. Tocarlo otra vez lo deshace.
  // Con "Sin medición" no hay nada que marcar: "Medido" quedó puesto solo, y se cambia desde el medidor.
  if(e.boton&&!(e.boton==='medido'&&sinMed(c)&&hecho(c))){
    h+=hecho(c)
      ?'<button type="button" class="c-hecho listo" data-act="check" data-clave="'+esc(e.boton)+'">'+esc(e.boton_listo)+(c.boton_at?' · '+esc(fechaCorta(c.boton_at)):'')+'</button>'
      :'<button type="button" class="c-hecho" data-act="check" data-clave="'+esc(e.boton)+'">'+esc(e.boton_txt)+'</button>';
  }
  // Ya hecha, la fecha no se muestra: el turno no frena el pase de etapa, así que no hay nada que cargar.
  if(e.fecha&&!hecho(c)){
    let cls='',txt;
    const hora=c.hora?' · '+c.hora+' hs':(e.pide_hora&&e.exige_fecha?' · falta la hora':'');
    if(!c.fecha&&(e.exige_fecha||e.avisa_fecha)){cls=' aviso';txt='Falta fecha '+(e.exige_fecha&&e.pide_hora?'y hora ':'')+'de '+e.fecha.toLowerCase();}
    else if(!c.fecha){cls=' vacia';txt='+ Fecha de '+e.fecha.toLowerCase();}
    else if(atrasada(c)){cls=' atrasada';txt=e.fecha+' '+fechaCorta(c.fecha)+(c.hora?' · '+c.hora+' hs':'')+' · atrasada';}
    else if(c.fecha===HOY){cls=' hoy';txt=e.fecha+' · hoy'+hora;}
    else txt=e.fecha+' · '+fechaCorta(c.fecha)+hora;
    if(c.fecha&&e.pide_hora&&e.exige_fecha&&!c.hora&&!atrasada(c))cls=' aviso';
    h+='<div class="c-turno"><button type="button" class="c-fecha'+cls+'" data-act="fecha">'+esc(txt)+'</button></div>';
  }
  if(sePisa(c))h+=CHOQUES[c.key].map(t=>'<div class="c-choque">'+esc(t)+'</div>').join('');
  // Semana estimada de entrega. Las vencidas y las que vencen en 7 días se cuentan además arriba del tablero.
  if(c.semana&&c.etapa!=='archivar'){
    // Lejos del plazo alcanza con la semana; cerca o vencido, se dice el día.
    const pl=plazo(c);
    // En una que se retira el plazo siempre es un día puesto a mano: se dice el día, sin "plazo modificado".
    // Y en Por medir, lejos del plazo, ya lo dice su tilde "Plazo de entrega": no se repite.
    const ret=c.retira&&c.plazo_manual;
    const txt=pl==='vencida'?'Plazo vencido el '+fechaCorta(c.limite):(pl==='cerca'?'Vence '+(c.limite===HOY?'hoy':'el '+fechaCorta(c.limite)):(ret?'Plazo de entrega: '+fechaCorta(c.limite):'Entrega estimada: semana del '+ddmm(c.semana)))+(c.plazo_manual&&!ret?' · plazo modificado':'');
    // Quien opera lo toca para cambiar el plazo (dueño, 15/12/2026). En la ventana del calendario no: ahí el plazo
    // tiene su campo al lado de la ficha.
    const toca=OPERA&&!SOLO;
    if(!(ret&&!pl&&e.checks.some(k=>k.id==='plazo')))h+=(toca?'<button type="button" data-act="plazo" class=':'<div class=')+'"c-promesa entrega'+(pl?' '+pl:'')+'">'+esc(txt)+(toca?'</button>':'</div>');
    // Con el plazo reprogramado, el vencimiento original queda a la vista, chico y en gris, debajo (dueño, 15/12/2026:
    // "en alguna parte que no moleste se pueda visualizar su vencimiento original"). No cuenta para nada: el plazo
    // que manda es el nuevo. La que se retira no tiene uno original, y en la ventana del calendario ya lo dice
    // "Plazo normal", al lado del campo del plazo.
    if(c.plazo_manual&&!c.retira&&c.limite_auto&&c.limite!==c.limite_auto&&!SOLO)
      h+='<div class="c-promesa orig">Vencimiento original: '+esc(fechaCorta(c.limite_auto))+'</div>';
  }
  // Datos que se cargan al medir y quedan a la vista para el taller y el que instala.
  if(c.etapa!=='medir'&&c.etapa!=='archivar'){
    const datos=[];
    if(c.bacha)datos.push(c.bacha==='no'?'Sin bacha':'Bacha '+BACHA[c.bacha]+(c.bacha_modelo?' ('+c.bacha_modelo+')':''));
    if(c.acceso)datos.push('Sube '+textoAcceso(c.acceso));
    if(c.medidor.length)datos.push(sinMed(c)?SIN_MED:'Midió: '+c.medidor.join(', '));
    if(c.cortador.length&&!e.checks.some(k=>k.id==='cortador'))datos.push('Cortó: '+c.cortador.join(', '));
    if(c.fabrica.length&&!e.checks.some(k=>k.id==='fabrica'))datos.push('Fabricó: '+c.fabrica.join(', '));
    if(c.equipo.length&&!e.checks.some(k=>k.id==='equipo'))datos.push('Instalan: '+c.equipo.join(', '));
    if(datos.length)h+='<div class="c-promesa">'+esc(datos.join(' · '))+'</div>';
    // Lo que ya pasó, con su fecha: se ve acá sin tener que volver la ficha atrás.
    if(c.hitos.length)h+='<div class="c-hitos">'+c.hitos.map(x=>'<span>'+esc(x.txt)+(x.fecha?' <b>'+esc(ddmm(x.fecha))+'</b>':'')+'</span>').join('')+'</div>';
  }
  // Las notas se leen con "Ver notas", en los tres puntitos (dueño, 25/11/2026). En la ventana de la ficha que abre
  // el calendario, que no tiene ese menú, van debajo de la ficha, en su propio bloque (notasSolo(); dueño, 10/12/2026).
  // Foto de bacha y plano: se suman en Por medir (o desde "Más") y quedan a la vista después.
  h+=htmlAdjuntos(c,abierta===c.key);

  h+='<div class="c-checks">';
  e.checks.forEach(k=>{
    if(k.id===e.boton)return; // ese tilde es el botón de arriba
    const on=!!c.checks[k.id];
    let label=k.label;
    if(k.id==='sena'&&on&&c.sena)label+=' · '+plataSena(c.sena);
    if(k.id==='acceso'&&on&&c.acceso)label+=' · '+textoAcceso(c.acceso);
    // de quién es se ve aunque falte el tilde (se anota al cargar la obra)
    // sin tilde dice solo de quién es ("Bacha del cliente"); con tilde, "Tenemos la bacha · …"
    if(k.id==='bacha'&&c.bacha&&(on||c.bacha!=='no'))label=c.bacha==='no'?'No lleva bacha':(on?'Tenemos la bacha · ':'Bacha ')+BACHA[c.bacha]+(c.bacha_modelo?' · '+c.bacha_modelo:(c.bacha==='nuestra'?' · falta el modelo':''));
    if(PERSONAS[k.id]&&on&&c[PERSONAS[k.id].campo].length)label=k.id==='medidor'&&sinMed(c)?SIN_MED:PERSONAS[k.id].rotulo+c[PERSONAS[k.id].campo].join(', ');
    if(k.id==='plazo'&&on&&c.limite)label+=' · '+fechaCorta(c.limite); // el día que se definió
    if(on&&c.por&&c.por[k.id])label+=' · '+c.por[k.id]; // las aprobaciones dicen quién las dio
    h+='<button type="button" class="chk'+(on?' on':'')+'" data-act="check" data-clave="'+esc(k.id)+'" aria-pressed="'+on+'">'+esc(label)+'</button>';
  });
  h+='</div>';

  const falta=faltanDe(c,e).length>0;
  h+='<button type="button" class="c-avanzar et-'+(sig?esc(sig.id):'archivar')+(falta?' falta':'')+'" data-act="'+(sig?'avanzar':'archivar')+'">'+(sig?'Siguiente: '+esc(sig.titulo)+' →':'Archivar obra')+'</button>';

  const abre=abierta===c.key;
  h+='<button type="button" class="c-mas" data-act="mas" aria-expanded="'+abre+'">'+(abre?'Menos':'Más')+'</button>';
  if(abre){
    const wa=waLink(c.celular);
    h+='<div class="c-det">';
    // "tl": el renglón es un link (en la tablet y el celular mide lo que un dedo; ver los estilos de pantallas táctiles)
    if(c.celular)h+='<div class="fila'+(wa?' tl':'')+'"><span>Teléfono</span><div>'+(wa?'<a href="'+esc(wa)+'" target="_blank" rel="noopener">'+esc(c.celular)+'</a>':esc(c.celular))+'</div></div>';
    if(c.direccion)h+='<div class="fila tl"><span>Dirección</span><div><a href="https://www.google.com/maps/search/?api=1&query='+encodeURIComponent(c.direccion)+'" target="_blank" rel="noopener">'+esc(c.direccion)+'</a></div></div>';
    if(c.historia.length||c.etapa_dias!=null){
      h+='<div class="c-hist"><div class="t">Historial</div>';
      c.historia.forEach(et=>{
        h+='<div class="e"><b>'+esc(et.etapa)+'</b>'+(et.salio?' <span>· salió el '+esc(fechaCorta(et.salio))+'</span>':'')+(et.dias!=null?' <span>· estuvo '+estuvoTxt(et.dias)+'</span>':'')+'</div>';
        h+=et.items.length?et.items.map(x=>'<div class="i"><span>'+esc(x.txt)+'</span><span>'+(x.fecha?esc(fechaCorta(x.fecha)):'—')+'</span></div>').join(''):'<div class="i"><span>Sin tildes cargados</span><span></span></div>';
      });
      // y la etapa en la que está ahora: hace cuánto
      if(c.etapa_dias!=null)h+='<div class="e"><b>'+esc(e.titulo)+'</b> <span>· '+haceTxt(c.etapa_dias)+'</span></div>';
      h+='</div>';
    }
    h+='<input type="text" maxlength="300" data-nota placeholder="Nota (ej: falta la bacha)" value="'+esc(notaPlana(c.nota))+'">';
    h+='<div class="acciones">';
    if(c.tiene_detalle)h+='<a href="/calculadora/api/render-pdf.php?nro='+encodeURIComponent(c.cliente_nro)+'&sub='+c.sub+'" target="_blank" rel="noopener">Ver presupuesto</a>';
    if(e.aparte)h+='<button type="button" class="lnk" data-act="atras">Volver a las columnas</button>';
    else{
      if(idx>0)h+='<button type="button" class="lnk" data-act="atras">Volver a '+esc(cols[idx-1].titulo)+'</button>';
      // "Retiro en local" puede estar desactivado: entonces no se ofrece mandar la obra ahí.
      if(ETAPAS.some(x=>x.aparte&&!x.oculta))h+='<button type="button" class="lnk" data-act="retiro">Retira en el local</button>';
    }
    // Desde el calendario no se cambian el nombre, el teléfono, la dirección, el material ni la bacha (dueño,
    // 11/12/2026: "que el único donde no se pueda cambiar sea desde calendario"): ahí "Editar obra" no está.
    if(!SOLO)h+='<button type="button" class="lnk" data-act="editar">Editar obra</button>';
    h+='<button type="button" class="lnk rojo" data-act="borrar">Borrar ficha</button>';
    h+='</div></div>';
  }
  return h+'</article>';
}

// Hoy y la semana en curso (lunes a viernes). En celular, la versión corta: "Lun 16 nov · Sem 16-20". Mientras el
// servidor no contesta, en el lugar de la semana dice "Sin conexión" (tablero en vivo).
function hoyHtml(){
  const off='<span class="vivo-off">'+(HOY?' · ':'')+'Sin conexión</span>';
  if(!HOY)return VIVO.caido?off:'';
  const d=partes(HOY);
  return '<span class="sob">Hoy · </span><b class="f-l">'+esc(fechaLarga(HOY))+'</b><b class="f-c">'+esc(DIAS_L[d.getDay()].slice(0,3)+' '+d.getDate()+' '+MESES[d.getMonth()].slice(0,3))+'</b>'
    +(VIVO.caido?off:'<span class="sem s-l"> · '+esc(semanaTxt(HOY,false))+'</span><span class="sem s-c"> · '+esc(semanaTxt(HOY,true))+'</span>');
}
function dibujar(){
  if(!ETAPAS.length)return;
  VIVO.redib=false; // lo que esperaba para dibujarse (tablero en vivo) sale ahora
  if(!etapaDe(colMovil))colMovil=ETAPAS[0].id;

  numerarColas();
  calcularChoques();
  $('hoyTxt').innerHTML=hoyHtml();
  // Avisos de todo el tablero: el plazo prometido. Se cuentan sobre todas las fichas, en cualquier columna.
  const nVen=CARDS.filter(c=>plazo(c)==='vencida').length,nCer=CARDS.filter(c=>plazo(c)==='cerca').length;
  // Atrasadas: tenían fecha (medición, instalación o retiro), la fecha pasó y siguen sin hacerse.
  // Es lo más urgente del tablero: va primero, y cuenta todas las columnas.
  const nAtr=CARDS.filter(atrasada).length;
  if((plazoF==='vencida'&&!nVen)||(plazoF==='cerca'&&!nCer)||(plazoF==='atrasada'&&!nAtr))plazoF='';
  // "Limpiar filtros": aparece solo cuando algo está filtrando (buscador, un aviso de arriba o un
  // filtro de columna) y va primero en la fila, para que siempre quede a la vista.
  // PROTECCIÓN (dueño, 18/11/2026): toda obra nace de su contrato, así que una ficha sin contrato es
  // rara y se avisa arriba. Tocar el aviso las deja solas a la vista. Solo si Relación-Contrato contestó.
  const nSinCto=ENLACES_OK?CARDS.filter(c=>!ENLACES[c.key]).length:0;
  if(!nSinCto)soloSinCto=false;
  const nFil=(buscado.length?1:0)+(plazoF?1:0)+(soloSinCto?1:0)+Object.keys(falta).filter(k=>falta[k]).length;
  $('avisosG').innerHTML=(nFil&&!SOLO?'<button type="button" class="limpiar-f" data-limpiar>Limpiar filtros'+(nFil>1?' · '+nFil:'')+'</button>':'')+(nSinCto?'<button type="button" class="aviso-g'+(soloSinCto?' on':'')+'" data-sincto aria-pressed="'+soloSinCto+'"><b>'+nSinCto+'</b> sin contrato</button>':'')+(nAtr?'<button type="button" class="aviso-g'+(plazoF==='atrasada'?' on':'')+'" data-plazo="atrasada" aria-pressed="'+(plazoF==='atrasada')+'"><b>'+nAtr+'</b>'+(nAtr===1?' atrasada':' atrasadas')+'</button>':'')
    +(nVen?'<button type="button" class="aviso-g'+(plazoF==='vencida'?' on':'')+'" data-plazo="vencida" aria-pressed="'+(plazoF==='vencida')+'"><b>'+nVen+'</b> con plazo vencido</button>':'')
    +(nCer?'<button type="button" class="aviso-g cerca'+(plazoF==='cerca'?' on':'')+'" data-plazo="cerca" aria-pressed="'+(plazoF==='cerca')+'"><b>'+nCer+'</b>'+(nCer===1?' vence en 7 días':' vencen en 7 días')+'</button>':'');
  const filtrando=buscado.length>0||!!plazoF||!!SOLO;
  const visibles=SOLO?CARDS.filter(c=>c.key===SOLO):CARDS.filter(coincide).filter(c=>!soloSinCto||!ENLACES[c.key]).filter(c=>!plazoF||(plazoF==='atrasada'?atrasada(c):plazo(c)===plazoF));
  UNICA=buscado.length&&visibles.length===1?visibles[0].key:'';
  // Buscando en celular: si la pestaña abierta no tiene resultados, salta a la primera que sí.
  if(filtrando&&visibles.length&&!visibles.some(c=>c.etapa===colMovil))colMovil=ETAPAS.find(e=>visibles.some(c=>c.etapa===e.id)).id;
  $('buscarN').textContent=buscado.length?(visibles.length?visibles.length+(visibles.length===1?' obra':' obras'):'Sin resultados'):'';

  let tabs='',cols='',aparte='';
  ETAPAS.forEach(e=>{
    const esPrimera=columnas().indexOf(e)===0;
    const deEtapa=visibles.filter(c=>c.etapa===e.id);
    // Filtros de la columna: [clave, texto, a quién le falta]
    const filtros=[];
    // Las dos preguntas de todos los días en las etapas con botón: ¿qué falta ejecutar? ¿qué está
    // hecho y sigue acá esperando que la pasen? Son excluyentes: prender una apaga la otra.
    // "Necesitan continuar" es el pendiente urgente: lo que ya está hecho y sigue acá, y también
    // lo que tenía fecha y se le pasó sin hacerse (había que medir el 14, es 15 y sigue sin medir).
    if(e.boton)filtros.push(['pend_'+e.id,e.pendientes,c=>!hecho(c)],['cont_'+e.id,'Necesitan continuar',urgente]);
    // "Con el cortador": ya se le entregó y todavía no lo cortó. Es su lista de trabajo de hoy.
    if(e.en_manos&&e.en_manos.length===2)filtros.push(['mano_'+e.id,e.en_manos[1],c=>!!c.checks[e.en_manos[0]]&&!hecho(c)]);
    if(esPrimera)filtros.push(['plano','Sin plano',c=>sinAdjunto(c,'plano')],['bacha','Sin foto de bacha',c=>sinAdjunto(c,'bacha')]);
    // cada columna tiene su propio filtro de fecha: Por medir "Sin fecha", Por instalar "Sin turno"
    if(e.exige_fecha||e.avisa_fecha)filtros.push(['turno_'+e.id,e.exige_fecha?'Sin turno':'Sin fecha',sinTurno]);
    // "Se pisan": solo aparece cuando hay alguna (o si quedó prendido).
    const nPisan=e.exige_fecha?deEtapa.filter(sePisa).length:0;
    if(nPisan||falta['pisa_'+e.id])filtros.push(['pisa_'+e.id,'Se pisan',sePisa]);
    const lista=deEtapa.filter(c=>filtros.every(f=>!falta[f[0]]||f[2](c))).sort(ordenCola);
    if(SOLO&&!lista.length)return; // en modo una ficha solo se dibuja la columna donde está
    const on=e.id===colMovil;
    const corto=e.aparte?'Retiro':e.titulo.replace('Por ','').replace(/^./,x=>x.toUpperCase());
    const llega=recien&&recien.tipo==='llego'&&Date.now()-recien.t<300&&lista.some(c=>c.key===recien.key);
    const sinT=lista.filter(sinTurno).length+lista.filter(sePisa).length;
    tabs+='<button type="button" class="et-'+esc(e.id)+(on?' on':'')+(llega?' llego':'')+(sinT?' con-aviso':'')+'" data-col="'+esc(e.id)+'">'+esc(corto)+'<i>'+lista.length+'</i></button>';
    // Avisos de la columna, siempre sobre TODAS sus fichas (no cambian al filtrar). Tocarlos prende su filtro.
    const nSinF=deEtapa.filter(sinTurno).length,nUrg=e.boton?deEtapa.filter(urgente).length:0;
    let h='<section class="col et-'+esc(e.id)+(on?' on':'')+'" data-col="'+esc(e.id)+'">';
    // El título de la etapa no se ve en ninguna pantalla (lo dice su pestaña); se dejó para no mover lo que viene
    // debajo. Hasta el 17/12/2026, en la vista de columnas, llevaba además el botón para plegar la etapa.
    h+='<div class="col-h"><h2>'+esc(e.titulo)+'</h2><span class="col-n">'+lista.length+'</span></div>';
    // Debajo del título, un solo renglón: a la izquierda lo que hay para hacer (cada aviso prende su filtro) y a
    // la derecha "Filtrar". (Acá estaba "+ Cargar obra": las obras se cargan desde su contrato, en Relación-Contrato.)
    const nAct=filtros.filter(f=>falta[f[0]]).length,verF=filtros.length>0&&(!!filtrosAb[e.id]||nAct>0);
    if(nSinF||nUrg||nPisan||filtros.length){
      h+='<div class="col-barra">';
      if(nSinF||nUrg||nPisan){
        h+='<div class="col-avisos">';
        // Lo que hay que mover, dicho por su motivo ("8 atrasadas · 3 ya medidas", "9 sin entregar"): antes decía
        // "11 por avanzar" y el motivo iba en otro renglón, debajo. Es un solo aviso y prende "Necesitan continuar".
        if(nUrg)h+='<button type="button" class="col-aviso" data-falta="cont_'+esc(e.id)+'" aria-label="Necesitan continuar: '+esc(motivosAvanzar(e,deEtapa))+'">'+motivosAvanzar(e,deEtapa,true)+'</button>';
        if(nSinF)h+='<button type="button" class="col-aviso" data-falta="turno_'+esc(e.id)+'"><b>'+nSinF+'</b>'+(e.exige_fecha?' sin turno':' sin fecha')+'</button>';
        if(nPisan)h+='<button type="button" class="col-aviso" data-falta="pisa_'+esc(e.id)+'"><b>'+nPisan+'</b> se pisan</button>';
        h+='</div>';
      }
      if(filtros.length)h+='<div class="col-acc"><button type="button" class="col-fb'+(verF?' on':'')+'" data-filtros="'+esc(e.id)+'" aria-expanded="'+verF+'">Filtrar'+(nAct?' · '+nAct:'')+'</button></div>';
      h+='</div>';
    }
    if(verF)h+='<div class="col-filtros">'+filtros.map(f=>'<button type="button" class="'+(falta[f[0]]?'on':'')+(f[0].indexOf('cont_')===0&&deEtapa.some(f[2])?' urg':'')+((f[0].indexOf('turno_')===0||f[0].indexOf('pisa_')===0)&&deEtapa.some(f[2])?' avi':'')+'" data-falta="'+f[0]+'" aria-pressed="'+!!falta[f[0]]+'">'+f[1]+' <i>'+deEtapa.filter(f[2]).length+'</i></button>').join('')+'</div>';
    // Separador entre lo que falta hacer y lo ya hecho (Por medir: "Ya medidas").
    // Las ya hechas van primero, con su título; después la cola de lo que falta hacer.
    let nHechas=0;
    while(e.boton&&nHechas<lista.length&&hecho(lista[nHechas]))nHechas++;
    // En las etapas sin turno, un renglón marca dónde empieza cada semana de entrega: se entiende el orden.
    // (Dentro de cada semana va junto lo del mismo color: lo decía un renglón fijo arriba de la columna, que se sacó.)
    const conSem=conSemanas(e);
    const sem=c=>{
      if(!c.semana)return '<span class="t">Sin plazo todavía</span>';
      const fin=masDias(c.semana,6);
      return '<span class="t">Entrega: semana del '+esc(ddmm(c.semana))+'</span>'+(fin<HOY?'<i> · </i><em>vencida</em>':(c.semana<=HOY?'<i> · </i><em>esta semana</em>':''));
    };
    // título de lo ya hecho: "Ya cortadas" + lo que esperan, y el contador a la derecha
    // (El texto trae además qué les falta, "Ya medidas · falta pasar a cortar": se dejó de mostrar. Lo dice el aviso de
    // arriba de la columna, con su número, y cada ficha de este tramo.)
    const seccion=(txt,n,cls)=>'<div class="col-sep'+cls+'"><span class="t">'+esc(String(txt).split(' · ')[0])+'</span><b>'+n+'</b></div>';
    const cards=lista.map((c,i)=>(nHechas&&i===0?seccion(e.hecho,nHechas,' arriba'):'')
      +(nHechas&&i===nHechas?'<div class="col-sep"><span class="t">'+esc(e.pendientes||'En cola')+'</span><b>'+lista.filter(x=>!hecho(x)).length+'</b></div>':'')
      +(conSem&&i>=nHechas&&(i===nHechas||(lista[i-1].semana||'')!==(c.semana||''))?'<div class="col-sem'+(c.semana&&masDias(c.semana,6)<HOY?' rojo':'')+'">'+sem(c)+'</div>':'')+htmlCard(c)).join('');
    if(e.aparte)h+=lista.length?'<div class="cards">'+cards+'</div>':'<div class="col-vacia">'+(filtrando?'Sin resultados':'Nadie retira por el local')+'</div>';
    else h+=lista.length?cards:'<div class="col-vacia">'+(filtrando?'Sin resultados':CARDS.length?'Nada acá':(columnas().indexOf(e)===0?'Las obras aparecen solas acá cuando marcás un presupuesto como Aprobado.':''))+'</div>';
    h+='</section>';
    if(e.aparte)aparte+=h;else cols+=h;
  });
  $('board').style.setProperty('--ncols',columnas().length);
  $('colTabs').innerHTML=tabs;
  // cada columna se desplaza por dentro: al redibujar, queda donde estaba
  const sc={};
  document.querySelectorAll('#board .col[data-col]').forEach(x=>{sc[x.dataset.col]=x.scrollTop;});
  $('board').innerHTML=cols;
  document.querySelectorAll('#board .col[data-col]').forEach(x=>{if(sc[x.dataset.col])x.scrollTop=sc[x.dataset.col];});
  $('aparte').innerHTML=aparte;
  $('vistaB').innerHTML=(vistaTodas?'Plegar':'Abrir todas')+'<span class="sob"> las fichas</span>';
  if(SOLO&&!visibles.length)$('board').innerHTML='<div class="aviso">Esta obra ya no está en el tablero.</div>';
  else if(SOLO)$('board').insertAdjacentHTML('beforeend',notasSolo(visibles[0]));
}

// Guarda un cambio: primero lo aplica en pantalla, después lo confirma el server.
async function guardar(c,body,aplicar){
  if(!OPERA&&!(SOLO_BACHA&&body.accion==='bacha')){toast('Tu usuario no puede cambiar las fichas.');return;}
  if(ocupado)return;
  ocupado=true;
  // Si el cambio le mueve el lugar en la cola (fecha, hora, Medido, Cortado), la pantalla
  // la acompaña y la marca un instante, así no se pierde de vista.
  const sel='.card[data-key="'+c.key+'"]';
  const a0=document.querySelector(sel);
  const y0=a0?a0.getBoundingClientRect().top:null;
  aplicar();
  dibujar();
  const a1=document.querySelector(sel);
  if(a1&&y0!==null&&body.accion!=='mover'&&Math.abs(a1.getBoundingClientRect().top-y0)>30){
    recien={key:c.key,tipo:'llego',t:Date.now()};
    a1.classList.add('llego');
    a1.scrollIntoView({block:'center',behavior:'smooth'});
  }
  try{
    await notaPend; // si había una nota guardándose, va primero: así lo que vuelve del servidor ya la trae
    await pedir(API,Object.assign({cliente_nro:c.cliente_nro,sub:c.sub},body));
    if(body.accion==='check'&&body.clave==='sena'&&body.valor)await avisarContrato(c);
    // La bacha es un dato que la ficha comparte con su contrato (11/12/2026): el contrato la sigue. Quien solo anota
    // la bacha no opera el tablero y no puede avisar: lo levanta Relación-Contrato al abrirse.
    if(OPERA&&(body.accion==='bacha'||(body.accion==='check'&&body.clave==='bacha')))await avisarContrato(c);
  }catch(e){
    toast(e.message);
  }
  ocupado=false;
  await cargar();
}
// La seña y la nota de la ficha pasan a su contrato (dueño, 19/11/2026), y desde el 11/12/2026 también el nombre, el
// teléfono, la dirección, el material y la bacha cuando cambian acá. Acá solo se avisa de qué ficha se
// trata: el monto, el texto y los datos los lee el servidor de la ficha. Si la ficha no tiene contrato, o
// Relación-Contrato no existe, no pasa nada; lo que no llegue a avisarse lo levanta Relación-Contrato al abrirse.
function avisarContrato(c){
  if(ENLACES_OK&&!ENLACES[c.key])return Promise.resolve();
  return fetch('/calculadora/api/contratos.php',{method:'POST',credentials:'same-origin',keepalive:true,headers:{'Content-Type':'application/json'},
    body:JSON.stringify({accion:'de_ficha',cliente_nro:c.cliente_nro,sub:c.sub})}).catch(()=>{});
}

// Mover de etapa: lo usan el botón Siguiente, los links del detalle y el arrastre.
function mover(c,destino){
  if(!etapaDe(destino)||destino===c.etapa)return;
  const f=faltaPara(c,destino);
  if(f.length){
    recien={key:c.key,tipo:'nope',t:Date.now()};
    dibujar();
    toast('Falta: '+f.join(', '));
    return;
  }
  guardar(c,{accion:'mover',a:destino},()=>{
    c.etapa=destino;c.fecha='';c.hora='';c.desde=new Date().toISOString();
    c.cortando=false;c.fabricando=false; // "Cortando ahora" es de Por cortar y "Fabricando ahora", de Por fabricar (el servidor también los apaga)
    recien={key:c.key,tipo:'llego',t:Date.now()};
  });
}

// === Eventos ===
$('buscar').addEventListener('input',()=>{
  const v=$('buscar').value;
  buscado=plano(v).split(/\s+/).filter(Boolean);
  buscadoTel=buscado.length?telFormas(v):null;
  $('buscar').classList.toggle('activo',buscado.length>0);
  $('buscarX').hidden=!v;
  dibujar();
});
$('buscarX').addEventListener('click',()=>{
  $('buscar').value='';
  $('buscar').dispatchEvent(new Event('input'));
  $('buscar').focus();
});
$('buscar').addEventListener('keydown',ev=>{
  if(ev.key==='Escape'&&$('buscar').value){ev.stopPropagation();$('buscarX').click();}
  else if(ev.key==='Enter')$('buscar').blur(); // en celular, cierra el teclado
});
const wrap=document.querySelector('.wrap');

// Vuelve el tablero a lo normal: sin búsqueda, sin aviso prendido y sin filtros de columna.
// Los paneles "Filtrar" quedan como estaban: abrirlos no es filtrar.
function limpiarFiltros(){
  buscado=[];buscadoTel=null;
  $('buscar').value='';
  $('buscar').classList.remove('activo');
  $('buscarX').hidden=true;
  plazoF='';soloSinCto=false;
  Object.keys(falta).forEach(k=>{falta[k]=false;});
  dibujar();
  toast('Filtros limpios: se ven todas las obras',true);
}

$('colTabs').addEventListener('click',ev=>{
  const b=ev.target.closest('button[data-col]');
  if(!b)return;
  colMovil=b.dataset.col;
  if(!SOLO)localStorage.setItem('bs-tablero-col',colMovil);
  dibujar();
  window.scrollTo({top:0});
});

wrap.addEventListener('click',ev=>{
  if(ev.target.closest('[data-limpiar]')){limpiarFiltros();return;}
  if(ev.target.closest('[data-sincto]')){soloSinCto=!soloSinCto;dibujar();return;}
  const bp=ev.target.closest('[data-plazo]');
  if(bp){plazoF=plazoF===bp.dataset.plazo?'':bp.dataset.plazo;dibujar();return;}
  const bfi=ev.target.closest('[data-filtros]');
  if(bfi){
    const k=bfi.dataset.filtros;
    filtrosAb[k]=!bfi.classList.contains('on');
    // cerrar el panel apaga los filtros de esa columna: no quedan filtros prendidos a escondidas
    if(!filtrosAb[k])Object.keys(falta).forEach(f=>{if(f.slice(-k.length-1)==='_'+k||(k===ETAPAS[0].id&&(f==='plano'||f==='bacha')))falta[f]=false;});
    try{localStorage.setItem('bs-tablero-filtros',JSON.stringify(Object.keys(filtrosAb).filter(x=>filtrosAb[x])));}catch(e){}
    dibujar();
    return;
  }
  const bf=ev.target.closest('[data-falta]');
  if(bf){
    // Los filtros de estado de una columna (ejecutar / continuar / con el cortador) son
    // excluyentes: prender uno apaga los otros dos. Los demás se combinan libremente.
    const k=bf.dataset.falta,grupo=['pend_','cont_','mano_'],mio=grupo.find(g=>k.indexOf(g)===0);
    falta[k]=!falta[k];
    if(falta[k]&&mio)grupo.filter(g=>g!==mio).forEach(g=>{falta[k.replace(mio,g)]=false;});
    dibujar();
    return;
  }
  const b=ev.target.closest('[data-act]');
  if(!b)return;
  const art=b.closest('.card');
  const c=art&&cardDe(art.dataset.key);
  if(!c)return;
  const act=b.dataset.act;
  if(act==='menu'){abrirMenu(b,c);return;} // copiar lo puede hacer cualquiera que vea la ficha
  if(act==='notas'){cerrarMenu();verNotas(c);return;} // y leer las notas, también
  if(!OPERA&&!['abrir','plegar','mas','adjuntar','ver'].concat(SOLO_BACHA?['bacha']:[]).includes(act))return; // solo mira, adjunta y anota la bacha
  if(act==='bacha'){pedirBacha(c);return;}
  if(act==='abrir'||act==='plegar'){
    if(Date.now()-ultimoArrastre<400)return;
    VISTA[c.key]=act==='abrir';
    if(act==='plegar'&&abierta===c.key)abierta='';
    dibujar();
    const a=document.querySelector('.card[data-key="'+c.key+'"]');
    if(a)a.scrollIntoView({block:'nearest'});
    return;
  }
  const cols=columnas();
  const idx=cols.findIndex(e=>e.id===c.etapa);

  if(act==='mas'){
    abierta=abierta===c.key?'':c.key;
    dibujar();
  }else if(act==='check'){
    const clave=b.dataset.clave,valor=!c.checks[clave];
    if(clave==='sena'&&valor){pedirSena(c);return;}
    if(clave==='acceso'&&valor){pedirAcceso(c);return;}
    if(clave==='bacha'){pedirBacha(c);return;} // tildada o no: abre la ventana para cargar o corregir
    if(clave==='plazo'){pedirPlazo(c);return;} // "Plazo de entrega" (si se retira): puesto o no, abre la ventana con su día
    if(PERSONAS[clave]){pedirPersonas(c,clave);return;} // tildado o no, abre la lista para elegir o cambiar
    if(APROB.indexOf(clave)>=0&&!PUEDE_APROBAR){toast('Tu usuario no puede dar aprobaciones.');return;}
    guardar(c,{accion:'check',clave:clave,valor:valor},()=>{
      if(valor)c.checks[clave]=true;else delete c.checks[clave];
      // la aprobación queda a nombre de quien la da (el servidor lo confirma al recargar)
      if(APROB.indexOf(clave)>=0){c.por=c.por||{};if(valor&&YO.nombre&&!YO.viejo)c.por[clave]=YO.nombre;else delete c.por[clave];}
      if(clave==='sena')c.sena=null;
      if(clave==='acceso')c.acceso=null;
      if(clave==='bacha')c.bacha='';
      // Medido / Cortado: los botones de etapa guardan el día. No dependen de ningún otro tilde.
      if(clave==='medido'){c.medido_at=valor?((c.fecha&&c.fecha<=HOY)?c.fecha:HOY):'';c.boton_at=c.medido_at;}
      if(clave==='cortado'||clave==='fabricado'||clave==='instalado')c.boton_at=valor?HOY:'';
      // cortada, sale de la mesa de corte: "Cortando ahora" se apaga solo (el servidor hace lo mismo)
      if(clave==='cortado'&&valor)c.cortando=false;
      // fabricada, lo mismo con "Fabricando ahora"
      if(clave==='fabricado'&&valor)c.fabricando=false;
    });
  }else if(act==='avanzar'){
    mover(c,cols[idx+1].id);
  }else if(act==='atras'){
    if(idx>0)mover(c,cols[idx-1].id);
    else guardar(c,{accion:'mover',hacia:'atras'},()=>{}); // desde Retiro: el server sabe de dónde vino
  }else if(act==='retiro'){
    mover(c,'retiro');
  }else if(act==='plazo'){
    if(!SOLO)pedirPlazo(c); // el renglón de la entrega (en la ventana del calendario no se toca: el plazo está al lado)
  }else if(act==='fecha'&&defDe(c).pide_hora){
    pedirTurno(c);
  }else if(act==='fecha'){
    const dp=$('dp');
    const r=b.getBoundingClientRect();
    dp.style.left=(r.left+window.scrollX)+'px';
    dp.style.top=(r.bottom+window.scrollY)+'px';
    fechaKey=c.key;
    dp.value=c.fecha||'';
    try{dp.showPicker();}catch(e){dp.style.pointerEvents='auto';dp.focus();dp.click();}
  }else if(act==='editar'){
    if(!SOLO)pedirEditar(c); // desde el calendario no se cambian los datos de la ficha
  }else if(act==='borrar'){
    pedirBorrar(c);
  }else if(act==='adjuntar'){
    pedirAdjunto(c,b.dataset.tipo);
  }else if(act==='ver'){
    verAdjunto(c,b.dataset.id);
  }else if(act==='archivar'){
    const f=faltanDe(c,defDe(c));
    if(f.length){toast('Falta: '+f.join(', '));return;}
    pedirArchivar(c);
  }
});

$('dp').addEventListener('change',()=>{
  const c=cardDe(fechaKey);
  if(!c)return;
  const f=$('dp').value;
  if(f===c.fecha)return;
  guardar(c,{accion:'fecha',fecha:f},()=>{c.fecha=f;});
});

// ---------- La nota no se pierde (dueño, 19/11/2026: "no puedo setear o modificar la nota") ----------
// Antes se guardaba recién al salir del campo o con Enter. Si enseguida se tocaba otra cosa (un tilde, "Menos", el
// "Cerrar" de la ventana del calendario), lo escrito se podía perder: en iPad y Safari tocar un botón no saca el foco
// del campo, y la ficha se volvía a dibujar (o la ventana se cerraba) antes de guardar.
// Ahora la nota se guarda sola mientras se escribe, y siempre antes de cualquier otra cosa que se toque.
let notaT=null,notaPend=Promise.resolve();
// La nota puede llevar saltos de línea (dueño, 3/12/2026: en "Ver notas", con Shift + Enter). Cada renglón se limpia
// por separado y no queda más de un renglón vacío seguido: es la misma limpieza que hace el servidor (bs_tablero_nota).
function notaLimpia(s){return String(s==null?'':s).replace(/\r\n?/g,'\n').split('\n').map(l=>l.replace(/\s+/g,' ').trim()).join('\n').replace(/\n{3,}/g,'\n\n').trim();}
// La misma nota en un solo renglón: así se ve y se escribe en los campos de una línea ("Más" y "Editar obra"). Los
// saltos se escriben en "Ver notas"; en esos campos, mientras no se toque el texto, la nota queda como está.
function notaPlana(s){return String(s==null?'':s).replace(/\s+/g,' ').trim();}
// Guarda ya lo que dice ese campo, sin volver a dibujar la ficha (el campo queda donde está, con el cursor).
// Devuelve true si había algo para guardar.
function notaGuardar(inp){
  const art=inp&&inp.closest('.card'),c=art&&cardDe(art.dataset.key);
  if(!c||!OPERA)return false;
  const nota=notaPlana(inp.value);
  if(nota===notaPlana(c.nota))return false; // no se tocó: los saltos de línea que tenga la nota no se pierden
  notaPoner(c,nota);
  return true;
}
// Deja esa nota en la ficha y la manda a guardar, en fila con las que estén saliendo. La usan el campo de "Más" y la
// ventana "Ver notas".
function notaPoner(c,nota){
  c.nota=nota;c._txt='';
  notaPend=notaPend.then(()=>pedir(API,{cliente_nro:c.cliente_nro,sub:c.sub,accion:'nota',nota:nota})).then(()=>avisarContrato(c)).catch(e=>{toast(e.message);});
}
// "Ver notas" (dueño, 25/11/2026: "que las notas en tablero se puedan ver al dar en los 3 puntitos de la ficha; así no
// saturamos la ficha o tenemos que darle más y buscar la nota abajo"). Una ventana con la nota de la ficha, que ahí
// mismo se escribe o se corrige, y la del contrato, que solo se lee (se cambia en Relación-Contrato).
function verNotas(c){
  const nc=notaCto(c),cto=ENLACES[c.key],nota=String(c.nota||'');
  let h='';
  if(OPERA)h+='<label class="campo">Nota de la ficha<textarea id="ntFicha" rows="3" maxlength="300" enterkeyhint="enter" placeholder="Nota (ej: falta la bacha)">'+esc(nota)+'</textarea></label>';
  else if(nota)h+='<div class="nt-t">Nota de la ficha</div><div class="nt-x">'+esc(nota)+'</div>';
  if(nc)h+='<div class="nt-t">Nota del contrato</div><div class="nt-x" id="ntCto">'+esc(nc)+'</div>'
    +(cto&&OPERA?'<a class="nt-ir" href="/presupuestos/relacion-contrato.php?contrato='+encodeURIComponent(cto)+'" target="_top">Se cambia en Relación-Contrato →</a>':'');
  if(!h)h='<p class="nt-v">Esta ficha no tiene notas.</p>';
  const leida=()=>$('ntFicha')?notaLimpia($('ntFicha').value):nota.trim();
  abrirModal('Notas de '+nroTxt(c)+' · '+(nombreCorto(c.nombre)||'Sin nombre'),h,OPERA?'Guardar':'Cerrar',()=>{
    const nueva=leida();
    cerrarModal();
    if(!OPERA||nueva===nota.trim())return;
    notaPoner(c,nueva);
    dibujar();
    notaPend.then(()=>{if(libre())cargar();});
  });
  if(!OPERA)$('mCancelar').style.display='none';
  // con algo escrito y sin guardar, tocar afuera no cierra la ventana
  modalProtegido=()=>OPERA&&leida()!==nota.trim();
  // Quien entra a agregar una nota arranca escribiendo; quien entra a leerlas, no (en el celular el teclado taparía la nota).
  if(OPERA&&!nota&&!nc)$('ntFicha').focus();
}
// Para el calendario: lo que hay escrito y sin guardar, SIN guardarlo acá. La ventana del calendario lo guarda ella,
// porque al cerrarse se lleva esta página y un guardado que saliera de acá no llegaría a empezar.
function notaSinGuardar(){
  clearTimeout(notaT);notaT=null;
  const out=[];
  document.querySelectorAll('input[data-nota]').forEach(inp=>{
    const art=inp.closest('.card'),c=art&&cardDe(art.dataset.key);
    if(!c||!OPERA)return;
    const nota=notaPlana(inp.value);
    if(nota!==notaPlana(c.nota)){c.nota=nota;c._txt='';out.push({cliente_nro:c.cliente_nro,sub:c.sub,nota:nota});}
  });
  return out;
}
// Guarda lo que haya escrito y sin guardar en cualquier nota a la vista.
function notaFlush(){
  clearTimeout(notaT);notaT=null;
  let hubo=false;
  document.querySelectorAll('input[data-nota]').forEach(i=>{if(notaGuardar(i))hubo=true;});
  return hubo;
}
// Mientras se escribe: al hacer una pausa.
wrap.addEventListener('input',ev=>{
  const inp=ev.target.closest&&ev.target.closest('input[data-nota]');
  if(!inp)return;
  clearTimeout(notaT);notaT=setTimeout(()=>{notaT=null;notaGuardar(inp);},1200);
});
// Antes de cualquier otra cosa que se toque (en la fase de captura: corre antes que el botón tocado).
document.addEventListener('pointerdown',ev=>{if(!(ev.target.closest&&ev.target.closest('input[data-nota]')))notaFlush();},true);
// Y si se sale de la página.
window.addEventListener('pagehide',notaFlush);
// Al salir del campo o con Enter: se guarda y la ficha se pone al día (el cartel de la nota, arriba).
wrap.addEventListener('change',ev=>{
  const inp=ev.target.closest('input[data-nota]');
  if(!inp)return;
  const art=inp.closest('.card'),c=cardDe(art.dataset.key);
  if(!c)return;
  clearTimeout(notaT);notaT=null;
  const hubo=notaGuardar(inp);
  // nada cambió. En la ventana del calendario la nota se lee debajo de la ficha: se mira si ese bloque ya dice lo mismo.
  const leida=()=>{const b=$('snFicha');return b?[...b.children].map(x=>x.textContent).join('\n'):'';};
  const escrita=String(c.nota||'').split('\n').map(l=>l.trim()).filter(Boolean).join('\n');
  if(!hubo&&(!SOLO||leida()===escrita))return;
  dibujar();
  notaPend.then(()=>{if(libre())cargar();});
});
wrap.addEventListener('keydown',ev=>{
  if(ev.key==='Enter'&&ev.target.matches('input[data-nota]'))ev.target.blur();
});

// ============================================================
// Arrastrar tarjetas
//   Mouse: se arrastra directo. Dedo: mantener apretado un instante
//   (así no se confunde con deslizar la pantalla). En el celular se
//   suelta sobre la pestaña de la etapa.
// ============================================================
function dragZona(x,y){
  const el=document.elementFromPoint(x,y);
  return el?el.closest('.col[data-col],#colTabs button[data-col]'):null;
}
function dragMarcar(zona){
  if(drag.zona===zona)return;
  if(drag.zona)drag.zona.classList.remove('drop');
  drag.zona=zona;
  const g=drag.fantasma,aviso=g.querySelector('.f-aviso');
  slot.remove();
  g.className=drag.base+' et-'+drag.c.etapa;
  if(!zona||zona.dataset.col===drag.c.etapa)return;
  zona.classList.add('drop');
  const destino=zona.dataset.col,f=drag.falta[destino]||[];
  const txt=f.length?'Falta: '+f.join(', '):'Soltar en '+etapaDe(destino).titulo;
  // la tarjeta en el aire se pinta del color de la etapa de destino, o de rojo si no puede pasar
  g.className=drag.base+' '+(f.length?'bloq et-'+drag.c.etapa:'va et-'+destino);
  aviso.textContent=txt;
  if(zona.classList.contains('col')){
    slot.className='slot'+(f.length?' bloq':'');
    slot.textContent=txt;
    zona.insertBefore(slot,zona.querySelector('.card,.cards,.col-vacia'));
    if(zona.scrollTop)zona.scrollTop=0; // la columna tiene su propio desplazamiento: que el cartel se vea
  }
}
function dragEmpezar(){
  const r=drag.art.getBoundingClientRect();
  drag.dx=drag.x-r.left;drag.dy=drag.y-r.top;
  const g=drag.art.cloneNode(true);
  drag.base='card fantasma'+(drag.dedo?' mini':'');
  g.className=drag.base+' et-'+drag.c.etapa;
  g.removeAttribute('style');
  if(drag.dedo){const w=Math.min(250,r.width);g.style.width=w+'px';drag.dx=w/2;drag.dy=-26;}
  else g.style.width=r.width+'px';
  const aviso=document.createElement('div');
  aviso.className='f-aviso';
  g.insertBefore(aviso,g.firstChild);
  document.body.appendChild(g);
  drag.fantasma=g;
  drag.activo=true;
  drag.art.classList.add('arrastrando');
  document.body.classList.add('arrastre');
  // todas las etapas muestran de entrada si reciben o no esta tarjeta
  drag.falta={};
  document.querySelectorAll('.col[data-col],#colTabs button[data-col]').forEach(z=>{
    const id=z.dataset.col;
    if(id===drag.c.etapa){z.classList.add('origen');return;}
    if(!drag.falta[id])drag.falta[id]=faltaPara(drag.c,id);
    z.classList.add(drag.falta[id].length?'bloq':'puede');
  });
  dragSeguir(drag.x,drag.y);
  requestAnimationFrame(dragBorde);
}
function dragSeguir(x,y){
  let gx=x-drag.dx;
  if(drag.dedo)gx=Math.max(6,Math.min(gx,window.innerWidth-drag.fantasma.offsetWidth-6)); // en celular no se sale de la pantalla
  drag.fantasma.style.transform='translate('+gx+'px,'+(y-drag.dy)+'px) rotate(1.5deg)';
  dragMarcar(dragZona(x,y));
}
// Con la tarjeta quieta cerca del borde de la pantalla, la página acompaña
// (así se llega al cuadro de Retiro aunque quede abajo).
function dragBorde(){
  if(!drag||!drag.activo)return;
  const paso=drag.y<70?-12:(drag.y>window.innerHeight-70?12:0);
  if(paso){window.scrollBy(0,paso);dragMarcar(dragZona(drag.x,drag.y));}
  requestAnimationFrame(dragBorde);
}
function dragSoltar(cancelar){
  const d=drag;
  if(!d)return;
  drag=null;
  clearTimeout(d.espera);
  if(!d.activo)return;
  ultimoArrastre=Date.now();
  d.fantasma.remove();
  slot.remove();
  d.art.classList.remove('arrastrando');
  document.body.classList.remove('arrastre');
  document.querySelectorAll('.col[data-col],#colTabs button[data-col]').forEach(z=>z.classList.remove('puede','bloq','origen','drop'));
  if(!cancelar&&d.zona)mover(d.c,d.zona.dataset.col);
}

wrap.addEventListener('pointerdown',ev=>{
  if(!OPERA)return; // sin permiso no se arrastra
  if(SOLO||drag||ocupado||(ev.pointerType==='mouse'&&ev.button!==0))return;
  const art=ev.target.closest('.card');
  if(!art||ev.target.closest('button,a,input,.c-det'))return;
  const c=cardDe(art.dataset.key);
  if(!c)return;
  drag={c:c,art:art,id:ev.pointerId,x:ev.clientX,y:ev.clientY,activo:false,zona:null,dedo:ev.pointerType!=='mouse'};
  if(drag.dedo)drag.espera=setTimeout(()=>{if(drag&&!drag.activo){dragEmpezar();if(navigator.vibrate)navigator.vibrate(12);}},320);
});
document.addEventListener('pointermove',ev=>{
  if(!drag||ev.pointerId!==drag.id)return;
  const lejos=Math.abs(ev.clientX-drag.x)+Math.abs(ev.clientY-drag.y)>8;
  if(!drag.activo){
    if(drag.dedo){if(lejos)dragSoltar(true);return;} // se movió antes de tiempo: era un deslizamiento
    if(!lejos)return;
    dragEmpezar();
  }
  drag.x=ev.clientX;drag.y=ev.clientY;
  dragSeguir(ev.clientX,ev.clientY);
});
document.addEventListener('pointerup',ev=>{if(drag&&ev.pointerId===drag.id)dragSoltar(false);});
document.addEventListener('pointercancel',ev=>{if(drag&&ev.pointerId===drag.id)dragSoltar(true);});
// Con una tarjeta en el aire, el dedo no desliza la página ni abre el menú del navegador.
document.addEventListener('touchmove',ev=>{if(drag&&drag.activo)ev.preventDefault();},{passive:false});
document.addEventListener('contextmenu',ev=>{if(drag)ev.preventDefault();});

// ============================================================
// Modal (seña y archivar)
// ============================================================
let modalOk=null;
let modalProtegido=null; // si devuelve true, tocar afuera no cierra la ventana (hay datos sin guardar)
let modalAlCerrar=null;  // lo que se hace si la ventana se cierra sin su botón, o si otra la reemplaza (avisoPlanos: soltar las hojas armadas)
function modalSoltar(){if(modalAlCerrar){const f=modalAlCerrar;modalAlCerrar=null;f();}}
// ¿Se usa con el dedo? Celular y tablet. Es la misma pregunta que hacen los estilos con (pointer: coarse).
function pantallaTactil(){return !!(window.matchMedia&&window.matchMedia('(pointer: coarse)').matches);}
// ============================================================
// LA CONFIRMACIÓN de lo que la ficha comparte con su contrato
// ============================================================
// (dueño, 11/12/2026: "que se pueda hacer bidireccionalmente. Siempre con confirmación. Y que el único donde no se
// pueda cambiar sea desde calendario. Pues relación de contrato y la ficha que sean los capaces de modificar".)
// Nombre, teléfono, dirección, material y bacha se cambian acá ("Editar obra" y la ventana de la bacha) o en el
// contrato, y cambian en los dos. Antes de guardar, la ventana muestra qué cambia (lo que decía → lo que pasa a
// decir) y el botón pasa a decir "Confirmar": recién el segundo toque guarda. Si después de eso se toca algo de la
// ventana, la confirmación se quita y se vuelve a pedir. La ventana de la ficha que abre el calendario (SOLO) no
// ofrece cambiar esos datos. En Relación-Contrato la misma confirmación está en el pie de la ventana del contrato.
const CONF_ESPERA=500; // ms: el segundo toque de un doble clic no cuenta como confirmación
const CONF_SIN={nombre:'sin nombre',telefono:'sin teléfono',direccion:'sin dirección',material:'sin material',bacha:'sin dato',modelo:'sin modelo'};
let confFirma='',confAt=0;
// l: lo que cambia, [dato, rótulo, lo que decía, lo que pasa a decir]. Devuelve true si ya se puede guardar.
function confirmar(c,l){
  if(!l.length)return true;
  const firma=JSON.stringify(l);
  if(confFirma===firma)return Date.now()-confAt>=CONF_ESPERA;
  let e=$('mConf');
  if(!e){e=document.createElement('div');e.id='mConf';e.className='conf';e.setAttribute('role','status');$('mCuerpo').appendChild(e);}
  e.innerHTML='<b>'+(ENLACES[c.key]?'Cambia también en su contrato':'Confirmá el cambio')+'</b><ul>'
    +l.map(x=>'<li><span>'+x[1]+'</span><div><i>'+esc(x[2]||CONF_SIN[x[0]])+'</i> → <b>'+esc(x[3]||CONF_SIN[x[0]])+'</b></div></li>').join('')+'</ul>';
  confFirma=firma;confAt=Date.now();
  const b=$('mOk');
  if(!b.dataset.rotulo)b.dataset.rotulo=b.textContent;
  b.textContent='Confirmar';
  // Los botones van pegados al borde de abajo de la ventana: en una pantalla baja taparían la caja, que es lo que
  // hay que leer antes de confirmar. La ventana se corre lo justo para que quede entera, con su aire, arriba de ellos.
  const tapa=e.getBoundingClientRect().bottom+12-b.parentElement.getBoundingClientRect().top;
  if(tapa>0)$('modalBg').firstElementChild.scrollTop+=tapa;else e.scrollIntoView({block:'nearest'});
  return false;
}
function confQuitar(){
  const b=$('mOk');
  if(b.dataset.rotulo){if(confFirma)b.textContent=b.dataset.rotulo;delete b.dataset.rotulo;}
  confFirma='';confAt=0;
  const e=$('mConf');if(e)e.remove();
}
function abrirModal(titulo,cuerpo,boton,alAceptar){
  modalSoltar();
  confQuitar();
  $('modalBg').firstElementChild.classList.remove('m-foto'); // solo la foto abierta agranda la ventana (verAdjunto)
  $('mCancelar').style.display='';
  $('mOk').classList.remove('peligro');
  $('mTitulo').textContent=titulo;
  $('mCuerpo').innerHTML=cuerpo;
  $('mOk').textContent=boton;
  modalOk=alAceptar;
  $('modalBg').classList.add('show');
}
function cerrarModal(){$('modalBg').classList.remove('show');modalOk=null;modalProtegido=null;$('mOk').disabled=false;confQuitar();modalSoltar();}
// Con la confirmación a la vista, si se escribe algo o se elige otra opción, lo mostrado ya no es lo que se va a guardar.
$('mCuerpo').addEventListener('input',()=>{if(confFirma)confQuitar();});
$('mCuerpo').addEventListener('click',ev=>{if(confFirma&&ev.target.closest&&ev.target.closest('[data-op]'))confQuitar();});
$('mCancelar').addEventListener('click',cerrarModal);
$('modalBg').addEventListener('click',ev=>{if(ev.target===$('modalBg')&&!(modalProtegido&&modalProtegido()))cerrarModal();});
document.addEventListener('keydown',ev=>{
  if(ev.key==='Escape'){if(drag)dragSoltar(true);cerrarModal();}
  else if(ev.key==='Enter'&&modalOk&&$('modalBg').classList.contains('show')&&!$('mOk').classList.contains('peligro')){
    if(ev.target&&ev.target.closest&&ev.target.closest('button,a'))return; // el foco está en otro botón (USD, Cancelar): Enter aprieta ESE botón
    // Shift + Enter en un cuadro de texto (la nota) baja de renglón y la ventana sigue abierta (dueño, 3/12/2026:
    // "tengo que poder hacer un salto de línea con Shift + Enter sin que se cierre el cuadro"). Enter solo, guarda.
    // En el celular y en la tablet la tecla Enter del teclado ES la de bajar de renglón (dueño, 4/12/2026: "¿el
    // teclado no tiene ese ícono de newline, algo así como return?"): ahí Enter baja de renglón en el cuadro de
    // texto, como en cualquier otro lado, y se guarda con el botón. Se reconocen igual que en los estilos: por el
    // puntero grueso, (pointer: coarse).
    if(ev.target&&ev.target.matches&&ev.target.matches('textarea')&&(ev.shiftKey||pantallaTactil()))return;
    ev.preventDefault();
    if(ev.repeat)return; // la tecla sostenida no aprieta el botón otra vez (si no, pasaba de largo la confirmación)
    $('mOk').click();} // (borrar nunca se confirma con Enter)
});
$('mOk').addEventListener('click',()=>{if(modalOk)modalOk();});
// EL TECLADO DE LA TABLET (17/12/2026; dueño: "el supervisor usa tablet; asegurate que esté perfecto, en todo sentido").
// En el iPad y en Android el teclado tapa la parte de abajo de la pantalla sin achicar la página, y la ventana seguía
// centrada en la pantalla entera: con la tablet acostada, el teclado tapaba "Guardar". Mientras haya una ventana
// abierta y el teclado a la vista, la ventana se acomoda en lo que queda visible (visualViewport): se centra ahí y, si
// no entra, se desliza por dentro con los botones siempre a la vista. Sin teclado, o con la pantalla agrandada con dos
// dedos, queda como siempre. En la computadora no hay teclado en pantalla: nunca hace nada.
(function(){
  const vv=window.visualViewport,bg=$('modalBg'),md=bg&&bg.firstElementChild;
  if(!vv||!md)return;
  let puesto=false;
  function soltar(){if(!puesto)return;puesto=false;bg.style.top=bg.style.bottom=bg.style.height='';md.style.maxHeight='';}
  function ajustar(e){
    const tapa=innerHeight-vv.height; // lo que tapa el teclado (en la computadora, 0)
    if(!bg.classList.contains('show')||vv.scale>1.01||tapa<50){soltar();return;}
    puesto=true;
    bg.style.top=Math.max(0,vv.offsetTop)+'px';bg.style.bottom='auto';bg.style.height=vv.height+'px';
    md.style.maxHeight=Math.max(160,vv.height-32)+'px';
    // Cuando el teclado aparece o cambia de alto, el campo donde se escribe queda a la vista dentro de la ventana.
    // Solo entonces: si se mueve la pantalla con el dedo, no se la lleva de vuelta al campo.
    if(!e||e.type!=='resize')return;
    const a=document.activeElement;
    if(a&&md.contains(a)&&a.matches&&a.matches('input,textarea,select'))a.scrollIntoView({block:'nearest'});
  }
  vv.addEventListener('resize',ajustar);
  vv.addEventListener('scroll',ajustar);
  new MutationObserver(ajustar).observe(bg,{attributes:true,attributeFilter:['class']});
})();

// Mientras se escribe, un monto se va separando en miles: 1.000 · 10.000 · 100.000 · 1.000.000. La coma abre los centavos.
function enMiles(el){
  const t=el.value.replace(/[^\d,]/g,''),i=t.indexOf(',');
  const entero=(i>=0?t.slice(0,i):t).replace(/^0+(?=\d)/,'').replace(/\B(?=(\d{3})+(?!\d))/g,'.');
  el.value=entero+(i>=0?','+t.slice(i+1).replace(/,/g,'').slice(0,2):'');
}
// El dólar del día, el mismo que usan la calculadora y Relación-Contrato. Se pide la primera vez que hace falta.
let DOLAR=0,dolarP=null;
function pedirDolar(){
  if(!dolarP)dolarP=fetch('/calculadora/dolar.php',{cache:'no-store'}).then(r=>r.json()).then(j=>{DOLAR=Math.round(+j.venta||0);return DOLAR;}).catch(()=>{dolarP=null;return 0;});
  return dolarP;
}
// Seña: no alcanza con tildar, hay que cargar cuánto se cobró.
// En dólares lleva además a cuánto se tomó el dólar (dueño, 8/12/2026: "si es en USD, debe ponerse la cotización del
// día; decir tomar automático o manual; en el automático debe decir cuánto lo está tomando"). Dos caminos, los mismos
// que en la ventana del contrato: "Dólar del día", que es el automático y dice cuánto es, y "Manual". La cotización
// se guarda con la seña de la ficha y viaja con ella a su contrato.
function pedirSena(c){
  let moneda='ARS',modo='';
  abrirModal('Seña de '+nroTxt(c)+' · '+(nombreCorto(c.nombre)||'Sin nombre'),
    '<p>¿Cuánto se cobró?</p><div class="sena"><input type="text" id="senaMonto" inputmode="decimal" autocomplete="off" placeholder="Monto"><button type="button" data-mon="ARS" class="on">$</button><button type="button" data-mon="USD">USD</button></div>'
    // Vacío, el campo del dólar no muestra nada: hasta el 14/12/2026 tenía un "1.575" gris de ejemplo, que se leía como
    // una cotización guardada (dueño, del barrido: "1, 2, 4"; en la ventana del contrato se sacó igual).
    +'<div id="senaCot" hidden><p class="cot-t">Cotización del dólar <span id="senaCotI"></span></p><div class="sena cot"><button type="button" data-cot="dia" id="senaCotD">Dólar del día</button><button type="button" data-cot="manual" id="senaCotM">Manual</button><input type="text" id="senaCotV" inputmode="decimal" autocomplete="off" aria-label="Cotización del dólar"></div></div>',
    'Guardar seña',
    ()=>{
      const monto=leerMonto($('senaMonto').value),cot=moneda==='USD'?leerMonto($('senaCotV').value):0;
      if(!(monto>0)){$('senaMonto').focus();toast('Cargá el monto de la seña.');return;}
      if(moneda==='USD'&&!(cot>0)){$('senaCotV').focus();toast('Poné la cotización del dólar de la seña.');return;}
      cerrarModal();
      // con la cotización va de dónde salió ("Dólar del día" o a mano): el contrato la muestra como se eligió
      guardar(c,Object.assign({accion:'check',clave:'sena',valor:true,monto:monto,moneda:moneda},cot>0?{cotizacion:cot,cotizacion_auto:modo==='dia'}:{}),()=>{
        c.checks.sena=true;c.sena=Object.assign({monto:monto,moneda:moneda},cot>0?{cotizacion:cot}:{});
      });
    });
  // La cotización: se ve solo con USD. Arranca en "Dólar del día" si se sabe cuál es; escribir en el campo es "Manual".
  const pintarCot=()=>{
    if(!$('senaCot'))return; // la ventana ya se cerró
    $('senaCot').hidden=moneda!=='USD';
    if(moneda!=='USD')return;
    if(!modo&&DOLAR)modo='dia';
    if(modo==='dia'&&DOLAR)$('senaCotV').value=DOLAR.toLocaleString('es-AR');
    $('senaCotD').textContent='Dólar del día'+(DOLAR?' · '+DOLAR.toLocaleString('es-AR'):'');$('senaCotD').disabled=!DOLAR;
    $('senaCotD').classList.toggle('on',modo==='dia');$('senaCotM').classList.toggle('on',modo==='manual');
    const m=leerMonto($('senaMonto').value),k=leerMonto($('senaCotV').value);
    $('senaCotI').textContent=m>0&&k>0?'· USD '+m.toLocaleString('es-AR',{maximumFractionDigits:2})+' = $ '+Math.round(m*k).toLocaleString('es-AR'):'';
  };
  $('mCuerpo').querySelectorAll('[data-mon]').forEach(b=>b.addEventListener('click',()=>{
    moneda=b.dataset.mon;
    $('mCuerpo').querySelectorAll('[data-mon]').forEach(x=>x.classList.toggle('on',x===b));
    if(moneda==='USD')pedirDolar().then(pintarCot);
    pintarCot();
    $('senaMonto').focus();
  }));
  $('mCuerpo').querySelectorAll('[data-cot]').forEach(b=>b.addEventListener('click',()=>{
    if(b.dataset.cot==='dia'&&!DOLAR)return;
    modo=b.dataset.cot;pintarCot();
    if(modo==='manual'){$('senaCotV').focus();$('senaCotV').select();}
  }));
  $('senaCotV').addEventListener('input',()=>{enMiles($('senaCotV'));modo='manual';pintarCot();});
  $('senaMonto').addEventListener('input',()=>{enMiles($('senaMonto'));pintarCot();});
  $('senaMonto').focus();
}

// Piso y ascensor: un toque para decir cómo sube la pieza.
function pedirAcceso(c){
  let modo='';
  abrirModal('Piso y ascensor · '+nroTxt(c),
    '<p>¿Cómo sube la pieza?</p><div class="sena"><button type="button" data-op="pb">Planta baja</button><button type="button" data-op="ascensor">Por ascensor</button><button type="button" data-op="escalera">Por escalera</button></div>'+
    '<div class="sena" id="accPisos" style="display:none;margin-top:10px"><input type="text" id="accN" inputmode="numeric" autocomplete="off" placeholder="¿Cuántos pisos?"></div>',
    'Guardar',
    ()=>{
      if(!modo){toast('Elegí cómo sube la pieza.');return;}
      const pisos=modo==='escalera'?parseInt($('accN').value,10):0;
      if(modo==='escalera'&&!(pisos>=1&&pisos<=60)){$('accN').focus();toast('Cargá cuántos pisos por escalera.');return;}
      cerrarModal();
      guardar(c,{accion:'check',clave:'acceso',valor:true,modo:modo,pisos:pisos},()=>{
        c.checks.acceso=true;c.acceso={modo:modo,pisos:pisos};
      });
    });
  $('mCuerpo').querySelectorAll('[data-op]').forEach(b=>b.addEventListener('click',()=>{
    modo=b.dataset.op;
    $('mCuerpo').querySelectorAll('[data-op]').forEach(x=>x.classList.toggle('on',x===b));
    $('accPisos').style.display=modo==='escalera'?'flex':'none';
    if(modo==='escalera')$('accN').focus();else $('mOk').focus();
  }));
}

// Turno con día y hora (Por instalar).
function pedirTurno(c){
  const e=defDe(c);
  abrirModal(e.fecha+' · '+nroTxt(c),
    '<p>'+(e.exige_fecha?'¿Qué día y a qué hora?':'¿Qué día? La hora es opcional.')+'</p><div class="sena"><input type="date" id="tuDia" value="'+esc(c.fecha)+'"><input type="time" id="tuHora" step="900" value="'+esc(c.hora)+'"></div>',
    'Guardar',
    ()=>{
      const dia=$('tuDia').value,hora=dia?$('tuHora').value.slice(0,5):'';
      if(dia&&!hora&&e.exige_fecha){$('tuHora').focus();toast('Falta la hora.');return;}
      cerrarModal();
      if(dia===c.fecha&&hora===c.hora)return;
      guardar(c,{accion:'fecha',fecha:dia,hora:hora},()=>{c.fecha=dia;c.hora=hora;});
    });
  (c.fecha?$('tuHora'):$('tuDia')).focus();
}

// "Plazo de entrega" de la ficha, también desde el tablero (dueño, 15/12/2026: "es importante que desde el tablero, de
// forma sincronizada con calendario y relación contrato, pueda definir un plazo de entrega"; "el plazo funciona también
// como un vencimiento manual"). No es un dato nuevo: es el 'plazo' de la ficha, el mismo que se pone en la ventana del
// calendario y en la del contrato (accion "plazo"). El día que se pone a mano pisa al plazo normal, que sigue siendo el
// de siempre: 20 días corridos desde la medición. Se abre con "Plazo de entrega", en los tres puntitos, o tocando el
// renglón de la entrega; en la que se retira, también con su tilde. Solo quien opera el tablero (el servidor lo exige).
// Qué muestra el campo y qué dice debajo (plazoDe) está copiado del calendario (plazoDe en calendario.php) y casi igual
// en relacion-contrato.php, que no dice el día previsto de una que no se midió: si se toca uno, se tocan los tres.
function plazoDe(c){
  if(c.retira){
    const sug=masDias(c.medido_at||HOY,PLAZO_RET);
    return {valor:c.plazo_manual?c.limite:'',sug:sug,boton:'Usar ese día',
      txt:'Para retirar se prometen '+PLAZO_RET+' días corridos desde '+(c.medido_at?'la medición':'hoy')+': '+fechaCorta(sug)+'.'};
  }
  return {valor:c.limite,sug:c.limite_auto,boton:'Volver al plazo normal',
    txt:c.limite_auto?'Plazo normal: '+fechaCorta(c.limite_auto)+' ('+c.plazo_dias+' días corridos desde la medición).'
      :'Todavía no se midió: el plazo normal se calcula al medir ('+c.plazo_dias+' días corridos).'+(previsto(c)?' Si se mide el '+fechaCorta(c.fecha)+', vence el '+fechaCorta(previsto(c))+'.':'')};
}
// El día en que vencería una que todavía no se midió, si se mide el día de su turno (previsto() del calendario).
function previsto(c){
  const e=defDe(c);
  return (!c.limite&&e&&e.boton==='medido'&&c.fecha&&!(e.cierra&&c.checks[e.cierra]))?masDias(c.fecha,c.plazo_dias):'';
}
function pedirPlazo(c){
  if(c.retira){
    // La que se retira (dueño, 4/12/2026) no tiene plazo normal: para retirar se prometen 12 días corridos. Es el día
    // que se propone la primera vez, y se puede cambiar. Vacío, la ficha queda sin plazo definido.
    const desde=c.medido_at||HOY,sug=masDias(desde,PLAZO_RET),tiene=c.plazo_manual&&c.limite;
    abrirModal('Plazo de entrega · '+nroTxt(c),
      '<p>¿Hasta qué día tiene que estar lista para retirar?</p><div class="sena"><input type="date" id="plDia" value="'+esc(tiene?c.limite:sug)+'"></div>'
      +'<p>'+(tiene?'Es el mismo plazo que se ve en el calendario y en el contrato. Para sacarlo, dejá el día vacío.':'Propuesto: '+PLAZO_RET+' días corridos desde '+(c.medido_at?'la medición':'hoy')+'. Se puede cambiar; es el mismo plazo que se ve en el calendario y en el contrato.')+'</p>',
      'Guardar',
      ()=>{
        const dia=$('plDia').value;
        cerrarModal();
        if(dia===(tiene?c.limite:''))return;
        guardar(c,{accion:'plazo',fecha:dia},()=>{
          c.plazo_manual=!!dia;c.limite=dia||c.limite_auto;c.semana=c.limite?lunesDe(c.limite):'';
          if(dia)c.checks.plazo=true;else delete c.checks.plazo;
        });
      });
    $('plDia').focus();
    return;
  }
  // Las demás: el campo dice el plazo que tiene hoy, el normal o el puesto a mano. Un día distinto del normal queda
  // puesto a mano; vacío, o justo el normal, vuelve al normal (como en el calendario; la regla la aplica el servidor).
  const pl=plazoDe(c),antes=c.plazo_manual?c.limite:'';
  abrirModal('Plazo de entrega · '+nroTxt(c),
    '<p>¿Hasta qué día tiene que estar entregada?</p><div class="sena"><input type="date" id="plDia" value="'+esc(pl.valor)+'"></div>'
    +'<p>'+esc(pl.txt)+' <button type="button" class="lnk suave" id="plNormal">'+pl.boton+'</button></p>'
    +'<p>Es el mismo plazo que se ve en el calendario y en el contrato.</p>',
    'Guardar',
    ()=>{
      const dia=$('plDia').value,manual=dia&&dia!==c.limite_auto?dia:'';
      cerrarModal();
      if(manual===antes)return;
      guardar(c,{accion:'plazo',fecha:manual},()=>{c.plazo_manual=!!manual;c.limite=manual||c.limite_auto;c.semana=c.limite?lunesDe(c.limite):'';});
    });
  // "Volver al plazo normal" lleva el campo al normal; se esconde cuando el campo ya dice ese día, o está vacío.
  const campo=$('plDia'),normal=$('plNormal'),ver=()=>{normal.hidden=!campo.value||campo.value===pl.sug;};
  campo.addEventListener('input',ver);campo.addEventListener('change',ver);
  normal.addEventListener('click',()=>{campo.value=pl.sug;ver();campo.focus();});
  ver();
  campo.focus();
}

// Editar una obra ya cargada: corregir sus datos o cambiarle el N° de presupuesto, en cualquier etapa.
// Al cambiar el N°, la ficha se muda a ese presupuesto con todo lo hecho (tildes, fechas, fotos).
// ¿Es un nombre de verdad? Un teléfono puesto en el lugar del nombre no tiene letras.
const tieneLetras=s=>/[a-záéíóúüñ]/i.test(String(s||''));
function pedirEditar(c){
  if(SOLO)return; // la ventana de la ficha que abre el calendario no cambia estos datos
  const campo=(id,rotulo,valor,extra)=>'<label class="campo">'+rotulo+'<input type="text" id="'+id+'" autocomplete="off" value="'+esc(valor)+'" '+(extra||'')+'></label>';
  const propio=c.cliente_nro+'-'+c.sub;
  // Ficha con código interno (dueño, 18/11/2026): el N° es un dato que comparte con su contrato. Se cambia acá
  // y cambia en el contrato; la ficha no se mueve. Las fichas viejas que nacieron de un N° siguen mudándose.
  const nro0=c.manual?(c.nro_contrato||''):propio;
  const conBacha=c.bacha==='nuestra'||c.bacha==='cliente';
  // Un presupuesto hecho sin saber el nombre trae el teléfono en su lugar: el campo arranca vacío para escribirlo.
  const sinNombre=!tieneLetras(c.nombre);
  abrirModal('Editar obra '+nroTxt(c),
    campo('edNro','N° de presupuesto',nro0,'maxlength="12" inputmode="numeric" placeholder="'+(c.manual?'Todavía sin N°':'Ej: 0042 o 0042-2')+'"')+
    '<p>'+(c.manual?'Es el N° de esta obra y de su contrato: se cambia acá y cambia en los dos. La ficha no se mueve.':'Cambialo para pasar la ficha a otro presupuesto. La ficha conserva sus tildes, fechas y fotos.')+'</p>'+
    campo('edNombre','Nombre y apellido',sinNombre?'':c.nombre,'maxlength="120" placeholder="'+(sinNombre&&c.nombre?'Falta: hoy figura '+esc(c.nombre):'Nombre y apellido del cliente')+'"')+
    campo('edCel','Teléfono',c.celular,'maxlength="40" inputmode="tel"')+
    campo('edDir','Dirección',c.direccion,'maxlength="200"')+
    '<label class="campo mat-wrap">Material y color (del catálogo de la calculadora)<input type="text" id="edMat" autocomplete="off" maxlength="200" value="'+esc(c.material)+'"><div class="mat-caja" id="edMatCaja"></div></label>'+
    // El modelo de la bacha se puede cargar o corregir en cualquier etapa (el tilde solo vive en Por medir).
    (conBacha?campo('edBacha','Modelo de la bacha ('+BACHA[c.bacha]+')',c.bacha_modelo||'','maxlength="80" placeholder="Ej: Johnson E37, 37 × 34"'):'')+
    // La nota de la ficha (lo que la frena, lo que hay que saber) va última.
    campo('edNota','Nota',notaPlana(c.nota),'maxlength="300" placeholder="Ej: falta la bacha, llamar antes de ir"')+
    '<p class="m-error" id="edError" hidden></p>',
    'Guardar',
    async()=>{
      const v=id=>$(id).value.trim();
      const sinCeros=s=>String(s).replace(/^#?\s*/,'').replace(/^0+(?=\d)/,'');
      const nro=v('edNro'),cambiaDato=!!c.manual&&sinCeros(nro)!==sinCeros(nro0);       // ficha con código interno: el N° es un dato
      const cambiaNro=!c.manual&&!!nro&&sinCeros(nro)!==sinCeros(nro0);                  // ficha vieja de presupuesto: se muda
      if(cambiaDato&&nro&&!/^#?\s*\d{1,6}(\s*-\s*\d{1,3})?$/.test(nro)){$('edNro').focus();toast('El N° va como 0042, o 0042-2 si tiene versiones.');return;}
      const body={cliente_nro:c.cliente_nro,sub:c.sub};
      if(cambiaNro)body.nro=nro; // con N° nuevo los datos los pone ese presupuesto
      else{
        // solo viaja lo que cambió
        [['nombre','edNombre',c.nombre],['celular','edCel',c.celular],['direccion','edDir',c.direccion],['material','edMat',c.material]]
          .forEach(x=>{
            if(v(x[1])===String(x[2]||'').trim())return;          // no se tocó: queda exactamente como estaba
            if(x[0]==='nombre'&&sinNombre&&!v(x[1]))return;       // no tenía nombre y no se le puso: queda como estaba
            body[x[0]]=x[0]==='material'?materialNormal(v(x[1])):v(x[1]);
          });
        if(body.nombre===''){$('edNombre').focus();toast('El nombre no puede quedar vacío.');return;}
      }
      const modelo=conBacha?v('edBacha').replace(/\s+/g,' '):'';
      const cambiaBacha=conBacha&&modelo!==(c.bacha_modelo||'');
      const cambiaDatos=cambiaNro||Object.keys(body).length>2;
      const nota=notaPlana(v('edNota')),cambiaNota=nota!==notaPlana(c.nota); // si no se tocó, la nota queda con sus saltos de línea
      if(!cambiaDatos&&!cambiaBacha&&!cambiaNota&&!cambiaDato){cerrarModal();return;} // no cambió nada
      if(cambiaBacha&&!modelo&&c.bacha==='nuestra'&&c.checks.bacha){$('edBacha').focus();toast('Poné el modelo de la bacha.');return;}
      // Lo que la ficha comparte con su contrato se confirma antes de guardar (dueño, 11/12/2026). Con N° nuevo la
      // ficha pasa a otro presupuesto y los datos los pone ese: es otra cosa, y no pasa por acá.
      const comp=[];
      if(!cambiaNro)[['nombre','Nombre',c.nombre],['celular','Teléfono',c.celular],['direccion','Dirección',c.direccion],['material','Material',c.material]]
        .forEach(x=>{if(x[0] in body)comp.push([x[0]==='celular'?'telefono':x[0],x[1],String(x[2]||'').trim(),body[x[0]]]);});
      if(cambiaBacha)comp.push(['modelo','Bacha',c.bacha_modelo||'',modelo]);
      if(!confirmar(c,comp))return;
      if(ocupado)return;
      ocupado=true;
      // Igual que al cargar: la ventana no se cierra hasta que el server confirma.
      const b=$('mOk'),rotulo=b.textContent;
      b.disabled=true;b.textContent='Guardando…';
      $('edError').hidden=true;
      let j={cliente_nro:c.cliente_nro,sub:c.sub};
      try{
        // Primero la bacha (va con la ficha aunque después cambie de número); si algo falla,
        // lo que ya se guardó no se vuelve a mandar al reintentar.
        if(cambiaBacha&&modelo!==(c.bacha_modelo||'')){
          await pedir(API,{cliente_nro:c.cliente_nro,sub:c.sub,accion:'bacha',origen:c.bacha,modelo:modelo});
          c.bacha_modelo=modelo;c._txt='';
        }
        if(cambiaNota&&nota!==notaPlana(c.nota)){
          await pedir(API,{cliente_nro:c.cliente_nro,sub:c.sub,accion:'nota',nota:nota});
          c.nota=nota;c._txt='';
        }
        if(cambiaDatos)j=await pedir(API_EDITAR,body);
        // El N°, al final: primero el contrato (si no tiene contrato, avisa y no se cambia nada), después la ficha.
        if(cambiaDato){
          const n=nro.replace(/^#?\s*/,'').replace(/\s+/g,'').replace(/-1$/,'').replace(/^(\d{1,3})(?=$|-)/,x=>('000'+x).slice(-4));
          await pedir(API_CONTRATOS,{accion:'nro_de_ficha',cliente_nro:c.cliente_nro,sub:c.sub,nro:n});
          await pedir(API,{cliente_nro:c.cliente_nro,sub:c.sub,accion:'nro_contrato',nro:n});
          c.nro_contrato=n;c._txt='';
        }
      }catch(e){
        ocupado=false;
        b.disabled=false;b.textContent=rotulo;
        $('edError').textContent=e.message;$('edError').hidden=false;
        if(cambiaNro||cambiaDato){$('edNro').focus();$('edNro').select();}
        return;
      }
      b.disabled=false;
      cerrarModal();
      ocupado=false;
      const key=j.cliente_nro+'-'+j.sub;
      if(comp.length&&!j.mudada)avisarContrato(c); // el contrato sigue a la ficha en lo que comparten
      if(j.mudada){
        // Enlazados, el contrato comparte el N° con la ficha: la sigue a su número nuevo. Relación-Contrato
        // es opcional: si no existe o no contesta, la ficha se mudó igual y no pasa nada.
        try{await fetch(API_CONTRATOS,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({accion:'mudar_enlazado',de:{cliente_nro:c.cliente_nro,sub:c.sub},a:{cliente_nro:j.cliente_nro,sub:j.sub}})});}catch(e){}
        // en modo "una ficha" (calendario) la página sigue a la obra a su número nuevo
        if(SOLO){location.replace('?solo='+encodeURIComponent(key));return;}
        if(abierta===c.key)abierta=key;
        recien={key:key,tipo:'llego',t:Date.now()};
        toast('La ficha ahora es la '+key,true);
      }else toast('Obra '+(c.manual?(c.nro_contrato?c.nro_contrato+' ':''):key+' ')+'guardada',true);
      await cargar();
    });
  // con algo modificado, tocar afuera no cierra la ventana
  const ids=['edNro','edNombre','edCel','edDir','edMat','edNota'].concat(conBacha?['edBacha']:[]);
  const ini=ids.map(id=>$(id).value);
  modalProtegido=()=>ids.some((id,i)=>$(id)&&$(id).value!==ini[i]);
  conCatalogo('edMat','edMatCaja');
  // En la tablet y el celular no: el cursor abre el teclado, que tapa media ventana, y casi siempre se viene a cambiar
  // otro dato. Se toca el que se quiere cambiar (17/12/2026).
  if(!pantallaTactil())$(c.manual?'edNro':'edNombre').focus();
}

// "Cargar obra" ya no existe en el tablero (dueño, 18/11/2026, decisión final): toda obra nace de su
// contrato, en Relación-Contrato ("Cargar en Por medir"). Así el contrato y la ficha van siempre enlazados.

// Bacha: de quién es.
// Cómo se dice la bacha en una línea: "Nuestra · Johnson E37", "Del cliente", "No lleva".
const bachaLinea=(o,m)=>o?(o==='no'?'No lleva':(o==='nuestra'?'Nuestra':'Del cliente')+(m?' · '+m:'')):'';
function pedirBacha(c){
  if(SOLO){verBachaSolo(c);return;} // desde el calendario no se cambia
  // Se abre tanto para tildar como para corregir: de quién es la bacha y qué modelo es.
  let origen=c.bacha||''; // si ya se anotó al cargar la obra, viene elegida
  let quitar=false;       // se tocó "Quitar el tilde" (o "Borrar el dato"): lo que se confirma es eso
  const antes=bachaLinea(c.bacha,c.bacha_modelo||'');
  const op=(v,t)=>'<button type="button" data-op="'+v+'" class="'+(origen===v?'on':'')+'">'+t+'</button>';
  abrirModal('Bacha · '+nroTxt(c),
    '<p>¿De quién es la bacha?</p><div class="sena">'+op('nuestra','Nuestra')+op('cliente','Del cliente')+op('no','No lleva')+'</div>'+
    '<label class="campo" id="bachaModL" style="margin-top:16px"><span id="bachaModT">Modelo de la bacha</span><input type="text" id="bachaMod" maxlength="80" autocomplete="off" placeholder="Ej: Johnson E37, 37 × 34" value="'+esc(c.bacha_modelo||'')+'"></label>'+
    '<button type="button" class="adjuntar" id="bachaFoto">+ Adjuntar foto de la bacha</button>'+
    (OPERA&&(c.checks.bacha||c.bacha)?'<p style="margin:14px 0 0"><button type="button" class="lnk" id="bachaQuitar">'+(c.checks.bacha?'Quitar el tilde':'Borrar el dato')+'</button></p>':''),
    'Guardar',
    ()=>{
      // Quitar el tilde borra de quién es la bacha y el modelo, acá y en su contrato: se confirma (dueño, 11/12/2026).
      if(quitar){
        if(!confirmar(c,c.bacha?[['bacha','Bacha',antes,'']]:[]))return;
        cerrarModal();
        guardar(c,{accion:'check',clave:'bacha',valor:false},()=>{delete c.checks.bacha;c.bacha='';c.bacha_modelo='';c._txt='';});
        return;
      }
      if(!origen){toast('Elegí de quién es la bacha.');return;}
      const modelo=origen==='no'?'':$('bachaMod').value.trim().replace(/\s+/g,' ');
      // el modelo obliga solo si la bacha es nuestra; si es del cliente, se pone si se sabe
      if(origen==='nuestra'&&!modelo){$('bachaMod').focus();toast('Poné el modelo de la bacha.');return;}
      // De quién es y el modelo son datos que la ficha comparte con su contrato: si cambian, se confirma.
      const igual=origen===c.bacha&&modelo===(c.bacha_modelo||'');
      if(!igual&&!confirmar(c,[['bacha','Bacha',antes,bachaLinea(origen,modelo)]]))return;
      cerrarModal();
      if((c.checks.bacha||!OPERA)&&igual)return;
      // Sin operar el tablero se guarda solo el dato (de quién es y el modelo): el tilde no se toca.
      if(!OPERA){guardar(c,{accion:'bacha',origen:origen,modelo:modelo},()=>{c.bacha=origen;c.bacha_modelo=modelo;c._txt='';});return;}
      guardar(c,{accion:'check',clave:'bacha',valor:true,origen:origen,modelo:modelo},()=>{c.checks.bacha=true;c.bacha=origen;c.bacha_modelo=modelo;c._txt='';});
    });
  const ver=()=>{
    $('bachaModL').style.display=origen==='no'?'none':'';
    $('bachaModT').textContent=origen==='cliente'?'Modelo de la bacha (si se sabe)':'Modelo de la bacha';
  };
  ver();
  $('bachaMod').addEventListener('input',()=>{quitar=false;});
  $('mCuerpo').querySelectorAll('[data-op]').forEach(b=>b.addEventListener('click',()=>{
    origen=b.dataset.op;quitar=false;
    $('mCuerpo').querySelectorAll('[data-op]').forEach(x=>x.classList.toggle('on',x===b));
    ver();
    // En la tablet y el celular el cursor en el modelo abre el teclado, que tapa media pantalla: solo cuando el modelo
    // hace falta y no está (bacha nuestra, sin modelo). En la computadora, como siempre (17/12/2026).
    if(origen==='no')$('mOk').focus();else if(!pantallaTactil()||(origen==='nuestra'&&!$('bachaMod').value.trim()))$('bachaMod').focus();
  }));
  $('bachaFoto').addEventListener('click',()=>elegirArchivo(c,'bacha'));
  // "Quitar el tilde" pasa por el mismo botón de la ventana: si hay un dato que se va a borrar, primero se confirma.
  if($('bachaQuitar'))$('bachaQuitar').addEventListener('click',()=>{quitar=true;if(modalOk)modalOk();});
}
// La bacha en la ventana de la ficha que abre el calendario (dueño, 11/12/2026: "que el único donde no se pueda
// cambiar sea desde calendario"): se lee, y la foto se puede adjuntar. Si el dato ya está cargado y falta el tilde,
// se puede tildar (tildar no cambia el dato); de quién es y el modelo se cargan o se corrigen en el tablero o en
// el contrato. Destildar tampoco se ofrece: borra el dato.
function verBachaSolo(c){
  const txt=bachaLinea(c.bacha,c.bacha_modelo||'');
  const tilda=OPERA&&!!c.bacha&&!c.checks.bacha&&defDe(c).checks.some(x=>x.id==='bacha')&&(c.bacha!=='nuestra'||!!c.bacha_modelo);
  abrirModal('Bacha · '+nroTxt(c),
    (txt?'<p><b>'+esc(txt)+'</b></p>':'<p>Todavía no se anotó de quién es la bacha.</p>')+
    '<p>De quién es la bacha y el modelo se '+(txt?'cambian':'cargan')+' desde el tablero o desde su contrato.</p>'+
    '<button type="button" class="adjuntar" id="bachaFoto">+ Adjuntar foto de la bacha</button>',
    tilda?'Tildar':'Cerrar',
    ()=>{
      cerrarModal();
      if(tilda)guardar(c,{accion:'check',clave:'bacha',valor:true,origen:c.bacha,modelo:c.bacha_modelo||''},()=>{c.checks.bacha=true;c._txt='';});
    });
  if(!tilda)$('mCancelar').style.display='none';
  $('bachaFoto').addEventListener('click',()=>elegirArchivo(c,'bacha'));
  $('mOk').focus();
}
// ============================================================
// Adjuntos: foto de bacha y plano
// ============================================================
const fileAdj=document.createElement('input');
fileAdj.type='file';fileAdj.style.display='none';
document.body.appendChild(fileAdj);
let adjPara=null,subiendo=false;

// Sumar una foto o un plano: se sube desde el dispositivo, o se pega el link de Drive donde ya está.
function pedirAdjunto(c,tipo){
  abrirModal(ADJ_L[tipo]+' · '+nroTxt(c),
    '<button type="button" class="adjuntar subir" id="adjSubir">Subir desde este dispositivo</button>'+
    '<div class="adj-o">o</div>'+
    '<label class="campo">Pegar el link de Drive<input type="url" id="adjLink" autocomplete="off" inputmode="url" placeholder="https://drive.google.com/…"></label>'+
    '<p>El archivo queda en Drive y acá se guarda solo el link. Compartilo con quienes tengan que verlo.</p>'+
    '<p class="m-error" id="adjError" hidden></p>',
    'Guardar link',
    async()=>{
      const escrito=$('adjLink').value.trim();
      if(!escrito){$('adjLink').focus();toast('Pegá el link de Drive, o tocá "Subir desde este dispositivo".');return;}
      const url=linkValido(escrito);
      if(!url){$('adjLink').focus();$('adjError').textContent='Ese link no sirve. Tiene que ser un link de Google Drive (empieza con https://drive.google.com/).';$('adjError').hidden=false;return;}
      if(ocupado)return;
      ocupado=true;
      const b=$('mOk'),rotulo=b.textContent;
      b.disabled=true;b.textContent='Guardando…';
      $('adjError').hidden=true;
      try{
        await pedir(API_ADJ,{cliente_nro:c.cliente_nro,sub:c.sub,accion:'link',tipo:tipo,url:url});
      }catch(e){
        ocupado=false;
        b.disabled=false;b.textContent=rotulo;
        $('adjError').textContent=e.message;$('adjError').hidden=false;
        return;
      }
      b.disabled=false;
      cerrarModal();
      ocupado=false;
      toast(ADJ_OK[tipo]+' (link de Drive)',true);
      await cargar();
    });
  modalProtegido=()=>!!($('adjLink')&&$('adjLink').value.trim());
  $('adjSubir').addEventListener('click',()=>{cerrarModal();elegirArchivo(c,tipo);});
}

function elegirArchivo(c,tipo){
  if(subiendo)return;
  adjPara={nro:c.cliente_nro,sub:c.sub,tipo:tipo};
  fileAdj.accept=tipo==='plano'?'image/*,application/pdf':'image/*'; // el plano también puede ser PDF
  fileAdj.value='';
  fileAdj.click();
}
fileAdj.addEventListener('change',()=>{
  const f=fileAdj.files&&fileAdj.files[0];
  if(f&&adjPara)subir(adjPara,f);
});

// Achica la foto antes de mandarla: sube rápido desde el celular y no llena el servidor.
function achicar(file,lado,calidad){
  return new Promise(res=>{
    const img=new Image(),url=URL.createObjectURL(file);
    img.onload=()=>{
      const k=Math.min(1,lado/Math.max(img.naturalWidth,img.naturalHeight));
      const cv=document.createElement('canvas');
      cv.width=Math.max(1,Math.round(img.naturalWidth*k));
      cv.height=Math.max(1,Math.round(img.naturalHeight*k));
      const g=cv.getContext('2d');
      g.fillStyle='#fff';g.fillRect(0,0,cv.width,cv.height); // por si la imagen tiene transparencia
      g.drawImage(img,0,0,cv.width,cv.height);
      URL.revokeObjectURL(url);
      cv.toBlob(b=>res(b),'image/jpeg',calidad);
    };
    img.onerror=()=>{URL.revokeObjectURL(url);res(null);};
    img.src=url;
  });
}

async function subir(para,file){
  if(subiendo)return;
  subiendo=true;
  toast('Subiendo: '+ADJ_L[para.tipo].toLowerCase()+'…',true);
  try{
    const fd=new FormData();
    fd.append('cliente_nro',para.nro);fd.append('sub',para.sub);fd.append('tipo',para.tipo);
    if(file.type==='application/pdf'){
      if(file.size>10*1024*1024)throw new Error('El PDF es demasiado pesado (máximo 10 MB).');
      fd.append('archivo',file,'plano.pdf');
    }else{
      // el plano se guarda más grande que la bacha: tiene que leerse la letra chica
      const grande=await achicar(file,para.tipo==='plano'?2400:1600,.86);
      if(!grande)throw new Error('No se pudo leer la imagen. Probá con otra foto.');
      const mini=await achicar(file,260,.72);
      fd.append('archivo',grande,'foto.jpg');
      if(mini)fd.append('mini',mini,'mini.jpg');
    }
    const r=await fetch(API_ADJ,{method:'POST',body:fd,credentials:'same-origin'});
    if(r.status===401){location.href='/calculadora/login.php';return;}
    let j=null;
    try{j=await r.json();}catch(e){}
    if(!j||!j.ok)throw new Error((j&&j.error)||'No se pudo subir el archivo');
    toast(ADJ_OK[para.tipo],true);
  }catch(e){
    toast(e.message);
  }
  subiendo=false;
  await cargar();
}

function verAdjunto(c,id){
  const a=c.adjuntos.find(x=>x.id===id);
  if(!a)return;
  const url=a.link||urlAdj(c,a),foto=!a.link&&!a.pdf;
  abrirModal(ADJ[a.tipo]+' · '+nroTxt(c),
    '<div class="visor">'+(a.link?'<p class="visor-link">Está en Drive: '+esc(a.link.replace(/^https:\/\//,'').slice(0,60))+(a.link.length>68?'…':'')+'</p>':(a.pdf?'':'<div class="lienzo" id="adjLienzo"><img src="'+esc(url)+'" alt="" id="adjImg"></div>'))+
    '<div class="acciones"><a href="'+esc(url)+'" target="_blank" rel="noopener noreferrer">'+(a.link?'Abrir en Drive':(a.pdf?'Abrir el PDF':'Abrir en grande'))+'</a>'+
    (foto&&a.mio!==false?'<button type="button" class="girar" id="adjGirar">Girar</button>':'')+
    (a.mio!==false?'<button type="button" class="borrar" id="adjBorrar">Borrar</button>':'')+'</div></div>',
    'Cerrar',cerrarModal);
  $('mCancelar').style.display='none';
  $('modalBg').firstElementChild.classList.toggle('m-foto',foto); // la ventana crece con la foto (ver los estilos)
  // La ventana se abre ya en su tamaño, en lugar de abrirse chica y crecer cuando llega la foto. La proporción
  // sale de la miniatura de la ficha, que ya está cargada; el lugar que se reserva es el más grande que los
  // estilos dejan. Cuando la foto llega manda su tamaño de verdad (una foto chica no se agranda).
  const im=$('adjImg'),mi=foto?document.querySelector('.card[data-key="'+c.key+'"] .adj[data-id="'+id+'"] img'):null;
  if(im&&!im.complete&&mi&&mi.naturalWidth&&mi.naturalHeight){
    const soltar=()=>{im.style.width=im.style.height='';};
    im.addEventListener('load',soltar,{once:true});
    im.addEventListener('error',soltar,{once:true});
    im.style.width='9999px'; // con el tope de los estilos, queda en el ancho más grande que puede tomar la ventana
    const tope=parseFloat(getComputedStyle(im).maxHeight),ancho=Math.min(im.getBoundingClientRect().width,tope*mi.naturalWidth/mi.naturalHeight);
    if(ancho>0){im.style.width=ancho+'px';im.style.height=(ancho*mi.naturalHeight/mi.naturalWidth)+'px';}
    else soltar();
  }
  // Girar: cada toque es un cuarto de vuelta, y se ve al instante. Recién al tocar "Guardar así" la
  // foto girada reemplaza a la original, para todos (también la miniatura de la ficha).
  let giro=0,fuente=null;
  const dibujarGirada=(lado,calidad)=>new Promise(res=>{
    const w=fuente.naturalWidth,h=fuente.naturalHeight,k=Math.min(1,lado/Math.max(w,h));
    const cw=Math.max(1,Math.round(w*k)),ch=Math.max(1,Math.round(h*k)),cv=document.createElement('canvas');
    cv.width=giro%180?ch:cw;cv.height=giro%180?cw:ch;
    const g=cv.getContext('2d');
    g.fillStyle='#fff';g.fillRect(0,0,cv.width,cv.height);
    g.translate(cv.width/2,cv.height/2);g.rotate(giro*Math.PI/180);g.drawImage(fuente,-cw/2,-ch/2,cw,ch);
    if(calidad)cv.toBlob(b=>res(b),'image/jpeg',calidad);else res(cv);
  });
  if(foto&&$('adjGirar'))$('adjGirar').addEventListener('click',async()=>{
    if(ocupado)return;
    if(!fuente){
      const img=$('adjImg');
      if(!img||!img.complete||!img.naturalWidth){toast('La foto todavía se está cargando.');return;}
      fuente=img;
    }
    giro=(giro+90)%360;
    const cv=await dibujarGirada(a.tipo==='plano'?2400:1600,0);
    cv.id='adjVista';
    const l=$('adjLienzo');
    [...l.children].forEach(x=>{if(x!==fuente)x.remove();});
    fuente.style.display=giro?'none':'';
    if(giro)l.appendChild(cv);
    // el botón principal pasa a guardar el giro; sin giro vuelve a ser "Cerrar"
    $('mOk').textContent=giro?'Guardar así':'Cerrar';
    $('mCancelar').style.display=giro?'':'none';
    modalOk=giro?guardarGiro:cerrarModal;
    modalProtegido=()=>giro>0; // con un giro sin guardar, tocar afuera no cierra la ventana
  });
  const guardarGiro=async()=>{
    if(ocupado||!giro)return;
    ocupado=true;
    const b=$('mOk');
    b.disabled=true;b.textContent='Guardando…';
    try{
      const grande=await dibujarGirada(a.tipo==='plano'?2400:1600,.9),mini=await dibujarGirada(260,.72);
      if(!grande)throw new Error('No se pudo girar la foto.');
      const fd=new FormData();
      fd.append('cliente_nro',c.cliente_nro);fd.append('sub',c.sub);fd.append('tipo',a.tipo);fd.append('reemplaza',a.id);
      fd.append('archivo',grande,'foto.jpg');
      if(mini)fd.append('mini',mini,'mini.jpg');
      const r=await fetch(API_ADJ,{method:'POST',body:fd,credentials:'same-origin'});
      if(r.status===401){location.href='/calculadora/login.php';return;}
      let j=null;
      try{j=await r.json();}catch(e){}
      if(!j||!j.ok)throw new Error((j&&j.error)||'No se pudo guardar la foto girada');
      b.disabled=false;
      cerrarModal();
      toast('Foto girada y guardada',true);
    }catch(e){
      b.disabled=false;b.textContent='Guardar así';
      toast(e.message);
    }
    ocupado=false;
    await cargar();
  };
  let seguro=false;
  if($('adjBorrar'))$('adjBorrar').addEventListener('click',async()=>{
    if(!seguro){seguro=true;$('adjBorrar').textContent='¿Seguro? Tocá de nuevo para borrar';return;}
    if(ocupado)return;
    ocupado=true;
    cerrarModal();
    try{
      await pedir(API_ADJ,{cliente_nro:c.cliente_nro,sub:c.sub,accion:'borrar',id:id});
    }catch(e){
      toast(e.message);
    }
    ocupado=false;
    await cargar();
  });
}

// Instaladores y fabricadores: uno o varios. Se puede volver a abrir para cambiarlos.
function pedirPersonas(c,clave){
  // En una ficha que se retira, a los medidores se suma "Sin medición" (dueño, 4/12/2026). Va sola: o va alguien
  // a medir, o no hay medición. Con ella, la obra queda como ya medida ("Medido" se pone solo en el servidor).
  const P=PERSONAS[clave],conSin=clave==='medidor'&&c.retira,lista=P.lista().concat(conSin?[SIN_MED]:[]);
  const elegidos=new Set(c[P.campo]);
  abrirModal(P.titulo+' · '+nroTxt(c),
    '<p>'+P.pregunta+' Podés marcar más de uno.'+(conSin?' Si el cliente trae las medidas, "'+esc(SIN_MED)+'".':'')+'</p><div class="sena">'+lista.map(n=>'<button type="button" data-op="'+esc(n)+'" class="'+(elegidos.has(n)?'on':'')+'">'+esc(n)+'</button>').join('')+'</div>',
    'Guardar',
    ()=>{
      const personas=lista.filter(n=>elegidos.has(n));
      cerrarModal();
      if(!personas.length&&!c.checks[clave])return;
      guardar(c,{accion:'check',clave:clave,valor:personas.length>0,personas:personas},()=>{
        const era=clave==='medidor'&&sinMed(c);
        if(personas.length)c.checks[clave]=true;else delete c.checks[clave];
        c[P.campo]=personas;
        // "Sin medición" deja la obra como medida; si deja de serlo, ese "Medido" se va (lo confirma el servidor al recargar)
        if(clave==='medidor'&&sinMed(c)&&!c.checks.medido){c.checks.medido=true;c.medido_at=c.boton_at=HOY;}
        else if(era&&!sinMed(c)){delete c.checks.medido;delete c.checks.qc_medicion;c.medido_at=c.boton_at='';}
      });
    });
  $('mCuerpo').querySelectorAll('[data-op]').forEach(b=>b.addEventListener('click',()=>{
    const n=b.dataset.op;
    if(elegidos.has(n))elegidos.delete(n);
    else{
      // "Sin medición" va sola: elegirla saca los nombres, y elegir un nombre la saca
      if(conSin){if(n===SIN_MED)elegidos.clear();else elegidos.delete(SIN_MED);}
      elegidos.add(n);
    }
    $('mCuerpo').querySelectorAll('[data-op]').forEach(x=>x.classList.toggle('on',elegidos.has(x.dataset.op)));
  }));
}

// Relación-Contrato es opcional: si no existe (se puede borrar entera), estas dos llamadas
// fallan en silencio y el tablero sigue igual. Es la ÚNICA vez que el tablero le habla a contratos.
const API_CONTRATOS='/calculadora/api/contratos.php';
async function contratoDe(c){ // el contrato enlazado con esta ficha, o null
  try{
    const r=await fetch(API_CONTRATOS+'?enlace='+encodeURIComponent(c.cliente_nro+'-'+c.sub),{credentials:'same-origin',cache:'no-store'});
    const j=await r.json();
    return j&&j.ok?j.contrato:null;
  }catch(e){return null;}
}
async function borrarContratoDe(c){
  try{
    const r=await fetch(API_CONTRATOS,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({accion:'borrar_enlazado',cliente_nro:c.cliente_nro,sub:c.sub})});
    const j=await r.json();
    return !!(j&&j.ok&&j.borrado);
  }catch(e){return false;}
}

// Borrar ficha: siempre pide confirmación y dice exactamente qué se pierde.
// Si la ficha está enlazada con un contrato, se borran los dos (regla del dueño, 16/11/2026).
async function pedirBorrar(c){
  const quien=nroTxt(c)+' · '+(nombreCorto(c.nombre)||'Sin nombre');
  const n=c.adjuntos.length;
  const ct=await contratoDe(c);
  abrirModal('¿Borrar la ficha '+nroTxt(c)+'?',
    '<p><b>'+esc(quien)+'</b></p>'+
    '<p>Sale del tablero y del calendario, con sus tildes, fechas y datos'+(n?', y '+(n===1?'su archivo adjunto':'sus '+n+' archivos adjuntos'):'')+'.</p>'+
    (ct?'<p class="ojo">Está enlazada con un contrato de Relación-Contrato: <b>también se borra el contrato</b>'+(ct.pagos||ct.archivo?', con '+[ct.pagos?(ct.pagos===1?'su pago':'sus '+ct.pagos+' pagos'):'',ct.archivo?'su presupuesto adjunto':''].filter(Boolean).join(' y '):'')+'.</p>':'')+
    '<p>Va a la <b>papelera</b>: se puede recuperar durante 30 días'+(ct?', junto con su contrato':'')+'. Después se borra de verdad.</p>',
    'Borrar ficha',
    async()=>{
      if(ocupado)return;
      ocupado=true;
      cerrarModal();
      try{
        // 1) la ficha va a la papelera (no se destruye nada: 30 días para recuperarla)
        await pedir(API_PAPELERA,{accion:'tirar',cliente_nro:c.cliente_nro,sub:c.sub});
        // 2) su contrato enlazado, si lo tiene, va a su propia papelera
        const conContrato=ct?await borrarContratoDe(c):false;
        if(abierta===c.key)abierta='';
        toast('Ficha '+nroTxt(c)+' en la papelera'+(conContrato?', con su contrato':'')+'. Se puede recuperar 30 días.',true);
      }catch(e){
        toast(e.message);
      }
      ocupado=false;
      await cargar();
    });
  $('mOk').classList.add('peligro');
  $('mCancelar').focus(); // el foco queda en Cancelar: Enter no borra por accidente
}

// Papelera: las fichas borradas en los últimos 30 días, con el botón para recuperarlas.
// Restaurar deja la ficha como estaba (etapa, tildes, fechas, fotos) y, si tenía un contrato
// enlazado que se fue con ella, también lo trae de vuelta.
// Archivadas: las obras que ya se entregaron. Desde acá se devuelve al tablero una que se archivó por error.
// (Antes eso se hacía desde la pestaña "Presupuestos · Reporte", que se eliminó el 17/11/2026.)
async function pedirArchivadas(){
  let j;
  try{j=await pedir(API+'?archivadas=1');}catch(e){toast(e.message);return;}
  const filas=j.obras.map(f=>'<div class="pap-f"><div><b>'+(f.manual?'':esc(f.key)+' · ')+esc(nombreCorto(f.nombre)||'Sin nombre')+'</b><small>'+(f.material?esc(f.material)+' · ':'')+'Archivada el '+esc(fechaCorta(f.archivada))+'</small><small>'+(f.quedan<=0?'Se borra hoy':'Se guarda '+f.quedan+(f.quedan===1?' día más':' días más'))+'</small></div><button type="button" data-devolver="'+esc(f.key)+'">Devolver al tablero</button></div>').join('');
  abrirModal('Archivadas',
    (filas?'<p>Obras entregadas. Se guardan '+(j.dias===365?'1 año':j.dias+' días')+' desde que se archivan, con sus fotos y planos. Si una se archivó por error, "Devolver al tablero" la vuelve a la etapa en la que estaba, con todo lo que tenía.</p><div class="pap">'+filas+'</div>':'<p>No hay obras archivadas.</p>'),
    'Cerrar',cerrarModal);
  $('mCancelar').style.display='none';
}
async function devolverArchivada(key,btn){
  if(ocupado)return;
  ocupado=true;btn.disabled=true;btn.textContent='Un momento…';
  const p=key.split('-');
  try{
    await pedir(API_ESTADO,{cliente_nro:p[0],sub:+p[1],nuevo_estado:'aprobado',desde_tablero:true});
    toast('La obra volvió al tablero, a la etapa en la que estaba.');
    ocupado=false;
    await cargar();
    if($('archB').hidden)cerrarModal();else pedirArchivadas();
  }catch(e){toast(e.message);btn.disabled=false;btn.textContent='Devolver al tablero';}
  ocupado=false;
}
async function pedirPapelera(){
  let j;
  try{j=await pedir(API_PAPELERA);}catch(e){toast(e.message);return;}
  const filas=j.fichas.map(f=>'<div class="pap-f"><div><b>'+(f.manual?'':esc(f.key)+' · ')+esc(nombreCorto(f.nombre)||'Sin nombre')+'</b><small>'+esc(f.etapa_titulo)+(f.material?' · '+esc(f.material):'')+(f.adjuntos?' · '+f.adjuntos+(f.adjuntos===1?' adjunto':' adjuntos'):'')+'</small><small>Borrada el '+esc(fechaCorta(f.borrada))+' · '+(f.quedan<=0?'se borra hoy':(f.quedan===1?'queda 1 día':'quedan '+f.quedan+' días'))+'</small></div><button type="button" data-restaurar="'+esc(f.key)+'">Restaurar</button></div>').join('');
  abrirModal('Papelera',
    (filas?'<p>Fichas borradas. Se pueden recuperar durante '+j.dias+' días; después se borran de verdad.</p><div class="pap">'+filas+'</div>':'<p>La papelera está vacía.</p>'),
    'Cerrar',cerrarModal);
  $('mCancelar').style.display='none';
}
async function restaurarFicha(key,btn){
  if(ocupado)return;
  ocupado=true;btn.disabled=true;btn.textContent='Un momento…';
  const p=key.split('-'),c={cliente_nro:p[0],sub:+p[1]};
  try{
    await pedir(API_PAPELERA,{accion:'restaurar',cliente_nro:c.cliente_nro,sub:c.sub});
    // su contrato, si se había ido con ella (Relación-Contrato es opcional: si no existe, no pasa nada)
    let conContrato=false;
    try{
      const r=await fetch(API_CONTRATOS,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({accion:'restaurar_enlazado',cliente_nro:c.cliente_nro,sub:c.sub})});
      const jj=await r.json();conContrato=!!(jj&&jj.ok&&jj.restaurado);
    }catch(e){}
    toast('Ficha '+(+p[0]>=90001?'':key+' ')+'restaurada'+(conContrato?', con su contrato':''),true);
  }catch(e){toast(e.message);}
  ocupado=false;
  await cargar();
  if($('papB').hidden)cerrarModal();else pedirPapelera();
}
$('papB').addEventListener('click',pedirPapelera);
$('archB').addEventListener('click',pedirArchivadas);
$('mCuerpo').addEventListener('click',ev=>{const b=ev.target.closest('[data-restaurar]');if(b)restaurarFicha(b.dataset.restaurar,b);});
$('mCuerpo').addEventListener('click',ev=>{const b=ev.target.closest('[data-devolver]');if(b)devolverArchivada(b.dataset.devolver,b);});

// Archivar: el presupuesto pasa a "Entregado" en el hub. No borra nada.
function pedirArchivar(c){
  abrirModal('Archivar '+nroTxt(c)+' · '+(nombreCorto(c.nombre)||'Sin nombre'),
    '<p>La obra sale del tablero y el presupuesto pasa a <b>Entregado</b>.</p><p>No se borra nada: queda guardado 1 año en "Archivadas", con sus fotos y planos.</p>',
    'Archivar',
    async()=>{
      if(ocupado)return;
      ocupado=true;
      cerrarModal();
      try{
        // Antes de archivar, el contrato toma lo último de su ficha (seña, nota y los datos que comparten): una vez
        // archivada ya no la mira. Si Relación-Contrato no está o no contesta, se archiva igual.
        await avisarContrato(c);
        await pedir(API_ESTADO,{cliente_nro:c.cliente_nro,sub:c.sub,nuevo_estado:'entregado',conservar_hermanas:true,desde_tablero:true});
      }catch(e){
        toast(e.message);
      }
      ocupado=false;
      await cargar();
    });
  $('mOk').focus();
}

// ============================================================
// EL TABLERO EN VIVO (dueño, 17/12/2026: "en el tablero varios lo usamos, pero hay que hacer refresh por
// actualizaciones"; "quiero hacerlo más real-time"; "moderno"). Hasta ese día se volvía a leer cada minuto y al volver a
// la pestaña. Ahora la pantalla le pregunta al servidor cada 3 segundos si algo cambió (GET ?v=1: tres sellos y nada más,
// sin leer las fichas; cada 10 si nadie la tocó en 10 minutos; con la pestaña escondida, nunca) y, si cambió, trae el
// tablero y lo vuelve a dibujar ahí mismo: lo que está a la vista no salta, las fichas que se corrieron se deslizan a su
// lugar, la que llega aparece y la que cambió en otra pantalla se marca un instante con el color de su etapa (lo que
// cambia uno mismo no se marca). Nunca en medio de lo que uno está haciendo: con una ventana o un menú abiertos,
// escribiendo en una ficha, marcando texto, tocando, deslizando, arrastrando o con un guardado en camino, espera.
// Si el servidor no contesta dos veces seguidas, en el lugar de la semana dice "Sin conexión" y se vuelve a probar cada
// vez más espaciado, hasta cada 30 segundos; cuando contesta, el tablero se pone al día solo.
// Cuando se sube una página del tablero nueva, cada pantalla se recarga sola (con el archivo quieto hace un minuto, nadie
// tocando nada hace 20 segundos y una vez cada 5 minutos como mucho) y vuelve a lo que tenía a la vista.
// La ventana de la ficha que abre el calendario (SOLO) sigue como antes: se vuelve a leer cada minuto.
// ============================================================
function libre(){
  const a=document.activeElement;
  return !ocupado&&!subiendo&&!drag&&!$('modalBg').classList.contains('show')&&!(a&&a.matches&&a.matches('input[data-nota]'));
}
// ¿Se puede redibujar sin cortarle nada a nadie?
function libreVivo(){
  if(!libre()||VIVO.escribiendo>0)return false;
  if(VIVO.abajo&&Date.now()-VIVO.abajo<15000)return false; // un dedo o el mouse apretados
  if(Date.now()-VIVO.toque<1200)return false;               // tocando, deslizando o escribiendo
  if(!$('menuC').hidden||!$('topeMenu').hidden)return false; // un menú abierto
  const a=document.activeElement;                           // escribiendo en una ficha
  if(a&&a.closest&&a.closest('#board,#aparte')&&a.matches('input,textarea,select,[contenteditable="true"]'))return false;
  const s=window.getSelection?window.getSelection():null;    // marcando texto para copiarlo
  if(s&&!s.isCollapsed&&s.anchorNode&&($('board').contains(s.anchorNode)||$('aparte').contains(s.anchorNode)))return false;
  return true;
}
const VIVO_QUIETO=600000; // 10 minutos sin tocar la pantalla: pregunta cada 10 segundos en lugar de cada 3
function vivoProgramar(ms){
  clearTimeout(VIVO.t);VIVO.t=0;
  if(document.hidden)return; // escondida no pregunta; al volver, pregunta en el acto
  if(ms==null)ms=VIVO.caido?Math.min(30000,3000*Math.pow(2,Math.max(0,VIVO.fallos-2))):(Date.now()-VIVO.toque<VIVO_QUIETO?3000:10000);
  VIVO.t=setTimeout(vivoPreguntar,ms);
}
async function vivoPreguntar(){
  clearTimeout(VIVO.t);VIVO.t=0;
  if(document.hidden||VIVO.enVuelo)return; // la que está en camino programa la siguiente
  VIVO.enVuelo=true;VIVO.pregunto=Date.now();
  let r=null,j=null;
  const ctl=typeof AbortController==='function'?new AbortController():null,tt=setTimeout(()=>{if(ctl)ctl.abort();},10000);
  try{
    r=await fetch(API+'?v=1',{credentials:'same-origin',cache:'no-store',signal:ctl?ctl.signal:undefined});
    if(r.ok)j=await r.json();
  }catch(e){}
  clearTimeout(tt);
  VIVO.enVuelo=false;
  if(r&&r.status===401){ // venció la sesión: al ingreso, pero sin cortar lo que se está haciendo
    if(libreVivo())location.href='/calculadora/login.php';else vivoProgramar(3000);
    return;
  }
  if(!j||!j.ok){
    VIVO.fallos++;
    if(VIVO.fallos>=2&&!VIVO.caido)vivoCaido(true);
    vivoProgramar();
    return;
  }
  VIVO.fallos=0;
  if(VIVO.caido){vivoCaido(false);VIVO.pend=true;VIVO.pendC=true;} // volvió: se pone al día
  if(!VIVO.v||j.v!==VIVO.v)VIVO.pend=true;
  if(j.vc!==VIVO.vc)VIVO.pendC=true;
  vivoPagina(j.pagina);
  vivoAplicar();
  vivoProgramar();
}
function vivoCaido(si){
  VIVO.caido=si;
  $('hoyTxt').innerHTML=hoyHtml();
  $('vivoSr').textContent=si?'Sin conexión con el servidor: el tablero no se está actualizando.':'Volvió la conexión.';
}
// Trae y dibuja lo que cambió, apenas nadie esté haciendo nada.
function vivoAplicar(){
  clearTimeout(VIVO.tA);VIVO.tA=0;
  if(!VIVO.pend&&!VIVO.pendC&&!VIVO.redib)return;
  if(document.hidden||SOLO)return; // escondida, al volver; en la ventana del calendario no hay tablero en vivo
  if(VIVO.cargando>0||!libreVivo()||Date.now()<VIVO.noAntes){VIVO.tA=setTimeout(vivoAplicar,700);return;}
  if(VIVO.pend){VIVO.pend=false;VIVO.pendC=false;cargar({vivo:true});return;} // trae también los enlaces
  if(VIVO.pendC){VIVO.pendC=false;cargarEnlaces({vivo:true});}
  if(VIVO.redib)dibujarVivo(null);
}
// Vuelve a dibujar sin que salte lo que está a la vista. antes: cómo era cada ficha la vez anterior (firmas y etapas),
// para marcar la que cambió y la pestaña a la que llegó una; null si solo cambió algo de los contratos.
function dibujarVivo(antes){
  const sel='#board .col.on .card[data-key],#aparte .col.on .card[data-key]';
  const deVista=k=>document.querySelector('#board .col.on .card[data-key="'+k+'"],#aparte .col.on .card[data-key="'+k+'"]');
  const mueve=!(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches);
  const tabs=$('colTabs'),techo=tabs&&tabs.offsetParent?Math.max(0,tabs.getBoundingClientRect().bottom):0,alto=innerHeight;
  const prev={},vista=[];
  document.querySelectorAll(sel).forEach(el=>{
    const r=el.getBoundingClientRect();
    if(!r.height)return;
    prev[el.dataset.key]=r.top;
    if(r.bottom>techo&&r.top<alto)vista.push(el.dataset.key);
  });
  // Si ya se bajó por la lista, la ficha de más arriba de lo que se ve queda donde está aunque cambie lo de arriba de
  // ella; con la lista desde el principio, lo nuevo se ve entrar.
  const prim=document.querySelector(sel),anclar=!!prim&&prim.getBoundingClientRect().top<techo-1;
  dibujar();
  if(anclar)for(const k of vista){
    const el=deVista(k);
    if(!el)continue;
    const d=el.getBoundingClientRect().top-prev[k];
    if(Math.abs(d)>=1){VIVO.miScroll=Date.now();window.scrollBy(0,d);}
    break;
  }
  document.querySelectorAll(sel).forEach(el=>{
    const k=el.dataset.key;
    if(antes&&antes.firmas[k]!==FIRMAS[k]&&mueve)el.classList.add('vivo'); // cambió en otra pantalla, o es nueva
    if(!mueve||!el.animate)return;
    const r=el.getBoundingClientRect();
    if(r.bottom<-300||r.top>alto+300)return; // lejos de la vista: no hace falta
    if(k in prev){
      const d=prev[k]-r.top;
      if(Math.abs(d)>2)el.animate([{transform:'translateY('+d+'px)'},{transform:'none'}],{duration:Math.round(Math.min(480,240+Math.abs(d)/3)),easing:'cubic-bezier(.2,.7,.2,1)'});
    }else el.animate([{opacity:0,transform:'translateY(-6px)'},{opacity:1,transform:'none'}],{duration:320,easing:'ease-out'});
  });
  // La pestaña a la que llegó una ficha desde otra etapa se marca, como cuando la pasa uno.
  if(antes&&mueve)CARDS.forEach(c=>{
    if(antes.etapas[c.key]===c.etapa||antes.firmas[c.key]===FIRMAS[c.key])return;
    const b=document.querySelector('#colTabs button[data-col="'+c.etapa+'"]');
    if(b&&!b.classList.contains('on'))b.classList.add('llego');
  });
}
// Una página nueva del tablero en el servidor: se recarga sola, quieta, y vuelve a lo que se tenía a la vista.
function vivoPagina(p){
  if(!p||p===PAGINA_V){VIVO.pag='';return;}
  if(p!==VIVO.pag){VIVO.pag=p;VIVO.pagDesde=Date.now();return;}
  if(Date.now()-VIVO.pagDesde<60000)return;                     // que la subida haya terminado: el archivo, quieto un minuto
  if(Date.now()-VIVO.toque<20000||VIVO.cargando>0||!libreVivo())return; // nadie haciendo nada
  try{
    if(Date.now()-(+sessionStorage.getItem('bs-tablero-recargo')||0)<300000)return; // una vez cada 5 minutos, como mucho
    sessionStorage.setItem('bs-tablero-recargo',String(Date.now()));
    sessionStorage.setItem('bs-tablero-vuelta',JSON.stringify({t:Date.now(),q:$('buscar').value,y:Math.round(scrollY),abierta:abierta,vista:VISTA,plazoF:plazoF,falta:falta,sinCto:soloSinCto}));
  }catch(e){return;} // sin dónde anotarlo, no se recarga: no hay cómo evitar recargar de más
  location.reload();
}
function vivoVolver(){
  let s=null;
  try{s=JSON.parse(sessionStorage.getItem('bs-tablero-vuelta')||'null');sessionStorage.removeItem('bs-tablero-vuelta');}catch(e){}
  if(!s||typeof s!=='object'||!(Date.now()-s.t<60000))return;
  if(s.q&&!$('buscar').value){$('buscar').value=String(s.q);$('buscar').dispatchEvent(new Event('input'));}
  if(s.vista&&typeof s.vista==='object')VISTA=s.vista;
  if(typeof s.abierta==='string'&&cardDe(s.abierta))abierta=s.abierta;
  if(['atrasada','vencida','cerca'].indexOf(s.plazoF)>=0)plazoF=s.plazoF;
  if(s.falta&&typeof s.falta==='object')Object.keys(s.falta).forEach(k=>{if(s.falta[k])falta[k]=true;});
  if(s.sinCto)soloSinCto=true;
  dibujar();
  if(s.y>0)window.scrollTo(0,s.y);
}
function vivoArrancar(){
  document.addEventListener('visibilitychange',()=>{if(document.hidden){clearTimeout(VIVO.t);VIVO.t=0;}else vivoPreguntar();});
  window.addEventListener('focus',()=>{if(Date.now()-VIVO.pregunto>1500)vivoPreguntar();});
  window.addEventListener('pageshow',ev=>{if(ev.persisted)vivoPreguntar();});
  window.addEventListener('online',()=>vivoPreguntar());
  window.addEventListener('offline',()=>{VIVO.fallos=Math.max(VIVO.fallos,2);if(!VIVO.caido)vivoCaido(true);vivoProgramar();});
  vivoProgramar();
}
// Lo que hace la persona: tocar, deslizar, escribir. Mientras, no se redibuja; y tras 10 minutos quieta se pregunta más
// espaciado. Al volver a tocarla después de eso, se pregunta en el acto.
(function(){
  const toque=()=>{const antes=VIVO.toque;VIVO.toque=Date.now();if(!SOLO&&VIVO.toque-antes>VIVO_QUIETO&&VIVO.v)vivoProgramar(300);};
  const o={capture:true,passive:true};
  ['keydown','wheel','touchmove'].forEach(t=>window.addEventListener(t,toque,o));
  window.addEventListener('pointerdown',()=>{VIVO.abajo=Date.now();toque();},o);
  ['pointerup','pointercancel'].forEach(t=>window.addEventListener(t,()=>{VIVO.abajo=0;VIVO.toque=Date.now();},o));
  window.addEventListener('scroll',()=>{if(Date.now()-VIVO.miScroll>150)toque();},o); // el ajuste que hace el tablero no cuenta
})();
// La ventana de la ficha que abre el calendario: como antes, cada minuto y al volver a la pestaña.
if(SOLO){
  document.addEventListener('visibilitychange',()=>{if(!document.hidden&&libre())cargar();});
  setInterval(()=>{if(!document.hidden&&libre())cargar();},60000);
}

// ============================================================
// Exportar tablero: todas las obras a un CSV (se abre con Excel)
// ============================================================
// Sale del mismo dato que dibuja el tablero, así que no pide nada nuevo al server.
// Separador ";" y BOM: es lo que Excel en español abre bien, con acentos y columnas.
function exportarCSV(){
  if(!CARDS.length){toast('No hay obras para exportar.');return;}
  const dia=iso=>iso?iso.slice(8,10)+'/'+iso.slice(5,7)+'/'+iso.slice(0,4):'';
  const orden=ETAPAS.map(e=>e.id);
  const filas=CARDS.slice().sort((a,b)=>(orden.indexOf(a.etapa)-orden.indexOf(b.etapa))||a.key.localeCompare(b.key,undefined,{numeric:true}));
  const cols=[
    ['N°',c=>c.manual?(c.nro_contrato||''):c.cliente_nro+'-'+c.sub], // N° de presupuesto; la ficha a mano, el de su contrato si tiene
    ['Cliente',c=>c.nombre],
    ['Teléfono',c=>c.celular],
    ['Dirección',c=>c.direccion],
    ['Zona',c=>c.zona],
    ['Material',c=>c.material],
    ['Color reconocido',c=>{const k=colorDe(c.material);return k?k.c.n+' ('+(k.marca?k.c.marca_label:'marca sin definir')+')':'';}],
    ['Trabajo',c=>c.concepto],
    ['Etapa',c=>etapaDe(c.etapa).titulo],
    ['Días en la etapa',c=>c.etapa_dias==null?'':c.etapa_dias],
    ['Se retira',c=>c.retira?'SI':''],
    ['Turno (qué)',c=>defDe(c).fecha||''],
    ['Turno (día)',c=>dia(c.fecha)],
    ['Turno (hora)',c=>c.hora],
    ['Atrasada',c=>atrasada(c)?'SI':''],
    ['Medido el',c=>dia(c.medido_at)],
    ['Plazo de entrega',c=>dia(c.limite)],
    ['Estado del plazo',c=>({vencida:'VENCIDO',cerca:'vence en 6 días o menos'})[plazo(c)]||''],
    ['Seña',c=>c.sena?plataSena(c.sena):''],
    ['Bacha',c=>c.bacha?BACHA[c.bacha]:''],
    ['Modelo de bacha',c=>c.bacha_modelo],
    ['Tenemos la bacha',c=>c.bacha==='no'?'no lleva':(c.checks.bacha?'SI':'')],
    ['Cómo sube',c=>c.acceso?textoAcceso(c.acceso):''],
    ['Mide',c=>c.medidor.join(', ')],
    ['Corta',c=>c.cortador.join(', ')],
    ['Fabrica',c=>c.fabrica.join(', ')],
    ['Instala',c=>c.equipo.join(', ')],
    ['Falta en esta etapa',c=>faltanDe(c,defDe(c)).join(', ')],
    ['Fotos de bacha',c=>c.adjuntos.filter(a=>a.tipo==='bacha').length||''],
    ['Planos',c=>c.adjuntos.filter(a=>a.tipo==='plano').length||''],
    ['Fotos de entrega',c=>c.adjuntos.filter(a=>a.tipo==='entrega').length||''],
    ['Links de Drive',c=>c.adjuntos.filter(a=>a.link).map(a=>ADJ[a.tipo]+': '+a.link).join(' | ')],
    ['Nota',c=>c.nota],
    ['Ficha (número interno)',c=>c.key],
  ];
  const celda=v=>{
    let t=String(v==null?'':v).replace(/\r?\n/g,' ').trim();
    if(/^[=+\-@]/.test(t))t="'"+t; // que Excel no lo tome como fórmula
    return /[";]/.test(t)?'"'+t.replace(/"/g,'""')+'"':t;
  };
  const csv='\uFEFF'+[cols.map(k=>celda(k[0])).join(';')].concat(filas.map(c=>cols.map(k=>celda(k[1](c))).join(';'))).join('\r\n')+'\r\n';
  const a=document.createElement('a');
  a.href=URL.createObjectURL(new Blob([csv],{type:'text/csv;charset=utf-8'}));
  a.download='tablero-blackstones-'+HOY+'.csv';
  document.body.appendChild(a);a.click();a.remove();
  setTimeout(()=>URL.revokeObjectURL(a.href),4000);
  toast('Exportadas '+filas.length+(filas.length===1?' obra':' obras')+' · '+a.download,true);
}
$('exportB').addEventListener('click',exportarCSV);

// En pantallas angostas la barra de páginas se desliza de costado: la página actual queda a la vista.
(function(){
  const a=document.querySelector('.h-tabs a.active'),n=a&&a.parentElement;
  if(n)n.scrollLeft=Math.max(0,a.offsetLeft-(n.clientWidth-a.offsetWidth)/2);
})();

// "⋯" de la barra de arriba: abre y cierra su menú. Si a ese usuario no le queda nada adentro, el botón no aparece.
function cerrarTopeMenu(){$('topeMenu').hidden=true;$('topeMas').setAttribute('aria-expanded','false');}
function ajustarTopeMenu(){
  const hay=[...$('topeMenu').children].some(b=>!b.hidden&&getComputedStyle(b).display!=='none');
  $('topeMas').hidden=!hay;
  if(!hay)cerrarTopeMenu();
}
$('topeMas').addEventListener('click',()=>{
  const abrir=$('topeMenu').hidden;
  $('topeMenu').hidden=!abrir;$('topeMas').setAttribute('aria-expanded',String(abrir));
});
$('topeMenu').addEventListener('click',ev=>{if(ev.target.closest('button'))cerrarTopeMenu();});
document.addEventListener('click',ev=>{if(!ev.target.closest('.tope-mas'))cerrarTopeMenu();});
document.addEventListener('keydown',ev=>{if(ev.key==='Escape')cerrarTopeMenu();});
$('vistaB').addEventListener('click',()=>{
  vistaTodas=!vistaTodas;
  VISTA={};
  try{localStorage.setItem('bs-tablero-vista',vistaTodas?'completas':'plegadas');}catch(e){}
  dibujar();
});

// Llegando desde el calendario ("Ver la ficha en el tablero"): ?q=0042-1 abre con esa obra buscada.
(function(){
  const q=new URLSearchParams(location.search).get('q');
  if(q){$('buscar').value=q;$('buscar').dispatchEvent(new Event('input'));}
})();

// Primero el tablero; después, si la pantalla se acaba de recargar sola por una página nueva, vuelve a lo que tenía a la
// vista, y arranca el tablero en vivo (no en la ventana del calendario).
cargar().then(()=>{if(!SOLO){vivoVolver();vivoArrancar();}});
cargarCatalogo();
</script>
</body>
</html>
