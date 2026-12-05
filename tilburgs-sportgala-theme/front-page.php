<?php
get_header();

$phase = tsg_phase();
$tickets = tsg_tickets();
$hero_image = tsg_c_raw('hero_image');
$spotlight = tsg_c_rows('spotlight');
?>



<main id="main">

    <!-- =====================================
         HERO
    ====================================== -->

    <section class="hero-shell container" aria-labelledby="hero-heading">

        <div class="hero">

            <!-- Performers -->
            <div class="hero-art" aria-hidden="true">
<?php if ($hero_image === 'assets/images/hero-image.webp') : ?>
                <img
    src="<?php echo esc_url(get_theme_file_uri('assets/images/hero-image.webp')); ?>"
    srcset="<?php echo esc_url(get_theme_file_uri('assets/images/hero-image-480.webp')); ?> 480w,
    <?php echo esc_url(get_theme_file_uri('assets/images/hero-image-768.webp')); ?> 768w,
            <?php echo esc_url(get_theme_file_uri('assets/images/hero-image-960.webp')); ?> 960w,
            <?php echo esc_url(get_theme_file_uri('assets/images/hero-image.webp')); ?> 1672w"
    sizes="(max-width: 620px) 100vw, 75vw"
    alt=""
    width="1672"
    height="941"
    fetchpriority="high"
>
<?php else : ?>
                <?php echo tsg_image_tag($hero_image, 'full', ['alt' => '', 'fetchpriority' => 'high', 'sizes' => '(max-width: 620px) 100vw, 75vw']); ?>
<?php endif; ?>
            </div>

            <div class="hero-glitter" aria-hidden="true"></div>

            <!-- Hero content -->
            <div class="hero-copy">

                <h1 id="hero-heading">
                    <?php echo esc_html(tsg_c('hero_title_1')); ?><br>
                    <?php echo esc_html(tsg_c('hero_title_2')); ?><br>
                    <span><?php echo esc_html(tsg_c('hero_title_3')); ?></span>
                </h1>

                <p class="hero-date">
                    <svg
                        class="hero-calendar"
                        aria-hidden="true"
                        width="23"
                        height="23"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M7 3v4M17 3v4M3 10h18"/>
                        <path d="M8 15h3v3H8z"/>
                    </svg>

                    <?php echo esc_html(tsg_c('event_date_label', 'global')); ?>
                </p>

                
                <div class="hero-event-meta">
                    <span class="hero-event-meta__time">
                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             aria-hidden="true">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 7v5l3 2"></path>
                        </svg>
                        <?php echo esc_html(tsg_c('event_time', 'global')); ?>
                    </span>

                    <a
                        class="hero-event-meta__location"
                        href="<?php echo esc_url(tsg_c('venue_map_url', 'global')); ?>"
                        aria-label="<?php echo esc_attr('Bekijk de locatie van ' . tsg_c('venue_name', 'global') . ' op de kaart'); ?>"
                    >
                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             aria-hidden="true">
                            <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"></path>
                            <circle cx="12" cy="10" r="2.5"></circle>
                        </svg>
                        <?php echo esc_html(tsg_c('venue_name', 'global')); ?>
                        <span aria-hidden="true">↗</span>
                    </a>
                </div>


                <p class="hero-lead"><?php echo tsg_c_text('hero_lead'); ?></p>

<?php
$hero_primary_by_phase = [
    'registration' => [tsg_c('hero_btn_register'), tsg_registration_url()],
    'voting'       => [tsg_c('hero_btn_vote'), home_url('/stemmen/')],
];

[$hero_label, $hero_url] = $hero_primary_by_phase[$phase['key']]
    ?? [tsg_c('hero_btn_default'), tsg_link(tsg_c('hero_btn_default_url'))];
?>

<div class="hero-actions">
    <a class="button button-gold" href="<?php echo esc_url($hero_url); ?>">
        <?php echo esc_html($hero_label); ?>
        <span aria-hidden="true">→</span>
    </a>

    <?php if ($tickets['open']) : ?>
    <a class="button button-outline button-tickets" href="<?php echo esc_url($tickets['url']); ?>">
        <?php echo esc_html($tickets['label']); ?>
        <span aria-hidden="true">→</span>
    </a>
    <?php else : ?>
    <a class="button button-outline" href="<?php echo esc_url(tsg_link(tsg_c('hero_btn_recap_url'))); ?>">
        <?php echo esc_html(tsg_c('hero_btn_recap')); ?>
        <span aria-hidden="true">→</span>
    </a>
    <?php endif; ?>
