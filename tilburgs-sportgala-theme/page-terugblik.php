<?php
/**
 * Template Name: Terugblik 2025
 * Template Post Type: page
 *
 * The page structure follows the supplied reference video. The existing
 * WordPress header, progress indicator, theme buttons and footer stay intact.
 */
if (!defined('ABSPATH')) { exit; }

$page_id = get_queried_object_id();
$recap_editions = tsg_get_recap_editions();
$edition_index = tsg_recap_years($recap_editions->posts);
$theme_uri = get_template_directory_uri();
$recap_css = get_template_directory() . '/assets/css/terugblik.css';
$recap_js = get_template_directory() . '/assets/js/terugblik.js';
wp_enqueue_style('tsg-terugblik', $theme_uri . '/assets/css/terugblik.css', ['tsg-theme'], file_exists($recap_css) ? (string) filemtime($recap_css) : '1.0.0');
wp_enqueue_script('tsg-terugblik', $theme_uri . '/assets/js/terugblik.js', ['tsg-site'], file_exists($recap_js) ? (string) filemtime($recap_js) : '1.0.0', true);
wp_enqueue_style(
    'tsg-scoreboard-font',
    'https://fonts.googleapis.com/css2?family=Doto:wght@600;800&display=swap',
    [],
    null
);
get_header(null, ['hero_overlay' => true]);

$image_dir = $theme_uri . '/assets/images/';
$content = get_post_field('post_content', $page_id);
$blocks = parse_blocks($content);
$media_ids = [];
$embed_urls = [];

$collect_media = static function ($block_list) use (&$collect_media, &$media_ids, &$embed_urls) {
    foreach ($block_list as $block) {
        $name = $block['blockName'] ?? '';
        $attrs = $block['attrs'] ?? [];
        if ($name === 'core/image' && !empty($attrs['id'])) {
            $media_ids[] = (int) $attrs['id'];
        }
        if ($name === 'core/gallery' && !empty($attrs['ids']) && is_array($attrs['ids'])) {
            $media_ids = array_merge($media_ids, array_map('intval', $attrs['ids']));
        }
        if ($name === 'core/embed' && !empty($attrs['url'])) {
            $embed_urls[] = esc_url_raw($attrs['url']);
        }
        if ($name === 'core/video' && !empty($attrs['id'])) {
            $media_ids[] = (int) $attrs['id'];
        }
        if (!empty($block['innerBlocks'])) {
            $collect_media($block['innerBlocks']);
        }
    }
};
$collect_media($blocks);
// Read the two galleries chosen in the Terugblik page editor.
$recap_galleries = [
    'gala-fotos'    => [],
    'gala-winnaars' => [],
];

$read_recap_galleries = static function ($blocks) use (
    &$read_recap_galleries,
    &$recap_galleries
) {
    foreach ($blocks as $block) {
        $attrs = $block['attrs'] ?? [];
        $children = $block['innerBlocks'] ?? [];
        $anchor = $attrs['anchor'] ?? '';

        if (
            ($block['blockName'] ?? '') === 'core/gallery'
            && array_key_exists($anchor, $recap_galleries)
        ) {
            $ids = [];

            foreach ($children as $image) {
                if (($image['blockName'] ?? '') === 'core/image'
                    && !empty($image['attrs']['id'])) {
                    $ids[] = absint($image['attrs']['id']);
                }
            }

            // Older WordPress galleries store the IDs on the gallery itself.
            if (!$ids) {
                $ids = array_map('absint', $attrs['ids'] ?? []);
            }

            $recap_galleries[$anchor] = array_values(array_filter($ids));
        } elseif ($children) {
            $read_recap_galleries($children);
        }
    }
};

$read_recap_galleries($blocks);

$evening_photo_ids = $recap_galleries['gala-fotos'];
$winner_photo_ids = $recap_galleries['gala-winnaars'];
$media_ids = array_values(array_unique(array_filter($media_ids)));
$embed_urls = array_values(array_unique(array_filter($embed_urls)));

// Existing Gutenberg photos are reused so the new layout keeps the real gala imagery.
$gallery_ids = array_values(array_filter($media_ids, static function ($id) {
    return get_post_mime_type($id) && strpos((string) get_post_mime_type($id), 'image/') === 0;
}));
$fallback_images = [
    $image_dir . '230126-Tilburgs-Sportgala-2025-095.jpg',
    $image_dir . '230126-Tilburgs-Sportgala-2025-126.jpg',
    $image_dir . '230126-Tilburgs-Sportgala-2025-191.jpg',
    $image_dir . '230126-Tilburgs-Sportgala-2025-194.jpg',
];
$hero_image = get_the_post_thumbnail_url($page_id, 'full') ?: $fallback_images[0];
$image_for = static function ($index) use ($gallery_ids, $fallback_images) {
    if (!empty($gallery_ids)) {
        $id = $gallery_ids[$index % count($gallery_ids)];
        $url = wp_get_attachment_image_url($id, 'large');
        if ($url) { return $url; }
    }
    return $fallback_images[$index % count($fallback_images)];
};
$after_movie = get_post_meta($page_id, 'tsg_after_movie_url', true);
if (!$after_movie && !empty($embed_urls)) { $after_movie = $embed_urls[0]; }

