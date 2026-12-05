<?php
defined('ABSPATH') || exit;

$hero_overlay = !empty($args['hero_overlay']);

if ($hero_overlay) {
    $hero_stylesheet = 'assets/css/sportgala-inner-hero.css';

    wp_enqueue_style(
        'tsg-inner-hero',
        get_theme_file_uri($hero_stylesheet),
        ['tsg-theme'],
        (string) filemtime(get_theme_file_path($hero_stylesheet))
    );
}
?>
<!doctype html>

<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.classList.add("has-js");</script>
<?php if (is_front_page()) : ?>
    <meta name="description" content="Het Tilburgs Sportgala viert Tilburgse sporters, teams en vrijwilligers. Meld een sportprestatie aan of bekijk de winnaars, foto’s en video’s van de vorige editie.">
<?php endif; ?>
<?php wp_head(); ?>
</head>
<body <?php body_class($hero_overlay ? 'tsg-hero-header' : ''); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Direct naar inhoud</a>
<header class="site-header" id="top">
  <div class="container header-inner">

<a
    class="brand"
    href="<?php echo esc_url(home_url('/')); ?>"
    aria-label="Tilburgs Sportgala - Homepage"
>
    <img
        class="brand-logo"
        src="<?php echo esc_url(get_theme_file_uri('assets/images/logo-name.png')); ?>"
        alt="Tilburgs Sportgala"
        width="200"
        height="100"
    >
</a>

    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-navigation" aria-label="Open navigatie">
      <span></span><span></span><span></span>
    </button>
   
<nav
    class="site-nav"
    id="main-navigation"
    aria-label="Hoofdnavigatie"
>
    <?php if (has_nav_menu('primary')) : ?>

        <?php
        wp_nav_menu([
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'nav-links',
'depth' => 2,        ]);
        ?>

    <?php else : ?>

        <?php
        // Fallback navigation until a WordPress menu is assigned.
$nav_items = [
    ['label' => 'Terugblik',            'slug' => 'terugblik'],
    ['label' => 'Aanmelden prestaties', 'slug' => 'aanmelden-prestaties'],
    ['label' => 'Stemmen',              'slug' => 'stemmen'],
    ['label' => 'Ondersteun & win',      'slug' => 'ondersteun-en-win'],
    ['label' => 'Partners & sponsoring', 'slug' => 'partners-en-sponsoring'],
    ['label' => 'Over ons',             'slug' => 'over-ons'],
];
        ?>

        <ul class="nav-links">
            <?php foreach ($nav_items as $item) : ?>

                <?php
                $is_home = $item['slug'] === '';

                $url = $is_home
                    ? home_url('/')
                    : home_url('/' . $item['slug'] . '/');

                $current = $is_home
                    ? is_front_page()
                    : is_page($item['slug']);
                ?>

                <li>
                    <a
                        href="<?php echo esc_url($url); ?>"
                        <?php if ($current) : ?>
                            class="is-current"
                            aria-current="page"
                        <?php endif; ?>
                    >
                        <?php echo esc_html($item['label']); ?>
                    </a>
                </li>

            <?php endforeach; ?>
        </ul>

    <?php endif; ?>


<a
    class="header-cta"
    href="<?php echo esc_url(tsg_link(tsg_c('header_cta_url', 'global'))); ?>"
>
    <span class="header-cta__label">
        <?php echo esc_html(tsg_c('header_cta_label', 'global')); ?>
    </span>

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

    
<?php
// Add confirmed social media URLs here.

$social_accounts = tsg_social_accounts();

?>

<div class="site-nav-social">
    <span class="site-nav-social__label">
        <?php echo esc_html(tsg_c('social_label', 'global')); ?>
    </span>

    <div class="site-nav-social__links">
        <?php foreach ($social_accounts as $platform => $account) : ?>
            <?php if (empty($account['url'])) continue; ?>

            <a
                href="<?php echo esc_url($account['url']); ?>"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="<?php echo esc_attr(
                    'Volg Tilburgs Sportgala op ' . $account['label']
                ); ?>"
            >
                <?php if ($platform === 'instagram') : ?>
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">
                        <rect x="2" y="2" width="20" height="20"
                              rx="5"/>
                        <circle cx="12" cy="12" r="4"/>
                        <circle cx="18" cy="6" r="1"
                                fill="currentColor" stroke="none"/>
                    </svg>

                <?php elseif ($platform === 'facebook') : ?>
                    <svg viewBox="0 0 24 24"
                         fill="currentColor"
                         aria-hidden="true">
                        <path d="M14.6 21v-8h2.7l.4-3.1h-3.1V8c0-.9.3-1.5 1.6-1.5h1.7V3.7c-.3 0-1.4-.1-2.6-.1-2.7 0-4.5 1.6-4.5 4.6v1.7H8V13h2.8v8h3.8Z"/>
                    </svg>

                <?php else : ?>
                    <svg viewBox="0 0 24 24"
                         fill="currentColor"
                         aria-hidden="true">
                        <path d="M5.2 3a2.2 2.2 0 1 0 0 4.4 2.2 2.2 0 0 0 0-4.4ZM3.4 9h3.6v12H3.4V9Zm5.7 0h3.4v1.6h.1c.5-.9 1.6-1.9 3.4-1.9 3.6 0 4.2 2.4 4.2 5.5V21h-3.6v-6c0-1.4 0-3.1-1.9-3.1s-2.2 1.5-2.2 3V21H9.1V9Z"/>
                    </svg>
                <?php endif; ?>

            </a>
        <?php endforeach; ?>
    </div>
</div>

</nav>

  </div>
  
<!-- Golden reading progress -->
<div class="site-progress" aria-hidden="true">
    <div class="site-progress__fill">
        <span class="site-progress__sparkle"></span>
    </div>
</div>

</header>
