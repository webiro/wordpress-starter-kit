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

  /* ------------------------------------------------------- UI Kit: carousel */
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const isRtl = () => getComputedStyle(root).direction === 'rtl';

  document.querySelectorAll('[data-webiro-carousel]').forEach((carousel) => {
    const track = carousel.querySelector('.wb-carousel__track');
    const prev = carousel.querySelector('[data-wb-carousel-prev]');
    const next = carousel.querySelector('[data-wb-carousel-next]');
    const status = carousel.querySelector('[data-wb-carousel-status]');
    if (!track) return;

    const itemWidth = () => {
      const item = track.querySelector('.wb-carousel__item');
      return item ? item.getBoundingClientRect().width + 16 : track.clientWidth;
    };
    const scrollByPage = (direction) => {
      const rtl = isRtl();
      const amount = track.clientWidth * 0.9;
      track.scrollBy({
        left: (rtl ? -direction : direction) * amount,
        behavior: reducedMotion.matches ? 'auto' : 'smooth',
      });
    };
    const updateStatus = () => {
      if (!status) return;
      const count = track.querySelectorAll('.wb-carousel__item').length;
      const index = Math.min(count, Math.max(1, Math.round(Math.abs(track.scrollLeft) / itemWidth()) + 1));
      status.textContent = `${index} / ${count}`;
    };

    if (prev) prev.addEventListener('click', () => scrollByPage(-1));
    if (next) next.addEventListener('click', () => scrollByPage(1));
    track.addEventListener('scroll', updateStatus, { passive: true });
    updateStatus();

    if (carousel.dataset.autoplay === '1' && !reducedMotion.matches) {
      let timer = null;
      const start = () => { timer = window.setInterval(() => scrollByPage(1), 5000); };
      const stop = () => { if (timer) window.clearInterval(timer); timer = null; };
      carousel.addEventListener('mouseenter', stop);
      carousel.addEventListener('mouseleave', start);
      carousel.addEventListener('focusin', stop);
      carousel.addEventListener('focusout', start);
      start();
    }
  });

  /* ------------------------------------------------------------ UI Kit: tabs */
  document.querySelectorAll('[data-webiro-tabs]').forEach((widget) => {
    const tablist = widget.querySelector('[role="tablist"]');
    const tabs = Array.from(widget.querySelectorAll('[role="tab"]'));
    const panels = tabs.map((tab) => document.getElementById(tab.getAttribute('aria-controls')));
    if (!tablist || !tabs.length) return;

    const activate = (index, focus = false) => {
      tabs.forEach((tab, i) => {
        const active = i === index;
        tab.setAttribute('aria-selected', active ? 'true' : 'false');
        tab.tabIndex = active ? 0 : -1;
        if (panels[i]) panels[i].hidden = !active;
      });
      if (focus) tabs[index].focus();
    };

    tabs.forEach((tab, index) => {
      tab.addEventListener('click', () => activate(index));
    });

    tablist.addEventListener('keydown', (event) => {
      const current = tabs.indexOf(document.activeElement);
      if (current < 0) return;
      const rtl = isRtl();
      let target = null;
      if (event.key === 'ArrowRight') target = (current + (rtl ? -1 : 1) + tabs.length) % tabs.length;
      if (event.key === 'ArrowLeft') target = (current + (rtl ? 1 : -1) + tabs.length) % tabs.length;
      if (event.key === 'Home') target = 0;
      if (event.key === 'End') target = tabs.length - 1;
      if (target !== null) {
        event.preventDefault();
        activate(target, true);
      }
    });
  });

  /* ----------------------------------------------------------- UI Kit: modal */
  document.querySelectorAll('[data-webiro-modal-open]').forEach((opener) => {
    const dialog = document.getElementById(opener.getAttribute('data-webiro-modal-open'));
    if (!dialog || typeof dialog.showModal !== 'function') return;
    opener.addEventListener('click', () => dialog.showModal());
    dialog.querySelectorAll('[data-webiro-modal-close]').forEach((closer) => {
      closer.addEventListener('click', () => dialog.close());
    });
    dialog.addEventListener('click', (event) => {
      const rect = dialog.getBoundingClientRect();
      const inside =
        event.clientX >= rect.left && event.clientX <= rect.right &&
        event.clientY >= rect.top && event.clientY <= rect.bottom;
      if (!inside) dialog.close();
    });
  });

  /* -------------------------------------------------------- UI Kit: dropdown */
  document.querySelectorAll('.wb-dropdown').forEach((dropdown) => {
    dropdown.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && dropdown.open) {
        dropdown.open = false;
        const summary = dropdown.querySelector('summary');
        if (summary) summary.focus();
      }
    });
  });
  document.addEventListener('click', (event) => {
    document.querySelectorAll('.wb-dropdown[open]').forEach((dropdown) => {
      if (!dropdown.contains(event.target)) dropdown.open = false;
    });
  });

  /* ------------------------------------------- UI Kit: Coming Soon countdown */
  document.querySelectorAll('[data-wb-countdown]').forEach((widget) => {
    const target = Date.parse(widget.getAttribute('data-target') || '');
    if (!Number.isFinite(target)) return;
    const fields = {
      days: widget.querySelector('[data-cd-days]'),
      hours: widget.querySelector('[data-cd-hours]'),
      minutes: widget.querySelector('[data-cd-minutes]'),
      seconds: widget.querySelector('[data-cd-seconds]'),
    };
    const pad = (value) => String(value).padStart(2, '0');
    const tick = () => {
      const diff = Math.max(0, target - Date.now());
      const totalSeconds = Math.floor(diff / 1000);
      if (fields.days) fields.days.textContent = String(Math.floor(totalSeconds / 86400));
      if (fields.hours) fields.hours.textContent = pad(Math.floor((totalSeconds % 86400) / 3600));
      if (fields.minutes) fields.minutes.textContent = pad(Math.floor((totalSeconds % 3600) / 60));
      if (fields.seconds) fields.seconds.textContent = pad(totalSeconds % 60);
      if (diff <= 0) window.clearInterval(timer);
    };
    const timer = window.setInterval(tick, 1000);
    tick();
  });

  /* --------------------------------------------------- reduced-motion helper */
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    root.classList.add('webiro-reduced-motion');
  }
})();
