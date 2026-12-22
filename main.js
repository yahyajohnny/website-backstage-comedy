/* ============================================================
   BACKSTAGE COMEDY NIGHT – main.js
   ============================================================ */

'use strict';

// ── CONSTANTS ──
// Events kommen vom eigenen Server-Endpunkt – der vivenu-API-Key liegt nur noch serverseitig.
const API_URL = '/api-events.php';

let allEvents = [];

// ── PRELOADER ──
function initPreloader() {
  const preloader = document.getElementById('preloader');
  if (!preloader) return;

  // Nur beim ersten Besuch in dieser Session anzeigen
  const hasVisited = sessionStorage.getItem('bcn_visited');

  if (hasVisited) {
    preloader.style.display = 'none';
    return;
  }

  const logo = preloader.querySelector('.preloader-logo');
  setTimeout(() => logo && logo.classList.add('show'), 100);
  setTimeout(() => {
    preloader && preloader.classList.add('hide');
    setTimeout(() => {
      if (preloader) preloader.style.display = 'none';
    }, 900);
  }, 1400);

  sessionStorage.setItem('bcn_visited', '1');
}

// ── CUSTOM CURSOR ──
function initCursor() {
  const isTouch = window.matchMedia('(pointer: coarse)').matches;
  if (isTouch) return;

  const dot = document.createElement('div');
  dot.className = 'cursor-dot';
  const ring = document.createElement('div');
  ring.className = 'cursor-ring';
  document.body.append(dot, ring);

  let ringX = 0, ringY = 0;
  let mouseX = 0, mouseY = 0;

  document.addEventListener('mousemove', e => {
    mouseX = e.clientX;
    mouseY = e.clientY;
    dot.style.left = mouseX + 'px';
    dot.style.top = mouseY + 'px';
  });

  function animateRing() {
    ringX += (mouseX - ringX) * 0.12;
    ringY += (mouseY - ringY) * 0.12;
    ring.style.left = ringX + 'px';
    ring.style.top = ringY + 'px';
    requestAnimationFrame(animateRing);
  }
  animateRing();
}

// ── NAVIGATION ──
function initNavigation() {
  const nav = document.querySelector('.nav');
  if (!nav) return;

  // Scroll-Hintergrund
  const onScroll = () => {
    nav.classList.toggle('scrolled', window.scrollY > 60);
    updateActiveNavLink();
  };
  window.addEventListener('scroll', onScroll, { passive: true });

  // Hamburger / Mobile Overlay
  const hamburger = document.querySelector('.nav-hamburger');
  const overlay = document.querySelector('.nav-overlay');

  if (hamburger && overlay) {
    hamburger.addEventListener('click', () => {
      const isOpen = overlay.classList.toggle('open');
      hamburger.classList.toggle('open', isOpen);
      document.body.style.overflow = isOpen ? 'hidden' : '';
    });

    overlay.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        overlay.classList.remove('open');
        hamburger.classList.remove('open');
        document.body.style.overflow = '';
      });
    });
  }
}

// ── ACTIVE NAV LINK ──
function updateActiveNavLink() {
  const sections = document.querySelectorAll('section[id]');
  const navLinks = document.querySelectorAll('.nav-links a[href^="#"]');
  let current = '';

  sections.forEach(sec => {
    if (window.scrollY >= sec.offsetTop - 120) {
      current = sec.id;
    }
  });

  navLinks.forEach(link => {
    const href = link.getAttribute('href').slice(1);
    link.classList.toggle('active', href === current);
  });
}

