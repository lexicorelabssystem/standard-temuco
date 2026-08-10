<?php

declare(strict_types=1);

namespace StandardCore\Admin;

/** Visual front-end content manager for authenticated WordPress editors. */
final class FrontendEditor
{
    public static function register(): void
    {
        add_action('wp_enqueue_scripts', array(self::class, 'enqueue'));
        add_action('wp_body_open', array(self::class, 'renderToolbar'));
        add_action('wp_ajax_standard_frontend_thumbnail', array(self::class, 'updateThumbnail'));
        add_action('wp_ajax_standard_frontend_trash', array(self::class, 'trashPost'));
        add_action('wp_ajax_standard_frontend_hide_card', array(self::class, 'hideCard'));
        add_action('wp_ajax_standard_frontend_add_home_card', array(self::class, 'addHomeCard'));
        add_action('wp_ajax_standard_frontend_remove_home_card', array(self::class, 'removeHomeCard'));
        add_filter('login_redirect', array(self::class, 'redirectAfterLogin'), 20, 3);
    }

    public static function redirectAfterLogin(string $redirect_to, string $requested, $user): string
    {
        if ($user instanceof \WP_User && user_can($user, 'edit_posts')) {
            return add_query_arg('modo_edicion', '1', home_url('/'));
        }
        return $redirect_to;
    }

