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

  // Interactive 3D project books. Every front-facing book opens on hover.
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
    let activeBook = books[0];
    let hoveredBookIndex = null;
    let hoverPointerType = null;
    let pageOpenTimer = null;
    let navigationInProgress = false;

    const isMobile = () => window.matchMedia('(max-width: 760px)').matches;
    const prefersReducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const wrapIndex = (value) => (value + books.length) % books.length;
    const pageCloseDuration = () => prefersReducedMotion() ? 0 : 430;
    const clearPageOpenTimer = () => {
      if (pageOpenTimer !== null) {
        window.clearTimeout(pageOpenTimer);
        pageOpenTimer = null;
      }
    };

    const setPageOpen = (book, open) => {
      if (!book) return;
      book.classList.toggle('is-page-open', open);
      book.setAttribute('aria-expanded', String(open));
    };

    const openPage = (index, source = 'hover') => {
      if (navigationInProgress || index !== activeIndex) return;
      if (source === 'hover' && (hoveredBookIndex !== index || !['mouse', 'pen'].includes(hoverPointerType))) return;

      clearPageOpenTimer();
      setPageOpen(books[index], true);
      if (live) {
        live.textContent = `${books[index].querySelector('.cv-book-title')?.textContent || 'Project'} introduction page opened.`;
      }
    };

    const schedulePageOpen = (index) => {
      clearPageOpenTimer();
      if (
        navigationInProgress ||
        index !== activeIndex ||
        hoveredBookIndex !== index ||
        !['mouse', 'pen'].includes(hoverPointerType) ||
        books[index].classList.contains('is-page-open')
      ) return;

      pageOpenTimer = window.setTimeout(() => {
        pageOpenTimer = null;
        openPage(index, 'hover');
      }, 260);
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
        book.setAttribute('aria-expanded', String(book.classList.contains('is-page-open')));
        book.classList.toggle('is-active', distance === 0);
        book.style.removeProperty('--book-drag-yaw');
      });

      activeBook = books[activeIndex];
      if (count) count.textContent = `${String(activeIndex + 1).padStart(2, '0')} / ${String(books.length).padStart(2, '0')}`;
      if (live) {
        live.textContent = `${activeBook.querySelector('.cv-book-title')?.textContent || 'Project'} book at the front. Hover to open its introduction.`;
      }
    };

    const navigateToIndex = (requestedIndex) => {
      const nextIndex = wrapIndex(requestedIndex);
      if (navigationInProgress || nextIndex === activeIndex) return;

      clearPageOpenTimer();
      navigationInProgress = true;

      const currentBook = books[activeIndex];
      const mustClosePage = currentBook.classList.contains('is-page-open');

      const finishNavigation = () => {
        activeIndex = nextIndex;
        navigationInProgress = false;
        renderBooks();

        // A book selected by hovering is allowed to open once it reaches the front.
        if (hoveredBookIndex === activeIndex && ['mouse', 'pen'].includes(hoverPointerType)) {
          schedulePageOpen(activeIndex);
        }
      };

      if (mustClosePage) {
        setPageOpen(currentBook, false);
        if (live) {
          live.textContent = `Closing ${currentBook.querySelector('.cv-book-title')?.textContent || 'the project'} before turning to the next book.`;
        }
        window.setTimeout(finishNavigation, pageCloseDuration());
      } else {
        finishNavigation();
      }
    };

    const step = (direction) => navigateToIndex(activeIndex + direction);

    books.forEach((book, index) => {
      book.addEventListener('pointerenter', (event) => {
        hoveredBookIndex = index;
        hoverPointerType = event.pointerType || 'mouse';
        if (index === activeIndex && ['mouse', 'pen'].includes(hoverPointerType)) {
          schedulePageOpen(index);
        }
      });

      book.addEventListener('pointerleave', () => {
        if (hoveredBookIndex === index) {
          hoveredBookIndex = null;
          hoverPointerType = null;
          clearPageOpenTimer();
        }
      });

      book.addEventListener('click', (event) => {
        if (suppressNextClick) {
          event.preventDefault();
          return;
        }

        if (index === activeIndex) {
          // A tap or keyboard activation opens the current book on touch devices too.
          openPage(index, 'direct');
        } else {
          navigateToIndex(index);
        }
      });
    });

    stage.addEventListener('pointerdown', (event) => {
      if (navigationInProgress || event.button !== 0) return;
      const book = event.target.closest('.cv-book');
      if (!book) return;

      clearPageOpenTimer();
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
      if (Math.abs(pointerDeltaX) > 5) {
        dragged = true;
        hoveredBookIndex = null;
        hoverPointerType = null;
        clearPageOpenTimer();
      }

      // Keep an opened page still; the cover closes before carousel rotation.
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

  // Load the decorative hero animation only when motion is permitted.
  const heroLottie = document.querySelector('[data-cv-hero-lottie]');
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (heroLottie && !reduceMotion) {
    const mountHeroLottie = () => {
      if (!window.lottie || heroLottie.dataset.initialized === 'true') return;
      heroLottie.dataset.initialized = 'true';

      const heroAnimation = window.lottie.loadAnimation({
        container: heroLottie,
        renderer: 'svg',
        loop: true,
        autoplay: true,
        path: '/animations/green-flight-landing.json',
        rendererSettings: {
          preserveAspectRatio: 'xMidYMid meet',
          progressiveLoad: true
        }
      });

      document.addEventListener('visibilitychange', () => {
        if (document.hidden) heroAnimation.pause();
        else heroAnimation.play();
      }, { passive: true });
    };

    if (window.lottie) {
      mountHeroLottie();
    } else {
      const lottieScript = document.createElement('script');
      lottieScript.src = 'https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js';
      lottieScript.async = true;
      lottieScript.onload = mountHeroLottie;
      lottieScript.onerror = () => heroLottie.classList.add('is-unavailable');
      document.head.appendChild(lottieScript);
    }
  }

});