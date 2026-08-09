// ============================================================================
// scrollAnimations.js — El "director de cámara" del sitio
//
// Responsabilidades:
//  1. Inicializa Lenis para un scroll suave y cinematográfico.
//  2. Conecta Lenis con GSAP ScrollTrigger (para que las animaciones
//     que dependen del scroll usen la posición suavizada).
//  3. Revela cada elemento marcado con [data-reveal] al entrar en vista.
//  4. Marca el link de navegación activo según la sección visible.
//  5. Dispara el efecto "warp" del starfield cada vez que cruzas de
//     una sección <section> a otra (el "corte de escena" de la película).
//  6. Actualiza la barra de progreso de scroll.
//
// Se importa una sola vez desde BaseLayout.astro (client:only, ver el <script>
// al final del layout). Todo vive en un solo archivo para que sea fácil de
// seguir y modificar.
// ============================================================================

import Lenis from 'lenis';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { Starfield } from './starfield.js';

gsap.registerPlugin(ScrollTrigger);

export function initCinematicScroll() {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // ---------------------------------------------------------------------
  // 1. Starfield de fondo
  // ---------------------------------------------------------------------
  const canvas = document.getElementById('starfield-canvas');
  const starfield = canvas ? new Starfield(canvas) : null;

  // ---------------------------------------------------------------------
  // 2. Lenis (scroll suave) + puente con ScrollTrigger
  // ---------------------------------------------------------------------
  let lenis = null;
  if (!reducedMotion) {
    lenis = new Lenis({
      duration: 1.05,
      easing: (t) => 1 - Math.pow(1 - t, 3),
      smoothWheel: true,
    });

    lenis.on('scroll', ScrollTrigger.update);

    gsap.ticker.add((time) => {
      lenis.raf(time * 1000);
    });
    gsap.ticker.lagSmoothing(0);
  }

  // ---------------------------------------------------------------------
  // 3. Revelado de contenido al hacer scroll
  // ---------------------------------------------------------------------
  const revealItems = gsap.utils.toArray('[data-reveal]');
  revealItems.forEach((el) => {
    const delay = Number(el.dataset.revealDelay || 0);
    gsap.fromTo(
      el,
      { opacity: 0, y: 44 },
      {
        opacity: 1,
        y: 0,
        duration: 0.9,
        ease: 'power3.out',
        delay,
        scrollTrigger: {
          trigger: el,
          start: 'top 82%',
          toggleActions: 'play none none reverse',
        },
      }
    );
  });

  // ---------------------------------------------------------------------
  // 4. Nav activo + 5. Warp al cambiar de sección
  // ---------------------------------------------------------------------
  const sections = gsap.utils.toArray('main > section[id]');
  const navLinks = gsap.utils.toArray('[data-nav-link]');

  const setActiveLink = (id) => {
    navLinks.forEach((link) => {
      const isActive = link.getAttribute('href') === `#${id}`;
      link.classList.toggle('text-nova-400', isActive);
      link.classList.toggle('text-mist-100/60', !isActive);
    });
  };

  sections.forEach((section) => {
    ScrollTrigger.create({
      trigger: section,
      start: 'top 55%',
      end: 'bottom 55%',
      onEnter: () => {
        setActiveLink(section.id);
        starfield?.warp(0.85);
      },
      onEnterBack: () => {
        setActiveLink(section.id);
        starfield?.warp(0.6);
      },
    });
  });

  // ---------------------------------------------------------------------
  // 6. Barra de progreso de scroll
  // ---------------------------------------------------------------------
  const progressBar = document.getElementById('scroll-progress-bar');
  if (progressBar) {
    gsap.to(progressBar, {
      scaleX: 1,
      ease: 'none',
      scrollTrigger: {
        trigger: document.body,
        start: 'top top',
        end: 'bottom bottom',
        scrub: 0.2,
      },
    });
  }

  // ---------------------------------------------------------------------
  // Scroll suave para los enlaces del nav (usa Lenis si está activo)
  // ---------------------------------------------------------------------
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', (e) => {
      const targetId = anchor.getAttribute('href');
      const target = document.querySelector(targetId);
      if (!target) return;
      e.preventDefault();
      if (lenis) {
        lenis.scrollTo(target, { offset: -12 });
      } else {
        target.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth' });
      }
    });
  });

  // Recalcula ScrollTrigger cuando cambia el tamaño de la ventana o cargan fuentes
  window.addEventListener('load', () => ScrollTrigger.refresh());
}
