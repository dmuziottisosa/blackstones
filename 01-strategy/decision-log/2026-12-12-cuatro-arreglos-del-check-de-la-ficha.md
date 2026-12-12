# Cuatro arreglos del check de la ficha

**Fecha:** 12/12/2026
**Quién decide:** el dueño
**Estado:** hecho. El dueño aprobó cuatro de los siete hallazgos del check ("1, 5, 6, 7") y pidió que sean arreglos limpios. Varios detalles los eligió quien lo hizo: están numerados abajo y esperan su respuesta.

## Qué dijo el dueño

- "¿Puedes hacer usted un check de la lógica de la ficha, integral y completo?" Se leyó entero el servidor de los contratos y la ventana del contrato, y cada sospecha se probó en el banco de pruebas, con contratos inventados. Salieron siete hallazgos.
- **"1, 5, 6, 7."** Los otros tres (2, 3 y 4) no los aprobó: siguen como estaban.
- **"Tiene que ser fixes limpios, que no rompan nada."**
- En el mismo mensaje preguntó: "¿Qué piensas de que, para que archive, en Relación-Contrato debe figurar pagado completo?". Es una pregunta: no se tocó nada del archivado. La respuesta se le dio en la entrega.

## Los cuatro arreglos

### 1. Lo que cambió en otra pantalla mientras la ventana estaba abierta no se pierde

**El problema.** "Guardar" en una ventana del contrato abierta desde antes mandaba todo lo que la ventana tenía, y el servidor lo escribía encima. Si mientras tanto había llegado una seña del tablero, el contrato quedaba sin seña. Lo mismo pasaba con el renglón "Tablero: ..." de la nota y con el N° que cambió en "Editar obra". No volvían solos: el contrato ya había anotado que esa seña y esa nota estaban vistas. La lista decía "Seña distinta en el tablero", con un texto que confundía ("ya venían distintas").

**Cómo quedó.** Con "Guardar", la ventana manda también con qué seña, nota y N° se abrió (`base`). El servidor compara con lo que tiene guardado:

- **La seña:** si la guardada ya no es la de la ventana, queda la guardada. Con ella, la fecha del contrato es la de esa seña, por la regla de siempre.
- **La nota:** si la guardada cambió y en la ventana no se tocó, queda la guardada, tal cual. Si en la ventana se escribió, queda la de la ventana, sin los renglones que afuera se sacaron y con los que afuera se agregaron, al final. Lo escrito en la ventana no se pierde.
- **El N°:** si cambió afuera y en la ventana no se tocó, queda el de afuera.
- **El aviso lo dice:** "Mientras la ventana estaba abierta, la seña cambió en otra pantalla: quedó lo de allá." Con la nota escrita en la ventana: "... la nota cambió en otra pantalla: quedó con lo de allá y lo escrito acá."
- **Desenlazar** con la página abierta desde antes también manda la base: ya no borra la seña que llegó después.
- **Sin base** (otra pantalla o una pestaña vieja), el guardado es como antes.

### 5. Una seña o un pago de un día que todavía no llegó no se cargan

**El problema.** Una seña o un pago con fecha del futuro se aceptaban. La seña además se llevaba el contrato a ese mes: con un año de más al tipear, el contrato pasaba a diciembre de 2027 y desaparecía del mes en que estaba.

**Cómo quedó.** Lo rechaza el servidor, con "La fecha de la seña es de un día que todavía no llegó. Corregila." (y lo mismo para el pago). Mira tres cosas: la seña que se registra, el pago que se agrega y la seña de un contrato nuevo.

Al guardar un contrato que ya existe, el servidor solo mira la seña si cambió de día. Así, una seña que ya quedó guardada con un día futuro no traba el guardado.

La ventana no lo mira por su cuenta: el aviso es el del servidor, en el mismo lugar y con el mismo texto. La primera versión le ponía tope a los campos de fecha y la ventana avisaba antes de mandar, con el "hoy" de la página. Ese "hoy" se renueva solo al cargar la lista, así que en una página abierta desde el día anterior frenaba un pago de hoy. Se sacó antes de entregar.

