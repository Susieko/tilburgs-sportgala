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

// Name, role and WordPress portrait attachment ID.
$board_members = [
    ['Edgar Verkooijen', 'Voorzitter', 173],
    ['Frans-Jozef Becx', 'Secretaris', 189],
    ['Eveline de Vries', 'Penningmeester', 178],
    ['Alphons Bracké', 'Bestuurslid', 174],
    ['Peter Franken', 'Bestuurslid', 175],
    ['Susan van Schijndel', 'Bestuurslid', 172],
    ['Evy van Kempen', 'Bestuurslid', 177],
    ['Toin Damen', 'Bestuurslid', 176],
];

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
          <p class="tsg-about-kicker">De stichting</p>
          <h2 id="stichting-titel" class="tsg-about-heading">
            Een podium voor heel sportend Tilburg
          </h2>
        </header>

        <p class="tsg-foundation-feature__lead">
          Een kampioen staat op het podium. De trainer die jarenlang langs de kant
          stond, zit vaak in de zaal. Op het Tilburgs Sportgala is er aandacht voor
          allebei.
        </p>

        <p>
          Stichting Tilburgs Sportgala organiseert de jaarlijkse uitreiking van
          de Tilburgse sportprijzen. Amateurs en profs, jeugdteams en individuele
          sporters, sporters met en zonder beperking komen er samen. Ook de
          vrijwilligers en verenigingen die sporten in Tilburg mogelijk maken,
          krijgen er een podium.
        </p>
      </div>

      <?php $foundation_photo = 'assets/images/230126-Tilburgs-Sportgala-2025-126.jpg'; ?>
      <?php if (is_file(get_theme_file_path($foundation_photo))) : ?>
        <figure class="tsg-foundation-feature__photo">
          <img
            src="<?php echo esc_url(get_theme_file_uri($foundation_photo)); ?>"
            alt="Winnaars van de verenigingsprijs vieren hun prijs op het podium."
            width="1772"
            height="1181"
            loading="lazy"
            decoding="async"
          >
        </figure>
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
        <h2 id="bestuur-titel">De mensen achter het applaus</h2>

        <p class="tsg-board-stage__intro">
          Dit zijn de bestuursleden van Stichting Tilburgs Sportgala.
        </p>

        <div class="tsg-board-stage__lineup">
          <span class="tsg-board-stage__beam" aria-hidden="true"></span>

          <?php foreach ($board_members as $index => [$name, $role, $portrait_id]) : ?>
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
                <?php
                if ($portrait_id) {
                    echo wp_get_attachment_image(
                        $portrait_id,
                        'thumbnail',
                        false,
                        $portrait_attributes
                    );
                }
                ?>
              </template>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="tsg-board-stage__caption">
          <span class="tsg-board-stage__caption-photo" data-stage-photo>
            <?php
            echo wp_get_attachment_image(
                $board_members[0][2],
                'thumbnail',
                false,
                $portrait_attributes
            );
            ?>
          </span>

          <div class="tsg-board-stage__identity">
            <strong data-stage-name><?php echo esc_html($board_members[0][0]); ?></strong>
            <span data-stage-role><?php echo esc_html($board_members[0][1]); ?></span>
          </div>
        </div>
      </div>

      <div id="de-jury" class="tsg-about-board__jury tsg-jury-panel">
        <header>
          <h2 id="jury-titel" class="tsg-about-heading">De jury</h2>
          <p class="tsg-jury-panel__summary">
            <strong>5 juryleden</strong> uit de sport, de sportmedia,
            de sportraad en het gemeentebestuur.
          </p>
        </header>

        <ol class="tsg-jury-panel__steps" role="list" aria-labelledby="jury-titel">
          <li>
            <h3>Beoordelen</h3>
            <p>De jury beoordeelt de aanmeldingen.</p>
          </li>
          <li>
            <h3>Nomineren</h3>
            <p>Met een puntensysteem bepaalt de jury wie er genomineerd worden.</p>
          </li>
          <li>
            <h3>Winnaars kiezen</h3>
            <p>Bij de keuze van de winnaars tellen ook de stemmen van het publiek mee.</p>
          </li>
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
        
        <h2 id="nieuws-titel" class="tsg-about-heading">Rondom het Sportgala</h2>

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

      <h2 id="geschiedenis-titel" class="tsg-about-heading">Van stadhuis tot Sportgala</h2>

      <ol class="tsg-history-milestones" role="list">
        <li>
          <p class="tsg-history-milestones__date">Jaren tachtig</p>
          <div class="tsg-history-milestones__story">
            <h3>Een oorkonde op het stadhuis</h3><br>
            <p>
              Wie als Tilburgse sporter een bijzondere prestatie leverde, werd
              ontvangen in de burgerhal van het stadhuis. Daar overhandigde de
              sportwethouder de kampioenen een oorkonde.
            </p>
          </div>
        </li>

        <li class="tsg-history-milestones__turning-point">
          <p class="tsg-history-milestones__date"><time datetime="1992">1992</time></p>
          <div class="tsg-history-milestones__story">
            <h3>De Tilburgse Sportprijzen ontstaan</h3><br>
            <p>
              Op initiatief van Herman Westendorp, directeur van Pellikaan
              Sportcentrum aan de Rückertbaan, en Harry Nefs, hoofd sportbeleid
              bij de gemeente Tilburg, kwamen er Tilburgse Sportprijzen.
              Sinds 1992 worden die tijdens een feestelijk programma uitgereikt.
            </p>
          </div>
        </li>

        <li>
          <p class="tsg-history-milestones__date">Vandaag</p>
          <div class="tsg-history-milestones__story">
            <h3>Een podium voor Tilburg</h3><br>
            <p>
              De huldiging heeft door de jaren heen op verschillende plekken
              in Tilburg plaatsgevonden. Inmiddels brengt het Sportgala elk jaar
              sporters, trainers, vrijwilligers en supporters samen. Ook jong
              talent krijgt een eigen podium met de Jeugdsport Stimuleringsprijs.
            </p>
          </div>
          <?php $history_photo = 'assets/images/230126-Tilburgs-Sportgala-2025-194.jpg'; ?>
          <?php if (is_file(get_theme_file_path($history_photo))) : ?>
            <figure class="tsg-history-milestones__photo">
              <img
                src="<?php echo esc_url(get_theme_file_uri($history_photo)); ?>"
                alt="Liveband tijdens het Tilburgs Sportgala."
                width="1772"
                height="1181"
                loading="lazy"
                decoding="async"
              >
            </figure>
          <?php endif; ?>
        </li>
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