$winners = [
    ['Sportvrouw van Tilburg 2025', 'Hetty van de Wouw'],
    ['Sportman van Tilburg 2025', 'Agy Sardari'],
    ['Sportploeg van Tilburg 2025', 'Syldance So Crazy'],
    ['Sporter met beperking', 'Juliette Janssen'],
    ['Jeugd individueel', 'Yessenia Thielen'],
    ['Sportvrijwilliger', 'Yorick van Krieken'],
    ['Vereniging van het jaar 2025', 'TPC de Rauwbraken'],
];
$clips = [
    ['Sportman 2025',                     '_w5FOFL4v74'],
    ['Sportvrouw 2025',                   'rz2vZC8CXWc'],
    ['Sportploeg 2025',                   'x7NJnD1buSU'],
    ['Jeugdsport Stimuleringsprijs 2025', 'Or-fyUz0fPI'],
    ['Sportvrijwilliger 2025',            'iqzHKWns5G4'],
    ['Sporter met beperking 2025',        'WctiugA9k9s'],
];
?>

<main class="tsg-recap" id="main">
<?php
$recap_hero_image = get_the_post_thumbnail_url(get_queried_object_id(), 'full');

if (!$recap_hero_image) {
    $recap_hero_image = get_template_directory_uri()
        . '/assets/images/230126-Tilburgs-Sportgala-2025-095.jpg';
}
?>

<section
  class="tsg-recap-hero tsg-inner-hero"
  aria-labelledby="tsg-recap-title"
  style="--recap-hero-image: url('<?php echo esc_url($recap_hero_image); ?>');"
>
  <div class="container tsg-recap-hero__inner tsg-hero-reveal">
    <nav class="tsg-recap-photo-years" id="terugblik-jaren" aria-label="Kies een Sportgala-editie">
      <?php foreach ($edition_index['years'] as $year => $target) : ?>
        <?php if ($target) : ?>
          <a class="tsg-recap-photo-year" href="<?php echo esc_url($target); ?>" data-recap-year>
            <?php echo esc_html((string) $year); ?>
          </a>
        <?php else : ?>
          <button class="tsg-recap-photo-year" type="button" disabled>
            <?php echo esc_html((string) $year); ?> <span>Terugblik volgt</span>
          </button>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>
    <h1 id="tsg-recap-title" class="tsg-hero-title">
      Terugblik op het<br>
      Tilburgs Sportgala
      <span class="tsg-hero-title-spark" aria-hidden="true"></span>
    </h1>

    <p class="tsg-recap-hero__intro tsg-hero-description">
      Van de eerste beelden tot het laatste applaus. Kijk terug op het
      Tilburgs Sportgala en ontdek wie er in de prijzen vielen.
    </p>

    <div class="hero-actions tsg-recap-hero__actions" data-recap-legacy>
      <a class="button button-gold" href="#after-movie">
        Bekijk de aftermovie
      </a>
      <a class="button button-outline" href="#winnaars-2025">
        Ontmoet de winnaars
      </a>
    </div>
  </div>

  <a class="tsg-hero-scroll" href="#after-movie" data-recap-legacy>
    <span class="tsg-hero-scroll-track" aria-hidden="true">
      <span class="tsg-hero-scroll-spark"></span>
    </span>
    <span>Beleef de avond opnieuw</span>
  </a>
</section>

