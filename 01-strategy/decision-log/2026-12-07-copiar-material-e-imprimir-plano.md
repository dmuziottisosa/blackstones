---
fecha: 2026-12-07
tema: Los tres puntitos de la ficha suman "Material" (copiar) e "Imprimir plano"
status: decidido (dueño); varios detalles los eligió quien lo hizo y esperan al dueño (ver "Lo que eligió quien lo hizo"). El punto 4 (los PDF se abrían en otra pestaña) cambió el 16/12/2026: ver `2026-12-16-imprimir-todos-los-planos.md`
---

# Copiar material e imprimir plano

## Qué pidió el dueño (7/12/2026)

"En los 3 puntitos del tablero, agregar: copiar material, imprimir plano."

No dijo más. Todo lo que sigue, salvo esas dos opciones, lo eligió quien lo hizo.

## Cómo quedó

El menú de la ficha, de arriba a abajo: **Ver notas** · **Copiar** (N° de presupuesto, Teléfono, Dirección, **Material**) · **Imprimir plano** · **Ir al calendario**.

### Material

- Es el cuarto renglón de "Copiar", igual a los otros tres: el rótulo, el valor y el ícono de copiar.
- Copia el material de la ficha tal cual figura ("Material y color" de "Editar obra"), **sin el ambiente** que lo acompaña en el renglón de la ficha: "Gris Perla", no "Gris Perla · Cocina recta".
- Avisa "Se copió el material: Gris Perla". La ficha sin material no tiene el renglón, como pasa con lo demás.

### Imprimir plano

- Aparece solo si la ficha tiene algún plano. La foto de la bacha y la de entrega no cuentan.
- **Si el plano es una foto:** abre el cuadro de impresión del navegador con el plano listo. Una hoja por plano, **acostada o parada según el plano**, y el plano llenando la hoja sin deformarse. En A4, medido: un plano apaisado sale de 252 × 178 mm; uno parado, de 190 × 254 mm. Un plano chico se agranda hasta llenar la hoja (en papel se lee mejor grande).
- **Arriba de cada hoja, un renglón dice de quién es:** "N° 0048-1 · Nombre y apellido" a la izquierda, y el material con el ambiente a la derecha. Con varios planos suma "Plano 1 de 3". Una ficha "Sin N°" lleva solo el nombre.
- **Varios planos:** el renglón del menú dice "Imprimir los 3 planos" y salen todos, uno por hoja, cada hoja para el lado de su plano.
- **Si se elige "Guardar como PDF"** en el cuadro de impresión, el archivo se propone como "Plano 0048-1 - Nombre y apellido".
- **Un PDF o un link de Drive no se imprimen desde el tablero:** se abren en otra pestaña y se imprimen desde ahí, y un aviso lo dice. Si la ficha tiene fotos y además un PDF o un link, se imprimen las fotos y el aviso dice que queda uno para abrir desde la ficha. *(Hasta el 16/12/2026: desde ese día los PDF salen en la misma impresión, una hoja por página, y lo que no entra lo dice una ventana antes de imprimir. Ver `2026-12-16-imprimir-todos-los-planos.md`.)*
- No abre otra ventana ni sale del tablero. En la pantalla no cambia nada.

### El menú

- "Imprimir plano" e "Ir al calendario" van juntos al final, con una sola raya arriba que los separa de lo que se copia. El ícono de la impresora cae en la misma columna que los de copiar.
- Con dos renglones más el menú mide entre 50 y 100 px más de alto. En una ficha que está abajo en la pantalla se abre hacia arriba más seguido que antes (ya lo hacía cuando no entraba).
- En una pantalla muy baja (el celular acostado) no entra entero: ahora se desliza por dentro, sin cerrarse. Antes el menú no tenía tope de alto.

### Quién lo tiene

Los tres roles, porque los tres ven la ficha y sus planos. No está en la ventana de la ficha que abre el calendario, que no tiene este menú.

## Dónde vive

