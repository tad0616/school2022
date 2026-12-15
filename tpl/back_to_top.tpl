<button type="button" id="back-to-top" aria-label="回頂端" aria-hidden="true" tabindex="-1">
  <span class="visually-hidden">回頂端</span>
  <i class="fa-solid fa-chevron-up" aria-hidden="true"></i>
</button>
<style>
  #back-to-top {
    position: fixed;
    bottom: 2rem;
    right: 2rem;
    z-index: 999;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    border: 2px solid transparent;
    background: <{$back_to_top|default:'#000000AA'}>;
    color: <{$back_to_top_txt|default:'#ffffff'}>;
    font-size: 1.1rem;
    cursor: pointer;
    opacity: 0;
    pointer-events: none;
    transition: opacity .3s, transform .3s;
    transform: translateY(10px);
  }

  @media (prefers-reduced-motion: reduce) {
    #back-to-top {
      transition: opacity .1s;
      transform: none;
    }
  }

  #back-to-top.visible {
    opacity: 1;
    pointer-events: auto;
    transform: translateY(0);
  }

  #back-to-top:hover {
    background: #000000;
    border-color: #ffffff;
  }

  #back-to-top:focus {
    outline: 2px solid #ffffff;
    outline-offset: 2px;
    background: #000000;
  }
</style>
<script>
  (function () {
    const btn = document.getElementById('back-to-top');
    if (!btn) return;
    const nav = document.getElementById('main-nav');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function setVisible(show) {
      btn.classList.toggle('visible', show);
      btn.setAttribute('aria-hidden', show ? 'false' : 'true');
      btn.setAttribute('tabindex', show ? '0' : '-1');
    }

    if (nav && 'IntersectionObserver' in window) {
      new IntersectionObserver(([entry]) => {
        setVisible(!entry.isIntersecting);
      }).observe(nav);
    } else {
      window.addEventListener('scroll', () => {
        setVisible(window.scrollY > 300);
      }, { passive: true });
    }

    btn.addEventListener('click', () => {
      if (nav) {
        nav.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth' });
        nav.focus();
      } else {
        window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
      }
    });
  })();
</script>