# "Plata", con el diseño del dueño: la caja de cobros

**Fecha:** 11/12/2026
**Quién decide:** el dueño
**Estado:** hecho. El diseño es del dueño: lo trajo en un archivo propio ("creo que esto es lo que quiero; pulir micro micro detalles, pero es esto"). Se pasó a la ventana real del contrato y se adaptó a lo que el sistema ya tiene. Cada cosa que se adaptó la eligió quien lo hizo: están numeradas y esperan su respuesta.

## Qué dijo el dueño

El mismo día, después de ver publicada la barra en el título de "Cobros" (`2026-12-11-lo-cobrado-y-lo-que-falta.md`):

- "La estética no está mal, pero barra y registros de seña/pago están amuñuñados. ¿Qué tal si mejoramos, damos un respiro?"
- "La secuencia plata / barra / registro pago / registrador [seña/pago], como está actualmente, me parece legible y espectacular. Lo que hay que trabajar son las visualidades."
- "Hagamos algo: creá un html temporal mostrándome varias versiones." Y: "Me interesa que tengamos intercambios rápidos, html temporales de prueba por el chat, para luego aplicar en nuestra app real."
- Sobre una de las versiones: "Me encanta el orden extremo, estético, simétrico y visualmente claro."
- "Dame 8 versiones diferentes sin cambiar mucho la estructura, pero sí mejorando el orden general, la simetría, lo compacto, la legibilidad; que el ojo humano lo vea y sienta las separaciones, el orden, las líneas."
- Apartó tres finalistas ("en cajas", "en marco" y "hoy") para trabajarles "la barra, la simetría, el microdetalle, la respiración".
- Y después mandó un archivo suyo, con dos capturas: **"Creo que esto es lo que quiero. Pulir micro micro detalles. Pero es esto. Adelante."** Y enseguida: **"Claro: procesarlo y adaptarlo."**

Las tandas de propuestas fueron páginas de prueba sueltas, que no tocaban el sistema. No están en el repo. Su archivo tampoco: queda afuera, como todo lo que sube.

## Cómo quedó

La secuencia no cambió: los dos totales, los cobros y el recuadro para registrar. Cambió la forma.

- **Los cobros van en una caja.** Arriba, el resumen, en dos columnas espejadas: a la izquierda "Cobrado", con el porcentaje en grande y, debajo, la plata; a la derecha "Falta", con lo que falta en grande y, debajo, lo mismo en la otra moneda. Debajo, la barra, de borde a borde: es la raya que separa el resumen de la lista. Después, un renglón por cobro.
- **Cada renglón tiene cinco columnas, que miden lo mismo en todos:** qué es ("Seña", "Pago"), el día, el detalle, el monto y el botón. La seña lleva un lápiz (editar) y cada pago una cruz (borrar): dos botones iguales.
- **"Falta cómo se pagó"** va en una pastilla ámbar, en el detalle de la seña.
- **El recuadro para registrar:** el título, los tres campos (Monto, Cómo, Fecha), del mismo ancho, y un pie con la aclaración a la izquierda y el botón a la derecha.
- **En el celular:** el resumen igual; cada cobro en dos renglones (arriba qué es, el día y el monto; abajo el detalle); los dos totales, lado a lado.
- **Con todo pagado,** la columna de la derecha dice "Saldo · Pagado" y, debajo, "Sin nada pendiente".

Lo que dice el resumen es lo que decía el título desde esa mañana: una sola barra para todo el contrato, lo que falta en las dos monedas al dólar del contrato, y nada convertido si el contrato no tiene dólar. Lo nuevo es "Cobrado", que ahora dice también la plata.

El detalle está en `04-operations/relacion-contrato.md`, "Plata: la caja de cobros, con el diseño del dueño".

## Lo que se adaptó, y lo eligió quien lo hizo

Su archivo era una muestra suelta, con medidas propias. Al pasarlo a la ventana se respetó la forma y se tomó del sistema todo lo que el sistema ya tenía resuelto. Esto no lo dijo él:

**Medidas y colores**

