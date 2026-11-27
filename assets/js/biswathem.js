/**
 * Biswa Theme (biswathem) Interactive JS
 */
(function () {
  'use strict';

  // -1. Professional Page Preloader (fast fade-out so page feels instant)
  const preloader = document.getElementById('bt-preloader');
  if (preloader) {
    const hidePreloader = function () {
      preloader.classList.add('is-done');
    };
    if (document.readyState === 'complete') {
      hidePreloader();
    } else {
      window.addEventListener('DOMContentLoaded', function () {
        setTimeout(hidePreloader, 180);
      });
      window.addEventListener('load', hidePreloader);
      setTimeout(hidePreloader, 600);
    }
  }

  // 0. Sticky Header Scroll State
  const siteHeader = document.querySelector('.bt-header');
  if (siteHeader) {
    const onScroll = function () {
      siteHeader.classList.toggle('is-scrolled', window.scrollY > 40);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // 1. Mobile Navigation Off-Canvas Right Drawer & Submenu Accordion
  const toggleBtn = document.querySelector('.bt-menu-toggle');
  const navPill = document.querySelector('.bt-nav-pill');
  const navBackdrop = document.querySelector('.bt-nav-backdrop');
  const drawerClose = document.querySelector('.bt-drawer-close');

  function setDrawerOpen(isOpen) {
    if (!navPill) return;
    navPill.classList.toggle('is-open', isOpen);
    if (navBackdrop) navBackdrop.classList.toggle('is-open', isOpen);
    if (toggleBtn) toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    document.body.style.overflow = isOpen ? 'hidden' : '';
  }

  if (toggleBtn && navPill) {
    toggleBtn.addEventListener('click', function () {
      setDrawerOpen(!navPill.classList.contains('is-open'));
    });

    if (drawerClose) {
      drawerClose.addEventListener('click', function () {
        setDrawerOpen(false);
      });
    }

    if (navBackdrop) {
      navBackdrop.addEventListener('click', function () {
        setDrawerOpen(false);
      });
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && navPill.classList.contains('is-open')) {
        setDrawerOpen(false);
      }
    });

    navPill.querySelectorAll('li.menu-item-has-children > a').forEach(function (link) {
      link.addEventListener('click', function (e) {
        if (window.innerWidth <= 1024) {
          const parentLi = link.parentElement;
          const isOpen = parentLi.classList.contains('is-open');
          if (!isOpen) {
            e.preventDefault();
            parentLi.classList.add('is-open');
          } else if (link.getAttribute('href') === '#') {
            e.preventDefault();
            parentLi.classList.remove('is-open');
          }
        }
      });
    });
  }

  // 2. Hero Slider
  const heroSlides = document.querySelectorAll('.bt-hero-slide');
  const heroDots = document.querySelectorAll('.bt-hero-dot');
  const heroPrev = document.querySelector('.bt-hero-arrow--prev');
  const heroNext = document.querySelector('.bt-hero-arrow--next');

  if (heroSlides.length > 1) {
    let heroIndex = 0;
    let heroTimer = null;

    function goToHeroSlide(idx) {
      heroSlides[heroIndex].classList.remove('is-active');
      if (heroDots[heroIndex]) heroDots[heroIndex].classList.remove('is-active');
      heroIndex = (idx + heroSlides.length) % heroSlides.length;
      heroSlides[heroIndex].classList.add('is-active');
      if (heroDots[heroIndex]) heroDots[heroIndex].classList.add('is-active');
    }

    function startHeroAutoplay() {
      stopHeroAutoplay();
      heroTimer = setInterval(function () {
        goToHeroSlide(heroIndex + 1);
      }, 5000);
    }

    function stopHeroAutoplay() {
      if (heroTimer) clearInterval(heroTimer);
    }

    if (heroPrev) heroPrev.addEventListener('click', function () { goToHeroSlide(heroIndex - 1); startHeroAutoplay(); });
    if (heroNext) heroNext.addEventListener('click', function () { goToHeroSlide(heroIndex + 1); startHeroAutoplay(); });
    heroDots.forEach(function (dot, i) {
      dot.addEventListener('click', function () { goToHeroSlide(i); startHeroAutoplay(); });
    });

    startHeroAutoplay();
  }

  // 3. Products Carousel
  const carouselTrack = document.querySelector('.bt-carousel-track');
  const carouselPrev = document.querySelector('.bt-carousel-btn--prev');
  const carouselNext = document.querySelector('.bt-carousel-btn--next');
  const carouselDots = document.querySelectorAll('.bt-carousel-dot');

  if (carouselTrack) {
    const slides = carouselTrack.children;
    let currentSlide = 0;

    function visibleCount() {
      if (window.innerWidth <= 767) return 1;
      if (window.innerWidth <= 1024) return 2;
      return 3;
    }

    function updateCarousel(idx) {
      const maxIdx = Math.max(0, slides.length - visibleCount());
      if (idx > maxIdx) idx = 0;
      if (idx < 0) idx = maxIdx;
      currentSlide = idx;

      const cardWidth = slides[0] ? slides[0].getBoundingClientRect().width + 20 : 0;
      carouselTrack.style.transform = 'translateX(-' + (currentSlide * cardWidth) + 'px)';

      carouselDots.forEach(function (d, i) {
        d.classList.toggle('is-active', i === currentSlide);
      });
    }

    if (carouselPrev) carouselPrev.addEventListener('click', function () { updateCarousel(currentSlide - 1); });
    if (carouselNext) carouselNext.addEventListener('click', function () { updateCarousel(currentSlide + 1); });
    carouselDots.forEach(function (dot, i) {
      dot.addEventListener('click', function () { updateCarousel(i); });
    });
    window.addEventListener('resize', function () { updateCarousel(currentSlide); });
  }

  // 4. AJAX Forms (Contact, Enquiry, Single Product Quote)
  document.querySelectorAll('.bt-ajax-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const statusEl = form.querySelector('.bt-form-status');
      const submitBtn = form.querySelector('[type="submit"]');
      const originalText = submitBtn ? submitBtn.textContent : '';

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Sending...';
      }

      const formData = new FormData(form);
      formData.append('action', 'biswathem_submit_form');
      if (window.biswathemData && window.biswathemData.nonce) {
        formData.append('nonce', window.biswathemData.nonce);
      }

      fetch((window.biswathemData && window.biswathemData.ajaxUrl) || '/wp-admin/admin-ajax.php', {
        method: 'POST',
        body: formData
      })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (statusEl) {
            statusEl.className = 'bt-form-status ' + (res.success ? 'is-success' : 'is-error');
            statusEl.textContent = (res.data && res.data.message) || 'Submitted.';
          }
          if (res.success) form.reset();
        })
        .catch(function () {
          if (statusEl) {
            statusEl.className = 'bt-form-status is-error';
            statusEl.textContent = 'Something went wrong. Please try again or call +91-9101251559.';
          }
        })
        .finally(function () {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
          }
        });
    });
  });

  // 5. Product Quick View Modal
  const qvModal = document.getElementById('bt-qv-modal');
  if (qvModal) {
    const qvImg = qvModal.querySelector('.bt-qv-img');
    const qvCat = qvModal.querySelector('.bt-qv-cat');
    const qvTitle = qvModal.querySelector('.bt-qv-title');
    const qvDesc = qvModal.querySelector('.bt-qv-desc');
    const qvLink = qvModal.querySelector('.bt-qv-link');
    const qvClose = qvModal.querySelector('.bt-qv-close');

    document.addEventListener('click', function (e) {
      const btn = e.target.closest('.bt-quick-view-btn');
      if (btn) {
        if (qvImg) { qvImg.src = btn.dataset.img || ''; qvImg.alt = btn.dataset.title || ''; }
        if (qvCat) qvCat.textContent = btn.dataset.cat || '';
        if (qvTitle) qvTitle.textContent = btn.dataset.title || '';
        if (qvDesc) qvDesc.textContent = btn.dataset.desc || '';
        if (qvLink) qvLink.href = btn.dataset.url || '#';
        qvModal.classList.add('is-open');
        qvModal.setAttribute('aria-hidden', 'false');
      }
    });

    function closeQv() {
      qvModal.classList.remove('is-open');
      qvModal.setAttribute('aria-hidden', 'true');
    }
    if (qvClose) qvClose.addEventListener('click', closeQv);
    qvModal.addEventListener('click', function (e) {
      if (e.target === qvModal) closeQv();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && qvModal.classList.contains('is-open')) closeQv();
    });
  }

  // 6. Silky 60fps Lerp Cursor-Tracking 2.2x Image Zoom
  document.querySelectorAll('.bt-product-card-media, .bt-product-gallery-box').forEach(function (box) {
    const img = box.querySelector('img');
    if (!img) return;

    let curX = 50, curY = 50, curScale = 1;
    let tgtX = 50, tgtY = 50, tgtScale = 1;
    let rafId = null;

    function tick() {
      const ease = 0.14;
      curX += (tgtX - curX) * ease;
      curY += (tgtY - curY) * ease;
      curScale += (tgtScale - curScale) * ease;

      img.style.transformOrigin = curX.toFixed(2) + '% ' + curY.toFixed(2) + '%';
      img.style.transform = 'scale(' + curScale.toFixed(4) + ')';

      const settled =
        Math.abs(tgtX - curX) < 0.05 &&
        Math.abs(tgtY - curY) < 0.05 &&
        Math.abs(tgtScale - curScale) < 0.002;

      if (!settled) {
        rafId = requestAnimationFrame(tick);
      } else {
        curX = tgtX; curY = tgtY; curScale = tgtScale;
        img.style.transformOrigin = curX + '% ' + curY + '%';
        img.style.transform = curScale === 1 ? '' : 'scale(' + curScale + ')';
        rafId = null;
      }
    }

    function startLoop() {
      if (!rafId) rafId = requestAnimationFrame(tick);
    }

    box.addEventListener('mousemove', function (e) {
      if (e.target.closest('.bt-quick-view-btn')) {
        tgtScale = 1;
        tgtX = 50;
        tgtY = 50;
        startLoop();
        return;
      }
      const rect = box.getBoundingClientRect();
      tgtX = Math.max(0, Math.min(100, ((e.clientX - rect.left) / rect.width) * 100));
      tgtY = Math.max(0, Math.min(100, ((e.clientY - rect.top) / rect.height) * 100));
      tgtScale = 2.2;
      startLoop();
    });

    box.addEventListener('mouseleave', function () {
      tgtScale = 1;
      tgtX = 50;
      tgtY = 50;
      startLoop();
    });
  });
})();