// ── HERO ANIMATION (Split Text) ──
function initHeroAnimation() {
  const title = document.querySelector('.hero-title');
  if (!title) return;

  const lines = title.querySelectorAll('.hero-line');
  lines.forEach((line, lineIdx) => {
    const text = line.textContent;
    line.textContent = '';
    const words = text.split(' ');
    words.forEach((word, wordIdx) => {
      const wrapper = document.createElement('span');
      wrapper.className = 'word-wrapper';
      const inner = document.createElement('span');
      inner.className = 'word';
      inner.textContent = word + (wordIdx < words.length - 1 ? '\u00a0' : '');
      inner.style.animationDelay = `${(lineIdx * words.length + wordIdx) * 0.08 + 0.4}s`;
      wrapper.appendChild(inner);
      line.appendChild(wrapper);
    });
  });
}

// ── SCROLL REVEAL ──
function initScrollReveal() {
  if (!('IntersectionObserver' in window)) {
    document.querySelectorAll('.reveal').forEach(el => {
      el.classList.add('visible');
    });
    return;
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -60px 0px' });

  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
}

// ── COUNTER ANIMATION ──
function initCounters() {
  const counters = document.querySelectorAll('[data-counter]');
  if (!counters.length) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const el = entry.target;
      const num = parseInt(el.dataset.counter);
      const suffix = el.dataset.suffix || '';
      const duration = 1500;
      const start = performance.now();

      function update(now) {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.round(eased * num) + suffix;
        if (progress < 1) requestAnimationFrame(update);
      }

      requestAnimationFrame(update);
      observer.unobserve(el);
    });
  }, { threshold: 0.5 });

  counters.forEach(c => observer.observe(c));
}

// ── FAQ ACCORDION ──
function initFAQ() {
  document.querySelectorAll('.faq-question').forEach(btn => {
    btn.addEventListener('click', () => {
      const item = btn.closest('.faq-item');
      const isOpen = item.classList.contains('open');

      // Alle schließen
      document.querySelectorAll('.faq-item.open').forEach(i => {
        i.classList.remove('open');
        i.querySelector('.faq-answer').style.maxHeight = null;
      });

      // Aktuell öffnen
      if (!isOpen) {
        item.classList.add('open');
        const answer = item.querySelector('.faq-answer');
        answer.style.maxHeight = answer.scrollHeight + 'px';
      }
    });
  });
}

