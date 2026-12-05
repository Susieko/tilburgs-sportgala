<?php
/**
 * Template Name: Over ons
 * Template Post Type: page
 */

defined('ABSPATH') || exit;

$stylesheet = 'assets/css/terugblik.css';
$css_file = get_theme_file_path($stylesheet);

wp_enqueue_style(
    'tsg-terugblik',
    get_theme_file_uri($stylesheet),
    ['tsg-theme'],
    file_exists($css_file) ? (string) filemtime($css_file) : null
);

$board_members = array_values(array_filter(tsg_c_rows('board'), static function ($member) {
    return ($member['name'] ?? '') !== '';
}));

$portrait_attributes = [
    'class'    => 'tsg-board-caption-photo',
    'alt'      => '',
    'loading'  => 'lazy',
    'decoding' => 'async',
    'sizes' => '(max-width: 600px) 96px, 112px',
];

$about_stylesheet = 'assets/css/over-ons.css';
$about_css_file = get_theme_file_path($about_stylesheet);

wp_enqueue_style(
    'tsg-over-ons',
    get_theme_file_uri($about_stylesheet),
    ['tsg-terugblik'],
    file_exists($about_css_file) ? (string) filemtime($about_css_file) : null
);

get_header(null, ['hero_overlay' => true]);
?>

