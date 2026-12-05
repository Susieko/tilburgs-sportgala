<?php
/**
 * Editable page content without extra plugins.
 *
 * Every text, image and link that used to be hardcoded in the templates is
 * described in inc/content-schemas.php, with the original text as default.
 * Editors change them in:
 *   - the "Pagina-inhoud" box below the editor of a page with a theme template;
 *   - Sportgala → Algemeen / Homepage / Planning & tickets (site-wide content).
 *
 * Templates read values with tsg_c(), tsg_c_img() and tsg_c_html().
 */
defined('ABSPATH') || exit;

require_once __DIR__ . '/content-schemas.php';

/** Option-based scopes and their admin page titles. */
function tsg_option_scopes() {
    return [
        'global'   => 'Algemeen & footer',
        'home'     => 'Homepage',
        'planning' => 'Planning & tickets',
    ];
}

function tsg_schema($scope) {
    $schemas = tsg_content_schemas();
    return $schemas[$scope] ?? null;
}

/** Flat list of field definitions for a scope: key => definition. */
function tsg_schema_fields($scope) {
    $schema = tsg_schema($scope);
    $fields = [];
    foreach ($schema['sections'] ?? [] as $section) {
        foreach ($section['fields'] as $key => $field) {
            $fields[$key] = $field;
        }
    }
    return $fields;
}

/**
 * The content scope of a page: its assigned template when the theme knows it,
 * otherwise the template WordPress picks from the slug (page-{slug}.php).
 */
function tsg_scope_for_page($post) {
    $post = get_post($post);
    if (!$post || $post->post_type !== 'page') {
        return '';
    }
    $template = get_page_template_slug($post);
    if ($template && tsg_schema($template)) {
        return $template;
    }
    $by_slug = [
        'partners-en-sponsoring' => 'page-partners-sponsoring.php',
    ];
    $candidate = $by_slug[$post->post_name] ?? 'page-' . $post->post_name . '.php';
    return tsg_schema($candidate) ? $candidate : '';
}

/** The scope that belongs to the page being viewed. */
function tsg_current_scope() {
    if (is_front_page()) {
        return 'home';
    }
    return tsg_scope_for_page(get_queried_object_id());
}

/** Stored values for a scope (array, possibly empty). */
function tsg_stored($scope, $post_id = 0) {
    static $cache = [];
    if (isset(tsg_option_scopes()[$scope])) {
        $cache_key = 'opt:' . $scope;
        if (!isset($cache[$cache_key])) {
            $value = get_option('tsg_content_' . $scope, []);
            $cache[$cache_key] = is_array($value) ? $value : [];
        }
        return $cache[$cache_key];
    }
    $post_id = $post_id ?: get_queried_object_id();
    $cache_key = 'post:' . $post_id;
    if (!isset($cache[$cache_key])) {
        $value = $post_id ? get_post_meta($post_id, '_tsg_content', true) : [];
        $cache[$cache_key] = is_array($value) ? $value : [];
    }
    return $cache[$cache_key];
}

/**
 * Raw value of a field. Saved values win, also when an editor emptied a field
 * on purpose; otherwise the schema default is used.
 */
function tsg_c_raw($key, $scope = null, $post_id = 0) {
    $scope = $scope ?? tsg_current_scope();
    $fields = tsg_schema_fields($scope);
    $stored = tsg_stored($scope, $post_id);
    if (array_key_exists($key, $stored)) {
        return $stored[$key];
    }
    return $fields[$key]['default'] ?? '';
}

/** Plain text value (not escaped). */
function tsg_c($key, $scope = null) {
    $value = tsg_c_raw($key, $scope);
    return is_scalar($value) ? (string) $value : '';
}

/** Escaped text; line breaks become <br>. */
function tsg_c_text($key, $scope = null) {
    return nl2br(esc_html(tsg_c($key, $scope)), false);
}

/** Rich text: paragraphs and safe HTML. */
function tsg_c_html($key, $scope = null) {
    return tsg_format_html(tsg_c($key, $scope));
}

