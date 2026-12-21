# BlackStones

Centro de operaciones de **BlackStones Marmolería** — marca, estrategia, marketing, creativos, operaciones, conocimiento y código del sitio.

> Si sos una IA o un humano nuevo en este repo: **leé `CLAUDE.md` primero**. Te orienta en 60 segundos.

## Mapa rápido

```
CLAUDE.md         entry point (filosofía + reglas + mapa)
00-brand/         identidad visual, voz, posicionamiento
01-strategy/      avatares, mecanismo, principios, decision log
02-marketing/     meta ads, copywriting, creatives, whatsapp
03-product/       materiales, servicios, lógica de pricing
04-operations/    procesos, ruteo, deploy
05-ai-systems/    matriz de modelos de generación + prompt library
06-knowledge/     4 capas del saber (raw / synthesis / landscape / active)
site/             sitio público (deploy 1:1 a Hostinger)
```

## Stack del sitio

HTML + CSS + JS plano, y PHP para el sistema interno (calculadora, presupuestos, tablero, calendario, contratos y control), que guarda en archivos, sin base de datos. Sin frameworks, sin bundler, sin npm. Dependencias: ExcelJS y html2canvas por CDN, en la calculadora, y PDF.js, copiado en `site/public_html/presupuestos/pdfjs-6.5.438/`.

## Deploy

**Arquitectura:** GitHub = fuente de verdad. **Sin clone local. Sin GitHub token.** La IA emite, en la misma respuesta, un bloque PowerShell. El usuario lo pega y el bloque baja los archivos del commit desde GitHub (o los trae adentro, en **Base64**) → temp → curl FTP upload a `domains/blackstones.com.ar/public_html/` → borra temp → abre browser.

- **Recetas:** `04-operations/deploy-snippets.md`. Receta 1, Base64 inline; Receta 2, patch quirúrgico para cambios chicos en archivos grandes; Recetas 7 y 9, el bloque baja los archivos de GitHub (la 9 la arma `04-operations/tools/bloque-deploy.py` y es la que más se usa desde noviembre de 2026); Receta 10, las reglas de acceso de la calculadora.
- **Cómo está montado el FTP:** `04-operations/ftp-map.md`.
- **Caminos alternativos (panel Hostinger, FileZilla):** `04-operations/deploy-notes.md`.

## Filosofía

> Decidimos rápido, pero solo después de haber investigado lento — cruzando datos propios, mercado, benchmarks de ganadores y validación científica — para operar siempre desde la probabilidad más alta posible, sabiendo que no hay certezas, solo sistemas que se retroalimentan.

Detalle en `01-strategy/operating-principles.md`.

## Estado

- Producción activa en `blackstones.com.ar` (Hostinger, dominio en donweb).
- **Repo público:** el deploy baja los archivos de GitHub sin llave. Acá no van claves ni datos de clientes. Las copias de los datos van a otro repo, privado (`04-operations/copia-afuera.md`).
- Última actualización estructural: mayo 2026. Este README se puso al día en diciembre de 2026 (hasta entonces decía "repo privado").
