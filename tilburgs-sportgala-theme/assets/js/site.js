
/* ========================================
   SPORTGALA — MOBILE NAVIGATION
======================================== */

(() => {
    const nav = document.querySelector('#main-navigation');
    const toggle = document.querySelector('.menu-toggle');

    if (!nav || !toggle) return;

    const desktop = window.matchMedia('(min-width: 1200px)');
    const desktopHover = window.matchMedia(
        '(min-width: 1200px) and (hover: hover) and (pointer: fine)'
    );

    const submenus = Array.from(
        nav.querySelectorAll('.nav-links > .menu-item-has-children')
    ).flatMap((item, index) => {
        const link = item.querySelector(':scope > a');
        const panel = item.querySelector(':scope > .sub-menu');
        if (!link || !panel) return [];

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'nav-submenu-toggle';
        button.setAttribute('aria-label', `Submenu: ${link.textContent.trim()}`);

        panel.id = `main-navigation-submenu-${index + 1}`;
        button.setAttribute('aria-controls', panel.id);

        // WordPress can mark multiple section links as the current page.
        panel.querySelectorAll('a[href*="#"]').forEach(sectionLink => {
            if (!sectionLink.hash || sectionLink.origin !== window.location.origin
                || sectionLink.pathname !== window.location.pathname) return;

            sectionLink.removeAttribute('aria-current');
            sectionLink.parentElement.classList.remove('current-menu-item', 'current_page_item');
        });

        function setOpen(open) {
            if (open && desktop.matches) {
                const header = item.closest('.site-header');
                const gap = header.getBoundingClientRect().bottom
                    - item.getBoundingClientRect().bottom + 6;

                item.style.setProperty('--submenu-gap', `${Math.max(6, gap)}px`);
            }

            panel.hidden = !open;
            button.setAttribute('aria-expanded', String(open));
        }

        link.after(button);
        setOpen(false);

        button.addEventListener('click', () => {
            const open = panel.hidden;
            closeSubmenus();
            setOpen(open);
        });

        let closeTimer;

        item.addEventListener('pointerenter', event => {
            if (!desktopHover.matches || event.pointerType === 'touch') return;

            window.clearTimeout(closeTimer);
            closeSubmenus();
            setOpen(true);
        });

        item.addEventListener('pointerleave', event => {
            if (!desktopHover.matches || event.pointerType === 'touch') return;

            // Give the pointer time to cross the gap below “Over ons”.
            closeTimer = window.setTimeout(() => {
                if (!item.contains(document.activeElement)) {
                    setOpen(false);
                }
            }, 180);
        });

        item.addEventListener('focusout', event => {
            if (!item.contains(event.relatedTarget) && !item.matches(':hover')) {
                setOpen(false);
            }
        });

        return [{ item, panel, button, setOpen }];
    });

    nav.classList.add('has-submenu-controls');

    function closeSubmenus() {
        submenus.forEach(({ setOpen }) => setOpen(false));
    }

    nav.addEventListener('keydown', event => {
        if (event.key !== 'Escape') return;

        const current = submenus.find(
            ({ item, panel }) => !panel.hidden && item.contains(event.target)
        );
        if (!current) return;

        event.stopPropagation();
        current.setOpen(false);
        current.button.focus();
    });

    document.addEventListener('click', event => {
        if (!submenus.some(({ item }) => item.contains(event.target))) {
            closeSubmenus();
        }
    });

    function closeMenu() {
        closeSubmenus();
        nav.classList.remove('is-open');
        toggle.classList.remove('is-open');

        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Open navigatie');
    }

    toggle.addEventListener('click', () => {
        const open = !nav.classList.contains('is-open');
        if (!open) {
            closeMenu();
            return;
        }

        nav.classList.add('is-open');
        toggle.classList.add('is-open');
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Sluit navigatie');
    });

    nav.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && nav.classList.contains('is-open')) {
            closeMenu();
            toggle.focus();
        }
    });

    desktop.addEventListener('change', closeMenu);
})();


/* ========================================
   HEADER — SCROLL STATE
======================================== */

(() => {
    const header = document.querySelector('.site-header');

    if (!header) return;

    function updateHeader() {
        header.classList.toggle(
            'is-scrolled',
            window.scrollY > 40
        );
    }

    window.addEventListener('scroll', updateHeader, {
        passive: true
    });

    updateHeader();
})();