</div>

                <div class="phase-pill">
                    <span class="phase-glow" aria-hidden="true"></span>
                    <strong><?php echo esc_html($phase['eyebrow']); ?></strong>
                    <span><?php echo esc_html($phase['message']); ?></span>
                </div>

            </div>
            <!-- END hero-copy -->


            <!-- =====================================
                 EVENT TIMELINE
            ====================================== -->


            <?php $gala_steps = tsg_c_rows('steps'); ?>

            <div class="gala-milestones" aria-label="De drie stappen van het Sportgala">

                <!-- Reusable vector artwork -->
                <svg class="gala-milestones__symbols"
                     xmlns="http://www.w3.org/2000/svg"
                     aria-hidden="true">

                    <defs>

                        <!-- Real laurel branch -->
                       
<symbol id="gala-laurel" viewBox="0 0 42 90">
    <!-- Curved central stem -->
    <path
        d="M34 85 C14 72 7 54 10 36
           C12 22 21 10 33 4"
        fill="none"
        stroke="currentColor"
        stroke-width="1.5"
        stroke-linecap="round"
    />

    <!-- Pointed, natural-looking leaves -->
    <g fill="currentColor">
        <path d="M31 9 Q24 5 29 0 Q36 2 31 9Z"/>
        <path d="M23 17 Q13 14 16 7 Q25 10 23 17Z"/>
        <path d="M16 28 Q6 24 9 17 Q18 20 16 28Z"/>
        <path d="M11 40 Q2 35 5 28 Q14 32 11 40Z"/>
        <path d="M12 53 Q2 49 4 42 Q14 45 12 53Z"/>
        <path d="M17 66 Q7 63 8 55 Q19 59 17 66Z"/>
        <path d="M25 77 Q15 75 15 67 Q26 70 25 77Z"/>

        <path d="M24 17 Q27 9 36 10 Q34 18 24 17Z"/>
        <path d="M16 29 Q23 21 32 24 Q27 31 16 29Z"/>
        <path d="M12 42 Q20 34 29 38 Q24 45 12 42Z"/>
        <path d="M13 55 Q22 48 30 53 Q24 59 13 55Z"/>
        <path d="M19 68 Q29 61 36 67 Q30 72 19 68Z"/>
    </g>
</symbol>


                        <!-- Nomination pencil -->
                        <symbol id="gala-icon-nominate" viewBox="0 0 24 24">
                            <path d="M4 20l4.5-1 11-11a2.1 2.1 0 0 0-3-3l-11 11L4 20z"/>
                            <path d="m14.5 7.5 3 3M4 22h16"/>
                        </symbol>

                        <!-- Community voting -->
                        <symbol id="gala-icon-voters" viewBox="0 0 24 24">
                            <circle cx="12" cy="7" r="3"/>
                            <path d="M5 20v-2a7 7 0 0 1 14 0v2"/>
                            <path d="M5.5 6a2.5 2.5 0 1 0 0 5"/>
                            <path d="M3 19v-2a5 5 0 0 1 3-4.6"/>
                            <path d="M18.5 6a2.5 2.5 0 1 1 0 5"/>
                            <path d="M21 19v-2a5 5 0 0 0-3-4.6"/>
                        </symbol>

                        <!-- Gala trophy -->
                        <symbol id="gala-icon-trophy" viewBox="0 0 24 24">
                            <path d="M7 3h10v6a5 5 0 0 1-10 0V3z"/>
                            <path d="M7 5H4v3a4 4 0 0 0 4 4"/>
                            <path d="M17 5h3v3a4 4 0 0 1-4 4"/>
                            <path d="M12 14v6M8 21h8"/>
                        </symbol>

                    </defs>
                </svg>

                <?php foreach ($gala_steps as $step) : ?>

                    <div class="gala-milestone">

                        <svg class="gala-milestone__laurel"
                             aria-hidden="true">
                            <use href="#gala-laurel"></use>
                        </svg>

                        <div class="gala-milestone__content">

                            <svg class="gala-milestone__icon"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round"
                                 aria-hidden="true">
                                <use href="#gala-icon-<?php echo esc_attr($step['icon']); ?>"></use>
                            </svg>

                            <h2><?php echo esc_html($step['title'] ?? ''); ?></h2>

                            <p><?php echo esc_html($step['text'] ?? ''); ?></p>

                        </div>

                        <svg class="gala-milestone__laurel gala-milestone__laurel--right"
                             aria-hidden="true">
                            <use href="#gala-laurel"></use>
                        </svg>

                    </div>

                <?php endforeach; ?>

            </div>


            <!-- =====================================
                 SCROLL INDICATOR
            ====================================== -->

            <a href="#categorieen" class="hero-scroll-link">

                <span><?php echo esc_html(tsg_c('hero_scroll')); ?></span>

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M12 4v16"/>
                    <path d="m6 14 6 6 6-6"/>
                </svg>

            </a>

        </div>
        <!-- END hero -->

    </section>
    <!-- END hero section -->


    <!-- =====================================
         CATEGORIES
    ====================================== -->

    <section class="section categories" id="categorieen" aria-labelledby="categories-heading">

        <div class="container">

            <div class="section-heading">

                <div>
        

