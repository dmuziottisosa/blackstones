# Los datos compartidos se cambian en los dos lados, siempre con confirmación

**Fecha:** 11/12/2026
**Quién decide:** el dueño
**Estado:** hecho. Varios detalles los eligió quien lo hizo: están abajo, numerados. No darlos por decididos.

## Qué dijo el dueño

Dentro de un contrato enlazado, el recuadro "Enlazado con el tablero y el calendario" decía al pie: "Cliente, teléfono y dirección se cambian desde el tablero. El material y la pileta se pueden cambiar también acá: pasan a la ficha y el cambio queda anotado en su nota." Pidió que se le explicara, y contestó:

"Que se pueda hacer bidireccionalmente. Siempre con confirmación. Y que el único donde no se pueda cambiar sea desde calendario. Pues relación de contrato y la ficha que sean los capaces de modificar."

## Cómo estaba

- **En el contrato enlazado,** el nombre, el teléfono y la dirección iban apagados: se cambiaban solo en el tablero. El material y la pileta se podían cambiar desde el 7/12/2026, sin confirmación.
- **En el tablero,** "Editar obra" y la ventana de la bacha guardaban de una, sin confirmación.
- **El contrato no se enteraba de lo que cambiaba en el tablero.** Guarda una copia de esos datos, que es la que se lee cuando la ficha ya no está a la vista (obra archivada, Control, el cierre del mes). Esa copia se actualizaba solo al guardar el contrato desde su ventana: lo cambiado después en el tablero quedaba viejo en el contrato.
- **Desde el calendario** se podía cambiar todo: su ventana trae la ficha del tablero entera, con "Editar obra" y la ventana de la bacha.

## Qué se hizo

**Los datos:** nombre y apellido, teléfono, dirección, material y pileta (de quién es y el modelo). Son los cinco que nombraba el pie del recuadro.

- **En el contrato enlazado ya no hay campos apagados.** Lo que la persona cambia de esos cinco viaja a la ficha al guardar: primero la ficha, después el contrato, así un rechazo no deja nada a medias.
- **Siempre con confirmación, en las dos pantallas.** Al tocar "Guardar", la ventana muestra una caja ámbar con lo que cambia, renglón por renglón (lo que decía → lo que pasa a decir), y el botón pasa a decir "Confirmar". Recién el segundo toque guarda. En el contrato la caja dice "Cambia también en la ficha del tablero"; en el tablero, "Cambia también en su contrato".
- **El contrato sigue a la ficha.** Cuando uno de esos datos cambia en el tablero, la copia del contrato lo toma. El tablero le avisa al guardar; lo que no llegue a avisarse lo levanta Relación-Contrato al abrirse.
- **Desde el calendario no se cambian.** La ventana de la ficha que abre el calendario ya no ofrece "Editar obra", y la ventana de la bacha ahí es para leer.

El detalle está en `04-operations/relacion-contrato.md`, "Los datos compartidos se cambian en los dos lados", y en `04-operations/tablero-obras.md`, "Cambios del 11/12/2026".

## Reglas que se respetan

- **Ningún contrato ya cargado cambia solo.** La primera vez que el servidor mira una ficha solo anota lo que vio. Donde el contrato y la ficha ya venían distintos, siguen como estaban hasta que alguien cambie ese dato en uno de los dos lados.
- **Un contrato no se queda sin nombre.** Si en la ficha el nombre queda vacío o sin letras, el contrato conserva el suyo.
- **El renglón automático en la nota sigue siendo solo del material y de la pileta cambiados desde el contrato** (regla del 7/12/2026). El nombre, el teléfono y la dirección no dejan renglón, se cambien donde se cambien.
- **El contrato le sigue completando a la ficha lo que le falte** (regla del 18/11/2026), sin pisar lo que ya tiene.
- **El calendario sigue sin leer ni escribir nada de contratos.** Lo que cambió para su ventana está en la página del tablero.
- **El permiso lo controla el servidor.** Quien no puede editar contratos no cambia la ficha "desde el contrato", y Planos y bacha sigue sin poder tocar el nombre, el teléfono ni la dirección.
- **En el registro no va ningún nombre, teléfono ni dirección:** dice "Cambió datos de la ficha desde su contrato" y nada más.
- **Sin Relación-Contrato el tablero anda igual:** el aviso al contrato falla en silencio.