<div id="terugblik-2025" class="tsg-recap-legacy" data-recap-legacy>
  <nav class="tsg-recap-nav" aria-label="Op deze pagina">
    <div class="tsg-recap-nav__inner">
      <a href="#after-movie">After movie</a>
      <a href="#winnaars-2025">Winnaars 2025</a>
      <a href="#leeuwenmoed-prijs">Leeuwenmoed prijs</a>
      <a href="#genomineerden">Filmpjes van genomineerden</a>
      <a href="#fotos-van-de-avond">Foto’s van de avond</a>
      <a href="#media-verslag">In de media</a>
    </div>
  </nav>

  <section class="tsg-recap-section tsg-recap-section--video" id="after-movie" aria-labelledby="after-movie-title">
    <div class="container tsg-recap-content">
      <header class="tsg-recap-heading">
        <h2 id="after-movie-title">After movie</h2>
        <p>De avond in een paar minuten: het podium, het publiek en de feestvreugde.</p>
      </header>
      <div class="tsg-recap-video">
        <?php if ($after_movie) : ?>
          <?php echo wp_oembed_get(esc_url($after_movie), ['width' => 1200, 'height' => 675]) ?: '<a class="tsg-recap-video__fallback" href="' . esc_url($after_movie) . '" target="_blank" rel="noopener">Bekijk de after movie</a>'; ?>
        <?php else : ?>
          <div class="tsg-recap-video__empty">
            <span class="tsg-recap-play" aria-hidden="true">▶</span>
            <p>After movie Tilburgs Sportgala 2025</p>
            <small>Voeg de aftermovie-URL toe via het aangepaste veld <code>tsg_after_movie_url</code>.</small>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section class="tsg-recap-section tsg-recap-section--winners" id="winnaars-2025" aria-labelledby="winners-title">
    <div class="container tsg-recap-content">
<div class="tsg-results-intro">
<header class="tsg-recap-heading">
  <h2 id="winners-title">Het applaus<br>klinkt nog na</h2>
  <p>Acht prijzen, één avond. Dit zijn de winnaars van de Tilburgse Sportprijzen 2025.</p>
</header>

  <section class="tsg-results-board" aria-labelledby="uitslag-2025-title">
    <div class="tsg-results-board__top">
      <h3 id="uitslag-2025-title">Uitslag 2025</h3>
      <span aria-hidden="true" class="tsg-results-board__lights"></span>
    </div>

    <dl class="tsg-results-board__list">
      <?php
      $results_2025 = array_merge(
          [['Leeuwenmoed Trofee', 'Samantha van Lokven']],
          $winners
      );

      foreach ($results_2025 as $index => [$category, $name]) :
      ?>
        <div class="tsg-results-board__row" style="--row: <?php echo (int) $index; ?>">
          <dt><?php echo esc_html(str_replace([' van Tilburg 2025', ' van het jaar 2025'], '', $category)); ?></dt>
          <dd><?php echo esc_html($name); ?></dd>
        </div>
      <?php endforeach; ?>
    </dl>
  </section>
</div>
      <article class="tsg-recap-feature-winner">
<?php
$photo_id = $winner_photo_ids[0] ?? 0;
$full_url = wp_get_attachment_image_url($photo_id, 'full');
?>
<?php if ($full_url) : ?>
  <a class="tsg-winner-photo"
     href="<?php echo esc_url($full_url); ?>"
     data-recap-image="<?php echo esc_url($full_url); ?>"
     aria-label="Vergroot de foto van Samantha van Lokven">
    <?php echo wp_get_attachment_image(
        $photo_id,
        'large',
        false,
        ['alt' => 'Samantha van Lokven bij de uitreiking van de Leeuwenmoed Trofee']
    ); ?>
  </a>
<?php endif; ?>
        <div class="tsg-recap-feature-winner__copy">
          <p class="tsg-recap-card__label">De Leeuwenmoedprijs, in samenwerking met Willem II</p>
          <h3>Samantha van Lokven</h3>
          <p>De eerste winnaar van de nieuwe prijs voor een sporter met leeuwenmoed.</p>
          <a class="tsg-recap-text-link" href="#leeuwenmoed-prijs">Lees het hele verhaal <span aria-hidden="true">↗</span></a>
        </div>
      </article>
      <div class="tsg-recap-winners-grid">
        <?php foreach ($winners as $index => $winner) : ?>
          <article class="tsg-recap-winner-card">
<?php
$photo_id = $winner_photo_ids[$index + 1] ?? 0;
$full_url = wp_get_attachment_image_url($photo_id, 'full');
?>
<?php if ($full_url) : ?>
  <a class="tsg-winner-photo"
     href="<?php echo esc_url($full_url); ?>"
     data-recap-image="<?php echo esc_url($full_url); ?>"
     aria-label="<?php echo esc_attr('Vergroot de foto van ' . $winner[1]); ?>">
    <?php echo wp_get_attachment_image(
        $photo_id,
        'large',
        false,
        ['alt' => $winner[1], 'loading' => 'lazy']
    ); ?>
  </a>
