# Tablero de obras

Dónde está cada obra y qué le falta para avanzar. Vive en `blackstones.com.ar/presupuestos/tablero.php`, pestaña **Tablero** del hub. Lo usa el gerente de operaciones; entra con la misma contraseña del hub.

**Status:** v1 en producción desde 2026-11-14. Decisión: `01-strategy/decision-log/2026-11-14-tablero-de-obras.md`.

## Cómo funciona

- Una obra aparece sola cuando su presupuesto se marca **Aprobado** en Presupuestos.
- **Desde el 18/11/2026 el tablero ya no tiene "+ Cargar obra"** (decisión final del dueño: todo nace de Relación-Contrato). No quedó ni un link en su lugar (el dueño lo pidió sacar el mismo día): las obras se cargan desde Relación-Contrato. Lo que sigue describe los dos casos, que ahora los resuelve "Cargar en Por medir" desde el contrato (con N° de presupuesto, o sin N°):
  - **Con N° de presupuesto** (`0042`, o `0042-2` si tiene versiones): busca ese presupuesto de la calculadora y lo aprueba. La ficha queda atada al presupuesto real.
  - **Sin número** (cliente, teléfono, dirección, material; el renglón "Trabajo" se sacó de esta ventana el 15/11/2026 para aliviarla, y se sigue pudiendo cargar desde "Editar obra"): para obras que no pasaron por la calculadora. **No crea un presupuesto** (dueño, 17/11/2026): la ficha no aparece en la pestaña Presupuestos, no se lleva un N° de la calculadora y en el tablero y el calendario dice **"Sin N°"**. Cuando el presupuesto exista, se le pone su número desde "Editar obra".
    - Antes creaba un presupuesto aprobado en $ 0 con el siguiente número de la calculadora. Eso hacía que el N° de la ficha no coincidiera con el del contrato y que en Presupuestos aparecieran presupuestos que nunca se hicieron.
    - Por dentro la ficha necesita un número para existir: sale de una serie aparte, de 90001 en adelante (`BS_NRO_FICHA_MANUAL_DESDE`, `bs_tablero_nro_ficha_manual()` en `_tablero.php`). No se muestra. La numeración de presupuestos (`next-nro.php`, `save.php`, `add-manual.php`) ignora esa serie.
    - Las fichas a mano que ya existían conservan su número interno viejo; como están marcadas `manual`, también dicen "Sin N°" y salen de Presupuestos.
    - Archivada, queda en "Archivadas" del tablero como cualquier otra obra.
- En Por medir hay dos filtros, **Sin plano** y **Sin foto de bacha**, con la cantidad de fichas a las que les falta cada uno. Las obras que no llevan bacha no cuentan como faltantes. En Por instalar hay un filtro igual, **Sin turno**, para ver solo las que no tienen día u hora de instalación.
- **Buscador** arriba del tablero: por cliente, N°, material, zona, teléfono, dirección o instalador. En celular salta solo a la pestaña donde está la obra. **El teléfono se encuentra como venga (dueño, 20/11/2026):** pegado de WhatsApp ("+54 9 11 5555-1234"), con el 9 adelante ("9 11 5555-1234"), con 0 y 15 ("011 15 5555-1234"), todo junto ("1155551234") o sin la característica ("5555-1234"). A medio escribir ya va mostrando, y con solo el prefijo ("+54 9") no esconde nada. Un N° corto se sigue buscando como texto. Antes "+54 9 11 …" no encontraba nada: el buscador partía lo escrito en palabras. La función que reconoce el teléfono (`telFormas`) está igual en el tablero y en Relación-Contrato.
- La tarjeta se identifica con el código del presupuesto: N° de cliente + versión (`0042-1`).
- La tarjeta se **arrastra** de una columna a otra, o se avanza con el botón **Siguiente**. Las dos cosas hacen lo mismo y respetan la misma regla.
- **Regla única:** para avanzar hay que tener todos los tildes de la columna en la que está la tarjeta. Hacia atrás se mueve libre.
- En celular se ve una columna a la vez. Para arrastrar: mantener apretada la tarjeta y soltarla sobre la pestaña de destino.

## Fichas plegadas y columnas de alto fijo

Para que el tablero no sea una página infinita (decisión del dueño, 2026-11-15):

- **Fichas plegadas:** cada ficha se ve en tres renglones como mucho (cuatro hasta el 25/11/2026, cuando la nota pasó a "Ver notas", en los tres puntitos; barrido de diseño del 19/11/2026): N° y cliente con su lugar en la cola; material y trabajo; una fila corta con cómo está (la fecha y hora en texto, y pastilla solo para lo que pide atención: atrasada, "Sin fecha", "Sin turno", "Falta la hora", "Falta confirmar", "Se pisa", "Plazo vencido"; "Hoy", en una pastilla de tinta; "Vence el…" va en ámbar sin fondo; lo hecho, en tinta con un tilde verde adelante; "Lista para pasar", en verde, cuando tiene todos los tildes). La nota ya no va en la ficha: si la tiene, al lado de los tres puntitos hay una notita que la abre. El contador "3 de 7" ya no va en la ficha cerrada. Se abre al tocarla y se vuelve a plegar con la flechita. Vienen todas plegadas; "Abrir todas las fichas" (arriba) las muestra completas y lo recuerda. Si el buscador deja una sola ficha, se muestra abierta.
- **Columnas de alto fijo (computadora, hasta el 17/12/2026):** el tablero entraba en una pantalla y cada columna se recorría por dentro, con su título siempre a la vista. Desde ese día no hay vista en columnas: en todas las pantallas la página se desplaza como en el celular, con las fichas plegadas. → "Sin vista en columnas (17/12/2026)", al final.
- **Cómo se ve un filtro (16/11/2026):** apagado, todos iguales (fondo blanco, borde gris). Si adentro hay algo urgente ("Necesitan continuar", "Sin fecha", "Sin turno", "Se pisan"), lo marca solo **el número en rojo**. Prendido, relleno en el color de la etapa, igual para todos. Antes los urgentes iban pintados de rojo aunque estuvieran apagados y parecían ya seleccionados (lo marcó el dueño). Desde el 19/11/2026 la misma regla vale para los avisos de arriba del tablero y de arriba de cada columna: ya no llevan fondo rojo ni "!"; son texto con el número en color, y se rellenan al prenderlos.
- **Filtros detrás de "Filtrar":** los filtros de cada columna se muestran al tocar ese botón (queda recordado). Un filtro prendido siempre se ve, y cerrar "Filtrar" los apaga. Los avisos rojos de arriba de la columna siguen prendiendo su filtro con un toque.
- Plegada o abierta, la ficha se arrastra igual.
- **Entregado, sin abrir la ficha (16/11/2026; cambió el 19/11/2026):** en Por cortar y Por fabricar la ficha plegada dice "Entregado" en verde cuando ya se le dio la obra al cortador o al fabricador. La que no se entregó ya no dice "Sin entregar" en cada ficha: lo dice una vez el aviso de la columna ("9 sin entregar"), que además las filtra. Cuando ya está cortada o fabricada, pasa a decir eso. El texto sale de `urge_ok_txt`, en `$BS_ETAPAS`.
- **Etapas plegables (16/11/2026 al 17/12/2026, computadora; salieron con la vista en columnas):** cada etapa tenía una flechita al lado del contador. Se pliega **hacia arriba**: queda solo el título con su contador y un "!" rojo si tiene algo por avanzar o sin fecha; no cambia de ancho ni mueve a las demás. Se despliega tocando el título en cualquier lado. Se puede soltar una ficha sobre una etapa plegada. Queda recordado en ese navegador (`bs-tablero-cerradas`). En tablet y celular no aplica: ya se ve de a una etapa por vez. (La primera versión plegaba hacia el costado, como una tira; el dueño pidió que sea hacia arriba.)

## Pantallas: celular, tablet y computadora

Pasada de diseño del 16/11/2026 (pedido del dueño: que se trabaje bien en celular y sobre todo en tablet). Vale para el tablero y el calendario.

| Ancho de pantalla | Tablero | Calendario |
|---|---|---|
| Menos de 700 px (celular) | Una etapa a la vez, con las pestañas de colores arriba. Fichas en una columna. | El mes en lista (agenda). |
| 700 a 1099 px (tablet parada, tablet chica acostada) | Una etapa a la vez con pestañas, y las fichas en **2 columnas** (3 desde 960 px). Se leen de izquierda a derecha, en el orden de la cola. | El mes en grilla, con los pendientes arriba. |
| 1100 px o más (tablet acostada, computadora) | Una etapa a la vez con pestañas, y las fichas en las columnas que entren, de 300 px como mínimo (4 en una pantalla de 1440 px). Hasta el 17/12/2026 eran las 5 columnas juntas, o esto con el interruptor "Por etapa". Entre 1100 y 1279 px los márgenes se achican. | Mes en grilla y panel de pendientes al costado. |

**Interruptor de vista en computadora (dueño, 19/11/2026; salió el 17/12/2026).** **Desde el 17/12/2026 no hay interruptor ni vista en columnas** (dueño: "sacamos la vista Kanban; la vista que quedará por defecto es la de Por etapa, la que ya existe"): en todas las pantallas el tablero se ve por etapa. → "Sin vista en columnas (17/12/2026)", al final. Lo que sigue es cómo era. Arriba del tablero, en pantallas de 1100 px o más, había un interruptor **Columnas | Por etapa**:

- **Columnas:** la vista de siempre, las cinco etapas una al lado de la otra. Es la que venía de entrada.
- **Por etapa:** la vista de la tablet en la computadora: una etapa a la vez, con las cinco pestañas de colores arriba y las fichas de esa etapa en varias columnas (las que entren, de 300 px como mínimo; 4 en una pantalla de 1440 px).
- Se recuerda en ese navegador (cada persona elige la suya). No cambia ningún dato: es solo cómo se mira.
- Todo funciona igual en las dos: tildes, "Más", los tres puntitos, y arrastrar una ficha (en "Por etapa" se suelta sobre la pestaña, como en la tablet).
- Plegar etapas es de la vista en columnas: en "Por etapa" una etapa plegada se ve entera, y al volver sigue plegada.
- En pantallas de menos de 1100 px el interruptor no aparece, porque ahí la vista ya es por etapa.
- **Los días que lleva cada ficha en su etapa se ven solo donde se mira una etapa a la vez (dueño, 4/12/2026). Desde el 17/12/2026, sin vista en columnas, se ven en todas las pantallas.** "El tiempo que ha estado una ficha en una etapa, medido por días"; "mejor que se vea en la vista por etapas, no en la vista de columnas; ahí sí se puede agregar magistralmente sin saturar". En "Por etapa" (y en la tablet y el celular, que siempre son así) la ficha dice "1 día", "6 días" al final del renglón del material, en gris y a plomo con los tres puntitos. La que entró hoy dice "Entró hoy" (dueño, mismo día: "los que entraron hoy, debe decir entró hoy"). Cada pase de etapa lo pone en cero, y no se frena cuando el trabajo de la etapa ya está hecho: cuenta hasta que la ficha pasa a la etapa siguiente. En "Columnas" no aparece: la ficha es angosta y a las de material largo les sumaba un renglón (medido: 2 de 38 a 1280 px de ancho, 5 de 38 a 1100 px). Tampoco en la ventana de la ficha que abre el calendario, que ya tiene el historial a la vista. → `01-strategy/decision-log/2026-12-04-dias-en-la-etapa.md`

**La barra de arriba, ordenada (dueño, 19/11/2026: "organizar esto mejor, orden y desaturación").** Eran cinco botones con marco y la fecha. Ahora, de izquierda a derecha: el buscador, la fecha (en gris, es un dato y no un botón), "Abrir todas / Plegar las fichas" sin marco, y **"⋯"**. Hasta el 17/12/2026 iba también el interruptor de vista, después de la fecha.

- **Ningún botón de la barra lleva marco** (hasta el 17/12/2026, el único con marco era el interruptor de vista), para que la barra no compita con el tablero.
- **"⋯" guarda lo que se usa de vez en cuando:** Exportar tablero, Archivadas · N y Papelera · N. Archivadas y Papelera aparecen solo si hay algo adentro, como antes. A quien no le queda nada en ese menú (Planos y bacha), el "⋯" no le aparece.
- **Cada preferencia se recuerda por separado** en el navegador: la vista (`bs-tablero-disposicion`) y abrir/plegar (`bs-tablero-vista`). En la primera versión del interruptor compartían la misma clave y al recargar una pisaba a la otra; se corrigió el mismo día. Desde el 17/12/2026 `bs-tablero-disposicion` ya no se lee: queda en el navegador de quien la eligió, sin efecto.

Reglas que se cuidan en todas las pantallas:

- **Lo que se toca mide lo que mide un dedo: 44 px como mínimo desde el 17/12/2026** (antes, 36 a 42). En pantallas táctiles (también una tablet acostada, aunque mida lo que una computadora) los tildes, botones, pestañas y enlaces son más grandes. Donde se puede, crece lo que se toca y no lo que se ve. La computadora con mouse no cambia (→ "La tablet del supervisor (17/12/2026)", más abajo).
- **Los campos de texto usan letra de 16 px en táctil.** Con menos, iPhone y iPad hacen zoom solos al tocar un campo.
- **El teclado de la tablet no tapa la ventana (17/12/2026).** La ventana se acomoda arriba del teclado y el campo y los botones quedan a la vista. "Editar obra" y la bacha no abren el teclado solos en una pantalla táctil (la bacha, solo con "Nuestra" sin modelo); Turno, Plazo, Seña y Nota sí, porque se abren para escribir eso.
- **Nada ensancha la pantalla.** Un renglón largo (por ejemplo el material de una ficha plegada) se corta con "…"; antes podía ensanchar la columna más que el celular y cortar las fichas.
- **Una sola marca por ficha (19/11/2026).** Una barra roja a la izquierda si algo la frena (atrasada, sin turno, se pisa); la próxima de la cola lleva el único marco en el color de su etapa, con el rótulo "Próxima" (en gris) y su número lleno. El motivo siempre está en las etiquetas. Las fichas ya no repiten el color de la etapa en el borde: el color es de la columna (su fondo, teñido suave, su línea de arriba y el fondo de su contador). Desde el 17/12/2026, sin vista en columnas, es de la pestaña de la etapa (llena la que se está mirando, y una raya abajo en las otras). La ficha que se está cortando o fabricando lleva una franja en tinta arriba que lo dice, y el marco en tinta: no es una marca más, es el estado de la ficha (→ "Cortando ahora", al final).
- **En celular y tablet, los avisos de arriba van en un renglón que se desliza de costado**, para no comerle alto al tablero, y la barra de páginas deja a la vista la página actual.
- **Pendientes del calendario resumidos:** cuando el panel va arriba del mes (celular y tablet parada) muestra los primeros y un botón "Ver los N pendientes".
- Los efectos al pasar el mouse solo existen donde hay mouse (en táctil quedaban pegados después de tocar).
- Arrastrar con el dedo funciona igual en tablet: mantener apretada la ficha y soltarla sobre la pestaña de la etapa. Hasta el 17/12/2026, en la tablet acostada grande (1100 px o más) se soltaba sobre la columna.

### Auditoría de tablet del 18/11/2026

El dueño preguntó si el tablero y cada pestaña están optimizados para tablet. Se midió cada pestaña con pantalla táctil en tres tamaños (820 × 1180 parada, 1180 × 820 acostada, 768 × 1024 parada chica), con las ventanas más usadas abiertas: desborde de costado, lo que se toca y mide menos de 36 px, campos con letra de menos de 16 px.

| Pestaña | Cómo dio | Qué se hizo |
|---|---|---|
| **Tablero** | Sin desbordes. Quedaban chicos los avisos de arriba de cada columna (29 px) y los links "Editar obra" / "Borrar ficha" (34 px). | Corregido: 0 cosas chicas en los tres tamaños, también con la ficha abierta y el menú de tres puntitos. |
| **Calendario** | Sin desbordes. Las obras del mes medían 30-32 px de alto, las franjas 22 px, y el buscador y los campos del Cronograma tenían letra de menos de 16 px. | Corregido: obras del mes 36 px, franjas 30 px, buscador y "Cronograma" 42 px, campos a 16 px. Las franjas quedan en 30 px a propósito: son anchas y más altas le comen lugar al mes. |
| **Relación-Contrato** | Parada, bien. Acostada en tablet ancha (1180 px) le tocaban los tamaños de computadora: filtros de 33 px y "Más acciones" de 30 px. | Corregido: en tablet acostada usa los mismos tamaños táctiles que parada, sin cambiar la planilla. |
| **Control** | Sin desbordes. El tilde "Hecho" medía 24 px. | Corregido: 32 px en táctil. |
| **Usuarios** | Bien. | Nada. |
| **Stock** | Es un cartel de "en construcción". | Nada. |
| **Presupuestos** | **No está pensada para tablet.** La planilla no entra parada (la fecha y las acciones quedan a la derecha, hay que deslizar), y los botones de cada renglón miden 25 px y los casilleros 16 px. | Sin tocar: es un rediseño (qué columnas se ven, cómo se muestran las acciones) y lo decide el dueño. |
| **Calculadora** | **Es una herramienta de computadora.** No se desborda, pero los campos de cada fila miden 29 px con letra de 12,5 px y los botones de fila 24 px. | Sin tocar: es la herramienta de cotizar y cualquier cambio de tamaños mueve toda la grilla. Lo decide el dueño. |

