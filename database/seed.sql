INSERT INTO admin_users (name, email, password_hash) VALUES
('Administrador Cielo Austral', 'admin@cieloaustral.cl', '$2y$12$x3rEm6gys..sqXXZpK7dVOF.oaqklEKV0trNY9VATd39HTytnCN7K');

INSERT INTO site_settings (id, name, tagline, description, url, theme_color, hero_eyebrow, hero_title, hero_highlight, hero_description) VALUES
(1, 'Cielo Austral', 'Expediciones astronómicas bajo los cielos de Atacama', 'Cielo Austral ofrece tours guiados de observación astronómica, experiencias privadas, programas educativos y talleres de astrofotografía en San Pedro de Atacama.', 'https://www.cieloaustral.cl', '#05060A', '22.9° S · 68.2° O — San Pedro de Atacama, Chile', 'Una noche fuera', 'del tiempo terrestre', 'Expediciones astronómicas bajo los cielos de Atacama. Tours guiados, experiencias privadas y talleres de astrofotografía diseñados para mirar Atacama como una escena abierta del universo.');

INSERT INTO contact_settings (id, email, phone, whatsapp, address, instagram, facebook) VALUES
(1, 'reservas@cieloaustral.cl', '+56 9 8421 6735', '56984216735', 'Caracoles 451, San Pedro de Atacama, Región de Antofagasta, Chile', 'https://instagram.com/cieloaustral.expediciones', 'https://facebook.com/cieloaustral.expediciones');

INSERT INTO stats (value, label, sort_order) VALUES
('180+', 'Noches guiadas', 1),
('4.800+', 'Viajeros recibidos', 2),
('7', 'Años explorando Atacama', 3),
('21,8', 'Cielo promedio SQM', 4);

INSERT INTO services (code, title, description, sort_order) VALUES
('OBS·01', 'Observación astronómica guiada', 'Sesiones nocturnas con telescopios profesionales para observar planetas, cúmulos estelares, nebulosas y galaxias, explicadas por guías especializados.', 1),
('FOTO·02', 'Astrofotografía', 'Expediciones enfocadas en capturar la Vía Láctea y cielo profundo, con asesoría técnica de cámara, trípode y postproducción básica.', 2),
('EDU·03', 'Programas educativos', 'Charlas y jornadas de astronomía para colegios, universidades y grupos corporativos, adaptadas al nivel del público.', 3),
('EXP·04', 'Experiencias personalizadas', 'Salidas privadas para parejas, familias o grupos reducidos, con ruta, horario y foco temático diseñados a medida.', 4);

INSERT INTO upcoming_tours (slug, name, tour_date, location, coordinates, available_spots, total_spots, price_from, is_featured, sort_order) VALUES
('luna-nueva-valle-muerte', 'Luna Nueva en el Valle de la Muerte', '12 de septiembre, 2026', 'Valle de la Muerte, San Pedro de Atacama', '22.9° S · 68.2° O', 5, 18, '$49.000 CLP', 1, 1),
('via-lactea-toconao', 'Vía Láctea desde Toconao', '26 de septiembre, 2026', 'Toconao, oasis del Salar de Atacama', '23.1° S · 68.0° O', 11, 22, '$42.000 CLP', 0, 2),
('astrofotografia-avanzada', 'Taller de Astrofotografía Avanzada', '9 de octubre, 2026', 'Base Astronómica Cielo Austral', '22.8° S · 68.3° O', 4, 10, '$76.000 CLP', 0, 3),
('familias-bajo-saturno', 'Familias Bajo Saturno', '24 de octubre, 2026', 'Ayllu de Coyo, San Pedro de Atacama', '23.5° S · 68.3° O', 16, 26, '$39.000 CLP', 0, 4);

INSERT INTO completed_tours (slug, name, tour_date, location, participants, summary, image_path, sort_order) VALUES
('geminidas-atacama-2025', 'Geminidas sobre Atacama', 'Diciembre 2025', 'Valle de la Muerte', 28, 'Noche de meteoros, lectura del cielo a simple vista y fotografía grupal con exposición larga.', '/uploads/tours/geminidas-atacama-2025.jpg', 1),
('saturno-oposicion-2025', 'Saturno en Oposición', 'Septiembre 2025', 'Base Astronómica Cielo Austral', 20, 'Observación de anillos, lunas principales y explicación guiada con telescopio Dobson de 12 pulgadas.', '/uploads/tours/saturno-oposicion-2025.jpg', 2),
('colegio-licancabur-2025', 'Programa Educativo Licancabur', 'Agosto 2025', 'San Pedro de Atacama', 46, 'Charla de astronomía para estudiantes, reconocimiento de constelaciones australes y observación lunar.', '/uploads/tours/colegio-licancabur-2025.jpg', 3),
('via-lactea-corporativo-2025', 'Experiencia Corporativa Vía Láctea', 'Mayo 2025', 'Toconao', 32, 'Evento privado para equipo corporativo con relato astronómico, cena ligera y sesión fotográfica nocturna.', '/uploads/tours/via-lactea-corporativo-2025.jpg', 4);

INSERT INTO pricing_plans (id, slug, name, price, unit, description, is_featured, sort_order) VALUES
(1, 'observacion-grupal', 'Observación Grupal', '$42.000', 'por persona', 'Ideal para primera experiencia bajo el cielo del desierto.', 0, 1),
(2, 'experiencia-privada', 'Experiencia Privada', '$145.000', 'grupo hasta 6 personas', 'Sesión exclusiva con foco en tus intereses astronómicos.', 1, 2),
(3, 'astrofotografia-pro', 'Astrofotografía Pro', '$76.000', 'por persona', 'Para fotógrafos que buscan capturar cielo profundo.', 0, 3);

INSERT INTO pricing_features (pricing_plan_id, feature, sort_order) VALUES
(1, 'Traslado desde punto de encuentro', 1),
(1, 'Telescopios profesionales compartidos', 2),
(1, 'Guía astronómico especializado', 3),
(1, 'Bebida caliente incluida', 4),
(1, 'Duración: 2,5 horas', 5),
(2, 'Todo lo del plan Observación Grupal', 1),
(2, 'Telescopio dedicado para tu grupo', 2),
(2, 'Ruta y horario personalizados', 3),
(2, 'Sesión de fotografía guiada', 4),
(2, 'Duración: 3,5 horas', 5),
(3, 'Equipo de astrofotografía disponible', 1),
(3, 'Asesoría técnica personalizada', 2),
(3, 'Procesamiento básico de imágenes', 3),
(3, 'Grupo reducido (máx. 8 personas)', 4),
(3, 'Duración: 4 horas', 5);

INSERT INTO faqs (question, answer, sort_order) VALUES
('¿Cuál es la mejor época para observar el cielo en Atacama?', 'Atacama tiene cielos despejados durante gran parte del año. Para cielo profundo recomendamos noches cercanas a luna nueva y, entre abril y octubre, noches más largas y frías.', 1),
('¿Necesito experiencia previa para hacer un tour de astroturismo?', 'No. Los tours de observación grupal están diseñados para cualquier persona, sin conocimientos previos de astronomía.', 2),
('¿Qué debo llevar a un tour nocturno?', 'Ropa abrigada por capas, calzado cerrado y agua. Si quieres practicar astrofotografía, puedes llevar cámara con controles manuales y trípode.', 3);
