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

$page_id = get_queried_object_id();
$shortlist = tsg_get_voting_shortlist($page_id);
$ballot = tsg_get_voting_status($page_id);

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

      <?php if ($ballot['url']) : ?>
        <p>Breng je stem uit via het stemformulier. Je kunt één keer stemmen per e-mailadres.</p>
        <div class="tsg-stemmen-content">
          <a class="wp-block-button__link" href="<?php echo esc_url($ballot['url']); ?>">
            Ga naar het stemformulier <span aria-hidden="true">↗</span>
          </a>
        </div>
      <?php elseif ($ballot['status'] === 'upcoming') : ?>
        <p>
          De publieksstemming loopt van <?php echo esc_html($ballot['start']->format('d-m-Y')); ?>
          tot en met <?php echo esc_html($ballot['end']->format('d-m-Y')); ?>.
          Tijdens de stemperiode vind je hier het stemformulier.
        </p>
      <?php elseif ($ballot['status'] === 'closed') : ?>
        <p>De publieksstemming is gesloten.</p>
      <?php else : ?>
        <p>Het stemformulier is nog niet beschikbaar. Kijk later nog eens op deze pagina.</p>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>