# "Ir a Relación-Contrato", en los tres puntitos del tablero

**Fecha:** 15/12/2026
**Quién decide:** el dueño
**Estado:** hecho a pedido del dueño. Algunos detalles los eligió quien lo hizo: están numerados abajo y esperan su respuesta.

## Qué dijo el dueño

"Otra cosa: en los 3 puntos del tablero, bajo de 'Ir al calendario', poner 'Ir a Relación-Contrato'."

## Cómo funcionaba

- Los tres puntitos de la ficha terminaban con "Ir al calendario →". Abre el calendario en el mes de esa obra, con su ficha abierta.
- Para llegar al contrato desde el tablero estaba la marca "Con contrato" de la ficha, que es un link al contrato. Una ficha sin contrato no tiene esa marca.
- La ventana de la ficha que abre el calendario ya tenía el botón "Relación-Contrato →" (dueño, 8/12/2026). Manda la clave de la ficha (`relacion-contrato.php?ficha=`), y allá se abre su contrato; si la obra no tiene, se abre la ventana para crearlo.

## Cómo quedó

- **"Ir a Relación-Contrato →" es lo último del menú, debajo de "Ir al calendario".**
  - Es un link igual a "Ir al calendario": misma letra, mismo alto y misma flecha.
  - Entre los dos no hay raya: es el mismo grupo de acciones, con su raya arriba.
- **Lleva al mismo lugar que el botón de la ventana del calendario:** `relacion-contrato.php?ficha=<clave>`.
  - Con contrato, Relación-Contrato abre la ventana de ese contrato, en su mes.
  - Sin contrato, abre "Esta obra todavía no tiene contrato", con el botón para crearlo. Esto ya existía.
- **Quién lo ve:** el Administrador y el Operador, que son los que ven los contratos (permiso `contratos`). Planos y bacha no.
- **Sin la página de Relación-Contrato, no sale** (se comprueba que el archivo exista). El tablero sigue andando igual, como pide la regla "Sin Relación-Contrato el resto sigue andando".
- **El botón de los tres puntitos lo nombra** para los lectores de pantalla: "… e ir al calendario o a Relación-Contrato".
- **El servidor no cambió.** Todo está en `tablero.php` (la página): `VE_CONTRATOS` y `abrirMenu()`.
  - Se sumó una regla de CSS para el caso en que "Ir al calendario" sea lo primero después de Copiar. Si tiene otro link debajo, deja de redondear abajo. Hoy no pasa con ningún rol, porque los que ven los contratos también operan el tablero y tienen "Plazo de entrega" antes.

## Lo que eligió quien lo hizo

1. **El texto:** "Ir a Relación-Contrato →", como "Ir al calendario →".
2. **Que se ofrezca también en una ficha sin contrato.** Allá se abre la ventana para crearlo, como desde el calendario. Toda obra viva tendría que tener su contrato.
3. **Que lleve con la clave de la ficha** (`?ficha=`) y no con el número del contrato (`?contrato=`, como "Con contrato"). Es el mismo camino que el botón del calendario, y sirve también sin contrato.
4. **Que se abra en la misma pestaña,** como "Ir al calendario".

## Knowns

- **`ir-rc.js`, en computadora, tablet y celular, claro y oscuro.** Comprueba:
  - el lugar: justo debajo de "Ir al calendario", último y sin raya entre los dos;
  - que se ve igual que "Ir al calendario": letra, color, alto, flecha y esquinas;
  - que va en un solo renglón, dentro del menú y de la pantalla;
  - el contraste del texto, 4,5:1 o más;
  - que al tocarlo se abre el contrato de esa ficha, también siendo Operador;
  - que en una ficha sin contrato se abre la ventana para crearlo;
  - que Planos y bacha no lo tiene;
  - que sin la página de Relación-Contrato no sale y el tablero no da errores;
  - que en la tablet y el celular mide 44 px o más.
- Los resultados están en "Resultado de las pruebas", abajo.

## Known unknowns

- **Si prefiere que en una ficha sin contrato no aparezca,** o que diga otra cosa (por ejemplo, "Crear contrato").

## Unknown unknowns

- **Que alguien lo toque con la nota a medio escribir.** Al salir de la página la nota se guarda sola (regla del 19/11/2026), así que no se pierde. Es el mismo caso que "Ir al calendario".

## Resultado de las pruebas

- **`ir-rc.js`: 59 bien, ninguna mal.**
- **Con el mismo código** (commit `847d571`) se corrieron también las del plazo y todas las de la regresión que abren el tablero o le escriben. Ninguna falló:
  - plazo-t, 79; ret-inst, 30;
  - tab-sena-ph, 44; datos-api, 48; datos-tab, 75; datos-rc, 59; datos-mide, 306;
  - plata-t3, 65; arreglos, 45; sena-pesos, 43.
- La regresión completa, con el tablero de la primera entrega del plazo, está en `2026-12-15-el-plazo-tambien-desde-el-tablero.md`.
