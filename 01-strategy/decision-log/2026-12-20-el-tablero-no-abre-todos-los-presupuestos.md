---
fecha: 2026-12-20
tema: Por qué el tablero a veces tarda en cargar, y el arreglo de la causa principal
status: el dueño pidió revisarlo ("¿se puede chequear?"); arreglar la causa principal lo eligió quien lo hizo y espera al dueño (ver "Lo que eligió quien lo hizo")
---

# El tablero ya no abre todos los presupuestos cada vez que carga

## Qué dijo el dueño (20/12/2026)

"Una consulta de curiosidad y para que revises: cuando abro la página del tablero a veces está tardando en cargar un poco. ¿Se puede chequear?"

Pidió revisar. No pidió un cambio.

## Qué se revisó

- **Qué pide la página al abrirse.** La página (262 KB, con su estilo y su programa adentro), la letra de Google, el logo y cuatro pedidos al servidor: quién está trabajando (`presencia.php`), las fichas (`tablero.php`), el catálogo de colores (`colors-db.php`) y qué fichas tienen contrato (`contratos.php?enlaces=1`). **Las fichas aparecen cuando contesta `tablero.php`.** Después, cada 3 segundos, el tablero en vivo pregunta si cambió algo (`tablero.php?v=1`).
- **Cuánto tarda cada pedido con datos del tamaño de los reales.** Producción no se puede ver desde acá. El tamaño se tomó de la copia afuera del 14/12/2026, que lo dice sin abrirla (`estado/ultima.json`, en el repo privado): 2.438 archivos de datos, 134 MB. Con eso se armó un banco con datos inventados: 1.433 archivos de clientes, 126 MB, 80 obras vivas y 150 archivadas. No se abrió ninguna copia ni se tocó nada de producción.
- **El sitio, desde afuera.** Solo lo público: el servidor contesta una página simple en tiempos normales (LiteSpeed, PHP 8.3, compresión prendida, archivos fijos guardados 7 días).

## Qué se encontró

### Causa 1, siempre: cada carga abría todos los presupuestos guardados

Para armar las fichas, el servidor abría **todos** los archivos de `clientes/`, cada uno con sus presupuestos enteros, y se quedaba con las obras: unas decenas.

- Con los datos del banco, ese pedido tardaba **0,27 a 0,42 segundos**. El resto de lo que pide la página, 1 o 2 milésimas cada uno. Dibujar 80 fichas, 6 a 10 milésimas.
- Es el mismo pedido que hacen el calendario y Relación-Contrato al abrirse.
- **Desde el 17/12/2026 (el tablero en vivo) lo repite cada pantalla abierta, cada vez que alguien cambia algo.** Y también cada vez que alguien guarda un presupuesto en la calculadora, aunque no sea una obra: el aviso de "cambió algo" mira la carpeta de clientes. Con PHP en un solo procesador, que se parece más a un hosting compartido, cinco pantallas pidiendo a la vez tardaron entre 0,9 y 1,7 segundos cada una, y diez, entre 2,1 y 3.
- **En frío** (con la memoria del sistema vaciada, como después de un rato sin uso) el pedido tardó 0,5 segundos: hay que leer los 126 MB del disco. El disco de la máquina de pruebas es rápido; en uno compartido es de esperar bastante más.
- Crece con cada presupuesto que se guarda: no depende de cuántas obras hay en el tablero.
- La máquina de pruebas es más rápida que un hosting compartido. Allá es de esperar que tarde más; cuánto, no se pudo medir.

### Causa 2, una vez por hora: el respaldo

El primer pedido con usuario de cada hora toma el respaldo de las últimas 24 horas antes de contestar (`_copias.php`). Con los datos del banco: **2,2 segundos** si algo cambió desde la copia anterior; 0,2 si no cambió nada.

- Si ese pedido es el de las fichas, las fichas esperan.
- Con una pantalla abierta y a la vista, casi siempre lo toma la pregunta de cada 3 segundos y nadie lo nota, salvo quien justo guarda algo en ese momento.
- Una pestaña escondida no pregunta. Quien abre el tablero, o vuelve a su pestaña, antes que nadie en esa hora es quien espera.
- Es lo que mejor explica un "a veces". Es una lectura: allá no se pudo medir.

### Lo que no es

- Dibujar las fichas en el navegador.
- La pregunta de cada 3 segundos: contesta en una milésima y no lee ninguna ficha.
- Sesiones de PHP que se esperen unas a otras: el sistema no las usa.
- La compresión o el guardado de los archivos fijos: están bien.