El guion de la auditoría queda con las pruebas (`tablet-audit.js`): se puede volver a correr después de cualquier cambio de diseño.

### La tablet del supervisor (17/12/2026)

El dueño: "El supervisor usa tablet, nosotros PC. Asegurate de que en la tablet el responsive, lo adaptado, esté perfecto, en todo sentido, sobre todo el tablero." Se midió todo con la pantalla táctil en siete tablets (iPad 9 parado y acostado, Galaxy Tab S9 parado y acostado, iPad Air acostado, iPad 11 con la letra agrandada, iPad Pro 13 parado), en claro y oscuro, con cada ventana abierta, el arrastre con el dedo y el teclado. El detalle, lo que se eligió y las pruebas: `01-strategy/decision-log/2026-12-17-tablero-en-vivo-fabricando-y-tablet.md`.

- **Nada se salía de la pantalla ni había errores.** Lo que había eran cosas chicas para el dedo, la barra de arriba en dos renglones en la tablet acostada chica y el teclado tapando los botones de una ventana.
- **Todo lo que se toca mide 44 px como mínimo,** solo en pantallas táctiles. La computadora con mouse no cambió nada: se midió la caja de cada elemento, antes y después.
  - Los tres puntitos, la notita y la flecha de la ficha abierta van cada 44 px.
  - El teléfono y la dirección de la ficha abierta se tocan en el renglón entero (medían 18 px).
  - El interruptor claro/oscuro (30 de alto) y el círculo de quién está trabajando (26 o 32 de ancho) se dibujan igual y se tocan en 44, también en las otras pantallas.
  - La ficha cerrada mide lo mismo; la abierta crece de 18 a 26 px, y con "Más", unos 60.
- **De 900 a 1099 px (tablet acostada), la barra de arriba va en un renglón,** como en la computadora: 44 px en lugar de 98.
- **De 600 a 699 px, las pestañas y la barra de páginas son de tablet;** las fichas siguen en una columna.
- **El teclado:** la ventana se acomoda arriba del teclado (regla de arriba, "El teclado de la tablet no tapa la ventana").
- **Las ventanas y el menú usan el alto que de verdad se ve,** sin las barras del navegador.
- **Las otras pantallas:** el calendario, Relación-Contrato, Presupuestos y Control pasan también a 44 en lo que se toca, y los campos de Presupuestos y Control a 16 px (el iPad hacía zoom al tocarlos). La grilla del mes del calendario y la ventana del contrato no se tocaron; en cada renglón de Relación-Contrato, el teléfono y la etapa siguen siendo links de texto (el renglón entero se toca y abre el contrato); la planilla de Presupuestos, parada, se sigue deslizando de costado. La calculadora no se tocó.
- **No se probó en una tablet de verdad:** en Chromium, emulando las siete tablets. El teclado se simuló.

## Colores

Cada etapa tiene un color fijo, que se repite en la columna, el borde de la tarjeta, la pestaña del celular y el botón que lleva a esa etapa: **Por medir** azul, **Por cortar** gris grafito, **Por fabricar** naranja, **Por instalar** violeta, **Por archivar** verde, **Retiro en local** turquesa. El rojo queda reservado para lo que está mal (atrasada, no puede pasar).

Al levantar una tarjeta, las columnas que la reciben se encienden en su color y las que no, se apagan (desde el 17/12/2026, sin columnas, lo hacen las pestañas). Sobre una columna, la tarjeta dice "Soltar en …" con el color de destino, o "Falta: …" en rojo. Al soltar, late una vez en el color nuevo; si no podía pasar, sacude y vuelve.

Los colores se cambian en un solo lugar: las clases `.et-*` al principio del CSS de `presupuestos/tablero.php`.

## Las columnas y sus tildes

| Columna | Fecha de la tarjeta | Para salir hace falta |
|---|---|---|
| **Por medir** | Medición | Medidor · Medido (botón) · Medidas y planos listos · Trajo la seña · Tenemos la bacha · Tenemos la placa · Piso y ascensor · Medición aprobada |
| **Por cortar** | (sin fecha: por semana de entrega, con el mismo color junto) | Cortador · Entregado al cortador · Cortado (botón) · Medida de mesada correcta · Medida de zócalos correcta · Color de mesada correcto · Traforos / agujeros correctos · Corte aprobado |
| **Por fabricar** | (sin fecha: por semana de entrega, con el mismo color junto) | Fabricadores · Entregado al fabricador · Fabricado (botón) · Medida y color correctos · Inglete y zócalos · Es la bacha correcta · Bacha hacia el lado correcto · Fabricación aprobada |
| **Por instalar** | Instalación, con día y hora (se avisa "Sin turno" mientras falten; **no frenan el pase** desde el 18/11/2026) | Dirección confirmada · Instaladores · Instalado (botón) · Entregado y conforme · Instalación aprobada. "Turno confirmado" no frena |
| **Por archivar** | — | Saldo cobrado |
| **Retiro en local** (cuadro aparte, abajo) | Retiro | Seña cobrada · Pieza terminada · Se avisó al cliente · Retirada · Saldo cobrado |

Una mesada que **se retira** (lo dice su contrato) hace el mismo camino, con otros tildes en Por medir y en Por instalar. → "Se retira", al final de este doc.

### Las aprobaciones (17/11/2026)

Cada etapa de trabajo cierra con una aprobación: **Medición aprobada**, **Corte aprobado**, **Fabricación aprobada** e **Instalación aprobada**. Las dos de las puntas se sumaron el 17/11/2026, cuando el sistema pasó a tener usuarios.

- **Queda quién la dio.** En la ficha el tilde dice "Medición aprobada · Nombre", y en el historial aparece con su fecha. Vale para las cuatro; las que se tildaron antes de que hubiera usuarios no tienen nombre.
- **No se aprueba lo que no se hizo.** "Medición aprobada" pide "Medido" e "Instalación aprobada" pide "Instalado". Si se saca ese tilde, la aprobación se cae sola.
- **Sin la aprobación la ficha no pasa de etapa**, como con cualquier otro tilde.
- **Las da quien tiene el permiso `tablero_aprobar`** (hoy, Administrador y Operador). → `usuarios.md`
- La lista está en `$BS_TILDES_APROBACION` (`_tablero.php`).

### "Marcar instalado" (17/11/2026)

Por instalar tiene su botón de etapa, igual que Medido, Cortado y Fabricado. Al tocarlo la ficha baja a "Ya instaladas · falta la aprobación" y queda el día. Con "Instalado" puesto, una fecha de instalación que ya pasó deja de marcarse como atrasada. Si la obra se marca instalada sin el día o la hora del turno, la fecha sigue a la vista para completarla: sin el turno completo no pasa a Por archivar.

Cuatro tildes de Por medir piden un dato y lo dejan escrito en la tarjeta:

- **Medidor:** quién va a medir, uno o varios de la lista (Cesar, David, Negro, Jose; se edita en `$BS_MEDIDORES`). Después queda escrito quién midió.
- **Trajo la seña:** el monto, en $ o USD. Al escribirlo se va separando en miles (1.000 · 10.000 · 100.000 · 1.000.000). Es el bloqueante de salida de Por medir: la trae el medidor, o el cliente señó antes.
  - **En USD lleva la cotización del dólar (dueño, 8/12/2026):** "Acá en el tablero si es en USD debe ponerse la cotización del día; decir tomar automático o manual. En el automático debe decir cuánto lo está tomando." Al elegir USD aparecen dos botones y un campo: "Dólar del día · 1.645" (el automático, ya marcado, con el número que toma) y "Manual" (se escribe; el campo también pone sus puntos de miles). Al lado dice lo que equivale ("USD 500 = $ 822.500"). En dólares no se guarda sin cotización. La cotización queda con la seña de la ficha y viaja con ella al contrato. El tilde sigue diciendo lo de siempre ("Trajo la seña · USD 500"). El dólar del día es el de la calculadora (`/calculadora/dolar.php`); el tablero lo pide recién cuando se elige USD. Vacío, el campo no muestra nada (14/12/2026, del barrido: "1, 2, 4"; hasta ese día tenía un "1.575" gris de ejemplo, que se leía como una cotización guardada). Es la misma ventana que abre la ficha del calendario. → `01-strategy/decision-log/2026-12-14-tres-arreglos-del-barrido.md`
- **Tenemos la bacha:** de quién es (nuestra, del cliente, o no lleva) y **qué modelo es**. El modelo es obligatorio **solo si la bacha es nuestra** (la proveemos nosotros, así que sabemos cuál es). Si es del cliente se anota si se sabe, y no frena el tilde; si no lleva bacha, no aplica. Queda a la vista en la ficha y en las etapas siguientes. *(Cambiado 15/11/2026 por pedido del dueño: antes obligaba también con bacha del cliente.)* Tocar el tilde ya puesto abre la ventana para corregirlo o quitarlo. El buscador encuentra la obra por el modelo.
  - **Se puede anotar al cargar la obra** (15/11/2026): en "Cargar obra" hay un renglón opcional **Bacha: Nuestra · Del cliente · No lleva**, con el modelo si ya se sabe. Eso anota de quién es, **no tilda** "Tenemos la bacha": la pastilla queda sin tildar y dice "Bacha del cliente" o "Bacha nuestra · modelo", y el tilde se pone a mano cuando la bacha está en el taller (ahí se exige el modelo si es nuestra). La excepción es "No lleva": queda tildado, porque no hay nada que esperar. Si se anotó mal, la ventana de la pastilla tiene "Borrar el dato".
  - **Después de Por medir** (16/11/2026): la pastilla ya no está a la vista, así que el modelo se carga o corrige desde "Más" → **Editar obra**, que muestra el campo "Modelo de la bacha" en cualquier etapa si la obra tiene bacha anotada.
- **Piso y ascensor:** cómo sube la pieza. Planta baja, por ascensor o por escalera con cuántos pisos ($30.000 por piso si no entra en el ascensor).
- **Instaladores** (en Por instalar, no en Por medir): quiénes van, uno o varios de la lista (Negro, Espinola, Cesar, David, Jostin). La lista se edita en `$BS_INSTALADORES`, en `calculadora/api/_tablero.php`.

En Por fabricar hay un quinto tilde con dato: **Fabricadores**, uno o varios de su lista (Negro, Espinola, David, Jostin, Pedro, Jose; se edita en `$BS_FABRICADORES`). En Por instalar queda escrito quién la fabricó.

Esos datos quedan a la vista en las etapas siguientes ("Bacha del cliente · Sube por escalera, 3 pisos · Instalan: Negro, David").

Los demás:

- **Medido:** es un botón al lado de la fecha de medición, no una pastilla. Al tocarlo, donde decía la fecha pasa a decir "Ya medido · día" y la tarjeta pasa al grupo "Ya medidas", que desde el 16/11/2026 va **arriba** de la columna (antes iba al fondo). Debajo queda la cola de lo que falta medir, ordenada por fecha de medición y después por orden de llegada. Desde ese día se cuenta el plazo de entrega. Tocar "Ya medido" lo deshace.
- **Medidas y planos listos:** es un tilde aparte de Medido. Tildarlo no marca la obra como medida.
- **Tenemos la placa:** la placa del color está en el taller o reservada con el proveedor.
- **Entregado al cortador:** el cortador no ve el tablero; trabaja lo que se le entrega (plano u orden). Este tilde deja dicho que ya lo recibió.
- **Por cortar:** el cortador (Jose o Johander; se edita en `$BS_CORTADORES`) avisa que terminó con el botón **Cortado**. La ficha no avanza sola: baja a "Ya cortadas · esperando el control del gerente". Pasa a Por fabricar recién cuando el gerente tilda **Corte aprobado** y la mueve.
- **Por fabricar** es el control de la pieza antes de que salga del taller. Si la obra no lleva bacha, los dos tildes de bacha se tildan igual.
- **Por instalar** no tiene tilde de "instalada": pasar la tarjeta a Por archivar es decir que se instaló.

## Historial de la obra

Al avanzar, la ficha no pierde lo que ya pasó:

- **En la ficha:** una fila de hitos con su fecha ("Medido 24/10 · Cortado 16/11 · Corte aprobado 17/11 · Fabricado 20/11").
- **En "Más" → Historial:** por cada etapa anterior, todos los tildes cumplidos con el día en que se tildaron y su dato (quién midió, cuánto fue la seña, de quién es la bacha, quién cortó), y el día en que la obra salió de esa etapa.

Las fechas de los tildes se guardan desde que existe el historial. Lo tildado antes, o lo que vino del traspaso de la planilla, figura sin fecha (salvo la medición, que sí la tiene).

## Foto de bacha, plano y foto de entrega

En Por medir cada tarjeta tiene dos botones: **+ Foto bacha** y **+ Plano**. En Por instalar y Por archivar aparece **+ Foto entrega** (no es obligatoria). La foto de la bacha también se puede subir desde el cuadro donde se marca de quién es (nuestra, del cliente, no lleva).

Al tocar cualquiera de los tres botones se abre una ventana con dos caminos (16/11/2026, pedido del dueño):

- **Subir desde este dispositivo:** elige el archivo de la computadora o del celular, como antes.
- **Pegar el link de Drive:** el archivo queda en Drive y el tablero guarda solo el link. En la ficha se ve un cuadrito "Drive"; al tocarlo, "Abrir en Drive" lo abre en otra pestaña. No ocupa lugar en el servidor, que era la preocupación con las fotos de entrega. Quien lo abra tiene que tener permiso en Drive: el tablero no cambia los permisos ni mira el archivo. Solo se aceptan links `https` de Google (Drive, Docs, Fotos); el mismo link no se puede cargar dos veces en la obra.

Un link cuenta igual que un archivo: saca a la obra de los filtros "Sin plano" / "Sin foto de bacha" y entra en el máximo de 6.

- La bacha y la entrega aceptan fotos. El plano acepta fotos o PDF. Hasta 6 de cada tipo por obra (entre archivos y links), 10 MB por archivo.
- Las fotos se achican solas antes de subir (el plano queda más grande, para que se lea la letra chica).
- Las miniaturas quedan en la tarjeta en todas las etapas: el taller ve el plano y la bacha al controlar la pieza.
- Tocar una miniatura la abre; desde ahí se puede ver en grande o borrar (pide confirmar).
- **La foto abierta se ve tan grande como entra en la pantalla (dueño, 7/12/2026:** "cuando giro la imagen de un plano o una bacha, horizontal queda muy chiquita"**).** Antes se abría en la ventana común de 440 px, y una foto acostada no pasaba de 390 px de ancho en ninguna pantalla. Ahora la ventana crece con la foto: un plano A4 apaisado pasa de 390 × 276 a 891 × 630 en una computadora de 1440, y a 746 × 527 en la tablet parada. Girada, la vista previa se ve igual de grande. Una foto chica no se agranda por encima de su tamaño real. En el celular parado manda el ancho de la pantalla (de 316 a 356 px): para verla más grande está "Abrir en grande". La ventana abre ya en su tamaño, sin inflarse cuando llega la foto. Las demás ventanas miden lo de siempre. → `01-strategy/decision-log/2026-12-07-la-foto-abierta-se-ve-grande.md`
- **Girar una foto (16/11/2026):** en esa misma ventana, el botón "Girar" da un cuarto de vuelta por toque (en el sentido del reloj) y se ve al instante. Con "Guardar así" la foto girada reemplaza a la original para todos, incluida la miniatura de la ficha; "Cancelar" la deja como estaba. Sirve para las fotos de planos que quedan de costado. Solo fotos: los PDF y los links de Drive no se giran.
- Fuera de Por medir, los botones para sumar aparecen al abrir "Más".
- Adjuntar no es obligatorio para avanzar.

**Se ven también desde el contrato (25/11/2026).** La ficha del contrato en Relación-Contrato muestra el plano, la foto de la bacha y la foto de entrega de su obra, solo para mirar, también cuando la obra ya está archivada. Se suben, se giran y se borran acá, en el tablero. → `relacion-contrato.md`, "Enlazados: qué comparten el contrato y la ficha".

Los archivos se guardan en `bs-data/tablero/adjuntos/`, fuera de la web pública: solo se ven con la sesión del hub. Se borran junto con la obra cuando la purga de 180 días elimina el presupuesto.

Quién hace qué es un acuerdo interno, no un permiso del sistema: una persona carga fotos, planos y tildes; el gerente mueve las tarjetas de etapa. Hoy cualquiera con la contraseña puede hacer las dos cosas.

## Fechas y avisos

