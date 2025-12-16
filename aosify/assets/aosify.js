(function () {
  var cfg = window.AOSIFY || {};
  var exclude = cfg.exclude_selector ? cfg.exclude_selector : '';

  // Sprawdź czy wyłączyć na mobile
  function isMobileDisabled() {
    if (!cfg.disable_mobile) return false;
    
    var mobileWidth = cfg.mobile_width || 768;
    return window.innerWidth < mobileWidth;
  }

  function isExcluded(el) {
    if (!el) return true;
    
    // Sprawdź data-no-aos
    if (el.hasAttribute('data-no-aos')) return true;
    if (el.getAttribute('data-no-aos') === '1') return true;
    
    // Sprawdź klasę .no-aos
    if (el.classList && el.classList.contains('no-aos')) return true;
    
    // Sprawdź exclude_selector z panelu
    if (exclude) {
      try { 
        if (el.matches(exclude)) return true;
      } catch (e) { 
        // ignore
      }
    }
    
    // Sprawdź czy parent ma .no-aos lub data-no-aos
    var parent = el.parentElement;
    while (parent) {
      if (parent.hasAttribute('data-no-aos')) return true;
      if (parent.classList && parent.classList.contains('no-aos')) return true;
      parent = parent.parentElement;
    }
    
    return false;
  }

  function applyToSelector(selector, animation) {
    if (!selector || !animation || animation === 'none') return;
    
    document.querySelectorAll(selector).forEach(function (el) {
      if (!el || el.nodeType !== 1) return;
      
      // Sprawdź wykluczenia PRZED dodaniem atrybutów
      if (isExcluded(el)) return;
      
      // Nie nadpisuj jeśli element już ma data-aos (ręcznie ustawione)
      if (el.hasAttribute('data-aos')) return;

      el.setAttribute('data-aos', animation);
      if (cfg.duration != null) el.setAttribute('data-aos-duration', String(cfg.duration));
      if (cfg.offset != null) el.setAttribute('data-aos-offset', String(cfg.offset));
      if (cfg.delay != null) el.setAttribute('data-aos-delay', String(cfg.delay));
      if (cfg.easing) el.setAttribute('data-aos-easing', cfg.easing);
    });
  }

  function boot() {
    // Jeśli wyłączone na mobile - nie dodawaj atrybutów
    if (isMobileDisabled()) {
      console.log('AOSify: Animations disabled on mobile (screen width < ' + (cfg.mobile_width || 768) + 'px)');
      return;
    }

    if (cfg.animate_headings) applyToSelector('h1,h2,h3,h4,h5,h6', cfg.aos_headings);
    if (cfg.animate_p)        applyToSelector('p', cfg.aos_p);
    if (cfg.animate_lists)    applyToSelector('ul,ol,li', cfg.aos_lists);
    if (cfg.animate_images)   applyToSelector('img', cfg.aos_images);
    if (cfg.animate_links)    applyToSelector('a', cfg.aos_links);

    if (window.AOS && typeof window.AOS.init === 'function') {
      window.AOS.init({ 
        once: !!cfg.once,
        duration: cfg.duration || 800,
        offset: cfg.offset || 120,
        easing: cfg.easing || 'ease'
      });
      
      if (typeof window.AOS.refreshHard === 'function') window.AOS.refreshHard();
      else if (typeof window.AOS.refresh === 'function') window.AOS.refresh();
    }
  }

  // Obsługa resize (jeśli user obraca telefon)
  var resizeTimer;
  window.addEventListener('resize', function() {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function() {
      if (isMobileDisabled() && window.AOS) {
        // Wyłącz AOS na mobile
        if (typeof window.AOS.refresh === 'function') {
          window.AOS.refresh();
        }
      }
    }, 250);
  });

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
  else boot();
})();
