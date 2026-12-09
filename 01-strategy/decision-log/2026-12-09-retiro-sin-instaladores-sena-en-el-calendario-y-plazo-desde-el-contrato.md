---
fecha: 2026-12-09
tema: La que se retira no lleva instaladores; la seña y su día en la ficha del calendario; el plazo de entrega desde el contrato
status: hecho a pedido del dueño; los detalles los eligió quien lo hizo (ver "Lo que eligió quien lo hizo")
---

# Tres pedidos del 9/12/2026

## Qué dijo el dueño

"Cuando es retira, en etapa Por instalar, no lleva instaladores. En el calendario, en la ficha, necesito ver las fechas de seña. Y tanto en calendario como ficha relación de contrato debo poder definir el plazo de entrega, sincronizado con el tablero, por supuesto."

## Qué contestó el dueño al verlo (9/12/2026)

"Veo que hay para establecer plazo de entrega para retira y no retira, y está correcto, porque sirve para reprogramar un no retira vencido. Así que dejar tal cual y confirmar que es así."

Confirmado: el campo está para las dos. En una que no se retira y está vencida, ponerle un día nuevo la reprograma (deja de figurar vencida y pasa a vencer ese día); "Volver al plazo normal" la devuelve a medición + 20. **No sacar el plazo de las que no se retiran.**

## Cómo quedó

1. **La que se retira no muestra instaladores en ningún lado.** El tilde "Instaladores" ya no estaba entre sus tildes desde el 4/12. Lo que quedaba era la ficha que había tenido instaladores cargados antes de marcarse como retiro: el tablero y la ficha del calendario decían "Instalan: …". Ahora el servidor no se los manda a ninguna pantalla, y el cierre del mes tampoco los escribe. No se borran.
2. **La ventana de la ficha del calendario dice la seña y su día:** "Seña: jue 03/12 · $ 250.000", o "Sin seña".
3. **El plazo de entrega se define desde el calendario (ya se podía) y, desde hoy, desde la ventana del contrato.** Es el mismo dato de la ficha del tablero.

Detalle: `04-operations/tablero-obras.md` ("Se retira", "Calendario" y "Cambios del 9/12/2026") y `04-operations/relacion-contrato.md` ("El plazo de entrega, también desde el contrato" y "El día de la seña llega a la ficha").

## Lo que se encontró al hacerlo

- **El calendario no lee contratos, y la fecha de la seña estaba en el contrato.** La ficha guardaba cuándo se tildó la seña, pero una seña cargada en el contrato llegaba a la ficha con el día en que llegaba, no con el día de la seña. Por eso ahora la seña viaja a la ficha con su fecha, y Relación-Contrato pone al día la de las fichas que ya la tenían.
- **La ventana del calendario ya tenía el campo "Plazo de entrega".** Lo que faltaba era el contrato.
- **La que se retira veía el plazo de 20 días** en la ventana del calendario, cuando para retirar se prometen 12 y el tablero ya proponía 12. Quedaron las tres ventanas iguales.
- **La regla "si el día es justo el plazo normal, no queda nada a mano" estaba en la página del calendario.** Con tres lados que escriben el plazo, pasó al servidor.
- **En tablet y celular, un botón escondido se veía igual.** El estilo que lo agranda para el dedo le ganaba al atributo que lo esconde. Lo mostró la prueba de esas pantallas. Pasaba también, desde antes, con "Volver al plazo normal" en la ventana del calendario: se veía siempre. Se arreglaron los dos.

## Lo que eligió quien lo hizo

