<?php
// ============================================================
// /presupuestos/reportes.php — Control (solo administradores). Hasta el 18/11/2026 se llamó "Reportes":
// el archivo y el permiso conservan ese nombre para no romper links; lo que se ve dice "Control".
// ============================================================
// Recordatorios, los ingresos del mes (dueño, 9/12/2026), el cierre de un mes para la carpeta física (dueño,
// 8/12/2026), el respaldo de las últimas 24 horas (dueño, 19/11/2026) y el registro de acciones.
// Acceso: sesión de auth_check.php + permiso 'reportes' (solo administradores; ver AUTH_PERMISOS).
// Las hojas del cierre las arma calculadora/api/cierre-mes.php; las copias se toman solas (api/_copias.php) y
// desde acá se vuelve a una (api/copias.php).
// Hasta el 10/12/2026 la caja del cierre tenía además "Cierre del mes": bajar todo en un archivo. El dueño la sacó
// de la pantalla ("queda redundante y desaturamos Control"). cierre-mes.php todavía sabe armar ese archivo; acá no
// hay botón que lo pida.
// ============================================================

require_once __DIR__ . '/../calculadora/auth_check.php';

// Sin sesión va al login; con sesión pero sin permiso, a la primera pantalla de su rol.
auth_exigir_pagina('reportes');

header('Cache-Control: no-cache, no-store, must-revalidate');
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<title>BlackStones · Control</title>
<link rel="icon" type="image/png" sizes="96x96" href="../favicon/favicon-96x96.png" />
<link rel="icon" type="image/svg+xml" href="../favicon/favicon.svg" />
<link rel="apple-touch-icon" sizes="180x180" href="../favicon/apple-touch-icon.png" />
<link rel="shortcut icon" href="../favicon/favicon.ico" />
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;1,9..144,400&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}

/* === DESIGN TOKENS (los del tablero; el gris chico y el verde llegan a 4,5:1 de contraste, 20/11/2026) === */
:root{
  --bg:#FAF8F4;--card:#FFFFFF;--card-alt:#F5F0E5;
  --text:#1A1816;--text2:#5A4A35;--text3:#7A6850;
  --border:#E5DECF;--border-soft:#F0EAD8;
  --dk:#1A1816;--dk2:#2A2522;--gd:#C4A77D;--gdd:#7A6649;
  --gr:#1A7A3C;--gr-soft:#E4F4E8;--cr:#FAF8F4;
  --red:#B03A3A;--red-soft:#FBEAEA;--amb:#8A5A0B;--amb-soft:#FBF1DC;
  --gd-soft:rgba(196,167,125,.10);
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
  --shadow:0 2px 10px rgba(0,0,0,.5);
  --shadow-lg:0 12px 32px rgba(0,0,0,.6);
}

body{font-family:'Manrope',sans-serif;background:var(--bg);color:var(--text);font-size:14px;line-height:1.45;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}
html{overflow-x:hidden}
button{font-family:inherit;color:inherit}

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
.logout-link:hover{opacity:1;color:var(--cr)}
.h-tabs{background:var(--dk);display:flex;align-items:center;padding:0 24px;border-top:1px solid rgba(196,167,125,.12);overflow-x:auto;scrollbar-width:thin;scrollbar-color:var(--gd) transparent}
.h-tabs a{color:var(--gd);opacity:.55;text-decoration:none;font-size:.7rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;padding:11px 18px;white-space:nowrap;border-bottom:2px solid transparent}
.h-tabs a:hover{opacity:1;color:var(--cr)}
.h-tabs a.active{opacity:1;color:var(--gd);border-bottom-color:var(--gd)}
/* Encabezado en celulares angostos: el nombre no empuja a los botones fuera de la pantalla. */
.header>div{min-width:0}
.header h1{white-space:nowrap}
@media(max-width:380px){
  .header h1{font-size:1.15rem}
  .header img{height:30px!important}
  .header .h-right{gap:8px}
}

.wrap{max-width:1480px;margin:0 auto;padding:20px 20px 60px}
.wrap{max-width:1240px}
/* Control (dueño, 18/11/2026): a la izquierda, el 70 %, los recordatorios; a la derecha, el 30 %, el cierre del mes
   (desde el 10/12/2026, solo la parte que se imprime para la carpeta física) y el respaldo.
   Debajo de los recordatorios, en la misma columna, los ingresos del mes (dueño, 9/12/2026). */
.ctl{display:grid;grid-template-columns:minmax(0,7fr) minmax(0,3fr);gap:18px;align-items:start}
@media(max-width:900px){.ctl{grid-template-columns:minmax(0,1fr)}}
.ctl .caja h2{font-size:20px}
.rec-vacio{padding:18px 0 6px;color:var(--text2);font-size:14px}
.rec{display:grid;grid-template-columns:30px minmax(0,1fr) auto;gap:4px 14px;align-items:start;padding:15px 0;border-top:1px solid var(--border-soft)}
.rec:first-child{border-top:0;padding-top:6px}
.rec input{width:24px;height:24px;margin-top:1px;accent-color:var(--gr);cursor:pointer}
.rec .t{font-size:15.5px;font-weight:700;line-height:1.35}
.rec .d{grid-column:2;font-size:13.5px;color:var(--text2);line-height:1.5}
.rec .d a{color:var(--text);font-weight:700;white-space:nowrap}
.rec .d .ir{white-space:nowrap}
/* Ningún renglón empieza con "·" (dueño, 14/12/2026, del barrido: en el celular un recordatorio arrancaba un renglón
   con "· Ver la ruta →"). Los puntos del texto van pegados a lo de antes con un espacio duro, como en los ingresos; el
   link, si no entra en el renglón, baja entero a su propio renglón y sin el punto. Lo decide recAjustar(). */