/* ========================================
   SCROLL PROGRESS TRACKER
======================================== */

(() => {
    const progressBar = document.querySelector(
        '.site-progress__fill'
    );

    if (!progressBar) return;

    let ticking = false;

    function updateProgress() {
        const scrollableHeight =
            document.documentElement.scrollHeight -
            window.innerHeight;

        const progress = scrollableHeight > 0
            ? Math.min(
                100,
                Math.max(
                    0,
                    (window.scrollY / scrollableHeight) * 100
                )
            )
            : 0;

        progressBar.style.width = `${progress}%`;

        progressBar.classList.toggle(
            'is-active',
            progress > 0
        );

        ticking = false;
    }

    function requestProgressUpdate() {
        if (ticking) return;

        ticking = true;
        requestAnimationFrame(updateProgress);
    }

    window.addEventListener(
        'scroll',
        requestProgressUpdate,
        { passive: true }
    );

    window.addEventListener(
        'resize',
        requestProgressUpdate
    );

    window.addEventListener(
        'load',
        requestProgressUpdate
    );

    updateProgress();
})();


/* ========================================
   AWARD SHOWCASE — SCROLL REVEAL
======================================== */

(() => {
    function initCategoryReveal() {
        const elements = document.querySelectorAll(
            '.categories .section-heading, ' +
            '.categories .category-card--featured'
        );

        if (!elements.length) return;

        if (
            !('IntersectionObserver' in window) ||
            window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches
        ) {
            return;
        }

        const observer = new IntersectionObserver(
            entries => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;

                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                });
            },
            {
                threshold: 0.12,
                rootMargin: '0px 0px -6% 0px'
            }
        );

        elements.forEach(element => {
            element.dataset.reveal = 'ready';
            observer.observe(element);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initCategoryReveal
        );
    } else {
        initCategoryReveal();
    }
})();


/* ========================================
   GOLDEN SPOTLIGHT — INTERACTIVE SHOWCASE
======================================== */