<h2 id="categories-heading">

<?php echo esc_html(tsg_c('categories_title')); ?>
<span class="category-title-sparkle" aria-hidden="true">✦</span>

</h2>


                </div>

                <p><?php echo tsg_c_text('categories_intro'); ?></p>

            </div>




<!-- ======================================
     SPORTGALA SPOTLIGHT SHOWCASE
======================================= -->

<!-- Category navigation -->

<!-- Interactive category navigation -->
<?php
$is_nomination_phase = $phase['key'] === 'registration';
$spotlight_data = [];
foreach ($spotlight as $index => $item) {
    $spotlight_data['cat-' . $index] = [
        'label' => mb_strtoupper($item['label'] ?? ''),
        'title' => $item['title'] ?? '',
        'accent' => $item['accent'] ?? '',
        'description' => $item['text'] ?? '',
        'image' => tsg_image_url($item['image'] ?? '', 'large'),
        'link' => $is_nomination_phase ? tsg_link($item['link'] ?? '') : $hero_url,
        'button' => $is_nomination_phase ? ($item['button'] ?? '') : $hero_label,
    ];
}
$spotlight_keys = array_keys($spotlight_data);
$spotlight_count = count($spotlight_keys);
$spotlight_first = $spotlight_data[$spotlight_keys[0] ?? ''] ?? null;
$spotlight_prev = $spotlight_count > 1 ? $spotlight_data[$spotlight_keys[$spotlight_count - 1]] : null;
$spotlight_next = $spotlight_count > 1 ? $spotlight_data[$spotlight_keys[1]] : null;
?>
<?php if ($spotlight_first) : ?>
<div class="spotlight-categories"
     aria-label="Sportgala categorieën"
     data-spotlight-data="<?php echo esc_attr(wp_json_encode($spotlight_data)); ?>">

    <?php foreach ($spotlight as $index => $item) : ?>
    <button type="button"
        class="spotlight-category<?php echo $index === 0 ? ' is-active' : ''; ?>"
        data-spotlight="<?php echo esc_attr('cat-' . $index); ?>"
        aria-pressed="<?php echo $index === 0 ? 'true' : 'false'; ?>">
        <span class="spotlight-category-icon"
              aria-hidden="true"><?php echo esc_html($item['icon'] ?? ''); ?></span>
        <span><?php echo esc_html($item['label'] ?? ''); ?></span>
    </button>
    <?php endforeach; ?>

</div>



<!-- Main spotlight stage -->
<div class="spotlight-stage">

    <div class="spotlight-stage-glow" aria-hidden="true"></div>

    <?php foreach (['left' => $spotlight_prev, 'right' => $spotlight_next] as $side => $preview) : ?>
    <?php if (!$preview) { continue; } ?>
    <article class="spotlight-preview spotlight-preview--<?php echo esc_attr($side); ?>">

        <img
            src="<?php echo esc_url($preview['image']); ?>"
            alt=""
            loading="lazy"
        >

        <div class="spotlight-preview-content">
            <span><?php echo esc_html($preview['label']); ?></span>
            <h3><?php echo esc_html(trim($preview['title'] . ' ' . $preview['accent'])); ?></h3>
        </div>

<button
    type="button"
    class="spotlight-preview-trigger"
    aria-label="<?php echo esc_attr('Bekijk ' . mb_strtolower($preview['label'])); ?>">
