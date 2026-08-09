// ============================================================================
// consts.ts — Configuración central del sitio
// Edita este archivo para cambiar nombre, textos globales, contacto y redes.
// La mayoría de los textos de cada sección viven en el propio componente
// (src/components/sections/*.astro) para que sea fácil encontrarlos y editarlos.
// ============================================================================

export const SITE = {
  name: 'Cielo Austral',
  tagline: 'Expediciones astronómicas bajo los cielos de Atacama',
  description:
    'Cielo Austral ofrece tours guiados de observación astronómica, experiencias privadas, programas educativos y talleres de astrofotografía en San Pedro de Atacama.',
  locale: 'es-CL',
  url: 'https://www.cieloaustral.cl',
  themeColor: '#05060A',
};

export const CONTACT = {
  email: 'reservas@cieloaustral.cl',
  phone: '+56 9 8421 6735',
  whatsapp: '56984216735', // solo números, se usa en enlaces wa.me
  address: 'Caracoles 451, San Pedro de Atacama, Región de Antofagasta, Chile',
  instagram: 'https://instagram.com/cieloaustral.expediciones',
  facebook: 'https://facebook.com/cieloaustral.expediciones',
};

export const NAV_ITEMS = [
  { label: 'Inicio', href: '#inicio' },
  { label: 'Quiénes somos', href: '#quienes-somos' },
  { label: 'Qué hacemos', href: '#que-hacemos' },
  { label: 'Próximos tours', href: '#proximos-tours' },
  { label: 'Tours realizados', href: '#tours-realizados' },
  { label: 'Tarifas', href: '#tarifas' },
  { label: 'Contacto', href: '#contacto' },
];
