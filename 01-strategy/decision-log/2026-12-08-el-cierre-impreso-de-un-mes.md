---
fecha: 2026-12-08
tema: El cierre impreso de un mes, para la carpeta física (Control)
status: hecho a pedido del dueño; qué es "el mes", qué es "pagado" y otros detalles los eligió quien lo hizo (ver "Lo que eligió quien lo hizo")
---

# El cierre impreso de un mes

## Qué dijo el dueño (8/12/2026)

Después de recibir el cierre que se baja cualquier día (`2026-12-08-el-cierre-del-mes-pasado.md`), en tres mensajes:

1. "Pero debería haber un segundo botón: imprimir cierre noviembre. Cada hoja es un cliente/obra. Todas esas hojas impresas luego deben guardarse en la carpeta física de noviembre."
2. "En la hoja por cliente no olvides los planos o imágenes adjuntas."
3. "No, disculpá. Un mes debería poder imprimirse el cierre, para guardado de carpeta física, cuando todo ese mes esté pagado y archivado."

El tercero corrige a los dos primeros. Hasta ahí el botón se estaba armando para imprimir la foto del sistema (lo mismo que baja el ZIP). Con el tercero cambió qué se imprime y cuándo.

## Cómo quedó

Dos cosas distintas en la caja "Cierre del mes" de Control:

- **El archivo** sigue igual: la foto del sistema, que se baja desde el último día del mes.
- **El cierre impreso** es por mes de contratos. Se elige el mes; si todos sus contratos están pagados y archivados, el botón "Imprimir el cierre de noviembre de 2026" abre las hojas y lanza la impresión. Si no, dice cuáles faltan y por qué, y el botón queda apagado.

Cada cliente sale en una sola hoja, con sus datos, su contrato, el historial de la obra y sus planos y fotos. Adelante va una carátula con el índice del mes.

El detalle está en `04-operations/reportes.md`, "El cierre impreso de un mes".

## Lo que se encontró al hacerlo

- **La hoja que ya existía no entraba en una página.** La del ZIP (`para-imprimir.html`) ponía un dato por renglón y el historial en una tabla: una obra que pasó por todas las etapas, sin fotos, ya medía más que una hoja. Nunca se había impreso con datos reales. Se rehízo: los datos de a dos por renglón, el historial en renglones corridos, y un ajuste que achica las fotos y después la letra hasta que entra. El ZIP usa ahora la misma hoja.
- **El servidor no sabía si un contrato está cobrado.** Esa cuenta vivía solo en la pantalla de Relación-Contrato (`repartir()`), a propósito. Para poder exigir "pagado" hubo que copiarla al servidor (`bs_contrato_falta()`). Son dos copias de la misma regla, que es justo lo que se quería evitar; quedan atadas por una prueba que les pasa los mismos 613 contratos y compara. La copia del servidor no muestra ni manda montos.
- **Un plano en PDF no se puede meter en la hoja** sin sumarle al sitio un lector de PDF, que hoy no tiene. Tampoco un link de Drive. La hoja los nombra y la página los ofrece para imprimirlos aparte, como ya hace "Imprimir plano" en el tablero.
- **Hay obras que no tienen mes.** Una ficha sin contrato no pertenece a ningún mes de contratos, así que no sale en ningún cierre impreso. El tablero ya avisa "N sin contrato".

## Lo que eligió quien lo hizo

El dueño dijo qué quería y cuándo. Esto no lo dijo:

- **Que "el mes" sea el de la fecha del contrato.** Es como está ordenada Relación-Contrato. Podría haber sido el mes en que se instaló o en que se archivó; con esa lectura la frase "cuando todo ese mes esté pagado y archivado" no cierra, porque una obra archivada ya lo está.
- **Que "pagado" sea el contrato sin saldo**, con la cuenta de Relación-Contrato, y no el tilde "Saldo cobrado" del tablero. Archivar ya exige ese tilde; esto pide además que la plata esté cargada en el contrato. Si falta un pago, el mes no se imprime hasta que se cargue.
- **Que un contrato sin ficha cuente como que falta.** Si el mes tiene contratos viejos que nunca tuvieron ficha en el tablero, ese mes no queda completo nunca.
- **Que un contrato sin total cuente como que falta.**
- **Que el servidor no deje imprimir un mes incompleto**, tampoco con el link directo, y que no haya un "imprimir igual".
- **Que un mes impreso se pueda volver a imprimir.**
- **Que el mes deje de estar completo** si aparece otro contrato con esa fecha o una obra vuelve al tablero.
- **Que la hoja lleve siempre los planos y las fotos**, sin mirar los tildes de la descarga.
- **Que el PDF y el link de Drive vayan aparte.**
- **Qué trae la hoja y en qué orden**, la carátula con el índice, "Hoja 3 de 50" en cada una, y el orden por fecha del contrato.
- **Cómo se acomoda una hoja que no entra:** primero las fotos (de 95 a 40 mm de alto), después la letra, después las fotos hasta 20 mm. Si ni así entra, sigue en una segunda hoja.
- **Los 255 mm de alto**, para que la misma hoja entre en A4 y en Carta. En A4 quedan unos 2 cm libres abajo.
- **El mes que propone el selector** (el más viejo completo y sin imprimir) y todos los textos.
- **Que las obras sin contrato no entren en ningún mes**, y que solo se ofrezcan los últimos 14 meses.

