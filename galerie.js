/* ============================================================
   BACKSTAGE COMEDY NIGHT – galerie.js
   Galerie-Seite: Masonry-Grid + Lightbox
   ============================================================ */

'use strict';

(function () {

// Um neue Fotos hinzuzufügen:
// 1. Foto in /assets/galerie/ ablegen
// 2. Dateinamen in /assets/galerie/index.json eintragen
//    Beispiel: ["foto1.jpg", "foto2.jpg", "neues-foto.jpg"]

// Fallback-Liste für den Fall, dass JSON nicht geladen werden kann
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

let galleryImages = [];
let currentIndex = 0;

// ── GALERIE LADEN ──
async function loadGallery() {
  const grid = document.getElementById('galleryGrid');
  if (!grid) return;

  if (grid.dataset.ssr === '1' && grid.querySelector('img')) {
    galleryImages = Array.from(grid.querySelectorAll('img')).map((img) => img.getAttribute('src'));
    initLightbox();
    return;
  }

  try {
    const res = await fetch('/assets/galerie/index.json');
    if (!res.ok) throw new Error('index.json nicht geladen');
    galleryImages = await res.json();
  } catch (e) {
    console.warn('Galerie: JSON-Fetch fehlgeschlagen, nutze Fallback-Liste', e);
    galleryImages = GALLERY_FALLBACK;
  }

  renderGallery(grid);
  initLightbox();
}

// ── GALERIE RENDERN ──
function renderGallery(grid) {
  grid.innerHTML = galleryImages.map((file, i) => `
    <div class="gallery-page-item" data-index="${i}" role="button" tabindex="0" aria-label="Foto ${i + 1} öffnen">
      <img
        src="assets/galerie/${file}"
        alt="Backstage Comedy Night München – Stand-up Comedy Show"
        loading="lazy"
        width="600"
        height="400"
      >
      <div class="gallery-page-overlay"></div>
    </div>`).join('');

  // Scroll Reveal für Gallery Items
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.05 });

    grid.querySelectorAll('.gallery-page-item').forEach((item, i) => {
      item.style.opacity = '0';
      item.style.transform = 'translateY(30px)';
      item.style.transition = `opacity 0.6s ease ${i * 0.03}s, transform 0.6s ease ${i * 0.03}s`;
      observer.observe(item);
    });
  }
}

// ── LIGHTBOX ──
function initLightbox() {
  const lightbox = document.getElementById('lightbox');
  const lightboxImg = document.getElementById('lightboxImg');
  if (!lightbox || !lightboxImg) return;

  // Klick auf Bild
  document.getElementById('galleryGrid').addEventListener('click', e => {
    const item = e.target.closest('.gallery-page-item');
    if (!item) return;
    currentIndex = parseInt(item.dataset.index);
    openLightbox(currentIndex);
  });

  // Tastaturnavigation in der Galerie
  document.getElementById('galleryGrid').addEventListener('keydown', e => {
    const item = e.target.closest('.gallery-page-item');
    if (!item) return;
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      currentIndex = parseInt(item.dataset.index);
      openLightbox(currentIndex);
    }
  });

  // Lightbox schließen
  document.getElementById('lightboxClose').addEventListener('click', closeLightbox);
  document.getElementById('lightboxPrev').addEventListener('click', showPrev);
  document.getElementById('lightboxNext').addEventListener('click', showNext);

  // Klick außerhalb
  lightbox.addEventListener('click', e => {
    if (e.target === lightbox) closeLightbox();
  });

  // Tastatur
  document.addEventListener('keydown', e => {
    if (!lightbox.classList.contains('open')) return;
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowLeft') showPrev();
    if (e.key === 'ArrowRight') showNext();
  });

  // Touch-Swipe
  let touchStartX = 0;
  lightbox.addEventListener('touchstart', e => {
    touchStartX = e.touches[0].clientX;
  }, { passive: true });

  lightbox.addEventListener('touchend', e => {
    const diff = touchStartX - e.changedTouches[0].clientX;
    if (Math.abs(diff) > 50) {
      diff > 0 ? showNext() : showPrev();
    }
  }, { passive: true });
}

function openLightbox(index) {
  const lightbox = document.getElementById('lightbox');
  const lightboxImg = document.getElementById('lightboxImg');

  const current = galleryImages[index];
  lightboxImg.src = current.startsWith('/') || current.startsWith('http') ? current : `/assets/galerie/${current}`;
  const sourceImg = document.querySelector(`#galleryGrid [data-index="${index}"] img`);
  lightboxImg.alt = sourceImg ? sourceImg.alt : `Backstage Comedy Night München – Foto ${index + 1}`;

  lightbox.classList.add('open');
  document.body.style.overflow = 'hidden';
  document.getElementById('lightboxClose').focus();
}

function closeLightbox() {
  const lightbox = document.getElementById('lightbox');
  lightbox.classList.remove('open');
  document.body.style.overflow = '';
}

function showPrev() {
  currentIndex = (currentIndex - 1 + galleryImages.length) % galleryImages.length;
  openLightbox(currentIndex);
}

function showNext() {
  currentIndex = (currentIndex + 1) % galleryImages.length;
  openLightbox(currentIndex);
}

// ── NAVIGATION & PRELOADER ──
function initPageNav() {
  const nav = document.querySelector('.nav');
  if (!nav) return;

  window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 60);
  }, { passive: true });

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

// ── INIT ──
document.addEventListener('DOMContentLoaded', () => {
  initPageNav();
  loadGallery();
});
})();
