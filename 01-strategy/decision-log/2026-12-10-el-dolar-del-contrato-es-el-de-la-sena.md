# El dólar del contrato es el de la seña

**Fecha:** 10/12/2026
**Quién decide:** el dueño
**Estado:** hecho y entregado. Varios detalles los eligió quien lo hizo: están abajo, numerados.

## Qué encontró el dueño

Mandó dos capturas de la ventana del contrato. Dos señas con la misma fecha, 2/11/2026, las dos en dólares, contra contratos en pesos. Una decía "Dólar del día · 1.565"; la otra, "Dólar del día · 1.575".

- "El dólar del día no se actualiza al día, sino que cuando agregamos la seña esa es la cotización de dólar que se congela, la de cuando se agrega la seña. Igual con el resto de pagos, ¿ya es así?"
- "El 2 de noviembre de 2026, el dólar oficial en el reporte de DolarHoy cotizó a $1.515 para la compra y $1.565 para la venta (al mediodía). Ahí sí me lo tenés que explicar."
- "Y es el oficial, no el blue." "El que tomamos es oficial dólar venta."
- "¿Cómo el mismo día tiene 2 USD diferente? ¿Es una diferencia intradía? ¿O tenemos otro problema?"

## Qué pasaba

Era otro problema, no una diferencia intradía.

- **La cotización sí quedaba congelada.** El día que preguntó, el oficial venta estaba en 1.650 y las dos señas seguían en 1.565 y 1.575.
- **Pero el sistema tomaba el dólar del día en que la seña se cargaba, no el del día de la seña.** No sabía el dólar de un día que ya había pasado (estaba escrito así en la regla del 9/12).
- El oficial venta, día por día (historial público del oficial, pedido el 10/12/2026): 2/11, 1.565; del 3 al 15/11, 1.570; **16 y 17/11, 1.575**; 18/11, 1.580. La seña de 1.575 se había cargado el 16 o el 17/11 con la fecha 2/11 puesta a mano. O alguien escribió ese número: las señas guardadas antes del 9/12 no anotaban si la cotización había salido sola o se había escrito.
- **Y había un error de rótulo, de quien hizo el cambio del 9/12:** a toda cotización guardada sin decir de dónde había salido, la ventana le ponía "Dólar del día". Por eso una seña del 2/11 decía "Dólar del día · 1.575".

## Qué dijo después, mientras se arreglaba

- "Cuando se registra un pago de no tipo seña, acá podríamos pensar que la fecha de ese pago toma el dólar de la fecha del pago. Pero no: todo toma el dólar de la fecha de la seña. En contrato donde aplica, por supuesto."
- "En Control, por ejemplo [un cliente], me muestras los 200 USD y los 315.000 correspondientes, para ver lo visualizado."
- "Si por alguna razón DolarHoy se cae, etc., en el día el fallback es manual."
- "Ya no se pide cotización del dólar para ese pago, sino que ya el dólar que se guardó cuando se puso la seña y su fecha, ese es el dólar de cotización del contrato."

## Qué se hizo

1. **"Dólar del día" es el oficial venta del día de la seña,** aunque se cargue después. Si a la seña se le cambia el día, el número cambia con él. Lo escrito a mano no se toca.
2. **El sistema sabe el dólar de cada día** (`calculadora/api/_dolar.php`, nuevo). Sale de dos lados:
   - lo visto: cada vez que `dolar.php` consigue el dólar lo deja anotado en el día de hoy (`bs-data/dolar/dias.json`, un renglón por día);
   - el historial público del oficial (argentinadatos.com, del mismo autor que dolarapi.com, que `dolar.php` ya usaba de respaldo), para un día que el sistema no vio. Lo que trae queda anotado.
   - Lo visto manda sobre el historial.
3. **Si de un día no hay dato, no se inventa.** "Dólar del día" queda apagado, la ventana lo dice y la cotización se escribe a mano. No se usa el de otro día.
4. **Una cotización guardada dice lo que es.** "Dólar del día" solo si es la de su día. El servidor lo deja anotado (`sena.cot_dia`) cuando puede dar fe: la seña es de hoy, o el número es el oficial que tiene anotado de ese día. Si no, la ventana lo decide al abrir, comparando con el oficial de ese día: el mismo número es "Dólar del día"; otro número es "Manual", y el botón de al lado ofrece el del día.
5. **El dólar del contrato** (`bs_contrato_dolar()` en `_contratos.php`): la cotización de la seña; si no tiene, el dólar que el servidor anotó el día de la seña; si tampoco, el oficial anotado de ese día.
6. **Un pago ya no pide cotización: va al dólar del contrato.** En "Nuevo pago" no hay campo; dice "Dólar del contrato · el de la seña: 1.565 · USD 100 = $ 156.500". El servidor guarda el pago con ese dólar mande lo que mande la página. El campo aparece solo si el contrato no tiene dólar.
7. **Los pagos cargados al dólar del contrato siguen a la seña** (marca `cot_contrato`): si a la seña se le corrige la cotización, cambian con ella.
8. **Control dice los pesos de cada cobro en dólares,** con ese dólar, debajo del monto. También en el Exportar ("dólar a 1.575 = $ 315.000").

En el tablero no cambió nada: la seña que se tilda ahí es de hoy.

## Lo que NO se hizo