<main id="main" class="tsg-recap tsg-stemmen tsg-over-ons">

  <?php while (have_posts()) : the_post(); ?>
    <?php get_template_part('template-parts/editable-hero', null, [
        'scroll_target' => '#de-stichting',
        'scroll_label'  => 'Leer de stichting kennen',
    ]); ?>
  <?php endwhile; ?>

  <section
    id="de-stichting"
    class="tsg-recap-section tsg-about-foundation"
    aria-labelledby="stichting-titel"
  >
    <div class="container tsg-foundation-feature">
      <div class="tsg-foundation-feature__copy">
        <header>
          <p class="tsg-about-kicker"><?php echo esc_html(tsg_c('foundation_kicker')); ?></p>
          <h2 id="stichting-titel" class="tsg-about-heading">
            <?php echo esc_html(tsg_c('foundation_title')); ?>
          </h2>
        </header>

        <p class="tsg-foundation-feature__lead"><?php echo tsg_c_text('foundation_lead'); ?></p>

        <?php echo tsg_c_html('foundation_body'); ?>
      </div>

      <?php $foundation_photo = tsg_image_tag(tsg_c_raw('foundation_photo'), 'large', [
          'alt' => tsg_c('foundation_photo_alt'),
          'loading' => 'lazy',
          'decoding' => 'async',
      ]); ?>
      <?php if ($foundation_photo) : ?>
        <figure class="tsg-foundation-feature__photo"><?php echo $foundation_photo; ?></figure>
      <?php endif; ?>
    </div>
  </section>

  <section
    id="het-bestuur"
    class="tsg-recap-section tsg-about-board"
    aria-labelledby="bestuur-titel"
  >
    <div class="container">

      <div class="tsg-board-stage" data-board-stage>
        <h2 id="bestuur-titel"><?php echo esc_html(tsg_c('board_title')); ?></h2>

        <p class="tsg-board-stage__intro"><?php echo esc_html(tsg_c('board_intro')); ?></p>

        <?php $board_count = max(1, count($board_members)); ?>
        <div class="tsg-board-stage__lineup" style="--board-count: <?php echo (int) $board_count; ?>; --board-mobile-count: <?php echo (int) min(5, (int) ceil($board_count / 2)); ?>;">
          <span class="tsg-board-stage__beam" aria-hidden="true"></span>

          <?php foreach ($board_members as $index => $member) : ?>
            <?php [$name, $role, $portrait] = [$member['name'], $member['role'] ?? '', $member['photo'] ?? '']; ?>
            <button
              type="button"
              class="tsg-board-stage__person"
              data-name="<?php echo esc_attr($name); ?>"
              data-role="<?php echo esc_attr($role); ?>"
              aria-label="<?php echo esc_attr($name . ', ' . $role); ?>"
              aria-pressed="<?php echo $index === 0 ? 'true' : 'false'; ?>"
            >
              <span class="tsg-board-stage__figure" aria-hidden="true"></span>

              <template class="tsg-board-stage__portrait-template">
                <?php echo tsg_image_tag($portrait, 'thumbnail', $portrait_attributes); ?>
              </template>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="tsg-board-stage__caption">
          <span class="tsg-board-stage__caption-photo" data-stage-photo>
            <?php echo tsg_image_tag($board_members[0]['photo'] ?? '', 'thumbnail', $portrait_attributes); ?>
          </span>

          <div class="tsg-board-stage__identity">
            <strong data-stage-name><?php echo esc_html($board_members[0]['name'] ?? ''); ?></strong>
            <span data-stage-role><?php echo esc_html($board_members[0]['role'] ?? ''); ?></span>
          </div>
        </div>
      </div>

      <div id="de-jury" class="tsg-about-board__jury tsg-jury-panel">
        <header>
          <h2 id="jury-titel" class="tsg-about-heading"><?php echo esc_html(tsg_c('jury_title')); ?></h2>
          <div class="tsg-jury-panel__summary"><?php echo tsg_c_html('jury_summary'); ?></div>
        </header>

        <ol class="tsg-jury-panel__steps" role="list" aria-labelledby="jury-titel">
          <?php foreach (tsg_c_rows('jury_steps') as $step) : ?>
          <li>
            <h3><?php echo esc_html($step['title'] ?? ''); ?></h3>
            <p><?php echo esc_html($step['text'] ?? ''); ?></p>
          </li>
          <?php endforeach; ?>
        </ol>
      </div>

    </div>
  </section>

  <?php
  $sportgala_news = new WP_Query([
      'post_type'           => 'post',
      'post_status'         => 'publish',
      'category_name'       => 'sportgala-nieuws',
      'posts_per_page'      => 3,
      'ignore_sticky_posts' => true,
      'no_found_rows'       => true,
  ]);
  ?>

  <?php if ($sportgala_news->have_posts()) : ?>
    <section
      id="nieuws"
      class="tsg-recap-section tsg-about-news"
      aria-labelledby="nieuws-titel"
    >
      <div class="container">
        
        <h2 id="nieuws-titel" class="tsg-about-heading"><?php echo esc_html(tsg_c('news_title')); ?></h2>

        <div class="tsg-news-list">
          <?php while ($sportgala_news->have_posts()) : $sportgala_news->the_post(); ?>
            <?php
            $is_lead_story = $sportgala_news->current_post === 0;
            $news_thumbnail = get_the_post_thumbnail(
                get_the_ID(),
                $is_lead_story ? 'large' : 'medium',
                [
                    'class'    => 'tsg-news-entry__photo',
                    'alt'      => '',
                    'loading'  => 'lazy',
                    'decoding' => 'async',
                    'sizes'    => $is_lead_story
                        ? '(max-width: 820px) 92vw, (max-width: 1300px) 52vw, 700px'
                        : '(max-width: 420px) 94px, 160px',
                ]
            );
            ?>
            <article class="tsg-news-entry<?php echo $is_lead_story ? ' tsg-news-entry--lead' : ''; ?>">
              <a class="tsg-news-entry__link" href="<?php the_permalink(); ?>">
                <?php if ($news_thumbnail) : ?>
                  <div class="tsg-news-entry__media">
                    <?php echo $news_thumbnail; ?>
                  </div>
                <?php endif; ?>

                <div class="tsg-news-entry__copy">
                  <time datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>">
                    <?php echo esc_html(get_the_date('j F Y')); ?>
                  </time>
                  <h3><?php the_title(); ?></h3>
                  <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 28, '…')); ?></p>
                </div>
                <span class="tsg-news-entry__more" aria-hidden="true">
                  <?php if ($is_lead_story) : ?>Lees het artikel<?php endif; ?>
                  <span>↗</span>
                </span>
              </a>
            </article>
          <?php endwhile; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php wp_reset_postdata(); ?>

  <section
    id="geschiedenis"
    class="tsg-recap-section tsg-about-history"
    aria-labelledby="geschiedenis-titel"
  >
    <div class="container">

      <h2 id="geschiedenis-titel" class="tsg-about-heading"><?php echo esc_html(tsg_c('history_title')); ?></h2>

      <ol class="tsg-history-milestones" role="list">
        <?php foreach (tsg_c_rows('history') as $milestone) : ?>
        <li<?php echo !empty($milestone['highlight']) ? ' class="tsg-history-milestones__turning-point"' : ''; ?>>
          <p class="tsg-history-milestones__date">
            <?php if (preg_match('/^\d{4}$/', $milestone['date'] ?? '')) : ?>
              <time datetime="<?php echo esc_attr($milestone['date']); ?>"><?php echo esc_html($milestone['date']); ?></time>
            <?php else : ?>
              <?php echo esc_html($milestone['date'] ?? ''); ?>
            <?php endif; ?>
          </p>
          <div class="tsg-history-milestones__story">
            <h3><?php echo esc_html($milestone['title'] ?? ''); ?></h3><br>
            <p><?php echo nl2br(esc_html($milestone['text'] ?? ''), false); ?></p>
          </div>
          <?php $milestone_photo = tsg_image_tag($milestone['photo'] ?? '', 'large', [
              'alt' => $milestone['photo_alt'] ?? '',
              'loading' => 'lazy',
              'decoding' => 'async',
          ]); ?>
          <?php if ($milestone_photo) : ?>
            <figure class="tsg-history-milestones__photo"><?php echo $milestone_photo; ?></figure>
          <?php endif; ?>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

