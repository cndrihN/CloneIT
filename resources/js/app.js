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


  // Keep the toolbar's selected section tab in sync with navigation and scrolling.
  const toolbar = document.querySelector('.cv-toolbar-tabs');
  if (toolbar) {
    const sectionTabs = Array.from(toolbar.querySelectorAll('a[href^="#"]'))
      .map((link) => ({
        link,
        section: document.getElementById(link.getAttribute('href').slice(1))
      }))
      .filter((item) => item.section);

    if (sectionTabs.length) {
      const defaultTab = sectionTabs.find(({ link }) => link.hash === '#skills') || sectionTabs[0];
      let pendingSection = null;

      const setActiveSectionTab = (activeLink) => {
        sectionTabs.forEach(({ link }) => {
          if (link === activeLink) {
            link.setAttribute('aria-current', 'location');
          } else {
            link.removeAttribute('aria-current');
          }
        });
      };

      const getActivationLine = () => Math.min(Math.max(160, window.innerHeight * 0.38), 320);

      const isSectionAtActivationLine = (section) => {
        const bounds = section.getBoundingClientRect();
        const line = getActivationLine();
        return bounds.top <= line && bounds.bottom > line;
      };

      const updateActiveSectionTab = () => {
        // A click owns the selected state while the browser performs smooth scrolling.
        // This prevents the section being left from immediately stealing the highlight.
        if (pendingSection) {
          if (isSectionAtActivationLine(pendingSection)) {
            pendingSection = null;
          } else {
            return;
          }
        }

        const line = getActivationLine();
        const passedSections = sectionTabs
          .map(({ link, section }) => ({
            link,
            top: section.getBoundingClientRect().top
          }))
          .filter(({ top }) => top <= line)
          .sort((a, b) => a.top - b.top);

        // Sort by the sections' real page positions, not by toolbar link order.
        const activeLink = passedSections.length
          ? passedSections[passedSections.length - 1].link
          : defaultTab.link;

        setActiveSectionTab(activeLink);
      };

      sectionTabs.forEach(({ link, section }) => {
        link.addEventListener('click', () => {
          pendingSection = section;
          setActiveSectionTab(link);

          // If the destination is already at the activation line, no scroll lock is needed.
          if (isSectionAtActivationLine(section)) {
            pendingSection = null;
          }
        });
      });

      window.addEventListener('scroll', updateActiveSectionTab, { passive: true });
      window.addEventListener('resize', updateActiveSectionTab, { passive: true });
      window.addEventListener('hashchange', () => {
        const destination = sectionTabs.find(({ link }) => link.hash === window.location.hash);
        if (!destination) return;

        pendingSection = destination.section;
        setActiveSectionTab(destination.link);
        if (isSectionAtActivationLine(destination.section)) {
          pendingSection = null;
        }
      });

      setActiveSectionTab(defaultTab.link);
      updateActiveSectionTab();
    }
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

    // Keep the controls inert until the full page load, then throw each book into place.
    let entranceStarted = false;
    const entranceAnimations = [];
    const canRunEntrance = !prefersReducedMotion() && typeof books[0].animate === 'function';

    if (canRunEntrance) {
      scene.classList.add('is-book-intro-pending');
      stage.inert = true;
    }

    const finishBookEntrance = () => {
      entranceAnimations.forEach((animation) => animation.cancel());
      scene.classList.remove('is-book-intro-pending', 'is-book-intro-running');
      stage.inert = false;
      renderBooks();

      if (hoveredBookIndex === activeIndex && ['mouse', 'pen'].includes(hoverPointerType)) {
        schedulePageOpen(activeIndex);
      }
    };

    const startBookEntrance = () => {
      if (entranceStarted) return;
      entranceStarted = true;

      if (prefersReducedMotion() || typeof books[0].animate !== 'function') {
        scene.classList.remove('is-book-intro-pending', 'is-book-intro-running');
        stage.inert = false;
        return;
      }

      scene.classList.remove('is-book-intro-pending');
      scene.classList.add('is-book-intro-running');
      if (live) live.textContent = 'Project books arriving...';

      const entryPaths = [
        { x: -520, y: 245, z: 620, pitch: -14, yaw: 25, roll: -25 },
        { x: 510, y: -255, z: 590, pitch: 15, yaw: -26, roll: 23 },
        { x: -455, y: -300, z: 640, pitch: -17, yaw: 19, roll: 22 },
        { x: 475, y: 285, z: 610, pitch: 16, yaw: -22, roll: -23 },
        { x: -190, y: 365, z: 670, pitch: -15, yaw: 27, roll: -17 },
        { x: 205, y: -365, z: 650, pitch: 17, yaw: -28, roll: 18 }
      ];

      books.forEach((book, index) => {
        const path = entryPaths[index % entryPaths.length];
        const target = window.getComputedStyle(book);
        const targetTransform = target.transform;
        const targetOpacity = target.opacity;
        const targetFilter = target.filter;

        const launchTransform = [
          `translate3d(calc(-50% + var(--book-x, 0px) + ${path.x}px), calc(-50% + ${path.y}px), calc(var(--book-z, 0px) - ${path.z}px))`,
          `rotateX(${path.pitch}deg)`,
          `rotateY(calc(var(--book-yaw, 0deg) + ${path.yaw}deg))`,
          `rotateZ(calc(var(--book-roll, 0deg) + ${path.roll}deg))`,
          'scale(.72)'
        ].join(' ');

        const overshootTransform = [
          `translate3d(calc(-50% + var(--book-x, 0px) + ${-Math.round(path.x * .045)}px), calc(-50% - 13px), calc(var(--book-z, 0px) + 38px))`,
          `rotateX(${-path.pitch * .12}deg)`,
          `rotateY(calc(var(--book-yaw, 0deg) - ${Math.round(path.yaw * .18)}deg))`,
          `rotateZ(calc(var(--book-roll, 0deg) - ${Math.round(path.roll * .18)}deg))`,
          'scale(1.045)'
        ].join(' ');

        const animation = book.animate([
          {
            transform: launchTransform,
            opacity: 0,
            filter: 'blur(12px) brightness(1.35)',
            offset: 0
          },
          {
            transform: overshootTransform,
            opacity: 1,
            filter: 'blur(.4px) brightness(1.08)',
            offset: .72
          },
          {
            transform: targetTransform,
            opacity: targetOpacity,
            filter: targetFilter,
            offset: 1
          }
        ], {
          duration: 1040,
          delay: index * 275,
          easing: 'cubic-bezier(.16,.9,.22,1)',
          fill: 'both'
        });

        entranceAnimations.push(animation);
      });

      Promise.all(entranceAnimations.map((animation) => animation.finished.catch(() => undefined)))
        .then(finishBookEntrance);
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

    if (canRunEntrance) {
      if (document.readyState === 'complete') {
        window.requestAnimationFrame(startBookEntrance);
      } else {
        window.addEventListener('load', startBookEntrance, { once: true });
      }
    }
  });

});