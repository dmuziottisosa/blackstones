# La seña en pesos también lleva su dólar

**Fecha:** 14/12/2026
**Quién decide:** el dueño
**Estado:** hecho. Lo pidió el dueño. Varios detalles los eligió quien lo hizo: están numerados abajo y esperan su respuesta.

## Qué dijo el dueño

"En la página relación contrato. Si la seña fue en pesos debo poder poner también el dólar del día o manual. Pues el día de la seña es el día del cambio dólar del contrato."

Es la regla del 10/12/2026 ("todo toma el dólar de la fecha de la seña") llevada a la seña en pesos: si el dólar del contrato es el del día de la seña, también una seña en pesos tiene que poder decir cuál es.

## Qué había antes

- **En la ventana del contrato**, los botones "Dólar del día" y "Manual" de la seña aparecían:
  - siempre, con la seña en dólares (8/12/2026);
  - con la seña en pesos, solo cuando la cuenta necesitaba la cotización: el contrato está en dólares (la seña cruza de moneda), o la seña pasa del total en pesos y el contrato tiene también dólares.
- **El servidor ya la aceptaba y ya la usaba.** `bs_contrato_dolar()` mira primero la cotización de la seña, en cualquier moneda, y `bs_contrato_cambio()` la guarda aunque la seña sea en pesos.
- **Lo que faltaba era la pantalla:** no la mostraba y, al guardar el contrato, la dejaba afuera. La escrita a mano se quedaba desde el 12/12/2026 (arreglo 6); la de "Dólar del día" se iba cuando la cuenta no la necesitaba.
- **Una seña en pesos sin cotización ya tenía dólar del contrato:** el que el servidor anota solo cuando la seña es de hoy (`dolar_dia`) o, si no, el oficial que el sistema tiene de ese día. Lo que no se podía era verlo en la seña ni corregirlo a mano.

## Cómo quedó

- **Con la seña en pesos, el recuadro de la seña muestra los dos botones y el campo**, igual que con la seña en dólares. "Dólar del día · 1.538" es el oficial venta del día de la seña; "Manual" deja escribirlo.
- **"Dólar del día" viene elegido** en los mismos casos que en dólares: al cargar o cambiar la seña en esa ventana, cuando la seña es de hoy y cuando la cuenta la necesita. A una seña de otro día que no tiene cotización ni la necesita no se le pone nada sola.
- **Debajo dice para qué es.**
  - Sin número: "· opcional: es el dólar del contrato".
  - Con número: "· $ 300.000 = USD 195,06. Es el dólar del contrato".
- **Para no anotarla:** "Manual" y borrar el número.
- **Queda guardada con la seña y es el dólar del contrato.**
  - Con ella van los pagos que se convierten; los que llevan `cot_contrato` la siguen si se corrige.
  - "Nuevo pago" la dice: "Dólar del contrato · el de la seña".
  - El resumen de los cobros la usa para el total pesificado y para lo que falta en la otra moneda.
- **No cambia ninguna cuenta.** Si la seña no cruza de moneda ni pasa del total en pesos, la cotización no convierte nada.
- **"Guardar" ya no la deja afuera.** Se quedan la de "Dólar del día" y la escrita a mano. Lo único que se va es la que la ventana tomó sola porque la cuenta la necesitaba y todavía no se guardó, si en la misma ventana deja de hacer falta.
- **El renglón de la seña lo dice:** "· dólar a $ 1.538". El renglón de la planilla ya lo decía.
- **Ningún contrato ya cargado cambió.** Una seña en pesos sin cotización sigue sin cotización aunque se abra el contrato y se guarde, o se abra el lápiz de la seña y se cancele.
- **El servidor no cambió**, ni el tablero, ni el calendario, ni Control.

## Lo que eligió quien lo hizo (esperan al dueño)

1. **"Dólar del día" viene elegido en una seña en pesos nueva.** Es la regla del 9/12/2026 ("debe estar seleccionado como default el dólar automático del día en la seña") aplicada también a pesos. Por eso, desde ahora, casi toda seña en pesos que se registre en el contrato va a quedar con su dólar anotado. El número es el mismo que el sistema ya usaba como dólar del contrato, así que no cambia ninguna cuenta.
2. **Los textos de debajo:** "opcional: es el dólar del contrato" y, con el número, la seña pasada a dólares, con "Es el dólar del contrato" al final.
3. **La de "Dólar del día", una vez guardada en una seña en pesos, ya no se va al guardar el contrato** cuando la cuenta deja de necesitarla. Cambia lo que se eligió el 8/12/2026 y lo que dijo el arreglo 6 del 12/12/2026 ("la que se tomó sola se sigue yendo"). Si se fuera, la que se eligió en el recuadro se perdería en el siguiente "Guardar". El dólar del contrato es el mismo número en los dos casos.
4. **El renglón de la seña en la ventana dice "dólar a $ X"** también cuando la cotización no convierte nada.
5. **Control y el cierre impreso no se tocaron, y lo van a decir.** Un cobro con cotización ya decía "dólar a 1.538" en los ingresos del mes (y en la columna NOTA del Exportar) y "(cotiz. 1538)" en la hoja del cierre. Ahora lo van a decir también las señas en pesos que la tengan. El tilde "Anotado" no se cae: la cotización no es parte de lo que se compara para saber si un cobro cambió.
6. **El tablero no cambió:** la seña en pesos que se tilda allá no pide dólar. Es de hoy: el servidor anota el oficial de hoy y ese es el dólar del contrato, hasta que alguien le ponga otro en el contrato. Si el contrato ya tiene su cotización y llega del tablero otro monto en pesos, la cotización se queda (ya era así).
7. **No se completó ninguna seña ya cargada.** Las señas en pesos sin cotización siguen así. Se les pone abriendo el lápiz de la seña.

