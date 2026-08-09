# Cielo Austral — Landing de Astroturismo

Landing de una página construida con **Astro 4 + Tailwind CSS v4 + GSAP +
Lenis**. El proyecto ahora incluye también un **backend PHP + MySQL separado**
para cPanel tradicional, con API JSON y panel de administración.

La landing puede funcionar con datos estáticos de fallback o cargar contenido
dinámico desde `/backend/api/content.php` cuando el backend esté instalado.

---

## Dónde quedamos

El proyecto quedó listo localmente para pasar a la etapa de hosting:

- `npm install` ya fue ejecutado.
- `npm run build` fue validado con 0 errores, 0 warnings y 0 hints.
- El frontend compilado queda en `dist/`.
- El backend PHP separado está en `backend/`.
- La configuración real de MySQL va en `backend/config/database.php`, que no se
  sube a GitHub por seguridad. Usar `backend/config/database.example.php` como
  plantilla.
- La base MySQL está definida en `database/schema.sql`.
- Los datos demo y el admin inicial están en `database/seed.sql`.
- El panel admin está en `/backend/admin/login.php`.
- La API pública de contenido está en `/backend/api/content.php`.
- La API del formulario está en `/backend/api/contact.php`.

Próximo paso real: entrar al cPanel del hosting, crear la base MySQL, importar
los SQL, configurar `backend/config/database.php`, subir `dist/` y `backend/`,
y probar API, admin y formulario.

Credenciales demo iniciales:

- Email: `admin@cieloaustral.cl`.
- Password: `CambiarEstaClave123!`.

Cambiar esta contraseña antes de publicar.

---

## 1. Requisitos

- **Node.js 18.20.8 o superior** (recomendado 20 LTS). Verifica con:
  ```bash
  node -v
  ```
- **VSCode** con la extensión oficial **Astro** (`astro-build.astro-vscode`)
  para autocompletado y resaltado de sintaxis en archivos `.astro`.
- **OpenCode** ya configurado en tu equipo (el proyecto trae `AGENTS.md` y
  `PROGRESS.md` siguiendo tu patrón habitual, así que OpenCode va a tener
  contexto completo apenas abras la carpeta).

---

## 2. Instalación

Descomprime el proyecto, abre la carpeta en VSCode y en la terminal integrada:

```bash
npm install
npm run dev
```

Esto instala Astro, Tailwind v4, GSAP y Lenis, y levanta el servidor de
desarrollo en `http://localhost:4321`.

Si algo falla en `npm install`, lo más probable es una versión de Node muy
antigua — actualiza Node e intenta de nuevo.

---

## 3. Estructura del proyecto

El proyecto debe mantenerse modular: cada sección, bloque visual o función
administrativa nueva debe vivir en su propio archivo cuando sea posible. Esto
facilita mantener, actualizar y reutilizar la estructura en futuros sitios.

```
cielo-austral/
├── AGENTS.md              ← contexto para OpenCode
├── PROGRESS.md             ← bitácora de sesiones (append-only)
├── TODO.md                 ← pendientes operativos
├── database/
│   ├── schema.sql          ← estructura MySQL
│   └── seed.sql            ← datos ficticios + admin inicial
├── backend/
│   ├── config/             ← credenciales MySQL
│   ├── api/                ← content.php y contact.php
│   ├── admin/              ← panel de administración
│   └── includes/           ← PDO, auth, CSRF, helpers
├── src/
│   ├── data/
│   │   ├── consts.ts        ← nombre del sitio, contacto, navegación
│   │   └── tours.ts          ← próximos tours, tours realizados, tarifas
│   ├── components/
│   │   ├── seo/SEO.astro     ← meta tags, Open Graph, JSON-LD
│   │   ├── starfield/         ← el <canvas> de fondo
│   │   ├── nav/Navbar.astro
│   │   ├── ui/ScrollProgress.astro
│   │   └── sections/          ← una sección = un archivo
│   │       ├── Hero.astro              (Inicio)
│   │       ├── QuienesSomos.astro
│   │       ├── QueHacemos.astro
│   │       ├── ProximosTours.astro
│   │       ├── ToursRealizados.astro
│   │       ├── Tarifas.astro
│   │       └── Contacto.astro
│   ├── scripts/
│   │   ├── starfield.js        ← animación del campo de estrellas
│   │   └── scrollAnimations.js ← Lenis + GSAP ScrollTrigger, efecto warp
│   ├── layouts/BaseLayout.astro
│   ├── styles/global.css       ← paleta de colores y tipografías (Tailwind v4)
│   └── pages/index.astro       ← ensambla las 7 secciones en orden
└── public/
    ├── robots.txt
    ├── llms.txt                ← ayuda a motores de IA a entender el sitio (GEO)
    └── favicon.svg
```

