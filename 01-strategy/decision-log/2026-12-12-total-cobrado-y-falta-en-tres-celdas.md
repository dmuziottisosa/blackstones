# Total, cobrado y falta, en tres celdas

**Fecha:** 12/12/2026
**Quién decide:** el dueño
**Estado:** hecho. El dueño pidió "Total, Cobrado, Falta", eligió la versión 3 ("Tres celdas") entre seis y, al rato, pidió que el total se escriba pesificado, como lo que falta. Cómo van en el celular (tres renglones, no tres celdas) y otros detalles los eligió quien lo hizo: están numerados y esperan su respuesta.

## Qué dijo el dueño

Con una captura del resumen de la caja de cobros, en la ventana de un contrato (el resumen de dos columnas del 11/12/2026: "Cobrado" con el porcentaje en grande y "Falta"):

- "No está nada mal, pero como que para el ojo le cuesta posicionarse."
- "Si hacemos un Total, Cobrado, Falta, sería lo más conveniente visualmente, manteniendo elegancia, simetría, diseño, estructura, microdetalles, respiraciones justas."
- "Dame rápidamente un HTML con 4-8 versiones para elegir, y aplicar una vez confirmado. A ver si entendiste lo que te dije." Y: "Solo apuntando a esa parte que pasé en el screen."

Se le mandó una página de prueba con seis versiones, todas con los mismos tres datos, y la de hoy para comparar: tres columnas; la cuenta (con el menos y el igual entre una y otra); tres celdas; lo que falta grande; en renglones; el total en el renglón chico. Contestó:

- **"3 · Tres celdas: fue el que me cautivó."**
- Al rato: **"En total poner pesificado total igual que falta."**
- Y después: **"Recuerda: cuidar la elegancia. Cuidado con lo grotesco, desproporcionado."**

La página de prueba no tocaba el sistema y no está en el repo. Su captura tampoco: tenía montos de un contrato real.

## Cómo quedó

En la computadora y en la tablet, el resumen de la caja de cobros son tres celdas iguales, con una raya entre una y otra, como la franja de arriba de la ventana ("Total", "Cobrado", "Saldo"). Cada celda tiene su rótulo, el número grande y, debajo, un renglón chico.

- **"Total":** el total del contrato y, debajo, lo mismo en la otra moneda, al dólar del contrato. Un contrato en dólares: "USD 1.480" y "= $ 2.368.000". Uno en pesos: "$ 2.150.000" y "= USD 1.391,59". **Con dólares y pesos, todo junto en pesos y, debajo, en dólares: el total pesificado** ("$ 5.544.000" y "= USD 3.553,85"). Es la misma cuenta y el mismo dólar que "Falta", así que **el total es siempre lo cobrado más lo que falta.**
- **"Cobrado":** la plata, en grande, y el porcentaje debajo. Hasta ese día era al revés.
- **"Falta":** lo que falta y, debajo, lo mismo en la otra moneda. No cambió.
- **Con todo pagado:** "Saldo · Pagado" en verde y, debajo, nada, o lo que quedó a favor. "Sin nada pendiente" ya no va: lo dicen el total y lo cobrado, que son iguales.
- **Sin dólar del contrato** (sin seña, o de su día no hay dato) no se convierte nada: el total va como es, o los dos ("USD 2.400 + $ 1.800.000"), sin renglón chico. No se usa el dólar de hoy para decir un monto.
- **Sin total,** como la franja de arriba: "Total —", lo que entró, y "Saldo · Sin total".
- **La barra y los cobros no cambiaron.** Sigue siendo una sola barra para todo el contrato.

**En el celular las tres van en tres renglones**, uno debajo del otro: el rótulo a la izquierda, el monto en una columna (los tres montos terminan en la misma línea) y lo de la otra moneda (o el porcentaje) contra el borde derecho. Sin raya entre uno y otro, a 6 px. Ver "Lo que eligió quien lo hizo", punto 1.

El detalle está en `04-operations/relacion-contrato.md`, "El resumen de los cobros, en tres celdas".

## El total pesificado se muestra: se levanta la regla del 9/12/2026

El 9/12/2026 el dueño había dicho del total pesificado "armalo pero dejalo por ahora como lógica backend, hasta que te diga qué hacer con ello", y la regla era no mostrarlo en ninguna pantalla sin preguntarle. **"En total poner pesificado total igual que falta" es esa respuesta, para este lugar.** Se muestra en la celda "Total" del resumen de los cobros, y en ningún otro lado.