1. **Los campos son los de toda la ventana:** 45 px de alto (46 en tablet y celular) y esquina de 6. En su archivo medían 44 y tenían esquina de 10. Con los suyos, los campos de "Plata" quedaban distintos de los de "Cliente", "Contrato" y "Obra", que están arriba y abajo.
2. **Los rótulos en mayúsculas son los de la ventana** (10 px). En su archivo, 11.
3. **Las dos cajas llevan la esquina de las tarjetas de la página** (10 px; en su archivo, 12) y sus 20 px de aire (16 en el celular), como él las dibujó. Son las únicas dos cajas de la ventana que no siguen la medida de las demás (esquina de 6 y 12 px de aire): es su diseño.
4. **Los botones del lápiz y de la cruz:** 36 px, como en su archivo, con la esquina de los campos de la ventana (6; en su archivo, 10).
5. **Los colores salen de los que el sistema ya tiene,** que además existen en oscuro: su archivo solo tenía la versión clara.
   - El fondo del recuadro para registrar es el de los otros recuadros de la ventana.
   - La pista de la barra es la de la barra de cada renglón de la planilla.
   - **Las rayas entre un cobro y otro van en el color de las rayas de la lista publicada, más oscuro que el de su archivo.** Con el suyo medían 1,2 a 1, lo mismo que medían las rayas que el dueño no veía el 20/11/2026 ("no se nota la separación de una fila de otra"); la regla desde ese día es que lo que separa se tiene que ver. Miden 1,71 a 1 en claro y 1,88 en oscuro.
   - El borde de las dos cajas es el de su archivo, que es también el borde de todos los campos: 1,34 a 1 en claro y 1,26 en oscuro.
6. **El aire se mide de la letra, no del renglón** (como en el recuadro del tablero, ese mismo día). Para que de la letra al borde haya lo mismo arriba que a los costados, el resumen lleva 16 px arriba y abajo en lugar de 20, y el recuadro, 4 px menos arriba. Medido: 20 px por los cuatro lados en la computadora y 16 en el celular.
7. **"Seña" y "Pago" apoyan en la misma línea que el día.** Centrados, como en su archivo, quedaban un punto y medio más arriba, por ser una letra más chica.
8. **Los tres campos del recuadro miden lo mismo** (tercios, como los dibujó), pero el del medio no baja de 176 px: es lo que necesita para mostrar entera su opción más larga, "Punto de venta". Solo se nota entre 640 y 675 px de ancho.

**El resumen**

9. **Qué dice "Cobrado" en plata.** Él dibujó un caso: un contrato con dólares y pesos, todo dicho en pesos. Los demás:
   - con un solo total, lo cubierto en la moneda del contrato (un contrato en dólares con la seña en pesos dice "USD 750");
   - con dólares y pesos, todo junto en pesos, al dólar del contrato, como lo dibujó;
   - con dólares y pesos y sin dólar del contrato, lo cubierto de cada total, uno más el otro: no se convierte nada;
   - con todo cobrado en un contrato con dólares y pesos, los dos totales como son ("USD 2.400 + $ 1.800.000"). El total pesificado no se muestra (regla del 9/12/2026).
10. **Que la columna de "Cobrado" mida lo que pide y "Falta" se quede con el resto.** En su archivo eran dos mitades; así, en el celular, un monto largo tiene lugar. Se siguen viendo espejadas: una escribe desde la izquierda y la otra desde la derecha.
11. **Qué pasa cuando no entran lado a lado** (un celular con montos largos): primero los dos números grandes se achican juntos, hasta 16 px; si no alcanza, cada monto va en su renglón; si ni así, "Falta" baja debajo de "Cobrado". Lo hace `cobAjustar()`.
12. **Sin total:** "Cobrado" dice lo que entró y, a la derecha, "Saldo · Sin total". No hay porcentaje ni barra: queda una raya.
13. **A favor:** "Saldo · Pagado" y, debajo, "$ 8.575 a favor".

**Los renglones**