(() => {

    function initSpotlight() {

        const navigation = document.querySelector(
            '.spotlight-categories'
        );

        const feature = document.querySelector(
            '.spotlight-feature'
        );

        if (!navigation || !feature) return;

        const buttons = [
            ...navigation.querySelectorAll(
                '.spotlight-category[data-spotlight]'
            )
        ];

        const photo = feature.querySelector(':scope > img');
        const eyebrow = feature.querySelector(
            '.spotlight-eyebrow'
        );
        const title = feature.querySelector('h3');
        const description = feature.querySelector(
            '.spotlight-description'
        );

        if (!photo || !eyebrow || !title || !description) {
            return;
        }

        // WordPress theme image directory
        const imageFolder = new URL('./', photo.src);


        /* ====================================
           CATEGORY CONTENT
        ==================================== */

        const categories = {

            individual: {
                label: 'INDIVIDUELE SPORTPRESTATIE',
                title: 'Doorzetters in de',
                accent: 'spotlight',
                description:
                    'Bijzondere sporters die met talent, hard werken en passie het verschil maken.',
                image: 'category-individual.webp'
            },

            adapted: {
                label: 'SPORTER MET BEPERKING',
                title: 'Sport zonder',
                accent: 'grenzen',
                description:
                    'Een podium voor bijzondere sportprestaties waarin doorzettingsvermogen centraal staat.',
                image: 'category-adapted.webp'

            },

            team: {
                label: 'SPORTTEAM / PLOEG',
                title: 'Samen',
                accent: 'sterker',
                description:
                    'Teams die elkaar versterken, grenzen verleggen en bijzondere prestaties neerzetten.',
                image: 'category-team.webp'
            },

            youth: {
                label: 'JEUGDSPORT',
                title: 'Talent van',
                accent: 'morgen',
                description:
                    'Jonge sporters met ambitie, passie en een prachtige toekomst voor zich.',
                
                image: 'category-youth.webp'

            },

            volunteer: {
                label: 'SPORTVRIJWILLIGER',
                title: 'Mensen maken',
                accent: 'sport',
                description:
                    'De onmisbare vrijwilligers die met hun inzet de Tilburgse sportwereld laten groeien.',
                image: 'category-volunteer.webp'
            },

            club: {
                label: 'SPORTVERENIGING',
                title: 'Een stad,',
                accent: 'één team',
                description:
                    'Verenigingen die mensen verbinden en Tilburg iedere dag in beweging brengen.',
                image: 'category-club.webp'
            }
        };


        /* ====================================
           SIDE PREVIEWS
        ==================================== */



// Follow the exact order of our six category buttons
const previewOrder = buttons.map(
    button => button.dataset.spotlight
);



        const leftPreview = document.querySelector(
            '.spotlight-preview--left'
        );

        const rightPreview = document.querySelector(
            '.spotlight-preview--right'
        );
        
/* ========================================
   CAROUSEL CONTROLS
======================================== */

const controls = document.querySelector(
    '.spotlight-controls'
);

const previousArrow = controls?.querySelector(
    '.spotlight-arrow--prev'
);

const nextArrow = controls?.querySelector(
    '.spotlight-arrow--next'
);

const counter = controls?.querySelector(
    '.spotlight-counter'
);

const dotsContainer = controls?.querySelector(
    '.spotlight-page-dots'
);

const dotButtons = [];

// Generate one indicator for every category
if (dotsContainer) {
    previewOrder.forEach((key, index) => {
        const dot = document.createElement('button');

        dot.type = 'button';
        dot.className = 'spotlight-page-dot';
        dot.dataset.spotlightTarget = key;

        dot.setAttribute(
            'aria-label',
            `${categories[key].label} — ${index + 1} van ${previewOrder.length}`
        );

        dotButtons.push(dot);
        dotsContainer.appendChild(dot);
    });
}



        /* Update image or show placeholder */
        function updateImage(image, filename) {
            if (!image) return;

            if (filename) {
                image.src = new URL(
                    filename,
                    imageFolder
                ).href;

                image.hidden = false;
            } else {
                image.hidden = true;
            }
        }


        /* Update a small side card */
        function updatePreview(card, key) {
            if (!card) return;

            const category = categories[key];

            if (!category) return;
            
            card.dataset.category = key;


            const image = card.querySelector('img');

            const label = card.querySelector(
                '.spotlight-preview-content span'
            );

            const heading = card.querySelector(
                '.spotlight-preview-content h3'
            );

            const trigger = card.querySelector(
                '.spotlight-preview-trigger'
            );

            updateImage(image, category.image);

            if (label) {
                label.textContent = category.label;
            }

            if (heading) {
                heading.textContent =
                    `${category.title} ${category.accent}`;
            }

            if (trigger) {
                trigger.dataset.spotlightTarget = key;

                trigger.setAttribute(
                    'aria-label',
                    `Bekijk ${category.label.toLowerCase()}`
                );
            }
        }


        /* Determine the previous and next categories */
        function updateSidePreviews(activeKey) {

            const index = previewOrder.indexOf(activeKey);

            if (index === -1) return;

            const previous = previewOrder[
                (index - 1 + previewOrder.length) %
                previewOrder.length
            ];

            const next = previewOrder[
                (index + 1) % previewOrder.length
            ];

            updatePreview(leftPreview, previous);
            updatePreview(rightPreview, next);
        }


        /* ====================================
           SELECT CATEGORY
        ==================================== */
        const spotlightButton = feature.querySelector('.spotlight-button[data-nomination-url]');
const nominationTargets = {
    individual: '#individuele-sporter',
    adapted: '#individuele-sporter',
    team: '#sportploeg',
    youth: '#jeugdsport-stimuleringsprijs',
    volunteer: '#sportvrijwilliger',
    club: '#sportvereniging',
};

        function selectCategory(button) {

            const key = button.dataset.spotlight;
            const category = categories[key];

            if (!category) return;
            
            feature.dataset.category = key;
            if (spotlightButton && nominationTargets[key]) {
    spotlightButton.href = spotlightButton.dataset.nominationUrl + nominationTargets[key];

    spotlightButton.querySelector('[data-spotlight-label]').textContent =
        key === 'club' ? 'Bekijk de voorwaarden' : 'Meld een prestatie aan';
}


            // Update active category buttons
            buttons.forEach(item => {
                const active = item === button;

                item.classList.toggle(
                    'is-active',
                    active
                );

                item.setAttribute(
                    'aria-pressed',
                    String(active)
                );
            });

            // Update featured category label
            eyebrow.textContent = category.label;

            // Update description
            description.textContent =
                category.description;

            // Update title with golden accent
            const accent = document.createElement('em');
            accent.textContent = category.accent;

            title.replaceChildren(
                document.createTextNode(category.title),
                document.createElement('br'),
                accent
            );

            // Update the featured image
            updateImage(photo, category.image);

            // Update the two neighbouring cards
            updateSidePreviews(key);

// Update carousel counter
const currentIndex = previewOrder.indexOf(key);

if (counter) {
    counter.textContent =
        `${String(currentIndex + 1).padStart(2, '0')} / ` +
        `${String(previewOrder.length).padStart(2, '0')}`;
}

// Update golden indicator dots
dotButtons.forEach(dot => {
    const active = dot.dataset.spotlightTarget === key;

    dot.classList.toggle('is-active', active);
    dot.setAttribute('aria-pressed', String(active));
});

            
// Restart the entrance animation when switching
const animatedCards = [
    feature,
    leftPreview,
    rightPreview
].filter(Boolean);

animatedCards.forEach(card => {
    card.classList.remove('spotlight-refresh');
});

// Restart CSS animations
void feature.offsetWidth;

animatedCards.forEach(card => {
    card.classList.add('spotlight-refresh');
});

        }


        /* ====================================
           CATEGORY BUTTON EVENTS
        ==================================== */

        buttons.forEach(button => {
            button.addEventListener('click', () => {
                selectCategory(button);
            });
        });

/* Previous / next navigation */
function moveSpotlight(direction) {
    const current = navigation.querySelector(
        '.spotlight-category.is-active'
    );

    const currentIndex = previewOrder.indexOf(
        current?.dataset.spotlight
    );

    const nextIndex = (
        currentIndex + direction + previewOrder.length
    ) % previewOrder.length;

    const target = buttons.find(
        button =>
            button.dataset.spotlight === previewOrder[nextIndex]
    );

    if (target) {
        selectCategory(target);
    }
}

previousArrow?.addEventListener('click', () => {
    moveSpotlight(-1);
});

nextArrow?.addEventListener('click', () => {
    moveSpotlight(1);
});

/* Clickable pagination dots */
dotButtons.forEach(dot => {
    dot.addEventListener('click', () => {
        const target = buttons.find(
            button =>
                button.dataset.spotlight ===
                dot.dataset.spotlightTarget
        );

        if (target) {
            selectCategory(target);
        }
    });
});

// Reveal the controls once everything is connected
if (controls && buttons.length > 0) {
    controls.hidden = false;
}


        /* ====================================
           CLICKABLE SIDE PREVIEWS
        ==================================== */

        [leftPreview, rightPreview].forEach(card => {

            if (!card) return;

            const trigger = card.querySelector(
                '.spotlight-preview-trigger'
            );

            if (!trigger) return;

            trigger.addEventListener('click', () => {

                const key =
                    trigger.dataset.spotlightTarget;

                const matchingButton = buttons.find(
                    button =>
                        button.dataset.spotlight === key
                );

                if (matchingButton) {
                    selectCategory(matchingButton);
                }
            });
        });


        /* ====================================
           INITIALIZE SPOTLIGHT
        ==================================== */

        const initialButton =
            buttons.find(
                button =>
                    button.classList.contains('is-active')
            ) || buttons[0];

        if (initialButton) {
            selectCategory(initialButton);
        }

    }


    // Initialize after the HTML has loaded
    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initSpotlight
        );
    } else {
        initSpotlight();
    }

})();


