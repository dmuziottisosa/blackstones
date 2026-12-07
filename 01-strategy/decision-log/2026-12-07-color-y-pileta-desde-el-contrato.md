---
fecha: 2026-12-07
tema: Con el contrato enlazado, el material y la pileta se cambian también desde Relación-Contrato, y el cambio deja solo su renglón en la nota de la ficha
status: decidido (dueño); varios detalles los eligió quien lo hizo y esperan al dueño (ver "Lo que eligió quien lo hizo")
---

# Color y pileta desde el contrato

## Qué pidió el dueño (7/12/2026)

"Necesito poder modificar el color y modelo de la pileta. Desde relación de contrato."

"Necesito también poder modificar el color y modelo de la pileta desde relación de contrato. Y que se sincronice en su ficha tablero. Que se agregue una nota append automática a su ficha tablero/relación-contrato."

## Qué pasaba

Con el contrato enlazado con su ficha, la ventana del contrato mostraba el material y la pileta apagados, con el cartel "Cliente, teléfono, dirección, material y pileta se cambian desde el tablero". Era la regla del 16/11/2026: enlazado, lo operativo se edita en un solo lugar, el tablero.

Para cambiar el color de una obra había que salir del contrato, ir a su ficha, abrir "Más" y "Editar obra". Y el cambio no dejaba rastro: la ficha pasaba a decir otro material y nada más.

## Cómo quedó

- **Con el contrato enlazado se pueden tocar Material, Pileta (de quién es) y Modelo de pileta.** El nombre, el teléfono y la dirección siguen apagados: esos se cambian en el tablero.
- **El dato sigue viviendo en la ficha.** El contrato no pasa a ser el dueño del material: al guardar, la página le manda el cambio al tablero por los caminos que ya existían, y el contrato guarda su copia como siempre. La regla "enlazado, manda el tablero en lo operativo" queda en pie; lo que cambió es que ese dato ahora tiene dos puertas.
- **Primero la ficha, después el contrato.** Si el tablero no acepta el cambio, no se guarda nada y el error se lee en la ventana del contrato.
- **Viaja solo lo que la persona cambió en esa ventana.** Guardar el contrato por otro motivo no le manda nada a la ficha.
- **La nota automática.** Si el dato de verdad cambia, el servidor le agrega un renglón a la nota de la ficha:
  - `7/12 · Color: Gris Mara → Negro Brasil`
  - `7/12 · Modelo de pileta: Johnson E37 → Johnson Q76`
  - `7/12 · Pileta: del cliente → nuestra, Johnson E37`
- **Se lee en los dos lados sin escribirse dos veces.** En el tablero, con "Ver notas" (la ficha pasa a llevar la notita). En el contrato, arriba, en "Nota del tablero", renglón por renglón; y en las Notas del contrato, dentro del renglón "Tablero: ...", que es por donde la nota de la ficha llega al contrato desde el 19/11/2026.
- **El modelo de pileta se anota también cuando la pileta es del cliente** ("si se sabe"), como ya hacía el tablero. Antes el contrato lo tenía solo con la nuestra.

El detalle de uso está en `04-operations/relacion-contrato.md`, "Material y pileta: se cambian también desde el contrato".

## Por qué el renglón va en la nota de la ficha

Había dos lugares posibles: la nota de la ficha o la nota del contrato.

- La nota del contrato tiene lugar de sobra (4000 letras), pero **Planos y bacha no la ve** (puede tener cosas de plata), y es justo quien tiene que enterarse de que cambió la pileta.
- La nota de la ficha la ven los tres roles, en el tablero y en la ficha que abre el calendario, y **ya pasa sola al contrato** ("Tablero: ..."). Un solo renglón escrito, visible en los dos lados.

El costo es el largo: la nota de la ficha tiene 300 letras. Se resolvió así: el renglón entra siempre; si la nota pasa de 300, se van primero los renglones automáticos más viejos; lo que escribió una persona no se toca nunca. Un renglón común mide entre 40 y 50 letras ("7/12 · Color: Gris Perla → Negro Brasil" son 39), así que con una nota a mano corta entran cinco o seis. En la prueba, con materiales de nombre largo (renglones de 95 letras) y una nota a mano de dos renglones, quedaron los dos últimos cambios.

## Confirmado por el dueño (7/12/2026, al ver la entrega)

