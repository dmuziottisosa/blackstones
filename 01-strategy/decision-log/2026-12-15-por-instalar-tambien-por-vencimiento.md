# Por instalar: el vencimiento también ordena la cola

**Fecha:** 15/12/2026
**Quién decide:** el dueño
**Estado:** hecho a pedido del dueño. Cuatro detalles los eligió quien lo hizo: están numerados abajo y esperan su respuesta.

## Qué dijo el dueño

Mandó una captura de Por fabricar, semana del 14/12. Arriba, una Gris Mara ya fabricada. La próxima, otra Gris Mara que vencía el 19/12. Después, una Crema Travertine que vencía el 16/12.

Escribió: "fijate algo, viste que te mandaba a organizar en Por cortar y agrupar por material/color; bueno, donde sucede eso es solo en Por cortar; en las otras etapas se debe priorizar como si no se agrupara, o sea, creo que por los vencimientos o plazos, hora y FIFO, ¿no?".

Enseguida se corrigió:

- "no, disculpame, en Fabricar sigue como estaba";
- "en Por instalar ahí sí yo diría esto que te planteo: FIFO, fechas, horas, plazos";
- "olvidá lo que te dije de Por fabricar, lo quería decir era para instalar".

**Fabricar sigue juntando el mismo color dentro de la semana**, como lo pidió el 27/11/2026 (`2026-11-16-cola-por-semana-y-color.md`). El cambio que se había empezado para Fabricar se descartó antes de subirlo.

## Cómo funcionaba

- En Por instalar (y en Por medir) la cola la ordenaba el turno:
  - primero lo ya hecho que espera la aprobación;
  - después las que tienen turno, por día y hora (sin hora, al final del día);
  - y, a igual turno o sin turno, el orden de llegada a la columna.
- El vencimiento solo contaba entre las ya instaladas. Entre dos sin turno, la que llegó antes iba arriba aunque venciera una semana después.
- Ese mismo día, al poner el plazo desde el tablero, se había escrito "En Por medir y Por instalar la cola la ordena el turno, no el plazo" (`2026-12-15-el-plazo-tambien-desde-el-tablero.md`).

## Cómo quedó

- **En Por instalar, después del día y la hora del turno va el vencimiento, y después el orden de llegada:**
  - lo ya instalado que espera la aprobación sigue arriba, como antes;
  - las que tienen turno siguen primero, por día y hora: el día del turno manda sobre el plazo;
  - a igual turno (mismo día y misma hora), va primero la que vence antes;
  - entre las que todavía no tienen turno, va primero la que vence antes; sin plazo, al final;
  - a igual vencimiento, la que llegó antes a la columna.
- **El vencimiento es el de siempre:** el plazo puesto a mano o, si no hay, los 20 días desde la medición (`limite`). La que se retira tiene siempre su plazo puesto.
- **No cambiaron Por medir, Por cortar, Por fabricar ni Por archivar.**
- El número de cada ficha y la "Próxima" siguen a ese orden.
- **Dónde vive:** un renglón en `ordenCola()`, en `tablero.php`. El servidor no cambió: el vencimiento ya llegaba a la página.

## Lo que eligió quien lo hizo

1. **Que las que tienen turno sigan arriba de las que no,** aunque una sin turno venza antes. El turno es la agenda: la "Próxima" es la próxima instalación. La sin turno que vence antes queda primera entre las sin turno, con su barra roja de "Sin turno".
2. **Que el día y la hora del turno manden sobre el plazo.** Se leyó así "FIFO, fechas, horas, plazos": las fechas y las horas son las del turno, y el plazo ordena donde el turno no alcanza.
3. **Que una ficha sin plazo vaya al final** de las de su tramo (por ejemplo, una de la carga inicial que no tiene medición).
4. **Que Por medir quede como estaba:** el dueño nombró solo Por instalar. Además, sin medir casi ninguna tiene plazo todavía.

## Knowns

- **`dif-instalar.js`:** 20.000 colas al azar, con la página de antes y con la nueva.
  - Por medir, Por cortar, Por fabricar y Por archivar salieron idénticas: 16.000 de 16.000.
  - Por instalar salió como una cuenta escrita aparte: 4.000 de 4.000. En 1.275 cambió el orden.
- **`pag-instalar.js`:** 18 comprobaciones en la página real, con los datos de prueba, cambiando turnos y plazos por el servidor.
  - Dos sin turno: va primero la que vence antes, aunque llegó después.
  - Dos con el mismo día y la misma hora: va primero la que vence antes.
  - Con distinto día manda el día, aunque la de después venza antes.
  - Las que tienen turno siguen arriba.
  - Los números van seguidos y la única "Próxima" es la primera.
  - El mismo orden en la tablet y en el celular.
  - Por cortar y Por fabricar, como estaban; sin errores en la página.
- **Los ejemplos del dueño del 27/11/2026** salen letra por letra en Por cortar y Por fabricar, con la página de antes y con la nueva (`ejemplos.js`).
- **La regresión del tablero pasó:** orden, 11; plazo-t, 79; ret-inst, 30; filtros, 989; datos-tab, 75; tab-sena-ph, 44; orig, 46.

## Known unknowns

- Si quiere que una sin turno que vence antes suba arriba de las que tienen turno.
- Si quiere lo mismo en Por medir.

## Unknown unknowns

- Una ficha que llegó antes puede quedar debajo de una que llegó después, y el número de la cola no dice por qué. El vencimiento sí se ve en la ficha ("Vence el…", "Plazo vencido").
