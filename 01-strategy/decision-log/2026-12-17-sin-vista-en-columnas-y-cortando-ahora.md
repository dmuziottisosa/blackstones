# Sin vista en columnas, y "Cortando ahora" en el tablero

**Fecha:** 17/12/2026
**Quién decide:** el dueño
**Estado:** publicado el 17/12/2026. El dueño, al verlo: "ya deployé, se ve todo bien". La tinta queda; los otros detalles que eligió quien lo hizo están numerados abajo y no se le nombraron uno por uno. **Esa noche, al usarla, la pidió más liviana y eligió una franja que lo dice: la ficha entera en tinta ya no está** (→ `2026-12-17-la-franja-de-cortando-y-fabricando-ahora.md`).

## Qué dijo el dueño

- "En el tablero, en los 3 puntos, necesito agregar una opción que diga 'Cortando ahora'. Ese botón es un switch binario. Si es on, la ficha cambia de color, al menos en el sin desplegar. Si está en off, vuelve normal como siempre. Cuidar siempre la estética en el cambio de color, etc. Debe ser distintivo para ubicar rápidamente cuál está en mesa de corte."
- Enseguida: "Yo pondría abajo de la opción 'Agregar notas', en las opciones de los 3 puntitos."
- Otro cambio, el mismo día: "Sacamos la vista Kanban. La vista que quedará por defecto es la de Por etapa, la que ya existe."
- Mientras se hacía: "Cuando la ficha se marque como ya cortada, entonces debería volver a su color normal"; "o sea, se desactivaría el switch on de 'Cortando ahora'". Así estaba armado, y desde ese momento es decisión suya.
- Al entregarlo se le preguntó si la ficha en tinta quedaba así o probaba una más suave. Lo publicó él y contestó: "ya deployé, se ve todo bien".

## Sin vista en columnas

### Cómo era

- En la computadora (1100 px o más) había un interruptor **Columnas | Por etapa** (19/11/2026), y venía en Columnas.
  - Columnas: las cinco etapas una al lado de la otra. Cada una tenía su alto fijo y se recorría por dentro, y se podía plegar hacia arriba (16/11/2026).
  - Por etapa: la vista de la tablet. Una etapa a la vez, con las cinco pestañas de colores, y las fichas en varias columnas de 300 px como mínimo.
- En la tablet parada y el celular, la vista ya era siempre por etapa.

### Cómo quedó

- **En todas las pantallas el tablero se ve por etapa.**
  - Salieron el interruptor y plegar etapas, que era de las columnas.
  - La barra de arriba queda con el buscador, la fecha, "Abrir todas las fichas" y "⋯".
- **La vista por etapa no cambió en nada.**
  - Se midió la de antes contra la nueva en siete tamaños: 1500, 1280, 1200 y 1100 px, el iPad parado y acostado, y el iPhone 12.
  - En claro y en oscuro, con las cinco etapas.
  - Se compararon las pestañas, cada ficha (caja, aire, colores, letra), las rayas de las semanas y la ficha abierta. No hubo ninguna diferencia.
- **Arrastrar una ficha:** se suelta sobre la pestaña de la etapa, como ya se hacía en "Por etapa" y en la tablet.
- **Los días en la etapa ("6 días", "Entró hoy") se ven ahora en todas las pantallas.** Ya se veían en la vista por etapa (regla del 4/12/2026), y no quedó otra.
- **Una tablet acostada grande (1100 px o más) también pasa a la vista por etapa.** Antes le tocaban las cinco columnas.
- **Se recuerda la última etapa mirada,** como antes. La primera vez abre Por medir.
- Lo que se borró del código:
  - el interruptor;
  - la vista en columnas, con su alto fijo;
  - plegar etapas;
  - dos reglas de 1100 a 1279 px que nunca se aplicaban, porque las pisaba otra regla de más abajo (se midió).
- Quedan en el navegador de cada uno dos preferencias viejas, `bs-tablero-disposicion` y `bs-tablero-cerradas`. Ya no hacen nada; no se borran porque no molestan.

## "Cortando ahora"

### Cómo quedó

- **Dónde está:** en los tres puntitos de la ficha, justo debajo de "Ver notas" (o "Agregar nota", si la ficha no tiene nota). Va antes de "Copiar".
  - Es un renglón que dice "Cortando ahora", con una llavecita a la derecha. Apagada, es un aro gris. Prendida, se llena en tinta y el botón se corre.
  - Mide lo mismo que el renglón de la nota.
  - Tocarlo la prende o la apaga, y cierra el menú.
