(() => {
  const burger = document.querySelector('[data-burger]');
  const nav = document.querySelector('[data-nav]');

  if (!burger || !nav) {
    return;
  }

  const closeMenu = () => {
    burger.setAttribute('aria-expanded', 'false');
    nav.classList.remove('is-open');
    document.body.classList.remove('is-nav-open');
  };

  burger.addEventListener('click', () => {
    const open = burger.getAttribute('aria-expanded') === 'true';
    burger.setAttribute('aria-expanded', open ? 'false' : 'true');
    nav.classList.toggle('is-open', !open);
    document.body.classList.toggle('is-nav-open', !open);
  });

  nav.querySelectorAll('.menu-item-has-children > a').forEach((link) => {
    link.addEventListener('click', (event) => {
      if (window.matchMedia('(max-width: 1023px)').matches) {
        event.preventDefault();
        link.parentElement.classList.toggle('is-expanded');
      }
    });
  });

  document.addEventListener('keyup', (event) => {
    if (event.key === 'Escape') {
      closeMenu();
    }
  });

  window.addEventListener('resize', () => {
    if (window.matchMedia('(min-width: 1024px)').matches) {
      closeMenu();
    }
  });
})();
