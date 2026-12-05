<?php
/** Editorial content for recaps and voting. */
defined('ABSPATH') || exit;

// Enable the block editor for editions while keeping REST content editor-only.
class TSG_Edition_REST_Controller extends WP_REST_Posts_Controller {
    public function check_read_permission($post) {
        return current_user_can('edit_post', $post->ID) && parent::check_read_permission($post);
    }
}

add_action('init', static function () {
    register_post_type('tsg_edition', [
        'labels' => [
            'name'          => 'Edities',
            'singular_name' => 'Editie',
            'add_new_item'  => 'Nieuwe editie',
            'edit_item'     => 'Editie bewerken',
        ],
        'show_ui'               => true,
        'show_in_rest'          => true,
        'rest_controller_class' => TSG_Edition_REST_Controller::class,
        'menu_icon'             => 'dashicons-calendar-alt',
        'supports'              => ['title', 'editor', 'thumbnail', 'revisions'],
        'rewrite'               => false,
    ]);

    register_post_type('tsg_nominee', [
        'labels' => [
            'name'          => 'Genomineerden',
            'singular_name' => 'Genomineerde',
            'add_new_item'  => 'Nieuwe genomineerde',
            'edit_item'     => 'Genomineerde bewerken',
        ],
        'show_ui'   => true,
        'menu_icon' => 'dashicons-awards',
        'supports'  => ['title', 'thumbnail', 'excerpt'],
        'rewrite'   => false,
    ]);
});

function tsg_nominee_categories() {
    return [
        'sportvrouw'    => 'Sportvrouw',
        'sportman'      => 'Sportman',
        'sportploeg'    => 'Sportploeg / team',
        'beperking'     => 'Sporter met beperking',
        'jeugdsport'    => 'Jeugdsport Stimuleringsprijs',
        'vrijwilliger'  => 'Sportvrijwilliger',
        'vereniging'    => 'Sportvereniging',
    ];
}

function tsg_edition_date($value, $timezone = null) {
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value, $timezone ?? wp_timezone());
    return $date && $date->format('Y-m-d') === $value ? $date : null;
}

function tsg_edition_select($name, $selected_id, array $statuses) {
    $editions = get_posts([
        'post_type'        => 'tsg_edition',
        'post_status'      => $statuses,
        'numberposts'      => -1,
        'orderby'          => ['date' => 'DESC', 'ID' => 'DESC'],
        'suppress_filters' => false,
    ]);
    ?>
    <select id="<?php echo esc_attr($name); ?>" name="<?php echo esc_attr($name); ?>">
        <option value="0">Kies een editie</option>
        <?php foreach ($editions as $edition) : ?>
            <option value="<?php echo esc_attr($edition->ID); ?>" <?php selected($selected_id, $edition->ID); ?>>
                <?php echo esc_html(get_the_title($edition)); ?>
                <?php if ('publish' !== $edition->post_status) : ?>(concept)<?php endif; ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php
}