/* ========================================
   SPORTGALA — SFEER GALLERY A
======================================== */

(() => {
    function initSfeerGallery() {
        const section = document.querySelector(
            '.recap--gallery-a'
        );

        if (!section) return;

        const video = section.querySelector('.recap-a__video');

        const reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        /* Play video only when visible */
        if (
            video &&
            !reducedMotion &&
            'IntersectionObserver' in window
        ) {
            let inView = false;

            const videoObserver = new IntersectionObserver(
                entries => {
                    inView = entries[0].isIntersecting;

                    if (inView && !document.hidden) {
                        video.play().catch(() => {});
                    } else {
                        video.pause();
                    }
                },
                { threshold: 0.35 }
            );

            videoObserver.observe(video);

            document.addEventListener(
                'visibilitychange',
                () => {
                    if (document.hidden) {
                        video.pause();
                    } else if (inView) {
                        video.play().catch(() => {});
                    }
                }
            );
        }

        /* Photo lightbox */
        const dialog = section.querySelector(
            '.recap-a__lightbox'
        );

        const lightboxImage = dialog?.querySelector(
            '.recap-a__lightbox-image'
        );

        const lightboxTitle = dialog?.querySelector(
            '#recap-lightbox-title'
        );

        const closeButton = dialog?.querySelector(
            '.recap-a__close'
        );

        section.querySelectorAll('.recap-a__photo').forEach(
            button => {
                button.addEventListener('click', () => {
                    if (!dialog || !lightboxImage) return;

                    lightboxImage.src = button.dataset.image;
                    lightboxImage.alt = button.dataset.alt || '';

                    if (lightboxTitle) {
                        lightboxTitle.textContent =
                            button.dataset.caption || '';
                    }

                    if (typeof dialog.showModal === 'function') {
                        dialog.showModal();
                        closeButton?.focus();
                    } else {
                        window.open(
                            button.dataset.image,
                            '_blank',
                            'noopener,noreferrer'
                        );
                    }
                });
            }
        );

        closeButton?.addEventListener('click', () => {
            dialog.close();
        });

        dialog?.addEventListener('click', event => {
            if (event.target === dialog) {
                dialog.close();
            }
        });

        /* Clear the loaded photo after closing */
        dialog?.addEventListener('close', () => {
            if (lightboxImage) {
                lightboxImage.removeAttribute('src');
            }
        });

        /* Gentle scroll entrance */
        if (
            !reducedMotion &&
            'IntersectionObserver' in window
        ) {
            const elements = section.querySelectorAll(
                '.recap-a__heading, .recap-a__photo'
            );

            const revealObserver = new IntersectionObserver(
                entries => {
                    entries.forEach(entry => {
                        if (!entry.isIntersecting) return;

                        entry.target.classList.add('is-visible');
                        revealObserver.unobserve(entry.target);
                    });
                },
                {
                    threshold: 0.12,
                    rootMargin: '0px 0px -5% 0px'
                }
            );

            elements.forEach(element => {
                element.dataset.reveal = 'ready';
                revealObserver.observe(element);
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initSfeerGallery
        );
    } else {
        initSfeerGallery();
    }
})();


/* ========================================
   SFEER — CONCEPT B: VIDEO CONTROLS
======================================== */

(() => {
    function initCinema() {
        const section = document.querySelector(
            '.recap--cinema-b'
        );

        if (!section) return;

        const video = section.querySelector('.sfeer-b__video');
        const toggle = section.querySelector(
            '.sfeer-b__play-toggle'
        );

        if (!video || !toggle) return;

        const icon = toggle.querySelector('span:first-child');
        const label = toggle.querySelector(
            '.sfeer-b__play-label'
        );

        const motionQuery = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        );

        const source = video.querySelector('source[data-src]');
        const canObserve = 'IntersectionObserver' in window;
        let isVisible = !canObserve;
        let userPaused = false;

        function syncButton() {
            const playing = !video.paused;

            if (icon) {
                icon.textContent = playing ? 'Ⅱ' : '▶';
            }

            if (label) {
                label.textContent = playing
                    ? 'Pauzeer video'
                    : 'Speel video';
            }

            toggle.setAttribute(
                'aria-label',
                playing ? 'Pauzeer video' : 'Speel video'
            );
        }

        function updatePlayback() {
            if (
                motionQuery.matches ||
                document.hidden ||
                !isVisible ||
                userPaused
            ) {
                video.pause();
            } else {
                if (source && !source.hasAttribute('src')) {
                    source.src = source.dataset.src;
                    video.load();
                }

                video.play().catch(syncButton);
            }
        }

        video.addEventListener('play', syncButton);
        video.addEventListener('pause', syncButton);

        toggle.addEventListener('click', () => {
            userPaused = !video.paused;
            updatePlayback();
        });

        if (canObserve) {
            const observer = new IntersectionObserver(
                ([entry]) => {
                    isVisible = entry.intersectionRatio >= 0.2;
                    updatePlayback();
                },
                { threshold: 0.2 }
            );

            observer.observe(section);
        }

        document.addEventListener(
            'visibilitychange',
            updatePlayback
        );

        motionQuery.addEventListener?.(
            'change',
            updatePlayback
        );

        // Enable control after successful initialization
        section.classList.add('sfeer-b--ready');
        toggle.hidden = motionQuery.matches;

        motionQuery.addEventListener?.('change', () => {
            toggle.hidden = motionQuery.matches;
        });

        updatePlayback();
        syncButton();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initCinema);
    } else {
        initCinema();
    }
})();