- **Medición / Instalación / Retiro:** un turno por tarjeta. Si la fecha pasó y la obra sigue sin cumplirla, la tarjeta se marca atrasada en rojo. En Por instalar el turno lleva día y hora (al poner el día, la hora es obligatoria), y mientras falte la tarjeta avisa "Sin turno"; **desde el 18/11/2026 no frena el pase a Por archivar** (ver "Qué frena el pase de etapa"). En Por medir el turno también puede llevar hora, pero es opcional: se puede dejar vacía y no frena nada.
- **Tres puntitos arriba a la derecha de cada ficha (dueño, 18/11/2026):** abren un menú chico, sin ocupar lugar en la ficha. Están en la ficha plegada y en la abierta (ahí, al lado de plegar).
  - **Ver notas** (dueño, 25/11/2026: "que las notas en tablero se puedan ver al dar en los 3 puntitos de la ficha; así no saturamos la ficha o tenemos que darle más y buscar la nota abajo"). Es lo primero del menú. Abre una ventana con la **nota de la ficha**, que ahí mismo se escribe, se corrige o se borra ("Guardar", o Enter), y la **nota del contrato**, que solo se lee y trae el link "Se cambia en Relación-Contrato". Si la ficha no tiene ninguna, el renglón dice "Agregar nota". **La ficha ya no muestra las notas**, ni cerrada ni abierta: si tiene alguna, al lado de los tres puntitos va **una notita**, y tocarla abre esa misma ventana sin pasar por el menú. (La primera versión tenía un punto negro; el dueño pidió algo mejor y eligió la notita entre tres propuestas.) Quien no opera el tablero (Planos y bacha) lee la nota de la ficha y no la puede cambiar; la del contrato no la ve.
  - **Cortando ahora** (dueño, 17/12/2026: "yo pondría abajo de la opción 'Agregar notas'"). Va justo debajo de la nota: es un interruptor, solo en Por cortar y mientras la ficha no esté cortada, para el Administrador y el Operador. Prendido, la ficha lleva una franja en tinta arriba que lo dice. → "Cortando ahora (17/12/2026)", al final.
  - **Plazo de entrega** (dueño, 15/12/2026: "desde el tablero, de forma sincronizada con calendario y relación contrato, pueda definir un plazo de entrega"). Abre la ventana del plazo de esa ficha. Lo tienen el Administrador y el Operador, en cualquier etapa (dueño, mismo día: "en tablero en cualquier etapa debo poder modificar el plazo de entrega"), también en Por archivar. Es la primera de las acciones (plazo, imprimir, calendario y Relación-Contrato): una sola raya arriba las separa de lo que se copia. → "El plazo de entrega, también desde el tablero", abajo.
  - **Copiar:** N° de presupuesto, Teléfono, Dirección y **Material** (dueño, 7/12/2026). Tocar uno lo copia tal cual figura y avisa "Se copió el teléfono: …". Lo que la ficha no tiene no aparece (una ficha "Sin N°" no ofrece el N°). El material se copia sin el ambiente que lo acompaña en la ficha: "Gris Perla", no "Gris Perla · Cocina recta".
  - **Imprimir plano** (dueño, 7/12/2026: "en los 3 puntitos del tablero agregar: copiar material, imprimir plano"). Aparece si la ficha tiene algún plano. Abre el cuadro de impresión con los planos listos: una hoja por plano, acostada o parada según el plano, llenando la hoja, con un renglón arriba que dice el N°, el nombre y el material. Con varios dice "Imprimir los 3 planos" y salen todos, y el renglón suma "Plano 2 de 3". No cambia nada en la pantalla. Qué dice el renglón de la hoja, que salgan todos los planos juntos y que el material se copie sin el ambiente lo eligió quien lo hizo: están en el decision log, esperando al dueño. → `01-strategy/decision-log/2026-12-07-copiar-material-e-imprimir-plano.md`
    - **Los PDF también (dueño, 16/12/2026: "si la ficha tiene más de 1 plano creo que solo toma 1").** Hasta ese día un PDF se abría en otra pestaña y, de varios, solo el primero. Ahora cada página del PDF sale en su hoja, para su lado, en la misma impresión que las fotos ("Plano 2 de 3 · pág. 1 de 4"; un solo plano de varias páginas, "Pág. 1 de 3"). Lo hace PDF.js, copiado en `presupuestos/pdfjs-6.5.438/`, que se carga recién la primera vez que se imprime un PDF. **Lo que no se puede imprimir desde el tablero lo dice una ventana antes de imprimir**, con un link para abrirlo e imprimirlo desde ahí: un link de Drive, un PDF que no abre, una foto que no carga o un PDF de más de 30 páginas; "Imprimir" manda los demás y cerrarla no imprime nada. Un solo plano que es un link de Drive se sigue abriendo directo. Si el navegador pide otro toque para imprimir (un celular, después de preparar muchas hojas), la misma ventana dice "Las 4 hojas están listas" y su botón es ese toque. En un iPhone o iPad con un sistema anterior a iOS 17.4 el PDF no se puede pasar a hoja y va a esa ventana. Once detalles los eligió quien lo hizo (que salgan en la misma impresión, la ventana, los topes, qué dice el renglón, entre otros). → `01-strategy/decision-log/2026-12-16-imprimir-todos-los-planos.md`
  - **Ir al calendario →** (para quien tiene acceso al calendario): abre `calendario.php?ficha=<clave>`, que se para en el mes de esa obra y le abre la ficha.
  - **Ir a Relación-Contrato →** (dueño, 15/12/2026: "bajo de ir al calendario poner ir a relación contrato"). Es lo último del menú, debajo de "Ir al calendario" y sin raya entre los dos. Es el mismo link que el botón "Relación-Contrato →" de la ventana del calendario: abre `relacion-contrato.php?ficha=<clave>`, que abre el contrato de esa ficha en su mes; si la obra no tiene contrato, abre la ventana para crearlo. Lo tienen el Administrador y el Operador (permiso `contratos`). Si la página de Relación-Contrato no existe, no sale. → `01-strategy/decision-log/2026-12-15-ir-a-relacion-contrato-desde-los-tres-puntitos.md`
  - Se cierra tocando afuera, con Escape o al desplazar la pantalla. Si no entra debajo de los puntitos se abre hacia arriba, y en una pantalla muy baja (el celular acostado) se desliza por dentro. No van en la ficha que muestra el calendario: ahí el teléfono y la dirección se copian a la izquierda. En esa ficha las notas siguen a la vista (la de la ficha y debajo la del contrato), porque no tiene este menú.
- **La nota de la ficha se guarda sola (19/11/2026).** Vale para el campo de "Más". Desde el 25/11/2026 la nota también se escribe en "Ver notas" (tres puntitos), que es una ventana con "Guardar" y "Cancelar", como "Editar obra". En "Más" se escribe así (o en "Editar obra"), en cualquier etapa. Antes se guardaba recién al salir del campo o con Enter, y lo escrito se perdía si enseguida se tocaba otra cosa: un tilde, "Menos", o el "Cerrar" de la ventana del calendario. Se reprodujo con el código de producción; en iPad y Safari pasa siempre, porque tocar un botón no saca el foco del campo. Ahora:
  - se guarda **al hacer una pausa mientras se escribe** (1,2 segundos), sin volver a dibujar la ficha ni sacar el cursor;
  - se guarda **antes de cualquier otra cosa que se toque** en la pantalla, y al salir de la página;
  - desde el calendario, al cerrar la ventana **la guarda el calendario** (la ficha de al lado desaparece con la ventana y su propio guardado no llegaría a salir);
  - los guardados del tablero van con `keepalive`: uno que ya salió termina aunque la página se cierre.
  - Cada guardado queda en el registro como un cambio de nota; escribiendo con pausas puede haber más de un renglón.
- **Cuánto tiempo estuvo en cada etapa (dueño, 18/11/2026):** el historial ("Más" en el tablero; a la izquierda de la ficha en el calendario; "Historial del tablero" en el contrato) dice, por cada etapa que ya pasó, "salió el … · estuvo N días", y al final la etapa actual con "está hace N días" (o "entró hoy"). No se guarda un dato nuevo: sale de los pases que ya se anotaban en la ficha (`hist`). Desde el 4/12/2026 los días de la etapa actual se ven también sin abrir "Más", en la vista por etapa (ver "Interruptor de vista", arriba), que desde el 17/12/2026 es la única. Días corridos; si pasó dos veces por la misma etapa (la devolvieron), se suman. Una ficha de la carga inicial, que entró directo en una etapa avanzada, no dice cuánto estuvo en las anteriores (no se inventa), y su primera estadía se cuenta desde el día en que entró al sistema.
- **La entrega de la ficha se ve más (dueño, 18/11/2026):** el renglón "Entrega estimada: semana del …" / "Vence el …" / "Plazo vencido el …" va en negrita y un punto más grande que el resto de la ficha. Los colores no cambiaron (ámbar cerca del plazo, rojo vencido). Desde el 15/12/2026 quien opera el tablero lo toca y se abre la ventana del plazo. Se ve igual que antes; en la computadora se subraya al pasar el mouse. En la ficha que abre el calendario no se toca: ahí el plazo tiene su campo al lado.
- **Qué frena el pase de etapa (dueño, 18/11/2026):** solo los tildes del trabajo de la etapa. En Por instalar: Dirección confirmada, Instaladores, **Instalado**, Entregado y conforme e **Instalación aprobada** (que a su vez pide "Instalado"). **No frenan:** el día y la hora del turno, ni "Turno confirmado" (en ninguna etapa). Una obra que se instaló sin que nadie cargara el turno pasa igual a Por archivar. Lo valida el servidor (`tablero.php`, acción `mover`), valga para el botón "Siguiente" o para el arrastre; la tarjeta muestra el botón en gris mientras falte algo y, al tocarlo, dice qué falta.
  - Ya instalada, la tarjeta deja de avisar "Sin turno" y de mostrar la fecha: no hay nada que cargar.
- **Sin fecha de medición:** una obra en Por medir sin fecha acordada es un estado indeseable. Sin fecha no hay plazo, y una obra sin plazo se queda olvidada. Por eso se marca en rojo con un "!", en tres lugares a la vez: la ficha ("Falta fecha de medición"), el encabezado de la columna ("3 sin fecha") y el filtro **Sin fecha**, que las deja a la vista. No frena el avance, y deja de avisar cuando la obra ya está medida.
- **Aviso rojo "!" en Por instalar:** la obra que no tiene día u hora de instalación se marca con un signo de exclamación rojo, y el encabezado de la columna cuenta cuántas están "sin turno". Rojo con "!" es que falta definir la fecha; rojo "atrasada" es que la fecha ya pasó.
- **Entrega estimada:** semana en que cae medición + plazo (20 días corridos para todo; hasta el 16/11/2026 el granito llevaba 15). Aparece al tildar "Medida tomada". Es guía: el orden de fabricación lo da la cola.
- **Lo ya cortado no salta de semana (16/11/2026, corregido el mismo día):** en Por cortar y Por fabricar manda el calendario: primero la **semana de entrega**, esté la obra hecha o no. Una obra **no sube por estar cortada**; queda en su semana. Dentro de la misma semana, lo ya hecho que espera el control va primero (por vencimiento) y después lo que falta, agrupado por color; **desde el 27/11/2026 el color manda también sobre lo ya cortado** (renglón de abajo, "Cola en Por cortar y Por fabricar"). Como se corta en orden de cola, lo ya cortado queda naturalmente arriba, y ahí lleva su título: una banda verde con tilde y contador ("Ya cortadas · Falta el control"). Si alguien corta fuera de orden una obra de una semana posterior, esa ficha se queda en su semana con su etiqueta verde "Ya cortado", sin pasar por encima de una vencida. Lo que falta hacer ("Necesitan cortarse (13)", cuenta solo lo no cortado) y el rótulo de cada semana ("Entrega: semana del 16/11 · esta semana") son texto simple: el dueño pidió mantenerlos así. En Por medir no hay semana de entrega todavía, así que "Ya medidas" sigue yendo primero. La primera versión del día subía todo lo ya cortado arriba de la columna; el dueño la corrigió: "Inés no sube por estar cortada, va arriba por el orden natural del calendario".
- **Hoy y la semana (16/11/2026):** arriba a la derecha, junto a la fecha de hoy, va la semana en curso de lunes a viernes ("Semana 16-20 de noviembre"; en celular, "Lun 16 nov · Sem 16-20"). En tablet el buscador pasa a su propio renglón para que entre.
- **Cola en Por cortar y Por fabricar (16/11/2026):** como no tienen turno, se ordenan por **semana de entrega** (la que vence antes, arriba) y dentro de la semana van **juntas las del mismo color**, para que dos Negro Boreal de la misma semana se corten una atrás de la otra. Entre colores de la misma semana va primero el que vence antes; dentro de un color, la que vence antes. **El mismo color va todo junto, esté cortado o no (dueño, 27/11/2026: "si son de la misma semana y el mismo material", la que falta tiene que ser la siguiente).** Hasta ese día se juntaban solo las que faltaban cortar: con dos de tres ya cortadas, la tercera quedaba al final de la semana, detrás de los otros colores. Ahora, dentro de la semana, va primero el color que ya se empezó: sus cortadas y, pegada, la que le falta, que pasa a ser la primera de la cola de esa semana. Después, los colores sin empezar. La semana sigue mandando: una ficha no cambia de semana por su color. **Y el mismo color queda pegado de una semana a la otra (dueño, mismo día: "había una oportunidad para que blanco puro de la semana anterior quede pegado a blanco puro de la siguiente").** Cada semana arranca con el color con el que terminó la anterior, si lo tiene, y termina con un color que sigue en la semana siguiente. En el medio van, en este orden: los colores ya empezados; después los que no enganchan con ninguna semana, el suelto antes que el que son varios (en su ejemplo, un boreal solo "se pone de primero", arriba de dos suggar) y, a igual cantidad, el que vence antes. Un color ya empezado no se manda al final de la semana aunque siga en la otra: se termina primero. "Sin plazo todavía" no engancha con ninguna semana. Los cuatro ejemplos que escribió el dueño están en el decision log y son parte de la prueba. Un renglón marca dónde empieza cada semana ("Entrega: semana del 16/11 · esta semana"). Antes era por orden de llegada a la columna, que no miraba el vencimiento: por eso una obra que vencía el 22 podía quedar adelante de una ya vencida.
- **"Por definir" (18/11/2026):** es siempre la primera opción del campo de material, en "Cargar obra" y "Editar obra", para cuando el cliente todavía no eligió el color. Lo mismo en el contrato.
- **Material del catálogo (16/11/2026):** en "Cargar obra" y "Editar obra" el campo de material sugiere los colores de la calculadora (la misma lista que usa Presupuestos) y guarda con el formato "Marca · Color". Si el color no está en el catálogo, se guarda como se escribió. Las fichas viejas no se reescriben: el tablero **lee** el texto para reconocer el color ("Negro Boreal Pulido", "gris mara granito", "SUGGAR") y con eso las junta. Si el mismo nombre existe en varias marcas (Taj Mahal, Calacatta Gold) y el texto no dice cuál, no se asume marca. Lo que no reconoce se agrupa por el texto tal cual; para corregirlo, elegir el color de la lista en "Editar obra". El export trae la columna "Color reconocido" para revisar.
- **Cola:** dentro de cada columna van primero las que tienen turno (el más próximo arriba) y después por orden de llegada a esa columna (en Por cortar y Por fabricar, ver arriba). **En Por instalar, desde el 15/12/2026, también cuenta el vencimiento:** a igual turno, y entre las que todavía no lo tienen, va primero la que vence antes, y después el orden de llegada (ver "Por instalar: el vencimiento también ordena la cola"). Cada ficha muestra su lugar (1, 2, 3…) y la 1 va enmarcada como **Próxima**. El número es el lugar real en la cola: no cambia al buscar o filtrar. Las ya medidas y ya cortadas no llevan número.
- **Dos filtros en Por medir, Por cortar y Por fabricar:** "Necesitan medirse / cortarse / fabricarse" (falta ejecutar) y "Necesitan continuar". Este segundo es el pendiente urgente: junta lo que ya está marcado como hecho pero sigue en la columna, y lo que tenía fecha y se le pasó sin hacerse (había que medir el 14, es 15 y sigue sin medir). En Por cortar suma un tercer caso: las que todavía no se le entregaron al cortador. Cuando tiene fichas, el botón se pone rojo. Prender uno apaga el otro.
- **"Con el cortador" (Por cortar) y "Con el fabricador" (Por fabricar):** las que ya se le entregaron y todavía no terminó. Es su lista de trabajo. Asignar quién y entregarle la pieza son dos tildes distintos a propósito: se puede asignar hoy y entregar mañana. Lo que está sin entregar cuenta como "por avanzar". Con "Necesitan cortarse" y "Necesitan continuar" forma un grupo de tres: prender uno apaga los otros.
- **Aviso de lo que hay que mover, arriba de la columna (19/11/2026; antes "N por avanzar"):** dice el motivo concreto con cada número en rojo ("8 atrasadas · 3 ya medidas", "9 sin entregar"), cuenta sobre toda la columna (no cambia al filtrar) y tocarlo prende el filtro "Necesitan continuar". Al lado van "N sin fecha" o "N sin turno" y "N se pisan", cada uno con su filtro, y a la derecha "Filtrar".
- **Atrasadas, arriba de todo el tablero:** "N atrasadas" (rojo), primero de la fila porque es lo más urgente. Cuenta las fichas de cualquier columna que tenían fecha (medición, instalación o retiro), la fecha pasó y siguen sin hacerse. Tocarlo deja a la vista solo esas fichas; tocarlo de nuevo lo apaga.
- **Plazo prometido, arriba de todo el tablero:** "N con plazo vencido" (rojo) y "N vencen en 7 días" (ámbar). El plazo es medición + **20 días corridos para todos los materiales** (estándar único, decisión del dueño del 16/11/2026; antes el granito de la calculadora llevaba 15). En **días corridos**: cuentan sábados, domingos y feriados. Vence el día exacto (`limite` en cada ficha), no al terminar la semana. Cuentan las fichas de cualquier columna; las de Por archivar no. Tocar el aviso deja a la vista solo esas fichas en todo el tablero; tocarlo de nuevo lo apaga. Si no hay ninguna, no aparece nada. En la ficha: lejos del plazo dice "Entrega estimada: semana del…"; a 7 días o menos, "Vence el vie 20/11"; pasado, "Plazo vencido el…".
- **Fecha de hoy:** arriba a la derecha (en celular, arriba del buscador): "Hoy · Sábado 14 de noviembre". Es la fecha del servidor, la misma contra la que se calculan atrasos y plazos.
- **"Se pisan" (Por instalar):** dos instalaciones con el mismo día, un instalador en común y menos de 2 horas entre una y otra (`CHOQUE_MIN` en la página). Avisa, no frena: la ficha dice con quién y a qué hora ("David también instala 10:00 hs · 0041 …"), la columna muestra "N se pisan" y el filtro "Se pisan" aparece solo cuando hay alguna. Se calcula en pantalla con los datos que ya trae el tablero.
- **Fabricado:** Por fabricar tiene su botón, igual que Medido y Cortado. La ficha baja a "Ya fabricadas" y espera el control.
- **Qué mueve una ficha de lugar:** solo la fecha, la hora y los botones Medido / Cortado / Fabricado. Un tilde común nunca la reordena. Cuando una ficha cambia de lugar, la pantalla la acompaña y la marca un instante.
- **Pasar de etapa es siempre a mano:** aunque estén todos los tildes, la ficha no avanza sola. El gerente la pasa con "Siguiente" o arrastrándola. Decisión del dueño (2026-11-14): tiene que haber intención en el paso. Lo que quedó completo y no se pasó se ve en rojo como "por avanzar".
- **Botón de etapa:** "Marcar medido" y "Marcar cortado" son lo más visible de la ficha; hechos, quedan en verde ("Ya medido", "Ya cortado").
- **Nota:** un texto libre por tarjeta, para lo que frena la obra. Se lee y se escribe con "Ver notas", en los tres puntitos de la ficha (25/11/2026); el campo de "Más" sigue estando.
- **La nota puede llevar saltos de línea (dueño, 3/12/2026).** "Cuando entro a notas desde el iconito del papel tengo que poder hacer un salto de línea con Shift + Enter sin que se cierre el cuadro." En la ventana de notas, **Shift + Enter baja de renglón y la ventana sigue abierta; Enter solo guarda y cierra**, como antes. Hasta ese día cualquier Enter confirmaba la ventana, también con Shift, y además el servidor juntaba la nota en un renglón.
  - La nota se guarda con sus saltos (hasta 300 caracteres, como siempre). Cada renglón se limpia por separado y no queda más de un renglón vacío seguido. La limpieza es la misma en la pantalla (`notaLimpia`) y en el servidor (`bs_tablero_nota()`, en `_tablero.php`).
  - **Al contrato pasa en un solo renglón**, "Tablero: ...", con un espacio donde había un salto: `bs_contrato_traer()` ya la juntaba. Las reglas de las notas entre la ficha y el contrato no cambian.
  - **El campo de "Más" y el de "Editar obra" son de una línea**: muestran la nota en un renglón. Mientras no se escriba en ellos, la nota queda con sus saltos; si se escribe ahí, queda en un renglón. Los saltos se escriben en la ventana de notas.
  - En la ventana de la ficha que abre el calendario la nota se lee con sus renglones (desde el 10/12/2026, debajo de la ficha: ver "Calendario"). La exportación y el cierre del mes la escriben en una sola celda, en un renglón.
  - **En el celular y en la tablet, la tecla Enter del teclado baja de renglón y se guarda con el botón (dueño, 4/12/2026).** Al probar lo anterior preguntó: "¿pero celular y tablet, el teclado no tiene ese ícono de newline, algo así como return?". Lo tiene, y la ventana lo tomaba como "Guardar". Ahora ahí Enter hace lo que dice la tecla. Celular y tablet se reconocen igual que en los estilos, por el puntero grueso (`pointer: coarse`). Vale solo para el cuadro de la nota: en "Editar obra" y en "Más", que son campos de una línea, Enter sigue guardando. En la computadora no cambia nada: Enter guarda y Shift + Enter baja de renglón.
