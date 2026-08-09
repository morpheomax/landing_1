# TODO.md — Pendientes Operativos

## Antes de publicar en cPanel

- Estado actual: proyecto local listo, dependencias instaladas, `npm run build` validado y backend PHP/MySQL creado.
- Crear base de datos y usuario MySQL desde cPanel.
- Importar `database/schema.sql` y luego `database/seed.sql` desde phpMyAdmin.
- Editar `backend/config/database.php` con las credenciales reales.
- Cambiar la contraseña del usuario admin inicial.
- Subir el build de Astro (`dist/`) a `public_html/`.
- Subir `backend/` como carpeta separada, idealmente fuera de `public_html` si el hosting lo permite. Si no, proteger accesos sensibles.
- Crear/verificar carpeta pública `public_html/uploads/tours/` con permisos de escritura si se automatiza la carga de imágenes.
- Verificar que `/backend/api/content.php` devuelva JSON.
- Verificar que `/backend/admin/login.php` permita entrar al panel.
- Probar formulario público y revisar el mensaje en `/backend/admin/messages.php`.

## Próxima sesión sugerida

- Abrir cPanel del hosting.
- Crear base MySQL y usuario.
- Importar SQL desde phpMyAdmin.
- Configurar `backend/config/database.php`.
- Subir `dist/` y `backend/`.
- Probar API, admin y formulario en producción.

## Mejoras pendientes

- Implementar subida de imágenes desde el panel admin con validación MIME, tamaño máximo y renombrado seguro.
- Agregar edición de cifras clave y servicios desde el panel admin.
- Agregar cambio de contraseña desde el panel.
- Agregar envío de email del formulario vía SMTP o `mail()` además del guardado en MySQL.
- Agregar paginación/búsqueda en mensajes si el volumen crece.
- Crear `og-cover.jpg` real en `public/`.
- Validar rutas definitivas cuando se conozca la estructura final del hosting.
