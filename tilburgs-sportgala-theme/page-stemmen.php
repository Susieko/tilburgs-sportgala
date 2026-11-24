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

      <p>
        Via Aanmelden prestaties draag je een sporter, ploeg, vrijwilliger
        of vereniging voor. Zodra de publieksstemming opent, vind je op
        deze pagina het formulier om op een genomineerde te stemmen.
      </p>
    </div>
  </section>
</main>

<?php get_footer(); ?>