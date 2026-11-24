<?php
defined('ABSPATH') || exit;

$edition_query = $args['query'];
$recaps = $args['recaps'];
?>

<section class="tsg-recap-section tsg-recap-section--photos tsg-recap-editions" id="edities" aria-label="Terugblik per editie">
    <div class="container tsg-recap-content">
        <?php while ($edition_query->have_posts()) : $edition_query->the_post(); ?>
            <?php
            $id = get_the_ID();
            $gala_date = tsg_edition_date((string) get_post_meta($id, '_tsg_gala_date', true));
            $recap = $recaps[$id];
            ?>
            <article class="tsg-recap-edition" id="editie-<?php echo (int) $id; ?>" aria-labelledby="editie-<?php echo (int) $id; ?>-title">
                <header class="tsg-recap-heading">
                    <h2 id="editie-<?php echo (int) $id; ?>-title"><?php echo esc_html(get_the_title()); ?></h2>
                    <?php if ($gala_date) : ?>
                        <time datetime="<?php echo esc_attr($gala_date->format('Y-m-d')); ?>">
                            <?php echo esc_html(wp_date(get_option('date_format'), $gala_date->getTimestamp(), wp_timezone())); ?>
                        </time>
                    <?php endif; ?>
                    <p><a href="#terugblik-jaren">Kies een andere editie</a></p>
                </header>

                <?php the_post_thumbnail('large', ['class' => 'tsg-recap-edition__cover', 'loading' => 'lazy']); ?>

                <?php if ($recap['aftermovie']) : ?>
                    <section>
                        <h3>Aftermovie</h3>
                        <div class="tsg-recap-video">
                            <?php
                            $embed = wp_oembed_get($recap['aftermovie'], ['width' => 1200, 'height' => 675, 'discover' => false]);
                            if ($embed) {
                                echo $embed;
                            } else {
                                ?>
                                <a class="tsg-recap-video__fallback" href="<?php echo esc_url($recap['aftermovie']); ?>">Bekijk de aftermovie ↗</a>
                                <?php
                            }
                            ?>
                        </div>
                    </section>
                <?php endif; ?>

                <?php if ($recap['results']) : ?>
                    <section class="tsg-results-board">
                        <div class="tsg-results-board__top">
                            <h3>Uitslag</h3>
                            <span class="tsg-results-board__lights" aria-hidden="true"></span>
                        </div>
                        <dl class="tsg-results-board__list">
                            <?php foreach ($recap['results'] as [$category, $winner]) : ?>
                                <div class="tsg-results-board__row">
                                    <dt><?php echo esc_html($category); ?></dt>
                                    <dd><?php echo esc_html($winner); ?></dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>
                    </section>
                <?php endif; ?>

                <?php if ($recap['clips']) : ?>
                    <section>
                        <h3>Filmpjes van genomineerden</h3>
                        <ul class="tsg-recap-edition__clips">
                            <?php foreach ($recap['clips'] as [$label, $url]) : ?>
                                <li><a href="<?php echo esc_url($url); ?>"><span aria-hidden="true">▶</span> <?php echo esc_html($label); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endif; ?>

                <?php if (trim(get_the_content()) !== '') : ?>
                    <section class="tsg-recap-edition__content">
                        <?php if ($recap['photos']) : ?><h3>Foto’s van de avond</h3><?php endif; ?>
                        <?php the_content(); ?>
                    </section>
                <?php endif; ?>
            </article>
        <?php endwhile; ?>
        <?php wp_reset_postdata(); ?>
    </div>
</section>