</main>

<script>
(() => {
  const stage = document.querySelector('[data-board-stage]');
  if (!stage) return;

  const lineup = stage.querySelector('.tsg-board-stage__lineup');
  const people = [...lineup.querySelectorAll('.tsg-board-stage__person')];
  const photoSlot = stage.querySelector('[data-stage-photo]');
  const nameLabel = stage.querySelector('[data-stage-name]');
  const roleLabel = stage.querySelector('[data-stage-role]');
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');

  let current = 0;
  let timer;
  let manual = false;

  function positionBeam() {
    const person = people[current];
    lineup.style.setProperty('--beam-x', `${person.offsetLeft}px`);
    lineup.style.setProperty('--beam-y', `${person.offsetTop}px`);
    lineup.style.setProperty('--beam-width', `${person.offsetWidth}px`);
    lineup.style.setProperty('--beam-height', `${person.offsetHeight}px`);
  }

  function selectPerson(index) {
    if (index === current) return;

    people[current].setAttribute('aria-pressed', 'false');
    current = index;

    const person = people[index];
    person.setAttribute('aria-pressed', 'true');

    nameLabel.textContent = person.dataset.name;
    roleLabel.textContent = person.dataset.role;

    const template = person.querySelector('template');
    photoSlot.replaceChildren(template.content.cloneNode(true));

    positionBeam();
  }

  function stopTour() {
    manual = true;
    window.clearTimeout(timer);
  }

  function advance() {
    if (manual || motion.matches || current >= people.length - 1) return;

    timer = window.setTimeout(() => {
      selectPerson(current + 1);
      advance();
    }, 2100);
  }

  people.forEach((person, index) => {
    function choose() {
      stopTour();
      selectPerson(index);
    }

    person.addEventListener('focus', choose);
    person.addEventListener('click', choose);
  });

  positionBeam();

  if ('ResizeObserver' in window) {
    new ResizeObserver(positionBeam).observe(lineup);
  } else {
    window.addEventListener('resize', positionBeam);
  }

  motion.addEventListener('change', stopTour);

  if ('IntersectionObserver' in window && !motion.matches) {
    const observer = new IntersectionObserver(([entry]) => {
      window.clearTimeout(timer);
      if (entry.intersectionRatio >= 0.5) advance();
    }, { threshold: 0.5 });

    observer.observe(lineup);
  }
})();

(() => {
  const about = document.querySelector('.tsg-over-ons');
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');

  if (!about || motion.matches || !('IntersectionObserver' in window)) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(({ target, isIntersecting }) => {
      if (!isIntersecting) return;

      target.classList.add('tsg-recap-reveal');
      observer.unobserve(target);
    });
  }, { threshold: 0.15 });

  const groups = [
    ['.tsg-foundation-feature__copy', 0, 0],
    ['.tsg-foundation-feature__photo', 85, 0],
    ['.tsg-jury-panel__steps > li', 0, 75],
    ['.tsg-news-entry', 0, 60],
    ['.tsg-history-milestones > li', 0, 0],
  ];

  groups.forEach(([selector, delay, stagger]) => {
    about.querySelectorAll(selector).forEach((element, index) => {
      element.style.setProperty('--recap-reveal-delay', `${delay + index * stagger}ms`);
      observer.observe(element);
    });
  });
})();
</script>

<?php get_footer(); ?>