### Lo que desde acá no se ve

Cuánto tarda de verdad el servidor de Hostinger, cuánto procesador y disco le dan a la cuenta, si después de un rato sin uso vuelve a leer todo del disco (ahí los 134 MB pesan mucho más que acá), y la red de cada persona.

## Qué cambió

Solo la causa 1, y solo en cómo el servidor junta los datos: **lo que contesta es lo mismo que contestaba, letra por letra.**

- **El servidor guarda aparte lo poco que el tablero lee de cada cliente.** Un archivo de trabajo, el índice (`bs-data/.tablero-clientes.cache.json`): un renglón por archivo de `clientes/`, con la "firma" del archivo (su inodo, su tamaño y sus dos horas), lo que el tablero lee de él y el día en que se leyó. Con los datos del banco pesa 0,28 MB, contra 126.
- **En cada pedido mira la firma de cada archivo, que no abre nada, y vuelve a leer solo el que cambió.** Es la misma señal en la que ya confía el tablero en vivo.
- **Qué guarda de cada cliente:** el cliente y, de sus cotizaciones, las que son obra (aprobado), archivada (entregado) o están en la papelera. De adentro de cada presupuesto, el color y el material de cada pieza y la zona del flete: es lo que el tablero lee para decir el material y la zona. De un cliente que no tiene ninguna de esas cotizaciones guarda que no tiene nada.
- **Con los datos del banco, el pedido de las fichas pasó de 0,27–0,42 segundos a 0,009–0,012.** Los números, en "Resultado de las pruebas".
- **El primer pedido después de subirlo tarda como antes, una vez:** arma el índice leyendo todo.

Las reglas, que están escritas en el código:

1. La firma se toma antes de leer el archivo. Si alguien lo escribe en el medio, queda guardado con la firma de antes y el próximo pedido lo vuelve a leer. Nunca al revés.
2. Un archivo escrito en este segundo o en el anterior todavía no se guarda: se lee en cada pedido hasta que se asienta.
3. Si el índice falta, está dañado o es de otra versión, se arma de nuevo leyendo todo, como antes.
4. Guarda solo lo de los archivos que existen.
5. **Al índice entra solo lo que salió entero del archivo mismo.** Si un archivo no se pudo leer o está dañado, se lo lee como siempre (con su `.bak`) y no se guarda nada: se vuelve a intentar en cada pedido. Así una lectura que falló una vez no queda guardada como "este cliente no tiene nada", y lo que vino de un `.bak` no queda como si fuera el archivo. Y se guarda solo si, vuelto a leer, queda idéntico.
6. **Repaso del día:** los renglones que no se leyeron hoy se vuelven a leer aunque la firma no haya cambiado, de a 40 por pedido, primero los más viejos. Si alguna vez la firma no alcanzara para ver un cambio, lo viejo dura, como mucho, hasta el repaso del día siguiente.
7. **Nunca se escribe nada a partir del índice.** Sirve solo para mostrar. Cada acción (tildar, mover, editar, archivar) lee el archivo de verdad, con su candado, igual que antes.

## Lo que no se tocó

- **El respaldo de cada hora** (la causa 2). Es el respaldo: no se le cambia nada sin que el dueño lo pida. Qué se podría hacer está en "Known unknowns".
- **Presupuestos, Control, el cierre del mes, la papelera y la limpieza de las 3 de la mañana,** que también abren todos los archivos. Presupuestos tardó 0,27 a 0,66 segundos con los datos del banco; Control, 0,27 a 0,35.
- La página del tablero, el calendario y Relación-Contrato: ni una letra. Ninguna regla, ningún permiso, ningún dato guardado.

## Dónde vive

- `site/public_html/calculadora/api/_tablero.php`: `bs_tablero_clientes()` (leer con el índice), `bs_tablero_cliente_liviano()` y `bs_tablero_presupuesto_liviano()` (qué se guarda), `bs_tablero_indice_version()`, `bs_tablero_indice_fiel()` y `bs_tablero_indice_guardar()`. Qué se guarda está dicho en tres listas: `BS_TABLERO_ESTADOS`, `BS_TABLERO_PIEZA` y `BS_TABLERO_FLETE`. El repaso, `BS_TABLERO_REPASO`.
- `site/public_html/calculadora/api/tablero.php`: el GET de las fichas recorre `bs_tablero_clientes()`. Es el único lugar que la usa.
- El índice: `bs-data/.tablero-clientes.cache.json`, al lado de `.colors-db.cache.json`. No entra en el respaldo (que copia solo los archivos de su lista) ni en la copia afuera (que saltea lo que empieza con punto). No vive en `tablero/` ni en `clientes/`, que son las carpetas que mira el tablero en vivo: armarlo no dispara ningún aviso de cambio.
- **Si alguna vez se sospecha del índice:** borrarlo no rompe nada (se arma solo en el pedido siguiente). Y volver al código de antes es subir los dos archivos del commit `8f3eacf`; ese código no mira el índice.