## Lo que eligió quien lo hizo

1. **Cuáles son "esos datos":** los cinco del pie del recuadro. No entran el plazo de entrega (se define también desde el calendario: regla del 9/12/2026), "Se retira" (lo manda el contrato: 4/12/2026), el N° (17/11/2026), las notas ni la seña. Esos siguen como estaban, sin confirmación nueva.
2. **La confirmación es un segundo toque en el mismo botón,** con lo que cambia a la vista, y no una ventana aparte ni el cartel del navegador.
3. **Medio segundo de guarda:** el segundo toque de un doble clic, o la tecla Enter sostenida, no cuentan como confirmación.
4. **Si con la confirmación a la vista se toca uno de esos datos, la confirmación se quita** y se vuelve a pedir con lo que haya quedado.
5. **Se confirma también cargar un dato que faltaba y borrar uno que estaba.** Lo vacío se dice: "sin teléfono", "sin dirección", "sin dato".
6. **En el contrato, sin la ficha a la vista no se pide nada:** un contrato sin enlazar, o con la obra archivada o en la papelera, guarda como siempre. Ahí el dato es solo del contrato.
7. **En el tablero se confirma aunque la ficha no tenga contrato.** Ahí la caja dice "Confirmá el cambio".
8. **Cambiar solo la nota, o el N°, no pide confirmación.** Tampoco pasar una ficha vieja a otro N° de presupuesto: ahí los datos los pone el presupuesto nuevo.
9. **Lo que se borra en la ficha se borra en el contrato** (el teléfono, la dirección, el material, la pileta). El nombre no.
10. **La pileta y su modelo viajan juntos.** Destildar "Tenemos la bacha" en el tablero borra el dato en los dos lados, y por eso también se confirma.
11. **Al guardar un contrato con la ficha a la vista, la copia del contrato queda como la ficha en lo que la ficha tiene cargado.** Una ventana que quedó abierta con un dato viejo no deja el contrato distinto de su ficha.
12. **Desde el calendario, la bacha se puede tildar si el dato ya está cargado** (tildar no cambia el dato). No se puede cargar, corregir ni destildar. La foto se puede adjuntar.
13. **Desde el calendario tampoco se cambia el N°:** estaba en "Editar obra", que ahí ya no se ofrece. Los tildes, la seña, la nota, el día, la hora y el plazo se siguen cambiando.
14. **Es una regla de la pantalla, no del servidor.** La ventana del calendario es la página del tablero en modo "una ficha", y el servidor no sabe desde qué ventana llega un pedido. Quien puede cambiar la ficha desde el calendario puede cambiarla en el tablero.
15. **Planos y bacha también confirma.** Su usuario no le puede avisar al contrato: el contrato toma la bacha cuando alguien abre Relación-Contrato.
16. **Antes de archivar, el tablero le avisa al contrato,** para que se quede con lo último de la ficha.
17. **Las palabras:** "Cambia también en la ficha del tablero", "Cambia también en su contrato", "Confirmá el cambio", "Confirmar"; y el pie del recuadro: "Nombre, teléfono, dirección, material y pileta se cambian acá o en el tablero, y cambian en los dos. Siempre se pide confirmar."
18. **La caja es ámbar:** es el color que en el sistema pide una acción.
19. **El aviso al guardar el contrato nombra lo que pasó a la ficha:** "El teléfono pasó a la ficha del tablero."
20. **Desde el contrato, la pileta no se puede dejar sin marcar si ya la tenía** (es la regla del 7/12/2026): se borra destildándola en el tablero.
21. **En un celular de menos de 390 px, los botones del pie de la ventana del contrato llevan menos aire a los costados.** "Confirmar" es más ancho que "Guardar" y mandaba "Borrar contrato" a dos renglones: los botones se corrían justo cuando hay que tocarlos. De paso, en 360 px los tres botones entran en un renglón (antes no).
22. **En el tablero, la ventana se corre sola hasta la caja,** para que los botones, que van pegados abajo, no la tapen en una pantalla baja.

## Knowns