/* ========================================
   SFEER B — STICKY SCROLL STORYTELLING
======================================== */

(() => {
    const section = document.querySelector(
        '.recap--cinema-b'
    );

    if (!section) return;

    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    const clamp = value =>
        Math.max(0, Math.min(1, value));

    // Smooth animation curve
    const smooth = value => {
        const t = clamp(value);
        return t * t * (3 - 2 * t);
    };

    let ticking = false;

    function updateScroll() {
        ticking = false;

        if (reducedMotion.matches) {
            section.style.setProperty('--sfeer-opacity', '1');
            section.style.setProperty('--sfeer-offset', '0px');
            section.style.setProperty('--sfeer-scale', '1');
            section.style.setProperty('--sfeer-brightness', '1');
            return;
        }

        const rect = section.getBoundingClientRect();
        const viewport = window.innerHeight;

        /* Reveal as the section enters the screen */
        const entering = smooth(
            (viewport - rect.top) / (viewport * 0.85)
        );

        /* Progress during the sticky scrolling period */
        const scrollDistance = Math.max(
            1,
            section.offsetHeight - viewport
        );

        const progress = clamp(
            -rect.top / scrollDistance
        );

        /* Fade heading while the video stays visible */
        const fadeOut = smooth(
            (progress - 0.12) / 0.65
        );

        const opacity = entering * (1 - fadeOut);

        const offset =
            (1 - entering) * 50 -
            fadeOut * 65;

        /* Subtle zoom and lighting changes */
        const scale =
            1.06 -
            entering * 0.06 +
            progress * 0.045;

        const brightness =
            0.78 +
            entering * 0.22 -
            progress * 0.05;

        section.style.setProperty(
            '--sfeer-opacity',
            opacity.toFixed(3)
        );

        section.style.setProperty(
            '--sfeer-offset',
            `${offset.toFixed(1)}px`
        );

        section.style.setProperty(
            '--sfeer-scale',
            scale.toFixed(3)
        );

        section.style.setProperty(
            '--sfeer-brightness',
            brightness.toFixed(3)
        );
    }

    function requestUpdate() {
        if (ticking) return;

        ticking = true;
        requestAnimationFrame(updateScroll);
    }

    window.addEventListener('scroll', requestUpdate, {
        passive: true
    });

    window.addEventListener('resize', requestUpdate);

    reducedMotion.addEventListener?.(
        'change',
        requestUpdate
    );

    updateScroll();
})();