## Knowns

- Servidor (`imprimircierre.py`, 33 comprobaciones): el estado de tres meses (completo, incompleto por cuatro motivos distintos, en obra); el rechazo de un mes incompleto, de un mes mal escrito y de un mes sin contratos, sin dejar registro; lo que trae la página (hojas, orden, fotos, PDF y Drive aparte, contrato, historial, nota con sus renglones); que lo escrito por una persona sale como texto y no como código; el registro sin nombres ni plata; que el ZIP no cambió de criterio; que un contrato nuevo deja el mes incompleto.
- La cuenta de "cobrado" (`saldoigual.js`, 6 comprobaciones sobre 613 contratos, 13 pensados y 600 al azar): el servidor y la pantalla dan lo mismo en todos. Entra en la regresión.
- Pantalla y papel (`imprimircierre.js`, 30 comprobaciones): el selector, la lista de los que faltan con su link, los tres estados, el cambio sin recargar; en la pestaña de impresión, que la impresión arranca sola una sola vez y que ninguna hoja pasa de 255 mm; la obra más cargada (historial entero, contrato y 5 fotos) entra en una hoja con las fotos de 49 mm de alto para arriba, sin deformarse; una foto que no carga no frena nada. **El PDF que el navegador le manda a la impresora, en A4 y en Carta: 5 páginas, la carátula y una por cliente.**
- Contraste medido con un programa, en claro y oscuro: todo lo nuevo pasa 4,5 a 1 (el más bajo, el verde en claro: 5,39). Los dos botones de la caja miden lo mismo (309 × 44 px en computadora, 320 × 44 en tablet y celular).
- Las pruebas del cierre que ya había (`cierretarde.py` 26, `cierre.py` 9 y 15, `cierretarde.js` 16, las de Control) dan bien con la hoja nueva. Regresión completa del sistema (82 pruebas): las 81 que ya había dan lo mismo que la vez anterior, una por una; la nueva es la de la cuenta de "cobrado".

## Known unknowns

- **Si "el mes" es el de la fecha del contrato.** Es la lectura que se tomó; está arriba.
- **Cuántos contratos de producción no tienen ficha.** Desde acá no se ve. Esos meses van a decir "faltan N" hasta que cada contrato se enlace, se cargue o se borre.
- **Cuántos planos están en PDF.** Si son muchos, imprimirlos de a uno es incómodo y conviene sumar un lector de PDF para meterlos en la hoja.
- **Cómo sale en la impresora del dueño.** No se imprimió en papel. Se midió el PDF del navegador con márgenes de 10 mm; una impresora con márgenes más grandes puede cortar una hoja muy llena en dos.
- **Cuánto tarda con las fotos reales.** Un mes de 50 contratos puede traer 200 fotos de 1600 a 2400 px. La página avisa cómo va ("Cargando las fotos: 34 de 200") y recién después abre la impresión. No se probó con ese peso.
- **La seña que todavía no pasó del tablero al contrato.** Se cuenta lo guardado en el contrato, que se pone al día cuando alguien abre Relación-Contrato.
- **Si quiere un aviso cuando un mes queda completo.** Hoy se ve al entrar a Control. Un recordatorio nuevo se le pregunta antes.

## Unknown unknowns

- Navegadores que impriman distinto de Chrome (se midió con Chrome).
- Un mes que se complete más de un año después de su primera obra archivada: esa obra y sus fotos ya no estarían.
- Usos de la carpeta física que pidan otro orden u otros datos en la hoja.
