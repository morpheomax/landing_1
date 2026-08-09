# PROGRESS.md

Bitácora append-only de sesiones de trabajo en el proyecto. Agregar una
entrada nueva al final de cada sesión, nunca editar entradas anteriores.

---

## Convención de componentes solicitada por Max (OpenCode)

**Fecha:** 2026-08-08

Max pidió recordar que todo debe mantenerse separado en componentes
individuales para facilitar mantenimiento, actualización e incorporación de
nuevas piezas.

**Regla registrada:**
- Nuevas secciones públicas deben ir como archivos propios en
  `src/components/sections/`.
- Piezas reutilizables deben ir en `src/components/ui/`.
- `src/pages/index.astro` debe limitarse a ensamblar secciones.
- Nuevos endpoints deben ir en `backend/api/`.
- Nuevas pantallas del admin deben ir en `backend/admin/`.
- Funciones PHP compartidas deben ir en `backend/includes/`.
- Evitar archivos monolíticos; extraer componentes/parciales cuando una pieza
  crezca o se repita.

---

## Recordatorio solicitado por Max (OpenCode)

**Fecha:** 2026-08-08

Max pidió dejar explícitamente registrado dónde queda el proyecto para poder
retomarlo después.

**Resumen para retomar:**
- El proyecto está listo localmente.
- No falta instalar npm para ejecutar; ya se ejecutó `npm install`.
- El build está validado y `dist/` existe para subir al hosting.
- Falta trabajar en cPanel: crear base MySQL, usuario, importar SQL, configurar
  `backend/config/database.php`, subir `dist/` y `backend/`.
- El backend debe quedar accesible como `/backend/` para que el frontend pueda
  consumir `/backend/api/content.php` y enviar a `/backend/api/contact.php`.
- Admin inicial: `admin@cieloaustral.cl` / `CambiarEstaClave123!`.
- Cambiar contraseña antes de publicar.

**Archivos clave:**
- `README.md`: pasos para Max.
- `TODO.md`: pendientes operativos.
- `AGENTS.md`: memoria para OpenCode.
- `database/schema.sql`: estructura MySQL.
- `database/seed.sql`: datos iniciales.
- `backend/config/database.php`: configurar credenciales reales.

---

## Cierre de preparación para cPanel (OpenCode)

**Fecha:** 2026-08-08

**Estado al cerrar:**
- Proyecto local listo para preparar despliegue.
- Dependencias instaladas con `npm install`.
- Build validado con `npm run build`: 0 errores, 0 warnings, 0 hints.
- Backend PHP validado con `php -l` en todos los archivos.
- Hash del usuario admin seed validado.
- Documentación actualizada en `README.md`, `TODO.md`, `AGENTS.md` y este archivo.

**Qué falta hacer en el hosting:**
- Crear base de datos y usuario MySQL en cPanel.
- Importar `database/schema.sql` y luego `database/seed.sql` desde phpMyAdmin.
- Editar `backend/config/database.php` con credenciales reales.
- Subir `dist/` a `public_html/`.
- Subir `backend/` para que quede accesible como `/backend/`.
- Probar `/backend/api/content.php`.
- Entrar a `/backend/admin/login.php`.
- Probar formulario público y revisar mensajes en `/backend/admin/messages.php`.
- Cambiar contraseña del admin inicial antes de publicar.

**Credenciales seed:**
- Email: `admin@cieloaustral.cl`.
- Password: `CambiarEstaClave123!`.

---

## Sesión 2 — Backend cPanel + MySQL y admin inicial (OpenCode)

**Fecha:** 2026-08-08

**Contexto:** Max decidió que el sitio será ficticio/reutilizable, pero con
estructura completa para futuros sitios reales. Debe publicarse en cPanel
tradicional con MySQL/phpMyAdmin, separando frontend y backend.

**Qué se hizo:**
- Se actualizaron datos ficticios coherentes para Cielo Austral en Atacama.
- Se creó `database/schema.sql` con tablas para ajustes, contacto, tours,
  tarifas, FAQs, mensajes y usuarios admin.
- Se creó `database/seed.sql` con contenido demo y admin inicial.
- Se creó backend PHP puro separado en `backend/` con PDO, sesiones, login,
  CSRF y helpers.
- Se creó API pública `backend/api/content.php` para entregar contenido JSON.
- Se creó API `backend/api/contact.php` para guardar mensajes del formulario.
- Se creó panel admin mínimo: dashboard, ajustes, próximos tours, tours
  realizados, tarifas, FAQs y mensajes.
- Se adaptó el frontend Astro con `src/scripts/dynamicContent.js` para consumir
  contenido dinámico si la API existe, manteniendo fallback estático si no.
- Se agregó `TODO.md` con pendientes operativos y mejoras.

**Decisión técnica:**
- Frontend Astro estático a `public_html/`.
- Backend PHP separado (`backend/`) para cPanel.
- MySQL gestionado por phpMyAdmin.
- Comunicación por JSON, sin Node.js en producción.

**Pendientes:**
- Cambiar clave del admin inicial al instalar.
- Configurar credenciales reales en `backend/config/database.php`.
- Implementar subida de imágenes desde el panel si se quiere automatizar.
- Agregar edición de cifras clave y servicios desde admin.
- Agregar envío de email además del guardado de mensajes.
- Probar flujo completo en cPanel real.

---

## Sesión 1 — Andamiaje inicial (Claude)

**Fecha:** 2026-08-08

**Contexto:** Primera versión del proyecto, creada a partir del brief de Max:
landing de una página para negocio de astroturismo, experiencia inmersiva
tipo "película" donde el scroll revela escenas, sobre Astro + Tailwind, con
SEO y GEO.

**Qué se hizo:**
- Andamiaje completo del proyecto Astro + Tailwind v4 + GSAP + Lenis.
- Sistema de campo de estrellas en canvas (`starfield.js`) con 3 capas de
  paralaje y efecto "warp" al cruzar secciones.
- Orquestación de scroll cinematográfico (`scrollAnimations.js`): Lenis +
  ScrollTrigger, revelado de contenido, nav activo, barra de progreso.
- 7 secciones: Inicio, Quiénes somos, Qué hacemos, Próximos tours, Tours
  realizados, Tarifas, Contacto (con FAQ para GEO).
- SEO: meta tags, Open Graph, Twitter Card, JSON-LD (`TravelAgency`).
- GEO: `/public/llms.txt`, contenido semántico claro, FAQ estructurada.
- Contenido de ejemplo (placeholder) en `src/data/tours.ts` — pendiente de
  reemplazar con datos reales del negocio.
- Documentación: `README.md`, `AGENTS.md`, este `PROGRESS.md`.

**Pendiente para la próxima sesión:**
- Validar `npm install && npm run dev` en el equipo de Max (no se pudo
  probar en el entorno donde se generó el proyecto, sin acceso a red).
- Revisar en pantalla real el timing del efecto warp entre secciones y
  ajustar `warpIntensity` / duración si se siente muy sutil o muy brusco.
- Reemplazar textos placeholder y precios con datos reales del negocio.
- Definir si se agregan fotos/video reales o se mantiene el enfoque 100%
  procedural (canvas) para las escenas de transición.

---