    public static function enqueue(): void
    {
        if (! self::canManageContent()) return;
        wp_enqueue_media();
        wp_enqueue_style('standard-frontend-editor', plugins_url('assets/frontend-editor.css', STANDARD_CORE_FILE), array(), STANDARD_CORE_VERSION);
        wp_enqueue_style('standard-frontend-editor-home-cards', plugins_url('assets/frontend-editor-home-cards.css', STANDARD_CORE_FILE), array('standard-frontend-editor'), STANDARD_CORE_VERSION);
        wp_enqueue_script('standard-frontend-editor', plugins_url('assets/frontend-editor.js', STANDARD_CORE_FILE), array('jquery'), STANDARD_CORE_VERSION, true);
        wp_localize_script('standard-frontend-editor', 'standardFrontendEditor', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'editUrl' => admin_url('post.php?action=edit&post='),
            'newUrl' => admin_url('post-new.php?post_type='),
            'newSlideUrl' => admin_url('post-new.php?post_type=slide'),
            'manageSlidesUrl' => admin_url('edit.php?post_type=slide'),
            'nonce' => wp_create_nonce('standard_frontend_manage'),
            'typeLabels' => self::typeLabels(),
            'labels' => array(
                'edit' => __('Editar contenido', 'standard-core'),
                'add' => __('Agregar otro', 'standard-core'),
                'editImage' => __('Editar imagen', 'standard-core'),
                'addSlide' => __('Agregar imagen al slider', 'standard-core'),
                'manageSlides' => __('Administrar imágenes', 'standard-core'),
                'delete' => __('Eliminar', 'standard-core'),
                'hideCard' => __('Quitar recuadro', 'standard-core'),
                'addCard' => __('Agregar tarjeta', 'standard-core'),
                'confirmDelete' => __('¿Enviar este contenido a la papelera?', 'standard-core'),
                'confirmHideCard' => __('¿Quitar este recuadro de la portada? La página vinculada no se eliminará.', 'standard-core'),
                'selectImage' => __('Seleccionar imagen', 'standard-core'),
                'useImage' => __('Usar esta imagen', 'standard-core'),
                'saving' => __('Guardando…', 'standard-core'),
                'error' => __('No se pudo completar la acción. Recarga la página e inténtalo nuevamente.', 'standard-core'),
            ),
        ));
    }

    public static function renderToolbar(): void
    {
        if (! self::canManageContent()) return;
        $current_id = (int) get_queried_object_id();
        ?>
        <aside class="standard-editor-bar" aria-label="<?php esc_attr_e('Administrar contenido', 'standard-core'); ?>">
            <div class="standard-editor-bar__main">
                <strong class="standard-editor-bar__title"><span aria-hidden="true">✎</span> <?php esc_html_e('Modo edición visual', 'standard-core'); ?></strong>
                <?php if ($current_id > 0 && current_user_can('edit_post', $current_id)) : ?>
                    <a class="standard-editor-button" href="<?php echo esc_url(get_edit_post_link($current_id, '')); ?>"><?php esc_html_e('Editar esta página', 'standard-core'); ?></a>
                <?php endif; ?>
                <button class="standard-editor-add" type="button" aria-expanded="false" aria-controls="standard-add-panel"><span aria-hidden="true">＋</span> <?php esc_html_e('Agregar nuevo…', 'standard-core'); ?></button>
                <a class="standard-editor-button standard-editor-button--quiet" href="<?php echo esc_url(admin_url()); ?>"><?php esc_html_e('Panel WordPress', 'standard-core'); ?></a>
            </div>
            <section id="standard-add-panel" class="standard-add-panel" hidden>
                <div class="standard-add-panel__header">
                    <div><span class="standard-add-panel__plus" aria-hidden="true">＋</span><h2><?php esc_html_e('¿Qué deseas agregar?', 'standard-core'); ?></h2><p><?php esc_html_e('Elige una sección. Se abrirá directamente el formulario correspondiente de WordPress.', 'standard-core'); ?></p></div>
                    <button class="standard-add-panel__close" type="button" aria-label="<?php esc_attr_e('Cerrar', 'standard-core'); ?>">×</button>
                </div>
                <div class="standard-add-grid">
                    <?php foreach (self::contentGroups() as $group) : ?>
                        <div class="standard-add-group">
                            <h3><?php echo esc_html($group['title']); ?></h3>
                            <div class="standard-add-group__items">
                                <?php foreach ($group['items'] as $item) self::renderAddCard($item[0], $item[1], $item[2]); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </aside>
        <?php
    }

    public static function updateThumbnail(): void
    {
        $post_id = self::verifyRequest('edit_post');
        $attachment_id = absint($_POST['attachment_id'] ?? 0);
        if (! wp_attachment_is_image($attachment_id)) wp_send_json_error(array('message' => __('El archivo seleccionado no es una imagen.', 'standard-core')), 422);
        set_post_thumbnail($post_id, $attachment_id);
        wp_send_json_success(array('url' => (string) wp_get_attachment_image_url($attachment_id, 'large')));
    }

    public static function trashPost(): void
    {
        $post_id = self::verifyRequest('delete_post');
        if (! wp_trash_post($post_id)) wp_send_json_error(array('message' => __('No se pudo enviar el contenido a la papelera.', 'standard-core')), 500);
        wp_send_json_success();
    }

    public static function hideCard(): void
    {
        check_ajax_referer('standard_frontend_manage', 'nonce');
        if (! current_user_can('edit_theme_options')) wp_send_json_error(array('message' => __('No tienes permisos para modificar la portada.', 'standard-core')), 403);
        $prefix = sanitize_key((string) ($_POST['option_prefix'] ?? ''));
        if (! preg_match('/^accesos_directos_1_paginas_[0-3]_$/', $prefix)) wp_send_json_error(array('message' => __('El recuadro indicado no es válido.', 'standard-core')), 422);
        $hidden = get_option('standard_hidden_home_cards', array());
        if (! is_array($hidden)) $hidden = array();
        if (! in_array($prefix, $hidden, true)) $hidden[] = $prefix;
        update_option('standard_hidden_home_cards', array_values($hidden), false);
        wp_send_json_success();
    }

    public static function addHomeCard(): void
    {
        check_ajax_referer('standard_frontend_manage', 'nonce');
        if (! current_user_can('edit_pages')) wp_send_json_error(array('message' => __('No tienes permisos para crear páginas.', 'standard-core')), 403);
        $section = self::homeCardSection();
        $post_id = wp_insert_post(array('post_type' => 'page', 'post_status' => 'draft', 'post_title' => __('Nueva tarjeta', 'standard-core'), 'post_author' => get_current_user_id()), true);
        if (is_wp_error($post_id)) wp_send_json_error(array('message' => $post_id->get_error_message()), 500);
        $cards = get_option('standard_home_extra_cards', array());
        if (! is_array($cards)) $cards = array();
        $cards[$section] = isset($cards[$section]) && is_array($cards[$section]) ? array_map('absint', $cards[$section]) : array();
        $cards[$section][] = (int) $post_id;
        update_option('standard_home_extra_cards', $cards, false);
        wp_send_json_success(array('editUrl' => get_edit_post_link($post_id, '')));
    }

    public static function removeHomeCard(): void
    {
        check_ajax_referer('standard_frontend_manage', 'nonce');
        if (! current_user_can('edit_theme_options')) wp_send_json_error(array('message' => __('No tienes permisos para modificar la portada.', 'standard-core')), 403);
        $section = self::homeCardSection();
        $post_id = absint($_POST['post_id'] ?? 0);
        $cards = get_option('standard_home_extra_cards', array());
        if (! is_array($cards) || empty($cards[$section]) || ! is_array($cards[$section])) wp_send_json_error(array('message' => __('La tarjeta indicada no es válida.', 'standard-core')), 422);
        $cards[$section] = array_values(array_filter(array_map('absint', $cards[$section]), static fn (int $id): bool => $id !== $post_id));
        update_option('standard_home_extra_cards', $cards, false);
        wp_send_json_success();
    }

    private static function homeCardSection(): string
    {
        $section = sanitize_key((string) ($_POST['section'] ?? ''));
        if (! in_array($section, array('features', 'students'), true)) wp_send_json_error(array('message' => __('La sección indicada no es válida.', 'standard-core')), 422);
        return $section;
    }
    private static function contentGroups(): array
    {
        return array(
            array('title' => __('Actualidad', 'standard-core'), 'items' => array(
                array('post', __('Noticia', 'standard-core'), '📰'), array('eventos', __('Actividad / evento', 'standard-core'), '📅'), array('comunicados', __('Comunicado', 'standard-core'), '📣'),
            )),
            array('title' => __('Comunidad educativa', 'standard-core'), 'items' => array(
                array('personal', __('Trabajador / integrante', 'standard-core'), '👤'), array('personal', __('Docente', 'standard-core'), '🎓'), array('personal', __('Auxiliar', 'standard-core'), '🧰'), array('personal', __('Técnico', 'standard-core'), '🛠'), array('organigrama', __('Cargo del organigrama', 'standard-core'), '▦'),
            )),
            array('title' => __('Información institucional', 'standard-core'), 'items' => array(
                array('page', __('Página o sección', 'standard-core'), '▤'), array('zonas_seguridad', __('Zona de seguridad', 'standard-core'), '🛡'), array('galerias', __('Galería / video', 'standard-core'), '▶'), array('slide', __('Imagen del carrusel', 'standard-core'), '▧'),
            )),
        );
    }

    private static function typeLabels(): array
    {
        return array('post' => __('noticia', 'standard-core'), 'page' => __('página', 'standard-core'), 'eventos' => __('actividad', 'standard-core'), 'comunicados' => __('comunicado', 'standard-core'), 'personal' => __('integrante', 'standard-core'), 'organigrama' => __('cargo', 'standard-core'), 'zonas_seguridad' => __('zona de seguridad', 'standard-core'), 'galerias' => __('galería', 'standard-core'), 'slide' => __('imagen del carrusel', 'standard-core'));
    }

    private static function renderAddCard(string $post_type, string $label, string $icon): void
    {
        $object = get_post_type_object($post_type);
        if (! $object || ! current_user_can($object->cap->create_posts)) return;
        ?>
        <a class="standard-add-card" href="<?php echo esc_url(admin_url('post-new.php?post_type=' . $post_type)); ?>"><span class="standard-add-card__icon" aria-hidden="true"><?php echo esc_html($icon); ?></span><span><?php echo esc_html($label); ?></span><small><?php esc_html_e('Agregar nuevo', 'standard-core'); ?></small></a>
        <?php
    }

    private static function canManageContent(): bool
    {
        return is_user_logged_in() && current_user_can('edit_posts');
    }

    private static function verifyRequest(string $capability): int
    {
        check_ajax_referer('standard_frontend_manage', 'nonce');
        $post_id = absint($_POST['post_id'] ?? 0);
        if ($post_id < 1 || ! current_user_can($capability, $post_id)) wp_send_json_error(array('message' => __('No tienes permisos para realizar esta acción.', 'standard-core')), 403);
        return $post_id;
    }
}