</button>

    </article>
    <?php if ($side === 'left') : ?>

    <!-- Main featured category -->
    <article class="spotlight-feature">

        <img
            src="<?php echo esc_url($spotlight_first['image']); ?>"
            alt=""
            loading="lazy"
        >

        <div class="spotlight-feature-content">

            <p class="spotlight-eyebrow">
                <?php echo esc_html($spotlight_first['label']); ?>
            </p>

            <h3>
                <?php echo esc_html($spotlight_first['title']); ?><br>
                <em><?php echo esc_html($spotlight_first['accent']); ?></em>
            </h3>

            <p class="spotlight-description">
                <?php echo esc_html($spotlight_first['description']); ?>
            </p>

<a
    class="spotlight-button"
    href="<?php echo esc_url($spotlight_first['link']); ?>"
>
    <span data-spotlight-label>
        <?php echo esc_html($spotlight_first['button']); ?>
    </span>
    <span aria-hidden="true">→</span>
</a>

        </div>

    </article>
    <?php endif; ?>
    <?php endforeach; ?>

</div>
<?php endif; ?>
<!-- END spotlight-stage -->




            <?php if (tsg_c('categories_note') !== '') : ?>
            <p class="section-note"><?php echo tsg_c_text('categories_note'); ?></p>
            <?php endif; ?>

        </div>

    </section>


<!-- ======================================
     WAAROM HET SPORTGALA?
======================================= -->


<section class="gala-scoreboard" id="waarom-sportgala"
         aria-labelledby="scoreboard-title">

    <div class="container">

        <div class="gala-scoreboard__heading">

            <h2 id="scoreboard-title">
                <?php echo esc_html(tsg_c('why_title')); ?>
            </h2>
        </div>

        <div class="gala-scoreboard__stage">

            <!-- Stadium truss -->
            <div class="gala-scoreboard__truss" aria-hidden="true"></div>

            <!-- Stadium floodlights -->
            <?php foreach (['left', 'right'] as $side) : ?>
                <div class="gala-scoreboard__lamp gala-scoreboard__lamp--<?php echo esc_attr($side); ?>"
                     aria-hidden="true">
                    <?php for ($i = 0; $i < 9; $i++) : ?>
                        <i></i>
                    <?php endfor; ?>
                </div>
            <?php endforeach; ?>

            <!-- Raised central logo -->
            <div class="gala-scoreboard__crest">
                <img
                    src="<?php echo esc_url(
                        get_theme_file_uri('assets/images/logo-name.png')
                    ); ?>"
                    alt="Tilburgs Sportgala"
                >
            </div>

            <div class="gala-scoreboard__board">

                <div class="gala-scoreboard__entries">

                    <?php
                    $score_values = [];
                    foreach (tsg_c_rows('why_items') as $index => $item) {
                        $score_values[] = [
                            'number' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                            'title'  => $item['title'] ?? '',
                            'text'   => $item['text'] ?? '',
                            'icon'   => $item['icon'] ?? 'star',
                        ];
                    }
                    ?>

                    <?php foreach ($score_values as $value) : ?>

                        <article class="gala-scoreboard__entry">

                            <div class="gala-scoreboard__readout">

                                <div class="gala-scoreboard__screen"
                                     data-score="<?php echo esc_attr($value['number']); ?>"
                                     aria-hidden="true">
                                    <?php echo esc_html($value['number']); ?>
                                </div>

                                <span class="screen-reader-text">
                                    <?php echo esc_html($value['number']); ?>
                                </span>

                                <div class="gala-scoreboard__icon" aria-hidden="true">

                                    <?php if ($value['icon'] === 'star') : ?>
                                        <svg viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="1.7"
                                             stroke-linejoin="round">
                                            <path d="m12 2 3.1 6.3 7 1-5 4.9 1.2 6.9L12 17.8l-6.3 3.3 1.2-6.9-5-4.9 7-1L12 2Z"/>
                                        </svg>

                                    <?php elseif ($value['icon'] === 'heart') : ?>
                                        <svg viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="1.7"
                                             stroke-linejoin="round">
                                            <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/>
                                        </svg>

                                    <?php else : ?>
                                        <svg viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="1.7"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">
                                            <path d="M7 3h10v7a5 5 0 0 1-10 0V3Z"/>
                                            <path d="M7 5H4v3a4 4 0 0 0 4 4M17 5h3v3a4 4 0 0 1-4 4M12 15v5M8 21h8"/>
                                        </svg>
                                    <?php endif; ?>

                                </div>

                            </div>

                            <h3><?php echo esc_html($value['title']); ?></h3>

                            <p><?php echo esc_html($value['text']); ?></p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </div>

            <div class="gala-scoreboard__footer">
                <span><?php echo esc_html(tsg_c('why_footer')); ?></span>
            </div>

        </div>

    </div>