- **Renglones que la nota suma sola (dueño, 7/12/2026).** Cuando Relación-Contrato le cambia a la ficha el material o la pileta ("necesito poder modificar el color y modelo de la pileta desde relación de contrato, y que se sincronice en su ficha tablero; que se agregue una nota append automática"), la ficha toma el dato y su nota suma un renglón que dice qué cambió: `7/12 · Color: Gris Mara → Negro Brasil`, `7/12 · Modelo de pileta: Johnson E37 → Johnson Q76`, `7/12 · Pileta: del cliente → nuestra, Johnson E37`. La ficha pasa a llevar la notita y el renglón se lee en "Ver notas"; lo ven los tres roles.
  - Es texto común: se corrige o se borra como el resto de la nota. Al contrato llega dentro de "Tablero: ...", por el camino de siempre.
  - Entra siempre. Si con él la nota pasa de 300 letras, se van primero los renglones automáticos más viejos; lo escrito a mano no se toca (si eso solo ya ocupa casi todo, la nota queda más larga que el máximo y, para cambiarla a mano, hay que acortarla).
  - **No lo deja un cambio hecho acá**, en el tablero ("Editar obra", el cuadro de la bacha): esos quedan como siempre. Tampoco un cambio que es solo de mayúsculas o de espacios.
  - Las reglas están en un solo lugar, `_tablero.php` (`bs_tablero_renglon_color()`, `bs_tablero_renglon_bacha()` y `bs_tablero_nota_sumar()`); las usan `tablero-editar.php` y la acción `bacha` de `tablero.php` cuando el pedido trae `desde_contrato` y quien lo manda puede editar contratos. → `relacion-contrato.md`, "Material y pileta: se cambian también desde el contrato"
- **La nota del contrato también se ve desde la ficha (dueño, 25/11/2026).** Si la ficha tiene contrato y el contrato tiene algo escrito en Notas, "Ver notas" (tres puntitos) lo muestra debajo de la nota de la ficha, con todos sus renglones. Solo se lee: se cambia en Relación-Contrato, y si allá se borra, acá desaparece. El buscador también encuentra lo que dice la nota del contrato. No la ve el rol Planos y bacha. → `relacion-contrato.md`, "La seña y la nota llegan del tablero".

## Limpiar filtros

Cuando algo está filtrando el tablero (el buscador, un aviso de arriba prendido o un filtro de columna), aparece **Limpiar filtros** primero en la fila de avisos, con la cantidad de filtros si hay más de uno. Un toque saca todo y vuelven a verse todas las obras. Sin nada filtrando, el botón no está. Los paneles "Filtrar" abiertos quedan como estaban: abrirlos no es filtrar. *(Agregado 16/11/2026: el dueño marcó que faltaba una forma de volver todo a lo normal.)*

## Exportar tablero

Arriba a la derecha, **Exportar tablero** baja un archivo `tablero-blackstones-AAAA-MM-DD.csv` con **todas** las obras del tablero (no solo las que deja ver el buscador o un filtro), una por fila, ordenadas por etapa. Se abre con Excel: separador `;`, con acentos.

Columnas: N°, cliente, teléfono, dirección, zona, material, trabajo, etapa, días en la etapa (4/12/2026), si se retira, turno (qué, día, hora), atrasada, medido el, plazo de entrega y su estado, seña, bacha (de quién, modelo, si la tenemos), cómo sube, quién mide / corta / fabrica / instala, qué falta en la etapa, cantidad de fotos de bacha, de planos y de fotos de entrega, los links de Drive cargados, y la nota.

Sirve para corroborar contra la planilla o para pasarle el estado del tablero a alguien que no entra al sistema. **El archivo tiene nombres, teléfonos y direcciones de clientes: no se sube al repo** (es público) ni se manda por canales abiertos. No incluye las obras archivadas: esas están en Presupuestos · Entregados.

## Retiro en local

> **No confundir con "Se retira" (4/12/2026).** Esto es el cuadro aparte de la primera versión, que sigue desactivado. Desde el 4/12/2026 una mesada que el cliente pasa a buscar se marca en su contrato y sigue en las columnas, con sus propios tildes. → "Se retira", al final de este doc.

> **Desactivado por ahora (15/11/2026, decisión del dueño).** No aparece el cuadro de abajo, ni el botón "Retira en el local", ni los retiros en el calendario, y el servidor rechaza mover una obra ahí. Si alguna obra ya estaba en Retiro, el cuadro se sigue mostrando solo para esa obra hasta que se la devuelva a las columnas. Para volver a activarlo: borrar la línea `'oculta' => true` de la etapa `retiro` en `site/public_html/calculadora/api/_tablero.php` y subir ese archivo. Lo que sigue describe cómo funciona cuando está activo.

Desde "Más" → **Retira en el local**, o arrastrando la tarjeta al cuadro de abajo. Sale de las cuatro columnas y sigue su propio checklist. "Volver a las columnas" la devuelve a donde estaba.

## Archivar

"Archivar obra" saca la tarjeta del tablero (por dentro la cotización pasa a "entregado"). **No se borra nada** (ni las otras versiones del presupuesto). Las archivadas se guardan **1 año** desde que se archivan (`BS_ARCHIVADAS_DAYS`; dueño, 17/11/2026, antes 180 días), con sus fotos, planos, tildes e historial. Pasado el año se borran de verdad, sin papelera. Devolverla al tablero frena el reloj; archivarla de nuevo lo arranca otra vez. Los presupuestos siguen durando 180 días (`BS_RETENTION_DAYS`). La copia permanente es la física que arma administración. Cuánto ocupa → `01-strategy/decision-log/2026-11-17-archivadas-un-ano.md`.

- **Archivadas (17/11/2026):** arriba del tablero aparece el botón **"Archivadas · N"** cuando hay alguna. Abre la lista con cliente, material, cuándo se archivó y cuántos días le quedan. **"Devolver al tablero"** la vuelve a la etapa en la que estaba, con sus tildes, seña, fotos y turno.
  - Antes eso se hacía desde la pestaña "Presupuestos · Reporte", que se eliminó ese día. → `01-strategy/decision-log/2026-11-17-sin-pestana-reporte.md`
  - La lista sale de `tablero.php?archivadas=1`: solo cotizaciones "entregado" que tienen registro en el tablero.

- **Una obra viva no vence (16/11/2026):** la limpieza nocturna de 180 días ya no toca las obras que están en el tablero. Antes las borraba, con sus fotos, a los 180 días de aprobadas. El reloj de 180 días empieza al archivar.

## Editar una obra y cambiarle el N° de presupuesto

Botón "Editar obra" en "Más". Se puede en cualquier etapa. **Desde el 11/12/2026 la ventana de la ficha que abre el calendario no lo ofrece, y cambiar el nombre, el teléfono, la dirección, el material o el modelo de la bacha pide confirmación** → "Cambios del 11/12/2026", más abajo.

- **Corregir datos:** nombre y apellido, teléfono, dirección, material (del catálogo de la calculadora) y **nota**. Solo se guarda lo que cambió. *(16/11/2026: el campo "Trabajo" se cambió por "Nota" a pedido del dueño; es la misma nota que se ve en la ficha y en "Más". El dato "trabajo" de las fichas que ya lo tenían se conserva y se sigue viendo, pero ya no se edita desde acá.)*
- **"Nombre y apellido" es un solo campo, y se llama igual en todos lados** (dueño, 17/11/2026): Cargar obra, Editar obra, el contrato y la calculadora. Un presupuesto hecho sin saber el nombre trae el teléfono en su lugar; en ese caso la ficha figura con el teléfono y, en "Editar obra", el campo arranca vacío y avisa que falta. Guardar otra cosa sin ponerlo no da error. Si la ficha tiene contrato enlazado, toma de ahí el nombre, el teléfono y la dirección que le falten → `relacion-contrato.md`.
- **Cambiar el N° de presupuesto:** la ficha se muda a ese presupuesto con todo lo hecho: tildes, fechas, seña, historial, fotos y planos. Sirve para la obra que se cargó a mano y después tuvo presupuesto en la calculadora, o para la que se ató al número equivocado. Acepta `0042` o `0042-2`.
  - El presupuesto nuevo pasa a Aprobado.
  - El anterior: si era una obra cargada a mano, se borra (su número no se recicla); si era un presupuesto de la calculadora, vuelve a Enviado.
  - Los datos de la ficha pasan a ser los del presupuesto nuevo. Teléfono y dirección se heredan de la ficha solo si el presupuesto nuevo no los tiene.
  - No se puede mudar a un presupuesto que ya está en el tablero como otra ficha, ni a uno entregado.
  - **Si la ficha tenía contrato, el contrato la sigue (17/11/2026):** queda enlazado con la ficha nueva y toma su N°. Enlazados, el contrato y la ficha comparten el número. El tablero le avisa a Relación-Contrato (`mudar_enlazado`); si Relación-Contrato no existe, el aviso falla en silencio y la mudanza se hace igual.
- **Medición al cargar:** "Cargar obra" tiene día y hora de medición (la hora es opcional), con o sin N° de presupuesto. Así la obra no nace "sin fecha". Sin día, queda marcada "sin fecha" como siempre.
- **Nunca se pierde lo escrito:** si el número no existe o algo falla, la ventana queda abierta con los datos y el motivo. Lo mismo vale para "Cargar obra".

## Cómo entra una obra al tablero (regla del 18/11/2026)

- **Una sola puerta (18/11/2026, decisión final):** "Cargar en Por medir", desde su contrato en Relación-Contrato. El tablero ya no carga obras. `tablero-cargar.php` exige el id de un contrato que exista; sin eso responde que las obras se cargan desde su contrato. Lo usan administradores y operadores.
- **Aviso "N sin contrato":** arriba del tablero, junto a "atrasadas" y "plazo vencido". Aparece solo si hay fichas sin contrato (las de la carga inicial); tocarlo las deja solas a la vista. No aparece si Relación-Contrato no contesta.
- **Si el N° del contrato es el presupuesto de otra persona, no se carga** y se avisa de quién es cada uno ("un número, una persona").
- **Siempre nace en Por medir, vacía.** No hereda etapa, tildes ni fotos de ningún registro anterior. Lo que está en la papelera se recupera desde la Papelera.
- **El número interno de una ficha a mano no es un N° de presupuesto.** Si alguien lo escribe en "Cargar obra", la respuesta es que ese presupuesto no existe.
- **La calculadora no puede guardar un presupuesto encima del número de otra persona** ni del de una ficha a mano: lo guarda con un N° nuevo y avisa.
- El porqué → `01-strategy/decision-log/2026-11-18-un-numero-una-persona.md`.

## Borrar una ficha

- **Borrar el presupuesto no borra la ficha (16/11/2026).** Si alguien elimina en Presupuestos el presupuesto de una obra que está en el tablero, o le llegan los 180 días, el presupuesto sale de esa pestaña y la ficha sigue igual, con sus fotos. La ficha solo se borra con "Borrar ficha", acá.
- **"→ Aprobado" ya no existe en Presupuestos (17/11/2026).** Si una obra está en el tablero es que fue aprobada. Un presupuesto entra al tablero solo desde su contrato, con "Cargar en Por medir". El servidor rechaza aprobar desde Presupuestos; devolver un entregado al tablero desde el Reporte sigue permitido.
- **Presupuestos ya no cambia la etapa de una obra viva:** en esa pestaña, un presupuesto aprobado muestra "En el tablero →" en lugar de los botones de estado.
- **Pero la etapa se ve y se filtra en Presupuestos (16/11/2026):** la columna Estado de una obra viva dice su etapa del tablero ("Por cortar"), y el filtro de estados tiene un grupo "En el tablero" con cada etapa. El CSV también la lleva.
- **La ficha abierta dice si tiene contrato (17/11/2026).** Debajo del material aparece "Con contrato", en verde, y lleva a ese contrato en Relación-Contrato. Si Relación-Contrato no existe o no contesta, la marca no aparece y nada más cambia.
- **Si la ficha está enlazada con un contrato, se borran los dos.** El aviso lo dice antes, con cuántos pagos tiene y si tiene el presupuesto adjunto.

En "Más" → **Borrar ficha**. Siempre pide confirmación y dice qué se pierde; Enter no confirma, hay que tocar el botón rojo.

- **Va a la papelera (16/11/2026).** La ficha sale del tablero y del calendario con sus tildes, fechas, datos y adjuntos, y se puede recuperar durante 30 días desde el botón "Papelera" del tablero; vuelve a la etapa en la que estaba. Pasados los 30 días se borra de verdad (lo hace la limpieza diaria, y también cada vez que se abre la papelera).
- Al vencer la papelera: si la obra vino de un presupuesto de la calculadora, el presupuesto **no** se borra, vuelve a Enviado en Presupuestos; si se cargó a mano con "Cargar obra", se borra completa.
- Mientras está en la papelera no aparece en Presupuestos ni en Archivadas.

## Carga masiva (traspaso de una planilla)

Para pasar muchas obras de una vez, `calculadora/api/tablero-importar.php`:

1. Se sube por FTP `bs-data/tablero/importar.json` (fuera de `public_html`; tiene datos de clientes y **no va al repo**, que es público).
2. Con sesión iniciada se abre `blackstones.com.ar/calculadora/api/tablero-importar.php`: muestra qué hay hoy y qué se va a cargar, sin tocar nada.
3. Recién al tildar la confirmación y apretar el botón se ejecuta. Si el archivo dice `borrar_todo`, antes vacía el tablero con el mismo criterio que "Borrar ficha".
4. El archivo se renombra a `importar-hecho-<fecha>.json`, así no corre dos veces.

Es un traspaso: la planilla se adapta a los campos del tablero, no al revés. Lo que no tiene campo (saldo pendiente, día de entrega, horario del turno, modelo de bacha) va a la nota de la ficha. El formato del archivo está en el encabezado del endpoint.

## Calendario (la vista de halcón)

`/presupuestos/calendario.php`, pestaña "Calendario". Son las mismas obras del tablero puestas en el mes: no guarda nada propio, lee y escribe por `tablero.php`. Lo que se cambia acá se ve al instante en el tablero y al revés.

- **Qué muestra:** mediciones (azul), instalaciones (violeta), retiros (verde agua) y el día en que vence el plazo de cada obra (recuadro punteado; ámbar a 7 días o menos, rojo si ya venció). Las obras en Por cortar y Por fabricar no tienen fecha propia: aparecen por su vencimiento. La leyenda de arriba cuenta lo del mes y sirve para ocultar o mostrar cada tipo.
- **Entrega estimada (fantasma):** una obra con medición agendada y todavía sin medir muestra, más tenue y en cursiva, el día en que vencería su plazo si se mide ese día (medición + 20 corridos). Si se mueve la medición, se mueve con ella. Al marcar Medido pasa a ser vencimiento real. Si se le fija un plazo a mano (arrastrándola o desde la ficha), deja de ser estimada. Se calcula en pantalla; no se guarda.
- **Pendientes (panel de la derecha; en celular, arriba):** plazo vencido, turnos atrasados y lo que todavía no tiene día (sin fecha de medición, sin turno de instalación, sin fecha de retiro). Lo urgente va primero y se ve siempre, aunque caiga en otro mes.
- **Editar la ficha desde el calendario:** al tocar una obra, la ventana muestra a la izquierda lo propio del calendario (día, hora, plazo) y a la derecha la ficha del tablero: tildes, seña, fotos, nota, "Siguiente" (desde el 11/12/2026, sin "Editar obra" y con la bacha para leer: ver "Cambios del 11/12/2026"). No es una copia: es `tablero.php?solo=0042-1`, la misma página en modo "una ficha" (sin encabezado ni columnas), embebida. Cualquier cambio a la ficha del tablero aparece acá solo. Al cerrar, el calendario se vuelve a leer.
  - **Teléfono y dirección a la vista, con botón de copiar (dueño, 18/11/2026):** a la izquierda, abajo del historial, sin tener que abrir "Más"; cada uno con un ícono que lo copia tal cual figura en la ficha y avisa "Se copió…". No son links: no abren WhatsApp ni el mapa (el dueño no quiere que el sistema abra otro WhatsApp). Si falta el dato, dice "Sin dirección" o "Sin teléfono", sin botón. Desde el 11/12/2026 no se cambian desde esta ventana: se cambian en el tablero o en el contrato.
  - **El historial va a la izquierda, ya desplegado (dueño, 18/11/2026):** debajo de día, hora y plazo se ve qué se hizo en cada etapa que ya pasó y cuándo. En la ficha de al lado ya no está adentro de "Más" (en el tablero sí sigue ahí). Si la obra cambia de etapa desde esa ficha, el historial se pone al día solo. Una obra que sigue en Por medir dice "Todavía está en su primera etapa".
- **Agendar y reagendar:** tocar una obra abre esa ventana (día, hora, plazo). En computadora también se arrastra a otro día. Una instalación sin hora, al soltarla, pide la hora ahí mismo.
- **Cronograma (18/11/2026):** botón "Cronograma" al lado del mes. Abre ahí mismo la ruta de un día, en dos pestañas: **Medición** (las obras de Por medir) e **Instalación** (las de Por instalar). Cada pestaña dice cuántas tiene. Las obras van **en orden de hora** y numeradas, cada una con nombre y apellido, dirección, teléfono y color.
  - Arriba, un botón por cada día que tiene turnos pendientes (en rojo los que ya pasaron) y uno para las que todavía no tienen día ("Sin fecha" en Medición, "Sin turno" en Instalación). Arranca en hoy o en el próximo día con turnos.
  - **La hora y el día se cambian ahí mismo y se guardan solos.** Cambiar la hora reordena la ruta; cambiar el día pasa la obra a la ruta de ese día. La que no tiene hora queda última.
  - **No inventa ningún dato:** escribe el turno de la ficha en su etapa (la misma acción `fecha` de siempre). Por eso repercute en el tablero, en el calendario y en Relación-Contrato, que lo leen del tablero.
  - **En Instalación** cada renglón dice además quiénes instalan y cuándo vence el plazo, y avisa en rojo lo mismo que el calendario: falta la hora, queda después del plazo, o se pisa con otra instalación del mismo equipo. La hora de instalación sigue siendo obligatoria: se puede poner primero el día, pero el renglón avisa hasta que tenga hora.
  - "Ver la ruta en el mapa" abre Google Maps con las direcciones en ese orden; la dirección sola abre el mapa y el teléfono abre WhatsApp. Si a una obra le falta la dirección o el teléfono, lo dice en rojo.
  - En Medición, abajo nombra las que ya se midieron ese día. Al cerrar, el calendario queda al día.
- **Buscador (dueño, 18/11/2026):** arriba, al lado de "Cronograma". Deja en el mes, en la lista del celular y en Pendientes solo las obras cuyo nombre o N° coincide (sin importar acentos ni mayúsculas; el teléfono no cuenta, y el código interno de una ficha a mano tampoco). Arriba del mes dice cuántas encontró y nombra hasta cinco, con su etapa y su fecha; tocar una lleva el calendario a su mes y abre la ficha. "Limpiar" o Escape vuelven a mostrar todo. No se guarda entre visitas y se combina con el filtro por bloque.
- **Filtro por bloque de medición, a la izquierda del mes (16/11/2026):** es, junto con el buscador, lo único que filtra el calendario, y sirve para hacer foco cuando se está siguiendo un bloque.
  - Hay un casillero por cada día de medición que existe en el tablero (solo datos reales), con la cantidad de obras; el número va en rojo si su entrega venció y en ámbar si está en curso.
  - **Marcar un bloque muestra su par completo:** la medición y su entrega con el vencimiento. Como suelen caer en meses distintos, el calendario deja de mostrar un mes y muestra **el tramo entero**, desde la semana de la medición hasta la del vencimiento (el título pasa a "24 oct – 13 nov" y no hay flechas de mes). El panel de Pendientes también queda solo con ese bloque.
  - Se pueden marcar varios. Con todos marcados se ve todo, incluidas las obras que todavía no tienen fecha de medición.
  - Arriba de la grilla, un renglón resume lo que está en foco (medición, entrega, estado) y tiene **Volver al mes**. **Ver todo**, en el panel, hace lo mismo. Los dos aparecen solo cuando hay algo marcado.
  - Lo marcado no queda guardado entre visitas, para que nada quede escondido sin querer.
  - Debajo del filtro están las **Referencias**: qué color es cada cosa (mediciones, instalaciones, entregas, vencimientos) y cuántas hay a la vista. No se tocan. *(Durante unas horas fueron casilleros para prender y apagar cada tipo; se sacaron porque venían todos marcados y al tocarlos para "ver" se apagaban, y con eso la historia del bloque quedaba incompleta. Lo marcó el dueño.)*
  - En pantallas de menos de 1360 px el panel va arriba del mes, plegado detrás del botón "Filtros", que muestra cuántos bloques hay marcados.
  - Desde el 19/11/2026 el panel filtra también por día de instalación ("Cambios del 19/11/2026") y, desde el 15/12/2026, por plazo de entrega puesto a mano, con un casillero que va primero ("El plazo puesto a mano, en un casillero del calendario", al final).
- **Entrega estimada que ya pasó = vencida (16/11/2026):** si la medición estaba agendada y la fecha estimada de entrega (medición agendada + 20) ya pasó, el cartelito deja de decir "Entrega estimada" y pasa a "Venció", en rojo, y la obra entra en "Plazo vencido" del panel de Pendientes con la aclaración "sin marcar medida". Los días corren desde la medición agendada, esté o no tildado "Medido" (criterio del dueño). En el tablero esa obra sigue figurando como medición atrasada hasta que alguien marque Medido.
- **Cambio de mes a la vista (16/11/2026):** el día 1 (y el primer casillero de la grilla) llevan el nombre del mes, y una línea dorada dibuja el borde entre un mes y el siguiente. Es solo visual: no cambia qué se muestra, ni el filtro por bloque, ni las franjas. Sirve sobre todo cuando un bloque en foco cruza de un mes a otro.
- **Bloque de medición y entrega del bloque (16/11/2026):** son dos cosas distintas y se ven distinto.
  - **Bloque de medición (azul, un solo día):** todas las obras que se miden o se midieron un mismo día, sean ocho o una sola y sea el día de la semana que sea. En ese día va una pastilla azul "Medición · 8 obras", con un tilde cuando están todas medidas. 
  - **Entrega del bloque (franja dorada, seis días):** la ventana en la que se espera entregar ese bloque, del día 15 al día 20 desde la medición. Dice "Entrega · medidas el 14-nov · 8 obras" y "Vence" en el último día. Los cartelitos "Vence" de cada obra siguen en el día 20.
  - Colores de la entrega: dorada mientras falta, ámbar cuando hoy cae dentro de la ventana, roja si pasó el día 20 y quedan obras sin entregar. Punteada y en cursiva ("Entrega estimada") si las obras tienen medición agendada pero todavía no se midieron.
  - Dos entregas que se pisan (bloque del sábado y del lunes) van una debajo de la otra, siempre en el mismo renglón.
  - Tocar cualquiera de las dos abre la misma ventana, que dice por separado la medición y la entrega y lista las obras para abrir cada ficha.
  - Quedan fuera de la franja de entrega las obras con plazo puesto a mano (van con su propio cartelito en su día) y las que ya están en Por archivar.
  - En celular (mes en lista): "Bloque de medición · 8 obras" en su día, y la entrega el día que empieza y el día que vence.
  - Los días 15 y 20 salen de `BS_PLAZO_VENTANA` y `BS_PLAZO_DIAS` en `_tablero.php`.
- **Mediciones ya hechas:** el día en que se midió cada obra queda marcado con un tilde verde, esté la obra en la etapa que esté (antes, al marcar Medido, la medición desaparecía del calendario). Es el día que le da nombre al bloque. No se puede arrastrar; tocarla abre la ficha.
  - **Segundo tilde si ya está instalada (dueño, 18/11/2026):** en ese mismo renglón, adelante va el tilde verde de la medición y, después del nombre, el de la instalación, en el violeta que tiene Por instalar en el tablero (así los N° y los nombres quedan alineados). Aparece cuando la obra está en Por instalar con "Instalado" marcado, o cuando ya está en Por archivar, tenga o no ese tilde (las fichas de la carga inicial entraron directo en Por archivar sin él). Al pasar el mouse dice el día, si se sabe. Destildar "Instalado" lo saca.
- **La seña y su día, en la ventana de la ficha (dueño, 9/12/2026):** "en el calendario, en la ficha, necesito ver las fechas de seña". Debajo del material hay un renglón: "Seña: jue 03/12 · $ 250.000", o "Sin seña". Es la seña de la ficha del tablero, con el día en que entró. **El calendario sigue sin leer nada de contratos** (probado: no le hace ningún pedido a `contratos.php`): el día viaja con la seña de la ficha (`sena_fecha`). Si la seña se cargó en el contrato, Relación-Contrato le manda a la ficha el día que tiene allá, al pasarla y cada vez que se abre esa página. Si se tilda en la ficha de al lado, el renglón cambia solo. Es un renglón más de los datos (misma letra y color que el material): no trae color ni etiqueta nuevos. Lo ve quien puede ver la seña.
- **Cambiar el plazo de entrega:** desde la ficha, o arrastrando el recuadro "Vence". El plazo normal es medición + 20 días corridos; el modificado queda guardado en la obra (`plazo`) y manda sobre el calculado. "Volver al plazo normal" lo borra. En el tablero la ficha dice "plazo modificado" y, abierta, debajo y en gris, el vencimiento original (15/12/2026). Es el mismo plazo que se define desde la ventana del contrato (9/12/2026) y desde el tablero, en cualquier ficha (15/12/2026; ver "El plazo de entrega, también desde el tablero", abajo).
- **Avisos en el turno ("!"):** atrasado, falta la hora, se pisa con otra instalación, o la instalación quedó después del plazo.
- **Celular:** en vez de la grilla, la lista del mes día por día (solo los días que tienen algo, más hoy).
- **Las notas, debajo de la ficha (dueño, 10/12/2026).** Mandó una captura de la ventana de la ficha con el hueco vacío de debajo de la ficha marcado: "ahí en esa zona, cuando se abre la ficha del calendario, ordenadamente, sería bueno que se pudieran ver las notas de esa ficha/cliente, si las tiene". En ese lugar hay ahora un recuadro, como el del historial, con dos partes: **"Nota de la ficha"** y **"Nota del contrato"** (los nombres de "Ver notas"), cada una con un renglón por línea. Si la ficha tiene una sola de las dos, va esa sola; sin notas no hay recuadro.
  - Hasta ese día las dos iban adentro de la ficha, arriba, como dos citas chicas en gris ("Contrato: ..." la segunda). Salieron de ahí: no se leen dos veces.
  - Es para leer. La nota de la ficha se sigue escribiendo en "Más", en esa misma ficha, y el recuadro se pone al día solo.
  - **El calendario sigue sin leer nada de contratos:** el recuadro lo dibuja la página del tablero que va adentro de esa ventana (`notasSolo()` en `tablero.php`), con la nota del contrato que ya pedía para "Ver notas". El rol Planos y bacha no recibe la del contrato.
  - En la tablet parada y en el celular la ventana es una sola columna: las notas quedan debajo de la ficha, al final.
  - Lo que eligió quien lo hizo está en el decision log de las notas, "10/12/2026". → `01-strategy/decision-log/2026-11-25-las-notas-se-ven-en-los-dos-lados.md`
