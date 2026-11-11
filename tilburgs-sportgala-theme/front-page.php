
<?php
get_header();

$phase = tsg_phase();

$recap = get_theme_mod(
    'tsg_recap_url',
    'https://www.tilburgssportgala.nl/foto-en-film-impressie-2023/'
);

$categories = [
    ['01', 'Sportman & Sportvrouw', 'Een podium voor bijzondere individuele prestaties.'],
    ['02', 'Sporter met beperking', 'Erkenning voor sportprestaties zonder grenzen.'],
    ['03', 'Sportploeg & Team', 'Voor teams die samen het verschil maken.'],
    ['04', 'Jeugdsport', 'Talent en ontwikkeling verdienen aandacht.'],
    ['05', 'Sportvrijwilliger', 'Voor de mensen die sport mogelijk maken.'],
    ['06', 'Sportvereniging', 'Samen bouwen aan een sportieve stad.'],
];


$featured_categories = [
    [
        'title' => 'Individuele sportprestatie',
        'slug'  => 'individual',
    ],
    [
        'title' => 'Sportteam / ploeg',
        'slug'  => 'team',
    ],
    [
        'title' => 'Sportvrijwilliger',
        'slug'  => 'volunteer',
    ],
    [
        'title' => 'Sportvereniging van het jaar',
        'slug'  => 'club',
    ],
];

?>



<main id="main">

    <!-- =====================================
         HERO
    ====================================== -->

    <section class="hero-shell container" aria-labelledby="hero-heading">

        <div class="hero">

            <!-- Performers -->
            <div class="hero-art" aria-hidden="true">
                <img
                    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/hero-image.png'); ?>"
                    alt=""
                    fetchpriority="high"
                >
            </div>

            <div class="hero-glitter" aria-hidden="true"></div>

            <!-- Hero content -->
            <div class="hero-copy">

                <h1 id="hero-heading">
                    Trots op onze<br>
                    Tilburgse<br>
                    <span>Sporters</span>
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

                    Vrijdag 29 januari 2027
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
                        20:00 uur
                    </span>

                    <a
                        class="hero-event-meta__location"
                        href="https://www.google.com/maps/search/?api=1&amp;query=Louis%20Bouwmeesterplein%201%2C%20Tilburg"
                        aria-label="Bekijk de locatie van Schouwburg en Concertzaal Tilburg op de kaart"
                    >
                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             aria-hidden="true">
                            <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"></path>
                            <circle cx="12" cy="10" r="2.5"></circle>
                        </svg>
                        Schouwburg &amp; Concertzaal Tilburg
                        <span aria-hidden="true">↗</span>
                    </a>
                </div>


                <p class="hero-lead">
                    Beleef het mee! Een feestelijke avond voor alle
                    Tilburgers, waar onze sporters worden gehuldigd.
                </p>

                <div class="hero-actions">

                    <a
                        class="button button-gold"
                        href="<?php echo esc_url($phase['url']); ?>"
                        <?php if (tsg_is_external($phase['url'])) { ?>
                            target="_blank"
                            rel="noopener noreferrer"
                        <?php } ?>
                    >
                        <?php echo esc_html($phase['label']); ?>
                        <span aria-hidden="true">→</span>
                    </a>

                    <a class="button button-outline" href="#over-het-gala">
                        Ontdek het gala
                        <span aria-hidden="true">→</span>
                    </a>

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


            <?php
            $gala_steps = [
                [
                    'icon' => 'nominate',
                    'title' => 'Aanmelden',
                    'description' => 'Nomineer sporters',
                ],
                [
                    'icon' => 'voters',
                    'title' => 'Stemmen',
                    'description' => 'Breng je stem uit',
                ],
                [
                    'icon' => 'trophy',
                    'title' => 'Het gala',
                    'description' => 'Vier de winnaars',
                ],
            ];
            ?>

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

                            <h3><?php echo esc_html($step['title']); ?></h3>

                            <p><?php echo esc_html($step['description']); ?></p>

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

                <span>SCROLL OM TE ONTDEKKEN</span>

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

Voor wie juicht Tilburg?
<span class="category-title-sparkle" aria-hidden="true">✦</span>

</h2>


                </div>

                <p>
                    Van individuele topprestaties tot de mensen
                    achter de schermen: het Sportgala zet de
                    sportwereld van Tilburg in het licht.
                </p>

            </div>