</section>


    <!-- =====================================
         ABOUT
    ====================================== -->


<!-- ======================================
     OVER HET SPORTGALA — EDITORIAL FEATURE
======================================= -->

<section
    class="section about about--feature"
    id="over-het-gala"
    aria-labelledby="about-heading"
>
    <div class="container about-layout">

        <!-- Original Sportgala photograph -->
        <figure class="about-art">

            <?php echo tsg_image_tag(tsg_c_raw('about_image'), 'large', [
                'class' => 'about-trophy-image',
                'alt' => tsg_c('about_image_alt'),
                'loading' => 'lazy',
                'decoding' => 'async',
            ]); ?>

            <?php if (tsg_c('about_photo_label') !== '') : ?>
            <span class="about-photo-label">
                <?php echo esc_html(tsg_c('about_photo_label')); ?>
            </span>
            <?php endif; ?>

            <figcaption class="about-photo-caption">
                <strong><?php echo esc_html(tsg_c('about_caption_title')); ?></strong>
                <span><?php echo esc_html(tsg_c('about_caption_text')); ?></span>
            </figcaption>

        </figure>

        <!-- Editorial content -->
        <div class="about-content">

            
<h2 id="about-heading">
    <?php echo esc_html(tsg_c('about_title_1')); ?><br>
    <?php echo esc_html(tsg_c('about_title_2')); ?><span
        class="about-title-star"
        aria-hidden="true"
    >✦</span><span class="screen-reader-text">.</span>
</h2>


            <p class="about-intro"><?php echo tsg_c_text('about_intro'); ?></p>

            <!-- Three highlights -->
            <ul class="about-feature-facts">
                <?php foreach (tsg_c_rows('about_facts') as $fact) : ?>
                <li>
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">
                        <?php if (($fact['icon'] ?? '') === 'people') : ?>
                        <circle cx="9" cy="8" r="3"/>
                        <path d="M3 20v-2a6 6 0 0 1 12 0v2"/>
                        <path d="M17 11a3 3 0 1 0-1-5.8"/>
                        <path d="M17 14a5 5 0 0 1 4 5v1"/>
                        <?php elseif (($fact['icon'] ?? '') === 'calendar') : ?>
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M7 3v4M17 3v4M3 10h18"/>
                        <path d="M8 14h3v3H8z"/>
                        <path d="M15 14h2"/>
                        <?php else : ?>
                        <path d="M7 3h10v6a5 5 0 0 1-10 0V3Z"/>
                        <path d="M7 5H4v3a4 4 0 0 0 4 4"/>
                        <path d="M17 5h3v3a4 4 0 0 1-4 4"/>
                        <path d="M12 14v6M8 21h8"/>
                        <?php endif; ?>
                    </svg>

                    <span><?php echo nl2br(esc_html($fact['text'] ?? ''), false); ?></span>
                </li>
                <?php endforeach; ?>

            </ul>

            <!-- CTA -->
<a
    class="text-link about-feature-button"
    href="<?php echo esc_url(tsg_link(tsg_c('about_button_url'))); ?>"
>
    <?php echo esc_html(tsg_c('about_button')); ?>
    <span aria-hidden="true">→</span>
</a> 

        </div>

    </div>
</section>


<!-- ======================================
     CONCEPT B — CINEMATIC VIDEO
======================================= -->

<section
    class="section recap recap--cinema-b"
    id="terugblik"
    aria-labelledby="recap-heading"
>

<div class="sfeer-b__sticky">

    <!-- Fullscreen background video -->
    <video
        class="sfeer-b__video"
        muted
        loop
        playsinline
        preload="none"
        aria-hidden="true"
        poster="<?php echo esc_url(tsg_c_img('sfeer_poster', 'full')); ?>"
    >
        <source
            data-src="<?php echo esc_url(tsg_c('sfeer_video') !== '' ? tsg_link(tsg_c('sfeer_video')) : get_theme_file_uri('assets/videos/sportgala-sfeer.mp4')); ?>"
            type="video/mp4"
        >
    </video>

    <div class="sfeer-b__overlay" aria-hidden="true"></div>

    
