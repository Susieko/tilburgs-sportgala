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

function tsg_edition_date($value) {
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value, wp_timezone());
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
        <p>Voeg de foto’s toe met het blok Galerij. Voor de aftermovie kun je een YouTube- of Videoblok toevoegen.</p>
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

function tsg_editorial_field($key) {
    return isset($_POST[$key]) && is_string($_POST[$key])
        ? sanitize_text_field(wp_unslash($_POST[$key]))
        : '';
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

function tsg_get_voting_shortlist($page_id) {
    $edition_id = (int) get_post_meta($page_id, '_tsg_voting_edition', true);
    $edition = $edition_id ? get_post($edition_id) : null;

    if (!$edition || $edition->post_type !== 'tsg_edition'
        || $edition->post_status !== 'publish' || $edition->post_password) {
        return null;
    }

    $nominees = get_posts([
        'post_type'        => 'tsg_nominee',
        'post_status'      => 'publish',
        'has_password'     => false,
        'numberposts'      => -1,
        'meta_key'         => '_tsg_nominee_edition',
        'meta_value'       => $edition_id,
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
