---
fecha: 2026-12-09
tema: El dólar del día de la seña — elegido por defecto, y con él se pesifica el total de un contrato en dólares (solo la cuenta)
status: lo primero, hecho; lo segundo, armado en el servidor y sin mostrar, a pedido del dueño
---

# El dólar del día de la seña

## Qué dijo el dueño (9/12/2026)

"El día que se seña, y el cambio del día USD, es el cambio con el cual se pesifica el total del contrato si este es un USD. Armalo pero dejalo por ahora como lógica backend, hasta que te diga qué hacer con ello."

Más tarde: "Debe estar seleccionado como default el dólar automático del día en la seña."

## Cómo quedó

**Por defecto, "Dólar del día".** Al cargar una seña viene elegido. Y la ventana recuerda cómo se eligió cada cotización: hasta hoy se guardaba solo el número y al volver a abrir el contrato aparecía siempre "Manual".

**La pesificación es solo una cuenta del servidor.** `bs_contrato_pesificado()`: total en dólares × el dólar del día de la seña. No se ve, no se exporta, no cambia saldos.

Detalle: `04-operations/relacion-contrato.md`, "El dólar del día, elegido por defecto en la seña" y "La pesificación del total: por ahora, solo la cuenta".

## Lo que se encontró al hacerlo

- **El sistema no sabe el dólar de un día que ya pasó.** Solo el de hoy. Por eso el dólar "del día de la seña" hay que guardarlo el día de la seña.
- **Había señas que nunca iban a tener cotización:** la seña en pesos de un contrato que tiene pesos y dólares. La ventana no se la pide porque la cuenta no la necesita. Para esos casos el servidor anota solo el dólar de hoy cuando se guarda una seña con fecha de hoy.
- **"Dólar del día" con el número de hoy en una seña de otro día sería un dato falso.** Por eso una seña ya guardada queda fija en el número de su día, y a una seña vieja sin cotización no se le pone la de hoy.

## Lo que eligió quien lo hizo

1. **Qué quiere decir "por defecto".** Se entendió: que al cargar una seña venga elegido, y que al volver a abrir un contrato no aparezca "Manual" si se había tomado el del día. No se entendió: ponerle el dólar de hoy a las señas viejas que no tienen cotización.
2. **Que una seña de hoy sin cotización abra con el dólar de hoy,** y que al guardar el contrato le quede.
3. **Que las cotizaciones guardadas antes de hoy abran en "Dólar del día",** con su número. No se sabe de dónde salieron; no cambia ningún número.
4. **Que tocar el botón que ya está elegido no haga nada.** Para tomar el dólar de hoy en una seña guardada: "Manual" y después "Dólar del día".
5. **Cuál es el dólar del día para la pesificación:** la cotización de la seña; si no tiene, el que anotó el servidor.
6. **Que sea el dólar oficial, venta,** que es el que ya usa la calculadora (`dolar.php`).
7. **Que el servidor no salga a buscar el dólar** al guardar: lee lo que `dolar.php` dejó guardado ese día. Si nadie abrió una pantalla que lo pida, no hay valor y no se anota.
8. **Que el total en pesos de un contrato con las dos monedas se sume tal cual.**
9. **Que la cuenta no salga del servidor.** Ni siquiera dentro de la lista de ingresos de Control.

## Knowns

- Servidor (`ingresos.py`): la seña de hoy queda con el dólar de hoy; la de otro día, no; guardar otro día no lo cambia; si la seña cambia de día, se va; si lo guardado del dólar no es de hoy o no es un valor, no se anota; ninguna lista lo devuelve. La cuenta, en once casos: sin dólares, sin seña, con cotización, con el dólar anotado, sin ninguno, con los dos, con centavos y con las dos monedas. De dónde salió la cotización: se guarda, sobrevive a un guardado que no lo dice, viaja desde el tablero.
- Pantalla (`rcsenacot.js`, 46 comprobaciones; tenía 34): la seña de hoy abre con el dólar del día; la de otro día sin cotización, vacía; la guardada con el dólar del día vuelve a abrir así; con otro dólar hoy, la seña guardada no cambia; "Manual" abre en "Manual"; una cotización de antes abre en "Dólar del día" con su número.
- `tabsenacot.js` (el tablero) y `rcreparto.js` (la cuenta de cobros) dan lo mismo que antes.
- Regresión completa del sistema (86 pruebas): las 82 que no se tocaron dan lo mismo que la vez anterior, una por una; `rcsenacot` pasó de 34 a 46 comprobaciones y `senadia` quedó en 71; las dos nuevas (`ingresos.py`, 90, e `ingresos.js`, 55) pasan, con la fecha de hoy y con la de la regresión. Las pruebas de Control que corren aparte (`reportes.js`, `control.js`, `imprimircierre.js`) también.

## Known unknowns

- **Qué va a hacer el dueño con el total pesificado.** Por eso no se muestra.
- **Con qué dólar se pasan a pesos los pagos en dólares** (el de la seña, o el de cada pago).
- **Si es el oficial.** Si el negocio toma otro (blue, MEP), la cotización escrita a mano manda sobre la automática, pero la que anota el servidor es la oficial.
- **Las señas de antes de hoy** no tienen dólar anotado, salvo las que tienen cotización. Para esas la cuenta dice "falta".

## Unknown unknowns

- Que `dolarhoy.com` cambie su página y `dolar.php` deje de leer el valor: la ventana ya lo maneja (el botón se apaga) y el servidor no anota nada.
- Un contrato cuyo total cambia de moneda después de la seña.