## Lo que eligió quien lo hizo

El dueño pidió revisar. Todo lo que sigue lo eligió quien lo hizo; no está decidido por él.

1. **Arreglar la causa principal en lugar de solo informarla.** No cambia nada que se vea ni ninguna regla, y el deploy lo decide él al pegar el bloque.
2. Que sea un índice por archivo, con la firma del archivo, y no otra cosa (un solo archivo con todas las obras, por ejemplo, que habría que mantener al día desde cada lugar que escribe).
3. Qué guarda el índice de cada cliente: las tres listas.
4. La firma (inodo, tamaño y las dos horas) y la regla de los dos segundos.
5. El repaso del día: 40 archivos por pedido, primero los más viejos.
6. Dónde vive el índice, y que no entre en el respaldo ni en la copia afuera.
7. Que un renglón se guarde solo si salió entero del archivo mismo y vuelve idéntico.
8. Que el material de cada pieza (`mat`) se guarde aunque hoy el tablero no lo muestre: lo lee la misma función que arma el color.
9. Que, si durante la subida queda un archivo nuevo con el otro viejo, el tablero siga andando (el `tablero.php` nuevo trae la lectura de antes por si `_tablero.php` todavía es el viejo).
10. **No tocar el respaldo de cada hora.**
11. **No tocar Presupuestos ni Control.**

## Knowns

- Con datos del tamaño de los reales, en el banco, el pedido de las fichas tardaba 0,27 a 0,42 segundos y tarda 0,009 a 0,012.
- Lo que contesta el servidor es idéntico al de antes, comparado letra por letra para los tres roles, para las fichas y para las archivadas, en el banco común y en el grande (→ "Resultado de las pruebas").
- El índice no entra en ninguna de las dos copias (comprobado en las dos).
- Armar o rehacer el índice no dispara el aviso de cambio del tablero en vivo (comprobado).
- Subir los dos archivos no hace recargar las pantallas abiertas: el aviso de "página nueva" mira solo la página del tablero, que no cambió.

## Known unknowns

- **Cuánto tarda en el servidor de verdad, antes y después.** No se ve desde acá. Lo dirá el dueño después de subirlo.
- **Si estas dos causas son lo que él nota.** Son las que se encontraron y se midieron; puede haber otra que desde acá no se ve (su red, el servidor compartido).
- **El respaldo de cada hora sigue haciendo esperar al primer pedido de la hora.** Dos caminos posibles, para preguntarle:
  - que, antes de leer todo para comparar, mire las firmas de los archivos y, si no cambió ninguna, no lea nada (ahorra los 0,2 segundos de las horas sin cambios y buena parte de los 2,2);
  - que comprima menos: en el banco la copia pasó de 1,3 a 0,22 segundos, con copias un 70 % más pesadas.
- **Presupuestos y Control siguen abriendo todo.** Se puede hacer lo mismo, con su propia prueba.
- **Se da por hecho que el sistema corre en una sola máquina con su disco.** En un disco de red compartido entre varias máquinas, la firma podría tardar en mostrar un cambio; ahí también tardaría el tablero en vivo, que mira lo mismo.
- **Los once puntos de "Lo que eligió quien lo hizo"**, hasta que el dueño los vea.

## Unknown unknowns

- Un disco donde las horas de los archivos no se comporten como se espera (un reloj que retrocede, una migración del hosting). El repaso del día lo acota: lo viejo no pasa del día siguiente.
- Que el tamaño de los datos reales esté repartido distinto que en el banco (pocos archivos enormes, por ejemplo). El índice guarda lo mismo de cada uno, pero el primer pedido tardaría distinto.
- Algo del servidor compartido que cambie de un momento a otro (vecinos, límites) y que ninguna medición de acá puede mostrar.

## Resultado de las pruebas

Todo en el banco, con datos inventados. La máquina de pruebas es más rápida que el hosting: los tiempos sirven para comparar antes y después, no para saber cuánto tarda allá.

**Los tiempos** (banco grande: 1.433 archivos de clientes, 126 MB, 80 obras vivas y 150 archivadas):