- **"Ir a la ficha" (dueño, 8/12/2026):** "Cuando abro la ficha en calendario y se abre, debe haber botón ir a ficha tablero, ir a ficha relación-contrato." En la ventana de la ficha, a la izquierda, debajo del plazo, hay un rótulo "Ir a la ficha" con dos botones:
  - **Tablero →** abre `tablero.php?q=0042-1`, con esa obra ya buscada: queda esa ficha sola, abierta. Es lo que hacía el link "Ver en el tablero →", que era letra chica debajo del plazo; los botones lo reemplazan.
  - **Relación-Contrato →** abre `relacion-contrato.php?ficha=0042-1`, que abre el contrato de esa obra o, si no tiene, la ventana para crearlo. → `04-operations/relacion-contrato.md`, "Llegar desde el calendario".
  - **El calendario sigue sin leer nada de contratos.** El botón es un link que lleva la clave de la ficha; qué contrato es se resuelve en Relación-Contrato. Probado: la página del calendario no le hace ningún pedido a `contratos.php`. Si Relación-Contrato se borra entera, el botón no sale (la página mira si el archivo existe) y queda el del tablero, a todo el ancho.
  - En computadora y tablet van los dos en un renglón, parejos y a plomo con los campos de arriba. En el celular van uno debajo del otro, a todo el ancho: en dos mitades de 150 px "Relación-Contrato" no entraba en un renglón (medido).
  - No traen color nuevo: letra, fondo y borde son los de los campos de la ventana; el texto mide 17,7:1 en claro y 16,2:1 en oscuro; la flecha, 5,3:1 y 5,5:1. Con el mouse encima lo más bajo es la flecha en claro, 4,7:1.
  - "Con contrato", el link gris de la ficha embebida a la derecha, sigue estando: aparece solo si la obra tiene contrato.
  - Lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-08-ir-a-la-ficha-desde-el-calendario.md`.

- **Con un bloque marcado el calendario no se recorta (16/11/2026):** arranca en la semana de la medición y muestra semanas enteras hasta el vencimiento (nunca menos de 5), sin días apagados. Las flechas siguen andando: corren la vista de a 4 semanas con el filtro puesto, y "Hoy" trae la semana actual. Si te alejaste, "Ir al bloque" vuelve al tramo de ese bloque; "Volver al mes" saca el filtro. Antes, con filtro, las flechas desaparecían y la grilla terminaba en el vencimiento.

## Dónde vive

| Qué | Dónde |
|---|---|
| Página | `site/public_html/presupuestos/tablero.php` |
| Calendario | `site/public_html/presupuestos/calendario.php` |
| Relación-Contrato | `site/public_html/presupuestos/relacion-contrato.php`. Tiene su propio doc: `relacion-contrato.md` |
| Endpoint de las tarjetas | `site/public_html/calculadora/api/tablero.php` |
| Definición de etapas, tildes y listas de personas | `site/public_html/calculadora/api/_tablero.php` (array `$BS_ETAPAS`: para cambiar un tilde o un título se toca solo ahí) |
| Adjuntos (subir, ver, borrar) | `site/public_html/calculadora/api/tablero-adjunto.php` |
| Cargar en Por medir (desde su contrato; con o sin N° de presupuesto) | `site/public_html/calculadora/api/tablero-cargar.php` |
| Editar obra / cambiar N° de presupuesto | `site/public_html/calculadora/api/tablero-editar.php` |
| Carga masiva | `site/public_html/calculadora/api/tablero-importar.php` |
| Papelera (tirar, restaurar, listar) | `site/public_html/calculadora/api/tablero-papelera.php`. Los 30 días se definen en `_tablero.php` (`BS_PAPELERA_DIAS`) |
| Datos | `bs-data/tablero/obras.json`, aparte de `clientes/`. Si falta, el hub y la calculadora siguen igual |
| Índice de clientes para las fichas (20/12/2026) | `bs-data/.tablero-clientes.cache.json`. Es un archivo de trabajo, no un dato: lo arma `bs_tablero_clientes()` en `_tablero.php` y, si se borra, se arma solo (→ "Cómo lee el servidor los clientes") |
| Archivar | `state.php` con `conservar_hermanas: true` |

## Lo que la v1 deja afuera a propósito

Accesos por rol (hoy hay una sola contraseña), hojas imprimibles para medidor/cortador/instalador, agrupar cortes por material, etiquetas, métricas de tiempos, fotos por etapa, tarjetas de reclamo, saldos y conversión de moneda (eso lo lleva administración). Están en la propuesta original: `06-knowledge/layer-0-raw/2026-11-14-propuesta-sistema-gestion-kanban.md`.

## Barrido de errores del 18/11/2026: lo que cambió en el tablero

- **Archivar lo valida el servidor:** la obra tiene que estar en Por archivar con "Saldo cobrado". Antes solo lo miraba la pantalla.
- **Eliminar de Presupuestos una obra archivada no la borra:** sale de la pestaña y sigue en "Archivadas". Antes se borraba de verdad, con fotos y planos.
- **"Editar obra", cambiar el N°:** no deja mudarse al N° de una ficha que está en la papelera ni al número interno de otra ficha a mano, y solo hereda teléfono y dirección si el presupuesto es de la misma persona.
- **Bacha:** si una obra cargada como "No lleva" pasa a llevar, el tilde automático "Tenemos la bacha" se va.
- **Cronograma del calendario:** guarda cuando se termina de escribir (no en cada tecla), relee el tablero antes de guardar y no le escribe el turno a una obra que ya cambió de etapa.
- **Enter no confirma una ventana si el foco está en otro botón** (elegir "USD" en la seña, "Cancelar" al archivar).
- **El número interno de una ficha a mano no aparece** en títulos de ventanas ni avisos.
- **El presupuesto eliminado mientras era obra vuelve a verse en Presupuestos** cuando la obra sale del tablero.
- **La limpieza nocturna** usa el mismo candado que el resto, guarda el ZIP de una archivada el año entero y no recicla números.

## El código interno de la ficha (18/11/2026)

- **Toda obra nueva nace con un código interno** (serie 90001+, no se muestra), tenga o no N° su contrato. `tablero-cargar.php` ya no aprueba presupuestos: crea la ficha con los datos del contrato, le anota el N° del contrato como dato (`nro_contrato`) y la deja enlazada en el mismo paso.
- **El N° es un dato compartido.** En "Editar obra", cambiar el N° de una ficha con código interno lo cambia en su contrato (`contratos.php`, acción `nro_de_ficha`) y en la ficha (`tablero.php`, acción `nro_contrato`). La ficha no cambia de lugar. Si la ficha no tiene contrato, avisa que primero hay que crearle el contrato.
- **Una ficha con código interno no se muda nunca.** `tablero-editar.php` rechaza el pedido.
- **Una obra, una ficha:** no se carga otra obra con un N° que ya está en el tablero o en su papelera; avisa a nombre de quién está y ofrece "Enlazar con el tablero".
- **En Presupuestos** el presupuesto de esa obra sigue siendo un presupuesto ("Enviado" por dentro), pero se muestra con su etapa y el link "En el tablero →": `list.php` lo encuentra por el N° y devuelve `en_tablero`. Sin versión en el N°, vale para la última versión del presupuesto.
- **Las fichas viejas** que nacieron de un N° de presupuesto (su clave es ese número) siguen funcionando igual: para ellas cambiar el N° sigue siendo una mudanza, con las protecciones del barrido. **No se convierten** (decisión del dueño, 18/11/2026): es más riesgoso tocarlas que dejar que salgan solas al archivarse. Alcanza con que cada una tenga su contrato; el aviso "N sin contrato" del tablero dice cuáles faltan.

## Barrido de diseño del 19/11/2026

Criterio del dueño: "un sistema serio, simple y claro; efectivo y elegante". El detalle, las reglas y lo que cambió respecto de decisiones anteriores están en `01-strategy/decision-log/2026-11-19-barrido-de-diseno.md`. Lo que se ve en el tablero por columnas:

- **Orden de lectura:** el título de la etapa (lo más grande, con su contador en tinta); debajo, un renglón con lo que hay para hacer y "Filtrar"; después los tramos de la cola, cada uno con su rótulo y una raya ("Ya medidas", "Necesitan medirse", "Entrega: semana del 16/11 · esta semana"); y las fichas.
- **Color:** cada etapa es un carril: su color tiñe la columna entera, muy suave, y vuelve en la línea de arriba, en el fondo del contador y en el marco y el número de la ficha próxima. Las fichas son blancas y no llevan el color de la etapa (antes, una barra en cada una). En el título de una semana vencida solo la palabra "vencida" va en rojo, y sus fichas no repiten "Plazo vencido".
- **El color de la etapa tiñe, no escribe (20/11/2026).** Ningún texto va en el color de la etapa sobre el carril teñido: ahí no se lee bien (medido). El contador, "Filtrar", "Próxima" y el rótulo de cada tramo van en tinta o en gris. Donde hay texto blanco sobre el color de la etapa (el número de la próxima, "Pasar a…", las pestañas de etapa en tablet y celular), el color se oscureció apenas en Por fabricar y Por archivar para llegar a 4,5:1.
- **Todo el texto se lee (20/11/2026).** Se midió el contraste de cada texto contra su fondo, en claro y oscuro, en computadora, tablet y celular: todo llega a 4,5:1. El gris chico y el verde se oscurecieron un punto para eso. Los números están en `06-knowledge/layer-0-raw/2026-11-20-contraste-medido.md`; el porqué, en `06-knowledge/layer-2-landscape/como-se-lee-una-pantalla-de-trabajo.md`.
- **Ficha abierta:** los tildes ya puestos se apagan (fondo neutro, solo el cuadrito en verde): lo que resalta es lo que falta. Los hitos son texto con un tilde verde. "Con contrato" es un link gris.
- **Sin descripciones al pasar el mouse.** Lo que decían pasó a `aria-label`.
- **Sin material:** una ficha sin material lo dice ("Sin material", en gris).
- Se sacó el renglón fijo "Por semana de entrega · mismo color junto" (la regla sigue; los títulos de cada semana ordenan la cola).

## Cambios del 19/11/2026

- **"Falta confirmar" en la ficha cerrada.** Si la ficha tiene el turno puesto y el cliente todavía no lo confirmó, la etiqueta se ve sin abrirla, en ámbar (no frena nada). Vale en Por medir y en Por instalar. No aparece con el turno ya pasado ni cuando en Por instalar falta la hora (ahí primero dice "Falta la hora").
- **Una obra instalada no vence más.** Con "Instalado" tildado deja de decir "Vence" o "Plazo vencido" en la ficha, sale del aviso de arriba y, en el calendario, sale de los "Vence", de la franja de entrega y de "Plazo vencido". Sigue en Por instalar hasta la aprobación, con su segundo tilde. Si se desmarca "Instalado", vuelve a contar.
- **Calendario: filtro por día de instalación.** En Filtros, debajo de "Bloque de medición", hay una lista "Día de instalación" con cada día y cuántas obras tiene (las de Por instalar con turno y las ya instaladas). Marcar uno o varios muestra solo esas obras; se puede combinar con bloques de medición y se sale con "Ver todo". El número va en rojo si el día ya pasó y queda alguna sin instalar.
- **Calendario: la instalación hecha se marca en el día de su turno.** Igual que la medición en el suyo: la obra instalada aparece ese día con el tilde violeta adelante, esté en Por instalar o ya en Por archivar (el turno se guarda en el pase de etapa; `historia[].turno`). Si se instaló sin turno cargado, queda en el día en que se marcó "Instalado". Una ficha de la carga inicial, que entró directo en Por archivar, no tiene ese día y no se marca. El filtro "Día de instalación" usa el mismo día.
- **Calendario: al pasar por una obra se marcan todos sus carteles.** Con el mouse (o el foco del teclado) sobre la instalación de una obra, queda marcada también su medición y su vencimiento, y al revés. Solo donde hay mouse: en tablet y celular el toque abre la ficha.
- **Calendario: el turno sin confirmar lleva un "?" ámbar.** Es lo mismo que "Falta confirmar" en la ficha: turno puesto y cliente sin confirmar, en medición e instalación. El confirmado no lleva nada. No aparece con el turno ya pasado ni cuando falta la hora de una instalación. La ayuda del bloque de medición del día dice cuántas faltan.
- **La seña y la nota de la ficha pasan al contrato.** El tablero le avisa a Relación-Contrato al guardarlas. Desde el 25/11/2026, si la nota de la ficha se borra, su renglón "Tablero: ..." se va del contrato (antes quedaba), y la nota del contrato se ve en la ficha. → `relacion-contrato.md`, "La seña y la nota llegan del tablero".

## "Turno confirmado" (18/11/2026)

- **Es el primer tilde de Por medir** (antes de "Medidor") **y de Por instalar** (antes de "Dirección confirmada" e "Instaladores"). Dice que el cliente confirmó su turno.
- **En Por instalar no es un tilde nuevo:** es el que se llamaba "Se avisó al cliente" (`avisado`), con otro nombre. Las obras que ya lo tenían tildado lo conservan. En Por medir sí es nuevo (`turno_ok`).
- **Solo se tilda con el turno puesto:** el día en Por medir; el día y la hora en Por instalar.
- **Se cae solo si cambia el día o la hora**, desde la ficha, el calendario o el Cronograma: lo que el cliente confirmó era el turno anterior. El Cronograma avisa "hay que volver a confirmar".
- **Deja de pedirse cuando la visita ya se hizo** ("Medido" / "Instalado"): una obra ya medida o ya instalada no queda trabada por no tenerlo. Antes de la visita figura entre lo que falta.
- **En el Cronograma** cada obra tiene su casillero "Turno confirmado" y cada día dice cuántas van ("3 de 5 confirmadas"). Es el mismo tilde de la ficha.
- **Qué etapa lo tiene** lo define `confirma` en `$BS_ETAPAS` (`_tablero.php`); la regla de "ya no se pide" está en `bs_tablero_tilde_liberado()`.
- No hay avisos automáticos (se evaluó Telegram y el dueño lo descartó) ni un botón que abra WhatsApp (abre otra ventana, no la que ya está en uso).

## Se retira (4/12/2026)

El cliente pasa a buscar la mesada: no se la llevamos ni se la colocamos. **No es una columna ni un cuadro aparte** (dueño: "¿merece un cuadro o columna aparte? No"): la ficha hace el mismo camino que las demás y le cambian algunos tildes. El porqué y lo que todavía falta que confirme el dueño: `01-strategy/decision-log/2026-12-04-se-retira.md`.

- **El dato se pone en el contrato**, no en la ficha: selector "Se retira: Sí / No" en Relación-Contrato (dueño: "para no saturar la ficha"). La ficha enlazada lo recibe al guardar el contrato, al cargarlo en Por medir, al enlazarlo y al abrir Relación-Contrato. → `relacion-contrato.md`
- **En la ficha lo dice "· Retira"**, en gris, al lado del nombre: el lugar donde iría la zona del flete. Sin etiqueta ni color nuevos. El buscador las encuentra escribiendo "retira".
- **Por medir:** "Plazo de entrega" · Medidor · Medido · Medidas y planos listos · Trajo la seña · Tenemos la bacha · Tenemos la placa · Medición aprobada. No van "Turno confirmado" ni "Piso y ascensor".
- **Por instalar:** "Día de retiro confirmado" y "Retirado y conforme", que es el botón de la etapa ("Marcar retirado"). No van "Dirección confirmada", "Instaladores", "Entregado y conforme" ni "Instalación aprobada". La fecha es el **día de retiro**; **la hora es opcional** (dueño, 4/12/2026: "la hora que pasa a retirar puede ser opcional de poner"). Sin día, la ficha cerrada dice "Sin día de retiro"; no dice "Sin turno" ni "Falta la hora".
- **Por cortar, Por fabricar y Por archivar** no cambian.
- **"Plazo de entrega" es el plazo del calendario.** No es un dato nuevo (dueño: "el mismo elemento que ya tiene calendario y que no deben ser diferentes"): es el plazo puesto a mano de la ficha. El tilde no se guarda: está puesto cuando la ficha tiene ese plazo. Tocarlo abre una ventana con el día; la primera vez propone 12 días corridos (desde la medición, o desde hoy), que es lo que se promete para retirar, y se puede cambiar. Lo que se pone ahí se ve en el calendario como "Vence"; lo que se pone en el calendario prende el tilde. Dejando el día vacío se apaga. **Frena el pase a Por cortar.**
- **"Sin medición"** es una opción más del medidor, solo en estas fichas, para cuando el cliente trae las medidas. Va sola (no junto con un nombre). Deja la obra como ya medida: "Medido" queda puesto solo, la ficha baja a "Ya medidas", no muestra "Marcar medido" y cerrada dice "Sin medición". Si después se le pone un medidor, ese "Medido" se va, y "Medición aprobada" con él.
- **"Retirado y conforme" es el mismo tilde que "Instalado"** (`instalado`): la obra no vence más y queda marcada en el calendario en su día, igual que una instalada.
- **La dirección no se pide** (dueño, 4/12/2026: "si se retira, no nos interesa su dirección"). El Cronograma de medición no le marca "Falta la dirección" y la ventana de la ficha del calendario no dice "Sin dirección". Si la tiene, se muestra como siempre. **Pero se puede cargar** (dueño, 15/12/2026: "si el cliente retira, muchas veces necesitamos la dirección para medir; así que quede como una capacidad posible, no obligatoria"): en el contrato el campo está a la vista también con "Sí" (hasta ese día se escondía), y en "Editar obra" siempre estuvo. Con dirección, el Cronograma de medición la muestra con su link al mapa y la suma a la ruta del día; el de instalación no, porque al que retira no se va.
- **Cambiar el selector no borra nada.** Los tildes que la ficha tenía y esa forma no usa quedan guardados y vuelven a verse si el contrato vuelve a decir que no se retira.
- **Calendario:** el día de retiro dice "· Retira" y se llama "Retiro". En el Cronograma de instalación figura en su día ("2 instalaciones y 1 retiro"), con "Pasa a retirar", sin instaladores ni dirección, y no entra en la ruta del mapa. En el de medición, si tiene día de medición, figura sin casillero de confirmación. Un plazo que se le pone desde el calendario queda siempre como definido, aunque coincida con el normal.
- **Control:** el retiro entra en "Confirmar los turnos de instalación" de su día y el detalle lo dice ("1 es un retiro"); en el de medición no entra. → `reportes.md`
- **Exportar tablero** suma la columna "Se retira". El registro nombra sus tildes con su texto ("Retirado y conforme").
- **Dónde está:** `$BS_ETAPAS_RETIRA` en `calculadora/api/_tablero.php` dice solo lo que cambia en cada etapa; `bs_tablero_etapa($id, $obra)` devuelve la etapa para esa ficha y es por donde pasa todo lo que mira sus tildes. En las páginas, `defDe(c)`. Para cambiar un tilde o un texto de las que se retiran se toca ese array y nada más.
- **Para subirlo:** `_tablero.php` primero (los demás archivos usan sus funciones); las páginas, al final.
- **No lleva instaladores (dueño, 9/12/2026):** "cuando es retira, en etapa Por instalar, no lleva instaladores". El tilde "Instaladores" ya no estaba en sus tildes; lo que faltaba era la ficha que había tenido instaladores cargados antes de marcarse como retiro, que los seguía mostrando ("Instalan: …") en el tablero y en el calendario. Ahora el servidor no le manda instaladores a ninguna pantalla mientras se retira (`tablero.php`, `equipo`), y el cierre del mes tampoco los escribe (la hoja, la ficha suelta y la planilla). **No se borran:** si el contrato vuelve a decir que no se retira, vuelven a verse. El 15/12/2026 el dueño lo volvió a pedir ("si es retira la ficha, no debe pedirte poner los instaladores"): se comprobó otra vez, con una ficha que se retira, en Por instalar y con instaladores cargados de antes, en el tablero (computadora, tablet y celular), en la ventana de la ficha del calendario y en el Cronograma. No los pide ni los muestra en ningún lado, y no hubo que cambiar nada.
- **El plazo se define también desde el calendario y desde el contrato (dueño, 9/12/2026):** las dos ventanas dicen lo mismo que la del tilde: el campo va vacío hasta que el plazo se define y al lado propone "Para retirar se prometen 12 días corridos desde la medición: …" (o "desde hoy" si todavía no se midió), con el botón "Usar ese día". Es el mismo dato: definido en cualquiera de los tres lados, queda tildado "Plazo de entrega" en la ficha. Antes la ventana del calendario le mostraba el plazo de 20 días, como a cualquier otra. Los 12 días salen de `BS_PLAZO_RETIRA_DIAS` (`plazo_retira` en lo que devuelve `tablero.php`).

## Cambios del 9/12/2026

Cuatro pedidos del dueño en un día. El porqué, lo que se probó y lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-09-retiro-sin-instaladores-sena-en-el-calendario-y-plazo-desde-el-contrato.md` y `01-strategy/decision-log/2026-12-09-el-dia-de-la-sena-marca-el-dia-del-contrato.md`.