<!-- ======================================
     SPORTGALA SPOTLIGHT SHOWCASE
======================================= -->

<!-- Category navigation -->

<!-- Interactive category navigation -->
<div class="spotlight-categories"
     aria-label="Sportgala categorieën">

    <button type="button"
        class="spotlight-category is-active"
        data-spotlight="individual"
        aria-pressed="true">
        <span class="spotlight-category-icon"
              aria-hidden="true">★</span>
        <span>Individuele sportprestatie</span>
    </button>

    <button type="button"
        class="spotlight-category"
        data-spotlight="adapted"
        aria-pressed="false">
        <span class="spotlight-category-icon"
              aria-hidden="true">♿</span>
        <span>Sporter met beperking</span>
    </button>

    <button type="button"
        class="spotlight-category"
        data-spotlight="team"
        aria-pressed="false">
        <span class="spotlight-category-icon"
              aria-hidden="true">♧</span>
        <span>Sportteam / ploeg</span>
    </button>

    <button type="button"
        class="spotlight-category"
        data-spotlight="youth"
        aria-pressed="false">
        <span class="spotlight-category-icon"
              aria-hidden="true">✦</span>
        <span>Jeugdsport</span>
    </button>

    <button type="button"
        class="spotlight-category"
        data-spotlight="volunteer"
        aria-pressed="false">
        <span class="spotlight-category-icon"
              aria-hidden="true">♡</span>
        <span>Sportvrijwilliger</span>
    </button>

    <button type="button"
        class="spotlight-category"
        data-spotlight="club"
        aria-pressed="false">
        <span class="spotlight-category-icon"
              aria-hidden="true">♛</span>
        <span>Sportvereniging</span>
    </button>

</div>



<!-- Main spotlight stage -->
<div class="spotlight-stage">

    <div class="spotlight-stage-glow" aria-hidden="true"></div>

    <!-- Left preview -->
    <article class="spotlight-preview spotlight-preview--left">

        <img
            src="<?php echo esc_url(get_theme_file_uri('assets/images/category-team.webp')); ?>"
            alt=""
            loading="lazy"
        >

        <div class="spotlight-preview-content">
            <span>SPORTTEAM / PLOEG</span>
            <h3>Samen sterker</h3>
        </div>
        
<button
    type="button"
    class="spotlight-preview-trigger"
    aria-label="Bekijk Sportteam / ploeg">
</button>


    </article>


    <!-- Main featured category -->
    <article class="spotlight-feature">

        <img
            src="<?php echo esc_url(get_theme_file_uri('assets/images/category-individual.webp')); ?>"
            alt=""
            loading="lazy"
        >

        <div class="spotlight-feature-content">

            <p class="spotlight-eyebrow">
                INDIVIDUELE SPORTPRESTATIE
            </p>

            <h3>
                Doorzetters<br>
                in de <em>spotlight</em>
            </h3>

            <p class="spotlight-description">
                Bijzondere sporters die met talent,
                hard werken en passie het verschil
                maken — op én naast het veld.
            </p>

            <a
                class="spotlight-button"
                href="<?php echo esc_url($phase['url']); ?>"
                <?php if (tsg_is_external($phase['url'])) : ?>
                    target="_blank"
                    rel="noopener noreferrer"
                <?php endif; ?>
            >
                <?php echo esc_html($phase['label']); ?>
                <span aria-hidden="true">→</span>
            </a>

        </div>

    </article>


    <!-- Right preview -->
    <article class="spotlight-preview spotlight-preview--right">

        <img
            src="<?php echo esc_url(get_theme_file_uri('assets/images/category-volunteer.webp')); ?>"
            alt=""
            loading="lazy"
        >

        <div class="spotlight-preview-content">
            <span>SPORTVRIJWILLIGER</span>
            <h3>Mensen maken sport</h3>
        </div>

<button
    type="button"
    class="spotlight-preview-trigger"
    aria-label="Bekijk Sportvrijwilliger">
</button>

    </article>