function tsg_format_html($value) {
    $value = trim((string) $value);
    return $value === '' ? '' : wpautop(wp_kses_post($value));
}

/** Repeater rows (array of arrays). */
function tsg_c_rows($key, $scope = null) {
    $rows = tsg_c_raw($key, $scope);
    return is_array($rows) ? array_values(array_filter($rows, 'is_array')) : [];
}

/**
 * Resolve an image value to a URL. Accepts an attachment ID, an absolute URL
 * or a path inside the theme (assets/images/...).
 */
function tsg_image_url($value, $size = 'large') {
    if (is_numeric($value) && (int) $value > 0) {
        return (string) wp_get_attachment_image_url((int) $value, $size);
    }
    $value = is_string($value) ? trim($value) : '';
    if ($value === '') {
        return '';
    }
    if (preg_match('~^(https?:)?//~i', $value)) {
        return $value;
    }
    if (strpos($value, 'uploads/') === 0) {
        return content_url($value);
    }
    return get_theme_file_uri($value);
}

function tsg_c_img($key, $size = 'large', $scope = null) {
    return tsg_image_url(tsg_c_raw($key, $scope), $size);
}

/** <img> markup for an image value (attachment gets srcset). */
function tsg_image_tag($value, $size = 'large', array $attr = []) {
    if (is_numeric($value) && (int) $value > 0) {
        return wp_get_attachment_image((int) $value, $size, false, $attr);
    }
    $url = tsg_image_url($value, $size);
    if (!$url) {
        return '';
    }
    $html = '<img src="' . esc_url($url) . '"';
    $attr += ['alt' => ''];
    if (!isset($attr['width']) && $size === 'thumbnail') {
        // Theme portraits are square; give them the same box as a WP thumbnail.
        $attr['width'] = 150;
        $attr['height'] = 150;
    }
    foreach ($attr as $name => $attr_value) {
        $html .= ' ' . esc_attr($name) . '="' . esc_attr($attr_value) . '"';
    }
    return $html . '>';
}

/** Links may be absolute, site-relative (/stemmen/) or anchors (#id). */
function tsg_link($url) {
    $url = trim((string) $url);
    if ($url === '') {
        return '';
    }
    if ($url[0] === '/' && (strlen($url) < 2 || $url[1] !== '/')) {
        return home_url($url);
    }
    return $url;
}

/** Replace {placeholders} in a text. */
function tsg_fill($text, array $vars) {
    $pairs = [];
    foreach ($vars as $name => $value) {
        $pairs['{' . $name . '}'] = $value;
    }
    return strtr((string) $text, $pairs);
}

/* ------------------------------------------------------------------------
   Saving
------------------------------------------------------------------------ */

function tsg_sanitize_value($field, $value) {
    $type = $field['type'] ?? 'text';
    switch ($type) {
        case 'repeater':
            $rows = [];
            foreach (is_array($value) ? $value : [] as $row) {
                if (!is_array($row)) {
                    continue;
                }
                $clean = [];
                foreach ($field['fields'] as $sub_key => $sub_field) {
                    $clean[$sub_key] = tsg_sanitize_value($sub_field, $row[$sub_key] ?? '');
                }
                // Skip rows the editor left completely empty.
                if (array_filter($clean, static function ($v) { return $v !== '' && $v !== 0 && $v !== '0'; })) {
                    $rows[] = $clean;
                }
            }
            return $rows;
        case 'image':
            $value = is_string($value) ? trim($value) : $value;
            if (is_numeric($value)) {
                return (int) $value > 0 ? (int) $value : '';
            }
            return is_string($value) ? sanitize_text_field($value) : '';
        case 'html':
            return is_string($value) ? wp_kses_post($value) : '';
        case 'textarea':
            return is_string($value) ? sanitize_textarea_field($value) : '';
        case 'checkbox':
            return $value ? '1' : '';
        case 'date':
            $value = is_string($value) ? sanitize_text_field($value) : '';
            return preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) ? $value : '';
        case 'select':
            $value = is_string($value) ? sanitize_key($value) : '';
            return isset($field['options'][$value]) ? $value : (string) array_key_first($field['options']);
        case 'url':
            $value = is_string($value) ? trim($value) : '';
            if ($value === '' || $value[0] === '#' || ($value[0] === '/' && substr($value, 0, 2) !== '//')) {
                return sanitize_text_field($value);
            }
            return esc_url_raw($value, ['http', 'https', 'mailto', 'tel']);
        default:
            return is_string($value) ? sanitize_text_field($value) : '';
    }
}

