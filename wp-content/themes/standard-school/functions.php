<?php
declare(strict_types=1);
if (! defined('ABSPATH')) { exit; }

add_action('after_setup_theme', static function (): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('responsive-embeds');
    add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
    register_nav_menus(array('primary' => 'Menú principal', 'footer' => 'Menú de pie'));
});

add_action('wp_enqueue_scripts', static function (): void {
    $version = (string) wp_get_theme()->get('Version');
    wp_enqueue_style('standard-school', get_stylesheet_uri(), array(), $version);
    $script = get_template_directory() . '/assets/site.js';
    if (is_file($script)) {
        wp_enqueue_script('standard-school', get_template_directory_uri() . '/assets/site.js', array(), (string) filemtime($script), true);
    }
});

function standard_school_options(): array
{
    $value = get_option('standard_institutional', array());
    return is_array($value) ? $value : array();
}

function standard_school_option(string $key, string $fallback = ''): string
{
    $options = standard_school_options();
    $aliases = array(
        'frase' => 'frase_header', 'telefono' => 'telefonos_header_0_telefono',
        'email' => 'emails_header_0_email', 'direccion' => 'direccion_footer',
    );
    $source = array_key_exists($key, $options) ? $key : ($aliases[$key] ?? $key);
    $value = $options[$source] ?? $fallback;
    return is_scalar($value) ? trim(wp_strip_all_tags((string) $value)) : $fallback;
}

function standard_school_image(string $key, string $size = 'large'): string
{
    $id = absint(standard_school_option($key));
    return $id ? (string) wp_get_attachment_image_url($id, $size) : '';
}

function standard_school_page_url(string $key, string $fallback = '#'): string
{
    $id = absint(standard_school_option($key));
    $url = $id ? get_permalink($id) : '';
    return is_string($url) && $url !== '' ? $url : $fallback;
}

function standard_school_posts(string $type, int $limit = 3): WP_Query
{
    return new WP_Query(array(
        'post_type' => $type, 'post_status' => 'publish', 'posts_per_page' => $limit,
        'ignore_sticky_posts' => true, 'no_found_rows' => true,
    ));
}

function standard_school_social_links(): array
{
    $options = standard_school_options();
    $links = array();
    $total = min(8, absint($options['redes_sociales'] ?? 0));
    for ($i = 0; $i < $total; $i++) {
        $name = is_scalar($options["redes_sociales_{$i}_nombre"] ?? null) ? (string) $options["redes_sociales_{$i}_nombre"] : '';
        $url = is_scalar($options["redes_sociales_{$i}_direccion"] ?? null) ? (string) $options["redes_sociales_{$i}_direccion"] : '';
        if ($name !== '' && $url !== '') { $links[] = array('name' => $name, 'url' => $url); }
    }
    return $links;
}

function standard_school_recovered_context(int $post_id): array
{
    $options = standard_school_options();
    foreach ($options as $key => $value) {
        if (! str_ends_with((string) $key, '_pagina') || absint($value) !== $post_id) { continue; }
        $prefix = substr((string) $key, 0, -6);
        return array(
            'title' => is_scalar($options[$prefix . 'titulo'] ?? null) ? (string) $options[$prefix . 'titulo'] : '',
            'intro' => is_scalar($options[$prefix . 'intro'] ?? null) ? (string) $options[$prefix . 'intro'] : '',
        );
    }
    $wanted = sanitize_title((string) get_the_title($post_id));
    foreach ($options as $key => $value) {
        if (! str_ends_with((string) $key, '_titulo') || ! is_scalar($value) || sanitize_title((string) $value) !== $wanted) { continue; }
        $prefix = substr((string) $key, 0, -6);
        return array('title' => (string) $value, 'intro' => is_scalar($options[$prefix . 'intro'] ?? null) ? (string) $options[$prefix . 'intro'] : '');
    }
    return array('title' => '', 'intro' => '');
}

function standard_school_menu_children(int $post_id): array
{
    $locations = get_nav_menu_locations();
    $menu_id = absint($locations['primary'] ?? 0);
    $items = $menu_id ? wp_get_nav_menu_items($menu_id) : array();
    if (! is_array($items)) { return array(); }
    $parent_item = 0;
    foreach ($items as $item) {
        if ('post_type' === $item->type && absint($item->object_id) === $post_id) { $parent_item = $item->ID; break; }
    }
    if (! $parent_item) { return array(); }
    $children = array();
    foreach ($items as $item) {
        if (absint($item->menu_item_parent) === $parent_item) { $children[] = array('title' => $item->title, 'url' => $item->url); }
    }
    return $children;
}