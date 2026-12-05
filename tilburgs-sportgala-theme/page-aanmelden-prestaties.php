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
        <?php echo esc_html(tsg_c('hero_title')); ?>
        <span class="tsg-hero-title-spark" aria-hidden="true"></span>
      </h1>

      <p class="tsg-recap-hero__intro tsg-hero-description"><?php echo tsg_c_text('hero_intro'); ?></p>

      <div class="hero-actions tsg-recap-hero__actions">
        <a class="button button-gold"
           href="#categorieen">
          <?php echo esc_html(tsg_c('hero_button')); ?>
        </a>
      </div>
    </div>
    <a class="tsg-hero-scroll" href="#categorieen">
      <span class="tsg-hero-scroll-track" aria-hidden="true">
        <span class="tsg-hero-scroll-spark"></span>
      </span>
      <span><?php echo esc_html(tsg_c('hero_scroll')); ?></span>
    </a>
  </section>

<?php
$categories = [];
foreach (tsg_c_rows('categories') as $index => $row) {
    $anchor = sanitize_title($row['anchor'] ?? '') ?: 'categorie-' . ($index + 1);
    $categories[] = $row + [
        'id' => $anchor,
        'target' => '#' . $anchor,
        'image_url' => tsg_image_url($row['image'] ?? '', 'large'),
        'is_closed' => !empty($row['closed']),
    ];
}
$first_choice = $categories[0] ?? null;
$closed_prompt = tsg_c('picker_closed');
$open_prompt = tsg_c('picker_prompt');
?>

<?php if ($first_choice) : ?>
<section id="categorieen" class="tsg-picker" aria-labelledby="tsg-picker-title"
         data-prompt="<?php echo esc_attr($open_prompt); ?>"
         data-closed-prompt="<?php echo esc_attr($closed_prompt); ?>">
  <div class="container">
    <div class="tsg-picker__panel">

      <div class="tsg-picker__visual">
        <img
          class="tsg-picker__photo"
          src="<?php echo esc_url($first_choice['image_url']); ?>"
          alt=""
          loading="lazy"
          decoding="async"
        >
      </div>

      <div class="tsg-picker__card">
        <h2 id="tsg-picker-title"><?php echo esc_html(tsg_c('picker_title')); ?></h2>

        <p class="tsg-picker__prompt"><?php echo esc_html($first_choice['is_closed'] ? $closed_prompt : $open_prompt); ?></p>
        <p class="tsg-picker__example" aria-hidden="true">
          <span data-picker-example><?php echo esc_html($first_choice['example'] ?? ''); ?></span>
        </p>

        <fieldset class="tsg-picker__fieldset">
          <legend><?php echo esc_html(tsg_c('picker_legend')); ?></legend>

          <div class="tsg-picker__choices">
            <?php foreach ($categories as $index => $choice) : ?>
              <label class="tsg-picker__choice">
                <input
                  type="radio"
                  name="tsg-nomination-category"
                  value="<?php echo esc_attr($choice['target']); ?>"
                  data-image="<?php echo esc_url($choice['image_url']); ?>"
                  data-example="<?php echo esc_attr($choice['example'] ?? ''); ?>"
                  data-button="<?php echo esc_attr($choice['picker_button'] ?? ''); ?>"
                  <?php if ($choice['is_closed']) echo 'data-closed'; ?>
                  <?php checked($index, 0); ?>
                >
                <span><?php echo esc_html($choice['label'] ?? ''); ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </fieldset>

        <div class="hero-actions tsg-picker__actions">
          <a class="button button-gold" data-picker-link
             href="<?php echo esc_url($first_choice['target']); ?>">
            <?php echo esc_html($first_choice['picker_button'] ?? ''); ?>
          </a>
        </div>

        <noscript>
          <ul>
            <?php foreach ($categories as $choice) : ?>
              <li>
                <a href="<?php echo esc_url($choice['target']); ?>">
                  <?php echo esc_html($choice['label'] ?? ''); ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </noscript>
      </div>

    </div>
  </div>
</section>
<?php endif; ?>

<?php foreach ($categories as $index => $category) : ?>
<?php if ($index === 0) : ?><span id="individuele-sporter" aria-hidden="true"></span><?php endif; ?>
<?php if ($category['id'] === 'jeugdsport') : ?><span id="jeugdsport-stimuleringsprijs" aria-hidden="true"></span><?php endif; ?>
<section class="tsg-recap-section tsg-aanmeld-categories <?php echo $index % 2 ? 'tsg-aanmeld-categories--photo-left' : 'tsg-aanmeld-categories--photo-right'; ?>"
         id="<?php echo esc_attr($category['id']); ?>"
         aria-labelledby="<?php echo esc_attr($category['id'] . '-title'); ?>">
  <div class="container tsg-recap-content">
    <header class="tsg-recap-heading">
      <h2 id="<?php echo esc_attr($category['id'] . '-title'); ?>"><?php echo esc_html($category['label'] ?? ''); ?></h2>
      <?php if (!empty($category['intro'])) : ?>
        <p><?php echo nl2br(esc_html($category['intro']), false); ?></p>
      <?php endif; ?>
    </header>

    <?php if ($category['image_url']) : ?>
      <figure class="tsg-aanmeld-detail-photo">
        <img
          src="<?php echo esc_url($category['image_url']); ?>"
          alt=""
          loading="lazy"
          decoding="async"
        >
      </figure>
    <?php endif; ?>

    <div class="tsg-recap-story__copy">
      <?php echo tsg_format_html($category['body'] ?? ''); ?>

      <div class="hero-actions">
        <?php if ($category['is_closed']) : ?>
          <a class="button button-outline" href="#categorieen">
            <?php echo esc_html(tsg_c('back_label')); ?>
          </a>
        <?php else : ?>
          <?php if (!empty($category['form_url']) && !empty($category['form_label'])) : ?>
            <a class="button button-gold" href="<?php echo esc_url(tsg_link($category['form_url'])); ?>">
              <?php echo esc_html($category['form_label']); ?>
            </a>
          <?php endif; ?>
          <?php if (!empty($category['second_url']) && !empty($category['second_label'])) : ?>
            <a class="button button-outline" href="<?php echo esc_url(tsg_link($category['second_url'])); ?>">
              <?php echo esc_html($category['second_label']); ?>
            </a>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php endforeach; ?>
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
      ? picker.dataset.closedPrompt
      : picker.dataset.prompt;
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