<!-- Spotlight carousel controls -->
<div class="spotlight-controls" aria-label="Spotlight navigatie" hidden>

    <button
        type="button"
        class="spotlight-arrow spotlight-arrow--prev"
        aria-label="Vorige categorie"
    >
        ←
    </button>

    <span class="spotlight-counter" aria-live="polite">
        01 / 06
    </span>

    <div
        class="spotlight-page-dots"
        role="group"
        aria-label="Kies een categorie"
    ></div>

    <button
        type="button"
        class="spotlight-arrow spotlight-arrow--next"
        aria-label="Volgende categorie"
    >
        →
    </button>

</div>

</div>
<!-- END spotlight-stage -->




            <p class="section-note">
                Categorieën zijn samengevat voor het ontwerp;
                de definitieve benamingen en criteria stemmen
                we af met de organisatie.
            </p>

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
                Waarom het Sportgala?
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
                    $score_values = [
                        [
                            'number' => '01',
                            'title'  => 'Sport verbindt',
                            'text'   => 'Het brengt mensen samen en maakt Tilburg sterker.',
                            'icon'   => 'star',
                        ],
                        [
                            'number' => '02',
                            'title'  => 'Waardering',
                            'text'   => 'We eren de inzet, passie en prestaties van onze sporters.',
                            'icon'   => 'heart',
                        ],
                        [
                            'number' => '03',
                            'title'  => 'Inspiratie',
                            'text'   => 'Het motiveert jong en oud om het beste uit zichzelf te halen.',
                            'icon'   => 'trophy',
                        ],
                    ];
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
                <span>3 redenen · één Tilburgs Sportgala</span>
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

            <img
                class="about-trophy-image"
                src="<?php echo esc_url(
                    get_theme_file_uri(
                        'assets/images/about-trophy.webp'
                    )
                ); ?>"
                alt="Een feestelijke prijsuitreiking op het podium van het Tilburgs Sportgala"
                loading="lazy"
                decoding="async"
            >

            <span class="about-photo-label">
                SPORTGALA
            </span>

            <figcaption class="about-photo-caption">
                <strong>In beeld</strong>
                <span>
                    Een moment van waardering op het podium
                </span>
            </figcaption>

        </figure>

        <!-- Editorial content -->
        <div class="about-content">

            <h2 id="about-heading">
                Meer dan een<br>
                prijsuitreiking.
            </h2>

            <p class="about-intro">
                Het Tilburgs Sportgala is een avond waarop
                prestaties, inzet en liefde voor sport
                samenkomen. Hier vieren we niet alleen
                winnaars, maar ook de mensen en verenigingen
                die Tilburg sportief maken.
            </p>

            <!-- Three highlights -->
            <ul class="about-feature-facts">

                <li>
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M7 3h10v6a5 5 0 0 1-10 0V3Z"/>
                        <path d="M7 5H4v3a4 4 0 0 0 4 4"/>
                        <path d="M17 5h3v3a4 4 0 0 1-4 4"/>
                        <path d="M12 14v6M8 21h8"/>
                    </svg>

                    <span>
                        Een podium voor<br>
                        bijzondere prestaties
                    </span>
                </li>

                <li>
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">
                        <circle cx="9" cy="8" r="3"/>
                        <path d="M3 20v-2a6 6 0 0 1 12 0v2"/>
                        <path d="M17 11a3 3 0 1 0-1-5.8"/>
                        <path d="M17 14a5 5 0 0 1 4 5v1"/>
                    </svg>

                    <span>
                        Verbinding tussen<br>
                        sporters en stad
                    </span>
                </li>

                <li>
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M7 3v4M17 3v4M3 10h18"/>
                        <path d="M8 14h3v3H8z"/>
                        <path d="M15 14h2"/>
                    </svg>

                    <span>
                        Jaarlijks gevierd<br>
                        in Theaters Tilburg
                    </span>
                </li>

            </ul>

            <!-- CTA -->
            <a
                class="text-link about-feature-button"
                href="https://www.tilburgssportgala.nl/over-ons/"
                target="_blank"
                rel="noopener noreferrer"
            >
                Meer over het Sportgala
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
        autoplay
        muted
        loop
        playsinline
        preload="metadata"
        aria-hidden="true"
        poster="<?php echo esc_url(
            get_theme_file_uri(
                'assets/images/sportgala-sfeer-poster.webp'
            )
        ); ?>"
    >
        <source
            src="<?php echo esc_url(
                get_theme_file_uri(
                    'assets/videos/sportgala-sfeer.mp4'
                )
            ); ?>"
            type="video/mp4"
        >
    </video>

    <div class="sfeer-b__overlay" aria-hidden="true"></div>

    <div class="sfeer-b__content">

        <p class="sfeer-b__kicker">
            HERBELEEF DE MAGIE
        </p>

        <h2 id="recap-heading">
            Beleef de <em>sfeer.</em>
        </h2>

        <p class="sfeer-b__description">
            Een avond vol trots, bijzondere prestaties
            en onvergetelijke momenten.
            Ontdek de magie van het Tilburgs Sportgala.
        </p>

        <span class="sfeer-b__year">
            SFEERIMPRESSIE 2025
        </span>

        <button
            type="button"
            class="sfeer-b__play-toggle"
            aria-label="Speel achtergrondvideo"
        >
            <span aria-hidden="true">▶</span>
            <span class="sfeer-b__play-label">
                Speel video
            </span>
        </button>

    </div>

    <!-- Bottom scroll cue -->
    <a
        href="#partners"
        class="sfeer-b__scroll"
    >
        <span>SCROLL VERDER</span>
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
            <div>
                <p class="gala-partners__eyebrow">
                    ✦ STERKER SAMEN
                </p>

                <h2 id="partners-heading">
                    Samen maken we het
                    <em>mogelijk.</em>
                </h2>

                <p class="gala-partners__intro">
                    Dankzij de steun en betrokkenheid van onze
                    partners krijgt Tilburgs sporttalent het
                    podium dat het verdient.
                </p>
            </div>

            <a
                class="gala-partners__all"
                href="https://www.tilburgssportgala.nl/sponsoren-partners/partners-2/"
                target="_blank"
                rel="noopener noreferrer"
            >
                Bekijk alle partners
                <span aria-hidden="true">↗</span>
            </a>
        </header>

        <?php
        // Preview selection from the official partner page.
        // Confirm the current sponsor list before launch.
        $gala_partner_logos = [
            [
                'name' => 'Team Tilburg',
                'image' => 'https://www.tilburgssportgala.nl/wp-content/uploads/2024/01/Team-Tilburg.jpg',
            ],
            [
                'name' => 'Spiegelglasfonds',
                'image' => 'https://www.tilburgssportgala.nl/wp-content/uploads/2025/01/logo-Spiegelglasfonds.png',
            ],
            [
                'name' => 'Indicia',
                'image' => 'https://www.tilburgssportgala.nl/wp-content/uploads/2025/01/thumbnail_Outlook-Afbeelding.png',
            ],
            [
                'name' => 'Stichting Jacques de Leeuw',
                'image' => 'https://www.tilburgssportgala.nl/wp-content/uploads/2025/09/Logo-Jacques-de-Leeuw.jpg',
            ],
            [
                'name' => 'Boomrooierij Weijtmans',
                'image' => 'https://www.tilburgssportgala.nl/wp-content/uploads/2025/10/ScreenHunter-59.png',
            ],
            [
                'name' => 'Willem II Leeuwenmoed',
                'image' => 'https://www.tilburgssportgala.nl/wp-content/uploads/2026/01/Willem-II-Leeuwenmoed_Logo-liggend_RGB-scaled.png',
            ],
        ];
        ?>

        <ul class="gala-partners__logos">
            <?php foreach ($gala_partner_logos as $partner) : ?>
                <li class="gala-partners__logo-card">
                    <img
                        src="<?php echo esc_url($partner['image']); ?>"
                        alt="<?php echo esc_attr($partner['name']); ?>"
                        loading="lazy"
                        decoding="async"
                    >
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="gala-partners__cta">

            <div class="gala-partners__cta-text">
                <span>✦ ELKE PRESTATIE TELT</span>

                <h3>
                    Ook bijdragen aan een avond
                    vol sporttrots?
                </h3>

                <p>
                    Ontdek hoe jouw organisatie het
                    Tilburgs Sportgala kan ondersteunen.
                </p>
            </div>

            <a
                href="https://www.tilburgssportgala.nl/sponsoren-partners/sponsormogelijkheden/"
                class="gala-partners__button"
                target="_blank"
                rel="noopener noreferrer"
            >
                Word partner
                <span aria-hidden="true">↗</span>
            </a>

        </div>

    </div>
</section>


</main>

<?php get_footer(); ?>