add_action('add_meta_boxes_tsg_edition', static function () {
    add_meta_box('tsg-edition-details', 'Gala en terugblik', static function ($post) {
        wp_nonce_field('tsg_edition_details', 'tsg_edition_nonce');
        $show_recap = get_post_meta($post->ID, '_tsg_show_in_recap', true);
        $voting = get_post_meta($post->ID, '_tsg_edition_voting', true);
        $recap = get_post_meta($post->ID, '_tsg_edition_recap', true);
        ?>
        <p>
            <label for="tsg_gala_date">Galadatum</label>
            <input type="date" id="tsg_gala_date" name="tsg_gala_date"
                   value="<?php echo esc_attr(get_post_meta($post->ID, '_tsg_gala_date', true)); ?>">
        </p>
        <p>
            <label>
                <input type="checkbox" name="tsg_show_in_recap" value="1" <?php checked($show_recap, '1'); ?>>
                Toon deze editie op Terugblik
            </label>
        </p>
        <p>Voeg foto’s toe met het blok <strong>Galerij</strong> in de editor.</p>
        <h4>Inhoud van de terugblik</h4>
        <p>
            <label for="tsg_recap_aftermovie"><strong>Aftermovie</strong></label><br>
            <input type="url" class="widefat" id="tsg_recap_aftermovie" name="tsg_recap_aftermovie"
                   value="<?php echo esc_attr($recap['aftermovie'] ?? ''); ?>">
        </p>
        <p>
            <label for="tsg_recap_results"><strong>Uitslag</strong></label><br>
            <textarea class="widefat" rows="5" id="tsg_recap_results" name="tsg_recap_results"
                      aria-describedby="tsg-recap-results-help"><?php echo esc_textarea($recap['results'] ?? ''); ?></textarea>
            <span id="tsg-recap-results-help">Eén per regel, bijvoorbeeld: Sportvrouw | Naam van de winnaar</span>
        </p>
        <p>
            <label for="tsg_recap_clips"><strong>Filmpjes van genomineerden</strong></label><br>
            <textarea class="widefat" rows="5" id="tsg_recap_clips" name="tsg_recap_clips"
                      aria-describedby="tsg-recap-clips-help"><?php echo esc_textarea($recap['clips'] ?? ''); ?></textarea>
            <span id="tsg-recap-clips-help">Eén per regel: Naam of categorie | HTTPS-videolink</span>
        </p>
        <h4>Publieksstemming</h4>
        <p>
            <label for="tsg_voting_start">Eerste stemdag</label>
            <input type="date" id="tsg_voting_start" name="tsg_voting_start"
                   value="<?php echo esc_attr($voting['start'] ?? ''); ?>">
        </p>
        <p>
            <label for="tsg_voting_end">Laatste stemdag</label>
            <input type="date" id="tsg_voting_end" name="tsg_voting_end"
                   value="<?php echo esc_attr($voting['end'] ?? ''); ?>">
        </p>
        <p>
            <label for="tsg_edition_ballot_url">Link naar het stemformulier</label>
            <input type="url" class="widefat" id="tsg_edition_ballot_url" name="tsg_edition_ballot_url"
                   value="<?php echo esc_attr($voting['url'] ?? ''); ?>">
        </p>
        <p>Vul beide dagen in. De laatste stemdag telt mee, in de tijdzone Amsterdam. Met eigen stemdatums is ook een formulierlink voor deze editie nodig. Laat beide datums leeg om de stemperiode onder Sportgala → Planning & tickets te gebruiken.</p>
        <?php if (tsg_edition_voting_dates($voting) === null) : ?>
            <p><strong>Vul twee geldige datums in. De laatste stemdag mag niet vóór de eerste liggen.</strong></p>
        <?php endif; ?>
        <?php
    }, 'tsg_edition', 'normal');
});

add_action('add_meta_boxes_tsg_nominee', static function () {
    add_meta_box('tsg-nominee-details', 'Editie en categorie', static function ($post) {
        wp_nonce_field('tsg_nominee_details', 'tsg_nominee_nonce');
        $edition_id = (int) get_post_meta($post->ID, '_tsg_nominee_edition', true);
        $category = get_post_meta($post->ID, '_tsg_nominee_category', true);
        ?>
        <p>
            <label for="tsg_nominee_edition">Editie</label>
            <?php tsg_edition_select('tsg_nominee_edition', $edition_id, ['publish', 'draft', 'pending', 'future', 'private']); ?>
        </p>
        <p>
            <label for="tsg_nominee_category">Categorie</label>
            <select id="tsg_nominee_category" name="tsg_nominee_category">
                <option value="">Kies een categorie</option>
                <?php foreach (tsg_nominee_categories() as $key => $label) : ?>
                    <option value="<?php echo esc_attr($key); ?>" <?php selected($category, $key); ?>>
                        <?php echo esc_html($label); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>Gebruik de uitgelichte afbeelding voor de foto en de samenvatting voor de korte beschrijving.</p>
        <?php
    }, 'tsg_nominee', 'normal');
});

add_action('add_meta_boxes_page', static function ($post) {
    if (get_page_template_slug($post) !== 'page-stemmen.php' && $post->post_name !== 'stemmen') {
        return;
    }

    add_meta_box('tsg-voting-edition', 'Genomineerden op Stemmen', static function ($post) {
        wp_nonce_field('tsg_voting_edition', 'tsg_voting_nonce');
        ?>
        <p>
            <label for="tsg_voting_edition">Te tonen editie</label>
            <?php tsg_edition_select('tsg_voting_edition', (int) get_post_meta($post->ID, '_tsg_voting_edition', true), ['publish']); ?>
        </p>
        <p>Alleen gepubliceerde genomineerden uit deze editie verschijnen op Stemmen. Laat de keuze leeg om de lijst te verbergen.</p>
        <?php
    }, 'page', 'side');
});

function tsg_editorial_field($key, $multiline = false) {
    if (!isset($_POST[$key]) || !is_string($_POST[$key])) {
        return '';
    }

    $value = wp_unslash($_POST[$key]);
    return $multiline ? sanitize_textarea_field($value) : sanitize_text_field($value);
}

function tsg_can_save_editorial_fields($post_id, $nonce_field, $action) {
    $nonce = tsg_editorial_field($nonce_field);

    return $nonce && wp_verify_nonce($nonce, $action)
        && !wp_is_post_autosave($post_id)
        && !wp_is_post_revision($post_id)
        && current_user_can('edit_post', $post_id);
}

