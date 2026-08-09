# AGENTS.md — Cielo Austral (landing de astroturismo)

Este archivo se inyecta automáticamente en el contexto de OpenCode. Contiene
todo lo que un agente (o Max) necesita para retomar el proyecto sin perder
contexto entre sesiones.

## Qué es este proyecto

Landing page de una sola página (`/`) para un negocio de astroturismo en
Chile. El objetivo de diseño es una experiencia **cinematográfica**: cada
sección se revela al hacer scroll como si fueran escenas de una película,
sobre un fondo de campo de estrellas animado en `<canvas>` que reacciona al
scroll y "salta" (efecto warp) al cruzar entre secciones.

Stack: **Astro 4** + **Tailwind CSS v4** (config CSS-first, no hay
`tailwind.config.js`) + **GSAP/ScrollTrigger** para animaciones de scroll +
**Lenis** para scroll suave. Sin framework de UI (React/Vue) — todo es Astro
+ `<script>` vanilla, a propósito, para mantener el sitio liviano y rápido.

Desde la sesión 2, el proyecto suma backend separado para hosting tradicional:
**PHP puro + MySQL** con panel admin y API JSON. El frontend Astro sigue siendo
estático y puede funcionar con datos fallback o consumir `/backend/api/content.php`.

## Arquitectura (dónde está cada cosa)

- `src/data/consts.ts` — nombre del sitio, contacto, items de navegación.
- `src/data/tours.ts` — próximos tours, tours realizados, cifras clave, planes
  de tarifas. **Este es el archivo que más se edita** para actualizar
  contenido sin tocar componentes.
- `src/components/sections/*.astro` — una sección = un archivo = un `<section
  id="...">`. El orden de las secciones se define en `src/pages/index.astro`.
- `src/components/seo/SEO.astro` — meta tags + JSON-LD (schema.org). Editar
  aquí si cambian datos de la empresa (dirección, teléfono, redes).
- `src/scripts/starfield.js` — clase `Starfield`: dibuja y anima el canvas de
  estrellas. Expone `warp(intensity)` para el efecto de salto entre escenas.
- `src/scripts/scrollAnimations.js` — "director de cámara": inicializa Lenis,
  conecta GSAP ScrollTrigger, revela elementos `[data-reveal]`, marca el link
  de nav activo y dispara `starfield.warp()` al cruzar cada `<section>`.
- `src/styles/global.css` — tokens de diseño Tailwind v4 dentro de `@theme`
  (colores, tipografías). Cambiar la paleta o fuentes se hace **solo aquí**.
- `backend/` — backend PHP separado para cPanel: `api/`, `admin/`, `includes/`
  y `config/database.php`.
- `database/schema.sql` y `database/seed.sql` — estructura MySQL y datos demo.
- `TODO.md` — pendientes operativos y mejoras posteriores.

## Convenciones del proyecto

- Todo el copy está en español (es-CL), tono cercano pero profesional.
- Mantener el proyecto separado en componentes individuales. Al agregar una
  sección, bloque visual o funcionalidad nueva, crear un archivo/componente
  propio en vez de agrandar archivos existentes sin necesidad.
- En frontend, preferir `src/components/sections/` para secciones completas y
  `src/components/ui/` para piezas reutilizables. `src/pages/index.astro` solo
  debe ensamblar el orden de las secciones.
- En backend, mantener lógica común en `backend/includes/`, endpoints públicos
  en `backend/api/` y pantallas del panel en `backend/admin/`. Si una pantalla
  crece demasiado, extraer parciales reutilizables antes de seguir agregando
  markup repetido.
- Cualquier elemento que deba "revelarse" al hacer scroll lleva
  `data-reveal` (y opcionalmente `data-reveal-delay="0.1"` para stagger).
- Los colores nunca se hardcodean en componentes: se usan las utilidades de
  Tailwind generadas desde `@theme` en `global.css` (`bg-space-950`,
  `text-nova-400`, `text-mist-400`, etc).
- Los datos de fallback de tours/tarifas viven en `src/data/tours.ts`. En
  producción, el frontend intenta cargar datos desde `/backend/api/content.php`.
- El formulario de contacto (`Contacto.astro`) envía a `/backend/api/contact.php`
  cuando el backend está instalado. Si la API no existe, el frontend conserva el
  fallback visual pero el envío no funcionará.

## Cómo correr el proyecto

```bash
npm install
npm run dev
```

## Cómo probar backend en hosting local/cPanel

- Importar `database/schema.sql` y `database/seed.sql` en MySQL.
- Editar `backend/config/database.php`.
- Servir `backend/` con PHP.
- Revisar `/backend/api/content.php`.
- Entrar a `/backend/admin/login.php`.

## Punto actual para retomar

- Proyecto local listo.
- `npm install` ejecutado.
- `npm run build` validado con 0 errores, 0 warnings y 0 hints.
- PHP lint validado en todos los archivos de `backend/**/*.php`.
- Hash del admin seed validado.
- Próximo paso real: crear base MySQL en cPanel, importar SQL, configurar
  `backend/config/database.php`, subir `dist/` y `backend/`, probar API/admin.
- Admin seed: `admin@cieloaustral.cl` / `CambiarEstaClave123!`. Cambiar antes
  de publicar.

## Recordatorio para próxima sesión

- No hace falta rediseñar ni reinstalar desde cero.
- Empezar por cPanel: MySQL Databases, phpMyAdmin, credenciales en
  `backend/config/database.php` y subida de archivos.
- Subir `dist/` al sitio público y `backend/` manteniendo la ruta `/backend/`,
  porque el frontend llama a `/backend/api/content.php` y `/backend/api/contact.php`.
- Si el hosting cambia la ubicación del backend, ajustar `API_BASE` en
  `src/scripts/dynamicContent.js` antes de compilar.

## Backlog / próximos pasos sugeridos

- [ ] Reemplazar imágenes placeholder de "Tours realizados" por fotos reales
      (ver README, sección "Reemplazar imágenes por fotos reales").
- [ ] Implementar subida de imágenes desde el panel admin. Por ahora el panel
      guarda la ruta pública de la imagen.
- [ ] Agregar envío de email del formulario además del guardado en MySQL.
- [ ] Agregar edición de cifras clave y servicios desde el panel admin.
- [ ] Agregar cambio de contraseña del admin desde el panel.
- [ ] Cargar `og-cover.jpg` real en `/public` (1200×630px) para que el
      preview de redes sociales no use el placeholder.
- [ ] Revisar y ajustar textos de `src/data/tours.ts` con datos reales del
      negocio (precios, fechas, cupos).
- [ ] Configurar dominio real en `astro.config.mjs` (`SITE_URL`) y en
      `src/data/consts.ts` (`SITE.url`) antes de desplegar a producción.
- [ ] En cPanel, crear base de datos MySQL, usuario y cargar SQL.
- [ ] Subir `dist/` a `public_html/` y `backend/` al hosting.
- [ ] Probar `/backend/api/content.php`, `/backend/admin/login.php` y formulario.

## Notas de decisiones de diseño

- Tailwind v4 con config CSS-first (`@theme` en `global.css`) en vez de
  `tailwind.config.js`: menos archivos, y los tokens de color quedan al lado
  de donde se usan.
- Lenis + GSAP ScrollTrigger en vez de CSS `scroll-timeline` nativo: mejor
  soporte cross-browser (Safari/iOS) y control fino del efecto warp.
- Sin imágenes reales de fotogramas (el enfoque original de Max con video
  cortado en frames): se optó por generar el "viaje espacial" de forma
  procedural en canvas, así no depende de assets pesados y es 100% editable
  por código.
