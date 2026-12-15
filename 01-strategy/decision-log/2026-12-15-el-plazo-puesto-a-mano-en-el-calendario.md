# El plazo puesto a mano, en un casillero del calendario

**Fecha:** 15/12/2026
**Quién decide:** el dueño
**Estado:** hecho a pedido del dueño. Algunos detalles los eligió quien lo hizo: están numerados abajo y esperan su respuesta.

## Qué dijo el dueño

- Primero: "En el calendario debo poder filtrar por plazos puestos y vencimientos."
- Se le preguntó si quería las dos cosas. Contestó: "Casillero vencimientos no, disculpá: eso ya está cuando seleccionamos bloque de medición. Solo el de plazo de entrega seteado."
- Después, con la exportación del tablero de ese día: "Por ejemplo, a [una clienta] le puse plazo de entrega 16, y no lo veo en ningún lugar del calendario. Así que lo único que vale la pena añadir ahora es un casillero plazos de entregas."

(El nombre de la clienta no va al repo. La exportación tampoco: se miraron solo las columnas de la etapa y del plazo.)

## Por qué no la veía

- **En la exportación, su ficha estaba en Por cortar.** Medida el 28/11, con plazo puesto a mano el 16/12 (el normal era el 18) y "vence en 6 días o menos".
- **En el calendario, ese plazo sale el día 16** como "Vence · N° nombre". Lleva el recuadro punteado, en ámbar porque vence en 6 días o menos, y va debajo de los turnos de ese día. El código lo hace así desde el 16/11/2026 (`armar()` en `calendario.php`).
- **Se comprobó en el banco con una ficha igual (de mentira):** Por cortar, con el plazo puesto a mano un día antes del normal. El 16 salía su "Vence", con el N° y el nombre.
- **Lo más probable es que estuviera ahí y no se distinguiera.** Un plazo puesto a mano se ve igual que cualquier vencimiento de 20 días. Además sale de la franja de entrega de su bloque, que es la que el dueño sigue con los filtros.
- **No hay certeza:** la base de producción no se ve desde acá. Un filtro marcado o el buscador también lo habrían escondido.
- **Cómo se ve el cartelito no se cambió:** no lo pidió.

## Cómo quedó

- **En Filtros, primero, va "Plazo de entrega"** con un solo casillero: "Puesto a mano" y cuántas obras tienen el plazo puesto a mano.
  - El número va en rojo si alguna ya venció y en ámbar si alguna vence en los próximos 6 días, como el de los bloques.
  - Si no hay ninguna, dice "Ninguna obra tiene el plazo puesto a mano."
- **Cuáles cuentan:** las que tienen el plazo puesto a mano y todavía no se entregaron.
  - No importa desde dónde se puso: el tablero, el calendario o el contrato. Es el mismo dato, `plazo`, que llega a la página como `plazo_manual`.
  - Cuentan las de cualquier etapa, también las que se retiran.
  - Las ya entregadas no cuentan, porque no vencen más: instaladas, o en Por archivar.
- **Marcado, quedan solo esas obras, con todo lo suyo:** su "Vence" en el día puesto, sus turnos y su medición. Es lo mismo que pasa con un bloque o con un día de instalación.
  - No hay franjas de entrega: esas son de los 20 días, y estas obras ya estaban fuera.
  - Pendientes dice "Solo los plazos puestos a mano." y en "Plazo vencido" deja solo las de esos plazos.
- **La vista va de la semana del primer plazo hasta lo último de esas obras,** nunca menos de 5 semanas, como con los otros filtros.
  - Arriba de la grilla dice "Plazo de entrega puesto a mano · 3 obras · 1 vencida", con las vencidas en rojo, y tiene "Volver al mes".
  - Las flechas corren de a 4 semanas. Si te alejaste, "Ir a los plazos" vuelve.
- **Se combina con los otros filtros:** con un bloque o un día de instalación marcados se ven las de unos y las de otros, y el botón dice "Filtros · 2".
  - Con un bloque marcado, la vista sigue arrancando en la medición, como siempre.
  - Sin bloques, arranca en lo primero entre el día de instalación y el primer plazo.
- **"Ver todo" y "Volver al mes" lo destildan.** No se guarda entre visitas, como los otros filtros.
- **Si ya no queda ninguna obra con plazo a mano** (por ejemplo, se entregó la última), el casillero deja de filtrar solo.
- **El servidor no cambió, y el calendario sigue sin leer nada de contratos.** Todo está en `calendario.php`: `soloPlazo` y `plazoPuesto()`, que suman `hayFoco()` y `enFoco()`.

