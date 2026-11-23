<?php
defined('ABSPATH') || exit;

$hero_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
$scroll_target = $args['scroll_target'] ?? '';
$scroll_label = $args['scroll_label'] ?? '';
?>

<section
  class="tsg-recap-hero tsg-inner-hero"
  aria-labelledby="tsg-recap-title"
  style="--recap-hero-image: <?php
    echo $hero_image ? 'url(' . esc_url($hero_image) . ')' : 'none';
  ?>;"
>
  <div class="container tsg-recap-hero__inner tsg-hero-reveal">
    <h1 id="tsg-recap-title" class="tsg-hero-title">
      <?php the_title(); ?>
      <span class="tsg-hero-title-spark" aria-hidden="true"></span>
    </h1>

    <div class="tsg-stemmen-content tsg-hero-description">
      <?php the_content(); ?>
    </div>
  </div>

  <?php if ($scroll_target && $scroll_label) : ?>
    <a class="tsg-hero-scroll" href="<?php echo esc_url($scroll_target); ?>">
      <span class="tsg-hero-scroll-track" aria-hidden="true">
        <span class="tsg-hero-scroll-spark"></span>
      </span>
      <span><?php echo esc_html($scroll_label); ?></span>
    </a>
  <?php endif; ?>
</section>