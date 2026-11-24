(() => {
  const page = document.querySelector('main.tsg-recap');
  if (!page) return;

  const yearLinks = [...page.querySelectorAll('[data-recap-year]')];

  function updateEdition() {
    const target = document.getElementById(window.location.hash.slice(1));
    const edition = target?.closest('.tsg-recap-edition');
    const activeHash = edition ? `#${edition.id}` : '#terugblik-2025';
    const browsingArchive = target?.id === 'edities';
    for (const link of yearLinks) {
      if (!browsingArchive && link.hash === activeHash) {
        link.setAttribute('aria-current', 'true');
      } else {
        link.removeAttribute('aria-current');
      }
    }
  }

  window.addEventListener('hashchange', updateEdition);
  updateEdition();

  /* Section tabs */

  const header = document.querySelector('.site-header');
  const nav = page.querySelector('.tsg-recap-nav');
  const navStrip = nav?.querySelector('.tsg-recap-nav__inner');
  const navLinks = [...page.querySelectorAll('.tsg-recap-nav a[href^="#"]')];

  const sections = navLinks
    .map(link => document.getElementById(link.hash.slice(1)))
    .filter(Boolean);

  let previousActiveId;

  function updateNavigation() {
    const headerBottom = Math.max(
      0,
      Math.round(header?.getBoundingClientRect().bottom ?? 0)
    );

    const tabsHeight = Math.round(nav?.getBoundingClientRect().height ?? 0);

    page.style.setProperty('--recap-header-bottom', `${headerBottom}px`);
    page.style.setProperty('--recap-tabs-height', `${tabsHeight}px`);

    const marker = headerBottom + tabsHeight + 24;
    let activeId = '';

    for (const section of sections) {
      if (section.getBoundingClientRect().top <= marker) {
        activeId = section.id;
      }
    }

    if (activeId === previousActiveId) return;
    previousActiveId = activeId;

    let activeLink;
    for (const link of navLinks) {
      const isActive = link.hash === `#${activeId}`;
      link.classList.toggle('is-active', isActive);

      if (isActive) {
        activeLink = link;
        link.setAttribute('aria-current', 'location');
      } else {
        link.removeAttribute('aria-current');
      }
    }

    if (activeLink && navStrip && navStrip.scrollWidth > navStrip.clientWidth) {
      const tab = activeLink.getBoundingClientRect();
      const strip = navStrip.getBoundingClientRect();

      if (tab.left < strip.left || tab.right > strip.right) {
        navStrip.scrollBy({ left: tab.left - strip.left - (strip.width - tab.width) / 2 });
      }
    }
  }

  let framePending = false;

  function scheduleNavigationUpdate() {
    if (framePending) return;
    framePending = true;

    requestAnimationFrame(() => {
      framePending = false;
      updateNavigation();
    });
  }

  window.addEventListener('scroll', scheduleNavigationUpdate, { passive: true });
  window.addEventListener('hashchange', scheduleNavigationUpdate);
  window.addEventListener('resize', scheduleNavigationUpdate);
  window.addEventListener('load', scheduleNavigationUpdate);
  updateNavigation();


  /* Photo gallery — show the first eight until the visitor expands it. */

  const gallery = page.querySelector('[data-recap-gallery]');
  const moreButton = page.querySelector('[data-gallery-more]');

  if (gallery && moreButton) {
    const photos = [...gallery.querySelectorAll('.tsg-recap-gallery__item')];
    const previewCount = 8;

    function setGalleryExpanded(expanded) {
      photos.forEach((photo, index) => {
        photo.hidden = !expanded && index >= previewCount;
      });

      moreButton.setAttribute('aria-expanded', String(expanded));
      moreButton.textContent = expanded ? 'Toon minder' : 'Toon alle foto’s';
    }

    setGalleryExpanded(false);
    moreButton.hidden = photos.length <= previewCount;

    moreButton.addEventListener('click', () => {
      setGalleryExpanded(moreButton.getAttribute('aria-expanded') !== 'true');
      scheduleNavigationUpdate();
    });
  }


  /* Photo lightbox */

  const dialog = document.querySelector('[data-recap-lightbox]');
  if (!dialog || typeof dialog.showModal !== 'function') return;

  const preview = dialog.querySelector('[data-lightbox-image]');
  const counter = dialog.querySelector('[data-lightbox-count]');
  const closeButton = dialog.querySelector('.tsg-recap-lightbox__close');
  const prevButton = dialog.querySelector('.tsg-recap-lightbox__prev');
  const nextButton = dialog.querySelector('.tsg-recap-lightbox__next');

  if (!preview || !counter || !closeButton || !prevButton || !nextButton) return;

  let photos = [];
  let currentIndex = 0;
  let opener = null;

  function showPhoto(index) {
    if (!photos.length) return;

    currentIndex = (index + photos.length) % photos.length;

    const photo = photos[currentIndex];
    preview.src = photo.dataset.recapImage;
    preview.alt = photo.querySelector('img')?.alt || 'Foto van het Tilburgs Sportgala';
    counter.textContent = `${currentIndex + 1} / ${photos.length}`;
  }

  page.addEventListener('click', event => {
    const trigger = event.target.closest('[data-recap-image]');
    if (!trigger) return;

    const section = trigger.closest('.tsg-recap-section');
    if (!section) return;

    photos = [...section.querySelectorAll('[data-recap-image]')];
    const index = photos.indexOf(trigger);
    if (index < 0) return;

    event.preventDefault();
    opener = trigger;
    showPhoto(index);
    dialog.showModal();
    closeButton.focus();
  });

  closeButton.addEventListener('click', () => dialog.close());
  prevButton.addEventListener('click', () => showPhoto(currentIndex - 1));
  nextButton.addEventListener('click', () => showPhoto(currentIndex + 1));

  dialog.addEventListener('click', event => {
    if (event.target === dialog) dialog.close();
  });

  dialog.addEventListener('keydown', event => {
    if (event.key === 'ArrowLeft') {
      event.preventDefault();
      showPhoto(currentIndex - 1);
    }

    if (event.key === 'ArrowRight') {
      event.preventDefault();
      showPhoto(currentIndex + 1);
    }
  });

  dialog.addEventListener('close', () => {
    opener?.focus({ preventScroll: true });
  });
})();

(() => {
    if (!document.getElementById('winnaars-2025')) return;
    if (!('IntersectionObserver' in window)) return;

    const groups = [
        ['#after-movie .tsg-recap-heading', 0],
        ['#winnaars-2025 .tsg-recap-feature-winner', 0],
        ['#winnaars-2025 .tsg-recap-winner-card', 55],
        ['#leeuwenmoed-prijs .tsg-leeuwenmoed-photo', 0],
        ['#fotos-van-de-avond .tsg-recap-gallery__item', 40],
    ];

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(({ target, isIntersecting }) => {
            if (!isIntersecting) return;

            target.classList.add('tsg-recap-reveal');
            observer.unobserve(target);
        });
    }, { threshold: 0.15 });

    groups.forEach(([selector, delay]) => {
        document.querySelectorAll(selector).forEach((element, index) => {
            element.style.setProperty('--recap-reveal-delay', `${(index % 4) * delay}ms`);
            observer.observe(element);
        });
    });
})();