// ── PARALLAX HERO ──
function initParallax() {
  const heroContent = document.querySelector('.hero-content');
  if (!heroContent || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  window.addEventListener('scroll', () => {
    const scrolled = window.scrollY;
    if (scrolled < window.innerHeight) {
      heroContent.style.transform = `translateY(${scrolled * 0.25}px)`;
    }
  }, { passive: true });
}

// ── EVENTS VOM SERVER-ENDPUNKT ──
async function loadShows() {
  const grid = document.getElementById('showsGrid');
  const serverRendered = grid && grid.dataset.ssr === '1';

  // SSR-Countdown sofort starten (ohne auf API zu warten)
  initCountdownFromDom();

  if (grid && !serverRendered) showSkeletons(grid);

  try {
    const res = await fetch(API_URL);
    if (!res.ok) throw new Error(`API ${res.status}`);

    allEvents = await res.json();

    if (grid && !serverRendered) renderShowCards(grid, allEvents);
    initCountdown();

  } catch (err) {
    console.error('Event-Endpunkt Fehler:', err);
    if (grid && !serverRendered) renderShowsFallback(grid);
  }
}

// ── COUNTDOWN ZUR NÄCHSTEN SHOW ──
let countdownInterval = null;
let countdownTarget = null;

function initCountdownFromDom() {
  const el = document.getElementById('heroCountdown');
  if (!el || !el.dataset.start) return;
  if (countdownInterval) clearInterval(countdownInterval);
  tickCountdown();
  countdownInterval = setInterval(tickCountdown, 1000);
}

function initCountdown() {
  const el = document.getElementById('heroCountdown');
  if (!el) return;
  if (countdownInterval) clearInterval(countdownInterval);
  tickCountdown();
  countdownInterval = setInterval(tickCountdown, 1000);
}

function getCountdownEvent() {
  const now = new Date();
  if (allEvents.length) {
    return allEvents.find(e => {
      if (e.cancelled) return false;
      const end = e.end ? new Date(e.end) : new Date(new Date(e.start).getTime() + 3 * 60 * 60 * 1000);
      return end > now;
    }) || null;
  }

  // Fallback: SSR-Daten am Countdown-Element
  const el = document.getElementById('heroCountdown');
  if (!el || !el.dataset.start) return null;
  const end = el.dataset.end
    ? new Date(el.dataset.end)
    : new Date(new Date(el.dataset.start).getTime() + 3 * 60 * 60 * 1000);
  if (end <= now) return null;
  return {
    start: el.dataset.start,
    end: el.dataset.end || null,
    soldOut: el.dataset.soldout === '1',
    ticketUrl: el.dataset.ticketUrl || el.href,
    name: 'Backstage Comedy Night'
  };
}

function setCountdownEvent(event) {
  const el = document.getElementById('heroCountdown');
  const label = document.getElementById('countdownLabel');
  const cta = document.getElementById('countdownCta');
  if (!el || !label || !cta) return;
  countdownTarget = event;

  const dateStr = new Date(event.start).toLocaleDateString('de-DE', {
    weekday: 'long', day: '2-digit', month: 'long', year: 'numeric',
    timeZone: 'Europe/Berlin'
  });
  label.textContent = `Nächste Show am ${dateStr}`;

  if (event.soldOut) {
    cta.textContent = 'Ausverkauft – alle Termine ansehen →';
    el.href = '/termine/';
    el.removeAttribute('target');
    el.removeAttribute('rel');
  } else {
    cta.textContent = 'Tickets sichern →';
    el.href = event.ticketUrl;
    el.target = '_blank';
    el.rel = 'noopener noreferrer';
  }
}

function tickCountdown() {
  const el = document.getElementById('heroCountdown');
  if (!el) return;

  const event = getCountdownEvent();
  if (!event) {
    // Datum aus SSR weiter anzeigen, Timer ausblenden
    const timer = document.getElementById('countdownTimer');
    if (timer) timer.style.display = 'none';
    clearInterval(countdownInterval);
    countdownInterval = null;
    return;
  }

  if (event !== countdownTarget) setCountdownEvent(event);

  const now = new Date();
  const start = new Date(event.start);
  const label = document.getElementById('countdownLabel');
  const timer = document.getElementById('countdownTimer');

  if (start <= now) {
    el.classList.add('is-live');
    if (label) label.textContent = 'Die Show läuft gerade – bis gleich!';
    if (timer) timer.style.display = 'none';
    return;
  }

  el.classList.remove('is-live');
  if (timer) timer.style.display = '';

  let diff = Math.max(0, Math.floor((start - now) / 1000));
  const days = Math.floor(diff / 86400); diff %= 86400;
  const hours = Math.floor(diff / 3600); diff %= 3600;
  const mins = Math.floor(diff / 60);
  const secs = diff % 60;

  const cdDays = document.getElementById('cdDays');
  const cdHours = document.getElementById('cdHours');
  const cdMins = document.getElementById('cdMins');
  const cdSecs = document.getElementById('cdSecs');
  if (cdDays) cdDays.textContent = String(days);
  if (cdHours) cdHours.textContent = String(hours).padStart(2, '0');
  if (cdMins) cdMins.textContent = String(mins).padStart(2, '0');
  if (cdSecs) cdSecs.textContent = String(secs).padStart(2, '0');
}

// ── TICKET-KLICK TRACKING (eigenes Event, niemals als Kauf) ──
function initTicketClickTracking() {
  document.addEventListener('click', (e) => {
    const link = e.target.closest && e.target.closest('.js-ticket-cta, a[href*="shop.snapticket.de"]');
    if (!link) return;
    if (localStorage.getItem('bcn_cookie_consent') !== 'accepted') return;

    const eventId = link.dataset.eventId || '';
    const eventName = link.dataset.eventName || (link.textContent || '').trim().slice(0, 80);
    const eventDate = link.dataset.eventDate || '';
    const provider = link.dataset.ticketProvider || 'snapticket';
    const label = [eventName, eventDate, eventId, provider, location.pathname].filter(Boolean).join(' | ');

    if (window._paq) {
      window._paq.push(['trackEvent', 'Tickets', 'ticket_click', label]);
    }
    if (typeof window.gtag === 'function') {
      window.gtag('event', 'ticket_click', {
        event_category: 'tickets',
        event_label: label,
        ticket_provider: provider,
        event_id: eventId,
        event_date: eventDate,
        send_to: 'AW-18538304027'
      });
    }
  }, { capture: true });
}

function initMapLoader() {
  const btn = document.getElementById('loadMapBtn');
  const wrap = document.getElementById('mapWrap');
  if (!btn || !wrap) return;
  btn.addEventListener('click', () => {
    const iframe = document.createElement('iframe');
    iframe.src = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2663.6!2d11.524!3d48.145!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x479e75f2b8b3d2f9%3A0x1!2sReitknechtstra%C3%9Fe+6%2C+80639+M%C3%BCnchen!5e0!3m2!1sde!2sde!4v1!5m2!1sde!2sde';
    iframe.title = 'Backstage München – Reitknechtstr. 6, 80639 München';
    iframe.loading = 'lazy';
    iframe.referrerPolicy = 'no-referrer-when-downgrade';
    iframe.allowFullscreen = true;
    wrap.innerHTML = '';
    wrap.appendChild(iframe);
  });
}

function showSkeletons(grid) {
  grid.innerHTML = Array.from({ length: 3 }, () => `
    <div class="skeleton-card">
      <div class="skeleton skeleton-img"></div>
      <div class="skeleton-body">
        <div class="skeleton skeleton-line short"></div>
        <div class="skeleton skeleton-line medium"></div>
        <div class="skeleton skeleton-line full"></div>
      </div>
    </div>`).join('');
}

function renderShowCards(grid, events) {
  grid.setAttribute('aria-busy', 'false');
  if (!events.length) {
    renderShowsFallback(grid);
    return;
  }

  grid.innerHTML = events.map(e => buildShowCard(e)).join('');
  // Scroll-Reveal für neu gerenderte Karten aktivieren
  initScrollReveal();
}

function buildShowCard(event) {
  const start = new Date(event.start);
  const doors = new Date(event.doors);
  const now = new Date();
  const isToday = start.toDateString() === now.toDateString();

  let badge = '';
  if (event.soldOut) badge = `<span class="show-badge badge-soldout">Ausverkauft</span>`;
  else if (isToday) badge = `<span class="show-badge badge-today">Heute!</span>`;

  const imageHtml = event.image
    ? `<img src="${event.image}" alt="Backstage Comedy Night München – ${escHtml(formatFullDate(event.start))}" loading="lazy" width="2420" height="900" onerror="this.style.display='none'">`
    : `<div class="show-card-placeholder">🎭</div>`;

  return `
    <article class="show-card reveal">
      <div class="show-card-image">
        ${imageHtml}
        ${badge}
      </div>
      <div class="show-card-body">
        <div class="show-date">${formatShortDateFull(event.start)}</div>
        <div class="show-time">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          Einlass ${formatTime(doors)} Uhr · Show ${formatTime(start)} Uhr
        </div>
        <div class="show-name">${escHtml(event.name)}</div>
        <div class="show-location">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          Backstage München
        </div>
        <div class="show-footer">
          ${event.minPrice !== null ? `<div class="show-price">ab ${formatPrice(event.minPrice)} <span>€</span></div>` : '<div></div>'}
          ${event.soldOut
            ? `<span style="font-size:0.85rem;color:#ff4d4d;font-weight:600;">Ausverkauft</span>`
            : `<a href="${event.ticketUrl}" target="_blank" rel="noopener noreferrer" class="show-cta">Tickets sichern →</a>`
          }
        </div>
        <a href="/termine/${event.slug}/" class="event-detail-link">Alle Infos zur Show →</a>
      </div>
    </article>`;
}

function renderShowsFallback(grid) {
  grid.setAttribute('aria-busy', 'false');
  grid.innerHTML = `
    <div class="shows-empty">
      <p>Neue Termine kommen bald. Folge uns auf Instagram um nichts zu verpassen.</p>
      <a href="https://www.instagram.com/backstage.comedy.night/" target="_blank" rel="noopener noreferrer">
        @backstage.comedy.night →
      </a>
    </div>`;
}

// Event-Schema (JSON-LD) wird jetzt serverseitig gerendert – kein JS-Injection mehr nötig.

// ── GALERIE PREVIEW ──
const GALLERY_FALLBACK = [
  "2207CEFB-41DD-4963-9D12-D1E0614CCAB6_1_102_o.jpeg",
  "2D58F4A0-C022-4934-8521-F1FD65F59B67_1_105_c.jpeg",
  "726374A6-8060-4A72-AA68-9A57C8C23FED_1_105_c.jpeg",
  "8EC162EA-F92D-4F8E-A48F-0A3E7CDD01A2_1_102_o.jpeg",
  "AD4DFCC3-3A71-41A8-963D-09D21DC64C21_1_102_o.jpeg",
  "B0ECCAC3-4D59-4644-BC0D-8E04F7CA0120_1_105_c.jpeg",
  "CC609896-0F1D-4DD1-8244-FDCE7396F468_1_105_c.jpeg",
  "E2A7CDF7-18AE-4CEF-BC22-E5DA21E1114D_1_102_o.jpeg",
  "EEE3B1A9-5424-4F4E-8206-FE5F9EA2AB3C_1_105_c.jpeg"
];

async function loadGalleryPreview() {
  const container = document.getElementById('galleryPreview');
  if (!container) return;
  if (container.dataset.ssr === '1' && container.children.length) return; // serverseitig gerendert

  let files = GALLERY_FALLBACK;
  try {
    const res = await fetch('assets/galerie/index.json');
    if (res.ok) files = await res.json();
  } catch (e) {
    console.warn('Galerie-Preview: nutze Fallback-Liste');
  }

  const preview = files.slice(0, 9);
  container.innerHTML = preview.map((file, i) => `
    <div class="gallery-item reveal reveal-delay-${(i % 4) + 1}">
      <img
        src="assets/galerie/${file}"
        alt="Backstage Comedy Night München – Stand-up Comedy Show"
        loading="lazy"
        width="400"
        height="300"
      >
      <div class="gallery-overlay"></div>
    </div>`).join('');

  initScrollReveal();
}

// ── HELPER FUNCTIONS ──
function formatShortDateFull(iso) {
  const d = new Date(iso);
  return d.toLocaleDateString('de-DE', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' });
}

function formatFullDate(iso) {
  const d = new Date(iso);
  return d.toLocaleDateString('de-DE', { day: '2-digit', month: '2-digit', year: 'numeric' });
}

function formatTime(iso) {
  const d = new Date(iso);
  return d.toLocaleTimeString('de-DE', { hour: '2-digit', minute: '2-digit', timeZone: 'Europe/Berlin' });
}

function formatPrice(p) {
  return Number(p).toLocaleString('de-DE', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
}

function escHtml(str) {
  return String(str || '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

// ── INIT ──
document.addEventListener('DOMContentLoaded', () => {
  initPreloader();
  initCursor();
  initNavigation();
  initHeroAnimation();
  initScrollReveal();
  initCounters();
  initFAQ();
  initParallax();
  initTicketClickTracking();
  initMapLoader();
  loadShows();
  loadGalleryPreview();
});
