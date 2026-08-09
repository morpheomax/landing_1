// ============================================================================
// tours.ts — Próximos tours y tours realizados
// Agrega, quita o edita objetos de estos arreglos para actualizar el sitio.
// "cupos" y "cuposTotales" alimentan la barra de disponibilidad.
// ============================================================================

export type ProximoTour = {
  id: string;
  nombre: string;
  fecha: string; // texto libre, ej: "14 de septiembre 2026"
  lugar: string;
  coordenadas: string; // estética "coordenadas" tipo carta estelar
  cuposDisponibles: number;
  cuposTotales: number;
  precioDesde: string;
  destacado?: boolean;
};

export const proximosTours: ProximoTour[] = [
  {
    id: 'luna-nueva-valle-muerte',
    nombre: 'Luna Nueva en el Valle de la Muerte',
    fecha: '12 de septiembre, 2026',
    lugar: 'Valle de la Muerte, San Pedro de Atacama',
    coordenadas: '22.9° S · 68.2° O',
    cuposDisponibles: 5,
    cuposTotales: 18,
    precioDesde: '$49.000 CLP',
    destacado: true,
  },
  {
    id: 'via-lactea-toconao',
    nombre: 'Vía Láctea desde Toconao',
    fecha: '26 de septiembre, 2026',
    lugar: 'Toconao, oasis del Salar de Atacama',
    coordenadas: '23.1° S · 68.0° O',
    cuposDisponibles: 11,
    cuposTotales: 22,
    precioDesde: '$42.000 CLP',
  },
  {
    id: 'astrofotografia-avanzada',
    nombre: 'Taller de Astrofotografía Avanzada',
    fecha: '9 de octubre, 2026',
    lugar: 'Base Astronómica Cielo Austral',
    coordenadas: '22.8° S · 68.3° O',
    cuposDisponibles: 4,
    cuposTotales: 10,
    precioDesde: '$76.000 CLP',
  },
  {
    id: 'familias-bajo-saturno',
    nombre: 'Familias Bajo Saturno',
    fecha: '24 de octubre, 2026',
    lugar: 'Ayllu de Coyo, San Pedro de Atacama',
    coordenadas: '23.5° S · 68.3° O',
    cuposDisponibles: 16,
    cuposTotales: 26,
    precioDesde: '$39.000 CLP',
  },
];

export type TourRealizado = {
  id: string;
  nombre: string;
  fecha: string;
  lugar: string;
  participantes: number;
  resumen: string;
};

export const toursRealizados: TourRealizado[] = [
  {
    id: 'geminidas-atacama-2025',
    nombre: 'Geminidas sobre Atacama',
    fecha: 'Diciembre 2025',
    lugar: 'Valle de la Muerte',
    participantes: 28,
    resumen:
      'Noche de meteoros, lectura del cielo a simple vista y fotografía grupal con exposición larga.',
  },
  {
    id: 'saturno-oposicion-2025',
    nombre: 'Saturno en Oposición',
    fecha: 'Septiembre 2025',
    lugar: 'Base Astronómica Cielo Austral',
    participantes: 20,
    resumen:
      'Observación de anillos, lunas principales y explicación guiada con telescopio Dobson de 12 pulgadas.',
  },
  {
    id: 'colegio-licancabur-2025',
    nombre: 'Programa Educativo Licancabur',
    fecha: 'Agosto 2025',
    lugar: 'San Pedro de Atacama',
    participantes: 46,
    resumen:
      'Charla de astronomía para estudiantes, reconocimiento de constelaciones australes y observación lunar.',
  },
  {
    id: 'via-lactea-corporativo-2025',
    nombre: 'Experiencia Corporativa Vía Láctea',
    fecha: 'Mayo 2025',
    lugar: 'Toconao',
    participantes: 32,
    resumen:
      'Evento privado para equipo corporativo con relato astronómico, cena ligera y sesión fotográfica nocturna.',
  },
];

export const cifrasClave = [
  { valor: '180+', etiqueta: 'Noches guiadas' },
  { valor: '4.800+', etiqueta: 'Viajeros recibidos' },
  { valor: '7', etiqueta: 'Años explorando Atacama' },
  { valor: '21,8', etiqueta: 'Cielo promedio SQM' },
];

export type PlanTarifa = {
  id: string;
  nombre: string;
  precio: string;
  unidad: string;
  descripcion: string;
  incluye: string[];
  destacado?: boolean;
};

export const planesTarifas: PlanTarifa[] = [
  {
    id: 'observacion-grupal',
    nombre: 'Observación Grupal',
    precio: '$42.000',
    unidad: 'por persona',
    descripcion: 'Ideal para primera experiencia bajo el cielo del desierto.',
    incluye: [
      'Traslado desde punto de encuentro',
      'Telescopios profesionales compartidos',
      'Guía astronómico especializado',
      'Bebida caliente incluida',
      'Duración: 2,5 horas',
    ],
  },
  {
    id: 'experiencia-privada',
    nombre: 'Experiencia Privada',
    precio: '$145.000',
    unidad: 'grupo hasta 6 personas',
    descripcion: 'Sesión exclusiva con foco en tus intereses astronómicos.',
    incluye: [
      'Todo lo del plan Observación Grupal',
      'Telescopio dedicado para tu grupo',
      'Ruta y horario personalizados',
      'Sesión de fotografía guiada',
      'Duración: 3,5 horas',
    ],
    destacado: true,
  },
  {
    id: 'astrofotografia-pro',
    nombre: 'Astrofotografía Pro',
    precio: '$76.000',
    unidad: 'por persona',
    descripcion: 'Para fotógrafos que buscan capturar cielo profundo.',
    incluye: [
      'Equipo de astrofotografía disponible',
      'Asesoría técnica personalizada',
      'Procesamiento básico de imágenes',
      'Grupo reducido (máx. 8 personas)',
      'Duración: 4 horas',
    ],
  },
];
