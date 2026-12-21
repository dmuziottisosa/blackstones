# 04-operations/

Cómo se ejecuta el día a día: proceso de venta-fabricación-colocación, ruteo de mediciones, deploy del sitio.

## Contenido

| Archivo / carpeta | Qué es |
|---|---|
| `process.md` (pendiente) | El proceso completo: cotizás → medimos → aprobás → fabricamos → colocamos |
| `routing/` (pendiente) | Lógica de ruteo de mediciones (sale de Lanús, agrupar visitas cercanas) |
| `deploy-notes.md` ⭐ | Cómo subir cambios del sitio a Hostinger (manual, FTP, PowerShell script) |
| `ftp-map.md` ⭐ | Mapa mental del FTP de Hostinger: dónde aterriza el user, dónde está el web root, mapeo local↔remoto |
| `deploy-snippets.md` ⭐ | Bloques de PowerShell copy-paste para uso diario (subir 1 archivo, sync carpeta, listar, borrar, backup) |
| `tablero-obras.md` | Tablero de obras del hub: columnas, tildes, reglas para avanzar, retiro en local y archivado |
| `usuarios.md` | Usuarios y roles del sistema interno: qué puede cada rol, arranque, cómo está hecho y qué hacer si alguien pierde la contraseña |
| `relacion-contrato.md` | Relación-Contrato: la planilla de contratos, la plata, el enlace con el tablero y la papelera |
| `reportes.md` | Control (antes "Reportes"): recordatorios, cierre del mes y registro de acciones. Solo administradores |
| `respaldo.md` | Respaldo: la copia de las últimas 24 horas, cómo se usa, qué vuelve y qué no. Solo administradores |
| `copia-afuera.md` | La copia afuera: todos los días, a un repo privado de GitHub, cerrada con la contraseña que se pone en Control. Qué entra, cuándo sale, cómo se recupera si se pierde el servidor |
| `trabajos/` | La galería `/trabajos/` del sitio (publicada el 24/11/2026): reglas del dueño, cómo sumar un trabajo, el estándar (`estandar.md`: fotos 1:1, medidas, textos) y las herramientas que arman las páginas |
| `instagram-en-la-landing.md` | La sección "Lo último que salió del taller" de la landing: las 31 fotos que pasa el dueño (se ven de a seis, con un paginado; en computadora pasan solas y en el celular con las flechas), las reseñas al lado y cómo se suman más fotos sin repetir ninguna. Y lo que quedó armado, en pausa, para mostrar los posts solos |
| `landing-hero.md` | El hero de la landing: la foto de cada dispositivo, el sombreado, el contraste del texto medido (`tools/contraste-hero.js`) y la prueba de otra foto del 24/11/2026 |
| `tools/` | Los programas de apoyo: `bloque-deploy.py` y `bloque-htaccess.py` (arman los bloques de deploy de las Recetas 9 y 10), `presupuesto-pdf.js` (el presupuesto en PDF, con su ejemplo de datos ficticios), `foto-mosaico.php` (prepara una foto para "Lo último que salió del taller"), `catalogo-make-thumbs.py` (miniaturas del catálogo de colores) y `contraste-hero.js` |
| `deploy-manifests/` | Lo que quedó guardado de dos deploys: la lista de archivos de las miniaturas del catálogo (oct 2026, Receta 8) y el parche que sumó el link a `/trabajos/` (24/11/2026) |
| `traspaso/` | Un archivo cifrado (AES-256) con las fichas de un traspaso puntual al tablero (14/11/2026). Sin la clave no se lee, y la clave no está en el repo. Ver su `README.md` |

## Reglas

- **Lo que pasa acá afecta calidad de vida del cliente.** Una medición mal coordinada = obra demorada = avatar furioso.
- **Process = promesa.** Si decimos "20 días corridos" en ads, este es el doc que asegura que se cumpla.
- **Loggeo de excepciones.** Cada vez que el proceso se rompe (medición reagendada, plazo incumplido, error de fabricación) → línea en `excepciones.log` (pendiente). Sin esto no aprendemos.