<div class="sfeer-b__content">

    <div class="sfeer-b__intro">

        <h2 id="recap-heading">
            <span class="sfeer-b__title-line">
                <?php echo esc_html(tsg_c('sfeer_title_1')); ?>
            </span>
            <span class="sfeer-b__title-line sfeer-b__title-line--italic">
    <?php echo esc_html(tsg_c('sfeer_title_2')); ?><span class="sfeer-b__title-star" aria-hidden="true">✦</span><span class="screen-reader-text">.</span>
</span>
        </h2>

        <span class="sfeer-b__title-rule"
              aria-hidden="true"></span>

        <p class="sfeer-b__description"><?php echo tsg_c_text('sfeer_text'); ?></p>

    </div>

    <div class="sfeer-b__film-footer">

        <span class="sfeer-b__year">
            <?php echo esc_html(tsg_c('sfeer_year')); ?>
        </span>

        <span class="sfeer-b__film-divider"
              aria-hidden="true"></span>

        <button
            type="button"
            class="sfeer-b__play-toggle"
            aria-label="Speel achtergrondvideo"
        >
            <span aria-hidden="true">▶</span>
            <span class="sfeer-b__play-label">
                <?php echo esc_html(tsg_c('sfeer_play')); ?>
            </span>
        </button>

    </div>

</div>


    <!-- Bottom scroll cue -->
    <a
        href="#partners"
        class="sfeer-b__scroll"
    >
        <span><?php echo esc_html(tsg_c('sfeer_scroll')); ?></span>
        <span aria-hidden="true">↓</span>
    </a>

</div> <!-- END sfeer-b__sticky -->

</section>

<!-- ======================================
     SPORTGALA — PARTNERS
======================================= -->

<section
    class="section partners gala-partners"
    id="partners"
    aria-labelledby="partners-heading"
>
    <div class="container gala-partners__inner">


<header class="gala-partners__header">
    <h2 id="partners-heading">
    <?php echo esc_html(tsg_c('partners_title_1')); ?> <em class="partner-word"><?php echo esc_html(tsg_c('partners_title_2')); ?><span class="partner-sparks" aria-hidden="true"><i></i><i></i><i></i></span></em>
</h2>
</header>


        <?php
        // Preview selection from the official partner page.
        // Confirm the current sponsor list before launch.
$gala_partner_logos = tsg_partner_logos(true);
        ?>

      
<!-- Continuous partner showcase -->
<div
    class="gala-partners__marquee"
    role="region"
    aria-label="Partners van het Tilburgs Sportgala"
>
    <div class="gala-partners__track">

        <!-- Original set, accessible -->
        <ul class="gala-partners__logos">
            <?php foreach ($gala_partner_logos as $partner) : ?>
                <li class="gala-partners__logo-card">
                    <?php if ($partner['url']) : ?><a href="<?php echo esc_url($partner['url']); ?>" target="_blank" rel="noopener"><?php endif; ?>
                    <img
                        src="<?php echo esc_url($partner['image']); ?>"
                        alt="<?php echo esc_attr($partner['name']); ?>"
                        loading="lazy"
                        decoding="async"
                    >
                    <?php if ($partner['url']) : ?></a><?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>

        <!-- Duplicate for a seamless visual loop -->
        <ul
            class="gala-partners__logos"
            aria-hidden="true"
        >
            <?php foreach ($gala_partner_logos as $partner) : ?>
                <li class="gala-partners__logo-card">
                    <img
                        src="<?php echo esc_url($partner['image']); ?>"
                        alt=""
                        loading="lazy"
                        decoding="async"
                    >
                </li>
            <?php endforeach; ?>
        </ul>

    </div>
</div>


        <div class="gala-partners__cta">

            <div class="gala-partners__cta-text">
                
<span><?php echo esc_html(tsg_c('partners_kicker')); ?></span>

<h3><?php echo esc_html(tsg_c('partners_cta_title')); ?></h3>

<p><?php echo tsg_c_text('partners_cta_text'); ?></p>

            </div>

<a
    class="header-cta partner-cta"
      href="<?php echo esc_url(tsg_link(tsg_c('partners_cta_url'))); ?>"
>
    <span class="header-cta__label"><?php echo esc_html(tsg_c('partners_cta_button')); ?></span>

    <span class="header-cta__heart" aria-hidden="true">
        <svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
        >
            <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/>
        </svg>

        <span class="header-cta__spark header-cta__spark--one"></span>
        <span class="header-cta__spark header-cta__spark--two"></span>
        <span class="header-cta__spark header-cta__spark--three"></span>
    </span>
</a>

        </div>

    </div>
</section>


</main>

<?php get_footer(); ?>