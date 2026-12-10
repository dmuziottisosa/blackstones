# Cuatro cambios en Relación-Contrato: porcentaje de la seña, "Ctto paralelo", historial de las archivadas y cuándo se cargó

**Fecha:** 10/12/2026
**Quién decide:** el dueño
**Estado:** hecho y entregado, junto con el dólar del contrato (`2026-12-10-el-dolar-del-contrato-es-el-de-la-sena.md`).

## 1. El porcentaje de la seña ya no se dice

**Qué dijo.** Sobre el renglón "La seña es el 34% del total. Lo habitual: 50%, o 75% si no hay muebles": "Quitamos estos mensajes de la seña. No nos interesa: la seña es la seña. Lo que sí marcamos como siempre cuando hay discrepancia."

**Qué se hizo.** Se sacó el renglón de la ventana del contrato. El aviso "La seña no coincide con el tablero" sigue.

**Cambia la regla del 16/11/2026** (`2026-11-16-papelera-cotizacion-y-cierre-limpio.md`: "la página lo informa y no bloquea").

## 2. "Ctto paralelo" ya no existe

**Qué dijo.** "Elimina este concepto de ctto paralelo."

**Qué se hizo.** Salió de la ventana del contrato, de la de solo mirar, de la planilla (el renglón de debajo del N°), del buscador, del Exportar, del importador de la planilla y del cierre del mes (el CSV del archivo y la hoja para imprimir). El servidor no lo recibe ni lo manda.

**Lo que eligió quien lo hizo:**

1. **Lo que un contrato ya tenía anotado no se borró del archivo.** Queda guardado, sin uso. Si el dueño lo quiere borrar de verdad, se hace aparte.
2. **El N° de contrato va solo, a todo el ancho** (antes compartía el renglón con "Ctto paralelo").

## 3. El contrato de una obra archivada conserva el "Historial del tablero"

**Qué dijo.** Con la captura del historial plegado de un contrato: "Veo que los archivados pierden su historial desplegable de tablero, en la ficha de relación-contrato."

**Qué pasaba.** El historial lo manda el tablero con cada ficha viva. Al archivarse, la ficha sale del tablero y el contrato dejaba de tenerlo, aunque la ficha se guarda un año (las fotos sí se veían).

**Qué se hizo.** Al abrir el contrato de una archivada, el historial se le pide al servidor (`contratos.php?historia=<id>`) y queda debajo de las fotos, plegado. Lo arma la misma función del tablero (`bs_tablero_historia()`).

**Lo que eligió quien lo hizo:**

1. **Que incluya la última etapa, "Por archivar",** cerrada el día en que se archivó. La ficha viva no la mostraba: todavía estaba en ella.
2. **Que no viaje en la lista de contratos,** sino al abrir cada uno: con cientos de archivadas la lista pesaría de más.
3. **Que si no se puede traer no aparezca nada,** sin cartel de error.

## 4. La ventana dice cuándo se cargó el contrato

**Qué dijo.** "Si bien el contrato oficialmente adquiere la fecha del pago de la seña, no debería perderse cuándo se cargó tampoco."

**Qué pasaba.** El dato no se perdía: cada contrato guarda cuándo se creó (`creado`) y nada lo pisa. Pero no se veía en ningún lado.

**Qué se hizo.** En la ventana, al lado de la fecha: "lun 02/11 · cargado el lun 16/11".

**Lo que eligió quien lo hizo:**

1. **Que se diga solo cuando no es el mismo día** que la fecha del contrato.
2. **Que vaya en la ventana y no en la planilla ni en el Exportar.**
3. **Que sea cuándo se cargó el contrato.** Cuándo se cargó cada seña o cada pago no se guarda.

## Knowns

- `rcdolardia.js` comprueba los cuatro: que el renglón del porcentaje no está y el aviso de la seña que no coincide sí; el historial de la archivada, plegado y con sus cinco etapas, también en la ventana de solo mirar; "cargado el" cuando corresponde.
- `dolardia.py` comprueba el historial en el servidor: con la ficha viva no manda nada, con la archivada manda las cinco etapas, y si la obra vuelve al tablero vuelve a darlo el tablero.
- Las pruebas del cierre del mes (`imprimircierre.py`, `cierretarde.py`, `imprimircierre.js`) pasan sin la columna.

## Known unknowns

- Si el dueño quiere borrar del archivo lo que había en "Ctto paralelo".
- Si quiere ver "cargado el" también en la planilla o en el Exportar.

## Unknown unknowns

- Alguna planilla de afuera que espere la columna "Ctto paralelo" del Exportar o del cierre del mes.
