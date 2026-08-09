const API_BASE = window.CIELO_API_BASE || '/backend/api';

const escapeHTML = (value = '') =>
  String(value)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');

const get = (object, path) =>
  path.split('.').reduce((current, key) => current?.[key], object);

const setTextContent = (data) => {
  document.querySelectorAll('[data-content]').forEach((element) => {
    const value = get(data, element.dataset.content);
    if (value !== undefined && value !== null && value !== '') {
      element.textContent = value;
    }
  });
};

const renderStats = (stats = []) => {
  const grid = document.getElementById('stats-grid');
  if (!grid || !stats.length) return;

  grid.innerHTML = stats
    .map(
      (stat) => `
        <div class="rounded-2xl glass-panel p-6">
          <p class="font-display text-3xl font-semibold text-nova-400 sm:text-4xl">${escapeHTML(stat.value)}</p>
          <p class="font-mono-label mt-2 text-[11px] text-mist-400">${escapeHTML(stat.label)}</p>
        </div>
      `
    )
    .join('');
};

const renderServices = (services = []) => {
  const grid = document.getElementById('services-grid');
  if (!grid || !services.length) return;

  grid.innerHTML = services
    .map(
      (service) => `
        <div class="constellation-line pl-6">
          <span class="font-mono-label text-xs text-nebula-400">${escapeHTML(service.code)}</span>
          <h3 class="font-display mt-2 text-xl font-semibold text-mist-100">${escapeHTML(service.title)}</h3>
          <p class="mt-3 text-sm text-mist-400">${escapeHTML(service.description)}</p>
        </div>
      `
    )
    .join('');
};

const renderUpcomingTours = (tours = [], contact = {}) => {
  const grid = document.getElementById('upcoming-tours-grid');
  if (!grid || !tours.length) return;

  grid.innerHTML = tours
    .map((tour) => {
      const total = Number(tour.total_spots || 0);
      const available = Number(tour.available_spots || 0);
      const used = total > 0 ? Math.round(((total - available) / total) * 100) : 0;
      const message = encodeURIComponent(`Hola, quiero reservar: ${tour.name} (${tour.tour_date})`);
      const url = `https://wa.me/${contact.whatsapp || ''}?text=${message}`;

      return `
        <article class="rounded-2xl p-6 glass-panel ${tour.is_featured == 1 ? 'ring-1 ring-nova-400/50' : ''}">
          <div class="flex items-start justify-between gap-4">
            <div>
              <p class="font-mono-label text-[11px] text-nebula-400">${escapeHTML(tour.coordinates)}</p>
              <h3 class="font-display mt-2 text-lg font-semibold text-mist-100">${escapeHTML(tour.name)}</h3>
            </div>
            ${tour.is_featured == 1 ? '<span class="whitespace-nowrap rounded-full bg-nova-400/15 px-3 py-1 text-[10px] font-semibold text-nova-400">Pocos cupos</span>' : ''}
          </div>
          <dl class="mt-4 space-y-1 text-sm text-mist-400">
            <div class="flex justify-between"><dt>Fecha</dt><dd class="text-mist-100">${escapeHTML(tour.tour_date)}</dd></div>
            <div class="flex justify-between"><dt>Lugar</dt><dd class="text-mist-100">${escapeHTML(tour.location)}</dd></div>
            <div class="flex justify-between"><dt>Desde</dt><dd class="text-nova-400">${escapeHTML(tour.price_from)}</dd></div>
          </dl>
          <div class="mt-4">
            <div class="h-1.5 w-full overflow-hidden rounded-full bg-space-700"><div class="h-full rounded-full bg-gradient-to-r from-nebula-500 to-teal-400" style="width:${used}%"></div></div>
            <p class="mt-1.5 text-[11px] text-mist-400">${available} de ${total} cupos disponibles</p>
          </div>
          <a href="${url}" class="mt-5 inline-block w-full rounded-full bg-mist-100/5 py-2.5 text-center text-sm font-semibold text-mist-100 transition-colors duration-300 hover:bg-nova-400 hover:text-space-950">Reservar cupo</a>
        </article>
      `;
    })
    .join('');
};

const renderCompletedTours = (tours = []) => {
  const grid = document.getElementById('completed-tours-grid');
  if (!grid || !tours.length) return;

  grid.innerHTML = tours
    .map((tour) => {
      const image = tour.image_path
        ? `<img src="${escapeHTML(tour.image_path)}" alt="${escapeHTML(tour.name)}" class="aspect-[4/5] w-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy">`
        : `<div class="flex aspect-[4/5] items-center justify-center bg-gradient-to-br from-space-800 via-nebula-500/20 to-space-950"><span class="text-mist-100/30">*</span></div>`;

      return `
        <article class="group overflow-hidden rounded-2xl glass-panel">
          ${image}
          <div class="p-5">
            <p class="font-mono-label text-[10px] text-nebula-400">${escapeHTML(tour.tour_date)} · ${escapeHTML(tour.participants)} participantes</p>
            <h3 class="font-display mt-2 text-base font-semibold text-mist-100">${escapeHTML(tour.name)}</h3>
            <p class="mt-2 text-xs text-mist-400">${escapeHTML(tour.summary)}</p>
          </div>
        </article>
      `;
    })
    .join('');
};