- **Cuándo se ofrece:**
  - en Por cortar, mientras la ficha no tenga "Cortado";
  - a quien opera el tablero (Administrador y Operador).
  - Planos y bacha ve la ficha en tinta, pero no tiene la llavecita.
- **Cómo se ve la ficha prendida:**
  - **Cerrada, entera en tinta** (el negro de la marca, `#1A1816`), con la letra clara.
  - **En el modo oscuro, al revés:** crema, con la letra de tinta.
  - Es la misma voz de la pastilla "Hoy". No se sumó un color nuevo.
  - **Abierta:** una franja en tinta arriba, con el N°, el nombre y el material, y el marco en tinta. Los tildes y los botones quedan como siempre.
  - Todo lo demás de la ficha sigue igual: "Próxima", el número de la cola, las pastillas ("Hoy", rojo, ámbar) y los días en la etapa.
  - El contraste de cada texto da 4,5:1 o más, en claro y en oscuro.
  - **Nada se mueve:** la ficha mide lo mismo prendida y apagada, y no cambia de lugar en la cola.
  - Para los lectores de pantalla, la ficha dice "Cortando ahora" antes del N°.
- **Se apaga sola:**
  - al tildar "Cortado" (dueño, mismo día), y la ficha vuelve a su color;
  - al salir de Por cortar, para adelante o para atrás.
  - Si después se destilda "Cortado", no se vuelve a prender.
- **Lo guarda el servidor:**
  - un dato de la ficha, `cortando`;
  - la acción `cortando` de `calculadora/api/tablero.php`, con el permiso de operar el tablero.
  - No la deja prender fuera de Por cortar ni con "Cortado" tildado, y lo dice.
  - Queda en el registro: "Prendió 'Cortando ahora'" o "Apagó 'Cortando ahora'". Tocarla sin que cambie nada no deja renglón.
  - No va al historial de la ficha.
- **Se pueden prender varias fichas a la vez.**
- **Las otras pantallas abiertas la ven en menos de un minuto:** el tablero se vuelve a pedir solo cada minuto y al volver a su pestaña, como con cualquier otro cambio.
- **No cambia nada más:**
  - ni el orden de la cola, ni los filtros, ni el pase de etapa;
  - ni el calendario, ni Relación-Contrato, ni Exportar tablero.
  - En la ventana de la ficha que abre el calendario se ve la franja en tinta, pero ahí no se cambia: esa ventana no tiene los tres puntitos.

## Lo que eligió quien lo hizo

Todo es de "Cortando ahora". De la vista en columnas no hubo nada que elegir: se usó la vista por etapa que ya existía.

1. **El color:** la ficha cerrada entera en tinta (crema en el modo oscuro). Es la voz más fuerte que ya tiene el sistema, y por eso se encuentra de un vistazo. Si la quiere más suave, lo que sigue para abajo es la ficha blanca con el marco y una franja en tinta, como la abierta. **Se le preguntó y, ya publicada, contestó "se ve todo bien": la tinta queda.** Esa misma noche, al usarla, cambió: "me roba la visión del resto de las fichas, sobre todo las contiguas". Eligió la franja (→ `2026-12-17-la-franja-de-cortando-y-fabricando-ahora.md`).
2. **La ficha abierta:** la franja y el marco en tinta, no la ficha entera. Así los tildes y los botones se leen como en las demás. Desde esa noche la abierta lleva la misma franja finita que la cerrada.
3. **Que se ofrezca solo en Por cortar,** y no con "Cortado" tildado.
4. **Que se apague sola al salir de Por cortar,** también si la ficha vuelve a Por medir.
5. **Que destildar "Cortado" no la vuelva a prender.**
6. **Que se puedan prender varias fichas a la vez.**
7. **Que la cambien el Administrador y el Operador,** y que Planos y bacha la vea sin poder cambiarla.
8. **Que en la ventana de la ficha del calendario se vea la franja,** sin poder cambiarla.
9. **Que el menú se cierre al tocarla.**
10. **Que la llavecita no diga "Sí" o "No":** se ve prendida o apagada.
11. **Que quede en el registro y no en el historial de la ficha.**
12. **Que no cambie el orden de la cola, que no tenga filtro y que no salga en Exportar tablero.**
13. **Que al arrastrarla, la ficha que se levanta se vea como cualquier otra,** no en tinta.

Del 2 al 13 no se le preguntó uno por uno: aprobó el resultado entero ("se ve todo bien"), no cada punto. No darlos por decididos.

