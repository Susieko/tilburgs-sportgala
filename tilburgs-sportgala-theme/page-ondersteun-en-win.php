<?php
/**
* Template Name: Ondersteun & win
 * Template Post Type: page
 */

defined('ABSPATH') || exit;

$css_path = '/assets/css/terugblik.css';
$css_file = get_template_directory() . $css_path;

wp_enqueue_style(
    'tsg-terugblik',
    get_template_directory_uri() . $css_path,
    ['tsg-theme'],
    file_exists($css_file) ? (string) filemtime($css_file) : null
);

$hero_image = get_the_post_thumbnail_url(get_queried_object_id(), 'full');

get_header(null, ['hero_overlay' => true]);
?>

<main class="tsg-recap tsg-stemmen" id="main">
  <?php while (have_posts()) : the_post(); ?>
    <?php get_template_part('template-parts/editable-hero', null, [
        'scroll_target' => '#bestaand-lot',
        'scroll_label'  => 'Steun met je bestaande lot',
    ]); ?>

    <section id="bestaand-lot"
             class="tsg-recap-section tsg-support-existing"
             aria-labelledby="bestaand-lot-title">
    <div class="container tsg-recap-content tsg-support-existing__inner">

      <div class="tsg-support-existing__copy">
        <header class="tsg-recap-heading">
          <h2 id="bestaand-lot-title">Speel je al mee?</h2>
          <p>
            Je kunt het Tilburgs Sportgala ook steunen met je bestaande lot.
            Dat regel je telefonisch bij de VriendenLoterij.
          </p>
        </header>

        <ol>
          <li>
            Bel de Ledenservice op
            <a href="tel:+31880201020">088 – 020 1020</a>
            en kies <strong>optie 5</strong>.
          </li>
          <li>
            Vraag de medewerker om het goede doel van je lot te wijzigen naar
            <strong>Stichting Tilburgs Sportgala</strong> en geef de clubcode door.
          </li>
        </ol>

        <p>Vanaf de eerstvolgende incasso steun je met je lot het Sportgala.</p>
      </div>

<?php $clubcode = '21802'; ?>

<div class="tsg-clubcode">
  <p class="tsg-clubcode__label">Clubcode VriendenLoterij</p>

  <span class="screen-reader-text">
    Clubcode <?php echo esc_html($clubcode); ?>
  </span>

  <div class="tsg-clubcode__digits" aria-hidden="true">
    <?php foreach (str_split($clubcode) as $digit) : ?>
      <span class="tsg-clubcode__window">
        <span class="tsg-clubcode__reel">
          <?php for ($step = 4; $step >= 0; $step--) : ?>
            <span><?php echo ((int) $digit - $step + 10) % 10; ?></span>
          <?php endfor; ?>
        </span>
      </span>
    <?php endforeach; ?>
  </div>

  <p class="tsg-clubcode__name">Stichting Tilburgs Sportgala</p>
</div>

    </div>
  </section>

  <?php endwhile; ?>
</main>
<script>
(() => {
  const card = document.querySelector('.tsg-clubcode');
  if (!card || !('IntersectionObserver' in window)) return;

  const observer = new IntersectionObserver(([entry]) => {
    if (!entry.isIntersecting) return;
    observer.disconnect();

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    card.querySelectorAll('.tsg-clubcode__reel').forEach((reel, index) => {
      reel.animate(
        [
          { transform: 'translateY(0)' },
          { transform: 'translateY(-80%)' }
        ],
        {
          duration: 1700 + index * 200,
          easing: 'cubic-bezier(.18,.72,.22,1)'
        }
      );
    });
  }, { threshold: 0.5 });

  observer.observe(card);
  const copy = document.querySelector('#bestaand-lot .tsg-support-existing__copy');

if (copy && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const copyObserver = new IntersectionObserver(([entry]) => {
    if (!entry.isIntersecting) return;

    copy.classList.add('tsg-recap-reveal');
    copyObserver.disconnect();
  }, { threshold: 0.15 });

  copyObserver.observe(copy);
}
})();
</script>
<?php get_footer(); ?>