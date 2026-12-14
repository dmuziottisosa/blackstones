# Tres arreglos del barrido

**Fecha:** 14/12/2026
**Quién decide:** el dueño
**Estado:** hecho. El dueño pidió un barrido de errores superficiales y, de la lista, eligió tres: "1, 2, 4 entonces". Varios detalles los eligió quien lo hizo: están numerados abajo y esperan su respuesta.

## Qué dijo el dueño

- **"Busca errores superficiales."** Se recorrieron las ocho pantallas del sistema (Relación-Contrato, tablero, calendario, Control, Presupuestos, Stock, Usuarios y la calculadora) en computadora, notebook, tablet y celular, en claro y en oscuro. También se abrió la ventana de cada contrato del banco de pruebas, con la seña y un pago abiertos. Salieron cuatro puntos y tres menores.
- **"1, 2, 4 entonces."** Los otros no se tocaron:
  - el menú de arriba, que salta unos píxeles al pasar de una pestaña a otra;
  - en Control, la lista de "Para la carpeta física", que corta el último nombre por la mitad;
  - en el calendario, el tilde violeta que queda solo en el renglón de abajo con un nombre largo;
  - en Presupuestos, las fechas "10 - dic - 26" y los "..." en vez de "…".

## Los tres arreglos

### 1. "Cobrado" y "Falta" del resumen de "Plata" ya no se corren unos pesos

**El problema.** Pasaba cuando hay pesos que van al total en dólares, o dólares que hay que decir en pesos. El resumen de los cobros redondeaba al centavo los dólares que faltan y después los multiplicaba por el dólar del contrato, así que el redondeo se multiplicaba: medio centavo de dólar a $ 1.537 son casi $ 8. En una captura del dueño, "Cobrado" decía unos pesos más de lo que entró, con centavos, y "Falta" lo mismo de menos. La planilla, en cambio, decía bien lo que entró, así que el mismo dato aparecía con dos números.

Un ejemplo inventado: un contrato de USD 1.800 + $ 250.000, con la seña de $ 100.000 al dólar 1.537 y un pago de $ 1.111.111. Antes decía "Cobrado $ 1.211.116,84" y "Falta USD 1.174,68 = $ 1.805.483,16". Ahora dice "Cobrado $ 1.211.111", que es lo que entró, y "= $ 1.805.489". El total sigue siendo $ 3.016.600, y Total = Cobrado + Falta.

**Cómo quedó.** Para pasar lo que falta a la otra moneda, el resumen usa lo que falta sin redondear, y redondea solo lo que muestra. Lo que se dice en dólares no cambió ("Falta USD 1.174,68"), y tampoco si se debe o no, el porcentaje, la barra ni lo que queda a favor. No cambió ningún saldo, ni la cuenta (`repartir()`), ni el servidor, ni la franja de arriba, ni la planilla.

### 2. Sin el "1.575" gris en los campos del dólar

**El problema.** El campo de la cotización de la seña y el de "Nuevo pago", vacíos, mostraban un "1.575" gris de ejemplo. Se leía como una cotización guardada. Además, 1.575 fue el oficial de mediados de noviembre: el mismo número que el 10/12/2026 armó la confusión de las dos señas del 2/11 ("¿cómo el mismo día tiene 2 USD diferente?").

**Cómo quedó.** Vacíos, los dos campos no muestran nada. El mismo "1.575" estaba en el campo del dólar de la seña del tablero, que es también la ventana que abre la ficha del calendario: se sacó igual.

### 4. En Control, ningún renglón de un recordatorio empieza con "·"

**El problema.** En el celular, el link del recordatorio ("Ver la ruta →") bajaba de renglón con su punto adelante: el renglón empezaba con "· Ver la ruta →". Lo mismo podía pasar con los puntos del detalle ("3 turnos · 1 de 3 confirmado · 2 sin hora"), con "· Hecho por …" y con los de la lista de fichas.

**Cómo quedó.**

- **El link:** si con su punto entra en el renglón, va como siempre ("… · Ver la ruta →"). Si no entra, baja entero a su propio renglón, sin el punto. Era la propuesta que se le hizo al dueño ("en pantallas angostas, el link iría en su propio renglón, sin el punto").
- **Los demás puntos** van pegados a lo de antes con un espacio duro, como ya iban en los ingresos del mes de la misma pantalla. Si el texto baja de renglón, el punto queda al final del de arriba, nunca al principio del de abajo.
- **En la computadora y en la tablet** se ve igual que antes, medido renglón por renglón contra lo publicado.

## Lo que eligió quien lo hizo (esperan al dueño)