## 4. Backend PHP + MySQL

Arquitectura pensada para hosting cPanel tradicional:

- Frontend: Astro estático, compilado a `dist/` y publicado en `public_html/`.
- Backend: PHP puro separado en `backend/`.
- Base de datos: MySQL administrable desde phpMyAdmin.
- Comunicación: API JSON pública en `/backend/api/content.php`.
- Formulario: POST JSON a `/backend/api/contact.php`, guardando mensajes en MySQL.

### Instalación de base de datos

1. En cPanel, crea una base de datos MySQL.
2. Crea un usuario MySQL y asígnalo a la base con permisos completos.
3. En phpMyAdmin, importa `database/schema.sql`.
4. Luego importa `database/seed.sql`.
5. Copia `backend/config/database.example.php` como `backend/config/database.php`.
6. Edita `backend/config/database.php` con host, base, usuario y clave reales.

### Admin inicial

- URL local/producción: `/backend/admin/login.php`.
- Email seed: `admin@cieloaustral.cl`.
- Contraseña seed: `CambiarEstaClave123!`.
- La contraseña del seed debe cambiarse antes de publicar.

Para generar una clave nueva:

```bash
php -r "echo password_hash('NuevaClaveSegura123!', PASSWORD_DEFAULT), PHP_EOL;"
```

Luego reemplaza `password_hash` en la tabla `admin_users` desde phpMyAdmin.

### Publicación en cPanel

Estado actual: el proyecto ya tiene dependencias instaladas localmente, backend
creado, base SQL lista y `npm run build` validado correctamente.

Checklist para cuando tengas acceso al hosting:

1. En cPanel, crea una base de datos MySQL.
2. Crea un usuario MySQL y asígnalo a esa base con permisos completos.
3. En phpMyAdmin, importa primero `database/schema.sql`.
4. En phpMyAdmin, importa después `database/seed.sql`.
5. Copia `backend/config/database.example.php` como `backend/config/database.php`.
6. Edita `backend/config/database.php` con los datos reales del hosting.
7. Ejecuta localmente `npm run build` si quieres regenerar el frontend.
8. Sube el contenido de `dist/` a `public_html/`.
9. Sube la carpeta `backend/` al hosting. Para la estructura actual, debe quedar accesible como `/backend/` desde el dominio.
10. Crea o verifica la carpeta `public_html/uploads/tours/`.
11. Sube fotos a `public_html/uploads/tours/` cuando existan.
12. En el admin, usa rutas de imagen como `/uploads/tours/geminidas-atacama-2025.jpg`.
13. Entra a `/backend/admin/login.php`.
14. Ingresa con `admin@cieloaustral.cl` y `CambiarEstaClave123!`.
15. Cambia la contraseña del admin desde phpMyAdmin antes de publicar.
16. Prueba `/backend/api/content.php` y confirma que devuelve JSON.
17. Prueba el formulario público y revisa el mensaje en `/backend/admin/messages.php`.

Archivos que debes tener a mano para el hosting:

- `dist/` → frontend público.
- `backend/` → API y panel admin PHP.
- `database/schema.sql` → estructura MySQL.
- `database/seed.sql` → datos iniciales.
- `backend/config/database.php` → credenciales MySQL del hosting.

---

## 5. Cómo hacer los cambios más comunes

### Cambiar textos, tours, tarifas y datos de contacto

En desarrollo sin backend, edita:
- `src/data/consts.ts`.
- `src/data/tours.ts`.

En producción con backend, edita desde:
- `/backend/admin/settings.php`.
- `/backend/admin/tours.php`.
- `/backend/admin/completed-tours.php`.
- `/backend/admin/pricing.php`.
- `/backend/admin/faqs.php`.

### Agregar nuevas secciones o componentes