1. **Que los instaladores cargados no se borren:** si la ficha deja de retirarse, vuelven.
2. **Dónde va la seña en la ventana del calendario:** un renglón debajo del material, con la letra de los demás datos, sin color.
3. **Qué dice:** el día, y el monto con su moneda. No dice el porcentaje ni si falta el saldo: eso es del contrato.
4. **Que el día de la seña de la ficha siga al del contrato** cuando la seña es la misma, y que se ponga al día solo al abrir Relación-Contrato. La primera vez van a alinearse todas juntas.
5. **Que en Control eso figure como "(automático)",** un renglón por ficha.
6. **Dónde va el plazo en el contrato:** al final de "Obra", con el mismo texto que el calendario.
7. **Que para la que se retira el campo vaya vacío hasta que el plazo se define** y proponga los 12 días con "Usar ese día", en el contrato y en el calendario.
8. **Que en Control diga "Cambió el plazo de entrega desde su contrato".**
9. **Que el botón de al lado del texto mida 44 px en pantallas táctiles** en la ventana del contrato. El del calendario mide 34, como antes: no se tocó.

## Knowns

- Servidor (`senadia.py`, 78 comprobaciones): la que se retira sin instaladores en la ficha, en la hoja, en la ficha suelta y en la planilla del cierre, y que vuelven si deja de retirarse; el día de la seña en cada camino (tildada hoy, con su día, con un día que no llegó, con algo que no es una fecha, corrigiendo el monto); la acción que cambia el día, con sus rechazos y sin dejar registro cuando no cambia nada; el plazo desde el contrato, el plazo normal que no queda "a mano", la ficha sin medir y la que se retira; que Planos y bacha no ve la seña ni su día y no puede cambiar el plazo.
- Pantalla (`senadia.js`, 71 comprobaciones): el renglón de la seña en pesos, en dólares y sin seña; que cambia solo cuando la seña se tilda en la ficha de al lado; que el calendario no le pide nada a contratos; el plazo puesto en el contrato y visto en el calendario y en el tablero, y al revés; "Volver al plazo normal"; la que se retira, medida y sin medir, desde el contrato y desde el calendario; que la que se retira no nombra instaladores en el tablero, en el calendario, en el Cronograma ni en el contrato. En computadora, tablet y celular.
- Medido: los textos nuevos llegan a 4,5:1 (el más bajo, 5,35); el campo del plazo mide lo que los demás; nada se sale de la ventana en ninguna de las tres pantallas.
- Regresión completa del sistema (84 pruebas): las 82 que ya había dan lo mismo que la vez anterior, una por una; las dos nuevas pasan. Las pruebas del cierre del mes que corren aparte también. Después de la regresión se cambió una sola cosa, el estilo del botón escondido del calendario: se volvieron a correr las 19 pruebas que abren el calendario y dan lo mismo.
- Las medidas de la prueba de pantalla se comparan con el mismo renglón sin seña, no con un número fijo: sin la tipografía del sitio (la regresión corre con otra fecha y no la baja) los campos miden 4 px menos y la prueba fallaba sin que hubiera nada roto.

## Lo que quedó anotado para después

- `cierretarde.js` (la prueba de pantalla del cierre atrasado) tiene escrito el 8/12/2026 como "hoy": al día siguiente falla en un paso, sin que el sistema tenga nada. Se corrió con el reloj en ese día y pasa. Hay que hacerla independiente de la fecha.

## Known unknowns

- **Si "las fechas de seña" era algo más que la seña de la ficha.** Se entendió: qué día entró la seña de esa obra. Si quería ver también los pagos, esos son del contrato y el calendario no los lee.
- **Qué día tienen como seña las fichas de la carga inicial.** Probablemente el de la carga.
- **Si para la que se retira quiere los 12 días puestos solos** en vez de propuestos. Hoy hay que tocar "Usar ese día".
- **Los puntos del 4/12 que siguen esperando** (que el plazo frene el pase a Por cortar, entre otros) no cambiaron.

## Unknown unknowns

- Otras pantallas o papeles donde una ficha que se retira nombre instaladores y no se haya mirado (la carga masiva, el export del tablero).
- Que alguien use el plazo del contrato para prometer una fecha al cliente sin mirar el taller: el campo se escribe sin ninguna comprobación, igual que en el calendario.
