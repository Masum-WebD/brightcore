/* app.js - Brightcore Laravel */

document.addEventListener('DOMContentLoaded', function () {

  // =====================
  // Language dropdown (click + stable hover)
  // =====================
  const langSwitcher = document.getElementById('languageSwitcher');
  if (langSwitcher) {
    const langBtn = langSwitcher.querySelector('.lang-toggle-btn');
    if (langBtn) {
      langBtn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        const isOpen = langSwitcher.classList.toggle('is-open');
        langBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      });
    }
    document.addEventListener('click', function () {
      langSwitcher.classList.remove('is-open');
      if (langBtn) langBtn.setAttribute('aria-expanded', 'false');
    });
    langSwitcher.addEventListener('click', function (e) {
      e.stopPropagation();
    });
  }

  // =====================
  // Navbar scroll effect
  // =====================
  window.addEventListener('scroll', function () {
    const navbar = document.querySelector('.navbar');
    if (!navbar) return;
    if (window.scrollY > 50) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  });

  // =====================
  // Scroll Reveal
  // =====================
  const revealElements = document.querySelectorAll('.scroll-reveal');
  if (revealElements.length) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('active');
          observer.unobserve(entry.target);
        }
      });
    }, { root: null, threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
    revealElements.forEach(el => revealObserver.observe(el));
  }

  // =====================
  // Service / About page animations
  // =====================
  const animObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('scroll-animated');
        observer.unobserve(entry.target);
      }
    });
  }, { root: null, rootMargin: '-20px 0px -40px 0px', threshold: 0.15 });

  document.querySelectorAll(
    '.reveal-fade-up, .reveal-scale-in, .reveal-slide-left, .reveal-slide-right, .reveal-clip-header, .reveal-stagger-item'
  ).forEach(el => animObserver.observe(el));

  // =====================
  // Project Filter Buttons
  // =====================
  const filterButtons = document.querySelectorAll('.filter-btn');
  const portfolioItems = document.querySelectorAll('.portfolio-item');
  if (filterButtons.length) {
    filterButtons.forEach(button => {
      button.addEventListener('click', () => {
        filterButtons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
        const selectedFilter = button.getAttribute('data-filter');
        portfolioItems.forEach(item => {
          if (selectedFilter === 'all' || item.getAttribute('data-category') === selectedFilter) {
            item.style.display = 'block';
            setTimeout(() => {
              item.style.opacity = '1';
              item.style.transform = 'scale(1) translateY(0)';
            }, 15);
          } else {
            item.style.opacity = '0';
            item.style.transform = 'scale(0.92) translateY(20px)';
            setTimeout(() => { item.style.display = 'none'; }, 400);
          }
        });
      });
    });
  }

});
