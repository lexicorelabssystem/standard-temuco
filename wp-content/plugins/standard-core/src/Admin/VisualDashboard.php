<?php

declare(strict_types=1);

namespace StandardCore\Admin;

/** Visual, card-based content hub inside wp-admin. */
final class VisualDashboard
{
    private const PAGE = 'standard-visual-editor';

    public static function register(): void
    {
        add_action('admin_menu', array(self::class, 'registerMenu'), 5);
        add_action('admin_enqueue_scripts', array(self::class, 'enqueue'));
        add_action('admin_init', array(self::class, 'redirectClassicDashboard'));

    }

    public static function redirectClassicDashboard(): void
    {
        global $pagenow;
        if ('index.php' !== $pagenow || ! current_user_can('edit_posts') || wp_doing_ajax()) return;
        wp_safe_redirect(admin_url('admin.php?page=' . self::PAGE));
        exit;
    }
    public static function registerMenu(): void
    {
        add_menu_page(
            __('Editor visual', 'standard-core'),
            __('Editor visual', 'standard-core'),
            'edit_posts',
            self::PAGE,
            array(self::class, 'render'),
            'dashicons-welcome-view-site',
            2
        );
    }

    public static function enqueue(string $hook): void
    {
        if ('toplevel_page_' . self::PAGE !== $hook) return;
        wp_enqueue_style('standard-visual-dashboard', plugins_url('assets/visual-dashboard.css', STANDARD_CORE_FILE), array(), STANDARD_CORE_VERSION);
    }

    public static function render(): void
    {
        if (! current_user_can('edit_posts')) wp_die(esc_html__('No tienes permisos para acceder.', 'standard-core'));
        ?>
        <div class="wrap standard-visual-admin">
            <header class="standard-visual-hero">
                <div>
                    <p class="standard-visual-eyebrow"><?php esc_html_e('ESCUELA STANDARD TEMUCO', 'standard-core'); ?></p>
                    <h1><?php esc_html_e('Editor visual del sitio', 'standard-core'); ?></h1>
                    <p><?php esc_html_e('Aquí puedes ver qué estás editando. Selecciona una tarjeta o agrega un nuevo contenido.', 'standard-core'); ?></p>
                </div>
                <a class="standard-view-site" href="<?php echo esc_url(add_query_arg('modo_edicion', '1', home_url('/'))); ?>" target="_blank" rel="noopener"><?php esc_html_e('Ver portada en modo edición ↗', 'standard-core'); ?></a>
            </header>
            <?php self::renderQuickMenu(); ?>
        </div>
        <?php
    }

