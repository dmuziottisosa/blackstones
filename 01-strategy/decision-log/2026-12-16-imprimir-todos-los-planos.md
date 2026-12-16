---
fecha: 2026-12-16
tema: "Imprimir planos", en los tres puntitos del tablero, saca también los PDF, en la misma impresión
status: pedido por el dueño ("si la ficha tiene más de 1 plano creo que solo toma 1"); cómo se resolvió lo eligió quien lo hizo y espera al dueño (ver "Lo que eligió quien lo hizo")
---

# Imprimir todos los planos, también los PDF

## Qué dijo el dueño (16/12/2026)

"En tablero, cuando damos en los 3 puntos y seleccionamos imprimir planos, si la ficha tiene más de 1 plano creo que solo toma 1. ¿Se puede chequear?"

## Qué pasaba

Se reprodujo en el banco con el código publicado:

- **Con varias fotos andaba:** salían todas, una por hoja, cada una para su lado (3 de 3).
- **Con PDF, no.** Un PDF no se imprimía desde el tablero: se abría en otra pestaña. Con dos PDF el menú decía "Imprimir plano", en singular, se abría solo el primero y un aviso decía que los demás se abren desde la ficha. Eso es "solo toma 1".
- **Con fotos y un PDF**, salían las fotos y el PDF quedaba afuera, con un aviso que aparecía después del cuadro de impresión y se perdía fácil.

Era lo que se había elegido el 7/12 (punto 4 de `2026-12-07-copiar-material-e-imprimir-plano.md`: "que un PDF o un link de Drive se abran en lugar de imprimirse"), porque una página no puede meter un PDF adentro de una hoja armada por ella.

## Cómo quedó

- **Los PDF salen en la misma impresión que las fotos.** Cada página del PDF se pasa a imagen en el mismo navegador y va en su hoja, con el renglón de arriba y para el lado que tiene esa página. Un PDF de 3 páginas son 3 hojas. Las fotos salen igual que antes.
- **El menú cuenta fotos y PDF:** con dos PDF dice "Imprimir los 2 planos" (antes, "Imprimir plano"). Cuenta planos, no hojas.
- **El renglón de cada hoja dice además qué plano es y qué página:** "Plano 2 de 3 · pág. 1 de 4". Una ficha con un solo plano que es un PDF de varias páginas: "Pág. 1 de 3". Si el renglón no entra, se acorta el material, nunca eso.
- **Si se guarda como PDF**, el archivo se propone "Planos N° - Nombre" con más de un plano y "Plano N° - Nombre" con uno (un PDF de varias páginas es un plano).
- **Lo que no se puede imprimir desde el tablero no queda afuera callado.** Antes de imprimir, una ventana dice cuál es y por qué, con un link para abrirlo e imprimirlo desde ahí, y "Imprimir" manda los demás:
  - un link de Drive (el tablero no puede traer lo que está en Drive);
  - un PDF que no se pudo abrir (dañado, o un navegador que no puede);
  - una foto que no cargó;
  - un PDF de más de 30 páginas (el juego entero de planos de una obra): se abre y se eligen las páginas desde ahí.

  En el celular y en la tablet el link va en su propio renglón, con lugar para el dedo. Cerrar la ventana de cualquier otra forma (Cancelar, Escape, tocar afuera) no imprime nada y suelta lo que se había preparado.
- **Lo que no cambió:** un solo plano que es un link de Drive se sigue abriendo directo en otra pestaña (el navegador deja abrir una sola por toque). Con varios links de Drive y nada más, la ventana los lista, cada uno con su link.
- **Si el navegador ya no deja imprimir sin otro toque** (un celular, después de preparar muchas hojas), la misma ventana dice "Las 4 hojas están listas" y su botón "Imprimir" es ese toque. En la computadora sale directo, como siempre.
- **Mientras prepara**, el aviso de abajo dice "Preparando los planos para imprimir… 3 de 7 hojas". Tocar otra vez mientras tanto no arma otra impresión.

## Dónde vive