- **El servidor, 48 comprobaciones, todas bien** (`bench/datos-api.mjs`): el contrato sigue a la ficha en cada dato; lo borrado se borra; el nombre vacío no pasa; la primera mirada no cambia nada; guardar con un dato viejo no deja el contrato distinto de la ficha; un contrato sin enlazar o con la obra archivada no se toca; Planos y bacha recibe 403 donde corresponde; desenlazar olvida lo mirado; el registro no lleva nombres ni teléfonos.
- **La ventana del contrato, 59 comprobaciones, todas bien** (`pw/datos-rc.js`): los campos se escriben; sin cambios no se pide nada; el primer toque muestra y no manda nada; el doble clic no guarda; tocar el dato quita la confirmación; primero la ficha y después el contrato; varios datos van en un solo pedido; borrar un dato; la pileta; los errores de siempre salen antes de confirmar; sin enlazar y con la obra archivada; el Operador; y la ventana abierta sola, como la abre Control.
- **El tablero y el calendario, 75 comprobaciones, todas bien** (`pw/datos-tab.js`): "Editar obra" y la ventana de la bacha, con Enter y con el botón; elegir del catálogo; una ficha sin contrato; Planos y bacha; y, en la ventana del calendario, que no hay "Editar obra", que la bacha se lee y que lo demás sigue andando. El calendario no le pidió nada a contratos.
- **La caja, medida en nueve pantallas** (computadora, notebook, tablet parada y acostada, cuatro celulares; claro y oscuro): 306 comprobaciones, todas bien (`pw/datos-mide.js`). El contraste más bajo es 5,28:1 (el título, en claro); aire de 12 px, borde de 1 px, esquina de 6; nada se sale ni queda tapado.
- **Las diez pruebas que ya tenía Relación-Contrato, corridas de nuevo sobre la versión final, sin ninguna falla** (2.908 comprobaciones): los filtros contra la página anterior (989), el contraste de cada texto (243), los microdetalles de la ventana (308), la seña que se registra (208), cada renglón de campos en siete anchos (221), el contrato abierto desde Control (60), la pasada de lupa (814) y lo que guarda la ventana contra la página anterior (65).
- **Esa última prueba se actualizó.** Compara, en trece casos, lo que queda guardado y los pedidos que salen al servidor con la página nueva y con la anterior (la de antes de la entrega de los filtros). Ahora da el segundo toque donde la página nueva pide confirmar, y comprueba que la pida solo ahí (un caso de los trece: el que cambia el material y la pileta de un contrato enlazado) y antes de mandar nada. En los trece queda guardado lo mismo y salen los mismos pedidos, en el mismo orden.
- **A ojo:** se abrieron y se miraron la caja en la ventana del contrato y en "Editar obra", en computadora y en celular, en claro y en oscuro. Ninguna pantalla dio errores.
- **Al dueño se le mandaron dos imágenes** de la confirmación (en el contrato y en la ficha del tablero), con datos ficticios.
- Todo con datos ficticios.

## Known unknowns

- **Si quiere confirmación también en otros cambios:** el plazo, "Se retira", el N°, las notas, la seña, o el día y la hora que se cambian desde el calendario. Se entendió que hablaba de los cinco datos del pie.
- **Si desde el calendario tiene que poder tildarse la bacha.** Quedó que sí, cuando el dato ya está.
- **Si el nombre, el teléfono y la dirección tienen que dejar su renglón en la nota,** como el material y la pileta. Quedó que no.
- **Los contratos que ya tenían un dato distinto al de su ficha.** No se alinearon solos. Mientras la obra está en el tablero se ve el dato de la ficha; el día que se archiva se ve la copia del contrato. Se pueden alinear todos de una, si lo pide.
- **Lo borrado en el tablero antes de que el contrato mire por primera vez su ficha** (entre que esto se publica y la primera vez que alguien abre Relación-Contrato) puede volver a completarse desde el contrato, como pasaba hasta hoy.
- Cómo se ve en el Safari del iPhone y en Firefox: se probó en Chromium.

## Unknown unknowns

- **Dos personas con la misma obra abierta.** Si una cambia un dato en el tablero mientras la otra tiene abierto el contrato y cambia ese mismo dato, gana la última que guarda; la caja de la segunda muestra como "lo que decía" el dato de cuando abrió la ventana.
- **La regresión completa del sistema (90 pruebas) no se corrió:** ese banco se perdió cuando la sesión cambió de máquina. Este cambio está cubierto por las pruebas nuevas y por las diez de Relación-Contrato que se rehicieron; no por la regresión de siempre.
- El bloque de deploy no se pudo probar pegándolo: acá no hay PowerShell ni un FTP de prueba.