<?php endif; ?>
            <div class="tsg-recap-winner-card__copy">
              <p><?php echo esc_html($winner[0]); ?></p>
              <h3><?php echo esc_html($winner[1]); ?></h3>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="tsg-recap-section tsg-recap-section--story" id="leeuwenmoed-prijs" aria-labelledby="leeuwenmoed-title">
    <div class="container tsg-recap-story">
      <div class="tsg-recap-story__copy">
        <h2 id="leeuwenmoed-title">Leeuwenmoed prijs</h2>
        <p class="tsg-recap-story__dek">Eerste Leeuwenmoed Trofee uitgereikt tijdens Tilburgs Sportgala</p>
<p>
    Willem II en het Tilburgs Sportgala zijn sinds dit jaar op bijzondere wijze met elkaar verbonden.
    Tijdens het Sportgala op 23 januari 2026 werd voor het eerst de Leeuwenmoed Trofee uitgereikt.
    Dit is een onderscheiding waarin lef, doorzettingsvermogen en maatschappelijke betekenis centraal staan.
    Een initiatief van Willem II en haar Leeuwenmoed Partnergroep, in lijn met de missie:
    ‘Een trotse club in een trotse stad’.
</p>

<p>
    De basis voor deze samenwerking werd gelegd tijdens het Tilburgs Sportgala van 2024.
    Willem II werd daar uitgeroepen tot Sportteam van het Jaar en sprak direct de wens uit om
    structureel iets terug te doen voor de Tilburgse (amateur)sport. Zo ontstond het idee voor
    een extra categorie die niet alleen sportieve prestaties beloont, maar ook karakter,
    mentaliteit en maatschappelijke impact.
</p>

<h3>Waardering</h3>
<p>
    De winnaar ontving ‘het mooiste shirt van het land’ met daarop de naam en het jaartal.
    Daarnaast stelde Willem II voor alle genomineerden een luxe geschenk beschikbaar.
    Alle winnaars worden gehuldigd tijdens Willem II – FC Den Bosch op zondag 8 maart en
    uitgenodigd voor een VIP-arrangement op de hoofdtribune van het Koning Willem II stadion.
    Dit wordt mede mogelijk gemaakt door de Leeuwenmoed Partnergroep.
</p>

<h3>Eerste winnaar: Samantha van Lokven</h3>
<p>
    Wethouder Sport Maarten van Asten reikte de prijs uit, nadat technisch directeur
    Freek Heerkens de trofee introduceerde in een videoboodschap. Samantha behoort al jaren
    tot de absolute top in de kata-karate. Ze is tienvoudig Nederlands kampioen en won recent
    binnen één week drie keer goud: twee keer op het EK en één keer op het WK.
</p>

<h3>Verbinding</h3>
<p>
    Naast haar prestaties zet Samantha zich actief in voor haar sport. Ze geeft trainingen,
    begeleidt jong talent en is actief binnen Team Tilburg. Zo belichaamt zij sportieve
    excellentie gecombineerd met maatschappelijke betrokkenheid.
</p>

<h3>Op z’n Tilburgs</h3>
<p>
    Met de Leeuwenmoed Trofee blijft Willem II betrokken bij wat sport in Tilburg kan betekenen,
    niet alleen in het Koning Willem II stadion, maar ook daarbuiten. Gewoon, op z’n Tilburgs.
</p>
      </div>
<?php
$samantha_photo_id = $winner_photo_ids[0] ?? 0;
$samantha_full_url = wp_get_attachment_image_url($samantha_photo_id, 'full');
?>

<?php if ($samantha_full_url) : ?>
  <figure class="tsg-leeuwenmoed-photo">
    <a href="<?php echo esc_url($samantha_full_url); ?>"
       data-recap-image="<?php echo esc_url($samantha_full_url); ?>"
       aria-label="Vergroot de foto van Samantha van Lokven bij de uitreiking">
      <?php
      echo wp_get_attachment_image($samantha_photo_id, 'large', false, [
          'alt'     => 'Samantha van Lokven ontvangt de Leeuwenmoed Trofee.',
          'loading' => 'lazy',
      ]);
      ?>
    </a>
  </figure>