- **Lo calcula la página, con el dólar del contrato** (el de la seña: `bs_contrato_dolar()`), con la misma cuenta que "Falta".
- **La función del servidor (`bs_contrato_pesificado()`) sigue sin usarse.** Hace la cuenta con otro dólar (la cotización de la seña o el que el servidor anotó el día de la seña, sin el oficial de ese día), y con ella "Total" no sería siempre "Cobrado" más "Falta".
- **No cambió ningún saldo, ninguna cuenta ni el servidor.** "Total", "Cobrado" y "Saldo", arriba de la ventana, siguen como estaban: ahí el total va en su moneda, sin pesificar.
- **El comentario de `bs_contrato_dolar()`, en `_contratos.php`, todavía dice que el total pesificado no se muestra en ninguna pantalla.** No se corrigió para no subir un archivo del servidor por un comentario: se corrige la próxima vez que se toque ese archivo.

## Lo que eligió quien lo hizo

El dueño eligió la forma (tres celdas) y pidió el total pesificado como lo que falta. Esto no lo dijo:

1. **Que en el celular las tres vayan en tres renglones, no en tres celdas lado a lado.** En la página de prueba la versión 3 entraba en el celular en tres celdas porque el total no tenía renglón chico. Con "= USD …" debajo del total, en un celular de 390 px las tres celdas no entran con la letra de la ventana: los números tienen que bajar a 12,5 px (los de arriba de la ventana miden 15,5) o cada celda baja debajo de la otra, y el resumen pasa a medir 242 px, casi tres veces la franja de arriba. Se leyó "cuidado con lo grotesco, desproporcionado" como la regla para elegir. En tres renglones entra con la letra de siempre (15,5 y 12,5) y mide 93 px en celulares de 390 y de 360. En la computadora y en la tablet quedaron las tres celdas: miden 86 px, lo mismo que medía el resumen de dos columnas.
2. **Que en los renglones del celular no haya raya entre uno y otro**, y vayan a 6 px. Es una lista corta de tres datos; las celdas sí llevan su raya.
3. **Que en esos renglones los montos terminen en la misma línea** (alineados a la derecha de su columna) y lo de la otra moneda termine contra el borde derecho, en el aire de la caja.
4. **Cómo se leyó "pesificado total igual que falta":** el total escrito con la misma forma que "Falta", el monto y, debajo, lo mismo en la otra moneda. En un contrato en dólares, debajo van los pesos; con dólares y pesos, el número grande es todo en pesos y debajo van los dólares, como en "Falta".
5. **Que en un contrato solo en pesos el total diga también los dólares** ("= USD 1.391,59"), igual que "Falta", aunque ahí no hay nada que pesificar.
6. **Que el total pesificado use el dólar del contrato y no la función del servidor** (ver la sección de arriba).
7. **Que con todo pagado, en un contrato con dólares y pesos, "Cobrado" diga todo en pesos** (como el total), si hay dólar del contrato. Hasta ese día iban los dos totales como son, porque el total pesificado no se mostraba.
8. **Que sin total "Total" diga "—" en gris**, como la franja de arriba.
9. **Qué pasa cuando no entra.** En la computadora y en la tablet: los números grandes se achican juntos, hasta 3 px; después cada monto va en su renglón; después, los tres renglones del celular; y, si ni así, una celda debajo de la otra. En el celular: los renglones se achican, hasta 3 px; después cada monto en su renglón; y, si ni así, uno debajo del otro (`cobAjustar()`).
10. **Que el renglón chico se achique la mitad que el número grande** (de 12,5 a 11 como mucho), para que siga leyéndose.
11. **Que mientras se pide el dólar del día de la seña** el renglón chico del total (y, con dólares y pesos, el total entero) espere sin verse, como ya esperaba lo de "Falta": cuando llega, no salta nada.

## Knowns