- **Ningún contrato ya cargado cambió sus números.** La seña de 1.575 sigue en 1.575 hasta que alguien la abre, toca "Dólar del día" (que ahora dice 1.565) y guarda.
- **Los pagos ya cargados con su propia cotización no cambiaron** (no llevan la marca). Si el dueño quiere que pasen todos al dólar de su seña, hay que hacerlo aparte: cambia saldos.
- **El total pesificado del contrato sigue sin mostrarse en ninguna pantalla** (`bs_contrato_pesificado()`, regla del 9/12). Lo que se usa desde hoy es el dólar, para los pagos y para los pesos de un cobro en Control.

## Lo que eligió quien lo hizo

1. **De dónde sale el dólar de un día pasado: el historial de argentinadatos.com.** El dueño nombró DolarHoy; DolarHoy no ofrece el dato de un día por fecha de forma que se pueda leer sola. Para el 2/11 los dos dan lo mismo.
2. **Que lo visto por el sistema mande sobre el historial.** El historial es una foto del día, no el cierre: para el 9/12 dio 1.645 y esa tarde el oficial pasó a 1.650.
3. **Que del día quede el último valor visto,** con la hora en que cambió. Dos señas cargadas el mismo día a distinta hora pueden llevar números distintos si el oficial se movió en el medio: cada una tomó el dólar de su momento.
4. **Que una seña de hoy se dé por buena sin comparar** ("es la de su día").
5. **Que el número guardado que no es el de su día se muestre como "Manual".** No se sabe si fue a mano; se sabe que no es el del día.
6. **Que a una seña de otro día, sin cotización y que no la necesita, no se le agregue nada sola.** El botón le ofrece la de su día.
7. **Con la seña escrita a mano, el dólar del contrato es ese número,** no el oficial del día de la seña. El dueño dijo "el dólar de la fecha de la seña" y también "el dólar que se guardó cuando se puso la seña": cuando no coinciden se tomó el guardado.
8. **Sin seña, el pago propone el dólar del día del pago** y se puede cambiar.
9. **Que el servidor pise la cotización que manda la página** cuando el contrato tiene su dólar. Una pestaña vieja no puede cargar un pago con el dólar de hoy.
10. **Que los pagos nuevos sigan a la seña si se le corrige la cotización,** y los viejos no.
11. **Cómo lo dice "Nuevo pago":** "Dólar del contrato · el de la seña: 1.565".
12. **En Control: los pesos debajo de los dólares, más chicos,** y solo en los cobros en dólares. Un cobro en pesos que fue a dólares sigue diciendo solo "dólar a 1.600".
13. **Que Control use el dólar del contrato para un cobro en dólares sin cotización propia** (un pago en dólares contra el total en dólares). El ejemplo del dueño tenía cotización.
14. **Quién puede pedir el dólar de un día:** quien ve la plata de los contratos o la del tablero.
15. **Que el respaldo de dolarapi.com siga** en `dolar.php` cuando DolarHoy no contesta (ya estaba). El dueño dijo "el fallback es manual": manual es lo que queda cuando no hay ninguna de las dos.

## Knowns

- Probado contra los datos de verdad el 10/12/2026: el historial da 1.515 / 1.565 para el 2/11 y 1.525 / 1.575 para el 16/11; `dolar.php` leyó 1.600 / 1.650 de DolarHoy y lo dejó anotado en el día.
- `dolardia.py`, 73 comprobaciones en el servidor: lo que se anota de cada día, `dolar-dia.php` (quién lo pide, qué contesta, el historial de mentira, las respuestas rotas), de qué día es la cotización de una seña, el dólar del contrato y los pagos.
- `rcdolardia.js`, 44 comprobaciones en pantalla: las dos señas del mismo día como las encontró el dueño, la seña cargada con fecha vieja, el día sin dato, los pagos, tablet y celular.
- Se adaptaron las pruebas que daban por hecho lo anterior: `rcsenacot.js` (47), `rcreparto.js` (66), `rcmiles.js` (27), `ingresos.js` (97), `ingresos.py` (90), `roles.py` (418).
- Las pruebas no salen a internet: el historial es un servidor de mentira.
- **Regresión completa después de entregar (10/12/2026): 89 pruebas, ninguna falla nueva.** 83 dieron igual que antes del cambio; 4 cambiaron solo en cuántas comprobaciones tienen, todas bien (`roles.py` 410 → 418, `rcreparto.js` 67 → 66, `rcsenacot.js` 46 → 47, `ingresos.js` 95 → 97); y las dos nuevas, `dolardia.py` (73) y `rcdolardia.js` (44), pasaron enteras. Las cuatro que fallan igual desde antes son del reloj de las pruebas, no del sistema.

## Known unknowns

- **Cuántas señas quedaron con el dólar de otro día.** Desde acá no se ve la base. Se reconocen al abrirlas: dicen "Manual" y el botón de al lado ofrece otro número.
- **Si el dueño quiere que los pagos ya cargados pasen al dólar de su seña.**
- **Si quiere sacar el respaldo de dolarapi.com.**
- **Con cuánto atraso llega el historial.** El 10/12 a las 3:50 terminaba en el 8/12; media hora después ya tenía el 9/12.
- **Qué hace Hostinger si el servidor no puede salir a argentinadatos.com.** Si no puede, de los días que el sistema no vio no hay dato y se escribe a mano.

## Unknown unknowns

- Un día en que el oficial se mueva mucho dentro del día (una devaluación): el número del día es el último que vio el sistema, y puede no ser el que el dueño tiene en la cabeza.
- Que argentinadatos.com cambie o desaparezca. No se cae nada: se pierde el dato de los días que el sistema no vio.
- Contratos donde la seña se cobró a un dólar acordado con el cliente: el dólar del contrato es ese, y los pagos van con ese.