- **La que se retira no lleva instaladores.** → "Se retira", arriba.
- **El calendario muestra la seña y su día** en la ventana de la ficha. → "Calendario", arriba.
- **El plazo de entrega se define desde tres lados y es un solo dato:** el tablero (el tilde de la que se retira; desde el 15/12/2026, cualquier ficha: ver "El plazo de entrega, también desde el tablero", abajo), la ventana de la ficha del calendario y, desde hoy, la ventana del contrato en Relación-Contrato. Los tres escriben el `plazo` de la ficha con la misma acción (`tablero.php`, `plazo`). La regla "si el día que se pone es justo el plazo normal, no queda nada puesto a mano" pasó al servidor, porque ya no la puede cuidar una sola pantalla; en la que se retira el plazo se guarda siempre. En Control, el cambio hecho desde el contrato dice "Cambió el plazo de entrega desde su contrato".
- **El día de la seña de la ficha** (`sena.at`) es un dato que ahora se cuida:
  - Tildada en el tablero, es de hoy. Si llega desde el contrato, trae el día del contrato (`fecha` en la acción `check`). Un día que todavía no llegó, o algo que no es una fecha, no se toma: queda hoy.
  - **Corregir el monto no mueve el día.** Antes, cambiar el monto de una seña ya cargada le ponía la fecha de hoy.
  - La acción `sena_fecha` cambia solo el día de una seña que ya está (no toca el monto). La manda Relación-Contrato cuando la seña es la misma y allá figura con otro día. En Control queda como "(automático)". No la puede usar Planos y bacha.
  - El historial dice "Trajo la seña" con ese día.
- **"Volver al plazo normal" se veía siempre en tablet y celular,** en la ventana de la ficha del calendario, aunque el plazo ya fuera el normal: el estilo que agranda el botón para el dedo le ganaba al atributo que lo esconde. Venía de antes; se vio al mirar la captura del celular. Arreglado (`.modal .lnk[hidden]`).
- **Por qué importa el día:** desde hoy el día de la seña es el que marca el día del contrato. → `relacion-contrato.md`, "El día de la seña marca el día del contrato".

## Cambios del 11/12/2026

El dueño, sobre los datos que la ficha comparte con su contrato: "Que se pueda hacer bidireccionalmente. Siempre con confirmación. Y que el único donde no se pueda cambiar sea desde calendario. Pues relación de contrato y la ficha que sean los capaces de modificar." El porqué y lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-11-los-datos-compartidos-se-cambian-en-los-dos-lados.md`. Del lado del contrato: `relacion-contrato.md`, "Los datos compartidos se cambian en los dos lados".

**Los datos:** nombre y apellido, teléfono, dirección, material y bacha (de quién es y el modelo).

- **Cambiarlos pide confirmación.** En "Editar obra" y en la ventana de la bacha, al tocar "Guardar" la ventana muestra una caja ámbar con lo que cambia, renglón por renglón (lo que decía → lo que pasa a decir), y el botón pasa a decir "Confirmar". El segundo toque guarda.
  - Si la ficha tiene contrato, la caja dice "Cambia también en su contrato". Si no tiene, "Confirmá el cambio".
  - Un doble clic no confirma (medio segundo de guarda), y la tecla Enter sostenida tampoco. Enter, una vez, sí.
  - Si con la caja a la vista se escribe algo, se elige otra opción o se elige un material del catálogo, la caja se va y se vuelve a pedir.
  - "Quitar el tilde" de la bacha (o "Borrar el dato") borra de quién es y el modelo, en la ficha y en su contrato: también se confirma.
  - No piden confirmación: la nota, el N°, y pasar una ficha vieja a otro N° de presupuesto (ahí los datos los pone el presupuesto nuevo).
  - En una pantalla baja la ventana se corre sola hasta la caja: los botones van pegados abajo y, si no, la taparían.
- **El contrato sigue a la ficha.** Después de guardar, el tablero le avisa a Relación-Contrato (`contratos.php`, acción `de_ficha`, la misma de la seña y la nota) y el contrato toma lo que cambió. También le avisa antes de archivar, para que el contrato se quede con lo último de la ficha. Si Relación-Contrato no existe, el aviso falla en silencio y el tablero sigue igual.
  - Planos y bacha también confirma al anotar la bacha, pero su usuario no le puede avisar al contrato: el contrato la toma cuando alguien abre Relación-Contrato.
- **Desde el calendario no se cambian.** La ventana de la ficha que abre el calendario (la página del tablero en modo "una ficha", `?solo=`):
  - no ofrece "Editar obra" (así que desde ahí tampoco se cambia el N°);
  - muestra la bacha para leer: de quién es, el modelo y dónde se cambia ("desde el tablero o desde su contrato"). Se puede adjuntar la foto. Si el dato ya está cargado y falta el tilde, se puede tildar: tildar no cambia el dato. No se carga, no se corrige y no se destilda (destildar borra el dato).
  - Todo lo demás sigue igual: los otros tildes, la seña, la nota, el día, la hora y el plazo.
  - **Es una regla de la pantalla, no del servidor:** el servidor no sabe desde qué ventana llega un pedido. El calendario sigue sin leer ni escribir nada de contratos.
- **El renglón automático en la nota no cambió:** lo deja solo un cambio de material o de pileta hecho desde el contrato (7/12/2026).
- **Dónde vive:** `confirmar()`, `pedirEditar()`, `pedirBacha()`, `verBachaSolo()` y `avisarContrato()`, en `tablero.php`. El servidor del tablero no cambió, salvo que `tablero-editar.php` anota en el registro cuándo un cambio vino del contrato.

## El plazo de entrega, también desde el tablero (15/12/2026)

El dueño: "Es importante que desde el tablero, de forma sincronizada con calendario y relación contrato, pueda definir un plazo de entrega. Por supuesto, primero obedece a los 20 días de la medición como siempre, o sea no hay que cambiar nada"; y enseguida: "el plazo funciona también como un vencimiento manual que debe estar habilitado, un vencimiento sobreescribiente". El porqué y lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-15-el-plazo-tambien-desde-el-tablero.md`.

- **Hasta ese día, en el tablero solo lo tenía la que se retira** (su tilde "Plazo de entrega"). Las demás fichas mostraban el plazo, pero para cambiarlo había que ir al calendario o al contrato.
- **Ahora cualquier ficha, con dos puertas:**
  - **"Plazo de entrega", en los tres puntitos.** Lleva un ícono de calendario y va primero entre las acciones. Sirve también para una ficha que todavía no se midió y no tiene renglón de entrega.
  - **Tocando el renglón de la entrega** de la ficha abierta ("Entrega estimada: semana del …", "Vence el …", "Plazo vencido el …"). Se ve igual que antes; en la computadora se subraya al pasar el mouse.
  - En la que se retira sigue estando, además, su tilde.
- **La ventana es la del calendario.** Pregunta "¿Hasta qué día tiene que estar entregada?" y el campo trae el plazo de hoy, el normal o el puesto a mano. Debajo: "Plazo normal: jue 24/12 (20 días corridos desde la medición)." (sin medir: "Todavía no se midió: el plazo normal se calcula al medir (20 días corridos)", y el día que vencería si se mide en su turno). Con un día distinto del normal aparece "Volver al plazo normal", en gris. Cierra con "Es el mismo plazo que se ve en el calendario y en el contrato." No pide confirmación, como en el calendario y en el contrato.
- **La regla de siempre:** un día distinto del normal queda puesto a mano y pisa al normal (la ficha dice "· plazo modificado", o "Vence el …" si está cerca); vacío, o justo el día normal, vuelve al normal y no queda nada a mano (también lo aplica el servidor). Una vencida se reprograma poniéndole un día nuevo. La que se retira abre su ventana de siempre, que propone 12 días.
- **Ordena la cola, como el normal** (el dueño, al recibirlo: "el plazo de entrega/vencimiento ordena el orden, ¿no?"; comprobado ese día). Es el día del que salen la semana de entrega y el vencimiento, así que:
  - **En Por cortar y Por fabricar la ficha pasa a la semana de ese día,** con su título, y cambia su número en la cola: un plazo más corto la sube, uno más largo la baja y "Volver al plazo normal" la devuelve a su lugar. Dentro de la semana siguen las reglas del color (el mismo color junto y pegado al de la semana siguiente): el día exacto ordena después del color, como siempre.
  - **Una vencida con un día nuevo deja de estar vencida:** sale del título "vencida", del aviso de arriba y del filtro.
  - **En Por medir y Por instalar la cola la ordena el turno, no el plazo.** El plazo solo ordena, entre ellas, las ya hechas que esperan la aprobación. **Más tarde ese día cambió Por instalar:** ahí el plazo ordena también a igual turno y entre las que no tienen turno; el día y la hora del turno siguen mandando (ver "Por instalar: el vencimiento también ordena la cola"). Por medir sigue así.
  - En el calendario (leído en el código, no se volvió a probar ese día) la ficha con plazo puesto a mano sale del bloque de entrega de su medición y su vencimiento va al día puesto.
  - Se probó en el banco poniendo los plazos desde los tres puntitos: en Por cortar uno más corto y uno más largo, en Por fabricar una vencida y en Por instalar uno que no movió nada (`orden.js`, 11 comprobaciones).
- **El vencimiento original queda a la vista, chico y en gris** (dueño, mismo día: "si algo vencía el 21 y antes de ese 21 reprogramo, listo, queda como quedaban los plazos nuevos; lo que te mencioné es en alguna parte que no moleste se pueda visualizar su vencimiento original"; "no estoy pidiendo una nueva feature o algo complejo: siempre la simplicidad y conveniencia debe reinar").
  - Con el plazo reprogramado, la ficha abierta dice debajo del renglón de la entrega "Vencimiento original: jue 24/12", en gris y en la letra chica de los otros datos de la ficha.
  - Es solo para mirar. No cuenta para nada: el orden, "vencida", el aviso de arriba y el filtro siguen al plazo nuevo, como antes. No lleva color, tampoco cuando el original ya pasó.
  - El original es siempre el plazo normal, los 20 días desde la medición: reprogramada dos veces, sigue diciendo ese.
  - No sale en la ficha cerrada, en la que se retira (su plazo es siempre puesto a mano), en una sin medir (no tiene plazo normal) ni en Por archivar (no tiene renglón de entrega).
  - En la ficha que abre el calendario tampoco: ahí ya lo dice "Plazo normal: …", al lado del campo del plazo, como en la ventana del contrato y en la del plazo del tablero.
  - Es una línea en `htmlCard()` (la clase `c-promesa orig`); el servidor no cambió: el plazo normal (`limite_auto`) ya llegaba a la página. Probado con `orig.js` (46 comprobaciones, en computadora, tablet y celular, claro y oscuro: 5,35 y 5,50 a 1).
- **Es un solo dato:** el `plazo` de la ficha, que escriben con la misma acción (`tablero.php`, `plazo`) el tablero, la ventana de la ficha del calendario y la del contrato. Lo que se pone en uno lo muestran los otros dos. El calendario sigue sin leer nada de contratos.
- **Quién y dónde.** Lo tienen el Administrador y el Operador, **en cualquier etapa** (dueño, más tarde ese día: "en tablero en cualquier etapa debo poder modificar el plazo de entrega, que es eso que hablamos de que sobrescribe siempre y cuando se ponga; si no, se obedecen los 20 días como ya está"; "o sea, no hay que inventar nada"). En Por archivar la ficha no muestra el renglón de la entrega, así que ahí la puerta es el menú. Planos y bacha no: el renglón sigue siendo texto y el menú no lo ofrece (el servidor tampoco se lo acepta). En la ficha que abre el calendario no hay otra puerta: ahí el plazo tiene su campo al lado.
- **Dónde vive:** `plazoEnMenu()`, `plazoDe()`, `previsto()` y `pedirPlazo()`, en `tablero.php`. El servidor no cambió. **El texto de la ventana está tres veces:** `plazoDe()` en `tablero.php`, en `calendario.php` y en `relacion-contrato.php` (esta no dice el día previsto de una que no se midió): si se toca uno, se tocan los tres.
- **"Volver al plazo normal" se esconde de verdad también en tablet y celular** (`.modal .lnk[hidden]`): lo que agranda los links para el dedo le ganaba al atributo que los esconde, como le pasó al calendario el 9/12/2026.
- **Los instaladores de la que se retira:** se volvió a comprobar el mismo día, y no se piden en ningún lado (ver "Se retira").

## El plazo puesto a mano, en un casillero del calendario (15/12/2026)

El dueño, con la exportación del tablero de ese día: "le puse plazo de entrega 16, y no lo veo en ningún lugar del calendario; así que lo único que vale la pena añadir ahora es un casillero plazos de entregas". Antes había aclarado: "casillero vencimientos no, disculpá: eso ya está cuando seleccionamos bloque de medición; solo el de plazo de entrega seteado". El porqué y lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-15-el-plazo-puesto-a-mano-en-el-calendario.md`.

- **Por qué no se veía:** el plazo puesto a mano sí sale en el calendario, en su día, como "Vence · N° nombre" (recuadro punteado; ámbar a 6 días o menos, rojo si venció), debajo de los turnos. Pero se ve igual que cualquier vencimiento de 20 días y queda fuera de la franja de entrega de su bloque: nada lo distingue. Se comprobó en el banco con una ficha igual a la de la exportación. Cómo se ve el cartelito no cambió.
- **El casillero:** en Filtros, primero, "Plazo de entrega", con un solo casillero, "Puesto a mano", y cuántas obras tienen el plazo puesto a mano. El número va en rojo si alguna ya venció y en ámbar si alguna vence en los próximos 6 días, como el de los bloques. Sin ninguna, dice "Ninguna obra tiene el plazo puesto a mano."
- **Cuáles cuentan:** las del plazo puesto a mano desde cualquier lado (tablero, calendario o contrato; es el mismo dato), en cualquier etapa, también las que se retiran. No cuentan las ya entregadas (instaladas o en Por archivar), que no vencen más.
- **Marcado, quedan solo esas obras, con todo lo suyo** (su "Vence" en el día puesto, sus turnos, su medición), como con un bloque o un día de instalación. No hay franjas de entrega: son de los 20 días.
  - La vista va de la semana del primer plazo hasta lo último de esas obras, nunca menos de 5 semanas. Las flechas corren de a 4 semanas; si te alejaste, "Ir a los plazos" vuelve.
  - Arriba de la grilla: "Plazo de entrega puesto a mano · 3 obras · 1 vencida" (las vencidas en rojo) y "Volver al mes".
  - Pendientes: "Solo los plazos puestos a mano.", y en "Plazo vencido" quedan solo las de esos plazos.
- **Se combina** con los bloques y los días de instalación: se ven las de unos y las de otros ("Filtros · 2"). Con un bloque marcado la vista sigue arrancando en la medición; sin bloques, en lo primero entre el día de instalación y el primer plazo. "Ver todo" y "Volver al mes" lo destildan. No se guarda entre visitas. Si ya no queda ninguna obra con plazo a mano, deja de filtrar solo.
- **Va primero en el panel** porque es uno solo y las listas de bloques y de días son largas: al final, en una notebook, quedaba fuera de la pantalla.
- **Dónde vive:** `soloPlazo` y `plazoPuesto()` en `calendario.php`, que suman `hayFoco()` y `enFoco()`. El casillero se dibuja en `#fMano`; no se llama `fPlazo` porque ese es el campo del plazo en la ventana de la ficha, y con dos elementos del mismo nombre ese campo dejaba de andar (lo encontró la regresión antes de entregarlo). El servidor no cambió: el plazo puesto a mano ya llegaba como `plazo_manual`. El calendario sigue sin leer nada de contratos.
- Probado con `cal-plazo.js`: 69 comprobaciones.
  - Pantallas: 1500 y 1280 px, la tablet parada y acostada, y el celular.
  - Contraste: claro y oscuro, 4,5:1 o más.
  - Combinado con los otros filtros, y sin plazos a mano.
  - Ningún nombre repetido en la página, con la ventana de la ficha cerrada y abierta.
  - Las del calendario y del plazo de siempre pasan: `plazo-t`, `orig`, `dir-retira`, `ret-inst` y `datos-tab`.

## Por instalar: el vencimiento también ordena la cola (15/12/2026)