- **Qué pidió y qué eligió:** sus mensajes, citados arriba. La versión 3 de la página de prueba es la que eligió; lo que cambió desde ahí es el renglón chico del total, el total pesificado y los renglones del celular.
- **La cuenta no cambió.** El resumen sale de la misma cuenta que "Saldo" (`repartir()`); el servidor no se tocó. Lo único que cambió es `relacion-contrato.php`.
- **Cuánto mide.** En la computadora y en la tablet, "Plata" mide lo mismo que antes (570 px con la seña y dos pagos, 589 en la tablet). En el celular, 13 px más (799 en lugar de 786): los tres renglones miden 93 y las dos columnas medían 80.
- **Lo que separa:** la raya entre celdas es la de las listas (1,71 a 1 en claro, 1,88 en oscuro), la misma que hay entre un cobro y otro.
- **Lo que se probó:** ver "Cómo se probó".
- **Solo Chromium.** Ver "Known unknowns".

## Cómo se probó

Sobre el sistema corriendo en un banco de pruebas, con contratos inventados: 20 pruebas, 22.240 comprobaciones, ninguna falla.

- **El resumen (10.359).** Las cuentas, con números hechos a mano: el total, el total en la otra moneda y el pesificado, lo cobrado y lo que falta, con y sin dólar del contrato, mientras el dólar se está pidiendo, pagado, con algo a favor y sin total. Dieciséis casos en claro y en oscuro, en seis pantallas (computadora, notebook, tablet acostada y parada, celular de 390 y de 360): el texto exacto de las tres celdas; en la computadora y en la tablet, tres celdas del mismo ancho, con su raya, todo escrito dentro de su aire y rótulos, números y renglones chicos a la misma altura en las tres; en el celular, tres renglones, con los rótulos en el aire de la caja, los montos terminando en la misma línea y 6 px entre uno y otro; que el dólar que llega tarde no mueva nada; que el total sea lo cobrado más lo que falta. Y los 23 contratos sembrados: el resumen dice lo mismo que "Total", "Cobrado" y "Saldo" de arriba, y el total en la otra moneda es la cuenta con el dólar del contrato que usó la página.
- **La ventana entera, sin el resumen, contra la página publicada (296):** el mismo HTML, el mismo texto, los mismos campos y los mismos botones, en dieciocho estados y cuatro anchos.
- **De punta a punta, guardando en el servidor (21):** se cobra lo que dice "Falta" y el contrato queda pagado; cobrar no cambia el total; se borra el pago y vuelve a decir lo de antes.
- **Las medidas en catorce anchos (1.022):** nada se sale de su caja, nada cortado, ningún monto partido.
- **La cohesión con la ventana (5.072):** el resumen escribe en la línea de los campos y mide lo que la franja de arriba.
- **Las demás pruebas de siempre (5.470):** los montos del detalle de cada cobro (1.887), los filtros (989), el contraste (324: todo el texto a 4,5 a 1 o más), el pulido de la ventana (298), la plata (87, 60 y 65), las medidas de los campos (225), la ventana desde Control (60), que guardar deje en el servidor lo mismo que la página publicada (65), la pasada de lupa (922) y los datos compartidos entre la ficha y el contrato (48, 75, 59 y 306).

Después de esa vuelta se cambiaron dos cosas que no cambian lo que se ve (un comentario y un dato que la función que dibuja el resumen recibía y no usaba), y se volvieron a correr sobre el archivo final la comparación con la página publicada, el recorrido de punta a punta y la plata.

## Known unknowns

- **Si los tres renglones del celular le gustan.** No los vio en la página de prueba: se le mandan en las imágenes de la entrega.
- **Si "igual que falta" quería decir otra cosa:** por ejemplo, que el número grande del total sea el pesificado también en un contrato solo en dólares.
- **Si en un contrato solo en pesos quiere ver los dólares debajo del total.**
- **Una seña que quedó con el dólar de otro día** (las cargadas antes del 10/12/2026 con la fecha puesta a mano) hace la cuenta con ese dólar hasta que alguien la corrige. Ahora se nota también en el total.
- **No se probó en Safari ni en Firefox:** acá solo hay Chromium.
- **No se vio con los contratos reales.** Los casos de prueba son inventados.

## Unknown unknowns

- Que con el total pesificado a la vista se lea como el precio en pesos del contrato (lo que el cliente tiene que pagar en pesos), cuando es una cuenta con el dólar de la seña.
- Contratos cargados de formas que las pruebas no imaginaron (totales cambiados después de cobrar, cobros viejos sin cotización en las dos monedas).