- Para una sección pública nueva, crea un archivo en `src/components/sections/`.
- Luego impórtalo y ubícalo en `src/pages/index.astro`.
- Para piezas reutilizables pequeñas, usa `src/components/ui/`.
- Para datos reutilizables, crea o extiende archivos en `src/data/`.
- Para nuevas APIs públicas, usa `backend/api/`.
- Para pantallas nuevas del panel, usa `backend/admin/`.
- Para funciones compartidas de PHP, usa `backend/includes/`.
- Evitar convertir `index.astro`, `BaseLayout.astro` o una pantalla admin en
  archivos gigantes; extraer componentes/parciales cuando crezcan.

### Cambiar colores y tipografías
Todo vive en `src/styles/global.css`, dentro del bloque `@theme`. Por ejemplo,
para cambiar el color dorado de los CTA:
```css
--color-nova-400: #f2c879; /* cambia este hex */
```
Tailwind genera automáticamente las clases `bg-nova-400`, `text-nova-400`,
etc. a partir de estas variables — no hace falta tocar nada más.

### Ajustar el efecto cinematográfico
- **Intensidad del "salto" entre secciones:** en
  `src/scripts/scrollAnimations.js`, busca `starfield?.warp(0.85)` — sube o
  baja ese número (0 a 1).
- **Velocidad del scroll suave:** en el mismo archivo, dentro de `new
  Lenis({...})`, ajusta `duration` (más alto = más lento/cinematográfico).
- **Cantidad/velocidad de estrellas:** en `src/scripts/starfield.js`, edita el
  arreglo `this.layers` (cantidad, velocidad y tamaño por capa de
  profundidad).

### Reemplazar imágenes por fotos reales
Con backend instalado, la forma recomendada en cPanel es:

1. Sube las fotos a `public_html/uploads/tours/`.
2. Entra al admin en `/backend/admin/completed-tours.php`.
3. En el campo imagen usa una ruta pública, por ejemplo `/uploads/tours/saturno-oposicion-2025.jpg`.

Si no hay imagen, el frontend mantiene un placeholder visual.

### Formulario de contacto

El formulario ya envía por `fetch()` a `/backend/api/contact.php` cuando el
backend está instalado. Los mensajes quedan guardados en `contact_messages` y
se revisan en `/backend/admin/messages.php`.

---

## 6. Despliegue

El proyecto es un sitio estático (`astro build` genera HTML/CSS/JS puro), así
que funciona en cualquier hosting estático:

- **Vercel / Netlify / Cloudflare Pages:** conecta el repo de Git, comando de
  build `npm run build`, carpeta de salida `dist/`. Detectan Astro
  automáticamente.
- **cPanel (como usas en otros proyectos tuyos):** corre `npm run build`
  localmente y sube el contenido de `dist/` por FTP/File Manager.

Antes de desplegar a producción:
1. Cambia `SITE_URL` en `astro.config.mjs` por tu dominio real.
2. Cambia `SITE.url` en `src/data/consts.ts` por el mismo dominio.
3. Agrega una imagen real `og-cover.jpg` (1200×630px) en `public/` para que
   el preview en redes sociales se vea bien.

---

## 7. SEO y GEO (motores de búsqueda tradicionales + IA)

- **SEO clásico:** `SEO.astro` genera meta tags, Open Graph, Twitter Card y
  datos estructurados JSON-LD tipo `TravelAgency`. El sitemap se genera solo
  gracias a `@astrojs/sitemap` (queda en `/sitemap-index.xml` tras el build).
- **GEO (motores generativos — ChatGPT, Perplexity, Gemini, Claude, etc):**
  - `public/llms.txt` describe el negocio en texto plano estructurado, que
    estos motores pueden leer directamente.
  - El FAQ en la sección de Contacto usa preguntas y respuestas concretas:
    este formato es el que mejor citan los motores de IA.
  - El JSON-LD ayuda tanto a Google como a asistentes de IA a extraer datos
    exactos (dirección, teléfono, nombre) sin ambigüedad.

Edita `public/llms.txt` cada vez que cambien los servicios o el enfoque del
negocio, igual que editarías la meta descripción de SEO.

---

## 8. Accesibilidad y rendimiento

- Las animaciones respetan `prefers-reduced-motion`: si el usuario lo activa
  en su sistema, el canvas deja de moverse y las transiciones se vuelven
  instantáneas.
- Foco de teclado visible en todos los elementos interactivos.
- El canvas de estrellas usa `devicePixelRatio` limitado a 2 para no penalizar
  el rendimiento en pantallas de alta densidad.

---

## 9. Próximos pasos sugeridos

Ver `TODO.md` y la sección "Backlog" en `AGENTS.md`.