.rec .d .ir.sola{display:block}
.rec .d .ir.sola .pt{display:none}
/* Abajo: qué fichas son (dueño, 18/11/2026). Cada nombre abre su ficha en el tablero. */
.rec .f{grid-column:2;font-size:13.5px;line-height:1.6;color:var(--text2)}
.rec .f a{color:var(--text);font-weight:600;text-decoration:none;border-bottom:1px solid var(--border)}
.rec .f a:hover{border-bottom-color:var(--text)}
.rec.hecho .f{display:none}
.rec .c{font-size:11.5px;font-weight:800;letter-spacing:.05em;text-transform:uppercase;white-space:nowrap;padding:3px 9px;border-radius:999px;background:var(--card-alt);color:var(--text2)}
.rec.urge .c{background:var(--amb-soft);color:var(--amb)}
.rec.hecho .t{font-weight:600;color:var(--text3);text-decoration:line-through}
.rec.hecho .c{background:var(--gr-soft);color:var(--gr)}
.rec-sep{margin-top:10px;padding:14px 0 2px;border-top:1px solid var(--border);font-size:11.5px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:var(--text3)}
.rec-sep+.rec{border-top:0}
/* Los pendientes van por grupo (Turnos, Taller y plazo, Plata y contratos, Fin de mes): un rótulo chico y nada más */
.rec-grupo{padding:16px 0 0;font-size:11.5px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:var(--text3)}
.rec-grupo:first-child{padding-top:4px}
.rec-grupo+.rec{border-top:0;padding-top:8px}
@media(max-width:520px){.rec{grid-template-columns:30px minmax(0,1fr)}.rec .c{grid-column:2;justify-self:start}}
.caja{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:22px 22px 20px;margin-bottom:18px}
.caja h2{font-family:'Fraunces',serif;font-size:21px;font-weight:600;margin-bottom:4px}
.caja .sub{color:var(--text2);font-size:13.5px;margin-bottom:16px;line-height:1.55}
.acc{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-top:16px}
.btn{font-family:inherit;font-size:13.5px;font-weight:700;padding:10px 16px;border-radius:8px;border:1px solid var(--border);background:var(--card);color:var(--text);cursor:pointer}
.btn.pri{background:var(--dk);border-color:var(--dk);color:var(--cr)}
.btn:disabled{opacity:.45;cursor:not-allowed}
.rg-filtros{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:10px}
.rg-filtros select,.rg-filtros input{font-family:inherit;font-size:14px;padding:9px 11px;border:1px solid var(--border);border-radius:8px;background:var(--card);color:var(--text);min-width:0}
.rg-filtros input{flex:1 1 200px}
.rg-cuenta{font-size:12.5px;color:var(--text3);margin-bottom:6px}
.rg-dia{margin-top:14px;padding:6px 0;font-size:12px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--text2);border-bottom:1px solid var(--border)}
.rg-f{display:grid;grid-template-columns:52px 150px minmax(0,1fr);gap:10px;padding:7px 0;border-bottom:1px solid var(--border-soft);font-size:13.5px;line-height:1.4}
.rg-f .h{font-variant-numeric:tabular-nums;color:var(--text2);font-weight:600}
.rg-f .q{font-weight:600;overflow-wrap:anywhere}
.rg-f .o{color:var(--text3);font-size:12.5px}
.rg-vacio{padding:14px 0;color:var(--text2);font-size:13.5px}
@media(max-width:560px){.rg-f{grid-template-columns:46px minmax(0,1fr)}.rg-f .q{grid-column:2}.rg-f .d{grid-column:2}}
.msg{font-size:13.5px;font-weight:600}.msg.ok{color:var(--gr)}
.ci-estado{font-size:14px;font-weight:600;margin-bottom:12px}
/* El color dice una sola cosa (8/12/2026): ámbar, ese cierre ya se puede imprimir y todavía no se imprimió; verde, ya se mandó a imprimir. */
.ci-estado.si{color:var(--gr)}
.ci-estado.falta{color:var(--amb)}
/* El cierre impreso de un mes, para la carpeta física (dueño, 8/12/2026): se elige el mes y dice qué le falta. */
/* El botón de la caja: todo el ancho en la columna angosta, 320 px donde sobra lugar. */
#cajaCierre .acc .btn{min-width:min(100%,320px);min-height:44px}
.ci-mes{display:flex;align-items:center;gap:10px;margin-bottom:12px;font-size:14px;font-weight:700}
.ci-mes select{flex:1;min-width:0;min-height:44px;padding:9px 10px;font:inherit;font-weight:600;color:var(--text);background:var(--card);border:1px solid var(--border);border-radius:8px}
.ci-faltan{list-style:none;margin:-4px 0 4px;padding:0;max-height:238px;overflow:auto;font-size:13.5px;line-height:1.5;color:var(--text2)}
.ci-faltan li{padding:5px 0;border-bottom:1px solid var(--border-soft)}
.ci-faltan a{color:var(--text);font-weight:600;text-decoration:none;border-bottom:1px solid var(--border)}
.ci-faltan a:hover{border-bottom-color:var(--text)}
/* Respaldo: copias de las últimas 24 horas (dueño, 19/11/2026). Una por hora en que algo cambió; desde acá se vuelve a una. */
.co-estado{font-size:14px;font-weight:600;margin-bottom:6px;line-height:1.45}
.co-estado.mal{color:var(--red)}
.co-estado.ok{color:var(--gr)}
[hidden]{display:none!important} /* .acc es flex: sin esto, lo que se esconde con "hidden" se seguía viendo */
.co-estado+.acc{margin-top:12px}
#coLista{margin-top:14px}
.co{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:3px 12px;align-items:center;padding:10px 0;border-top:1px solid var(--border-soft)}
.co .t{font-size:14.5px;font-weight:700;font-variant-numeric:tabular-nums}
.co .t small{display:block;margin-bottom:1px;font-size:11.5px;font-weight:800;letter-spacing:.05em;text-transform:uppercase;color:var(--text2)}
.co .d{grid-column:1 / -1;grid-row:2;font-size:12.5px;line-height:1.45;color:var(--text2)}
.co .btn{grid-column:2;grid-row:1;padding:6px 13px;font-size:13px}
.co-conf{margin-top:8px;padding-top:14px;border-top:1px solid var(--border)}
.co-conf .t{font-family:'Fraunces',serif;font-size:17px;font-weight:600;line-height:1.3;margin-bottom:8px}
.co-conf ul{margin:0 0 12px;padding-left:18px;font-size:13.5px;line-height:1.5;color:var(--text2)}
.co-conf li{margin-bottom:5px}
.co-conf li b{color:var(--text)}
.co-conf label{display:block;font-size:13.5px;font-weight:600}
.co-conf input{display:block;width:100%;margin-top:6px;font-family:inherit;font-size:15px;font-weight:700;letter-spacing:.08em;padding:9px 11px;border:1px solid var(--border);border-radius:8px;background:var(--card);color:var(--text)}
.co-conf input:focus{outline:2px solid var(--gd);outline-offset:1px}
.co-conf .msg{display:block;margin-top:10px}
.msg.mal{color:var(--red)}
.btn.peligro{background:var(--red);border-color:var(--red);color:#fff}
/* La copia afuera (dueño, 12/12/2026): todos los días, a GitHub, cerrada con la contraseña que se pone acá.
   El color dice una sola cosa: ámbar, falta la contraseña (pide una acción); rojo, no sale o está atrasada. */
.af{margin-top:20px;padding-top:16px;border-top:1px solid var(--border)}
.af h3{font-family:'Fraunces',serif;font-size:17px;font-weight:600;line-height:1.3;margin-bottom:4px}
.af .sub{margin-bottom:12px}
.co-estado.amb{color:var(--amb)}
.af-det{font-size:12.5px;line-height:1.45;color:var(--text2)}
.af-det:empty{display:none}
.af-form{margin-top:14px}
.af-form label{display:block;font-size:13.5px;font-weight:600;margin-top:12px}
.af-form label:first-child{margin-top:0}
.af-form input[type=password]{display:block;width:100%;min-height:44px;margin-top:6px;font-family:inherit;font-size:15px;padding:9px 11px;border:1px solid var(--border);border-radius:8px;background:var(--card);color:var(--text)}
.af-form input[type=password]:focus{outline:2px solid var(--gd);outline-offset:1px}
.af-ayuda{margin-top:10px;font-size:12.5px;line-height:1.5;color:var(--text2)}
.af-form label.af-papel{display:flex;align-items:center;gap:10px;margin-top:14px;cursor:pointer}
.af-papel input{width:24px;height:24px;flex:0 0 auto;margin:0;accent-color:var(--gr);cursor:pointer}
.af-form .msg{display:block;margin-top:10px}
.af-form .msg:empty{display:none}
/* Con el dedo: el renglón del tilde entero se toca, y los botones miden lo mismo que los del respaldo (40) pero se tocan en 44. */
@media(max-width:1099px),(pointer:coarse){
  .af-form label.af-papel{min-height:44px;margin-top:8px}
  #afuera .acc .btn{position:relative}
  #afuera .acc .btn::after{content:"";position:absolute;left:-1px;right:-1px;top:-3px;bottom:-3px} /* se mide desde adentro del borde: 1 + 2 px */
}
a,button,.toggle{-webkit-tap-highlight-color:transparent;touch-action:manipulation}
a:focus-visible,.toggle:focus-visible{outline:2px solid var(--gd);outline-offset:2px}
@media(max-width:520px) and (pointer:coarse){.rec{grid-template-columns:38px minmax(0,1fr)}}
@media(min-width:521px) and (pointer:coarse){.rec{grid-template-columns:38px minmax(0,1fr) auto}}
@media(max-width:1099px),(pointer:coarse){
  .co .btn{padding:10px 15px}
  .rec input{width:32px;height:32px} /* el tilde "Hecho", para el dedo (auditoría de tablet, 18/11/2026) */
  .toggle{width:54px;height:30px}
  .toggle::after{top:3px}
  .logout-link{width:44px;height:44px;opacity:.7}
  .logout-link svg{width:16px;height:16px}
  /* Desde el 17/12/2026 lo que se toca mide 44, como en el tablero, y los campos del registro y del mes no hacen zoom
     solos en el iPad (con menos de 16 px lo hace al tocarlos). La computadora con mouse no cambia. */
  .toggle::before{content:'';position:absolute;left:50%;top:50%;width:max(100%,44px);height:44px;transform:translate(-50%,-50%)} /* claro/oscuro: mide 30 de alto y se toca en 44 */
  .h-tabs a{min-height:44px;display:flex;align-items:center}
  #bsLinea{min-height:44px;position:relative} /* quién está trabajando (lo dibuja el menú común: acá solo se le da el alto del dedo) */
  #bsLinea::after{content:'';position:absolute;top:0;bottom:0;right:-7px;width:max(100%,44px)} /* y el ancho: el círculo mide 26 o 32 y se toca en 44, sin correrse; a la derecha crece hasta 7, y el interruptor está a 8 */
  .rg-filtros select,.rg-filtros input,.ci-mes select{font-size:16px;min-height:44px}
  #rgMas{min-height:44px}
  .co .btn{position:relative}
  .co .btn::after{content:"";position:absolute;left:-1px;right:-1px;top:-3px;bottom:-3px} /* mide 40 y se toca en 44, como los de la copia afuera */
}
@media(max-width:1099px){
  .header{padding:12px max(14px,env(safe-area-inset-right)) 12px max(14px,env(safe-area-inset-left))}
  .header .h-right>span{display:none}
  .h-tabs{padding:0 8px;scrollbar-width:none}
  .h-tabs::-webkit-scrollbar{display:none}
  .h-tabs a{padding:12px 12px}
  .wrap{padding:12px 12px 60px}
}
/* === INGRESOS DEL MES (dueño, 9/12/2026): un renglón por cobro, ordenado por día, con aire entre los días. ===
   El color dice una sola cosa: ámbar, pide una acción (falta anotar, falta cómo se pagó, cambió); verde, anotado.
   La caja va en la columna de los recordatorios, debajo (dueño, mismo día, al verla a todo el ancho: "¿por qué no
   pusiste los ingresos en ese sector?"). Su ancho ya no es el de la pantalla, es el de esa columna: por eso los
   renglones no miran la pantalla sino el lugar que tienen. La página lo mide (inAncho) y hay tres formas:
   · planilla (sin clase): cinco columnas en un renglón. Es la de una computadora y la de una tablet parada.
   · "media": dos renglones fijos por cobro (nombre y monto; qué es y cómo se pagó). Tablet acostada, ventana chica.
   · "angosta": cada cobro es una tarjeta. El celular.
   Cada renglón es su propia grilla: para que los montos y los tildes queden encolumnados de un renglón al otro,
   ninguna columna se mide por lo que tiene adentro (nada de "auto" en la planilla ni en la media). */
.in-cab{display:flex;flex-wrap:wrap;align-items:center;gap:4px 16px}
.in-cab h2{flex:1 1 auto;margin-bottom:0}
.in-cab .in-nav{order:1}
.in-cab .sub{order:2;flex:1 0 100%;margin-bottom:0;max-width:640px}
.in-nav{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.in-nav .btn{min-height:44px}
.in-nav .fl{min-width:44px;padding:10px 0;font-size:17px;line-height:1}
.in-mes{min-width:164px;text-align:center;font-family:'Fraunces',serif;font-size:18px;font-weight:600}
.in-res{display:flex;gap:8px 28px;flex-wrap:wrap;align-items:baseline;margin-top:18px;padding:14px 16px;border-radius:var(--radius-sm);background:var(--card-alt)}
.in-res .tot{font-size:14px;color:var(--text2)}
.in-res .tot b{font-family:'Fraunces',serif;font-size:19px;font-weight:600;color:var(--text);font-variant-numeric:tabular-nums;margin-left:3px}
.in-res .est{font-size:13.5px;font-weight:700}
.in-res .est.si{color:var(--gr)}
.in-res .est.falta{color:var(--amb)}
.in-dia{margin-top:26px;padding:6px 0;font-size:12px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--text2);border-bottom:1px solid var(--border)}
.in-f{display:grid;grid-template-columns:minmax(0,1.4fr) minmax(0,1.2fr) 104px minmax(0,1fr) 150px;gap:2px 14px;align-items:baseline;padding:13px 0;border-bottom:1px solid var(--border-soft);font-size:14px;line-height:1.4}
.in-f .c a{color:var(--text);font-weight:700;text-decoration:none;overflow-wrap:anywhere}
.in-f .c a:hover{text-decoration:underline}
.in-f .c span{display:block;font-size:12.5px;color:var(--text3)}
.in-f .t{color:var(--text2)}
.in-f .m{justify-self:end;text-align:right;font-weight:700;font-variant-numeric:tabular-nums;white-space:nowrap} /* contra el borde derecho de su columna: un monto más largo que la columna crece hacia la izquierda y sigue terminando donde los demás */
.in-f .m small{display:block;font-size:12.5px;font-weight:500;color:var(--text3)} /* los pesos de un cobro en dólares: la cuenta, debajo de lo que entró */
.in-f .k{color:var(--text2)}
.in-f .falta,.in-f .d.cambio{color:var(--amb);font-weight:600}
.in-f .a{display:flex;align-items:center;gap:9px;font-size:13.5px;font-weight:600;color:var(--text2);cursor:pointer;align-self:center}
.in-f .a input{width:24px;height:24px;flex:0 0 auto;accent-color:var(--gr);cursor:pointer}
.in-f.an .a{color:var(--gr)}
.in-f .a small{display:block;font-size:12px;font-weight:500;color:var(--text3)}
.in-f .d{grid-column:1/-1;font-size:12.5px;color:var(--text3)}
.in-vacio{padding:22px 0 6px;color:var(--text2);font-size:14px}
.in-ab h3{margin-top:34px;font-family:'Fraunces',serif;font-size:17px;font-weight:600;line-height:1.3}
.in-ab h3 span{font-family:'Manrope',sans-serif;font-size:12.5px;font-weight:600;color:var(--text3);margin-left:4px}
.in-ab .sub{margin:4px 0 0}
.in-t{display:grid;grid-template-columns:minmax(0,1.6fr) repeat(3,minmax(0,1fr));gap:2px 14px;align-items:baseline;padding:11px 0;border-bottom:1px solid var(--border-soft);font-size:14px;line-height:1.4}
.in-t.cab{padding:10px 0 6px;border-bottom:1px solid var(--border);font-size:11.5px;font-weight:800;letter-spacing:.05em;text-transform:uppercase;color:var(--text3)}
.in-t .n{text-align:right;font-variant-numeric:tabular-nums;font-weight:600}
.in-t.cab .n{font-weight:800}
.in-t .c a{color:var(--text);font-weight:700;text-decoration:none;overflow-wrap:anywhere}
.in-t .c a:hover{text-decoration:underline}
.in-t .c span{display:block;font-size:12.5px;color:var(--text3)}
.in-t .ok{color:var(--gr)}
.in-t i{display:none;font-style:normal}
.in-av{margin-top:26px;padding:12px 14px;border-radius:var(--radius-sm);background:var(--amb-soft);color:var(--amb);font-size:13.5px;line-height:1.55}
.in-av b{font-weight:800}
.in-av ul{list-style:none;margin-top:6px}
.in-av li{padding:5px 0;display:flex;gap:6px 12px;flex-wrap:wrap;align-items:center}
.in-av a{color:inherit;font-weight:700}
.in-av .btn{padding:7px 12px;font-size:12.5px;color:var(--text)}
/* Media: el nombre con su N° al lado y el monto; debajo, qué es y, bajo el monto, cómo se pagó. El tilde, al costado. */
.media .in-f{grid-template-columns:minmax(0,1fr) 132px 150px}
.media .in-f .c{grid-column:1;grid-row:1;display:flex;flex-wrap:wrap;align-items:baseline;gap:0 8px}
.media .in-f .c span{white-space:nowrap}
.media .in-f .m{grid-column:2;grid-row:1}
.media .in-f .t{grid-column:1;grid-row:2}
.media .in-f .k{grid-column:2;grid-row:2;text-align:right}
.media .in-f .a{grid-column:3;grid-row:1/span 2}
/* Angosta: cada cobro es una tarjeta. Nombre y monto; qué es; cómo se pagó; el tilde. Los renglones de detalle van
   debajo, uno por línea. El mes y Exportar bajan debajo del texto. */
.angosta .in-cab .sub{order:1}
.angosta .in-cab .in-nav{order:2;flex:1 1 100%;margin-top:12px}
.angosta .in-mes{min-width:0;flex:1 1 auto}
.angosta .in-f{grid-template-columns:minmax(0,1fr) auto;gap:4px 14px;padding:14px 0}
.angosta .in-f .t{grid-column:1/-1;grid-row:2}
.angosta .in-f .k{grid-column:1/-1;grid-row:3}
.angosta .in-f .a{grid-column:1/-1;grid-row:4;min-height:44px}
.angosta .in-t{grid-template-columns:minmax(0,1fr) auto}
.angosta .in-t.cab{display:none}
.angosta .in-t .c{grid-column:1/-1}
.angosta .in-t .n{grid-column:1/-1;display:flex;justify-content:space-between;gap:12px;font-weight:600}
.angosta .in-t i{display:inline;color:var(--text3);font-weight:500}
@media(max-width:1099px),(pointer:coarse){
  .in-f .a input{width:32px;height:32px}
  .in-av .btn{min-height:44px;padding:10px 14px}
}
/* === EL CONTRATO, ABIERTO ACÁ MISMO (dueño, 10/12/2026: "desde Control, si doy click en el nombre debería abrir la ficha
   ahí mismo, no llevarme a Relación") ===
   Encima de Control va la ventana del contrato: es la de Relación-Contrato, adentro de un marco. Acá se ponen el fondo
   oscuro, el borde y la sombra, iguales a los de esa ventana en su página (660 px de ancho), y el alto que ella avisa. */
.cto-bg{position:fixed;inset:0;z-index:950;background:rgba(10,9,7,.55);display:flex;align-items:center;justify-content:center;padding:16px}
.cto-bg[hidden]{display:none}
.cto-caja{position:relative;width:100%;max-width:660px;height:calc(100vh - 32px);height:calc(100dvh - 32px);max-height:calc(100vh - 32px);max-height:calc(100dvh - 32px);background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow-lg);overflow:hidden;visibility:hidden}
.cto-caja.lista{visibility:visible}
.cto-caja.foto{position:fixed;inset:0;max-width:none;width:auto;height:auto!important;max-height:none;border:0;border-radius:0;background:transparent;box-shadow:none} /* una foto del contrato, abierta en grande: el marco ocupa toda la pantalla */
.cto-caja iframe{position:absolute;inset:0;width:100%;height:100%;border:0;background:transparent;display:block}
.cto-esp{font-size:14px;font-weight:600;color:#fff;position:absolute}
.cto-bg.lista .cto-esp{display:none}
.cto-aviso{position:fixed;left:50%;bottom:24px;transform:translateX(-50%);z-index:960;max-width:min(520px,calc(100vw - 32px));background:var(--text);color:var(--bg);font-size:14px;font-weight:600;line-height:1.4;padding:12px 16px;border-radius:var(--radius-sm);box-shadow:var(--shadow-lg)}
.cto-aviso[hidden]{display:none}
@media(max-width:700px){.cto-bg{padding:0}.cto-caja{max-width:none;height:100vh!important;height:100dvh!important;max-height:none;border:0;border-radius:0}}
</style>
</head>
<body>

<div class="header">
  <div style="display:flex;align-items:center;gap:12px">
    <img src="../logo/logo_isotipo.png" alt="BlackStones" style="height:36px;width:auto">
    <div><h1>BlackStones</h1><span>Control</span></div>
  </div>
  <div class="h-right">
    <?= auth_quien_html() ?>
    <div class="toggle" onclick="toggleTheme()" title="Modo claro / oscuro"></div>
    <a href="/calculadora/logout.php" class="logout-link" title="Cerrar sesión" aria-label="Cerrar sesión">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
    </a>
  </div>
</div>
<?= auth_nav_html('reportes') ?>
<div class="gold-line"></div>

<div class="wrap">
  <div class="ctl">
    <div class="ctl-izq">
    <div class="caja" id="cajaRec">
      <h2>Recordatorios</h2>
      <p class="sub">Lo que hay que hacer hoy para que no se pase. Aparecen solos y se van cuando se hacen.</p>
      <div id="recLista"><div class="rec-vacio">Cargando…</div></div>
    </div>
    <div class="caja" id="cajaIng" hidden>
      <div class="in-cab">
        <h2>Ingresos del mes</h2>
        <p class="sub">Cada seña y cada pago que entró en el mes, <b>sin importar de cuándo es el contrato</b>. No se cargan acá: salen de Relación-Contrato. Acá se controla que cada uno quede <b>anotado</b> en la planilla.</p>
        <div class="in-nav">
          <button class="btn fl" type="button" id="inAnt" aria-label="Mes anterior">‹</button>
          <div class="in-mes" id="inMes" aria-live="polite"></div>
          <button class="btn fl" type="button" id="inSig" aria-label="Mes siguiente">›</button>
          <button class="btn" type="button" id="inExp">Exportar</button>
        </div>
      </div>
      <div class="in-res" id="inRes"></div>
      <div id="inLista"><div class="in-vacio">Cargando…</div></div>
      <div class="in-ab" id="inAbajo"></div>
    </div>
    </div>
    <div class="ctl-der">
    <div class="caja" id="cajaCierre">
      <h2>Para la carpeta física</h2>
      <p class="sub">El cierre de un mes se imprime cuando todos los contratos de ese mes están <b>pagados y archivados</b>: una hoja por cliente, con sus planos y sus fotos.</p>
      <label class="ci-mes" id="ciMesL"><span>Mes</span><select id="ciMes"></select></label>
      <div id="ciImpEstado" class="ci-estado">Cargando…</div>
      <ul id="ciFaltan" class="ci-faltan" hidden></ul>
      <div class="acc" id="ciImpAcc"><button class="btn pri" type="button" id="ciImprimir" disabled>Imprimir</button><span class="msg" id="ciImpMsg"></span></div>
    </div>
    <div class="caja" id="cajaCopias">
      <h2>Respaldo</h2>
      <p class="sub">El sistema guarda solo una copia de los datos por cada hora en que algo cambió, y va pisando la más vieja. Siempre se puede volver, como mínimo, <b>24 horas atrás</b>. Solo administradores.</p>
      <div id="coEstado" class="co-estado">Cargando…</div>
      <div class="acc" id="coAbrirAcc" hidden><button class="btn" type="button" id="coAbrir" aria-expanded="false" aria-controls="coLista">Usar un respaldo</button></div>
      <div id="coLista" hidden></div>
      <div class="acc" id="coMasAcc" hidden><button class="btn" type="button" id="coMas"></button></div>
      <div id="coConf" hidden></div>
      <div id="afuera" class="af" hidden>
        <h3>Copia afuera</h3>
        <p class="sub">Todos los días, GitHub se lleva una copia de todo (datos, fotos, planos y PDF) fuera de este servidor, cerrada con contraseña. Sirve si un día se pierde el servidor entero.</p>
        <div id="afEstado" class="co-estado"></div>
        <div id="afDet" class="af-det"></div>
        <div class="acc" id="afAbrirAcc"><button class="btn" type="button" id="afAbrir" aria-expanded="false" aria-controls="afForm"></button></div>
        <div id="afForm" class="af-form" hidden>
          <label for="afP1">Contraseña</label><input type="password" id="afP1" autocomplete="new-password" autocapitalize="off" spellcheck="false" maxlength="128" aria-describedby="afAyuda">
          <label for="afP2">Repetila</label><input type="password" id="afP2" autocomplete="new-password" autocapitalize="off" spellcheck="false" maxlength="128">
          <p class="af-ayuda" id="afAyuda">Por lo menos 12 letras, números o espacios, sin tildes ni ñ: una frase de cuatro o cinco palabras sirve. Sin ella las copias no se abren, y no hay forma de recuperarla.</p>
          <p class="af-ayuda" id="afCambio" hidden>Las copias que ya están en GitHub siguen con la contraseña anterior: guardá también ese papel.</p>
          <label class="af-papel"><input type="checkbox" id="afPapel"><span>La anoté en papel y la guardé</span></label>
          <div class="acc"><button class="btn" type="button" id="afNo">Cancelar</button><button class="btn pri" type="button" id="afSi" disabled>Guardar la contraseña</button></div>
          <span class="msg" id="afMsg" role="status"></span>
        </div>
      </div>
    </div>
    </div>
  </div>

  <div class="caja" id="cajaReg">
    <h2>Registro de acciones</h2>
    <p class="sub">Lo que se hizo hoy, quién y a qué hora. Se actualiza solo. Se anota cada cambio que se guarda en el sistema; mirar una pantalla no deja registro.</p>
    <div class="rg-filtros">
      <input type="date" id="rgDia" aria-label="Día">
      <select id="rgUsuario" aria-label="Usuario"><option value="">Todos los usuarios</option></select>
      <input type="search" id="rgQ" placeholder="Buscar: una obra, una acción…" autocomplete="off">
    </div>
    <div class="rg-cuenta" id="rgCuenta"></div>
    <div class="rg-tabla" id="rgTabla"></div>
    <div class="acc"><button class="btn" type="button" id="rgMas" hidden>Ver más</button></div>
  </div>
</div>

<div class="cto-bg" id="ctoBg" hidden><span class="cto-esp" id="ctoEsp">Abriendo el contrato…</span><div class="cto-caja" id="ctoCaja"></div></div>
<div class="cto-aviso" id="ctoAviso" role="status" hidden></div>
<script>
const $=id=>document.getElementById(id);
// ---------- El cierre de un mes, para la carpeta física (dueño, 8/12/2026) ----------
// El cierre de un mes se imprime, una hoja por cliente/obra, cuando todos los contratos de ese mes están pagados y
// archivados ("un mes debería poder imprimirse el cierre, para guardado de carpeta física, cuando todo ese mes esté
// pagado y archivado"). Qué le falta a cada mes lo dice el servidor (cierre-mes.php), que además es el que no deja
// imprimir un mes incompleto.
// Hasta el 10/12/2026 esta caja tenía arriba otra parte, "Cierre del mes", que bajaba todo en un archivo. El dueño la
// sacó de la pantalla: "queda redundante y desaturamos Control". El servidor todavía sabe armar ese archivo
// (cierre-mes.php?bajar=1) y no se le tocó nada; acá no hay botón que lo pida.
const API_CIERRE='/calculadora/api/cierre-mes.php';
const ddmm=iso=>iso.slice(8,10)+'/'+iso.slice(5,7)+'/'+iso.slice(0,4);
let ciHecho=null;  // cuándo se mandó a imprimir cada mes, según la última consulta
let ciMeses=[],ciMesSel=null,ciHoy='';
async function cargarCierre(){
  try{
    const r=await fetch(API_CIERRE,{credentials:'same-origin'}),j=await r.json();
    if(!j||!j.ok)throw new Error((j&&j.error)||'No se pudo consultar');
    ciMeses=Array.isArray(j.meses)?j.meses:[];ciHoy=j.hoy;
    ciHecho=ciMeses.map(m=>m.id+'='+m.impreso).join(',');
    // Sin contratos no hay mes que cerrar: se dice, y no se muestran ni el selector ni el botón.
    $('ciMesL').hidden=$('ciImpAcc').hidden=!ciMeses.length;
    if(!ciMeses.length){$('ciImpEstado').className='ci-estado';$('ciImpEstado').textContent='Todavía no hay ningún mes con contratos.';$('ciFaltan').hidden=true;return;}
    // Los meses con contratos. Se propone el más viejo que ya está completo y sin imprimir; si no hay ninguno, el
    // mes pasado (el último día del mes, ese mes). Lo que la persona eligió no se le cambia.
    if(!ciMeses.some(m=>m.id===ciMesSel)){
      const listos=ciMeses.filter(m=>m.listos===m.contratos&&!m.impreso);
      ciMesSel=listos.length?listos[listos.length-1].id:(ciMeses.some(m=>m.id===j.mes_id)?j.mes_id:ciMeses[0].id);
    }
    const sel=$('ciMes');sel.textContent='';
    ciMeses.forEach(m=>{const o=document.createElement('option'),f=m.contratos-m.listos;o.value=m.id;
      o.textContent=m.txt.charAt(0).toUpperCase()+m.txt.slice(1)+' · '+(f?(f===1?'falta 1':'faltan '+f)+' de '+m.contratos:m.impreso?'impreso':'completo, sin imprimir');sel.appendChild(o);});
    sel.value=ciMesSel;pintarMes();
  }catch(e){$('ciImpEstado').className='ci-estado';$('ciImpEstado').textContent=e.message;}
}
// El mes elegido: si está completo, se puede imprimir; si no, cuáles faltan y por qué (cada uno abre su contrato).
function pintarMes(){
  const m=ciMeses.find(x=>x.id===ciMesSel);if(!m)return;
  const f=m.contratos-m.listos,cuando=m.impreso?(m.impreso.slice(0,10)===ciHoy?'hoy':'el '+ddmm(m.impreso))+' a las '+m.impreso.slice(11,16):'';
  $('ciImpEstado').className='ci-estado'+(f?'':m.impreso?' si':' falta');
  $('ciImpEstado').textContent=f?'A '+m.txt+' le '+(f===1?'falta 1 contrato':'faltan '+f+' contratos')+' de '+m.contratos+' para poder imprimirse'+(cuando?' (se había mandado a imprimir '+cuando+')':'')+':'
    :m.impreso?'El cierre de '+m.txt+' se mandó a imprimir '+cuando+'. Se puede volver a imprimir.'
    :'El cierre de '+m.txt+' ya se puede imprimir: '+(m.contratos===1?'su único contrato está pagado y archivado.':'sus '+m.contratos+' contratos están pagados y archivados.');
  const ul=$('ciFaltan');ul.textContent='';ul.hidden=!f;
  m.faltan.forEach(x=>{const li=document.createElement('li'),a=document.createElement('a');
    a.href='/presupuestos/relacion-contrato.php?contrato='+encodeURIComponent(x.id);a.textContent=(x.nombre||'Sin nombre')+(x.nro?' ('+x.nro+')':'');
    li.appendChild(a);li.appendChild(document.createTextNode(' · '+x.que));ul.appendChild(li);});
  $('ciImprimir').disabled=!!f;
  $('ciImprimir').textContent='Imprimir el cierre de '+m.txt;
}
$('ciMes').addEventListener('change',()=>{ciMesSel=$('ciMes').value;$('ciImpMsg').textContent='';pintarMes();});
// Cuando las hojas se mandan a imprimir, el renglón pasa a decirlo: se vuelve a consultar hasta que cambia.
let ciEspera=null;
function ciSeguir(){
  const antes=ciHecho;let n=0;
  clearInterval(ciEspera);
  ciEspera=setInterval(async()=>{
    n++;await cargarCierre();
    if(n===3)$('ciImpMsg').textContent='';
    if(ciHecho!==antes||n>=36){clearInterval(ciEspera);$('ciImpMsg').textContent='';}
  },5000);
}
// Imprimir abre las hojas en otra pestaña, que es la que le habla a la impresora; esta pantalla queda donde está.
// Van siempre con los planos y las fotos (dueño: "en la hoja por cliente no olvides los planos o imágenes adjuntas").
$('ciImprimir').addEventListener('click',()=>{
  if(!ciMesSel)return;
  window.open(API_CIERRE+'?imprimir='+encodeURIComponent(ciMesSel)+'&planos=1&entregas=1&bachas=1','_blank','noopener');
  $('ciImpMsg').className='msg ok';$('ciImpMsg').textContent='Las hojas se abrieron en otra pestaña.';
  setTimeout(cargarCierre,2500);ciSeguir();
});
// Al volver de la otra pestaña, el renglón ya dice lo que se hizo.
document.addEventListener('visibilitychange',()=>{if(!document.hidden)cargarCierre();});
cargarCierre();

// ---------- Respaldo: copias de las últimas 24 horas (dueño, 19/11/2026) ----------
// Las copias se toman solas (calculadora/api/_copias.php). Acá se ven y se vuelve a una.
// Regresar pide dos confirmaciones (dueño, 20/11/2026): el botón y escribir USAR RESPALDO en mayúsculas.
// La frase la manda el servidor (j.confirma) y es el servidor el que la exige.
const API_COPIAS='/calculadora/api/copias.php',escC=s=>String(s==null?'':s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const DIAS_C=['dom','lun','mar','mié','jue','vie','sáb'];
let coDatos=null,coAbierta=false,coTodas=false,coYendo=false;
// "hoy 16:02", "ayer 17:03", "mar 17/11 17:03": el día sale de la hora del servidor, que es la de Argentina.
function coCuando(at,ahora){
  const d=at.slice(0,10),h=at.slice(11,16),p=d.split('-').map(Number),hoy=ahora.slice(0,10),q=hoy.split('-').map(Number);
  const dif=Math.round((Date.UTC(q[0],q[1]-1,q[2])-Date.UTC(p[0],p[1]-1,p[2]))/86400000);
  return (dif===0?'hoy':dif===1?'ayer':DIAS_C[new Date(Date.UTC(p[0],p[1]-1,p[2])).getUTCDay()]+' '+d.slice(8,10)+'/'+d.slice(5,7))+' '+h;
}
const coNum=n=>String(n).replace(/\B(?=(\d{3})+(?!\d))/g,'.');
const coUn=(n,una,varias)=>coNum(n)+' '+(n===1?una:varias);
const coDespues=c=>c.acciones?coUn(c.acciones,'acción','acciones')+' de '+coUn(c.personas,'persona','personas'):'';
function coPintar(){
  const j=coDatos,l=j.copias;
  const est=$('coEstado');est.className='co-estado';
  if(!j.puede){est.className='co-estado mal';est.textContent='Este servidor no puede armar respaldos. Hay que avisar para que se revise.';}
  else if(!l.length){est.textContent='Todavía no hay respaldos. El primero se toma solo con el próximo movimiento.';}
  else{
    const horas=l.filter(c=>c.tipo==='hora'),ult=horas[0]||l[0],vieja=horas[horas.length-1]||ult;
    const fallo=j.fallo&&j.fallo>ult.at;
    if(fallo){est.className='co-estado mal';est.textContent='El último respaldo no se pudo guardar ('+coCuando(j.fallo,j.ahora)+'). Hay que avisar para que se revise.';}
    else est.textContent='Último respaldo: '+coCuando(ult.at,j.ahora)+'.'+(horas.length>1?' Hay '+horas.length+' guardados; el más viejo es de '+coCuando(vieja.at,j.ahora)+'.':'');
  }
  const ver=coTodas?l:l.slice(0,5);
  $('coLista').innerHTML=ver.map(c=>{
    const antes=c.tipo==='antes',d=coDespues(c);
    return '<div class="co"><div class="t">'+(antes?'<small>Antes de usar el respaldo</small> ':'')+escC(coCuando(c.at,j.ahora))+'</div>'
      +'<div class="d">'+(antes?'Para deshacerlo: así estaba todo justo antes':(d?'Después: '+escC(d):'Sin cambios después'))+'</div>'
      +'<button class="btn" type="button" data-volver="'+escC(c.id)+'">Usar</button></div>';
  }).join('');
  const conf=!$('coConf').hidden;
  $('coAbrirAcc').hidden=!l.length||!j.puede||conf;
  $('coAbrir').textContent=coAbierta?'Ocultar los respaldos':'Usar un respaldo';
  $('coAbrir').setAttribute('aria-expanded',coAbierta?'true':'false');
  $('coLista').hidden=!coAbierta||conf;
  $('coMasAcc').hidden=!coAbierta||conf||l.length<=5;
  $('coMas').textContent=coTodas?'Ver menos':'Ver los '+l.length;
  afPintar();
}
// ---------- La copia afuera (dueño, 12/12/2026): todos los días, a GitHub, cerrada con contraseña ----------
// La contraseña se pone acá y nunca vuelve del servidor: el servidor solo dice si hay. Cómo anda: api/_afuera.php.
let afAbierto=false,afAviso=null;
function afPintar(){
  const a=coDatos&&coDatos.afuera;
  if(!a){$('afuera').hidden=true;return;}
  $('afuera').hidden=false;
  const est=$('afEstado'),det=$('afDet'),u=a.ultima;
  let cl='',txt='',d='';
  if(!a.puede){cl='mal';txt='Este servidor no puede cerrar archivos con contraseña. Hay que avisar para que se revise.';}
  else if(!a.contrasena){cl='amb';txt='Falta la contraseña. Sin ella no sale ninguna copia.';}
  else if(u){
    if(a.atrasada){cl='mal';txt='La última copia afuera es de '+coCuando(u.at,a.ahora)+': hace más de un día y medio que no sale ninguna. Hay que avisar para que se revise.';}
    else txt='Última copia afuera: '+coCuando(u.at,a.ahora)+'.';
    d='En GitHub están los datos'+(u.en_github?' y '+coUn(u.en_github,'archivo','archivos')+' (fotos, planos y PDF)':'')+'.'
      +(u.faltan?' Faltan '+coUn(u.faltan,'archivo','archivos')+': siguen en la próxima vuelta.':'');
  }
  else if(a.atrasada){cl='mal';txt='Desde que se puso la contraseña no salió ninguna copia. Hay que avisar para que se revise.';}
  else txt='Contraseña puesta. La primera copia sale sola en las próximas horas.';
  if(afAviso){cl='ok';txt=afAviso;}
  est.className='co-estado'+(cl?' '+cl:'');est.textContent=txt;det.textContent=d;
  $('afAbrirAcc').hidden=!a.puede||afAbierto;
  $('afAbrir').textContent=a.contrasena?'Cambiar la contraseña':'Poner la contraseña';
  $('afAbrir').className='btn'+(a.contrasena?'':' pri');
  $('afAbrir').setAttribute('aria-expanded',afAbierto?'true':'false');
  $('afForm').hidden=!afAbierto;
  $('afCambio').hidden=!a.contrasena;
}
// Las mismas reglas que el servidor (bs_afuera_contrasena_mala), para avisar antes de mandar.
function afMala(p){
  if(p.length<12)return 'La contraseña tiene que tener por lo menos 12 letras, números o espacios.';
  if(p.length>128)return 'La contraseña es demasiado larga: hasta 128 letras.';
  if(!/^[\x20-\x7E]+$/.test(p))return 'Usá letras sin tilde ni ñ, números, espacios y signos comunes: con tildes o ñ la copia podría no abrir en otra computadora.';
  if(p.trim()!==p)return 'La contraseña no puede empezar ni terminar con un espacio.';
  if(new Set(p.replace(/ /g,'')).size<5)return 'Esa contraseña es muy fácil de adivinar. Probá con una frase de cuatro o cinco palabras.';
  return '';
}
function afListo(){$('afSi').disabled=!($('afP1').value&&$('afP2').value&&$('afPapel').checked);}
function afCerrar(){afAbierto=false;$('afP1').value='';$('afP2').value='';$('afPapel').checked=false;$('afMsg').textContent='';$('afMsg').className='msg';afListo();afPintar();}
['afP1','afP2'].forEach(id=>$(id).addEventListener('input',()=>{$('afMsg').textContent='';afListo();}));
$('afPapel').addEventListener('change',afListo);
$('afAbrir').addEventListener('click',()=>{afAviso=null;afAbierto=true;afPintar();$('afP1').focus();});
$('afNo').addEventListener('click',()=>{afCerrar();$('afAbrir').focus();});
$('afSi').addEventListener('click',async()=>{
  const p1=$('afP1').value,p2=$('afP2').value,msg=$('afMsg');
  const mal=afMala(p1)||(p1!==p2?'Las dos contraseñas no son iguales. Escribila de nuevo en los dos campos.':'');
  if(mal){msg.className='msg mal';msg.textContent=mal;return;}
  $('afSi').disabled=true;$('afNo').disabled=true;msg.className='msg';msg.textContent='Guardando…';
  try{
    const r=await fetch(API_COPIAS,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({accion:'afuera_contrasena',contrasena:p1,repetida:p2})}),j=await r.json();
    if(!j||!j.ok)throw new Error((j&&j.error)||'No se pudo guardar la contraseña. Probá de nuevo.');
    if(coDatos)coDatos.afuera=j.afuera;
    afAviso=j.misma?'Es la misma contraseña que ya estaba: no cambió nada.':(j.cambio?'Listo: quedó la contraseña nueva. La próxima copia sale con ella.':'Listo: la contraseña quedó puesta. La primera copia sale sola en las próximas horas.');
    $('afNo').disabled=false;afCerrar();$('afAbrir').focus();
    if(!j.misma)cargarRegistro();
  }catch(e){msg.className='msg mal';msg.textContent=e.message;$('afNo').disabled=false;afListo();}
});
async function cargarCopias(){
  if(coYendo||!$('coConf').hidden)return;coYendo=true;
  try{
    const r=await fetch(API_COPIAS,{credentials:'same-origin',cache:'no-store'}),j=await r.json();
    if(!j||!j.ok)throw new Error((j&&j.error)||'No se pudieron leer los respaldos');
    coDatos=j;afAviso=null;coPintar(); // el "Listo" de la contraseña queda hasta la próxima lectura
  }catch(e){$('coEstado').className='co-estado mal';$('coEstado').textContent=e.message;}
  coYendo=false;
}
$('coMas').addEventListener('click',()=>{coTodas=!coTodas;coPintar();});
$('coAbrir').addEventListener('click',()=>{coAbierta=!coAbierta;if(!coAbierta)coTodas=false;coPintar();});
// Usar un respaldo: primera confirmación, el botón "Usar"; segunda, escribir la frase en mayúsculas.
$('coLista').addEventListener('click',ev=>{
  const b=ev.target.closest('[data-volver]');if(!b||!coDatos)return;
  const c=coDatos.copias.find(x=>x.id===b.dataset.volver);if(!c)return;
  const cu=coCuando(c.at,coDatos.ahora),d=coDespues(c),FRASE=coDatos.confirma||'USAR RESPALDO';
  $('coConf').hidden=false;coPintar();
  $('coConf').innerHTML='<div class="co-conf"><div class="t">Volver a como estaba todo '+escC(cu.replace(/ (\d\d:\d\d)$/,' a las $1'))+'</div><ul>'
    +'<li>'+(d?'Se deshace lo que se hizo después: <b>'+escC(d)+'</b>. Está abajo, en el registro.':'Después de ese respaldo no se anotó ningún cambio.')+'</li>'
    +'<li>Vuelven las fichas, los contratos y los presupuestos de ese momento: '+coUn(c.fichas,'obra','obras')+' en el tablero, '+coUn(c.contratos,'contrato','contratos')+' y '+coUn(c.presupuestos,'presupuesto','presupuestos')+'.</li>'
    +'<li>Antes se guarda sola una copia de cómo está todo ahora, por si hay que deshacerlo.</li>'
    +'<li>Los usuarios, las contraseñas y el registro de acciones no cambian.</li></ul>'
    +'<label>Para confirmar, escribí <b>'+escC(FRASE)+'</b>, en mayúsculas<input type="text" id="coTxt" autocomplete="off" autocapitalize="characters" spellcheck="false" aria-describedby="coMsg"></label>'
    +'<div class="acc"><button class="btn" type="button" id="coNo">Cancelar</button><button class="btn peligro" type="button" id="coSi" disabled>Usar este respaldo</button></div><span class="msg" id="coMsg"></span></div>';
  const txt=$('coTxt'),si=$('coSi');
  txt.addEventListener('input',()=>{si.disabled=txt.value.trim()!==FRASE;});
  $('coNo').addEventListener('click',()=>{$('coConf').hidden=true;$('coConf').innerHTML='';coPintar();});
  si.addEventListener('click',async()=>{
    si.disabled=true;$('coNo').disabled=true;txt.disabled=true;$('coMsg').className='msg';$('coMsg').textContent='Volviendo… no cierres esta pantalla.';
    try{
      const r=await fetch(API_COPIAS,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({accion:'volver',id:c.id,confirmo:txt.value.trim()})}),j=await r.json();
      if(!j||!j.ok)throw new Error((j&&j.error)||'No se pudo usar el respaldo');
      $('coConf').hidden=true;$('coConf').innerHTML='';
      await cargarCopias();
      $('coEstado').className='co-estado '+(j.aviso?'mal':'ok');
      $('coEstado').textContent=j.aviso||('Listo: el sistema volvió a como estaba '+cu.replace(/ (\d\d:\d\d)$/,' a las $1')+'. Avisale al equipo que actualice la pantalla.');
      cargarRegistro();cargarRec();cargarCierre();
    }catch(e){$('coMsg').className='msg mal';$('coMsg').textContent=e.message;$('coNo').disabled=false;txt.disabled=false;si.disabled=txt.value.trim()!==FRASE;}
  });
  txt.focus();
});
cargarCopias();
setInterval(()=>{if(!document.hidden)cargarCopias();},120000);