14. **En el celular el monto va arriba, con el día, y el detalle abajo, a todo el ancho.** En su archivo el monto iba al costado de los dos renglones; en la ventana, que es más angosta que su muestra, al detalle le quedaban 129 px y "Falta cómo se pagó" no entraba.
15. **En el celular los días arrancan todos en la misma línea:** "Seña" y "Pago" ocupan el mismo ancho (uno mide 30 px y el otro 31).
16. **Si en algún cobro el día no entra al lado de "Seña" o "Pago", baja en todos.** Pasa en un celular de 320 px, o en uno de 360 con un cobro de diez millones. Un renglón partido y los demás no se lee como un error. Lo hace `pagAjustar()`. En los celulares de menos de 380 px las partes del renglón van a 8 px en lugar de 12: con 12, en uno de 360, un cobro de un millón ya no dejaba lugar para el día.
17. **La pastilla "Falta cómo se pagó" no agranda el renglón** en el celular: el cobro que la lleva mide lo mismo que los demás.
18. **El lápiz y la cruz miden 36 px y se tocan en 44.** Los dos tienen nombre para quien no los ve ("Editar la seña", "Borrar este pago").
19. **Donde la ventana decía 'tocá "Editar"', ahora dice "el lápiz de la seña"** (dos avisos). El botón ya no tiene esa palabra.

**El recuadro**

20. **En el celular los tres campos van uno debajo del otro,** como estaban. En su archivo, el monto iba solo y "Cómo" y la fecha lado a lado; con medio ancho, "Cómo" cortaba sus opciones ("Efectivo U…", "Punto de …").
21. **La aclaración del pie de "Nuevo pago"** ("Dólar del contrato: $ 1.600, el de la seña. USD 100 = $ 160.000.") es de su diseño. Aparece cuando el pago va al dólar del contrato; ahí el renglón que antes lo decía, arriba del botón, ya no se muestra. Sin dólar del contrato sigue apareciendo el campo de la cotización, como siempre.
22. **El pie de la seña, como el pie de la ventana:** "Quitar la seña" a la izquierda; "Cancelar" y "Guardar seña" a la derecha. Antes iban al revés.
23. **"USD · sin anotar"** en lugar de "Dólares · sin anotar" (la opción de "Cómo" de una seña vieja en dólares). La frase larga no entraba en el campo; en la página publicada ya quedaba cortada, por un pixel.
24. **En las cuentas del recuadro, el "=" no queda solo al final de un renglón:** baja con su monto.
25. **En un celular de 320 px, "Manual" baja debajo de "Dólar del día · 1.461"** en lugar de salirse del recuadro. Ya pasaba en la página publicada.

## Knowns

- **Qué pidió:** sus mensajes, citados arriba. La forma es la de su archivo.
- **No cambió ninguna cuenta ni el servidor.** Lo único que cambió es `relacion-contrato.php`. La cuenta de siempre (`repartir()`), "Total", "Cobrado" y "Saldo" de arriba de la ventana, y todo lo que hace cada botón siguen igual.
- **Lo que dice cada cobro no cambió por una letra.** Se comparó contra la página publicada, con diecinueve casos en siete anchos: qué es, el día, el detalle y el monto. Cambia la forma: la pastilla y los dos botones.
- **Lo que se probó,** sobre el sistema corriendo en un banco de pruebas, con contratos inventados: ver "Cómo se probó", abajo.
- **Solo Chromium.** Ver "Known unknowns".

## Cómo se probó

Sobre el sistema corriendo en un banco de pruebas (los archivos del repo, con contratos inventados), con Chromium. La última corrida, entera, sobre la página que se entrega: **15.168 comprobaciones, ninguna falla.**

