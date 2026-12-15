# Lo que sobra de un pago cargado para el otro total vuelve a su moneda

**Fecha:** 15/12/2026
**Quién decide:** el dueño (que estaba mal) y quien lo hizo (cómo se arregló)
**Estado:** hecho. Algunos detalles los eligió quien lo hizo: están numerados abajo y esperan su respuesta.

## Qué dijo el dueño

- Con la captura de la caja de cobros de un contrato: "¿Esto está bien? ¿Veo un error grave acá?"
- Al rato, con otra captura del mismo contrato: "Ahora se arregló."

## Qué mostraba la captura

- **El contrato:** USD 458 + $ 267.377.
- **Los cobros:** una seña de $ 70.000, en transferencia, con su dólar a $ 1.570, y un pago de USD 300 en efectivo, cuyo renglón decía "a $ 1.570 = $ 471.000".
- **El resumen:** Total $ 986.437 = USD 628,30; Cobrado $ 267.377, 27 %; Falta USD 458 = $ 719.060.
- **Qué estaba mal:** el pago de USD 300 estaba guardado para descontarse de los pesos (`aplica: ARS`). Lo más probable es que se haya cargado cuando el contrato todavía no tenía total en dólares, y después el total pasó a dólares y pesos.
  - La cuenta lo mandaba entero a los pesos: $ 471.000, contra $ 197.377 que faltaban ahí.
  - Los $ 273.623 que sobraban quedaban "a favor" en pesos, mientras los USD 458 seguían sin tocar.
  - El resumen no muestra un "a favor" mientras se debe la otra moneda, así que "Cobrado" decía el total en pesos ($ 267.377) y no lo que entró ($ 541.000).
- **La segunda captura** ya estaba bien: Cobrado $ 541.000, 55 %; Falta $ 445.437 = USD 283,72, y el renglón del pago decía solo "Efectivo".
  - Ese pago ya no se descontaba de los pesos. Lo más probable es que lo hayan borrado y cargado de nuevo.
  - Corregirlo con el lápiz no lo habría cambiado, porque al corregir un pago se conserva a qué total iba mientras siga en su moneda (regla del 14/12/2026).

## La regla que no se cumplía

La del 8/12/2026 (dueño: "pagó seña más grande, pero en vez de aportar al total me dice que tengo a favor; no debería ser así") dice que cada cobro cubre primero lo que falta en su moneda, y que lo que sobra se descuenta del otro total. Recién lo que pasa de los dos queda "a favor".

Ese día quedó una excepción: un cobro cargado para descontar del otro total iba entero al otro, "como siempre". Era el caso de un pago en dólares contra un contrato solo en pesos. Si después el contrato suma dólares y el pago pasa de lo que falta en pesos, la excepción deja plata a favor en una moneda mientras se debe la otra. Es lo que la regla del 8/12 dice que no tiene que pasar.

## Cómo quedó

- **Un cobro cargado para el otro total va ahí, convertido, hasta lo que falta ahí.**
  - Si pasa de eso y en su moneda todavía se debe, lo que sobra vuelve a su moneda.
  - Si entra en lo que falta ahí, o en su moneda no se debe nada, va entero ahí, como siempre.
- **El caso de la captura, con el arreglo:**
  - de los USD 300, USD 125,72 cubren los $ 197.377 de los pesos;
  - USD 174,28 se descuentan de los dólares;
  - el resumen queda Total $ 986.437 = USD 628,30; Cobrado $ 541.000, 55 %; Falta USD 283,72 = $ 445.437. Es lo mismo que la segunda captura, sin haber tocado el pago.
- **El renglón del pago dice lo que pasó al otro total:** "Efectivo · USD 125,72 a $ 1.570 = $ 197.377". Es la forma que ya usaba un cobro que pasa de su total.
- **No se guarda nada distinto.** El reparto se calcula cada vez, así que los contratos que estaban así se corrigen solos, sin abrirlos.
- **La cuenta está en dos lugares, y se tocaron los dos:**
  - `repartir()` en `relacion-contrato.php`, que es la que se ve;
  - `bs_contrato_falta()` en `_contratos.php`, con la que el servidor sabe si un contrato está cobrado (el cierre impreso y los ingresos de Control).

## Lo que eligió quien lo hizo