## Knowns

- **`cortando.js`, prueba nueva:**
  - el servidor (prender, apagar, permisos, el registro, que se apague sola);
  - el menú (lugar, alto, la llavecita);
  - la ficha cerrada y abierta en claro y oscuro, con su contraste;
  - los tres roles, la ventana del calendario, y la computadora, la tablet y el celular.
- **`mide.js`:** la vista por etapa de antes contra la nueva, sin ninguna diferencia.
- **`arrastre.js`, prueba nueva:** un arrastre de verdad con el mouse en la computadora, soltando la ficha sobre la pestaña de la etapa.
- **El contraste de cada color nuevo**, medido aparte antes de escribir el código.
- Los resultados están en "Resultado de las pruebas", abajo.

## Known unknowns

- ~~Si la tinta le resulta fuerte al lado de las otras fichas.~~ Contestado el mismo día, al verla publicada: "se ve todo bien". Queda saber cómo se ve con varias prendidas a la vez. Esa noche, al usarla: "me roba la visión del resto de las fichas, sobre todo las contiguas". Se cambió por la franja.
- **Si en la mesa de corte se trabaja una ficha a la vez.** Si fuera así, prender una podría apagar la que estaba prendida.
- **Si quiere verla también en el calendario o en Relación-Contrato.**
- **Si alguien extraña la vista en columnas** para mirar todo el taller de un vistazo. La pidió sacar el dueño; no quedó ninguna forma de volver a verla.

## Unknown unknowns

- **Que una ficha quede prendida días sin cortarse.** Sigue en tinta hasta que se tilde "Cortado" o se apague a mano, y no hay ningún aviso.
- **Cómo se ve desde lejos en el taller.** Se miró en la pantalla de una computadora, una tablet y un celular; no en una tele, ni con mucha luz de frente.

## Resultado de las pruebas

Corridas en el banco local, con los datos de prueba, el 17/12/2026.

**Las nuevas:**

- **`cortando.js`: 122 bien, 0 mal.**
- **`arrastre.js`: 15 bien, 0 mal.**
  - Soltada en una pestaña que no la recibe (Por instalar), la pestaña se pinta en rojo, la ficha en el aire dice lo que falta y no se mueve.
  - Soltada en Por medir, pasa y "Cortando ahora" se apaga.
  - Vuelta a Por cortar, no vuelve en tinta.
- **`mide.js`:** la vista por etapa de antes contra la nueva. **Ninguna diferencia** en 7 tamaños, en claro y en oscuro, con las cinco etapas.
- **Contraste:** todos los textos nuevos dan 4,5:1 o más, en claro y en oscuro.

**Las de siempre, con el código nuevo:**

- Sin ninguna falla:
  - `ir-rc` 59;
  - `orden` 11;
  - `dir-retira` 86;
  - `ret-inst` 30;
  - `datos-tab` 75;
  - `tab-sena-ph` 44;
  - `lupa` 922;
  - `pulido` 288;
  - `pag-instalar` 18;
  - los ejemplos de la cola del dueño.
- **La cola**, en 20.000 colas al azar (`dif-instalar`), ordena igual que la publicada.
- **Tres fallan por la fecha, y fallan igual con el código publicado** (se corrieron las dos versiones):
  - `cal-plazo` 65 bien y 4 mal;
  - `plazo-t` 76 bien y 3 mal;
  - `orig` 45 bien y 1 mal.
  - Se escribieron el 15/12/2026 y cuentan desde ese día: un plazo del 16/12 que hoy ya venció, los 12 días que propone la ventana de retiro y un "vence el 23/12" que hoy ya cae dentro de los 7 días.
- **`igual-t`: 64 bien y 1 mal**, la misma falla conocida desde el 14/12/2026. Compara contra una copia vieja de la página del contrato; no es de este cambio.
- **`cola/dif.js` quedó vieja.** Compara contra una regla de Por fabricar que el dueño descartó el 15/12/2026. La cola de antes y la nueva dan igual: 0 cambios en las cinco etapas.

**Lo que se tocó en las pruebas:**

- La ayuda común (`pw/lib.js`): antes de tocar una ficha, va a la pestaña de su etapa, como haría una persona. Hasta ese día, en la computadora, las cinco etapas se veían juntas.
- `pag-instalar`: va a la pestaña de Por instalar antes de sacar su imagen.
- No se cambió lo que comprueba ninguna prueba.

No se probó en Safari ni en Firefox (acá solo hay Chromium).