const renderPricing = (plans = [], contact = {}) => {
  const grid = document.getElementById('pricing-grid');
  if (!grid || !plans.length) return;

  grid.innerHTML = plans
    .map((plan) => {
      const message = encodeURIComponent(`Hola, me interesa el plan: ${plan.name}`);
      const features = (plan.features || [])
        .map(
          (feature) => `
            <li class="flex items-start gap-2 text-sm text-mist-100/90">
              <span class="mt-0.5 text-teal-400">+</span>${escapeHTML(feature)}
            </li>
          `
        )
        .join('');

      return `
        <div class="flex flex-col rounded-2xl p-7 glass-panel ${plan.is_featured == 1 ? 'ring-1 ring-nova-400/60 lg:-translate-y-3' : ''}">
          ${plan.is_featured == 1 ? '<span class="mb-4 inline-block w-fit rounded-full bg-nova-400/15 px-3 py-1 text-[10px] font-semibold text-nova-400">Más elegido</span>' : ''}
          <h3 class="font-display text-lg font-semibold text-mist-100">${escapeHTML(plan.name)}</h3>
          <p class="mt-3"><span class="font-display text-3xl font-semibold text-mist-100">${escapeHTML(plan.price)}</span><span class="ml-1 text-xs text-mist-400">${escapeHTML(plan.unit)}</span></p>
          <p class="mt-3 text-sm text-mist-400">${escapeHTML(plan.description)}</p>
          <ul class="mt-6 flex-1 space-y-3">${features}</ul>
          <a href="https://wa.me/${contact.whatsapp || ''}?text=${message}" class="mt-7 inline-block rounded-full py-2.5 text-center text-sm font-semibold transition-transform duration-300 hover:scale-105 ${plan.is_featured == 1 ? 'bg-nova-400 text-space-950' : 'border border-mist-100/20 text-mist-100'}">Consultar disponibilidad</a>
        </div>
      `;
    })
    .join('');
};

const renderFaqs = (faqs = []) => {
  const list = document.getElementById('faqs-list');
  if (!list || !faqs.length) return;

  list.innerHTML = faqs
    .map(
      (faq) => `
        <details class="group rounded-xl glass-panel p-4">
          <summary class="cursor-pointer list-none text-sm font-semibold text-mist-100 marker:content-none">${escapeHTML(faq.question)}</summary>
          <p class="mt-2 text-sm text-mist-400">${escapeHTML(faq.answer)}</p>
        </details>
      `
    )
    .join('');
};

const updateContactLinks = (contact = {}) => {
  const emailLink = document.querySelector('[data-contact-email]');
  const whatsappLink = document.querySelector('[data-contact-whatsapp]');

  if (emailLink && contact.email) emailLink.href = `mailto:${contact.email}`;
  if (whatsappLink && contact.whatsapp) whatsappLink.href = `https://wa.me/${contact.whatsapp}`;
};

const setupContactForm = () => {
  const form = document.getElementById('contact-form');
  const status = document.getElementById('contact-form-status');
  if (!form) return;

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (status) status.textContent = 'Enviando mensaje...';

    const payload = Object.fromEntries(new FormData(form).entries());

    try {
      const response = await fetch(`${API_BASE}/contact.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
      });
      const result = await response.json();
      if (!response.ok || !result.ok) throw new Error(result.message || 'No fue posible enviar el mensaje.');
      form.reset();
      if (status) status.textContent = result.message;
    } catch (error) {
      if (status) status.textContent = error.message || 'No fue posible enviar el mensaje.';
    }
  });
};

export async function initDynamicContent() {
  setupContactForm();

  try {
    const response = await fetch(`${API_BASE}/content.php`, { headers: { Accept: 'application/json' } });
    if (!response.ok) return;
    const data = await response.json();
    if (!data.ok) return;

    setTextContent(data);
    updateContactLinks(data.contact);
    renderStats(data.stats);
    renderServices(data.services);
    renderUpcomingTours(data.upcomingTours, data.contact);
    renderCompletedTours(data.completedTours);
    renderPricing(data.pricingPlans, data.contact);
    renderFaqs(data.faqs);
    window.dispatchEvent(new Event('resize'));
  } catch (error) {
    // La landing conserva su contenido estático si el backend no está instalado.
  }
}
