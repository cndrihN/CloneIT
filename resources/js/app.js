// Small interactions for the independently branded CloneIT experience.
document.addEventListener('DOMContentLoaded', () => {

  // Follow the device theme by default; the header switch can explicitly override it.
  const systemTheme = window.matchMedia('(prefers-color-scheme: dark)');
  const themeColorMeta = document.querySelector('meta[name="theme-color"]');
  const themeChoices = Array.from(document.querySelectorAll('[data-theme-choice]'));
  let savedTheme = null;

  try {
    const storedTheme = window.localStorage.getItem('cv-theme');
    if (storedTheme === 'light' || storedTheme === 'dark') savedTheme = storedTheme;
  } catch (_) {
    // Continue with the system appearance when browser storage is unavailable.
  }

  const applyTheme = (theme) => {
    const dark = theme === 'dark';
    document.documentElement.dataset.colorScheme = dark ? 'dark' : 'light';
    document.documentElement.style.colorScheme = dark ? 'dark' : 'light';
    themeChoices.forEach((button) => {
      button.setAttribute('aria-pressed', String(button.dataset.themeChoice === theme));
    });
    if (themeColorMeta) {
      themeColorMeta.setAttribute('content', dark ? '#080b0c' : '#f8faf9');
    }
  };

  applyTheme(savedTheme || (systemTheme.matches ? 'dark' : 'light'));
  themeChoices.forEach((button) => {
    button.addEventListener('click', () => {
      const selectedTheme = button.dataset.themeChoice;
      if (selectedTheme !== 'light' && selectedTheme !== 'dark') return;
      savedTheme = selectedTheme;
      try {
        window.localStorage.setItem('cv-theme', selectedTheme);
      } catch (_) {
        // The current page still updates even when storage is unavailable.
      }
      applyTheme(selectedTheme);
    });
  });

  const applySystemTheme = (event) => {
    if (savedTheme === null) applyTheme(event.matches ? 'dark' : 'light');
  };
  if (typeof systemTheme.addEventListener === 'function') {
    systemTheme.addEventListener('change', applySystemTheme);
  } else if (typeof systemTheme.addListener === 'function') {
    systemTheme.addListener(applySystemTheme);
  }

  // Build the alpine nature globe from 16 individually masked SVG puzzle tiles.
  document.querySelectorAll('[data-cv-puzzle-world]').forEach((world, worldIndex) => {
    const imageUrl = world.dataset.image;
    if (!imageUrl) return;

    const NS = 'http://www.w3.org/2000/svg';
    const svg = document.createElementNS(NS, 'svg');
    const view = { width: 560, height: 520, x: 62, y: 42, size: 436, columns: 4, rows: 4 };
    const cell = view.size / view.columns;
    const prefix = `cv-world-${worldIndex}`;
    const uid = (name) => `${prefix}-${name}`;
    const signFor = (a, b) => ((a + b) % 2 === 0 ? 1 : -1);
    const fmt = (value) => Number(value.toFixed(2));

    const pointOn = (x, y, dx, dy, t, normal = 0) => {
      const length = Math.hypot(dx, dy);
      const nx = dy / length;
      const ny = -dx / length;
      return { x: x + dx * t + nx * normal, y: y + dy * t + ny * normal };
    };

    const appendEdge = (commands, x, y, dx, dy, sign) => {
      const endX = x + dx;
      const endY = y + dy;
      if (!sign) {
        commands.push(`L ${fmt(endX)} ${fmt(endY)}`);
        return;
      }
      const depth = 15.5 * sign;
      const a = pointOn(x, y, dx, dy, .35);
      const b = pointOn(x, y, dx, dy, .405, depth * .22);
      const c = pointOn(x, y, dx, dy, .445, depth);
      const d = pointOn(x, y, dx, dy, .555, depth);
      const e = pointOn(x, y, dx, dy, .595, depth * .22);
      const f = pointOn(x, y, dx, dy, .65);
      commands.push(
        `L ${fmt(a.x)} ${fmt(a.y)}`,
        `C ${fmt(b.x)} ${fmt(b.y)} ${fmt(c.x)} ${fmt(c.y)} ${fmt(d.x)} ${fmt(d.y)}`,
        `C ${fmt(e.x)} ${fmt(e.y)} ${fmt(f.x)} ${fmt(f.y)} ${fmt(f.x)} ${fmt(f.y)}`,
        `L ${fmt(endX)} ${fmt(endY)}`
      );
    };

    const piecePath = (row, col) => {
      const x = view.x + col * cell;
      const y = view.y + row * cell;
      const top = row === 0 ? 0 : signFor(row, col);
      const right = col === view.columns - 1 ? 0 : signFor(row, col + 1);
      const bottom = row === view.rows - 1 ? 0 : -signFor(row + 1, col);
      const left = col === 0 ? 0 : -signFor(row, col);
      const commands = [`M ${fmt(x)} ${fmt(y)}`];
      appendEdge(commands, x, y, cell, 0, top);
      appendEdge(commands, x + cell, y, 0, cell, right);
      appendEdge(commands, x + cell, y + cell, -cell, 0, bottom);
      appendEdge(commands, x, y + cell, 0, -cell, left);
      commands.push('Z');
      return commands.join(' ');
    };

    const pieces = [];
    const clips = [];
    let index = 0;
    for (let row = 0; row < view.rows; row += 1) {
      for (let col = 0; col < view.columns; col += 1) {
        const d = piecePath(row, col);
        const id = uid(`piece-${index}`);
        clips.push(`<clipPath id="${id}"><path d="${d}"/></clipPath>`);
        const delay = index * 118;
        const dropX = ((col - 1.5) * 11 + (row % 2 ? 13 : -9));
        const dropY = -(112 + ((row + col) % 3) * 22);
        const rotation = ((index % 2) ? 1 : -1) * (7 + (index % 4) * 2.5);
        pieces.push(`
          <g class="cv-puzzle-piece" style="--piece-delay:${delay}ms;--drop-x:${dropX}px;--drop-y:${dropY}px;--drop-rotation:${rotation}deg" filter="url(#${uid('piece-shadow')})">
            <g clip-path="url(#${id})">
              <use href="#${uid('landscape-image')}" xlink:href="#${uid('landscape-image')}"/>
            </g>
            <path class="cv-puzzle-piece-edge-shadow" d="${d}"/>
            <path class="cv-puzzle-piece-edge" d="${d}"/>
          </g>`);
        index += 1;
      }
    }

    svg.setAttribute('viewBox', `0 0 ${view.width} ${view.height}`);
    svg.setAttribute('role', 'presentation');
    svg.setAttribute('focusable', 'false');
    svg.innerHTML = `
      <defs>
        <clipPath id="${uid('sphere-clip')}"><circle cx="280" cy="260" r="218"/></clipPath>
        <image id="${uid('landscape-image')}" href="${imageUrl}" x="${view.x}" y="${view.y}" width="${view.size}" height="${view.size}" preserveAspectRatio="xMidYMid slice"/>
        ${clips.join('')}
        <filter id="${uid('piece-shadow')}" x="-28%" y="-28%" width="156%" height="170%">
          <feGaussianBlur in="SourceAlpha" stdDeviation="3.2" result="blur"/>
          <feOffset in="blur" dx="0" dy="4" result="offsetBlur"/>
          <feComponentTransfer in="offsetBlur" result="shadow"><feFuncA type="linear" slope=".34"/></feComponentTransfer>
          <feMerge><feMergeNode in="shadow"/><feMergeNode in="SourceGraphic"/></feMerge>
        </filter>
        <radialGradient id="${uid('globe-shade')}" cx="30%" cy="22%" r="82%">
          <stop offset="0" stop-color="#ffffff" stop-opacity=".24"/>
          <stop offset=".56" stop-color="#ffffff" stop-opacity=".015"/>
          <stop offset="1" stop-color="#06151d" stop-opacity=".43"/>
        </radialGradient>
        <linearGradient id="${uid('globe-gloss')}" x1="0" y1="0" x2="1" y2="1">
          <stop offset="0" stop-color="#ffffff" stop-opacity=".29"/>
          <stop offset=".22" stop-color="#ffffff" stop-opacity=".035"/>
          <stop offset=".62" stop-color="#ffffff" stop-opacity="0"/>
          <stop offset="1" stop-color="#071923" stop-opacity=".16"/>
        </linearGradient>
      </defs>
      <circle cx="280" cy="260" r="220" fill="#d8f3e2" opacity=".8"/>
      <g clip-path="url(#${uid('sphere-clip')})">
        ${pieces.join('')}
        <circle class="cv-puzzle-globe-highlight" cx="280" cy="260" r="218" fill="url(#${uid('globe-shade')})"/>
        <circle class="cv-puzzle-globe-highlight" cx="280" cy="260" r="218" fill="url(#${uid('globe-gloss')})"/>
      </g>
      <circle cx="280" cy="260" r="218" fill="none" stroke="rgba(255,255,255,.76)" stroke-width="3"/>
      <circle cx="280" cy="260" r="222" fill="none" stroke="rgba(34,197,94,.23)" stroke-width="1.5"/>
    `;

    world.appendChild(svg);
    const preload = new window.Image();
    preload.decoding = 'async';
    preload.onload = () => {
      window.requestAnimationFrame(() => world.classList.add('is-puzzle-ready'));
    };
    preload.onerror = () => {
      // Keep the globe silhouette and its fallback surface visible if the image host fails.
      world.classList.add('is-puzzle-fallback');
    };
    preload.src = imageUrl;
    if (preload.complete && preload.naturalWidth > 0) {
      world.classList.add('is-puzzle-ready');
    }
  });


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