Todo en `site/public_html/presupuestos/tablero.php`: `queCopiar()` (el renglón Material), `planosDe()`, `abrirMenu()` e `imprimirPlanos()`. Las hojas se arman en `#hojas`, que en la pantalla no se ve; al imprimir, los estilos (`@media print`) muestran solo eso. No hay cambio en el servidor ni permiso nuevo: se imprime la misma foto que ya se ve al tocar la miniatura.

Las hojas no se sacan apenas vuelve el cuadro de impresión, sino al primer toque o tecla de después: en el celular el navegador devuelve el control antes de terminar de armar la hoja, y sacarlas ahí la dejaría en blanco.

## Lo que eligió quien lo hizo

El dueño pidió las dos opciones. Esto no lo dijo; si prefiere otra cosa, cada punto es un cambio chico:

1. **Que "Material" copie solo el material, sin el ambiente.** Lo que se le pasa a un proveedor o a un cortador es el material; "Cocina recta" es de la obra.
2. **Qué dice el renglón de arriba de la hoja:** N°, nombre y material. No lleva teléfono ni dirección (es una hoja que queda en el taller) ni el modelo de la bacha.
3. **Que se impriman todos los planos de la ficha**, uno por hoja, sin preguntar cuál. En el cuadro de impresión se puede elegir qué hojas salen.
4. **Que un PDF o un link de Drive se abran** en lugar de imprimirse desde el tablero. Un PDF no se puede poner adentro de una hoja armada por la página, y mandarlo directo a la impresora anda distinto en cada navegador y en el celular lo baja en vez de imprimirlo. *(Cambió el 16/12/2026, cuando el dueño vio que de varios planos salía uno: los PDF se pasan a imagen con PDF.js y salen en la misma impresión. Ver `2026-12-16-imprimir-todos-los-planos.md`.)*
5. **Que un plano chico se agrande** hasta llenar la hoja.
6. **El nombre que se le propone al archivo** si se guarda como PDF.
7. **El lugar en el menú** y el texto "Imprimir los 3 planos".

## Knowns

- Prueba propia (`menuplano.js`, 46 comprobaciones). Para lo impreso no se mira la pantalla: se arma el PDF que el navegador le mandaría a la impresora, se pasa a imagen y se mide dónde quedó el plano en la hoja. En A4 y en carta cada plano entra entero en una hoja, adentro de los márgenes (10 mm), con el renglón arriba.
- El renglón "Material" mide y apoya igual que los otros tres (alto, texto e ícono en el mismo lugar, con menos de medio píxel de diferencia). "Imprimir plano" usa la letra y los colores de "Ir al calendario" y de los íconos de copiar: no hay ningún color nuevo que medir.
- Después de imprimir, todo vuelve a como estaba al primer toque, e imprimir la página del tablero con Ctrl + P sigue sacando el tablero.
- Si la foto del plano no se puede cargar, avisa y no manda nada a la impresora.
- En tablet y celular los dos renglones tienen tamaño para el dedo (59 y 46 px).

## Known unknowns

- **No se imprimió en papel.** Lo que se midió es el PDF que arma Chromium, que es lo que le manda a la impresora. El cuadro de impresión de Windows, la impresora del taller y sus márgenes propios no se pudieron probar acá.
- **Solo se probó en Chromium** (Chrome y Edge). En Firefox debería salir igual. En un Safari que no sepa girar la hoja, un plano apaisado sale en hoja parada: entero, pero más chico; ahí se elige "Horizontal" en el cuadro de impresión.
- **Si el navegador tiene tildado "Encabezados y pies de página"**, agrega la fecha y la dirección de la página en los márgenes. Se destilda en el mismo cuadro, una vez.
- **Papel que no sea A4 ni carta** (oficio): no se midió. El plano no se parte, pero puede no llenar la hoja.
- **Los siete puntos de "Lo que eligió quien lo hizo"**, hasta que el dueño los vea.

## Unknown unknowns

- Cómo imprime cada celular: depende de la impresora que tenga configurada y de la aplicación que use para imprimir.
- Planos con mucho detalle fino: se imprime la foto guardada (hasta 2400 px de lado), que alcanza para una hoja A4; no se probó con un plano real del taller.