/* ========================================
   SPORTGALA — SCOREBOARD ANIMATION
======================================== */

(() => {
    const glyphs = {
        "0": [
            "11111",
            "10001",
            "10001",
            "10001",
            "10001",
            "10001",
            "11111"
        ],
        "1": [
            "00100",
            "01100",
            "00100",
            "00100",
            "00100",
            "00100",
            "01110"
        ],
        "2": [
            "11111",
            "00001",
            "00001",
            "11111",
            "10000",
            "10000",
            "11111"
        ],
        "3": [
            "11111",
            "00001",
            "00001",
            "01111",
            "00001",
            "00001",
            "11111"
        ]
    };

    function initScoreboard() {
        const section = document.querySelector(".gala-scoreboard");
        if (!section) return;

        const screens = section.querySelectorAll("[data-score]");

        screens.forEach(screen => {
            const number = screen.dataset.score || "";
            const fragment = document.createDocumentFragment();

            for (const char of number) {
                const rows = glyphs[char];
                if (!rows) continue;

                const digit = document.createElement("span");
                digit.className = "gala-scoreboard__digit";

                for (const row of rows) {
                    for (const bit of row) {
                        const dot = document.createElement("span");

                        dot.className = "gala-scoreboard__dot";

                        if (bit === "1") {
                            dot.classList.add("is-on");
                        }

                        digit.appendChild(dot);
                    }
                }

                fragment.appendChild(digit);
            }

            screen.replaceChildren(fragment);
        });

        section.classList.add("has-leds");
const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
const stage = section.querySelector('.gala-scoreboard__stage') || section;

if (motion.matches || !('IntersectionObserver' in window)) {
    section.classList.add('is-lit');
    return;
}

let replayTimer;

function replay() {
    if (motion.matches || document.hidden) return;

    section.classList.remove('is-lit');
    void section.offsetWidth;
    section.classList.add('is-lit');
}

const observer = new IntersectionObserver(([entry]) => {
    window.clearInterval(replayTimer);

    if (entry.intersectionRatio < .25) return;

    replay();
    replayTimer = window.setInterval(replay, 15000);
}, { threshold: .25 });

observer.observe(stage);
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initScoreboard);
    } else {
        initScoreboard();
    }
})();


