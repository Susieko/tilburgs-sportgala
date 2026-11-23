<?php
/**
 * Article view for Sportgala news posts.
 */

defined('ABSPATH') || exit;

$post_id = get_queried_object_id();
$news_category = 'sportgala-nieuws';

if (!is_singular('post') || !has_category($news_category, $post_id)) {
    require get_theme_file_path('index.php');
    return;
}

$stylesheet = 'assets/css/sportgala-news.css';
$stylesheet_file = get_theme_file_path($stylesheet);

wp_enqueue_style(
    'tsg-sportgala-news',
    get_theme_file_uri($stylesheet),
    ['tsg-theme'],
    is_file($stylesheet_file) ? (string) filemtime($stylesheet_file) : null
);

$about_page = get_page_by_path('over-ons');
$news_url = ($about_page ? get_permalink($about_page) : home_url('/over-ons/')) . '#nieuws';

get_header();
?>

<main id="main" class="tsg-news-page">
  <?php while (have_posts()) : the_post(); ?>
    <article <?php post_class('tsg-news-article'); ?>>
      <header class="container tsg-news-article__header">
        <a class="tsg-news-page__back" href="<?php echo esc_url($news_url); ?>">
          <span aria-hidden="true">←</span> Terug naar nieuws
        </a>

        <div class="tsg-news-article__heading">
          <time datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>">
            <?php echo esc_html(get_the_date('j F Y')); ?>
          </time>
          <h1><?php the_title(); ?></h1>
        </div>
      </header>

      <?php if (has_post_thumbnail() && !post_password_required()) : ?>
        <div class="container">
          <figure class="tsg-news-article__photo">
            <?php the_post_thumbnail('large', [
                'loading'  => 'eager',
                'decoding' => 'async',
                'sizes'    => '(max-width: 840px) calc(100vw - 38px), (max-width: 1200px) calc(100vw - 64px), 1120px',
            ]); ?>

            <?php $photo_caption = get_the_post_thumbnail_caption(); ?>
            <?php if ($photo_caption) : ?>
              <figcaption><?php echo wp_kses_post($photo_caption); ?></figcaption>
            <?php endif; ?>
          </figure>
        </div>
      <?php endif; ?>

      <div class="container">
        <div class="tsg-news-article__body">
          <?php the_content(); ?>
          <?php wp_link_pages(['before' => '<nav aria-label="Artikelpagina’s">Pagina’s: ', 'after' => '</nav>']); ?>
        </div>
      </div>
    </article>
  <?php endwhile; ?>

  <?php
  $related_posts = get_posts([
      'post_type'           => 'post',
      'post_status'         => 'publish',
      'category_name'       => $news_category,
      'posts_per_page'      => 2,
      'post__not_in'        => [$post_id],
      'ignore_sticky_posts' => true,
      'has_password'        => false,
  ]);
  ?>

  <?php if ($related_posts) : ?>
    <section class="tsg-news-related" aria-labelledby="tsg-news-related-title">
      <div class="container">
        <h2 id="tsg-news-related-title">Meer Sportgala-nieuws</h2>

        <ul class="tsg-news-related__list" role="list">
          <?php foreach ($related_posts as $related_post) : ?>
            <li>
              <a href="<?php echo esc_url(get_permalink($related_post)); ?>">
                <span><?php echo esc_html(get_the_title($related_post)); ?></span>
                <span aria-hidden="true">↗</span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>
  <?php endif; ?>
</main>

<?php get_footer(); ?>