function tsg_sanitize_scope($scope, $input) {
    $clean = [];
    foreach (tsg_schema_fields($scope) as $key => $field) {
        $value = is_array($input) && array_key_exists($key, $input) ? $input[$key] : '';
        $clean[$key] = tsg_sanitize_value($field, $value);
    }
    return $clean;
}

add_action('save_post_page', static function ($post_id) {
    if (!isset($_POST['tsg_content_nonce'])
        || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tsg_content_nonce'])), 'tsg_content_' . $post_id)
        || wp_is_post_autosave($post_id) || wp_is_post_revision($post_id)
        || !current_user_can('edit_post', $post_id)) {
        return;
    }
    $scope = isset($_POST['tsg_content_scope']) ? sanitize_text_field(wp_unslash($_POST['tsg_content_scope'])) : '';
    if (!tsg_schema($scope) || isset(tsg_option_scopes()[$scope])) {
        return;
    }
    // Sanitized field by field in tsg_sanitize_scope().
    // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
    $input = isset($_POST['tsg_content']) ? wp_unslash($_POST['tsg_content']) : [];
    update_post_meta($post_id, '_tsg_content', wp_slash(tsg_sanitize_scope($scope, $input)));
    update_post_meta($post_id, '_tsg_content_scope', $scope);
});

add_action('admin_init', static function () {
    foreach (array_keys(tsg_option_scopes()) as $scope) {
        register_setting('tsg_content_' . $scope, 'tsg_content_' . $scope, [
            'type' => 'array',
            'sanitize_callback' => static function ($input) use ($scope) {
                return tsg_sanitize_scope($scope, $input);
            },
        ]);
    }
});

/* ------------------------------------------------------------------------
   Admin screens
------------------------------------------------------------------------ */

add_action('admin_menu', static function () {
    $scopes = tsg_option_scopes();
    $first = array_key_first($scopes);
    add_menu_page('Sportgala', 'Sportgala', 'edit_pages', 'tsg-content-' . $first,
        static function () use ($first) { tsg_render_options_page($first); },
        'dashicons-star-filled', 21);
    foreach ($scopes as $scope => $title) {
        add_submenu_page('tsg-content-' . $first, $title, $title, 'edit_pages', 'tsg-content-' . $scope,
            static function () use ($scope) { tsg_render_options_page($scope); });
    }
});

// Editors (not only admins) may save the site-wide content.
foreach (array_keys(tsg_option_scopes()) as $tsg_scope) {
    add_filter('option_page_capability_tsg_content_' . $tsg_scope, static function () { return 'edit_pages'; });
}
unset($tsg_scope);

function tsg_render_options_page($scope) {
    $schema = tsg_schema($scope);
    ?>
    <div class="wrap tsg-content-admin">
        <h1><?php echo esc_html('Sportgala · ' . tsg_option_scopes()[$scope]); ?></h1>
        <?php if (!empty($schema['description'])) : ?>
            <p class="description"><?php echo wp_kses_post($schema['description']); ?></p>
        <?php endif; ?>
        <form method="post" action="options.php">
            <?php settings_fields('tsg_content_' . $scope); ?>
            <?php tsg_render_fields($scope, tsg_stored($scope), 'tsg_content_' . $scope); ?>
            <?php submit_button('Opslaan'); ?>
        </form>
    </div>
    <?php
}

