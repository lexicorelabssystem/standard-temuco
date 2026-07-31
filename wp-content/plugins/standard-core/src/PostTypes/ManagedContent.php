<?php

declare(strict_types=1);

namespace StandardCore\PostTypes;

/** Content sections that school staff can manage visually from the public site. */
final class ManagedContent
{
    public static function register(): void
    {
        self::registerType('comunicados', 'Comunicados', 'Comunicado', 'dashicons-megaphone', 'avisos-institucionales');
        self::registerType('zonas_seguridad', 'Zonas de seguridad', 'Zona de seguridad', 'dashicons-shield', 'protocolos-seguridad');
        self::registerType('personal', 'Equipo escolar', 'Integrante', 'dashicons-groups', 'equipo-escolar');
        self::registerType('organigrama', 'Organigrama', 'Cargo del organigrama', 'dashicons-networking', 'estructura-organizacional', true);
        self::registerType('formularios', 'Formularios', 'Formulario', 'dashicons-email-alt', 'formularios');

        register_taxonomy('cargo_personal', array('personal'), array(
            'labels' => array(
                'name' => __('Tipos de personal', 'standard-core'),
                'singular_name' => __('Tipo de personal', 'standard-core'),
            ),
            'public' => true,
            'hierarchical' => true,
            'show_admin_column' => true,
            'show_in_rest' => true,
            'rewrite' => array('slug' => 'cargo'),
        ));
    }

    public static function maybeUpgrade(): void
    {
        if ('4' === get_option('standard_content_model_version')) {
            return;
        }
        self::installDefaults();
        flush_rewrite_rules(false);
        update_option('standard_content_model_version', '4', false);
    }
    public static function installDefaults(): void
    {
        self::register();
        foreach (array('Docentes', 'Auxiliares', 'Técnicos', 'Directivos', 'Administrativos', 'Asistentes de la educación') as $term) {
            if (! term_exists($term, 'cargo_personal')) {
                wp_insert_term($term, 'cargo_personal');
            }
        }
    }

    private static function registerType(string $slug, string $plural, string $singular, string $icon, string $rewrite, bool $hierarchical = false): void
    {
        register_post_type($slug, array(
            'labels' => array(
                'name' => __($plural, 'standard-core'),
                'singular_name' => __($singular, 'standard-core'),
                'add_new' => __('Agregar nuevo', 'standard-core'),
                'add_new_item' => sprintf(__('Agregar: %s', 'standard-core'), __($singular, 'standard-core')),
                'edit_item' => sprintf(__('Editar: %s', 'standard-core'), __($singular, 'standard-core')),
                'new_item' => sprintf(__('Nuevo: %s', 'standard-core'), __($singular, 'standard-core')),
                'view_item' => sprintf(__('Ver: %s', 'standard-core'), __($singular, 'standard-core')),
                'search_items' => sprintf(__('Buscar en %s', 'standard-core'), __($plural, 'standard-core')),
            ),
            'public' => true,
            'show_in_rest' => true,
            'menu_icon' => $icon,
            'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'author', 'revisions', 'page-attributes'),
            'hierarchical' => $hierarchical,
            'has_archive' => true,
            'rewrite' => array('slug' => $rewrite),
        ));
    }
}
