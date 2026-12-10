<?php
// ============================================================
// dolar-dia.php — El dólar oficial (venta) de un día, para la ventana del contrato
// BlackStones Marmolería
// ============================================================
// "Dólar del día" es el oficial venta DEL DÍA DE LA SEÑA (o del pago), aunque se cargue después (dueño,
// 10/12/2026: encontró dos señas del 2/11 con 1.565 y 1.575; la segunda había tomado el dólar del día en que se
// cargó). La ventana del contrato le pregunta a este archivo el de la fecha que tiene escrita.
// El de hoy lo sigue dando /calculadora/dolar.php, como siempre. Quién sabe el de cada día: _dolar.php.
//
//   GET ?fecha=AAAA-MM-DD → { ok, fecha, venta, compra, de }      de: 'visto' (ese día) o 'historial'
//                           { ok, fecha, venta: 0, falta }        falta: 'futuro' (ese día no llegó) o 'sin_dato'
//
// Solo lee, y solo el dólar: no abre ni toca ningún contrato ni ninguna ficha. Lo que trae del historial queda
// anotado en bs-data/dolar/dias.json para no pedirlo dos veces. Lo pide quien puede ver la plata de los
// contratos o la del tablero.
// ============================================================

require_once __DIR__ . '/_config.php';
require_once __DIR__ . '/_auth.php';

bs_require_permiso(auth_puede('contratos_plata') ? 'contratos_plata' : 'tablero_plata');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') bs_error('Método no permitido', 405);

$fecha = trim((string)($_GET['fecha'] ?? ''));
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha) || !checkdate((int)substr($fecha, 5, 2), (int)substr($fecha, 8, 2), (int)substr($fecha, 0, 4))) bs_error('Fecha inválida');

$sin = function ($falta) use ($fecha) { bs_ok(['fecha' => $fecha, 'venta' => 0, 'compra' => 0, 'falta' => $falta]); };
if (strcmp($fecha, date('Y-m-d')) > 0) $sin('futuro');
// Sin _dolar.php el sistema anda igual: de un día pasado no hay dato, y la cotización se escribe a mano.
if (!is_file(__DIR__ . '/_dolar.php')) $sin('sin_dato');
require_once __DIR__ . '/_dolar.php';

$d = bs_dolar_de($fecha);
if (!$d) $sin('sin_dato');
bs_ok(['fecha' => $fecha, 'venta' => $d['venta'], 'compra' => $d['compra'], 'de' => $d['de']]);