## Lo que eligió quien lo hizo

1. **El texto:** el grupo se llama "Plazo de entrega" y el casillero "Puesto a mano". Sigue lo que dice el resto del sistema ("plazo puesto a mano", "plazo modificado"). La que se retira también entra: su plazo es siempre puesto a mano.
2. **Que vaya primero en el panel,** arriba de los bloques. Es uno solo, y las listas de abajo son largas: la exportación de ese día tenía 16 bloques. Abajo de todo, en una notebook, quedaba fuera de la pantalla. El orden de la obra (medición, instalación, entrega) lo pondría último.
3. **Que muestre las obras enteras,** con sus turnos y su medición, y no solo los "Vence". Así filtran los otros dos casilleros. El dueño ya había frenado una vez los casilleros por tipo de cosa (16/11/2026): venían todos marcados y al tocarlos se apagaban.
4. **Que no cuenten las ya entregadas.** No vencen más y en el calendario no tienen "Vence".
5. **Que la vista salte a los plazos,** de la semana del primero hasta el último, y no se quede en el mes. Así hacen los otros filtros. Una vencida vieja corre el arranque para atrás.
6. **El número en rojo o ámbar con la regla de los bloques:** rojo si alguna ya venció, ámbar si alguna vence en 6 días o menos.
7. **Los textos nuevos:** "Plazo de entrega puesto a mano · N obras · N vencidas", "Ir a los plazos", "Solo los plazos puestos a mano." y "Ninguna obra tiene el plazo puesto a mano."
8. **Que el cartelito "Vence" de un plazo puesto a mano se siga viendo igual que el de 20 días.** No se pidió cambiarlo.

## Knowns

- **`cal-plazo.js`, en el banco, con datos de mentira.** Hay tres fichas con plazo a mano: una vencida, una que vence en 6 días o menos y una que se retira. Hay una cuarta ya en Por archivar con plazo puesto, que no tiene que contar. La prueba comprueba:
  - que sin filtro el plazo puesto a mano sale en su día;
  - el lugar del grupo (primero), que se ve sin bajar en el panel, el texto, la cantidad y el rojo;
  - que marcado quedan solo esas tres, cada una en su día y sin franjas;
  - la vista de cinco semanas desde la del primer plazo, el renglón de arriba y lo que dice Pendientes;
  - "Ir a los plazos", la combinación con un día de instalación y con un bloque, "Ver todo" y "Volver al mes";
  - que los otros filtros siguen como antes;
  - que se ve y filtra en 1500 y 1280 px, en la tablet parada y acostada y en el celular, sin corrimiento de costado;
  - el contraste en claro y oscuro: 4,5:1 o más;
  - que sin plazos a mano deja de filtrar, y que la página no da errores;
  - que en la página no haya dos elementos con el mismo nombre, con la ventana de la ficha cerrada y abierta, y que el campo del plazo de esa ventana siga siendo el campo y traiga el día puesto.
- Los resultados están en "Resultado de las pruebas", abajo.

## Known unknowns

- **Si era eso lo que no veía,** o si en producción pasaba otra cosa (un filtro marcado, por ejemplo). Se le pregunta al entregarlo.
- **Si quiere que el "Vence" de un plazo puesto a mano se distinga** del de 20 días también sin el filtro.
- **Si prefiere el casillero abajo,** en el orden de la obra.

## Unknown unknowns

- **Que con muchos plazos a mano la vista se vuelva larga.** Con una vencida de hace meses, la vista arranca ahí. Las flechas y "Hoy" siguen andando.

## Resultado de las pruebas

- **La regresión encontró un error antes de entregarlo.**
  - El casillero se llamaba `fPlazo` por dentro, el mismo nombre que ya tenía el campo del plazo en la ventana de la ficha.
  - Con dos elementos con ese nombre, el calendario agarraba el casillero en lugar del campo, y cambiar el plazo desde esa ventana dejaba de andar.
  - Lo marcaron `plazo-t.js` y `orig.js`. El casillero pasó a llamarse `fMano`, y la prueba nueva comprueba que no haya nombres repetidos.
- **Después del arreglo, todas pasan:**
  - `cal-plazo.js`: 69 bien, ninguna mal;
  - `plazo-t.js`: 79; `orig.js`: 46; `dir-retira.js`: 86; `ret-inst.js`: 30; `datos-tab.js`: 75. Ninguna mal.
- La regresión de "Plata", que fue en el mismo commit, está en `2026-12-15-lo-que-sobra-de-un-pago-vuelve-a-su-moneda.md`.
