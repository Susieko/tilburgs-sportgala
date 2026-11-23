<?php
/**
 * Template Name: Partners & sponsoring
 * Template Post Type: page
 */

defined('ABSPATH') || exit;

$css_path = 'assets/css/terugblik.css';
$css_file = get_theme_file_path($css_path);

wp_enqueue_style(
    'tsg-terugblik',
    get_theme_file_uri($css_path),
    ['tsg-theme'],
    file_exists($css_file) ? (string) filemtime($css_file) : null
);

$partner_logos = require get_theme_file_path('template-parts/partner-logos.php');

$partner_logos[] = [
    'name'  => 'Ik ben Bap',
    'image' => 'https://www.tilburgssportgala.nl/wp-content/uploads/2018/12/Ik-ben-Bap.jpg',
];

$partner_logos[] = [
    'name'  => 'Boekenschop',
    'image' => 'https://www.tilburgssportgala.nl/wp-content/uploads/2023/11/Logo-Boekenschop-2023-8.75-MB-2.png',
];

$sponsor_amounts = [
    'brons'  => 'Tot € 1.000',
    'zilver' => '€ 2.500',
    'goud'   => '€ 5.000',
];

get_header(null, ['hero_overlay' => true]);
?>

<main class="tsg-recap tsg-stemmen tsg-partners" id="main">
  <?php while (have_posts()) : the_post(); ?>

<?php get_template_part('template-parts/editable-hero', null, [
    'scroll_target' => '#onze-partners',
    'scroll_label'  => 'Ontdek onze partners',
]); ?>

 <section
  id="onze-partners"
  class="tsg-recap-section tsg-partner-directory"
  aria-labelledby="onze-partners-title"
>
  <div class="container tsg-recap-content">
    <header class="tsg-recap-heading">
      <h2 id="onze-partners-title">Onze partners</h2>
    </header>
  </div>

  <div
    class="gala-partners__marquee"
    role="region"
    aria-label="Partners van het Tilburgs Sportgala"
    tabindex="0"
  >
    <div class="gala-partners__track">
      <?php foreach ([false, true] as $is_duplicate) : ?>
        <ul
          class="gala-partners__logos"
          <?php if ($is_duplicate) : ?>aria-hidden="true"<?php endif; ?>
        >
          <?php foreach ($partner_logos as $partner) : ?>
            <li class="gala-partners__logo-card">
              <img
                src="<?php echo esc_url($partner['image']); ?>"
                alt="<?php echo esc_attr($is_duplicate ? '' : $partner['name']); ?>"
                loading="lazy"
                decoding="async"
              >
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endforeach; ?>
    </div>
  </div>
