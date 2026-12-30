// Small interactions for the independently branded CloneIT experience.
document.addEventListener('DOMContentLoaded', () => {

  // Follow the device appearance preference without a manual theme toggle.
  const systemTheme = window.matchMedia('(prefers-color-scheme: dark)');
  const themeColorMeta = document.querySelector('meta[name="theme-color"]');

  const applySystemTheme = (event) => {
    const dark = event.matches;
    document.documentElement.dataset.colorScheme = dark ? 'dark' : 'light';
    document.documentElement.style.colorScheme = dark ? 'dark' : 'light';

    if (themeColorMeta) {
      themeColorMeta.setAttribute('content', dark ? '#111214' : '#f8faf8');
    }
  };

  applySystemTheme(systemTheme);
  if (typeof systemTheme.addEventListener === 'function') {
    systemTheme.addEventListener('change', applySystemTheme);
  } else if (typeof systemTheme.addListener === 'function') {
    // Older Android WebView compatibility.
    systemTheme.addListener(applySystemTheme);
  }


  // Accessible left-side navigation drawer shared by desktop and mobile.
  const drawerToggle = document.getElementById('cv-mobile-menu-button');
  const drawer = document.getElementById('cv-mobile-nav');
  const drawerClose = document.getElementById('cv-nav-drawer-close');

  if (drawerToggle && drawer && drawerClose) {
    const drawerLinks = drawer.querySelectorAll('a');
    let focusBeforeDrawer = null;

    const setDrawerOpen = (open) => {
      drawer.classList.toggle('is-open', open);
      drawerToggle.classList.toggle('is-open', open);
      drawer.setAttribute('aria-hidden', String(!open));
      drawerToggle.setAttribute('aria-expanded', String(open));
      drawerToggle.setAttribute('aria-label', open ? 'Close navigation drawer' : 'Open navigation drawer');
      document.body.classList.toggle('cv-nav-open', open);

      if (open) {
        focusBeforeDrawer = document.activeElement;
        drawerClose.focus();
      } else if (focusBeforeDrawer && typeof focusBeforeDrawer.focus === 'function') {
        focusBeforeDrawer.focus();
      }
    };

    drawerToggle.addEventListener('click', () => {
      setDrawerOpen(!drawer.classList.contains('is-open'));
    });

    drawerClose.addEventListener('click', () => setDrawerOpen(false));

    drawer.addEventListener('click', (event) => {
      if (event.target === drawer) setDrawerOpen(false);
    });

    drawerLinks.forEach((link) => {
      link.addEventListener('click', () => setDrawerOpen(false));
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && drawer.classList.contains('is-open')) {
        setDrawerOpen(false);
      }
    });
  }

  // Interactive 3D project books. The ANERP book opens its intro page after a short pause.
  document.querySelectorAll('[data-cv-book-carousel]').forEach((scene) => {
    const stage = scene.querySelector('.cv-book-stage');
    const books = Array.from(scene.querySelectorAll('.cv-book'));
    const count = scene.querySelector('[data-book-count]');
    const live = scene.querySelector('[data-book-live]');

    if (!stage || books.length < 2) return;

    let activeIndex = 0;
    let pointerStartX = 0;
    let pointerDeltaX = 0;
    let pointerActive = false;
    let dragged = false;
    let suppressNextClick = false;
    let pressedBookIndex = 0;
    let activeBook = books[0];
    let introOpenTimer = null;
    let navigationInProgress = false;

    const isMobile = () => window.matchMedia('(max-width: 760px)').matches;
    const prefersReducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const wrapIndex = (value) => (value + books.length) % books.length;
    const pageCloseDuration = () => prefersReducedMotion() ? 0 : 430;

    const clearIntroOpenTimer = () => {
      if (introOpenTimer !== null) {
        window.clearTimeout(introOpenTimer);
        introOpenTimer = null;
      }
    };

    const setPageOpen = (book, open) => {
      if (!book) return;
      book.classList.toggle('is-page-open', open);
      book.setAttribute('aria-expanded', String(open));
    };

    const scheduleIntroOpen = () => {
      clearIntroOpenTimer();
      const firstBook = books[0];

      if (
        activeIndex !== 0 ||
        navigationInProgress ||
        firstBook.classList.contains('is-page-open')
      ) return;

      introOpenTimer = window.setTimeout(() => {
        introOpenTimer = null;
        if (activeIndex !== 0 || navigationInProgress) return;

        setPageOpen(firstBook, true);
        if (live) {
          live.textContent = 'ANERP introduction page opened. Swipe or drag to close the book and continue.';
        }
      }, 1000);
    };

    const renderBooks = () => {
      const spread = isMobile() ? 91 : 151;

      books.forEach((book, index) => {
        let offset = (index - activeIndex + books.length) % books.length;
        if (offset > Math.floor(books.length / 2)) offset -= books.length;

        const distance = Math.abs(offset);
        const scale = distance === 0 ? 1 : distance === 1 ? (isMobile() ? .83 : .86) : .70;
        const depth = distance === 0 ? 72 : distance === 1 ? -12 : -112;
        const opacity = distance === 0 ? 1 : distance === 1 ? .88 : .58;

        book.style.setProperty('--book-x', `${offset * spread}px`);
        book.style.setProperty('--book-z', `${depth}px`);
        book.style.setProperty('--book-yaw', `${-offset * 34}deg`);
        book.style.setProperty('--book-roll', `${offset * 3.5}deg`);
        book.style.setProperty('--book-scale', String(scale));
        book.style.setProperty('--book-opacity', String(opacity));
        book.style.setProperty('--book-layer', String(10 - distance));
        book.style.setProperty('--float-delay', `${index * -0.9}s`);
        book.setAttribute('aria-pressed', String(distance === 0));
        book.classList.toggle('is-active', distance === 0);
        book.style.removeProperty('--book-drag-yaw');
      });

      activeBook = books[activeIndex];
      if (count) count.textContent = `${String(activeIndex + 1).padStart(2, '0')} / ${String(books.length).padStart(2, '0')}`;
      if (live) {
        live.textContent = `${books[activeIndex].getAttribute('aria-label')}. Book ${activeIndex + 1} of ${books.length}.`;
      }

      if (activeIndex === 0) scheduleIntroOpen();
      else clearIntroOpenTimer();
    };

    const navigateToIndex = (requestedIndex) => {
      const nextIndex = wrapIndex(requestedIndex);
      if (navigationInProgress || nextIndex === activeIndex) return;

      clearIntroOpenTimer();
      navigationInProgress = true;

      const currentBook = books[activeIndex];
      const mustClosePage = currentBook.classList.contains('is-page-open');

      const finishNavigation = () => {
        activeIndex = nextIndex;
        navigationInProgress = false;
        renderBooks();
      };

      if (mustClosePage) {
        // Let the front cover close fully before moving the book carousel.
        setPageOpen(currentBook, false);
        if (live) live.textContent = 'Closing the ANERP book before turning to the next project.';
        window.setTimeout(finishNavigation, pageCloseDuration());
      } else {
        finishNavigation();
      }
    };

    const step = (direction) => navigateToIndex(activeIndex + direction);

    stage.addEventListener('pointerdown', (event) => {
      if (navigationInProgress) return;
      const book = event.target.closest('.cv-book');
      if (!book || event.button !== 0) return;

      const pressedBookIndex = books.indexOf(book);
      if (pressedBookIndex < 0) return;

      clearIntroOpenTimer();
      pointerStartX = event.clientX;
      pointerDeltaX = 0;
      pointerActive = true;
      dragged = false;
      activeBook = books[activeIndex];
      stage.classList.add('is-dragging');

      try {
        stage.setPointerCapture(event.pointerId);
      } catch (_) {
        // Pointer capture is an enhancement; normal click and touch still work.
      }
    });

    stage.addEventListener('pointermove', (event) => {
      if (!pointerActive) return;

      pointerDeltaX = event.clientX - pointerStartX;
      if (Math.abs(pointerDeltaX) > 5) dragged = true;

      // When the ANERP cover is open, keep the book steady while the page closes.
      if (dragged && !activeBook?.classList.contains('is-page-open')) {
        const yaw = Math.max(-54, Math.min(54, pointerDeltaX * .65));
        activeBook.style.setProperty('--book-drag-yaw', `${yaw}deg`);
      }
    });

    const finishPointer = (event) => {
      if (!pointerActive) return;

      pointerActive = false;
      stage.classList.remove('is-dragging');

      if (dragged && Math.abs(pointerDeltaX) > 34) {
        suppressNextClick = true;
        step(pointerDeltaX < 0 ? 1 : -1);
      } else {
        activeBook?.style.removeProperty('--book-drag-yaw');
        if (activeIndex === 0 && !navigationInProgress) scheduleIntroOpen();
      }

      try {
        if (stage.hasPointerCapture(event.pointerId)) stage.releasePointerCapture(event.pointerId);
      } catch (_) {
        // Ignore browsers that do not expose pointer capture.
      }

      window.setTimeout(() => {
        suppressNextClick = false;
      }, 0);
    };

    stage.addEventListener('pointerup', finishPointer);
    stage.addEventListener('pointercancel', finishPointer);
    stage.addEventListener('lostpointercapture', () => {
      pointerActive = false;
      stage.classList.remove('is-dragging');
      activeBook?.style.removeProperty('--book-drag-yaw');
    });

    books.forEach((book, index) => {
      book.addEventListener('click', (event) => {
        if (suppressNextClick) {
          event.preventDefault();
          return;
        }
        navigateToIndex(index);
      });
    });

    stage.addEventListener('keydown', (event) => {
      if (event.key === 'ArrowRight') {
        event.preventDefault();
        step(1);
      } else if (event.key === 'ArrowLeft') {
        event.preventDefault();
        step(-1);
      } else if (event.key === 'Home') {
        event.preventDefault();
        navigateToIndex(0);
      } else if (event.key === 'End') {
        event.preventDefault();
        navigateToIndex(books.length - 1);
      }
    });

    window.addEventListener('resize', renderBooks, { passive: true });
    renderBooks();
  });
});
