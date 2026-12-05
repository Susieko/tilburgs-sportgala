<?php
/** Tilburgs Sportgala theme bootstrap. */
if (!defined('ABSPATH')) { exit; }

require_once __DIR__ . '/inc/content-fields.php';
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

/* Links, dates and texts are edited under Sportgala in the WordPress menu (inc/content-fields.php). */

/** A planning date (Y-m-d) from Sportgala → Planning & tickets, at midnight Amsterdam time. */
function tsg_planning_date($key) {
    $tz = new DateTimeZone('Europe/Amsterdam');
    $value = tsg_c($key, 'planning');
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value, $tz);
    if (!$date) {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', (string) tsg_schema_fields('planning')[$key]['default'], $tz);
    }
    return $date;
}

/** Link for the registration button. */
function tsg_registration_url() {
    $url = tsg_c('registration_url', 'planning');
    if ($url === '') {
        $url = get_theme_mod('tsg_registration_url', '');
    }
    return tsg_link($url ?: '/aanmelden-prestaties/#categorieen');
}

/**
 * Ticket sales: open from the first voting day up to and including the gala
 * day (or forced open/closed). Returns ['open' => bool, 'url' => '', 'label' => ''].
 */
function tsg_tickets() {
    $tz = new DateTimeZone('Europe/Amsterdam');
    $now = new DateTimeImmutable('now', $tz);
    $mode = tsg_c('tickets_mode', 'planning') ?: 'auto';
    $url = tsg_link(tsg_c('tickets_url', 'planning'));

    if ($mode === 'open') {
        $open = true;
    } elseif ($mode === 'closed') {
        $open = false;
    } else {
        $voting_page = get_page_by_path('stemmen');
        $ballot = tsg_get_voting_status($voting_page ? $voting_page->ID : 0, $now);
        $start = $ballot['start'] ?? tsg_planning_date('voting_start');
        $end = tsg_planning_date('gala_date')->modify('+1 day');
        $open = $now >= $start && $now < $end;
    }

    return [
        'open' => $open && $url !== '',
        'url' => $url,
        'label' => tsg_c('tickets_label', 'planning') ?: 'Bestel tickets',
    ];
}

/**
 * Seasonal behavior in Europe/Amsterdam timezone, driven by the dates under
 * Sportgala → Planning & tickets.
 */
function tsg_phase() {
    $tz = new DateTimeZone('Europe/Amsterdam');
    $now = new DateTimeImmutable('now', $tz);
    $registration = tsg_registration_url();
    $voting_page = get_page_by_path('stemmen');
    $ballot = tsg_get_voting_status($voting_page ? $voting_page->ID : 0, $now);
    $registration_closes = tsg_planning_date('registration_end')->modify('+1 day');
    $gala = tsg_planning_date('gala_date');
    $gala_label = wp_date('j F Y', $gala->getTimestamp(), $tz);

    if ($ballot['status'] === 'open') {
        return ['key' => 'voting', 'eyebrow' => 'Stemperiode',
            'headline' => 'Tilburg, laat je stem horen',
            'message' => 'Breng je stem uit op de genomineerden van het Tilburgs Sportgala.',
            'label' => $ballot['url'] ? 'Stem op jouw favoriet' : 'Over het Sportgala',
            'url' => $ballot['url'] ?: '#over-het-gala'];
    }

    if ($now < $registration_closes) {
        return ['key' => 'registration', 'eyebrow' => 'Aanmelden geopend',
            'headline' => 'Zet een sportprestatie in de spotlights',
            'message' => 'Meld sportprestaties aan voor het Tilburgs Sportgala.',
            'label' => 'Meld een prestatie aan',
            'url' => $registration];
    }
    if ($now < $gala) {
        return ['key' => 'waiting', 'eyebrow' => $ballot['status'] === 'upcoming' ? 'Aanmelden gesloten' : 'Op naar het gala',
            'headline' => 'De voorpret is begonnen',
            'message' => $ballot['status'] === 'upcoming'
                ? 'De aanmeldperiode is voorbij. Houd de website in de gaten voor het stemmen.'
                : 'Tot ziens op het Tilburgs Sportgala.',
            'label' => 'Ontdek het Sportgala', 'url' => '#over-het-gala'];
    }
    if ($now < $gala->modify('+3 days')) {
        return ['key' => 'gala', 'eyebrow' => $gala_label . ' · Gala',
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
    $accounts = [
        'instagram' => ['label' => 'Instagram', 'url' => tsg_c('instagram_url', 'global')],
        'facebook'  => ['label' => 'Facebook', 'url' => tsg_c('facebook_url', 'global')],
        'linkedin'  => ['label' => 'LinkedIn', 'url' => tsg_c('linkedin_url', 'global')],
    ];
    return array_filter($accounts, static function ($account) { return $account['url'] !== ''; });
}

/** Partner logos from Sportgala → Algemeen. */
function tsg_partner_logos($home_only = false) {
    $partners = [];
    foreach (tsg_c_rows('partners', 'global') as $row) {
        $image = tsg_image_url($row['logo'] ?? '', 'medium');
        if (!$image || ($home_only && empty($row['home']))) {
            continue;
        }
        $partners[] = ['name' => $row['name'] ?? '', 'image' => $image, 'url' => tsg_link($row['url'] ?? '')];
    }
    return $partners;
}