function tsg_save_edition_reference($post_id, $key, $value, $published_only = false) {
    $edition_id = absint($value);
    $edition = $edition_id ? get_post($edition_id) : null;

    if ($edition && $edition->post_type === 'tsg_edition'
        && ($published_only ? $edition->post_status === 'publish' : $edition->post_status !== 'trash')) {
        update_post_meta($post_id, $key, $edition_id);
    } else {
        delete_post_meta($post_id, $key);
    }
}

add_action('save_post_tsg_edition', static function ($post_id) {
    if (!tsg_can_save_editorial_fields($post_id, 'tsg_edition_nonce', 'tsg_edition_details')) {
        return;
    }

    $date = tsg_editorial_field('tsg_gala_date');
    if ($date && tsg_edition_date($date)) {
        update_post_meta($post_id, '_tsg_gala_date', $date);
    } else {
        delete_post_meta($post_id, '_tsg_gala_date');
    }

    if (tsg_editorial_field('tsg_show_in_recap') === '1') {
        update_post_meta($post_id, '_tsg_show_in_recap', '1');
    } else {
        delete_post_meta($post_id, '_tsg_show_in_recap');
    }

    $recap = [
        'aftermovie' => tsg_https_url(tsg_editorial_field('tsg_recap_aftermovie')),
        'results' => tsg_editorial_field('tsg_recap_results', true),
        'clips' => tsg_editorial_field('tsg_recap_clips', true),
    ];
    if (array_filter($recap)) {
        update_post_meta($post_id, '_tsg_edition_recap', $recap);
    } else {
        delete_post_meta($post_id, '_tsg_edition_recap');
    }

    $voting = [
        'start' => tsg_editorial_field('tsg_voting_start'),
        'end'   => tsg_editorial_field('tsg_voting_end'),
        'url'   => tsg_https_url(tsg_editorial_field('tsg_edition_ballot_url')),
    ];
    if (array_filter($voting)) {
        update_post_meta($post_id, '_tsg_edition_voting', $voting);
    } else {
        delete_post_meta($post_id, '_tsg_edition_voting');
    }
});

add_action('save_post_tsg_nominee', static function ($post_id) {
    if (!tsg_can_save_editorial_fields($post_id, 'tsg_nominee_nonce', 'tsg_nominee_details')) {
        return;
    }

    tsg_save_edition_reference($post_id, '_tsg_nominee_edition', tsg_editorial_field('tsg_nominee_edition'));
    $category = tsg_editorial_field('tsg_nominee_category');
    if (isset(tsg_nominee_categories()[$category])) {
        update_post_meta($post_id, '_tsg_nominee_category', $category);
    } else {
        delete_post_meta($post_id, '_tsg_nominee_category');
    }
});

add_action('save_post_page', static function ($post_id) {
    if (!tsg_can_save_editorial_fields($post_id, 'tsg_voting_nonce', 'tsg_voting_edition')) {
        return;
    }

    tsg_save_edition_reference($post_id, '_tsg_voting_edition', tsg_editorial_field('tsg_voting_edition'), true);
});

function tsg_get_recap_editions() {
    return new WP_Query([
        'post_type'      => 'tsg_edition',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'no_found_rows'  => true,
        'has_password'   => false,
        'meta_key'       => '_tsg_show_in_recap',
        'meta_value'     => '1',
        'orderby'       => ['date' => 'DESC', 'ID' => 'DESC'],
    ]);
}

function tsg_recap_has_photos(array $blocks) {
    foreach ($blocks as $block) {
        $attrs = $block['attrs'] ?? [];
        if ($block['blockName'] === 'core/image') {
            if (!empty($attrs['id'])) {
                if (wp_get_attachment_image_url(absint($attrs['id']), 'full')) {
                    return true;
                }
            } elseif (preg_match('/<img\b[^>]*\ssrc\s*=\s*"[^"]+"/i', $block['innerHTML'])) {
                return true;
            }
        }

        if ($block['blockName'] === 'core/gallery') {
            foreach ($attrs['ids'] ?? [] as $image_id) {
                if (wp_get_attachment_image_url(absint($image_id), 'full')) {
                    return true;
                }
            }
        }

        if (!empty($block['innerBlocks']) && tsg_recap_has_photos($block['innerBlocks'])) {
            return true;
        }
    }

    return false;
}

function tsg_recap_rows($value, $video_links = false) {
    $rows = [];
    foreach (preg_split('/\R/u', $value) as $line) {
        [$label, $detail] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');
        if ($video_links) {
            $detail = tsg_https_url($detail);
        }
        if ($label !== '' && $detail !== '') {
            $rows[] = [$label, $detail];
        }
    }
    return $rows;
}