    private static function renderQuickMenu(): void
    {
        $groups = array(
            'Noticias' => array(array('post','Ver noticias','dashicons-list-view',false),array('post','Nueva noticia','dashicons-media-document',true)),
            'Paginas' => array(array('page','Ver paginas','dashicons-list-view',false),array('page','Nueva pagina','dashicons-media-document',true)),
            'Sliders' => array(array('slide','Ver sliders','dashicons-images-alt2',false),array('slide','Nuevo slider','dashicons-format-image',true)),
            'Eventos' => array(array('eventos','Ver eventos','dashicons-calendar-alt',false),array('eventos','Nuevo evento','dashicons-calendar',true)),
            'Galerias' => array(array('galerias','Ver galerias','dashicons-format-gallery',false),array('galerias','Nueva galeria','dashicons-format-image',true)),
            'Formularios' => array(array('formularios','Ver formularios','dashicons-email-alt',false),array('formularios','Nuevo formulario','dashicons-welcome-write-blog',true)),
            'Multimedia' => array(array('media','Biblioteca','dashicons-portfolio',false),array('media','Nuevo archivo','dashicons-media-default',true)),
            'Usuarios' => array(array('users','Ver usuarios','dashicons-groups',false),array('users','Nuevo usuario','dashicons-admin-users',true)),
            'Opciones' => array(array('menu','Menu','dashicons-menu',false),array('settings','Datos institucionales','dashicons-admin-settings',false)),
        );
        echo '<div class="standard-quick-grid">';
        foreach ($groups as $title => $items) {
            echo '<section class="standard-quick-group"><h2>'.esc_html($title).'</h2><div>';
            foreach ($items as $item) {
                [$type,$label,$icon,$create]=$item;
                if ('media'===$type) {$cap='upload_files';$url=admin_url($create?'media-new.php':'upload.php');}
                elseif ('users'===$type) {$cap=$create?'create_users':'list_users';$url=admin_url($create?'user-new.php':'users.php');}
                elseif ('menu'===$type) {$cap='edit_theme_options';$url=admin_url('nav-menus.php');}
                elseif ('settings'===$type) {$cap='manage_standard_settings';$url=admin_url('options-general.php?page=standard-institutional');}
                else {$obj=get_post_type_object($type);if(!$obj)continue;$cap=$create?$obj->cap->create_posts:$obj->cap->edit_posts;$url=admin_url($create?'post-new.php?post_type='.$type:'edit.php?post_type='.$type);}
                if (!current_user_can($cap)) continue;
                echo '<a href="'.esc_url($url).'"><span class="dashicons '.esc_attr($icon).'" aria-hidden="true"></span><strong>'.esc_html($label).'</strong></a>';
            }
            echo '</div></section>';
        }
        echo '</div>';
    }
    private static function sections(): array
    {
        return array(
            array('type' => 'slide', 'title' => __('Slider de portada', 'standard-core'), 'singular' => __('imagen al slider', 'standard-core'), 'icon' => '▧', 'description' => __('Imágenes principales que rotan en la portada.', 'standard-core')),
            array('type' => 'post', 'title' => __('Noticias', 'standard-core'), 'singular' => __('noticia', 'standard-core'), 'icon' => '📰', 'description' => __('Publicaciones y novedades de la comunidad escolar.', 'standard-core')),
            array('type' => 'eventos', 'title' => __('Actividades y eventos', 'standard-core'), 'singular' => __('actividad', 'standard-core'), 'icon' => '📅', 'description' => __('Calendario, talleres y actividades del establecimiento.', 'standard-core')),
            array('type' => 'comunicados', 'title' => __('Comunicados', 'standard-core'), 'singular' => __('comunicado', 'standard-core'), 'icon' => '📣', 'description' => __('Información oficial para la comunidad escolar.', 'standard-core')),
            array('type' => 'personal', 'title' => __('Equipo escolar', 'standard-core'), 'singular' => __('integrante', 'standard-core'), 'icon' => '👤', 'description' => __('Docentes, auxiliares, técnicos, directivos y funcionarios.', 'standard-core')),
            array('type' => 'organigrama', 'title' => __('Organigrama', 'standard-core'), 'singular' => __('cargo', 'standard-core'), 'icon' => '▦', 'description' => __('Cargos y estructura organizacional del colegio.', 'standard-core')),
            array('type' => 'zonas_seguridad', 'title' => __('Zonas de seguridad', 'standard-core'), 'singular' => __('zona de seguridad', 'standard-core'), 'icon' => '🛡', 'description' => __('Protocolos, sectores seguros y documentación preventiva.', 'standard-core')),
            array('type' => 'galerias', 'title' => __('Galerías y videos', 'standard-core'), 'singular' => __('galería o video', 'standard-core'), 'icon' => '▶', 'description' => __('Álbumes, fotografías y material audiovisual.', 'standard-core')),
            array('type' => 'page', 'title' => __('Páginas y secciones', 'standard-core'), 'singular' => __('página', 'standard-core'), 'icon' => '▤', 'description' => __('Directora, útiles escolares, establecimiento, contacto y otras secciones.', 'standard-core')),
        );
    }