El dueño, sobre una captura de Por fabricar: "en las otras etapas se debe priorizar como si no se agrupara, o sea, creo que por los vencimientos o plazos, hora y FIFO, ¿no?". Y enseguida se corrigió: "no, disculpame, en Fabricar sigue como estaba"; "en Por instalar ahí sí yo diría esto que te planteo: FIFO, fechas, horas, plazos"; "olvidá lo que te dije de Por fabricar, lo quería decir era para instalar". El porqué y lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-15-por-instalar-tambien-por-vencimiento.md`.

- **Cómo era:** en Por instalar mandaba el turno. Primero lo ya instalado que espera la aprobación; después las que tienen turno, por día y hora; y, a igual turno o sin turno, el orden de llegada. El vencimiento no contaba: entre dos sin turno, la que llegó antes iba arriba aunque venciera una semana después.
- **Cómo quedó:**
  - Lo ya instalado que espera la aprobación sigue arriba, como antes.
  - Las que tienen turno siguen primero, por día y hora (sin hora, al final del día). El día del turno manda sobre el plazo.
  - A igual turno (mismo día y misma hora), va primero la que vence antes.
  - Entre las que todavía no tienen turno, va primero la que vence antes; sin plazo, al final.
  - A igual vencimiento, la que llegó antes a la columna.
- **El vencimiento es el de siempre:** el plazo puesto a mano o, si no hay, los 20 días desde la medición. El número de cada ficha y la "Próxima" siguen a ese orden.
- **No cambiaron Por medir, Por cortar, Por fabricar ni Por archivar.** Fabricar sigue juntando el mismo color dentro de la semana (dueño, 27/11/2026), y sus ejemplos salen letra por letra.
- **Dónde vive:** un renglón en `ordenCola()`, en `tablero.php`. El servidor no cambió: el vencimiento (`limite`) ya llegaba a la página.
- Probado con `dif-instalar.js` (20.000 colas al azar: las otras cuatro etapas, idénticas a las de antes), `pag-instalar.js` (18 comprobaciones en la página real, en computadora, tablet y celular) y las del tablero: `orden`, `plazo-t`, `ret-inst`, `filtros`, `datos-tab`, `tab-sena-ph` y `orig`.

## Sin vista en columnas (17/12/2026)

El dueño: "Sacamos la vista Kanban. La vista que quedará por defecto es la de Por etapa, la que ya existe." El porqué y lo que se midió: `01-strategy/decision-log/2026-12-17-sin-vista-en-columnas-y-cortando-ahora.md`.

- **En todas las pantallas el tablero se ve por etapa:** una etapa a la vez, con las cinco pestañas de colores arriba. En la computadora las fichas van en las columnas que entren, de 300 px como mínimo.
- **Salieron el interruptor "Columnas | Por etapa" y plegar etapas,** que era de las columnas. La barra de arriba queda con el buscador, la fecha, "Abrir todas las fichas" y "⋯".
- **La vista por etapa no cambió en nada.** Se midió la de antes contra la nueva en siete tamaños (1500, 1280, 1200 y 1100 px, el iPad parado y acostado, el iPhone 12), en claro y oscuro y con las cinco etapas: pestañas, fichas, rayas y ficha abierta, sin ninguna diferencia (`mide.js`).
- **Se recuerda la última etapa mirada** (`bs-tablero-col`), como antes. La primera vez abre Por medir.
- **Arrastrar una ficha:** se suelta sobre la pestaña de la etapa.
- **Los días en la etapa se ven en todas las pantallas** (regla del 4/12/2026: se veían en la vista por etapa).
- **Una tablet acostada grande (1100 px o más) también va por etapa.** Antes le tocaban las cinco columnas.
- **Dónde vive:** `tablero.php` (la página). La clase `por-etapa` se pone siempre, salvo en la ficha que abre el calendario (`SOLO`). Se borraron el interruptor, la vista en columnas con su alto fijo, plegar etapas y dos reglas de 1100 a 1279 px que nunca se aplicaban. El servidor no cambió.

## Cortando ahora (17/12/2026)

El dueño: "En los 3 puntos necesito agregar una opción que diga 'Cortando ahora'. Ese botón es un switch binario. Si es on, la ficha cambia de color, al menos en el sin desplegar. Si está en off, vuelve normal como siempre. Cuidar siempre la estética en el cambio de color. Debe ser distintivo para ubicar rápidamente cuál está en mesa de corte." "Yo pondría abajo de la opción 'Agregar notas'." Y mientras se hacía: "Cuando la ficha se marque como ya cortada, entonces debería volver a su color normal"; "o sea, se desactivaría el switch on de 'Cortando ahora'". Al verlo publicado: "ya deployé, se ve todo bien" (se le había preguntado si la tinta quedaba así o probaba una más suave: queda). El porqué y lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-17-sin-vista-en-columnas-y-cortando-ahora.md`.

- **Dónde está:** en los tres puntitos, justo debajo de "Ver notas" / "Agregar nota". Es un renglón con una llavecita: apagada, un aro gris; prendida, llena en tinta. Mide lo mismo que el renglón de la nota. Tocarla la prende o la apaga y cierra el menú.
- **Cuándo se ofrece:** en Por cortar, mientras la ficha no tenga "Cortado", al Administrador y al Operador. Planos y bacha ve la franja, sin la llavecita.
- **Cómo se ve prendida (desde la noche del 17/12/2026, la franja):**
  - La ficha de siempre, con una franja finita en tinta (`#1A1816`) arriba de todo, de borde a borde, que dice "CORTANDO AHORA" en crema, con la letra de "Próxima"; y el marco en tinta. En el modo oscuro, la franja y el marco en crema, con la letra en tinta. Cerrada y abierta llevan la misma franja.
  - **Hasta esa noche la cerrada iba entera en tinta** (y la abierta, con la cabeza en tinta). El dueño, al usarla: "queda realmente hermoso y estético, pero me roba la visión del resto de las fichas, sobre todo las contiguas". De ocho variantes más livianas que vio en el tablero de prueba eligió esta: "la franja es lo que buscamos". Ya entregada, esa misma noche vio ocho formas más (entre ellas, una raya o el texto debajo de la ficha) y la dejó: "lo dejamos como está, no cambiamos nada". No volver a la tinta entera ni cambiar la franja sin preguntarle. → `01-strategy/decision-log/2026-12-17-la-franja-de-cortando-y-fabricando-ahora.md`
  - La franja mide 21 px y todo lo de adentro baja eso, también los botones de la esquina: el N° queda a la misma distancia de la franja que el de las vecinas de su borde (medido de la letra), y los puntitos a la altura del nombre. La ficha prendida mide 21 px más que apagada: la franja es un renglón más arriba del N°, como el rótulo "Próxima" (la cerrada, que no pasa de tres renglones, prendida tiene cuatro).
  - "Próxima", el número de la cola, las pastillas y los días en la etapa siguen como en cualquier ficha. La franja tiene 15,6:1 de contraste en claro y 16,7:1 en oscuro.
  - En la ventana de la ficha que abre el calendario se ve la franja, pero ahí no se cambia.
  - Al arrastrarla, el hueco que deja y la que se levanta se ven como los de cualquier ficha, sin franja.
- **Se apaga sola** al tildar "Cortado" (la franja se va y la ficha vuelve a ser como las demás) y al salir de Por cortar. Destildar "Cortado" no la vuelve a prender.
- **Se pueden prender varias a la vez.** Las otras pantallas abiertas la ven en unos segundos, como cualquier cambio (→ "El tablero en vivo", al final).
- **No cambia nada más:** el orden de la cola, los filtros, el pase de etapa, el calendario, Relación-Contrato y Exportar tablero siguen igual.
- **Dónde vive:**
  - El dato es `cortando` en la ficha. Lo escribe la acción `cortando` de `calculadora/api/tablero.php` (permiso `tablero_operar`), que no lo deja prender fuera de Por cortar ni con "Cortado" tildado. La misma página lo apaga al tildar "Cortado" (acción `check`) y al pasar de etapa (`mover`), y `tablero.php` lo manda solo si la ficha sigue en Por cortar sin cortar.
  - Queda en el registro: "Prendió 'Cortando ahora'" / "Apagó 'Cortando ahora'" (`registro.php`). Tocarla sin cambiar nada no deja renglón. No va al historial de la ficha.
  - En la página: `AHORA`, `ahoraEnMenu()`, `marcarAhora()` y `ahoraHtml()` (la franja, `.c-ahora`), y las clases `ahora` y `cortando` de la ficha, en `presupuestos/tablero.php`. Desde el 17/12/2026 los comparte con "Fabricando ahora".
- Probado con `cortando.js` (servidor, menú, ficha cerrada y abierta, claro y oscuro, los tres roles, la ventana del calendario, computadora, tablet y celular; rehecha para la franja) y las del tablero y el calendario.

## El tablero en vivo (17/12/2026)

El dueño: "En el tablero varios lo usamos, pero hay que hacer refresh por actualizaciones"; "quiero hacerlo más real-time"; "moderno". Hasta ese día el tablero se volvía a leer solo cada minuto y al volver a la pestaña. El detalle y lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-17-tablero-en-vivo-fabricando-y-tablet.md`.

- **Cada 3 segundos la pantalla le pregunta al servidor si cambió algo,** y solo si cambió trae el tablero. Para contestar, el servidor no lee las fichas: mira cuándo se escribió cada archivo. Sin tocar la pantalla 10 minutos, pregunta cada 10 segundos; con la pestaña escondida, no pregunta.
- **Lo que cambió se dibuja ahí mismo,** sin recargar:
  - lo que está a la vista no salta;
  - las fichas que se corrieron se deslizan a su lugar y la que llega aparece;
  - la que cambió en otra pantalla se marca un instante con un anillo del color de su etapa (lo que cambia uno mismo no se marca);
  - la pestaña a la que llegó una ficha se marca.
- **Nunca en medio de lo que uno está haciendo:** con una ventana o un menú abiertos, escribiendo, marcando texto, tocando, deslizando, arrastrando o con un guardado en camino, espera.
- **"Sin conexión":** si el servidor no contesta dos veces seguidas, lo dice en rojo, en el lugar de la semana. Se vuelve a probar cada vez más espaciado, hasta cada 30 segundos, y al volver la conexión el tablero se pone al día solo.
- **Una página del tablero nueva se carga sola** en cada pantalla abierta (con la subida terminada, nadie tocando nada y una vez cada 5 minutos como mucho), y vuelve a lo que tenía a la vista. **La primera vez, después del deploy que lo trae, cada pantalla se recarga una vez a mano:** la página de antes no sabe hacerlo.
- **La ventana de la ficha que abre el calendario sigue como antes,** cada minuto. El calendario no cambió.
- **Dónde vive:** el servidor contesta en `calculadora/api/tablero.php?v=1` (`bs_tablero_sello()`, `bs_tablero_sello_contratos()` y `bs_tablero_sello_pagina()`, en `_tablero.php`); la página, en "EL TABLERO EN VIVO", en `presupuestos/tablero.php`. La cuenta del sello de la página está en los dos lados (`PAGINA_V`): si se toca una, se toca la otra.
- Probado con `vivo.js` (dos personas a la vez, lo que no se corta, la vista que no salta, "Sin conexión", la página nueva) y las del tablero.

## Fabricando ahora (17/12/2026)

El dueño: "Lo del on/off que hicimos para Por cortar también lo quiero para fabricar; en vez de 'Cortando ahora', sería 'Fabricando ahora'." El detalle: el mismo decision log.

- **Es el interruptor de "Cortando ahora" en Por fabricar:** en los tres puntitos, debajo de "Ver notas" / "Agregar nota", mientras la ficha no tenga "Fabricado", para el Administrador y el Operador.
- **Prendido, la ficha lleva la misma franja que la que está en la mesa de corte,** que acá dice "FABRICANDO AHORA", y el marco en tinta, cerrada y abierta. Hasta la noche del 17/12/2026, la tinta entera (→ "Cortando ahora").
- **Que sea la misma tinta lo decidió el dueño** (17/12/2026). Preguntó si convenía distinguirla "por una cuestión de rápido captamiento visual y 0 dudas de confusión". Se le recomendó dejarla igual: las dos nunca están en la misma pantalla, la pestaña de la etapa queda fija arriba con su color, y la tinta dice una sola cosa (es la que se está trabajando ahora). Contestó: "Perfecto, lo dejamos así entonces." No sumarle otro color, una palabra ni una raya sin preguntarle. Desde esa noche la señal de las dos es la franja; que en Por fabricar diga "Fabricando ahora" lo eligió quien lo hizo.
- **Se apaga solo** al tildar "Fabricado" y al salir de Por fabricar. Destildar "Fabricado" no lo vuelve a prender. Se pueden prender varias.
- **El servidor no lo deja prender** fuera de Por fabricar ni con "Fabricado" tildado, y lo dice. Queda en el registro ("Prendió/Apagó 'Fabricando ahora'").
- **No cambia nada más:** la cola, los filtros, el pase de etapa y Exportar tablero siguen igual.
- **Dónde vive:** el dato es `fabricando` en la ficha; la acción `fabricando` de `calculadora/api/tablero.php`, que lo apagan `check` y `mover`; en la página, `AHORA`, `ahoraEnMenu()` y `marcarAhora()`, compartidos con "Cortando ahora".
- Probado con `fabricando.js` (rehecha para la franja) y las del tablero.

## Cómo lee el servidor los clientes para armar las fichas (20/12/2026)

El dueño: "Cuando abro la página del tablero a veces está tardando en cargar un poco. ¿Se puede chequear?" Las dos causas que se encontraron, las mediciones y lo que eligió quien lo hizo: `01-strategy/decision-log/2026-12-20-el-tablero-no-abre-todos-los-presupuestos.md`.

- **Qué pasaba:** para armar las fichas, `tablero.php` abría todos los archivos de `clientes/`, cada uno con sus presupuestos enteros (134 MB en producción el 14/12/2026), para quedarse con las obras. Lo hacía cada vez que se abría el tablero, el calendario o Relación-Contrato y, desde el tablero en vivo, en cada pantalla abierta cada vez que alguien cambiaba algo o guardaba un presupuesto.
- **Cómo quedó:** el servidor guarda aparte, en un índice, lo poco que el tablero lee de cada archivo, con la "firma" del archivo (su inodo, su tamaño y sus dos horas). En cada pedido mira las firmas, que no abre nada, y vuelve a leer solo el archivo que cambió. Con datos de ese tamaño, en el banco, el pedido de las fichas pasó de 0,28 segundos a 0,011; con cinco pantallas pidiendo a la vez y un solo procesador, de 0,9–1,7 segundos a 0,03–0,05.
- **Lo que contesta es lo mismo que antes, letra por letra.** No cambió nada de lo que se ve ni ninguna regla. El primer pedido después de subirlo tarda como antes, una vez: arma el índice.
- **Qué guarda de cada cliente:** el cliente y sus cotizaciones que son obra, archivada o están en la papelera; de adentro de cada presupuesto, el color y el material de cada pieza y la zona del flete. Está dicho en tres listas en `_tablero.php`: `BS_TABLERO_ESTADOS`, `BS_TABLERO_PIEZA` y `BS_TABLERO_FLETE`. **Si el pedido de las fichas tiene que leer otro dato de adentro de un presupuesto, se agrega ahí** (el índice se rehace solo): si no, no lo va a encontrar.
- **Nunca se escribe nada a partir del índice.** Sirve solo para mostrar: cada acción (tildar, mover, editar, archivar) lee el archivo de verdad, con su candado, como siempre. `bs_tablero_clientes()` la usa solo el GET de las fichas; en un endpoint nuevo no se usa para decidir ni para escribir.
- **Cómo se cuida de quedar viejo:** la firma se toma antes de leer; un archivo escrito en los últimos dos segundos no se guarda todavía; al índice entra solo lo que salió entero del archivo mismo (si no se pudo leer o está dañado, se lee como siempre, con su `.bak`, y no se guarda) y que vuelve idéntico; y cada día se vuelven a leer todos los archivos aunque la firma no haya cambiado, de a 40 por pedido (`BS_TABLERO_REPASO`), primero los que hace más que no se leen.
- **El índice es un archivo de trabajo:** `bs-data/.tablero-clientes.cache.json`. Si falta, está dañado o es de otra versión, se arma de nuevo leyendo todo. No entra en el respaldo ni en la copia afuera, y armarlo no dispara el aviso de cambio del tablero en vivo. Borrarlo no rompe nada.
- **Lo que no se tocó:** el respaldo de cada hora, que hace esperar al primer pedido de cada hora (→ `respaldo.md`, "Cuánto pesa y cuánto tarda"), y Presupuestos y Control, que siguen abriendo todos los archivos.
- **Dónde vive:** `bs_tablero_clientes()`, `bs_tablero_cliente_liviano()` y `bs_tablero_presupuesto_liviano()`, en `calculadora/api/_tablero.php`; el GET de `calculadora/api/tablero.php` recorre lo que devuelve la primera.
- Probado comparando lo que contesta el servidor con lo que contestaba el código publicado, letra por letra, para los tres roles: en reposo, después de cada tipo de cambio (nota, datos, material, papelera, archivar, un presupuesto nuevo, borrar, una obra nueva, usar un respaldo), con archivos dañados y con el índice dañado; con clientes armados al azar; con un disco de mentira que falla cuando se le pide (una lectura que falla una vez, un archivo dañado que no se puede reparar, el índice que no se puede escribir); y con las del tablero, el calendario y contratos, corridas el mismo día con el código de antes y con el nuevo.