- `site/public_html/presupuestos/tablero.php`: `imprimirPlanos()`, `paginasDePdf()`, `armarHojas()`, `imprimirHojas()` y `avisoPlanos()`; la ventana suelta lo preparado con `modalAlCerrar`.
- **PDF.js 6.5.438**, de Mozilla, licencia Apache 2.0, copiado en `site/public_html/presupuestos/pdfjs-6.5.438/`: es lo que pasa el PDF a imagen. Se carga recién la primera vez que se imprime un PDF; el tablero no lo carga al abrirse. Es la versión "legacy" (para navegadores no tan nuevos) del paquete `pdfjs-dist`, con `pdf.min.mjs` y `pdf.worker.min.mjs` renombrados a `.js` para que el servidor los entregue como JavaScript, y tres decodificadores (`wasm/`) para PDF con imágenes JPEG 2000 o JBIG2 (los escaneados) y con perfiles de color. Las licencias van en la misma carpeta. No se copiaron las fuentes ni los mapas de caracteres: se usan las del sistema. Para actualizarlo, se reemplaza la carpeta entera por otra con su número de versión y se cambia `PDFJS` en `tablero.php`.
- No hay cambio en el servidor ni permiso nuevo: el PDF se pide por el mismo camino por el que ya se abría (`tablero-adjunto.php`).

## Lo que eligió quien lo hizo

1. Que los PDF salgan adentro de la misma impresión, pasados a imagen, en lugar de abrirse cada uno en su pestaña.
2. Que lo que no entra se diga antes de imprimir, en una ventana con sus links, y no en un aviso después.
3. El tope de 30 páginas por PDF y de 60 hojas por impresión.
4. Con cuánto detalle sale cada página: el lado largo a 3.000 puntos hasta 10 hojas (unos 270 por pulgada en una A4), a 2.200 hasta 30 y a 1.600 más allá. Cuantas más hojas, más memoria pide el celular.
5. Qué dice el renglón ("Plano 2 de 3 · pág. 1 de 4") y que se acorte el material y no eso.
6. Que la numeración cuente todos los planos de la ficha, también los de Drive: la foto dice "Plano 1 de 2" aunque el 2 no salga.
7. El nombre del archivo en singular con un solo plano, aunque tenga varias páginas.
8. Que un solo link de Drive se siga abriendo directo, sin la ventana.
9. Que la ventana aparezca también cuando el navegador pide otro toque para imprimir.
10. Que el menú diga cuántos planos y no cuántas hojas.
11. Que un paso de la librería que tarda más de un minuto se dé por fallado (el PDF va a la ventana con su link).

## Knowns

- Se probó en el banco, en Chromium, en computadora, tablet y celular (`bordes.js`, 75 comprobaciones en cada uno, más el flujo principal con cinco fichas): dos PDF; fotos y un PDF; un PDF de 3 páginas solo; un link de Drive mezclado con una foto; dos links; un link solo; un PDF dañado; uno de 31 páginas; una foto que no carga; la librería que no carga; y el navegador sin el toque. Cancelar, Escape o tocar afuera sueltan todo: las hojas, las imágenes y el título de la pestaña.
- Se armó el PDF que el navegador le manda a la impresora: cada hoja sale para el lado de su página (con dos PDF, parada, acostada, parada, acostada), con el plano entero y el renglón arriba. En la computadora, cuatro hojas de dos PDF quedaron listas en un segundo.
- Si la librería no carga (un corte de internet), las fotos salen igual y el PDF va a la ventana con su link; al tocar de nuevo, anda.
- Con el material más largo, en el ancho de una A4 parada, se acorta el material con "…" y el nombre y "Plano k de n" quedan enteros.
- El link de la ventana tiene 15,8 a 1 de contraste en claro y 12,2 a 1 en oscuro: es del color del texto de la caja, subrayado. En el celular y en la tablet mide 32 px de alto y el rótulo ("Plano 2") apoya en la misma línea que su texto (medido).
- La regresión del tablero y del calendario dio igual que antes.

## Known unknowns

- **No se imprimió en papel**, igual que el 7/12: se midió el PDF que arma Chromium.
- **Solo se probó en Chromium.** La librería pide un navegador de 2024 en adelante (Chrome 119, Safari 17.4, Firefox 121). En un iPad o un iPhone con un sistema anterior a iOS 17.4 (marzo de 2024), los PDF no se pueden pasar a hoja y van a la ventana con su link: como antes, se abren y se imprimen desde ahí.
- **Planos reales del taller:** se probó con PDF armados acá (de 1 a 31 páginas, dibujados). Uno escaneado pesado o uno de un programa de arquitectura con mucha línea puede tardar más, sobre todo en el celular.
- **Que el servidor de Hostinger entregue los archivos nuevos como JavaScript:** es lo normal para un `.js`; se comprueba desde afuera después de subirlos.
- **Los once puntos de "Lo que eligió quien lo hizo"**, hasta que el dueño los vea.

## Unknown unknowns

- Un PDF con algo que la librería dibuje distinto que el visor del navegador (una fuente que no viene adentro del PDF, una capa oculta). La hoja sale con lo que la librería ve.
- La memoria de un celular viejo con muchas hojas grandes.
