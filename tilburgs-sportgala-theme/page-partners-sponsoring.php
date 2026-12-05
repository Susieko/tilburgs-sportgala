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

$partner_logos = tsg_partner_logos();

$sponsor_amounts = [
    'brons'  => tsg_c('amount_brons'),
    'zilver' => tsg_c('amount_zilver'),
    'goud'   => tsg_c('amount_goud'),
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
      <h2 id="onze-partners-title"><?php echo esc_html(tsg_c('partners_title')); ?></h2>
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
              <?php if ($partner['url'] && !$is_duplicate) : ?><a href="<?php echo esc_url($partner['url']); ?>" target="_blank" rel="noopener"><?php endif; ?>
              <img
                src="<?php echo esc_url($partner['image']); ?>"
                alt="<?php echo esc_attr($is_duplicate ? '' : $partner['name']); ?>"
                loading="lazy"
                decoding="async"
              >
              <?php if ($partner['url'] && !$is_duplicate) : ?></a><?php endif; ?>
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
        <?php $story_photo = tsg_image_tag(tsg_c_raw('story_photo'), 'large', ['alt' => '', 'loading' => 'lazy', 'decoding' => 'async']); ?>
        <?php if ($story_photo) : ?>
        <figure class="tsg-sponsor-story__photo"><?php echo $story_photo; ?></figure>
        <?php endif; ?>

        <div class="tsg-sponsor-story__copy">
          <h2 id="sponsor-story-title"><?php echo esc_html(tsg_c('story_title')); ?></h2>

          <?php echo tsg_c_html('story_text'); ?>

          <a class="tsg-recap-text-link" href="#sponsormogelijkheden">
            <?php echo esc_html(tsg_c('story_link')); ?> <span aria-hidden="true">↓</span>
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
            <h2 id="sponsor-packages-title"><?php echo esc_html(tsg_c('packages_title')); ?></h2>

            <p><?php echo tsg_c_text('packages_intro'); ?></p>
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
              <?php foreach (tsg_c_rows('table_rows') as $table_row) : ?>
              <tr>
                <th scope="row"><?php echo esc_html($table_row['label'] ?? ''); ?></th>
                <td><?php echo esc_html($table_row['brons'] ?? ''); ?></td>
                <td><?php echo esc_html($table_row['zilver'] ?? ''); ?></td>
                <td><?php echo esc_html($table_row['goud'] ?? ''); ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <?php if (tsg_c('packages_note') !== '') : ?>
        <p class="tsg-sponsor-packages__note"><?php echo tsg_c_text('packages_note'); ?></p>
        <?php endif; ?>

        <div class="tsg-stemmen-content">
          <div class="wp-block-buttons">
            <div class="wp-block-button">
              <a
                class="wp-block-button__link"
                href="<?php echo esc_url(tsg_link(tsg_c('packages_button_url'))); ?>"
              >
                <?php echo esc_html(tsg_c('packages_button')); ?>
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