1. **Que lo que sobra vuelva a su moneda solo si ahí todavía se debe.** Si en su moneda no se debe nada, va entero al otro y lo que pase queda a favor ahí, como hasta ahora. Así no cambia ningún contrato que no tuviera el problema.
2. **Hasta dónde va al otro total:** hasta lo que falta ahí en ese momento, en el orden en que se cargaron los cobros (la seña primero). Es el mismo orden que usa la regla del 8/12.
3. **El texto del renglón:** "USD 125,72 a $ 1.570 = $ 197.377", con la parte que pasó y lo que cubrió. Si no pasó nada al otro total, dice "dólar a $ 1.570", como un cobro con la cotización anotada que no convierte nada.
4. **Que se corrijan solos, sin preguntar,** los contratos que estaban así. No cambian datos guardados, solo cómo se cuentan.
5. **Que no se toque cómo se guarda un pago,** ni lo que hace el lápiz al corregirlo.

## Knowns

- **`reparto.js` compara la página y el servidor, antes y después, con 5.000 contratos armados al azar** (dólares, pesos, cobros cruzados con y sin cotización) **y 10 casos de borde.**
  - Antes del arreglo, 860 tenían plata a favor en una moneda mientras se debía la otra.
  - Después, 3.490 quedaron exactamente iguales. Los demás tenían ese problema o eran contratos cobrados de más, que siguen a favor por el mismo valor.
  - 418 pasaron de deber a pagados: lo que les sobraba en una moneda cubría la otra.
  - Ninguno que estaba pagado pasó a deber.
  - Con todos los cobros con su cotización, ninguno queda con plata a favor en una moneda y deuda en la otra.
  - La página y el servidor dicen lo mismo: si está pagado o no, en todos los casos. En 38 casos difieren medio centavo, por cómo redondea cada lenguaje, igual que antes del arreglo.
- **`plata-vuelve.mjs`** arma el contrato de la captura con los mismos números (datos de mentira), con el pago cargado como lo cargó el dueño. Comprueba:
  - el resumen, la barra, el renglón del pago y el saldo de arriba;
  - que no dice "a favor" ni "sin cotización" en ningún lado, tampoco en la planilla;
  - que un contrato solo en pesos con el mismo pago sigue igual que antes.

## Known unknowns

- **Cuántos contratos de producción estaban así.** La base no se ve desde acá. Los que estaban se corrigen solos al subir el arreglo, y en Control pueden aparecer entre los que terminaron de pagar.
- **Si prefiere que el renglón diga otra cosa.**

## Unknown unknowns

- **Un contrato que alguien ya corrigió a mano** (borrando el pago y cargándolo de nuevo, como el de la captura) no cambia: ya estaba bien.

## Resultado de las pruebas

- **`reparto.js`: 53 bien, ninguna mal.**
- **`plata-vuelve.mjs`: 17 bien, ninguna mal.**
- **`rc-vs-head.js`: 17 bien, ninguna mal.**
  - Abre cada contrato del banco con la página publicada (da018c8) y con la nueva, en la computadora y en el celular.
  - La ventana entera, resumen incluido, es idéntica en todos menos en el del caso, y la planilla queda igual.
  - En el caso, la publicada decía "Cobrado $ 267.377" y "Falta USD 458"; la nueva dice "Cobrado $ 541.000" y "Falta USD 283,72".
  - El "a favor" no se veía en la ventana: el resumen no lo muestra mientras se debe la otra moneda.
- **La regresión de "Plata", Control y los datos compartidos, en el mismo banco:** ninguna falla nueva.
  - `resumen-t` 10.359, `plata-t1` 87, `plata-t2` 60, `plata-t3` 65, `pulido-t` 288, `plata-mide` 1.022, `contraste2` 332, `marco-t` 60, `mide3` 225, `lupa-t` 922, `filtros-t` 989 y `coh-t` 5.072.
  - `datos-api` 48, `datos-rc` 59, `datos-mide` 306, `arreglos` 45, `sena-pesos` 43, `editar-pago` 57, `dolar-navegador` 21 y `pago-sin-fecha` 12.
  - Todas bien, ninguna mal.
- **Tres que no pasaron, y ninguna por este cambio:**
  - `igual-t`: 64 bien y 1 mal. Es la misma falla de las corridas anteriores ("contrato nuevo con seña en pesos, en efectivo"), que ya estaba antes de este cambio.
  - `barrido-arr`: 244 bien y 2 mal, en el contrato del banco que se retira. Esa prueba compara contra la página de antes del barrido del 14/12 (2a0794b). Desde entonces, la página cambió en dos commits: el del barrido, que la prueba descuenta, y el de la dirección que queda a la vista con "Se retira: Sí" (da018c8, ya publicado). Contra lo publicado, ese contrato es idéntico (`rc-vs-head.js`).
  - `barra-t`: se cae buscando el título de "Cobros" del 11/12, que el diseño del dueño reemplazó. Es una prueba vieja, que ya no corría en las regresiones de los días siguientes. Se sacó del corredor.