### 6. La cotización puesta a mano en una seña en pesos no se pierde

**El problema.** Una seña en pesos más grande que el total en pesos lleva su cotización: lo que sobra va a los dólares.

Si después de la medición subía el total en pesos y se guardaba, la cotización se borraba, y con ella el dólar del contrato. Los pagos ya cargados conservaban su dólar, pero un pago nuevo iba a otro.

**Cómo quedó.** En un contrato que ya existe, la cotización escrita a mano de la seña viaja siempre con "Guardar". La cuenta no cambia: si nada pasa del total de su moneda, la cotización no se usa.

**La que se tomó sola no cambió.** La cotización que la ventana toma sola ("Dólar del día") se sigue yendo cuando la cuenta deja de necesitarla, como desde el 8/12/2026 ("la que escribe una persona no se toca", decía ese decision log). Es el oficial de su día, que el sistema tiene anotado, así que el dólar del contrato no cambia. La primera versión de este arreglo conservaba las dos; la regresión lo encontró (una prueba anterior esperaba que la del día se fuera) y se achicó a la escrita a mano.

### 7. Un contrato borrado va siempre a la papelera

**El problema.** El servidor aceptaba "definitivo", que borraba un contrato de verdad sin pasar por la papelera. Ninguna pantalla lo mandaba, pero cualquiera con permiso de editar contratos podía pedirlo.

**Cómo quedó.** "Definitivo" ya no existe. Solo los renglones de prueba se borran de verdad, como antes.

## Lo que eligió quien lo hizo (esperan al dueño)

1. **La seña que cambió afuera gana entera.** Si en la ventana se había tomado sola la cotización del día (porque la cuenta la necesitaba), esa cotización no se guarda: se vuelve a proponer al abrir el contrato de nuevo.
2. **Qué cuenta como "otra seña":** el monto, la moneda, el día, la cotización y cómo se pagó.
3. **Cómo se unen las notas.**
   - Si en la ventana no se tocó la nota, no se unen: queda la de afuera, tal cual.
   - Se compara renglón por renglón, sin mayúsculas ni espacios de más.
   - Los renglones que llegaron de afuera van al final.
   - Si la nota unida pasa de 4.000 letras, se guarda la de la ventana, como antes, y lo de afuera se pierde. No pasó nunca en las pruebas.
4. **El N° escrito en la ventana gana sobre el que cambió afuera.** Solo queda el de afuera si en la ventana no se tocó.
5. **El texto del aviso.**
6. **Qué se compara: solo la seña, la nota y el N°.** Si dos personas cambian a la vez otro dato del mismo contrato (los totales, las medidas, "Se retira"), gana el último que guarda, como antes. El nombre, el teléfono, la dirección, el material y la pileta ya quedaban como la ficha.
7. **La fecha del contrato sin seña sigue sin tope:** se puede poner un día que todavía no llegó. El hallazgo era de la seña y del pago.
8. **Al guardar un contrato que ya existe, la fecha de la seña se mira solo si cambió.** Una seña que ya quedó con un día futuro se corrige abriéndola. Si se la abre para cambiar otra cosa, la ventana pide corregir la fecha antes de guardarla.
9. **Los campos de fecha no tienen tope y la ventana no mira la fecha:** lo mira el servidor. El calendario del campo deja elegir un día que todavía no llegó, y el aviso sale al tocar el botón.
10. **Lo que ya está cargado no se tocó.** Si algún contrato quedó con una fecha futura por este error, sigue en ese mes hasta que alguien le corrige la seña. Desde acá no se puede ver si hay alguno.
11. **Qué cotización cuenta como "escrita a mano":** la que la ventana muestra como "Manual". Eso incluye las viejas, guardadas antes de que se anotara de dónde salía. También las que se tomaron como "Dólar del día" antes del 10/12/2026, cuando ese botón ponía el dólar del día en que se cargaba la seña.

