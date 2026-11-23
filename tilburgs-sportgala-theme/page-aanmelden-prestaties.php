<?php
/**
 * Template Name: Aanmelden prestaties
 * Template Post Type: page
 */

defined('ABSPATH') || exit;

$css_path = '/assets/css/terugblik.css';

wp_enqueue_style(
    'tsg-terugblik',
    get_template_directory_uri() . $css_path,
    ['tsg-theme'],
    (string) filemtime(get_template_directory() . $css_path)
);

$hero_image = get_the_post_thumbnail_url(get_queried_object_id(), 'full');

get_header(null, ['hero_overlay' => true]);
?>

<main class="tsg-recap tsg-aanmelden" id="main">
  <section
    class="tsg-recap-hero tsg-inner-hero"
    aria-labelledby="tsg-recap-title"
    style="--recap-hero-image: <?php
      echo $hero_image ? 'url(' . esc_url($hero_image) . ')' : 'none';
    ?>;"
  >
    <div class="container tsg-recap-hero__inner tsg-hero-reveal">
      <h1 id="tsg-recap-title" class="tsg-hero-title">
        Wie draag jij voor?
        <span class="tsg-hero-title-spark" aria-hidden="true"></span>
      </h1>

      <p class="tsg-recap-hero__intro tsg-hero-description">
        Welke Tilburgse sporter, ploeg, vrijwilliger of vereniging verdient
        volgens jou een plek op het podium? Meld je kandidaat aan voor de
        sportprijzen van 2026.
      </p>

      <div class="hero-actions tsg-recap-hero__actions">
        <a class="button button-gold"
           href="#categorieen">
          Kies een categorie
        </a>
      </div>
    </div>
    <a class="tsg-hero-scroll" href="#categorieen">
      <span class="tsg-hero-scroll-track" aria-hidden="true">
        <span class="tsg-hero-scroll-spark"></span>
      </span>
      <span>Naar de nominatiekaart</span>
    </a>
  </section>

<?php
$uploads_url = trailingslashit(wp_get_upload_dir()['baseurl']);
$categories = [
    [
        'title' => 'Individuele sporter',
        'description' => 'Voor een individuele prestatie van een volwassen sporter of jeugdsporter.',
        'url' => '#individuele-sporter',
        'image_url' => $uploads_url . '2026/11/ChatGPT-Image-Oct-17-2026-06_29_00-PM-1.png',
    ],
    [
        'title' => 'Sportploeg',
        'description' => 'Voor een team dat samen een prestatie heeft geleverd. Ook jeugdteams meld je hier aan.',
        'url' => '#sportploeg',
        'image_url' => $uploads_url . '2026/11/Golden-Hour-Sculling-on-the-River.png',
    ],
    [
        'title' => 'Sportvrijwilliger',
        'description' => 'Draag een vrijwilliger voor, of een groep die samen een bijzondere bijdrage levert aan de sport.',
        'url' => '#sportvrijwilliger',
        'image_url' => $uploads_url . '2026/11/ChatGPT-Image-Oct-17-2026-06_29_02-PM-3.png',
    ],
    [
        'title' => 'Sportvereniging van het jaar',
        'description' => 'De aanmelding voor 2026 is gesloten. Bekijk waar de jury op let.',
        'url' => '#sportvereniging',
        'image_url' => $uploads_url . '2026/11/Sports-Gala-Celebration-on-Stage.png',
    ],
];
$render_category_photo = static function ($section_id) use ($categories) {
    foreach ($categories as $category) {
        if ($category['url'] !== '#' . $section_id || empty($category['image_url'])) {
            continue;
        }
        ?>
        <figure class="tsg-aanmeld-detail-photo">
          <img
            src="<?php echo esc_url($category['image_url']); ?>"
            alt=""
            loading="lazy"
            decoding="async"
          >
        </figure>
        <?php
        return;
    }
};
?>

<?php
$nomination_choices = [
    [
        'label'   => 'Individuele sporter',
        'example' => '  mijn clubgenoot, die dit jaar Nederlands kampioen werd',
        'image'   => $uploads_url . '2026/11/ChatGPT-Image-Oct-17-2026-06_29_00-PM-1.png',
        'target'  => '#individuele-sporter',
        'button'  => 'Bekijk de aanmelding voor sporters',
    ],
    [
        'label'   => 'Sportploeg',
        'example' => 'onze roeiploeg, die samen goud pakte',
        'image'   => $uploads_url . '2026/11/Golden-Hour-Sculling-on-the-River.png',
        'target'  => '#sportploeg',
        'button'  => 'Bekijk de aanmelding voor teams',
    ],
    [
        'label'   => 'Sportvrijwilliger',
        'example' => 'onze trainer, die elke zaterdag voor de jeugd klaarstaat',
        'image'   => $uploads_url . '2026/11/ChatGPT-Image-Oct-17-2026-06_29_02-PM-3.png',
        'target'  => '#sportvrijwilliger',
        'button'  => 'Bekijk de aanmelding voor vrijwilligers',
    ],
    [
        'label'   => 'Sportvereniging',
        'example' => 'onze club, waar iedereen kan meedoen',
        'image'   => $uploads_url . '2026/11/230126-Tilburgs-Sportgala-2025-127-2.jpg',
        'target'  => '#sportvereniging',
        'button'  => 'Bekijk de voorwaarden',
    ],
];

