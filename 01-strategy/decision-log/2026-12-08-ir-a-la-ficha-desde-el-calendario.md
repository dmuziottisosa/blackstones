---
fecha: 2026-12-08
tema: En la ventana de la ficha que abre el calendario, botones para ir a la ficha del tablero y a su contrato
status: hecho a pedido del dueño; los detalles los eligió quien lo hizo (ver "Lo que eligió quien lo hizo")
---

# "Ir a la ficha" desde el calendario

## Qué dijo el dueño (8/12/2026)

"Cuando abro la ficha en calendario y se abre, debe haber botón ir a ficha tablero, ir a ficha relación-contrato."

## Qué había

- Al tablero se iba con "Ver en el tablero →": un link en letra chica, debajo del plazo.
- A Relación-Contrato se llegaba solo por "Con contrato", un link gris chico dentro de la ficha embebida de la derecha, y solo si la obra tenía contrato.

## Cómo quedó

A la izquierda de la ventana, debajo del plazo, un rótulo "Ir a la ficha" con dos botones: **Tablero →** y **Relación-Contrato →**.

- **Tablero →** abre el tablero con esa obra buscada: queda esa ficha sola, ya abierta (lo mismo que hacía el link, que se sacó).
- **Relación-Contrato →** abre Relación-Contrato con la ventana del contrato de esa obra, en el mes de ese contrato.
- Si la obra no tiene contrato, Relación-Contrato abre una ventana que lo dice, con esa sola obra y su botón "Crear contrato".
- En computadora y tablet van en un renglón, parejos. En el celular van uno debajo del otro: en dos mitades, "Relación-Contrato" se partía en dos renglones.

## La regla que no se rompió

"El calendario nunca lee ni escribe nada de contratos." El botón es un link: lleva la clave de la ficha (`relacion-contrato.php?ficha=0042-1`) y es Relación-Contrato la que busca qué contrato tiene esa ficha. El calendario no sabe si la obra tiene contrato; por eso el botón está siempre, y el caso "no tiene" se resuelve del otro lado.

Probado: la página del calendario no le hace ningún pedido a `contratos.php`. Y si Relación-Contrato se borra entera (se puede: `04-operations/relacion-contrato.md`, "Regla crítica"), el botón no sale y queda el del tablero.

## Lo que eligió quien lo hizo

El dueño pidió los dos botones. Esto no lo dijo:

- **Cómo se llaman.** Un rótulo "Ir a la ficha" y, en los botones, "Tablero →" y "Relación-Contrato →", en lugar de repetir "Ir a ficha" en cada uno.
- **Dónde van.** A la izquierda, debajo del plazo y arriba del historial: el lugar del link viejo.
- **Que reemplacen al link "Ver en el tablero →".** Hacían lo mismo.
- **Que "Relación-Contrato →" esté también en una obra sin contrato**, y que ahí ofrezca crearlo. La otra salida era que el calendario averiguara si hay contrato, y eso rompe la regla de arriba.
- **Que abran en la misma pestaña**, como el link de antes y como el resto del sistema.
- **Que en el celular vayan uno debajo del otro.**
- **Que "Con contrato" siga en la ficha embebida.** Lleva al mismo lugar; es de la ficha del tablero y no se tocó.

## Knowns

- Prueba propia (`calir.js`, 39 comprobaciones): el rótulo y los dos botones; a plomo con los campos de arriba (el corte entre los dos cae debajo del corte entre el día y la hora); sin color nuevo, con el contraste medido en claro y oscuro (texto 17,7:1 y 16,2:1; flecha 5,3:1 y 5,5:1; con el mouse encima, lo más bajo 4,7:1); a dónde llevan, también con una ficha cargada a mano; la obra sin contrato, la que no existe y una clave mal escrita; `?contrato=` sigue andando; siete anchos entre tablet y celular; el Operador; y que sin la página de Relación-Contrato queda solo el botón del tablero.
- "Tablero →" usa el mismo camino que ya usaban Presupuestos y Relación-Contrato para ir a una ficha (`tablero.php?q=`).
- Regresión completa del sistema (78 pruebas): las 74 que ya había dan lo mismo que la vez anterior, una por una.
- Una nota escrita en la ficha de al lado y todavía sin guardar no se pierde al tocar cualquiera de los dos botones: queda guardada (probado en computadora y celular).

## Known unknowns

- **Si al llegar al tablero el dueño espera ver el tablero entero con esa ficha señalada.** Hoy llega con la obra buscada: se ve esa ficha sola, abierta, y el resto vuelve con "Limpiar filtros".
- **Si en la obra sin contrato alcanza con ofrecer crearlo.** Hoy no debería haber obras sin contrato salvo las de la carga inicial.
- **Solo se probó en Chromium.**

## Unknown unknowns

- Otros lugares del sistema desde donde el dueño espere el mismo par de botones (el Cronograma, la lista de Pendientes). No se sumaron: no los pidió.