function tsg_recap_years(array $editions) {
    $years = [2025 => '#terugblik-2025', 2026 => null];
    $recaps = [];

    foreach ($editions as $edition) {
        $fields = get_post_meta($edition->ID, '_tsg_edition_recap', true);
        $recap = [
            'aftermovie' => tsg_https_url($fields['aftermovie'] ?? ''),
            'results' => tsg_recap_rows($fields['results'] ?? ''),
            'clips' => tsg_recap_rows($fields['clips'] ?? '', true),
            'photos' => tsg_recap_has_photos(parse_blocks($edition->post_content)),
        ];
        $recaps[$edition->ID] = $recap;

        if (preg_match('/(?<!\d)20\d{2}(?!\d)/', $edition->post_title, $match)) {
            $year = (int) $match[0];
        } else {
            $date = (string) get_post_meta($edition->ID, '_tsg_gala_date', true);
            $year = (int) substr($date, 0, 4);
        }

        $has_video_block = has_block('core/embed', $edition->post_content)
            || has_block('core/video', $edition->post_content);

        if ($year > 2025 && !isset($years[$year]) && ($has_video_block || array_filter($recap))) {
            $years[$year] = '#editie-' . $edition->ID;
        }
    }

    ksort($years, SORT_NUMERIC);
    return ['years' => $years, 'recaps' => $recaps];
}

function tsg_get_voting_edition($page_id) {
    $edition_id = (int) get_post_meta($page_id, '_tsg_voting_edition', true);
    $edition = $edition_id ? get_post($edition_id) : null;

    return $edition && $edition->post_type === 'tsg_edition'
        && $edition->post_status === 'publish' && !$edition->post_password ? $edition : null;
}

function tsg_https_url($url) {
    return is_string($url) && wp_parse_url($url, PHP_URL_SCHEME) === 'https'
        && wp_parse_url($url, PHP_URL_HOST) ? esc_url_raw($url, ['https']) : '';
}

function tsg_edition_voting_dates($voting) {
    $tz = new DateTimeZone('Europe/Amsterdam');
    $start = $voting['start'] ?? '';
    $end = $voting['end'] ?? '';
    if ($start === '' && $end === '') {
        return [
            'start' => tsg_planning_date('voting_start'),
            'end' => tsg_planning_date('voting_end'),
            'custom' => false,
        ];
    }

    $start = tsg_edition_date($start, $tz);
    $end = tsg_edition_date($end, $tz);
    return $start && $end && $end >= $start
        ? ['start' => $start, 'end' => $end, 'custom' => true]
        : null;
}

function tsg_get_voting_status($page_id, $now = null) {
    $edition = tsg_get_voting_edition($page_id);
    $voting = $edition ? get_post_meta($edition->ID, '_tsg_edition_voting', true) : [];
    $dates = tsg_edition_voting_dates($voting);
    if (!$dates) {
        return ['status' => 'unavailable', 'url' => ''];
    }

    $url = tsg_https_url($voting['url'] ?? '');
    if (!$url && !$dates['custom']) {
        $url = tsg_https_url(tsg_c('voting_url', 'planning') ?: get_theme_mod('tsg_voting_url', ''));
    }

    $now = $now ?? new DateTimeImmutable('now', $dates['start']->getTimezone());
    if ($now < $dates['start']) {
        $status = 'upcoming';
    } elseif ($now >= $dates['end']->modify('+1 day')) {
        $status = 'closed';
    } else {
        $status = 'open';
    }

    return $dates + ['status' => $status, 'url' => $status === 'open' ? $url : ''];
}

function tsg_get_voting_shortlist($page_id) {
    $edition = tsg_get_voting_edition($page_id);
    if (!$edition) {
        return null;
    }

    $nominees = get_posts([
        'post_type'        => 'tsg_nominee',
        'post_status'      => 'publish',
        'has_password'     => false,
        'numberposts'      => -1,
        'meta_key'         => '_tsg_nominee_edition',
        'meta_value'       => $edition->ID,
        'orderby'          => ['title' => 'ASC', 'ID' => 'ASC'],
        'suppress_filters' => false,
    ]);

    $groups = [];
    $categories = tsg_nominee_categories();
    foreach ($nominees as $nominee) {
        $category = get_post_meta($nominee->ID, '_tsg_nominee_category', true);
        if (isset($categories[$category])) {
            $groups[$category][] = $nominee;
        }
    }

    return $groups ? ['edition' => $edition, 'groups' => $groups] : null;
}
