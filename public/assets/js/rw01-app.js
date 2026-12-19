/**
 * Portal Resmi RW 01 - Script Interaktif Frontend
 * Menangani animasi Live Counter dan Modal Preview Galeri.
 */
document.addEventListener('DOMContentLoaded', () => {
  // 1. Animasi Live Counter saat elemen masuk viewport
  const counters = document.querySelectorAll('[data-counter-target]');
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const animateCounter = (el) => {
    const target = parseInt(el.getAttribute('data-counter-target') || '0', 10);
    if (isNaN(target)) return;

    if (prefersReducedMotion || target === 0) {
      el.textContent = target.toLocaleString('id-ID');
      return;
    }

    const duration = 900;
    const startTime = performance.now();

    const step = (now) => {
      const progress = Math.min((now - startTime) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3); // Ease-out cubic
      const current = Math.floor(eased * target);
      el.textContent = current.toLocaleString('id-ID');

      if (progress < 1) {
        requestAnimationFrame(step);
      } else {
        el.textContent = target.toLocaleString('id-ID');
      }
    };

    requestAnimationFrame(step);
  };

  if ('IntersectionObserver' in window && counters.length > 0) {
    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.25 }
    );
    counters.forEach((el) => observer.observe(el));
  } else {
    counters.forEach(animateCounter);
  }

  // 2. Preview Lightbox Galeri via Bootstrap Modal
  const galleryModalEl = document.getElementById('galeriPreviewModal');
  if (galleryModalEl) {
    const modalImage = document.getElementById('galeriModalImage');
    const modalTitle = document.getElementById('galeriModalTitle');
    const modalMeta = document.getElementById('galeriModalMeta');
    const modalDesc = document.getElementById('galeriModalDesc');

    document.querySelectorAll('[data-gallery-trigger]').forEach((item) => {
      item.addEventListener('click', () => {
        if (modalImage) modalImage.src = item.dataset.image || '';
        if (modalTitle) modalTitle.textContent = item.dataset.title || '';
        if (modalMeta) modalMeta.textContent = item.dataset.meta || '';
        if (modalDesc) modalDesc.textContent = item.dataset.desc || '';
      });
    });
  }

  // 3. Slider Kartu Mantan Ketua RW (tombol navigasi + auto-slide lembut)
  document.querySelectorAll('[data-former-slider]').forEach((wrapper) => {
    const track = wrapper.querySelector('[data-slider-track]');
    const prevBtn = wrapper.querySelector('[data-slider-prev]');
    const nextBtn = wrapper.querySelector('[data-slider-next]');
    if (!track) return;

    const getStepWidth = () => {
      const firstCard = track.querySelector('.rw-former-slide-card');
      return firstCard ? firstCard.getBoundingClientRect().width + 20 : 320;
    };

    const slideNext = () => {
      const maxScroll = track.scrollWidth - track.clientWidth - 4;
      if (track.scrollLeft >= maxScroll) {
        track.scrollTo({ left: 0, behavior: 'smooth' });
      } else {
        track.scrollBy({ left: getStepWidth(), behavior: 'smooth' });
      }
    };

    const slidePrev = () => {
      if (track.scrollLeft <= 4) {
        track.scrollTo({ left: track.scrollWidth, behavior: 'smooth' });
      } else {
        track.scrollBy({ left: -getStepWidth(), behavior: 'smooth' });
      }
    };

    prevBtn?.addEventListener('click', slidePrev);
    nextBtn?.addEventListener('click', slideNext);

    if (!prefersReducedMotion) {
      let timer = setInterval(slideNext, 5000);
      wrapper.addEventListener('mouseenter', () => clearInterval(timer));
      wrapper.addEventListener('mouseleave', () => {
        clearInterval(timer);
        timer = setInterval(slideNext, 5000);
      });
    }
  });
});
