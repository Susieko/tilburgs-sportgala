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
$tickets = tsg_tickets();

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
        <h2 id="over-stemmen-title"><?php echo esc_html(tsg_c('how_title')); ?></h2>
      </header>

      <?php if ($ballot['url']) : ?>
        <p><?php echo tsg_c_text('open_text'); ?></p>
        <div class="tsg-stemmen-content">
          <a class="wp-block-button__link" href="<?php echo esc_url($ballot['url']); ?>">
            <?php echo esc_html(tsg_c('open_button')); ?> <span aria-hidden="true">↗</span>
          </a>
        </div>
      <?php elseif ($ballot['status'] === 'upcoming') : ?>
        <p><?php echo nl2br(esc_html(tsg_fill(tsg_c('upcoming_text'), [
            'start' => wp_date('j F Y', $ballot['start']->getTimestamp(), $ballot['start']->getTimezone()),
            'eind' => wp_date('j F Y', $ballot['end']->getTimestamp(), $ballot['end']->getTimezone()),
        ])), false); ?></p>
      <?php elseif ($ballot['status'] === 'closed') : ?>
        <p><?php echo tsg_c_text('closed_text'); ?></p>
      <?php else : ?>
        <p><?php echo tsg_c_text('unavailable_text'); ?></p>
      <?php endif; ?>

      <?php if ($tickets['open']) : ?>
        <div class="tsg-stemmen-tickets">
          <h3><?php echo esc_html(tsg_c('tickets_title', 'planning')); ?></h3>
          <p><?php echo tsg_c_text('tickets_text', 'planning'); ?></p>
          <div class="tsg-stemmen-content">
            <a class="wp-block-button__link" href="<?php echo esc_url($tickets['url']); ?>">
              <?php echo esc_html($tickets['label']); ?> <span aria-hidden="true">→</span>
            </a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>