- El pedido de las fichas, doce veces seguidas: antes, 266 a 421 milésimas; ahora, 9 a 12. El de las archivadas: antes, 274 a 292; ahora, 10 a 12.
- El primer pedido con el código nuevo, que arma el índice: 550 milésimas. El índice pesa 0,29 MB.
- En frío, tres veces cada uno: antes, 0,49 a 0,54 segundos; ahora, 0,020 a 0,022.
- Varias pantallas a la vez, con los cuatro procesadores: cinco, de 0,28–0,55 segundos a 0,011–0,020; diez, de 0,33–0,87 a 0,010–0,032.
- Varias pantallas a la vez, con PHP en un solo procesador: tres, de 0,57–0,84 segundos a 0,028–0,036; cinco, de 0,93–1,69 a 0,034–0,050; diez, de 2,1–3,0 a 0,052–0,106.
- En la página, abierta en un navegador, tres vueltas de cada uno: la primera ficha aparecía a los 0,54–0,58 segundos de empezar a cargar y aparece a los 0,16–0,18 (0,43 en la primera vuelta, en la que el navegador recién arrancaba).

**Que sale lo mismo:**

- **La respuesta del servidor, contra la del código publicado (`8f3eacf`), letra por letra,** para los tres roles, las fichas y las archivadas, en el banco común (20 fichas) y en el grande (80 y 150): igual, armando el índice y usándolo. Lo único que puede variar entre dos pedidos es el sello del tablero en vivo, que en el segundo siguiente a una escritura sale distinto cada vez, con cualquiera de las dos versiones.
- **Después de cada tipo de cambio, hecho por los caminos de verdad** (161 comprobaciones): la nota; el nombre, el teléfono y la dirección; el material; a la papelera y de vuelta; archivar y devolver; un presupuesto nuevo de la calculadora y una versión nueva del de una obra; cambiar un estado desde Presupuestos; borrar un presupuesto suelto y el de una obra viva; una obra nueva desde su contrato; usar un respaldo y deshacerlo; archivos con nombres que no son de cliente, vacíos, cortados o que son una carpeta; el índice borrado, vacío, cortado, con basura o de otra versión; 40 escrituras en el mismo segundo y con el mismo tamaño; y cinco lectores pidiendo sin parar mientras se hacen 120 cambios.
- **Clientes armados al azar** (40.000, con todo tipo de datos mal formados): lo que el tablero saca de cada uno es lo mismo leído del archivo entero y de lo que guarda el índice. Diez errores puestos a propósito en lo que se guarda (sacar la zona, el color, las de la papelera, entre otros) los detecta todos.
- **Las fallas del disco que no se pueden provocar desde afuera** (50 comprobaciones, con un disco de mentira que falla cuando se le pide): una lectura que falla una vez; un archivo dañado cuyo `.bak` no se puede volver a escribir, y después sin el `.bak`; uno dañado que sí se repara; el índice que no se puede escribir o leer; la carpeta que no se puede listar. En todos, lo mismo que la lectura de antes sobre el mismo disco. **Esta prueba encontró un error en la primera versión:** una lectura que fallaba una sola vez quedaba guardada como "este cliente no tiene nada" y la ficha no volvía hasta el repaso del día siguiente. De ahí salió la regla 5.
- **Un renglón falso puesto a mano en el índice** con fecha de ayer se corrige solo con el repaso; con fecha de hoy, la comparación lo detecta (es la prueba de que la comparación mira de verdad).
- **Durante la subida**, con un archivo nuevo y el otro todavía viejo, en los dos órdenes: el tablero contesta lo mismo, y el calendario, Relación-Contrato y Presupuestos abren.
- **El índice no entra en ninguna copia:** la copia afuera lista 1.439 archivos y el respaldo de cada hora 1.435, y ninguno es el índice. Rehacerlo no cambia el sello del tablero en vivo.
- **La regresión de siempre, dos veces el mismo día:** las 19 pruebas del tablero y el calendario y las 25 de contratos, primero con el código publicado y después con el nuevo. Los 44 resultados son iguales, uno por uno.
  - Algunas de esas pruebas hoy dan menos que el día en que se escribieron, con las dos versiones: usan fechas fijas de mediados de diciembre que ya pasaron (un plazo que ya venció, un día que ya no es "futuro", turnos que ya no generan recordatorio). No es un cambio del sistema. Por eso se comparó contra el código publicado corrido el mismo día, y no contra los números de otro día.
- No se probó en un navegador distinto de Chromium ni hace falta: la página no cambió.