## Knowns

- **Qué aprobó:** "1, 5, 6, 7". Los hallazgos 2, 3 y 4 no se tocaron.
- **Qué cambió:** `calculadora/api/contratos.php` y `presupuestos/relacion-contrato.php`. No cambió ninguna cuenta (`repartir()` y `bs_contrato_falta()` siguen igual), ni el tablero, ni el calendario, ni Control.
- **Lo que reescribió el servidor sin cambiar nada:** la forma de la nota y la del N°, que ahora viven en dos funciones (`bs_contrato_nota_normal()` y `bs_contrato_nro_forma()`). Se comprobó con 23 casos que dan lo mismo que el código anterior.
- **Dónde vive el arreglo 1:**
  - En el servidor: el guardado (`editar`), con `bs_contrato_sena_igual()` y `bs_contrato_nota_unir()`.
  - En la página: `baseDe()` y `F.base`. La base se manda en `guardar()` y en `desenlazar()`.

## Cómo se probó

Todo en el banco de pruebas, con contratos inventados.

- **Una prueba nueva, de 45 controles.** Cubre:
  - la seña, la nota y el N° que cambian en otra pantalla con la ventana abierta;
  - la nota escrita en la ventana mientras llega o cambia el renglón del tablero, y que después el renglón se siga reemplazando y borrando como siempre;
  - la nota sin tocar, que queda tal cual aunque en otra pestaña le hayan metido un renglón en el medio;
  - desenlazar con la página vieja;
  - el guardado común, que sigue guardando la cotización del día que propone la ventana, y que esa cotización se siga yendo cuando deja de hacer falta, sin cambiar el dólar del contrato;
  - la cotización manual al subir el total en pesos;
  - las fechas, por el servidor y en la ventana, también con una página abierta desde el día anterior;
  - la papelera.

  Contra el nuevo código pasan los 45. Contra el anterior no pasan 28: 25 fallan y 3 no llegan a correr, porque el caso se corta. Son justo los de lo arreglado. Los 17 que pasan con los dos son los que miran que lo demás siga igual, entre ellos que la cotización del día se siga yendo.
- **Las funciones del servidor, solas:** 46 casos. 23 de ellos comparan la nota y el N° con el código anterior.
- **Las pruebas de siempre:** 20 pruebas y 22.240 controles, todos bien, sobre los mismos archivos del commit. Cubren los renglones y la ventana contra la página publicada, el resumen, los filtros, el contraste, "Plata", el contrato abierto desde Control, los datos compartidos entre la ficha y el contrato, y las medidas en catorce anchos.
- **Lo que la regresión frenó antes de entregar:** la cotización del día en el arreglo 6 y el tope de fecha con una página de ayer en el arreglo 5. Los dos están contados arriba.
- **En el servidor de pruebas no quedó ningún aviso de PHP.**

- **Lo que se vio de paso y no se tocó:** una página abierta desde el día anterior propone en "Nuevo pago" la fecha de ese día, porque el "hoy" de la página se renueva solo al cargar la lista. Ya pasaba antes de estos arreglos.

## Known unknowns

- **Si algún contrato real quedó con una seña o un pago del futuro.** Desde acá no se ve la base.
- **Cuántas veces pasa lo de la ventana abierta.** Pasó en el banco de pruebas; en la operación real depende de cuánto tiempo queda abierta una ventana mientras otro trabaja en el tablero.
- **Si prefiere que gane el N° del tablero aunque en la ventana se haya escrito otro.**
- **No se probó en Safari ni en Firefox.** Acá solo hay Chromium.

## Unknown unknowns

- Algo que escriba un contrato mientras su ventana está abierta y que no sea la seña, la nota o el N°: una pantalla nueva, o una que no se miró en el check.
- Un contrato viejo con datos de antes, con una forma que las pruebas no tienen.