add_action('add_meta_boxes_page', static function ($post) {
    $scope = tsg_scope_for_page($post);
    if ((int) get_option('page_on_front') === (int) $post->ID) {
        add_meta_box('tsg-content-home', 'Pagina-inhoud', static function () {
            echo '<p>De homepage bewerk je onder <a href="' . esc_url(admin_url('admin.php?page=tsg-content-home')) . '">Sportgala → Homepage</a>.</p>';
        }, 'page', 'normal', 'high');
        return;
    }
    if (!$scope) {
        return;
    }
    add_meta_box('tsg-content', 'Pagina-inhoud', static function ($post) use ($scope) {
        wp_nonce_field('tsg_content_' . $post->ID, 'tsg_content_nonce');
        echo '<input type="hidden" name="tsg_content_scope" value="' . esc_attr($scope) . '">';
        $schema = tsg_schema($scope);
        if (!empty($schema['description'])) {
            echo '<p class="description">' . wp_kses_post($schema['description']) . '</p>';
        }
        $stored = get_post_meta($post->ID, '_tsg_content', true);
        tsg_render_fields($scope, is_array($stored) ? $stored : [], 'tsg_content');
    }, 'page', 'normal', 'high');
});

add_action('admin_enqueue_scripts', static function ($hook) {
    $screen = get_current_screen();
    $is_page_editor = $screen && $screen->base === 'post' && $screen->post_type === 'page';
    $is_options = strpos((string) $hook, 'tsg-content-') !== false;
    if (!$is_page_editor && !$is_options) {
        return;
    }
    wp_enqueue_media();
    wp_enqueue_editor();
    $dir = get_template_directory();
    wp_enqueue_style('tsg-content-admin', get_template_directory_uri() . '/assets/admin/content-fields.css', [],
        (string) filemtime($dir . '/assets/admin/content-fields.css'));
    wp_enqueue_script('tsg-content-admin', get_template_directory_uri() . '/assets/admin/content-fields.js',
        ['jquery', 'media-editor', 'wp-tinymce'], (string) filemtime($dir . '/assets/admin/content-fields.js'), true);
});

/** Render all sections of a scope. */
function tsg_render_fields($scope, array $stored, $base_name) {
    $schema = tsg_schema($scope);
    echo '<div class="tsg-fields">';
    foreach ($schema['sections'] as $index => $section) {
        $open = $index === 0 ? ' open' : '';
        echo '<details class="tsg-fields__section"' . $open . '>';
        echo '<summary>' . esc_html($section['title']) . '</summary>';
        if (!empty($section['description'])) {
            echo '<p class="description">' . wp_kses_post($section['description']) . '</p>';
        }
        foreach ($section['fields'] as $key => $field) {
            $value = array_key_exists($key, $stored) ? $stored[$key] : ($field['default'] ?? '');
            tsg_render_field($field, $base_name . '[' . $key . ']', $value, $base_name . '-' . $key);
        }
        echo '</details>';
    }
    echo '</div>';
}