1. **Lo que se dice en dólares sigue redondeado al centavo, y lo que se dice en pesos se calcula sin redondear.** Por eso "Falta USD 1.174,68 = $ 1.805.489" no es exactamente 1.174,68 × 1.537 (daría $ 1.805.483,16). Se eligió que el número en pesos sea el que cierra con el total y con lo que entró.
2. **Si se debe o no, el porcentaje y la barra se siguen calculando con lo redondeado,** como la franja de arriba, la planilla y el servidor. Así no hay un contrato que el resumen diga "Pagado" y la planilla no, o al revés.
3. **El campo del dólar, vacío, no muestra nada:** no se puso otro ejemplo ni un texto como "Escribí el dólar".
4. **En los recordatorios, el link baja entero y sin el punto, pero los puntos del texto quedan al final del renglón de arriba.** Para el texto se siguió la forma de los ingresos del mes; para el link, la propuesta que el dueño eligió.
5. **El arreglo vale para todos los anchos, no solo para el celular:** el link baja cuando no entra, en cualquier pantalla. En la computadora y en la tablet, con los recordatorios de hoy, no baja nunca.
6. **Se arreglaron de paso los otros puntos del mismo recordatorio** (el detalle, "Hecho por …" y la lista de fichas). El hallazgo era el del link.
7. **El "1.575" se sacó también del tablero.** El hallazgo, como se le contó, nombraba el campo de la seña y el del pago de la ventana del contrato; el de la seña del tablero apareció después, al buscar el mismo número en todo el sistema. Es el mismo defecto, y se le dijo en la entrega.

## Knowns

- **Qué aprobó:** "1, 2, 4". El 3 y los menores no se tocaron.
- **Qué cambió:** `presupuestos/relacion-contrato.php` (el resumen, en `cobCuenta()`, y los dos campos del dólar), `presupuestos/tablero.php` (el campo del dólar de la seña) y `presupuestos/reportes.php` (los recordatorios, en `recFila()` y `recAjustar()`). El servidor no cambió.
- **El 1 no cambió ningún saldo:** el resumen dice distinto solo en los contratos donde algo pasa de una moneda a la otra, y solo en los pesos de "Cobrado" y "Falta", como mucho $ 8,22 en las pruebas.

## Cómo se probó

Todo en el banco de pruebas, con contratos inventados.

- **La cuenta:** el ejemplo de arriba, a mano, y 6.000 contratos al azar cobrados como los cobra la página (la seña con el dólar del contrato, cada pago adonde lo manda "Nuevo pago"). En todos, "Cobrado" es lo que entró, pasado a pesos al dólar del contrato, y Total = Cobrado + Falta. En ninguno cambia si se debe, el porcentaje, la barra, el total, lo que queda a favor ni en qué moneda se dice cada cosa. Cambió el resumen de 2.480, como mucho $ 8,22. Con la cuenta de antes, 2.464 decían mal lo cobrado o lo que falta.
- **Cada contrato del banco, contra lo publicado** (la versión que el dueño subió el 14/12), en la computadora y en el celular. Fuera del resumen, la ventana es idéntica, campo por campo y botón por botón. El resumen cambia solo en los tres contratos que pasan pesos a dólares (uno armado como el de la captura, uno solo en dólares y el ejemplo de arriba), y siempre en un número, nunca en la forma.
- **Control, en siete anchos (de 1.500 a 320 px), contra lo publicado:** en la computadora, la notebook y la tablet, cada recordatorio mide y dice lo mismo. En el celular, lo publicado tenía renglones que empezaban con "·"; ahora, ninguno.
- **Recordatorios inventados más largos** (los dos prendidos, uno "Hecho" y uno sin detalle), achicando y agrandando la ventana sin volver a cargar, en 335 anchos: ningún renglón empieza con "·", el link nunca se parte ni se sale, y al volver a la computadora quedan como recién dibujados.
- **La ventana de la seña del tablero, contra lo publicado,** en la computadora y en el celular, en el tablero y en la ventana de la ficha del calendario: en pesos, en dólares con el dólar del día y con el campo vacío. Fuera del ejemplo, es la misma ventana y mide lo mismo; vacía, sigue sin guardar y pide la cotización; escrita, guarda la seña en dólares con su cotización. En todo el sistema no queda un campo con un dólar de ejemplo.
- **Las pruebas de siempre**, sobre los mismos archivos del commit.

## Known unknowns

- **No se probó en Safari ni en Firefox.** Acá solo hay Chromium. Donde no esté la medición del ancho de la lista (`ResizeObserver`), el link se vuelve a acomodar al cambiar el tamaño de la ventana.
- **Si el dueño prefiere ver los dólares de "Falta" con más precisión** para que la multiplicación le dé exacto. Hoy van al centavo, como en todo el sistema.

## Unknown unknowns

- Otra pantalla que pase dólares a pesos después de redondear, y que no se miró en el barrido.
