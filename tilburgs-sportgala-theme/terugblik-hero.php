<?php
/**
 * Terugblik hero.
 * Store the MP4 and poster in /assets/terugblik/ inside the active theme.
 */
$theme_uri = get_stylesheet_directory_uri();
$kick_video = $theme_uri . '/assets/terugblik/terugblik-kick.mp4';
$kick_poster = $theme_uri . '/assets/terugblik/terugblik-kick-poster.webp';
?>

<style>
.tsg-replay {
  position: relative;
  isolation: isolate;
  overflow: hidden;
  display: grid;
  align-items: center;
  min-height: clamp(290px, 24vw, 410px);
  background: #0d1230;
  color: #faf8f5;
}

.tsg-replay__scroll {
  position: absolute;
  z-index: 1;
  left: 50%;
  bottom: 23px;
  display: grid;
  justify-items: center;
  gap: 10px;
  min-width: 190px;
  color: #faf8f5;
  text-decoration: none;
  transform: translateX(-50%);
}

.tsg-replay__scroll-track {
  position: relative;
  display: block;
  width: 2px;
  height: 38px;
  background: linear-gradient(to bottom, rgba(255, 255, 255, .72), rgba(255, 215, 123, .42));
}

.tsg-replay__scroll-ball {
  position: absolute;
  top: -7px;
  left: 50%;
  width: 16px;
  height: 16px;
  filter: drop-shadow(0 0 7px rgba(255, 215, 123, .58));
  transform: translateX(-50%);
  animation: tsg-ball-scroll 1.55s cubic-bezier(.55, 0, .45, 1) infinite;
}

.tsg-replay__scroll-label {
  font-size: 10px;
  font-weight: 800;
  letter-spacing: .2em;
  line-height: 1;
  text-transform: uppercase;
}

.tsg-replay__scroll:hover .tsg-replay__scroll-label {
  color: #ffd77b;
}

@keyframes tsg-ball-scroll {
  0%, 12% { transform: translate(-50%, 0); }
  72%, 100% { transform: translate(-50%, 28px); }
}

.tsg-replay__film {
  position: absolute;
  z-index: -1;
  inset: auto 0 -3% auto;
  width: min(100%, calc(clamp(290px, 24vw, 410px) * 3.3));
  height: 110%;
  max-width: none;
  object-fit: cover;
  object-position: right center;
  mask-image: linear-gradient(to right, transparent, #000 16%);
}

.tsg-replay__copy {
  width: min(1240px, calc(100% - 48px));
  margin: auto;
  padding-block: 44px;
}

.tsg-replay h1.tsg-replay__title {
  max-width: 55%;
  margin: 0;
  color: #faf8f5;
  font: 500 clamp(46px, 4.2vw, 80px)/1.04 Georgia, serif;
  letter-spacing: -.045em;
  text-transform: none;
}

.tsg-replay__lead {
  max-width: 460px;
  margin: 20px 0 0;
  color: rgba(250, 248, 245, .82);
  font-size: clamp(16px, 1.35vw, 19px);
  line-height: 1.65;
}

.tsg-replay__more {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  margin-top: 22px;
  padding-bottom: 6px;
  border-bottom: 1px solid rgba(255, 215, 123, .65);
  color: #ffd77b;
  font-size: 13px;
  font-weight: 700;
  transition: gap .2s ease, color .2s ease;
}

.tsg-replay__more:hover {
  gap: 18px;
  color: #ffe9b2;
}

.tsg-replay__more span {
  font-size: 19px;
  line-height: 1;
}

#terugblik-gala-2025 {
  scroll-margin-top: 110px;
}

@media (max-width: 700px) {
  .tsg-replay {
    min-height: 0;
    padding-bottom: calc(35vw + 78px);
  }

  .tsg-replay__film {
    inset: auto 0 0;
    width: 100%;
    height: auto;
    aspect-ratio: 3 / 1;
    object-fit: contain;
    mask-image: none;
  }

  .tsg-replay__copy {
    padding-block: 32px 0;
  }

  .tsg-replay h1.tsg-replay__title {
    max-width: 100%;
  }

  .tsg-replay__lead {
    max-width: 34ch;
    margin-top: 16px;
  }

  .tsg-replay__more {
    margin-top: 17px;
  }

  .tsg-replay__scroll {
    bottom: 16px;
  }
}

@media (prefers-reduced-motion: reduce) {
  .tsg-replay__more,
  .tsg-replay__scroll-ball {
    transition: none;
    animation: none;
  }
}
</style>

<section class="tsg-replay" aria-labelledby="tsg-replay-title">
  <video
    class="tsg-replay__film"
    muted
    playsinline
    preload="none"
    aria-hidden="true"
    poster="<?php echo esc_url($kick_poster); ?>"
    data-film="<?php echo esc_url($kick_video); ?>"
  ></video>

  <div class="tsg-replay__copy">
    <h1 id="tsg-replay-title" class="tsg-replay__title">Tilburg, wat was<br>dat een avond!</h1>
    <p class="tsg-replay__lead">De foto’s, de aftermovie en de winnaars van 2025 staan hier bij elkaar. Kijk gerust nog eens terug.</p>
    <a class="tsg-replay__more" href="#terugblik-gala-2025">
      Bekijk de terugblik <span aria-hidden="true">↓</span>
    </a>
  </div>

  <a class="tsg-replay__scroll" href="#terugblik-gala-2025" aria-label="Scroll om de terugblik te ontdekken">
    <span class="tsg-replay__scroll-track" aria-hidden="true">
      <svg class="tsg-replay__scroll-ball" viewBox="0 0 24 24" role="presentation">
        <circle cx="12" cy="12" r="10.5" fill="#fffaf0" stroke="#ffd77b" stroke-width="1.5" />
        <path d="m12 7.1 3 2.2-1.1 3.5h-3.8L9 9.3l3-2.2Zm-3 .4-2.5-.8a8.9 8.9 0 0 0-1.3 4.2l2.8 1.9 2-1.5-1-3.8Zm7.9 3.8 2.6-1.9a8.9 8.9 0 0 0-1.3-4.2l-2.5.8-1 3.8 2.2 1.5Zm-7.1 2.5-2.1 1.6.8 3.1a8.8 8.8 0 0 0 4.2 1.1l1.5-2.6-1.6-3.2H9.8Zm5.4 0-1.6 3.2 1.5 2.6a8.8 8.8 0 0 0 4.2-1.1l.8-3.1-2.1-1.6h-2.8Z" fill="#11183d" />
      </svg>
    </span>
    <span class="tsg-replay__scroll-label" aria-hidden="true">Scroll om te ontdekken</span>
  </a>
</section>

<script>
(() => {
  const hero = document.currentScript.previousElementSibling;
  const film = hero.querySelector('video');
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');

  const galaHeading = [...document.querySelectorAll('h2')].find((heading) => {
    return heading.textContent.trim().replace(/\s+/g, ' ').toLocaleLowerCase('nl') === 'het gala van 2025';
  });

  if (galaHeading) {
    galaHeading.id = 'terugblik-gala-2025';
  }

  function showPoster() {
    film.removeAttribute('src');
    film.load();
  }

  film.addEventListener('ended', showPoster, { once: true });
  motion.addEventListener('change', () => {
    if (motion.matches) showPoster();
  });

  if (motion.matches) return;

  film.src = film.dataset.film;
  film.play().catch(showPoster);
})();
</script>