<?php endif; ?>
    </div>
  </section>

  <section class="tsg-recap-section tsg-recap-section--clips" id="genomineerden" aria-labelledby="clips-title">
    <div class="container tsg-recap-content">
      <header class="tsg-recap-heading">
        <h2 id="clips-title">Filmpjes van genomineerden</h2>
        <p>Per categorie een korte film over de genomineerden van 2025.</p>
      </header>
      <div class="tsg-recap-clips-grid">
        <?php foreach ($clips as [$category, $video_id]) : ?>
  <a class="tsg-recap-clip-card"
     href="<?php echo esc_url('https://www.youtube.com/watch?v=' . $video_id); ?>"
     target="_blank"
     rel="noopener"
     aria-label="<?php echo esc_attr('Bekijk de genomineerden voor ' . $category . ' op YouTube (nieuw tabblad)'); ?>">

    <span class="tsg-recap-clip-card__image">
      <img
        src="<?php echo esc_url('https://i.ytimg.com/vi/' . $video_id . '/mqdefault.jpg'); ?>"
        alt=""
        width="320"
        height="180"
        loading="lazy"
      >
      <span class="tsg-recap-play" aria-hidden="true">▶</span>
    </span>

    <span class="tsg-recap-clip-card__title">
      Categorie <?php echo esc_html($category); ?>
    </span>
  </a>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="tsg-recap-section tsg-recap-section--photos" id="fotos-van-de-avond" aria-labelledby="photos-title">
    <div class="container tsg-recap-content">
      <header class="tsg-recap-heading">
        <h2 id="photos-title">Foto’s van de avond</h2>
        <p>Klik op een foto en blader verder met de pijltjestoetsen of de knoppen.</p>
      </header>
  <div class="tsg-recap-gallery" data-recap-gallery>
  <?php foreach ($evening_photo_ids as $index => $photo_id) : ?>
    <?php
    $full_url = wp_get_attachment_image_url($photo_id, 'full');
    if (!$full_url) {
        continue;
    }
    ?>
    <button
      class="tsg-recap-gallery__item"
      type="button"
      data-recap-image="<?php echo esc_url($full_url); ?>"
      aria-label="<?php echo esc_attr(sprintf('Open foto %d', $index + 1)); ?>"
    >
      <?php echo wp_get_attachment_image(
          $photo_id,
          'large',
          false,
          ['loading' => 'lazy']
      ); ?>
    </button>
  <?php endforeach; ?>
</div>
      <button class="button button-outline tsg-recap-gallery__more" type="button" data-gallery-more>Toon alle foto’s</button>
    </div>
  </section>

<section
  class="tsg-recap-section tsg-recap-section--press"
  id="media-verslag"
  aria-labelledby="press-title"
>
  <div class="container tsg-recap-content">
    <header class="tsg-recap-heading">
      <h2 id="press-title">In de media</h2>
      <p>Zo berichtten lokale media over het Sportgala.</p>
    </header>

    <article class="tsg-recap-press-card">
      <div class="tsg-recap-press-card__brand">Algemeen <span>Dagblad</span></div>

      <div class="tsg-recap-press-card__copy">
        <time datetime="2026-01-23">23-01-2026</time>
        <h3>Hetty van de Wouw opnieuw Sportvrouw van het Jaar</h3>
        <p>
          Het AD blikt terug op de prijsuitreiking en zet ook de andere
          winnaars van het Tilburgs Sportgala op een rij.
        </p>
        <a
          class="button button-outline"
          href="https://www.ad.nl/tilburg/hetty-van-de-wouw-volgt-zichzelf-op-als-sportvrouw-van-het-jaar-van-tilburg-dit-zijn-de-andere-winnaars-tijdens-het-sportgala~a9a2970c/"
          target="_blank"
          rel="noopener noreferrer"
        >
          Lees het artikel bij het AD <span aria-hidden="true">↗</span>
        </a>
      </div>
    </article>
  </div>
</section>

</div>

<?php if ($recap_editions->have_posts()) : ?>
  <?php get_template_part('template-parts/recap-editions', null, [
      'query' => $recap_editions,
      'recaps' => $edition_index['recaps'],
  ]); ?>
<?php endif; ?>

<section class="tsg-recap-next" aria-labelledby="next-edition-title">
  <div class="container">
    <h2 id="next-edition-title">De volgende editie komt eraan</h2>
    <p>
      Het Sportgala 2027 vindt plaats op vrijdag 29 januari 2027.
      Ken je een sporter, team, vrijwilliger of vereniging die een podium verdient?
    </p>
    <a
      class="button button-gold"
      href="<?php echo esc_url(home_url('/aanmelden-prestaties/#categorieen')); ?>"
    >
      Meld een prestatie aan <span aria-hidden="true">→</span>
    </a>
  </div>
</section>
</main>

<dialog class="tsg-recap-lightbox" data-recap-lightbox aria-label="Foto bekijken">
  <button class="tsg-recap-lightbox__close" type="button" aria-label="Sluiten">×</button>
  <button class="tsg-recap-lightbox__prev" type="button" aria-label="Vorige foto">‹</button>
  <img src="" alt="" data-lightbox-image>
  <button class="tsg-recap-lightbox__next" type="button" aria-label="Volgende foto">›</button>
  <p data-lightbox-count></p>
</dialog>

<?php get_footer(); ?>
