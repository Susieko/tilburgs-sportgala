<?php
/**
 * Template Name: Stemmen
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

$shortlist = tsg_get_voting_shortlist(get_queried_object_id());
$phase = tsg_phase();
$voting_url = '';
if ($phase['key'] === 'voting' && is_string($phase['url'])
    && wp_parse_url($phase['url'], PHP_URL_SCHEME) === 'https'
    && wp_parse_url($phase['url'], PHP_URL_HOST)) {
    $voting_url = $phase['url'];
}

get_header(null, ['hero_overlay' => true]);
?>

<main class="tsg-recap tsg-stemmen" id="main">
  <?php while (have_posts()) : the_post(); ?>
    <?php get_template_part('template-parts/editable-hero', null, [
        'scroll_target' => $shortlist ? '#stem-genomineerden' : '#over-stemmen',
        'scroll_label'  => $shortlist ? 'Bekijk de genomineerden' : 'Meer over stemmen',
    ]); ?>
  <?php endwhile; ?>

  <?php if ($shortlist) : ?>
    <?php get_template_part('template-parts/voting-shortlist', null, ['shortlist' => $shortlist]); ?>
  <?php endif; ?>

  <section
    id="over-stemmen"
    class="tsg-recap-section"
    aria-labelledby="over-stemmen-title"
  >
    <div class="container tsg-recap-content">
      <header class="tsg-recap-heading">
        <h2 id="over-stemmen-title">Hoe werkt stemmen?</h2>
      </header>

      <?php if ($voting_url) : ?>
        <p>Breng je stem uit via het stemformulier. Je kunt één keer stemmen per e-mailadres.</p>
        <div class="tsg-stemmen-content">
          <a class="wp-block-button__link" href="<?php echo esc_url($voting_url); ?>">
            Ga naar het stemformulier <span aria-hidden="true">↗</span>
          </a>
        </div>
      <?php elseif (in_array($phase['key'], ['registration', 'waiting'], true)) : ?>
        <p>De publieksstemming loopt van 1 tot en met 28 januari 2027. Tijdens de stemperiode vind je hier het stemformulier.</p>
      <?php elseif ($phase['key'] === 'voting') : ?>
        <p>Het stemformulier is nog niet beschikbaar. Kijk later nog eens op deze pagina.</p>
      <?php else : ?>
        <p>De publieksstemming is gesloten.</p>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>