$first_choice = $nomination_choices[1]; // Open with Sportploeg.
?>

<section id="categorieen" class="tsg-picker" aria-labelledby="tsg-picker-title">
  <div class="container">
    <div class="tsg-picker__panel">

      <div class="tsg-picker__visual">
        <img
          class="tsg-picker__photo"
          src="<?php echo esc_url($first_choice['image']); ?>"
          alt=""
          loading="lazy"
          decoding="async"
        >
      </div>

      <div class="tsg-picker__card">
        <h2 id="tsg-picker-title">Nominatiekaart</h2>

        <p class="tsg-picker__prompt">Ik draag voor…</p>
        <p class="tsg-picker__example" aria-hidden="true">
          <span data-picker-example><?php echo esc_html($first_choice['example']); ?></span>
        </p>

        <fieldset class="tsg-picker__fieldset">
          <legend>Kies je categorie</legend>

          <div class="tsg-picker__choices">
            <?php foreach ($nomination_choices as $index => $choice) : ?>
              <label class="tsg-picker__choice">
                <input
                  type="radio"
                  name="tsg-nomination-category"
                  value="<?php echo esc_attr($choice['target']); ?>"
                  data-image="<?php echo esc_url($choice['image']); ?>"
                  data-example="<?php echo esc_attr($choice['example']); ?>"
                  data-button="<?php echo esc_attr($choice['button']); ?>"
                  <?php if ($choice['label'] === 'Sportvereniging') echo 'data-closed'; ?>
                  <?php checked($index, 1); ?>
                >
                <span><?php echo esc_html($choice['label']); ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </fieldset>

        <div class="hero-actions tsg-picker__actions">
          <a class="button button-gold" data-picker-link
             href="<?php echo esc_url($first_choice['target']); ?>">
            <?php echo esc_html($first_choice['button']); ?>
          </a>
        </div>

        <noscript>
          <ul>
            <?php foreach ($nomination_choices as $choice) : ?>
              <li>
                <a href="<?php echo esc_url($choice['target']); ?>">
                  <?php echo esc_html($choice['label']); ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </noscript>
      </div>

    </div>
  </div>
</section>
<section class="tsg-recap-section tsg-aanmeld-categories"
         id="individuele-sporter"
         aria-labelledby="individuele-sporter-title">
  <div class="container tsg-recap-content">
    <header class="tsg-recap-heading">
      <h2 id="individuele-sporter-title">Individuele sporter</h2>
      <p>Lees aan welke criteria een individuele sporter moet voldoen om genomineerd te worden.</p>
    </header>

    <?php $render_category_photo('individuele-sporter'); ?>

    <div class="tsg-recap-story__copy">
      <h3>Algemene criteria</h3>
      <ul>
        <li>De prestatie is behaald tussen 1 januari en 20 december 2026.</li>
        <li>De sporter woont in de gemeente Tilburg of is lid van een Tilburgse vereniging.</li>
      </ul>

      <p>
        Via <strong>Sporter aanmelden</strong> draag je een individuele sporter voor
        als Sportman, Sportvrouw of Sporter met beperking, of voor de
        Jeugdsport Stimuleringsprijs. Voor een team gebruik je het formulier bij
        <a href="#sportploeg">Sportploeg</a>. Voor een vrijwilliger ga je naar
        <a href="#sportvrijwilliger">Sportvrijwilliger</a>.
      </p>

      <h3>Sporters vanaf 18 jaar</h3>
      <p>De sporter heeft ten minste één van deze resultaten behaald:</p>
      <ul>
        <li>Een plek bij de eerste drie op een nationaal kampioenschap.</li>
        <li>Een top 10-plaats op een EK of WK.</li>
        <li>Een top 10-plaats bij een wereldbekerwedstrijd of een belangrijk internationaal toernooi.</li>
        <li>Een top 10-plaats op de Olympische of Paralympische Spelen.</li>
      </ul>

      <h3 id="jeugdsport-stimuleringsprijs">Jeugdsport Stimuleringsprijs</h3>
      <p>
        Voor deze prijs komen individuele sporters en sportteams onder de 18 jaar
        in aanmerking die een veelbelovende sportcarrière tegemoet gaan.
        De jeugdsporters wonen in de gemeente Tilburg of zijn lid van een Tilburgse vereniging.
      </p>
      <p>
        Er wordt één prijs uitgereikt. Je meldt een individuele jeugdsporter aan
        via <strong>Sporter aanmelden</strong> en een jeugdteam via het aparte
        formulier bij <a href="#sportploeg">Sportploeg</a>.
      </p>

      <div class="hero-actions">
        <a class="button button-gold"
           href="https://docs.google.com/forms/d/e/1FAIpQLScOjd9dkoSP6z-AYTalmOr3jUofWw9Q_3aEDOwYBAYfNegbhQ/viewform">
          Sporter aanmelden
        </a>
      </div>
    </div>
  </div>
