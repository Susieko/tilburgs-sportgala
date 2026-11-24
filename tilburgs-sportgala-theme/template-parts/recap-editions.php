<?php
defined('ABSPATH') || exit;

$edition_query = $args['query'];
?>

<section class="tsg-recap-section tsg-recap-section--photos tsg-recap-editions" id="edities" aria-labelledby="edities-title">
    <div class="container tsg-recap-content">
        <header class="tsg-recap-heading">
            <h2 id="edities-title">Terugblik per editie</h2>
        </header>

        <?php while ($edition_query->have_posts()) : $edition_query->the_post(); ?>
            <?php $gala_date = tsg_edition_date((string) get_post_meta(get_the_ID(), '_tsg_gala_date', true)); ?>
            <article class="tsg-recap-edition" id="editie-<?php the_ID(); ?>" aria-labelledby="editie-<?php the_ID(); ?>-title">
                <h3 id="editie-<?php the_ID(); ?>-title"><?php echo esc_html(get_the_title()); ?></h3>

                <?php if ($gala_date) : ?>
                    <time datetime="<?php echo esc_attr($gala_date->format('Y-m-d')); ?>">
                        <?php echo esc_html(wp_date(get_option('date_format'), $gala_date->getTimestamp(), wp_timezone())); ?>
                    </time>
                <?php endif; ?>

                <?php the_post_thumbnail('large', ['class' => 'tsg-recap-edition__cover', 'loading' => 'lazy']); ?>
                <div class="tsg-recap-edition__content"><?php the_content(); ?></div>
            </article>
        <?php endwhile; ?>
        <?php wp_reset_postdata(); ?>
    </div>
</section>