</section>

    <section
      class="tsg-recap-section tsg-sponsor-story"
      aria-labelledby="sponsor-story-title"
    >
      <div class="container tsg-recap-content tsg-sponsor-story__inner">
        <figure class="tsg-sponsor-story__photo">
          <img
            src="<?php echo esc_url(content_url('uploads/2026/11/230126-Tilburgs-Sportgala-2025-151.jpg')); ?>"
            alt=""
            loading="lazy"
            decoding="async"
          >
        </figure>

        <div class="tsg-sponsor-story__copy">
          <h2 id="sponsor-story-title">Help het gala gratis te houden</h2>

          <p>
            Als een Tilburgse sporter een prijs krijgt, wil je dat de trainer,
            de ploeggenoten en de familie erbij kunnen zijn. Daarom is de toegang
            tot het Tilburgs Sportgala gratis. Als sponsor help je dat mogelijk te maken.
          </p>

          <a class="tsg-recap-text-link" href="#sponsormogelijkheden">
            Vergelijk de sponsorpakketten <span aria-hidden="true">↓</span>
          </a>
        </div>
      </div>
    </section>

    <section
      class="tsg-recap-section tsg-sponsor-packages"
      id="sponsormogelijkheden"
      aria-labelledby="sponsor-packages-title"
    >
      <div class="container tsg-recap-content">

        <div class="tsg-packages-intro">
          <header class="tsg-recap-heading tsg-packages-intro__copy">
            <h2 id="sponsor-packages-title">Sponsormogelijkheden</h2>

            <p>
              Met elk pakket krijgt je organisatie een plek op de sponsorwand,
              op de website, op Instagram, Facebook en LinkedIn en in de filmimpressie
              van het gala. De duur en omvang van de vermeldingen en de plek en grootte
              van het logo op de sponsorwand verschillen per pakket.
            </p>
          </header>

          <div class="tsg-podium" aria-hidden="true">
            <div class="tsg-podium__step tsg-podium__step--silver">
              <strong>Zilver</strong>
              <span><?php echo esc_html($sponsor_amounts['zilver']); ?></span>
            </div>

            <div class="tsg-podium__step tsg-podium__step--gold">
              <strong>Goud</strong>
              <span><?php echo esc_html($sponsor_amounts['goud']); ?></span>
            </div>

            <div class="tsg-podium__step tsg-podium__step--bronze">
              <strong>Brons</strong>
              <span><?php echo esc_html($sponsor_amounts['brons']); ?></span>
            </div>
          </div>
        </div>

        <div
          class="tsg-sponsor-table-wrap"
          role="region"
          aria-label="Vergelijk de sponsorpakketten"
          tabindex="0"
        >
          <table class="tsg-sponsor-table">
            <caption class="screen-reader-text">
              Bedragen, looptijd en voordelen per sponsorpakket
            </caption>

            <thead>
              <tr>
                <th scope="col">Pakket</th>
                <th scope="col">Brons</th>
                <th scope="col">Zilver</th>
                <th scope="col">Goud</th>
              </tr>
            </thead>

            <tbody>
              <tr>
                <th scope="row">Sponsorbedrag</th>
                <td><?php echo esc_html($sponsor_amounts['brons']); ?></td>
                <td><?php echo esc_html($sponsor_amounts['zilver']); ?></td>
                <td><?php echo esc_html($sponsor_amounts['goud']); ?></td>
              </tr>
              <tr>
                <th scope="row">Minimale looptijd</th>
                <td>1 jaar</td>
                <td>3 jaar</td>
                <td>3 jaar</td>
              </tr>
              <tr>
                <th scope="row">VIP-ontvangst Sportgala</th>
                <td>2 personen</td>
                <td>4 personen</td>
                <td>4 personen</td>
              </tr>
              <tr>
                <th scope="row">Eigen reclamemateriaal plaatsen</th>
                <td>Nee</td>
                <td>In overleg</td>
                <td>In overleg</td>
              </tr>
              <tr>
                <th scope="row">Bedrijfsnaam gekoppeld aan een sportprijs</th>
                <td>Nee</td>
                <td>Ja</td>
                <td>Ja</td>
              </tr>
              <tr>
                <th scope="row">VIP-activiteit bij Willem II</th>
                <td>Nee</td>
                <td>Nee</td>
                <td>4 personen</td>
              </tr>
            </tbody>
          </table>
        </div>

        <p class="tsg-sponsor-packages__note">
          De VIP-ontvangst bij het Sportgala is inclusief voorontvangst en
          vijf consumpties per persoon voor de afterparty. Bij eigen
          reclamemateriaal hangen de grootte en locatie af van het pakket.
        </p>

        <div class="tsg-stemmen-content">
          <div class="wp-block-buttons">
            <div class="wp-block-button">
              <a
                class="wp-block-button__link"
                href="mailto:info@tilburgssportgala.nl?subject=Sponsorpakketten%20Tilburgs%20Sportgala"
              >
                Mail over de sponsorpakketten
              </a>
            </div>
          </div>
        </div>

      </div>
    </section>

  <?php endwhile; ?>
</main>

<script>
(() => {
  const podium = document.querySelector('#sponsormogelijkheden .tsg-podium');
  if (!podium || !('IntersectionObserver' in window)) return;

  const observer = new IntersectionObserver(([entry]) => {
    if (!entry.isIntersecting) return;

    podium.classList.add('is-visible');
    observer.disconnect();
  }, { threshold: 0.25 });

  observer.observe(podium);
  if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const storyObserver = new IntersectionObserver((entries) => {
    entries.forEach(({ target, isIntersecting }) => {
      if (!isIntersecting) return;

      target.classList.add('tsg-recap-reveal');
      storyObserver.unobserve(target);
    });
  }, { threshold: 0.15 });

  document.querySelectorAll(
    '.tsg-sponsor-story__photo, .tsg-sponsor-story__copy'
  ).forEach((element) => {
    if (element.matches('.tsg-sponsor-story__copy')) {
      element.style.setProperty('--recap-reveal-delay', '90ms');
    }

    storyObserver.observe(element);
  });
}
})();
</script>

<?php get_footer(); ?>