// ---------- Recordatorios (dueño, 18/11/2026): el recordatorio se hace adentro del sistema, y sin ruido ----------
// Se calculan en el servidor leyendo el tablero; acá solo se muestran y se tilda "Hecho".
const API_CTL='/calculadora/api/control.php',escR=s=>String(s==null?'':s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
let recYendo=false;
// Un punto medio con un espacio duro antes: va pegado a lo de antes, y si el texto baja de renglón ninguno empieza con
// "·" (como en los ingresos, IN_TIPO). El detalle viene del servidor con " · " entre sus partes.
const REC_PT=' · ';
function recFila(r,listo){
  const quien=r.hecho?('Hecho'+(r.hecho.por?' por '+escR(r.hecho.por):'')+(r.hecho.at?REC_PT+escR(r.hecho.at.slice(11,16))+' hs':'')):'';
  return '<div class="rec'+(listo?' hecho':(r.falta<=1?' urge':''))+'">'
    +'<input type="checkbox" data-rec="'+escR(r.id)+'"'+(listo?' checked':'')+(r.completo&&!r.hecho?' disabled':'')+' aria-label="Hecho: '+escR(r.titulo)+'">'
    +'<div class="t">'+escR(r.titulo)+'</div><span class="c">'+(listo?'Hecho':escR(r.cuando))+'</span>'
    +'<div class="d">'+escR(r.detalle).replace(/ · /g,REC_PT)+(quien?REC_PT+quien:'')+' <span class="ir"><span class="pt">· </span><a href="'+escR(r.link)+'">'+escR(r.link_txt||'Ver →')+'</a></span></div>'
    +((r.fichas||[]).length?'<div class="f">'+escR(r.fichas_txt||'Fichas')+': '+r.fichas.map(x=>'<a href="'+escR(x.link)+'">'+escR(x.txt)+'</a>').join(REC_PT)+(r.fichas_mas?' y '+r.fichas_mas+' más':'')+'</div>':'')+'</div>';
}
// El link del recordatorio ("Ver la ruta →") va al final del detalle, después de un punto. Si con el punto no entra en
// el renglón, baja a su propio renglón y sin el punto (dueño, 14/12/2026, del barrido: "1, 2, 4"). Se mide con el punto
// puesto cada vez que se dibuja la lista, cuando cambia de ancho (se gira la tablet, se achica la ventana) y cuando
// terminan de llegar las letras. Con "sola" el link es un bloque: no puede volver a subir al renglón de arriba.
function recAjustar(){
  document.querySelectorAll('#recLista .rec .d .ir').forEach(ir=>{
    ir.classList.remove('sola');
    const a=ir.getClientRects()[0],d=ir.parentNode.getBoundingClientRect();
    if(a&&a.left-d.left<1)ir.classList.add('sola');
  });
}
let recAncho=-1;
const recMirar=()=>{const w=$('recLista').clientWidth;if(w!==recAncho){recAncho=w;recAjustar();}};
if(window.ResizeObserver)new ResizeObserver(()=>requestAnimationFrame(recMirar)).observe($('recLista'));else window.addEventListener('resize',recMirar);
if(document.fonts&&document.fonts.ready)document.fonts.ready.then(recAjustar);
async function cargarRec(){
  if(recYendo)return;recYendo=true;
  try{
    const r=await fetch(API_CTL,{credentials:'same-origin',cache:'no-store'}),j=await r.json();
    if(!j||!j.ok)throw new Error((j&&j.error)||'No se pudieron leer los recordatorios');
    const listo=x=>!!x.hecho||x.completo,pend=j.recordatorios.filter(x=>!listo(x)),hechos=j.recordatorios.filter(listo);
    // un rótulo cada vez que cambia el grupo (vienen ordenados del servidor)
    // (con un solo grupo, el rótulo sobra)
    const varios=new Set(pend.map(x=>x.grupo)).size>1;
    let g='';const porGrupo=pend.map(x=>{const cab=(varios&&x.grupo&&x.grupo!==g)?'<div class="rec-grupo">'+escR(x.grupo)+'</div>':'';g=x.grupo||g;return cab+recFila(x,false);}).join('');
    $('recLista').innerHTML=(pend.length?porGrupo:'<div class="rec-vacio">'+(hechos.length?'Todo hecho. No queda nada pendiente.':'No hay nada para recordar hoy.')+'</div>')
      +(hechos.length?'<div class="rec-sep">Hechos</div>'+hechos.map(x=>recFila(x,true)).join(''):'');
    recAjustar();
  }catch(e){$('recLista').innerHTML='<div class="rec-vacio">'+escR(e.message)+'</div>';}
  recYendo=false;
}
$('recLista').addEventListener('change',async ev=>{
  const t=ev.target;if(!t.dataset||t.dataset.rec===undefined)return;
  t.disabled=true;
  try{
    const r=await fetch(API_CTL,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({accion:t.checked?'hecho':'deshacer',id:t.dataset.rec})}),j=await r.json();
    if(!j||!j.ok)throw new Error((j&&j.error)||'No se pudo guardar');
  }catch(e){alert(e.message);}
  cargarRec();
});
cargarRec();
setInterval(()=>{if(!document.hidden)cargarRec();},60000);