function tsg_render_field(array $field, $name, $value, $id) {
    $type = $field['type'] ?? 'text';
    $id = sanitize_html_class(str_replace(['[', ']'], '-', $id));
    echo '<div class="tsg-field tsg-field--' . esc_attr($type) . '">';
    if ($type !== 'checkbox') {
        echo '<label class="tsg-field__label" for="' . esc_attr($id) . '">' . esc_html($field['label']) . '</label>';
    }

    switch ($type) {
        case 'textarea':
            echo '<textarea id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" rows="' . (int) ($field['rows'] ?? 3) . '">'
                . esc_textarea((string) $value) . '</textarea>';
            break;
        case 'html':
            echo '<textarea class="tsg-rich" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" rows="8">'
                . esc_textarea((string) $value) . '</textarea>';
            break;
        case 'checkbox':
            echo '<label><input type="checkbox" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="1" '
                . checked((string) $value, '1', false) . '> ' . esc_html($field['label']) . '</label>';
            break;
        case 'select':
            echo '<select id="' . esc_attr($id) . '" name="' . esc_attr($name) . '">';
            foreach ($field['options'] as $option => $label) {
                echo '<option value="' . esc_attr($option) . '" ' . selected((string) $value, (string) $option, false) . '>'
                    . esc_html($label) . '</option>';
            }
            echo '</select>';
            break;
        case 'image':
            $preview = tsg_image_url($value, 'thumbnail');
            echo '<div class="tsg-image" data-tsg-image>';
            echo '<input type="hidden" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="' . esc_attr((string) $value) . '">';
            echo '<span class="tsg-image__preview">' . ($preview ? '<img src="' . esc_url($preview) . '" alt="">' : '') . '</span>';
            echo '<button type="button" class="button" data-tsg-image-pick>Kies afbeelding</button> ';
            echo '<button type="button" class="button-link tsg-image__remove" data-tsg-image-remove>Verwijderen</button>';
            echo '</div>';
            break;
        case 'repeater':
            tsg_render_repeater($field, $name, is_array($value) ? $value : [], $id);
            break;
        case 'date':
            echo '<input type="date" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="' . esc_attr((string) $value) . '">';
            break;
        default:
            echo '<input class="widefat" type="text" id="' . esc_attr($id) . '" name="' . esc_attr($name)
                . '" value="' . esc_attr((string) $value) . '"' . ($type === 'url' ? ' placeholder="https://… of /pagina/ of #anker"' : '') . '>';
    }

    if (!empty($field['help'])) {
        echo '<p class="description">' . wp_kses_post($field['help']) . '</p>';
    }
    echo '</div>';
}

function tsg_render_repeater(array $field, $name, array $rows, $id) {
    $item_label = $field['item_label'] ?? 'Item';
    echo '<div class="tsg-repeater" data-tsg-repeater data-next-index="' . count($rows) . '">';
    echo '<ol class="tsg-repeater__rows">';
    foreach (array_values($rows) as $index => $row) {
        tsg_render_repeater_row($field, $name, is_array($row) ? $row : [], $id, (string) $index, $item_label);
    }
    echo '</ol>';
    echo '<template class="tsg-repeater__template">';
    tsg_render_repeater_row($field, $name, [], $id, '__i__', $item_label);
    echo '</template>';
    echo '<button type="button" class="button" data-tsg-add>+ ' . esc_html($item_label) . ' toevoegen</button>';
    echo '</div>';
}

function tsg_render_repeater_row(array $field, $name, array $row, $id, $index, $item_label) {
    $title_key = $field['title_field'] ?? array_key_first($field['fields']);
    $title = isset($row[$title_key]) && is_scalar($row[$title_key]) ? (string) $row[$title_key] : '';
    echo '<li class="tsg-repeater__row">';
    echo '<details' . ($index === '__i__' ? ' open' : '') . '><summary>';
    echo '<span class="tsg-repeater__title" data-title-field="' . esc_attr($title_key) . '">'
        . esc_html($title !== '' ? $title : $item_label) . '</span>';
    echo '<span class="tsg-repeater__tools">'
        . '<button type="button" class="button-link" data-tsg-up aria-label="Omhoog">↑</button>'
        . '<button type="button" class="button-link" data-tsg-down aria-label="Omlaag">↓</button>'
        . '<button type="button" class="button-link tsg-repeater__delete" data-tsg-remove>Verwijderen</button>'
        . '</span></summary><div class="tsg-repeater__fields">';
    foreach ($field['fields'] as $sub_key => $sub_field) {
        $value = array_key_exists($sub_key, $row) ? $row[$sub_key] : ($index === '__i__' ? '' : ($sub_field['default'] ?? ''));
        tsg_render_field($sub_field, $name . '[' . $index . '][' . $sub_key . ']', $value, $id . '-' . $index . '-' . $sub_key);
    }
    echo '</div></details></li>';
}