**"Color" es el color del material.** La entrega lo había tomado así, pero avisaba que podía ser el color de la pileta. El dueño: "No, no: color del material, claro. No existe color pileta. No te pediría eso, porque nunca hablamos de eso."

Queda como criterio (lectura de quien lo anota, no palabras del dueño): una interpretación que nunca apareció en las conversaciones ni existe en el sistema no se plantea como duda. En este negocio "color" es siempre el del material de la mesada.

## Lo que eligió quien lo hizo

El dueño pidió poder cambiarlos desde el contrato, que pase a la ficha y que quede una nota automática. Esto no lo dijo; cada punto es un cambio chico si prefiere otra cosa:

1. **Que también se pueda cambiar de quién es la pileta**, no solo el modelo. El modelo depende de eso (con "No lleva" no hay modelo).
2. **Que el contrato anote el modelo también con la pileta del cliente.** Al probar apareció el hueco: cuando la pileta la trae el cliente, el tablero le anota el modelo ("si se sabe"), y desde el contrato ese modelo no se veía ni se podía cambiar. Sin esto, el pedido quedaba cumplido solo para las piletas nuestras.
3. **Qué dice el renglón:** el día, qué cambió y de qué a qué. **No dice quién lo cambió**: eso queda en el registro de Control ("Cambió el color de la ficha desde su contrato"), con el usuario y la hora.
4. **Que el renglón diga "Color" y "Pileta"**, las palabras del pedido, aunque el campo se llame "Material" y en el tablero se diga "bacha".
5. **Que un cambio hecho desde el tablero no deje renglón.** Ahí "Editar obra" se usa también para corregir un error de tipeo, y Planos y bacha anota la bacha por primera vez: sería ruido. Si el dueño lo quiere también ahí, es prender la misma regla.
6. **Que un cambio que es solo de mayúsculas o de espacios no deje renglón.**
7. **Que se mantengan las 300 letras de la nota** y se vayan los renglones automáticos más viejos, en lugar de agrandar la nota.
8. **Que al cambiar de quién es la pileta no se arrastre el modelo** de una a la otra.
9. **Que la "Nota del tablero", dentro del contrato, se lea renglón por renglón** (antes mostraba todo seguido).

## Knowns

- "Color" es el del material: lo confirmó el dueño (ver arriba).
- Prueba propia (`rcmatpileta.js`, 50 comprobaciones): las reglas del servidor pedido por pedido, la pantalla del contrato, tablet y celular, y los tres roles.
- Un cambio rechazado por el tablero no deja nada guardado: ni la pileta, ni el material, ni el resto del contrato.
- Si alguien cambió el material en el tablero mientras la ventana del contrato estaba abierta, el renglón dice lo que la ficha tenía de verdad, no lo que mostraba la ventana: el "antes" lo lee el servidor en el momento.
- Planos y bacha, aunque mande la marca del contrato a mano, no escribe en la nota; y no puede cambiar el material (403). Lo controla el servidor.
- El registro no guarda qué material ni qué modelo: solo que se cambió, quién y a qué hora.
- Sin Relación-Contrato el tablero sigue andando igual: la regla del renglón vive en el tablero y no lee nada de contratos.

## Known unknowns

- **En la nota del contrato, el renglón "Tablero: ..." va todo seguido**: la nota de la ficha pasa al contrato en una sola línea (regla del 3/12/2026), así que con dos o tres renglones automáticos queda largo. Arriba, en "Nota del tablero", se lee bien. No se cambió esa regla.
- **La importación de la planilla** (`contratos-importar.php`) sigue guardando el modelo solo cuando la pileta es nuestra. No se tocó porque nadie importa hoy; si se vuelve a usar, hay que emparejarla.
- **Solo se probó en Chromium.** No hay nada en la pantalla que dependa del navegador (son campos comunes), pero no se probó en Safari.
- **No se ve la base de producción.** No se sabe cuántas fichas tienen hoy notas a mano largas, que es el caso en el que la nota queda pasada de las 300 letras.

## Unknown unknowns

- Otros datos operativos que el dueño quiera cambiar desde el contrato con el mismo criterio (la dirección, el teléfono). Hoy siguen apagados a propósito.
- Qué hace el equipo con los renglones una vez leídos: si los borran o los dejan. De eso depende que la nota se llene.