</section>

<section class="tsg-recap-section tsg-aanmeld-categories"
         id="sportploeg"
         aria-labelledby="sportploeg-title">
  <div class="container tsg-recap-content">
    <header class="tsg-recap-heading">
      <h2 id="sportploeg-title">Sportploeg</h2>
      <p>
        Welke prestatie heeft jouw team samen neergezet?
        Je kunt een ploeg voordragen voor een resultaat dat tussen
        1 januari en 20 december 2026 is behaald.
      </p>
    </header>

    <?php $render_category_photo('sportploeg'); ?>

    <div class="tsg-recap-story__copy">
      <h3>Teams vanaf 18 jaar</h3>
      <p>
        De ploeg maakt deel uit van een Tilburgse sportvereniging
        en heeft ten minste één van deze resultaten behaald:
      </p>
      <ul>
        <li>Promotie naar de hoogste landelijke afdeling, klasse of divisie binnen de eigen sport.</li>
        <li>Een plek bij de eerste drie op een nationaal kampioenschap.</li>
        <li>Een plek bij de eerste tien op een EK of WK.</li>
      </ul>

      <h3>Jeugdteams onder 18 jaar</h3>
      <p>
        Een veelbelovend jeugdteam kun je voordragen voor de Jeugdsport
        Stimuleringsprijs. De jeugdsporters wonen in de gemeente Tilburg
        of zijn lid van een Tilburgse vereniging.
      </p>

      <div class="hero-actions">
        <a class="button button-gold"
           href="https://docs.google.com/forms/d/e/1FAIpQLSeVQ4qWdw7JPeS_3t7c0s1TZrBGqH1lJ0zqRdNbX6ps74zIDw/viewform">
          Sportploeg aanmelden
        </a>
      </div>
    </div>
  </div>
</section>

<section class="tsg-recap-section tsg-aanmeld-categories"
         id="sportvrijwilliger"
         aria-labelledby="sportvrijwilliger-title">
  <div class="container tsg-recap-content">
    <header class="tsg-recap-heading">
      <h2 id="sportvrijwilliger-title">Sportvrijwilliger</h2>
      <p>
        Wie doet er binnen jouw club iets bijzonders voor anderen?
        Je kunt één vrijwilliger voordragen of een groep die samen
        een taak op zich neemt.
      </p>
    </header>

    <?php $render_category_photo('sportvrijwilliger'); ?>

    <div class="tsg-recap-story__copy">
      <h3>Wie komt in aanmerking?</h3>
      <ul>
        <li>De inzet is vrijwillig, belangeloos en gaat verder dan gebruikelijk is binnen de sport of de vereniging.</li>
        <li>De vrijwilliger woont in de gemeente Tilburg of is verbonden aan een Tilburgse vereniging. Dit geldt ook bij een groepsaanmelding.</li>
      </ul>

      <h3>Wat vertel je de jury?</h3>
      <p>
        Beschrijf wat de vrijwilliger of groep doet en waarom dat werk
        belangrijk is voor jouw vereniging. Een concreet voorbeeld
        helpt de jury om die bijdrage te zien.
      </p>

      <div class="hero-actions">
        <a class="button button-gold"
           href="https://docs.google.com/forms/d/e/1FAIpQLScvONZvbtqXrxIdBV18EaVCkxbrA5lUSJQ7ZcWkctIOl1KjiA/viewform">
          Vrijwilliger aanmelden
        </a>
      </div>
    </div>
  </div>