    private static function renderSection(array $section): void
    {
        $object = get_post_type_object($section['type']);
        if (! $object || ! current_user_can($object->cap->edit_posts)) return;
        $items = get_posts(array('post_type' => $section['type'], 'post_status' => array('publish', 'draft', 'pending', 'private'), 'posts_per_page' => 8, 'orderby' => array('menu_order' => 'ASC', 'date' => 'DESC')));
        ?>
        <section id="modulo-<?php echo esc_attr($section['type']); ?>" class="standard-module">
            <header class="standard-module__header">
                <div><span class="standard-module__icon" aria-hidden="true"><?php echo esc_html($section['icon']); ?></span><div><h2><?php echo esc_html($section['title']); ?></h2><p><?php echo esc_html($section['description']); ?></p></div></div>
                <a href="<?php echo esc_url(admin_url('edit.php?post_type=' . $section['type'])); ?>"><?php esc_html_e('Ver y ordenar todo', 'standard-core'); ?> →</a>
            </header>
            <div class="standard-content-grid">
                <?php foreach ($items as $item) self::renderCard($item, $section); ?>
                <?php self::renderAddCard($section); ?>
            </div>
        </section>
        <?php
    }

    private static function renderCard(\WP_Post $item, array $section): void
    {
        $thumbnail = get_the_post_thumbnail_url($item, 'medium_large');
        $edit = get_edit_post_link($item->ID, '');
        $delete = get_delete_post_link($item->ID, '', true);
        ?>
        <article class="standard-content-card">
            <div class="standard-content-card__media<?php echo $thumbnail ? '' : ' is-placeholder'; ?>"<?php if ($thumbnail) : ?> style="background-image:url('<?php echo esc_url($thumbnail); ?>')"<?php endif; ?>>
                <?php if (! $thumbnail) : ?><span><?php echo esc_html(mb_strtoupper(mb_substr(get_the_title($item) ?: $section['title'], 0, 1))); ?></span><?php endif; ?>
                <?php if ($edit) : ?><a class="standard-edit-image" href="<?php echo esc_url($edit); ?>"><?php echo $thumbnail ? esc_html__('Editar imagen', 'standard-core') : esc_html__('Agregar imagen', 'standard-core'); ?></a><?php endif; ?>
            </div>
            <div class="standard-content-card__body">
                <small><?php echo esc_html($section['title']); ?> · <?php echo esc_html(get_post_status_object($item->post_status)->label ?? $item->post_status); ?></small>
                <h3><?php echo esc_html(get_the_title($item) ?: __('Sin título', 'standard-core')); ?></h3>
                <p><?php echo esc_html(wp_trim_words($item->post_excerpt ?: wp_strip_all_tags($item->post_content), 16)); ?></p>
                <div class="standard-content-card__actions">
                    <?php if ('publish' === $item->post_status && get_permalink($item)) : ?><a href="<?php echo esc_url(get_permalink($item)); ?>" target="_blank" rel="noopener"><?php esc_html_e('Ver', 'standard-core'); ?></a><?php endif; ?>
                    <?php if ($edit) : ?><a class="is-edit" href="<?php echo esc_url($edit); ?>"><?php esc_html_e('Editar', 'standard-core'); ?></a><?php endif; ?>
                    <?php if ($delete) : ?><a class="is-delete" href="<?php echo esc_url($delete); ?>" onclick="return confirm('<?php echo esc_js(__('¿Enviar este contenido a la papelera?', 'standard-core')); ?>')"><?php esc_html_e('Eliminar', 'standard-core'); ?></a><?php endif; ?>
                </div>
            </div>
        </article>
        <?php
    }

    private static function renderAddCard(array $section): void
    {
        $object = get_post_type_object($section['type']);
        if (! $object || ! current_user_can($object->cap->create_posts)) return;
        ?>
        <a class="standard-add-content" href="<?php echo esc_url(admin_url('post-new.php?post_type=' . $section['type'])); ?>">
            <span class="standard-add-content__plus" aria-hidden="true">＋</span>
            <strong><?php esc_html_e('MÁS', 'standard-core'); ?></strong>
            <span><?php echo esc_html(sprintf(__('Agregar %s', 'standard-core'), $section['singular'])); ?></span>
        </a>
        <?php
    }
}