- **Lo que dice cada cobro, contra la página publicada (1.887).** Diecinueve casos en siete anchos (de 1.500 a 320 px), 203 renglones: qué es, el día, el detalle y el monto, letra por letra. Además: ningún monto partido, nada se sale de su caja y los renglones miden lo mismo.
- **El resumen (8.669).** La cuenta en dieciséis casos con números hechos a mano, también lo cobrado en plata. Lo que se dibuja en cada uno, en claro y en oscuro y en seis pantallas: el texto, el contraste, el espejo de las dos columnas, que las columnas de la lista caigan a plomo y la forma del renglón. El dólar del contrato que llega tarde. Los 23 contratos sembrados. La barra de cada renglón de la planilla. La ventana abierta sola, como desde Control.
- **Las medidas de "Plata" (1.022).** Catorce anchos, de 1.500 a 320 px, en cada estado del recuadro: nada se sale, ningún texto queda cortado ni partido, el selector muestra entera su opción y la fecha entra.
- **Lo que hace "Plata" (212, en tres pruebas).** Registrar, corregir y quitar la seña; los avisos; el pago sin seña; el contrato nuevo; la cotización con sus dos caminos; el dólar del contrato en los pagos; la seña que llega del tablero; los contratos viejos con las dos fechas distintas; el Operador; la ventana abierta desde Control; y, en el celular, que el lápiz y la cruz se toquen en 44 px.
- **De punta a punta, contra el servidor (19).** En un contrato que debe, se cobra en la otra moneda justo lo que "Falta" dice después del "=", y queda sin deuda; se borra ese pago y vuelve a decir lo de antes.
- **El contraste de todo el texto (312),** en claro y en oscuro, computadora y celular.
- **Que el resto de la ventana no se movió (1.445, en tres pruebas):** los campos, las cajas, las secciones y los respiros medidos el 10 y el 11/12.
- **Que guardar un contrato deja en el servidor lo mismo que antes (65):** los mismos pasos en una copia de la página de antes del 10/12 y en la nueva, y se compara lo que quedó guardado.
- **Lo que no se tocó y se volvió a correr:** los filtros (989), el contrato abierto desde Control (60) y los datos compartidos con la ficha, en el servidor, el tablero, el calendario y el contrato (488, en cuatro pruebas).

**Una prueba falló en la corrida entera y era la prueba, no la página:** medía la zona de tocar del lápiz y de la cruz con el botón fuera de la pantalla, donde el navegador no contesta. Se corrigió la prueba (ahora lleva el botón a la vista y comprueba también que a 5,5 px ya no responde) y se repitió: 65 de 65.

**Una falla sí era de la página, y salió de estas pruebas:** en el celular los días no arrancaban en la misma línea (por nueve décimas de pixel, porque "Seña" y "Pago" no miden lo mismo), y en uno de 360 px, con un cobro de un millón, el día bajaba solo en ese renglón. Es lo que arreglan los puntos 15 y 16.

**Se miró además con los ojos:** los dieciocho estados del recuadro en computadora y en celular, y una muestra en tablet y en oscuro.

**Cuánto mide "Plata"** contra la publicada, con la seña y dos pagos: 681 px en la computadora (524), 683 en la tablet (572) y 838 en el celular (871). En la computadora y en la tablet es más alta: es el aire de su diseño. Se le dijo al entregarlo.

**El tablero y el calendario no se tocaron.** Las pruebas no están en el repo.

## Known unknowns

- **Si cada adaptación es la que él hubiera elegido.** Son veinticinco; las que más se ven: los campos y las esquinas de la ventana en lugar de los de su archivo (1, 3 y 4), las rayas más oscuras (5), el monto arriba en el celular (14) y los tres campos apilados en el celular (20).
- **Si quiere ver a qué dólar se hizo la cuenta** al lado de "Falta". Sigue sin contestar desde la mañana.
- **Los pesos de diferencia cuando se cobra en dólares lo que falta de un contrato en pesos.** Sigue como estaba (`2026-12-11-lo-cobrado-y-lo-que-falta.md`).
- **No se probó en Safari ni en Firefox:** acá solo hay Chromium.
- **No se vio con los contratos reales.** Los casos de prueba son inventados.

## Unknown unknowns

- Contratos cargados de formas que las pruebas no imaginaron (notas muy largas en un pago, totales cambiados después de cobrar).
- Que en un teléfono real el lápiz y la cruz, que son más chicos que los botones de antes, se toquen peor de lo que mide la prueba.