</section>
<section class="tsg-recap-section tsg-aanmeld-categories"
         id="sportvereniging"
         aria-labelledby="sportvereniging-title">
  <div class="container tsg-recap-content">
    <header class="tsg-recap-heading">
      <h2 id="sportvereniging-title">Sportvereniging van het jaar</h2>
      <p>
        De aanmelding voor 2026 is gesloten. Tilburgse sportverenigingen
        en sportstichtingen konden zich tot 1 november aanmelden.
      </p>
    </header>

    <?php $render_category_photo('sportvereniging'); ?>

    <div class="tsg-recap-story__copy">
      <h3>Wie komt in aanmerking?</h3>
      <p>
        De prijs staat open voor sportverenigingen en sportstichtingen
        in de gemeente Tilburg die bij de Kamer van Koophandel staan ingeschreven.
        Een sportieve klassering is geen voorwaarde.
      </p>

      <h3>Waar let de jury op?</h3>
      <p>
        Een onafhankelijke jury kijkt naar wat de club voor haar leden
        en de omgeving betekent. Daarbij let de jury op:
      </p>
      <ul>
        <li>Hoe de club mensen de kans geeft om samen te sporten.</li>
        <li>Hoe de club zorgt voor een veilige sportomgeving.</li>
        <li>Wat de club bijdraagt aan de samenleving.</li>
        <li>Welke bijzondere activiteiten de club organiseert.</li>
        <li>Hoe de club haar organisatie modern en transparant inricht.</li>
      </ul>

      <div class="hero-actions">
        <a class="button button-outline" href="#categorieen">
          Terug naar de categorieën
        </a>
      </div>
    </div>
  </div>
</section>
  <?php while (have_posts()) : the_post(); ?>
    <?php if (trim(get_the_content()) !== '') : ?>
      <div class="container tsg-recap-content">
        <?php the_content(); ?>
      </div>
    <?php endif; ?>
  <?php endwhile; ?>
</main>
<script>
(() => {
  const picker = document.querySelector('#categorieen.tsg-picker');
  if (!picker) return;

  const photo = picker.querySelector('.tsg-picker__photo');
  const prompt = picker.querySelector('.tsg-picker__prompt');
  const output = picker.querySelector('[data-picker-example]');
  const link = picker.querySelector('[data-picker-link]');
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');

  let timer;
  let exampleObserver;
  let photoAnimation;
  let currentPhrase = output.textContent.trim();

  function showExample(phrase) {
    window.clearTimeout(timer);
    currentPhrase = phrase;

    if (motion.matches) {
      output.textContent = phrase;
      return;
    }

    let length = 0;

    function typeLetter() {
      length += 1;
      output.textContent = phrase.slice(0, length);
      if (length < phrase.length) timer = window.setTimeout(typeLetter, 42);
    }

    typeLetter();
  }

  function selectCategory(choice) {
    exampleObserver?.disconnect();
    prompt.textContent = choice.hasAttribute('data-closed')
      ? 'Aanmelding voor 2026 gesloten'
      : 'Ik draag voor…';
    link.href = choice.value;
    link.textContent = choice.dataset.button;
    showExample(choice.dataset.example);

    photoAnimation?.cancel();
    photo.src = choice.dataset.image;

    if (motion.matches || !photo.decode || !photo.animate) return;

    const requestedImage = photo.src;
    photo.decode().then(() => {
      if (motion.matches || photo.src !== requestedImage) return;

      photoAnimation = photo.animate(
        [{ opacity: .55, scale: '1.035' }, { opacity: 1, scale: '1' }],
        { duration: 380, easing: 'ease-out' }
      );
    }, () => {});
  }

  picker.addEventListener('change', (event) => {
    if (event.target.matches('input[name="tsg-nomination-category"]')) {
      selectCategory(event.target);
    }
  });

  motion.addEventListener('change', () => {
    window.clearTimeout(timer);
    output.textContent = currentPhrase;
    photoAnimation?.cancel();
  });

  const selected = picker.querySelector('input:checked');
  if (selected && !selected.defaultChecked) selectCategory(selected);

  if (!('IntersectionObserver' in window) || motion.matches) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(({ target, isIntersecting }) => {
      if (!isIntersecting) return;
      observer.unobserve(target);
      if (motion.matches || target.matches(':focus-within') || !target.animate) return;

      target.animate(
        [{ opacity: .3, translate: '0 14px' }, { opacity: 1, translate: '0 0' }],
        { duration: 480, easing: 'cubic-bezier(.22, 1, .36, 1)' }
      );
    });
  }, { threshold: .15 });

  document.querySelectorAll(
    '.tsg-aanmelden :is(.tsg-picker__visual, .tsg-picker__card, ' +
    '.tsg-aanmeld-categories .tsg-recap-heading, .tsg-aanmeld-detail-photo)'
  ).forEach((element) => observer.observe(element));

  if (selected && selected.defaultChecked) {
    exampleObserver = new IntersectionObserver(([entry]) => {
      if (!entry.isIntersecting) return;
      exampleObserver.disconnect();
      showExample(currentPhrase);
    }, { threshold: .25 });

    exampleObserver.observe(picker);
  }
})();
</script>
<?php get_footer(); ?>