## Knowns

- **Qué pidió:** poder poner el dólar del día o uno manual en una seña en pesos, porque es el dólar del contrato.
- **Qué cambió:** solo `presupuestos/relacion-contrato.php`:
  - `pintarPagos()`: el recuadro, en el punto 2, y la cuenta, en el punto 3;
  - `registrarSena()`;
  - `datosForm()`.
- **El servidor no se tocó:** ya guardaba y usaba esa cotización (`bs_contrato_cambio()`, `bs_contrato_dolar()`).
- **Ninguna cuenta cambió:** `repartir()` y `bs_contrato_falta()` usan la cotización solo si el cobro cruza de moneda o pasa del total de la suya.
- **Nada de lo que hoy lee la cotización de una seña la toma como plata convertida.** Se revisó uno por uno: la cuenta de la página y la del servidor, el aviso "Seña distinta en el tablero", lo que la seña del tablero le pasa al contrato, Control, su Exportar y la hoja del cierre.

## Cómo se probó

Todo en el banco de pruebas, con contratos inventados.

- **Una prueba nueva, de 43 controles.** Cubre:
  - una seña en pesos de otro día, sin cotización: el recuadro ofrece las dos, sin elegir, y "Dólar del día" guarda el oficial de su día, sin cambiar las cuentas;
  - "Manual": el contrato toma ese dólar y un pago en dólares va con él;
  - la vuelta a "Dólar del día": el pago la sigue, y "Guardar" del contrato no la saca;
  - una seña en pesos de hoy, y un contrato nuevo: "Dólar del día · 1.500" viene elegido y se guarda;
  - una seña en pesos sin cotización: guardar el contrato, o abrir el lápiz y cancelar, no le agrega nada;
  - "Manual" y el campo vacío: se registra sin cotización;
  - la seña en dólares, con sus textos de siempre;
  - un contrato en dólares con la seña en pesos, donde la cotización sigue siendo obligatoria;
  - un contrato enlazado, al que le llega del tablero otro monto de seña y conserva su dólar.
- **Las pruebas de siempre: 21 pruebas y 22.285 controles.** Cubren los renglones y la ventana contra la página publicada, el resumen, los filtros, el contraste, "Plata", el contrato abierto desde Control, los datos compartidos entre la ficha y el contrato, los arreglos del 12/12 y las medidas en catorce anchos.
  - **Diez controles de cuatro pruebas esperaban lo de antes:** que una seña en pesos no ofreciera el dólar, que se guardara sin él, que su renglón no lo dijera y (el arreglo 6 del 12/12) que la del día se fuera al dejar de hacer falta. Se pasaron a la regla nueva y pasan. Las pruebas de antes quedaron guardadas al lado, para comparar.
  - **La que compara lo que se guarda contra la página publicada encuentra una sola diferencia, la buscada:** un contrato nuevo con seña en pesos ahora guarda el dólar del día (1.559, el 4/12 del banco de pruebas). Todo lo demás se guarda igual.
  - Todo lo demás pasa sin cambios.
- **El caso raro del tablero, probado:** con la seña en pesos y su "Dólar del día" anotado (1.538, del 1/12), en el tablero se destilda y se vuelve a tildar el 5/12 con otro monto. El contrato toma el día y el monto nuevos y se queda con 1.538, que la ventana muestra como "Manual", con "Dólar del día · 1.566" al lado. Sin dólar anotado, el dólar del contrato pasa solo al del 5/12. Ver "Known unknowns".
- **En el servidor de pruebas no quedó ningún aviso de PHP.**

## Known unknowns

- **Si quiere que "Dólar del día" venga elegido en pesos,** o que la cotización se anote solo cuando él la pone.
- **Si el "dólar a 1.538" de una seña en pesos le sirve en Control y en el Exportar,** o le hace ruido al contador.
- **Si quiere lo mismo en el tablero.**
- **Cuántas señas en pesos ya cargadas tienen una cotización escrita a mano distinta del oficial de su día.** Desde acá no se ve la base.
- **Qué tiene que pasar con el dólar cuando el tablero cambia el día de la seña.** Pasa si en el tablero se destilda la seña y se vuelve a tildar otro día con otro monto: el contrato toma el día nuevo y se queda con el dólar que tenía anotado. Ya pasaba con las señas en pesos que tenían cotización; ahora van a ser más. No se tocó el servidor porque no está claro qué es lo correcto. Si fue una seña nueva, el dólar tendría que ser el del día nuevo. Si fue una corrección del monto, el día de verdad es el viejo, y el dólar anotado es el que corresponde. La ventana lo deja a la vista: lo muestra como "Manual", con el del día nuevo al lado.
- **No se probó en Safari ni en Firefox.** Acá solo hay Chromium.

## Unknown unknowns

- Algo que se sume después y lea la cotización de una seña en pesos como señal de que se convirtió plata. Hasta ahora, casi siempre era eso. Lo que hoy la lee se revisó (ver "Knowns").
