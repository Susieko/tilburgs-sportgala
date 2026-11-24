<?php
/** Tilburgs Sportgala theme bootstrap. */
if (!defined('ABSPATH')) { exit; }

require_once __DIR__ . '/inc/editorial.php';

function tsg_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', ['height' => 120, 'width' => 480, 'flex-height' => true, 'flex-width' => true]);
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    register_nav_menus(['primary' => 'Hoofdnavigatie']);
}
add_action('after_setup_theme', 'tsg_setup');

function tsg_enqueue_assets() {
    $css = get_template_directory() . '/assets/css/theme.css';
    $js  = get_template_directory() . '/assets/js/site.js';
    wp_enqueue_style('tsg-theme', get_template_directory_uri() . '/assets/css/theme.css', [], file_exists($css) ? (string) filemtime($css) : '0.1.0');
    wp_enqueue_script('tsg-site', get_template_directory_uri() . '/assets/js/site.js', [], file_exists($js) ? (string) filemtime($js) : '0.1.0', true);
}
add_action('wp_enqueue_scripts', 'tsg_enqueue_assets');

// The primary menu is rendered in both the header and footer.
add_filter('nav_menu_item_id', static function ($id, $item, $args) {
    return ($args->menu_id ?? '') === 'footer-primary-menu' ? '' : $id;
}, 10, 3);

/** Editable theme settings, no paid plugins required. */
function tsg_customize_register($wp_customize) {
    $wp_customize->add_section('tsg_event', [
        'title' => 'Sportgala – event & knoppen', 'priority' => 30,
        'description' => 'Stel de links in voordat aanmelden of stemmen live gaat. De wisseldatums staan voorlopig in functions.php.',
    ]);
    $fields = [
        'tsg_registration_url' => ['Aanmeldlink', 'https://www.tilburgssportgala.nl/aanmelden-2/'],
        'tsg_voting_url'       => ['Stemlink (zichtbaar tijdens de stemperiode)', ''],
        'tsg_recap_url'        => ['Terugbliklink', 'https://www.tilburgssportgala.nl/foto-en-film-impressie-2023/'],
    ];
    foreach ($fields as $id => $field) {
        $wp_customize->add_setting($id, [
            'default' => $field[1], 'sanitize_callback' => 'esc_url_raw', 'transport' => 'refresh',
        ]);
        $wp_customize->add_control($id, [
            'label' => $field[0], 'section' => 'tsg_event', 'type' => 'url',
        ]);
    }
    $wp_customize->add_setting('tsg_hero_photo', [
        'default' => '', 'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'tsg_hero_photo', [
        'label' => 'Hero-foto (uit Figma / klantmateriaal)', 'section' => 'tsg_event',
    ]));
}
add_action('customize_register', 'tsg_customize_register');

/**
 * Seasonal behavior in Europe/Amsterdam timezone.
 * Dates are project assumptions, to be confirmed with the client before launch.
 * WP Dashboard > Settings > General > Timezone should be Amsterdam.
 */
function tsg_phase() {
    $tz = new DateTimeZone('Europe/Amsterdam');
    $now = new DateTimeImmutable('now', $tz);
    $at = static function ($date) use ($tz) { return new DateTimeImmutable($date, $tz); };
    $registration = get_theme_mod('tsg_registration_url', 'https://www.tilburgssportgala.nl/aanmelden-2/');
    $voting_page = get_page_by_path('stemmen');
    $ballot = tsg_get_voting_status($voting_page ? $voting_page->ID : 0, $now);

    if ($ballot['status'] === 'open') {
        return ['key' => 'voting', 'eyebrow' => 'Stemperiode',
            'headline' => 'Tilburg, laat je stem horen',
            'message' => 'Breng je stem uit op de genomineerden van het Tilburgs Sportgala.',
            'label' => $ballot['url'] ? 'Stem op jouw favoriet' : 'Over het Sportgala',
            'url' => $ballot['url'] ?: '#over-het-gala'];
    }

    if ($now < $at('2026-12-21 00:00:00')) {
        return ['key' => 'registration', 'eyebrow' => 'Aanmelden geopend',
            'headline' => 'Zet een sportprestatie in de spotlights',
            'message' => 'Meld sportprestaties van 2026 aan voor het Tilburgs Sportgala.',
            'label' => $registration ? 'Meld een prestatie aan' : 'Bekijk de categorieën',
            'url' => $registration ?: '#categorieen'];
    }
    if ($now < $at('2027-01-01 00:00:00')
        || ($ballot['status'] === 'upcoming' && $now < $at('2027-01-29 00:00:00'))) {
        return ['key' => 'waiting', 'eyebrow' => 'Aanmelden gesloten',
            'headline' => 'De voorpret is begonnen',
            'message' => 'De aanmeldperiode is voorbij. Houd de website in de gaten voor het stemmen.',
            'label' => 'Ontdek het Sportgala', 'url' => '#over-het-gala'];
    }
    if ($now < $at('2027-02-01 00:00:00')) {
        return ['key' => 'gala', 'eyebrow' => '29 januari 2027 · Gala',
            'headline' => 'Vandaag vieren we de sport',
            'message' => 'Tilburg zet haar sporthelden in het zonnetje.',
            'label' => 'Ontdek het Sportgala', 'url' => '#over-het-gala'];
    }
    return ['key' => 'next', 'eyebrow' => 'Op naar de volgende editie',
        'headline' => 'Elke prestatie telt',
        'message' => 'Volg het Tilburgs Sportgala voor nieuws over de volgende editie.',
        'label' => 'Meer over het Sportgala', 'url' => '#over-het-gala'];
}

function tsg_is_external($url) {
    return (bool) preg_match('~^https?://~i', $url);
}


/* ========================================
   SPORTGALA — SOCIAL MEDIA ACCOUNTS
======================================== */

function tsg_social_accounts() {
    return [
        'instagram' => [
            'label' => 'Instagram',
            'url' => 'https://www.instagram.com/tilburgssportgala/',
        ],
        'facebook' => [
            'label' => 'Facebook',
            'url' => 'https://www.facebook.com/tilburgssportgala/',
        ],
        'linkedin' => [
            'label' => 'LinkedIn',
            'url' => 'https://www.linkedin.com/company/stichting-tilburgs-sportgala/',
        ],
    ];
}
