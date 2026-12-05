<?php
defined('ABSPATH') || exit;

$shortlist = $args['shortlist'];
?>

<section class="tsg-recap-section tsg-recap-section--winners tsg-voting-shortlist" id="stem-genomineerden" aria-labelledby="stem-genomineerden-title">
    <div class="container tsg-recap-content">
        <header class="tsg-recap-heading">
            <h2 id="stem-genomineerden-title"><?php echo esc_html(tsg_c('shortlist_title')); ?></h2>
            <p><?php echo esc_html(get_the_title($shortlist['edition'])); ?></p>
        </header>

        <?php foreach (tsg_nominee_categories() as $category => $label) : ?>
            <?php if (empty($shortlist['groups'][$category])) { continue; } ?>

            <div class="tsg-voting-category">
                <h3><?php echo esc_html($label); ?></h3>
                <ul class="tsg-voting-nominees">
                    <?php foreach ($shortlist['groups'][$category] as $nominee) : ?>
                        <li>
                            <?php echo get_the_post_thumbnail($nominee->ID, 'medium_large', ['loading' => 'lazy']); ?>
                            <div class="tsg-voting-nominee__text">
                                <h4><?php echo esc_html(get_the_title($nominee)); ?></h4>
                                <?php if (has_excerpt($nominee)) : ?>
                                    <p><?php echo esc_html(wp_strip_all_tags($nominee->post_excerpt)); ?></p>
                                <?php endif; ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</section>