/* ========================================
   ABOUT — TITLE STAR REVEAL
======================================== */

(() => {
    const section = document.querySelector(
        ".about--feature"
    );

    if (!section) return;

    // Reduced motion: display the star without animation.
    if (window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    ).matches) {
        return;
    }

    if (!("IntersectionObserver" in window)) return;

    section.classList.add("about-star-waiting");

    const observer = new IntersectionObserver(
        (entries) => {
            if (!entries[0].isIntersecting) return;

            section.classList.add("about-star-lit");

            observer.disconnect();
        },
        {
            threshold: 0.25
        }
    );

    observer.observe(section);
})();


/* ========================================
   SFEER — OPENING TITLE TRIGGER
======================================== */

(() => {
    const section = document.querySelector(
        ".recap--cinema-b"
    );

    if (!section) return;

    const sticky = section.querySelector(
        ".sfeer-b__sticky"
    );

    if (!sticky) return;

    if (
        !("IntersectionObserver" in window) ||
        window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        ).matches
    ) {
        return;
    }

    document.documentElement.classList.add(
        "sfeer-reveal-enabled"
    );

    const observer = new IntersectionObserver(
        (entries) => {
            if (!entries[0].isIntersecting) return;

            section.classList.add("is-sfeer-visible");
            observer.disconnect();
        },
        {
            threshold: 0.3
        }
    );

    observer.observe(sticky);
})();

(() => {
    const word = document.querySelector('#partners-heading .partner-word');
    if (!word || !('IntersectionObserver' in window)) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    word.classList.add('is-waiting');

    const observer = new IntersectionObserver(([entry]) => {
        if (entry.intersectionRatio < 0.8) return;

        word.classList.replace('is-waiting', 'is-gilding');
        observer.disconnect();
    }, { threshold: 0.8 });

    observer.observe(word);
})();

(() => {
    function init() {
        const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
        const results = document.querySelector('#winnaars-2025 .tsg-results-board');

        if (results && 'IntersectionObserver' in window) {
            const observer = new IntersectionObserver(([entry]) => {
                if (entry.intersectionRatio < .25) return;
                observer.disconnect();

                if (!motion.matches) results.classList.add('is-powering-on');
            }, { threshold: .25 });

            observer.observe(results);
        }

        const marquee = document.querySelector(
            '.tsg-partner-directory .gala-partners__marquee'
        );
        const track = marquee?.querySelector('.gala-partners__track');
        if (!track || typeof track.getAnimations !== 'function') return;

        function updateSpeed(fast) {
            if (marquee.classList.contains('is-edge-browsing') === fast) return;

            marquee.classList.toggle('is-edge-browsing', fast);
            const drift = track.getAnimations().find(
                animation => animation.animationName === 'galaPartnerDrift'
            );
            drift?.updatePlaybackRate(fast ? 1.65 : 1);
        }

        marquee.addEventListener('pointermove', (event) => {
            if (event.pointerType !== 'mouse' || motion.matches ||
                marquee.matches(':focus-within')) return;

            const { left, right, width } = marquee.getBoundingClientRect();
            const edgeWidth = Math.min(88, width * .12);
            const nearEdge = event.clientX - left <= edgeWidth ||
                right - event.clientX <= edgeWidth;

            updateSpeed(nearEdge);
        });

        marquee.addEventListener('pointerleave', () => updateSpeed(false));
        marquee.addEventListener('focusin', () => updateSpeed(false));
        motion.addEventListener('change', () => updateSpeed(false));
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, { once: true });
    } else {
        init();
    }
})();