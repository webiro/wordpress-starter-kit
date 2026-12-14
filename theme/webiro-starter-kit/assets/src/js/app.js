/**
 * Webiro Starter Kit — frontend behaviour.
 *
 * Vanilla JavaScript, no dependencies. Source is bundled and minified into
 * assets/js/app.js by `npm run build:theme`.
 */
(() => {
  'use strict';

  const config = window.webiroTheme || {};
  const messages = config.messages || {};
  const root = document.documentElement;

  root.classList.add('webiro-js');

  /* ------------------------------------------------------------ mobile nav */
  const nav = document.querySelector('[data-webiro-nav]');
  const navToggle = document.querySelector('[data-webiro-nav-toggle]');

  const setNavState = (open) => {
    if (!nav || !navToggle) return;
    navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    const label = navToggle.querySelector('.sr-only');
    if (label) {
      label.textContent = open
        ? messages.closeMenu || 'Close menu'
        : messages.openMenu || 'Open menu';
    }
    if (window.matchMedia('(max-width: 63.999rem)').matches) {
      nav.classList.toggle('hidden', !open);
    }
  };

  if (nav && navToggle) {
    navToggle.addEventListener('click', () => {
      const isOpen = navToggle.getAttribute('aria-expanded') === 'true';
      setNavState(!isOpen);
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && navToggle.getAttribute('aria-expanded') === 'true') {
        setNavState(false);
        navToggle.focus();
      }
    });

    document.addEventListener('click', (event) => {
      if (!nav.contains(event.target) && !navToggle.contains(event.target)) {
        setNavState(false);
      }
    });

    const desktopQuery = window.matchMedia('(min-width: 64rem)');
    const syncViewport = () => {
      if (desktopQuery.matches) {
        nav.classList.remove('hidden');
        navToggle.setAttribute('aria-expanded', 'false');
      } else {
        nav.classList.add('hidden');
      }
    };
    desktopQuery.addEventListener('change', syncViewport);
  }

  /* ------------------------------------------------------- submenu toggles */
  const mobileQuery = window.matchMedia('(max-width: 63.999rem)');
  const submenuItems = Array.from(document.querySelectorAll('.wb-menu .menu-item-has-children'));

  const setSubmenuState = (item, button, submenu, open) => {
    button.setAttribute('aria-expanded', open ? 'true' : 'false');
    button.setAttribute(
      'aria-label',
      open ? messages.collapse || 'Collapse submenu' : messages.expand || 'Expand submenu'
    );
    submenu.hidden = !open;
  };

  const buildToggle = (item) => {
    const link = item.querySelector(':scope > a');
    const submenu = item.querySelector(':scope > .sub-menu');
    if (!link || !submenu || item.querySelector(':scope > .wb-submenu-toggle')) return null;

    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'wb-submenu-toggle';
    button.setAttribute('aria-expanded', 'false');
    button.setAttribute('aria-label', messages.expand || 'Expand submenu');
    link.insertAdjacentElement('afterend', button);

    if (mobileQuery.matches) {
      submenu.hidden = true;
    }

    button.addEventListener('click', () => {
      const open = button.getAttribute('aria-expanded') === 'true';
      setSubmenuState(item, button, submenu, !open);
    });

    return { item, button, submenu };
  };

  const submenuControls = submenuItems.map(buildToggle).filter(Boolean);

  const syncSubmenus = () => {
    submenuControls.forEach(({ item, button, submenu }) => {
      if (mobileQuery.matches) {
        setSubmenuState(item, button, submenu, false);
      } else {
        submenu.hidden = false;
        button.setAttribute('aria-expanded', 'false');
      }
    });
  };

  if (submenuControls.length) {
    mobileQuery.addEventListener('change', syncSubmenus);
  }

  /* ------------------------------------------------ close mobile nav on link */
  if (nav) {
    nav.addEventListener('click', (event) => {
      const link = event.target.closest('a');
      if (!link || !mobileQuery.matches) return;
      if (link.closest('.sub-menu')) return; // parent toggles stay open
      setNavState(false);
    });
  }

  /* --------------------------------------------------- reduced-motion helper */
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    root.classList.add('webiro-reduced-motion');
  }
})();