// ---------- Ingresos del mes (dueño, 9/12/2026) ----------
// "Un control de contabilidad por meses: registrar los pagos por renglones. Pagos de diciembre sin importar de cuándo
// sea el contrato. Las señas y los nuevo pago, cada uno como renglón, todo ordenado por fecha. Más abajo, los que
// entraron ese mes con su total y cuánto va abonado, y los que terminaron de pagar de otros meses." "¿Dónde puede
// estar el talón de Aquiles? Que no se anoten: cada renglón debe tener un check de anotado."
// Todo lo arma el servidor (ingresos.php) con la seña y los pagos de cada contrato. Acá no se carga nada: se mira, se
// tilda "Anotado" y se exporta. Si la caja no puede leer (no hay contratos), no se muestra.
const API_ING='/calculadora/api/ingresos.php',escI=s=>String(s==null?'':s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const IN_MESES=['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'],IN_DIAS=['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];
// En la pantalla el tipo de cobro se dice corto; el archivo que se exporta lleva las palabras de la planilla.
// Antes de cada punto va un espacio duro: si el texto baja de renglón, ninguno empieza con el punto.
const IN_TIPO={sena:'Seña\u00a0· contrato nuevo',saldo:'Saldo\u00a0· terminó de pagar',pago:'Pago a cuenta'};
const inNum=n=>{const p=(Math.round(n*100)/100).toFixed(2).split('.');return p[0].replace(/\B(?=(\d{3})+(?!\d))/g,'.')+(p[1]==='00'?'':','+p[1]);};
const inPlata=(n,m)=>(m==='USD'?'USD\u00a0':'$\u00a0')+inNum(n); // con espacio duro: un monto no se parte entre dos renglones
const inDos=o=>[o.USD>0.004?inPlata(o.USD,'USD'):'',o.ARS>0.004?inPlata(o.ARS,'ARS'):''].filter(Boolean).join(' + ');
const inDia=iso=>{const d=new Date(+iso.slice(0,4),+iso.slice(5,7)-1,+iso.slice(8,10));return IN_DIAS[d.getDay()]+' '+d.getDate()+' de '+IN_MESES[d.getMonth()];};
const inCorta=iso=>iso.slice(8,10)+'/'+iso.slice(5,7);
const inMesDe=m=>IN_MESES[+m.slice(5,7)-1];
const inCto=id=>'/presupuestos/relacion-contrato.php?contrato='+encodeURIComponent(id);
let inMes='',inYendo=false,inDatos=null;
// La caja va en la columna de los recordatorios: en una computadora mide lo que esa columna, no lo que la pantalla.
// Por eso no alcanza con mirar el ancho de la pantalla: se mide el lugar que tienen los renglones. Con IN_PLANILLA px
// o más, la planilla de cinco columnas; con menos, dos renglones por cobro ("media"); con menos de IN_MEDIA, una
// tarjeta por cobro ("angosta"). Se vuelve a medir cada vez que la caja cambia (se achica la ventana, se gira la tablet).
const IN_PLANILLA=720,IN_MEDIA=520;
function inAncho(){
  const c=$('cajaIng');if(c.hidden)return;
  const w=$('inLista').clientWidth;
  c.classList.toggle('media',w>=IN_MEDIA&&w<IN_PLANILLA);c.classList.toggle('angosta',w<IN_MEDIA);
}
if(window.ResizeObserver)new ResizeObserver(inAncho).observe($('inLista'));else window.addEventListener('resize',inAncho);
function inMover(n){const a=+inMes.slice(0,4),m=+inMes.slice(5,7)-1+n,d=new Date(a,m,1);inMes=d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0');cargarIng();}
function inFila(r){
  const an=!!r.anotado,cuando=an&&r.anotado.at?inCorta(r.anotado.at)+(r.anotado.por?' · '+escI(r.anotado.por):''):'';
  const det=[];
  if(r.cambio)det.push('<div class="d cambio">Cambió después de anotarse: estaba anotado '+escI(inPlata(r.cambio.monto,r.cambio.moneda))+(r.cambio.fecha?' el '+escI(inCorta(r.cambio.fecha)):'')+(r.cambio.como?' ('+escI(r.cambio.como)+')':'')+'. Corregilo en la planilla y volvé a tildarlo.</div>');
  // a qué dólar va el cobro: su cotización o, si es en dólares y no tiene, el dólar del contrato (el de la seña)
  const extra=[r.nota,r.dolar>0?'dólar a '+inNum(r.dolar):''].filter(Boolean).join(' · ');
  // Un cobro en dólares dice también sus pesos (dueño, 10/12/2026: "en Control, por ejemplo [un cliente], me
  // muestras los 200 USD y los 315.000 correspondientes, para ver lo visualizado"). Van debajo del monto, más
  // chicos: lo que entró son los dólares; los pesos son la cuenta, con el dólar que dice el renglón ("dólar a
  // 1.575"), que es el del contrato: "todo toma el dólar de la fecha de la seña". Si no se sabe, no hay cuenta.
  const enPesos=r.moneda==='USD'&&r.dolar>0?inPlata(r.monto*r.dolar,'ARS'):'';
  if(extra)det.push('<div class="d">'+escI(extra)+'</div>');
  return '<div class="in-f'+(an?' an':'')+'">'
    +'<div class="c"><a href="'+escI(inCto(r.contrato))+'">'+escI(r.cliente||'Sin nombre')+'</a><span>'+(r.nro?'N° '+escI(r.nro):'Sin N° de contrato')+'</span></div>'
    +'<div class="t">'+escI(IN_TIPO[r.tipo]||r.tipo)+(r.publicidad?'\u00a0· publicidad':'')+'</div>'
    +'<div class="m">'+escI(inPlata(r.monto,r.moneda))+(enPesos?'<small>'+escI(enPesos)+'</small>':'')+'</div>'
    +'<div class="k">'+(r.como?escI(r.como):'<span class="falta">Falta cómo se pagó</span>')+'</div>'
    +'<label class="a"><input type="checkbox" data-in="'+escI(r.contrato)+'" data-cobro="'+escI(r.cobro)+'"'+(an?' checked':'')+'><span>Anotado'+(cuando?'<small>'+cuando+'</small>':'')+'</span></label>'
    +det.join('')+'</div>';
}
function inPintar(j){
  inDatos=j;$('cajaIng').hidden=false;inAncho();
  const mesN=inMesDe(j.mes),n=j.filas.length,cap=s=>s.charAt(0).toUpperCase()+s.slice(1);
  $('inMes').textContent=cap(mesN)+' '+j.mes.slice(0,4);
  $('inExp').disabled=!n;
  // arriba: cuánto entró y cómo viene el control. Lo normal se dice una vez acá, no en cada renglón.
  const tot=inDos(j.totales),falta=j.sin_anotar;
  const avisos=[j.sin_como?(j.sin_como===1?'1 sin cómo se pagó':j.sin_como+' sin cómo se pagó'):'',j.cambiaron?(j.cambiaron===1?'1 cambió después de anotarse':j.cambiaron+' cambiaron después de anotarse'):''].filter(Boolean);
  $('inRes').innerHTML='<span class="tot">Cobrado en '+escI(mesN)+' <b>'+(tot?escI(tot):'—')+'</b></span>'
    +(n?'<span class="est '+(falta?'falta':'si')+'" id="inEst">'+(falta?(falta===1?'Falta anotar 1 de '+n:'Faltan anotar '+falta+' de '+n):(n===1?'El cobro del mes está anotado':'Los '+n+' cobros están anotados'))+'</span>':'')
    +avisos.map(t=>'<span class="est falta">'+escI(t)+'</span>').join('');
  // los renglones, por día
  let h='',dia='';
  j.filas.forEach(r=>{if(r.fecha!==dia){dia=r.fecha;h+='<div class="in-dia">'+escI(inDia(dia))+'</div>';}h+=inFila(r);});
  $('inLista').innerHTML=h||'<div class="in-vacio">No entró ningún cobro en '+escI(mesN)+' de '+escI(j.mes.slice(0,4))+'.</div>';
  // más abajo: los contratos que entraron ese mes, y los de otros meses que terminaron de pagar
  let b='';
  const cli=c=>'<div class="c"><a href="'+escI(inCto(c.id))+'">'+escI(c.cliente||'Sin nombre')+'</a><span>'+(c.nro?'N° '+escI(c.nro):'Sin N°')+' · '+escI(inCorta(c.fecha))+(c.publicidad?' · publicidad':'')+'</span></div>';
  const tt=c=>inDos({USD:c.total_usd,ARS:c.total_ars})||'Sin total';
  if(j.entraron.length){
    b+='<h3>Entraron en '+escI(mesN)+' <span>'+(j.entraron.length===1?'1 contrato':j.entraron.length+' contratos')+'</span></h3><p class="sub">Los contratos con fecha de este mes: su total y cuánto llevan abonado hasta hoy.</p>'
      +'<div class="in-t cab"><div>Contrato</div><div class="n">Total</div><div class="n">Abonado</div><div class="n">Falta</div></div>'
      +j.entraron.map(c=>'<div class="in-t">'+cli(c)+'<div class="n"><i>Total</i>'+escI(tt(c))+'</div><div class="n"><i>Abonado</i>'+escI(inDos(c.abonado)||'—')+'</div><div class="n'+(c.pagado?' ok':'')+'"><i>Falta</i>'+(c.pagado?'Pagado':escI(inDos(c.falta)||'—'))+'</div></div>').join('');
  }
  if(j.terminaron.length){
    b+='<h3>Terminaron de pagar en '+escI(mesN)+', de otros meses <span>'+(j.terminaron.length===1?'1 contrato':j.terminaron.length+' contratos')+'</span></h3>'
      +'<div class="in-t cab"><div>Contrato</div><div class="n">Total</div><div class="n">Es de</div><div class="n">Terminó el</div></div>'
      +j.terminaron.map(c=>'<div class="in-t">'+cli(c)+'<div class="n"><i>Total</i>'+escI(tt(c))+'</div><div class="n"><i>Es de</i>'+escI(inMesDe(c.fecha)+' de '+c.fecha.slice(0,4))+'</div><div class="n ok"><i>Terminó el</i>'+escI(inCorta(c.termino))+'</div></div>').join('');
  }
  // lo que no cierra: anotados que ya no están en el sistema, y cobros sin fecha (no caen en ningún mes)
  if(j.no_estan.length)b+='<div class="in-av" id="inNoEstan"><b>'+(j.no_estan.length===1?'Hay 1 cobro anotado que ya no está en el sistema.':'Hay '+j.no_estan.length+' cobros anotados que ya no están en el sistema.')+'</b> Se borró, o su contrato está en la papelera. Si está en la planilla, hay que sacarlo de ahí también.<ul>'
    +j.no_estan.map(x=>'<li><span>'+escI(inCorta(x.fecha))+' · '+escI(x.cliente||'Sin nombre')+(x.nro?' · N° '+escI(x.nro):'')+' · '+escI(inPlata(x.monto,x.moneda))+'</span><button class="btn" type="button" data-olvidar="'+escI(x.key)+'">Ya lo saqué</button></li>').join('')+'</ul></div>';
  if(j.sin_fecha.length)b+='<div class="in-av" id="inSinFecha"><b>'+(j.sin_fecha.length===1?'Hay 1 cobro sin fecha:':'Hay '+j.sin_fecha.length+' cobros sin fecha:')+'</b> no figura en ningún mes. Para ponerle la fecha, en su contrato se toca el lápiz de ese cobro.<ul>'
    +j.sin_fecha.map(x=>'<li><a href="'+escI(inCto(x.contrato))+'">'+escI(x.cliente||'Sin nombre')+'</a><span>'+(x.nro?'N° '+escI(x.nro)+' · ':'')+escI(inPlata(x.monto,x.moneda))+'</span></li>').join('')+'</ul></div>';
  $('inAbajo').innerHTML=b;
}
async function cargarIng(){
  if(inYendo)return;inYendo=true;
  try{
    const r=await fetch(API_ING+(inMes?'?mes='+encodeURIComponent(inMes):''),{credentials:'same-origin',cache:'no-store'}),j=await r.json();
    if(!j||!j.ok)throw new Error((j&&j.error)||'No se pudieron leer los ingresos');
    if(j.sin_contratos){$('cajaIng').hidden=true;inYendo=false;return;}
    inMes=j.mes;inPintar(j);
  }catch(e){if(inDatos){$('inLista').innerHTML='<div class="in-vacio">'+escI(e.message)+'</div>';$('inAbajo').innerHTML='';}}
  inYendo=false;
}
async function inMandar(cuerpo){
  const r=await fetch(API_ING,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify(cuerpo)}),j=await r.json().catch(()=>null);
  if(!j||!j.ok)throw new Error((j&&j.error)||'No se pudo guardar');
}
$('inLista').addEventListener('change',async ev=>{
  const t=ev.target;if(!t.dataset||t.dataset.in===undefined)return;
  t.disabled=true;
  try{await inMandar({accion:t.checked?'anotar':'desanotar',id:t.dataset.in,cobro:t.dataset.cobro});}catch(e){alert(e.message);}
  cargarIng();
});
$('inAbajo').addEventListener('click',async ev=>{
  const b=ev.target.closest('[data-olvidar]');if(!b)return;
  b.disabled=true;
  try{await inMandar({accion:'olvidar',key:b.dataset.olvidar});}catch(e){alert(e.message);}
  cargarIng();
});
$('inAnt').addEventListener('click',()=>inMover(-1));
$('inSig').addEventListener('click',()=>inMover(1));
// Exportar: el archivo del mes, para pasarlo a la planilla (se abre con Excel o se importa en la hoja de Google).
$('inExp').addEventListener('click',()=>{if(inMes)location.href=API_ING+'?mes='+encodeURIComponent(inMes)+'&exportar=1';});
document.addEventListener('visibilitychange',()=>{if(!document.hidden)cargarIng();});
cargarIng();

// ---------- Registro de acciones (dueño, 18/11/2026): solo lectura ----------
const API_REG='/calculadora/api/registro.php',esc=s=>String(s==null?'':s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const MESES_R=['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'],DIAS_R=['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];
let rgFilas=[],rgTotal=0,rgHoy='',rgYendo=false;
// Se ve un día por vez, y de entrada el de hoy (dueño, 18/11/2026). Mientras se mira hoy, se actualiza solo.
async function cargarRegistro(mas,solo){
  if(rgYendo)return;rgYendo=true;
  const q=new URLSearchParams({dia:$('rgDia').value||'',usuario:$('rgUsuario').value||'',q:$('rgQ').value.trim(),desde:mas?rgFilas.length:0});
  try{
    const r=await fetch(API_REG+'?'+q,{credentials:'same-origin'}),j=await r.json();
    if(!j||!j.ok)throw new Error((j&&j.error)||'No se pudo leer el registro');
    if(!mas){
      rgFilas=[];
      if(rgHoy&&j.hoy!==rgHoy&&$('rgDia').value===rgHoy){rgHoy=j.hoy;$('rgDia').max=j.hoy;$('rgDia').value=j.hoy;rgYendo=false;return cargarRegistro();} // pasó la medianoche: se sigue viendo "hoy"
      rgHoy=j.hoy;$('rgDia').max=j.hoy;$('rgDia').value=j.dia;
      const u=$('rgUsuario').value;
      $('rgUsuario').innerHTML='<option value="">Todos los usuarios</option>'+j.usuarios.map(x=>'<option value="'+esc(x.usuario)+'"'+(x.usuario===u?' selected':'')+'>'+esc(x.nombre)+'</option>').join('');
    }
    rgFilas=rgFilas.concat(j.filas);rgTotal=j.total;
    const esHoy=j.dia===j.hoy,p=j.dia.split('-').map(Number);
    let h='<div class="rg-dia">'+(esHoy?'Hoy · ':'')+DIAS_R[new Date(p[0],p[1]-1,p[2]).getDay()]+' '+p[2]+' de '+MESES_R[p[1]-1]+'</div>';
    rgFilas.forEach(f=>{
      h+='<div class="rg-f"><span class="h">'+esc(f.at.slice(11,16))+'</span><span class="d">'+esc(f.nombre)+'</span><span class="q">'+esc(f.que)+(f.obra?' <span class="o">· '+esc(f.obra)+'</span>':'')+'</span></div>';
    });
    $('rgTabla').innerHTML=rgFilas.length?h:'<div class="rg-vacio">'+(esHoy?'Hoy todavía no se anotó ninguna acción':'Ese día no hay acciones anotadas')+($('rgUsuario').value||$('rgQ').value.trim()?' con ese filtro':'')+'.</div>';
    $('rgCuenta').textContent=rgTotal?(rgTotal===1?'1 acción':rgTotal+' acciones')+(rgFilas.length<rgTotal?' · se ven las últimas '+rgFilas.length:''):'';
    $('rgMas').hidden=!j.hay_mas;
  }catch(e){if(!solo)$('rgTabla').innerHTML='<div class="rg-vacio">'+esc(e.message)+'</div>';}
  rgYendo=false;
}
$('rgDia').addEventListener('change',()=>cargarRegistro());
$('rgUsuario').addEventListener('change',()=>cargarRegistro());
let rgT=null;$('rgQ').addEventListener('input',()=>{clearTimeout(rgT);rgT=setTimeout(()=>cargarRegistro(),300);});
$('rgMas').addEventListener('click',()=>cargarRegistro(true));
cargarRegistro();
// En vivo: cada 15 segundos, solo si se mira hoy, la pestaña está a la vista y no se abrió "Ver más".
setInterval(()=>{if(!document.hidden&&rgHoy&&$('rgDia').value===rgHoy&&rgFilas.length<=20&&document.activeElement!==$('rgQ'))cargarRegistro(false,true);},15000);
// En pantallas angostas la barra de páginas se desliza de costado: la página actual queda a la vista.
(function(){
  const a=document.querySelector('.h-tabs a.active'),n=a&&a.parentElement;
  if(n)n.scrollLeft=Math.max(0,a.offsetLeft-(n.clientWidth-a.offsetWidth)/2);
})();
// ============================================================
// EL CONTRATO, ABIERTO ACÁ MISMO (dueño, 10/12/2026: "desde Control, si doy click en el nombre debería abrir la ficha
// ahí mismo, no llevarme a Relación"). Todo nombre de Control que lleva a un contrato (los ingresos del mes, los que
// entraron y los que terminaron de pagar, los cobros sin fecha, los que faltan para el cierre) abre la ventana de ese
// contrato encima de Control. Es la misma ventana de Relación-Contrato: esa página, adentro de un marco, mostrando
// solo ese contrato (relacion-contrato.php?contrato=<id>&solo=1). No hay otra ventana ni otras reglas.
//   - Se cierra con sus propios botones: "Guardar" guarda y cierra; "Cancelar" cierra sin guardar.
//     Tocar afuera o apretar Escape no la cierra, igual que en su página: así no se pierde lo escrito.
//   - Mientras está abierta, lo de atrás no se puede tocar ni recorrer con el teclado (inert).
//   - Al cerrarse avisa (bsContratoCerrado) si se guardó algo: ahí los ingresos y el cierre se vuelven a pedir.
//   - Mientras está abierta avisa cuánto mide (bsContratoAlto): el marco toma ese alto, hasta lo que da la pantalla.
//   - Una foto abierta en grande usa toda la pantalla (bsContratoFoto), como en Relación-Contrato.
//   - El link sigue siendo un link: con Ctrl, con la rueda o "abrir en otra pestaña" va a Relación-Contrato, como antes.
// Si Relación-Contrato no está, Control no tiene contratos que mostrar ni nombres que tocar.
// ============================================================
let ctoDe=null,ctoT=null,ctoAvisoT=null;
// Con la ventana abierta, el resto de Control queda fuera del teclado y del lector de pantalla; al cerrarla, vuelve.
function ctoAtras(apagado){for(const e of document.body.children){if(e.id!=='ctoBg'&&e.id!=='ctoAviso'&&e.tagName!=='SCRIPT')e.inert=apagado;}}
function ctoAviso(t){const e=$('ctoAviso');e.textContent=t;e.hidden=!t;clearTimeout(ctoAvisoT);if(t)ctoAvisoT=setTimeout(()=>{e.hidden=true;},3600);}
function ctoAbrir(id,desde){
  ctoDe=desde||null;
  const caja=$('ctoCaja');
  $('ctoBg').classList.remove('lista');caja.classList.remove('lista','foto');caja.style.height='';
  // Un marco nuevo cada vez, que se saca al cerrar. Con un solo marco al que se le cambia la dirección, cada contrato
  // abierto quedaba como un paso del botón "atrás" del navegador: había que apretarlo varias veces para salir de Control.
  caja.textContent='';
  const m=document.createElement('iframe');
  m.id='ctoMarco';m.title='Contrato';
  m.onload=()=>{try{
    const w=m.contentWindow;
    // Si en lugar del contrato llegó otra página (la de ingresar, porque se venció la sesión), va a toda la pantalla y no adentro del marco.
    if(w.location.pathname!=='/presupuestos/relacion-contrato.php'){location.href=w.location.href;return;}
    w.focus();
  }catch(e){}};
  m.src='/presupuestos/relacion-contrato.php?contrato='+encodeURIComponent(id)+'&solo=1';
  caja.appendChild(m);
  $('ctoBg').hidden=false;document.body.style.overflow='hidden';ctoAtras(true);
  // Si a los 8 segundos la ventana no avisó nada (la página no cargó), se muestra el marco igual: no queda la pantalla tapada sin nada.
  clearTimeout(ctoT);ctoT=setTimeout(()=>{$('ctoBg').classList.add('lista');$('ctoCaja').classList.add('lista');},8000);
}
// La ventana del contrato dice cuánto mide: el marco toma ese alto (más su borde), hasta lo que da la pantalla.
window.bsContratoAlto=h=>{
  if($('ctoBg').hidden||!(h>0))return;
  clearTimeout(ctoT);
  $('ctoCaja').style.height=Math.ceil(h+2)+'px';
  $('ctoBg').classList.add('lista');$('ctoCaja').classList.add('lista');
};
// Una foto del contrato (un plano, la bacha, la entrega) abierta en grande: el marco pasa a ocupar toda la pantalla,
// así la foto se ve tan grande como en Relación-Contrato; al cerrarla, vuelve a su tamaño.
window.bsContratoFoto=si=>{if(!$('ctoBg').hidden)$('ctoCaja').classList.toggle('foto',!!si);};
// La ventana del contrato se cerró. cambio: se guardó algo. aviso: el último cartel ("Contrato guardado.").
window.bsContratoCerrado=(cambio,aviso)=>{
  if($('ctoBg').hidden)return;
  clearTimeout(ctoT);
  $('ctoBg').hidden=true;$('ctoCaja').classList.remove('foto');document.body.style.overflow='';ctoAtras(false);
  // El marco se saca. Un instante después, no ya: este aviso lo está dando la página de adentro, que todavía está corriendo.
  const viejo=$('ctoMarco');
  if(viejo){viejo.onload=null;setTimeout(()=>{if(viejo.parentNode)viejo.remove();},0);}
  // El foco vuelve al nombre que se tocó. Si los ingresos se vuelven a dibujar, ese link ya es otro: se busca el del
  // mismo contrato en la misma caja.
  const de=ctoDe,href=de?de.getAttribute('href'):'',caja=de&&de.closest?de.closest('.caja'):null;
  ctoDe=null;
  const foco=()=>{
    const a=de&&document.body.contains(de)?de:(href?(caja&&document.body.contains(caja)?caja:document).querySelector('a[href="'+href+'"]'):null);
    if(a)a.focus();
  };
  foco();
  if(aviso)ctoAviso(aviso);
  if(cambio){Promise.resolve(cargarIng()).then(foco,()=>{});cargarCierre();}
};
document.addEventListener('click',ev=>{
  const a=ev.target.closest&&ev.target.closest('a[href]');
  if(!a||ev.defaultPrevented||ev.button!==0||ev.ctrlKey||ev.metaKey||ev.shiftKey||ev.altKey)return;
  const m=/^\/presupuestos\/relacion-contrato\.php\?contrato=([^&#]+)$/.exec(a.getAttribute('href')||'');
  if(!m)return;
  ev.preventDefault();
  ctoAbrir(decodeURIComponent(m[1]),a);
});
// === THEME TOGGLE (mismo que calc, hub y tablero) ===
function toggleTheme(){
  const html=document.documentElement;
  const isDark=html.getAttribute('data-theme')==='dark';
  html.setAttribute('data-theme',isDark?'light':'dark');
  localStorage.setItem('bs-theme',isDark?'light':'dark');
}
(function(){
  if(localStorage.getItem('bs-theme')==='dark')document.documentElement.setAttribute('data-theme','dark');
})();
</script>
</body>
</html>
