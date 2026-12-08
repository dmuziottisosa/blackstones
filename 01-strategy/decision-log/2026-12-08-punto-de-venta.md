---
fecha: 2026-12-08
tema: "Punto de venta" como forma de cobro en Nuevo pago (Relación-Contrato)
status: hecho a pedido del dueño; los detalles los eligió quien lo hizo (ver "Lo que eligió quien lo hizo")
---

# Punto de venta en Nuevo pago

## Qué dijo el dueño (8/12/2026)

"En nuevo pago, en el cómo, debemos agregar la opción punto de venta."

## Cómo quedó

En Relación-Contrato, dentro de un contrato, el "Cómo" de Nuevo pago tiene cuatro opciones: Efectivo $, Efectivo USD, Transferencia y Punto de venta.

- Se guarda como un medio más (`punto_venta`) y se lee "Punto de venta" en la lista de pagos y en la ventana de solo mirar.
- Entra en pesos. Si el total del contrato está en dólares pide la cotización, como la transferencia.
- Cobrado y Saldo suman igual que con cualquier otro medio.

## Lo que se encontró al hacerlo

- **El texto no entraba en el selector.** "Punto de venta" necesita 152 px para leerse entero (159 en una pantalla táctil) y la columna del medio medía 150: se cortaba. Se repartió de nuevo el renglón (monto, cómo, fecha). Ahora sobran por lo menos 19 px en los trece anchos que se midieron (de 390 a 1920 px), y el renglón de la seña, que usa las mismas columnas, sigue a plomo con el de Nuevo pago.
- **Había dos listas de medios.** La pantalla de contratos y la carga de la planilla (`contratos-importar.php`) validaban el medio cada una con su lista. Ahora es una sola: `bs_contrato_medio()` en `_contratos.php`. Sin eso, una planilla con un pago por punto de venta habría entrado con el medio en blanco.

## Lo que eligió quien lo hizo

El dueño pidió la opción. Esto no lo dijo:

- **Que entre solo en pesos.** No hay "Punto de venta USD".
- **Que vaya última en la lista**, después de Transferencia.
- **Que se llame "Punto de venta"**, con las palabras del dueño, y no "Posnet" ni "Tarjeta".
- **Que no distinga débito de crédito ni cuotas.** Se anota el monto que se carga, como en los otros medios.
- **Que no se cuente aparte.** No hay filtro ni suma por medio de pago; tampoco los había para efectivo y transferencia.
- **Que la seña siga sin medio.** La seña no dice cómo entró (ya era así); la opción está en los pagos.

## Knowns

- Prueba propia (`rcpdv.js`, 17 comprobaciones): el servidor guarda el medio y sigue dejando vacío uno que no conoce; el selector trae las cuatro opciones en su orden; un pago por punto de venta entra en pesos, se lee en la lista y en la ventana de solo mirar y baja el saldo; contra un total en dólares pide la cotización; el texto entra entero en el selector en computadora, tablet y en el ancho más chico que tiene los tres campos en un renglón; tablet y celular.
- La carga de la planilla (`importarmedio.py`, 6 comprobaciones): punto de venta, transferencia y efectivo entran con su medio; uno que no es de la lista queda vacío.
- Regresión completa del sistema (78 pruebas): las 74 que ya había dan lo mismo que la vez anterior, una por una.

## Known unknowns

- **Qué quiere ver el dueño de lo cobrado por punto de venta.** Si hace falta saber cuánto entró por posnet en el mes (para cruzarlo con la liquidación de la tarjeta), hoy hay que mirarlo contrato por contrato.
- **Si el posnet tiene recargo o descuenta comisión.** El sistema anota el monto que se carga; no sabe de comisiones ni de recargos.
- **Si hay pagos viejos por posnet cargados con otro medio,** quedan como están: desde acá no hay cómo saberlo.

## Unknown unknowns

- Otras formas de cobro que el equipo use y no estén en la lista (cheque, billetera). Si aparecen, se suman en `_contratos.php` y en `MEDIO`.
