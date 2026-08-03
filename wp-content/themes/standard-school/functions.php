<?php
declare(strict_types=1);
if (! defined('ABSPATH')) { exit; }
require_once get_template_directory() . '/inc/site-texts.php';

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
    wp_add_inline_style('standard-school', '.agenda-grid.agenda-grid-single{grid-template-columns:1fr}.standard-hide-hero .home-hero,.standard-hide-tour .tour-section,.standard-hide-news .news-showcase,.standard-hide-institution .institution-section,.standard-hide-students .student-section,.standard-hide-contact .contact-cta,.standard-hide-interests .interest-section,.standard-hide-agenda .agenda-section .agenda-grid>div:first-child,.standard-hide-gallery .agenda-section .agenda-grid>div:last-child,.standard-hide-agenda.standard-hide-gallery .agenda-section{display:none}.standard-hide-agenda .agenda-grid,.standard-hide-gallery .agenda-grid{grid-template-columns:1fr}.utility-social svg{width:14px;height:14px;fill:currentColor}.welcome-banner{position:fixed;inset:0;z-index:99999;display:grid;place-items:center;padding:24px;background:rgba(5,18,34,.72);backdrop-filter:blur(5px)}.welcome-banner-card{position:relative;width:min(1280px,96vw);height:min(760px,88vh);overflow:hidden;border:3px solid #fff;border-radius:28px;background:#071a2e;box-shadow:0 30px 90px #0008}.welcome-banner-media{display:grid;width:100%;height:100%;place-items:center}.welcome-banner-media img{width:100%;height:100%;object-fit:contain}.welcome-banner-content{position:absolute;inset:0;display:flex;flex-direction:column;justify-content:center;max-width:none;padding:clamp(2rem,6vw,6rem);padding-right:38%;background:linear-gradient(90deg,rgba(5,25,48,.92) 0%,rgba(5,25,48,.68) 38%,transparent 78%);opacity:0;visibility:hidden;transform:translateY(12px);transition:opacity .3s,transform .3s,visibility .3s}.welcome-banner-card:hover .welcome-banner-content,.welcome-banner-card:focus-within .welcome-banner-content,.welcome-banner-card.is-info-visible .welcome-banner-content{opacity:1;visibility:visible;transform:none}.welcome-banner-content .section-kicker{color:#ffd000}.welcome-banner-card.banner-image-only .welcome-banner-content{background:linear-gradient(0deg,rgba(5,25,48,.55),transparent 35%);justify-content:flex-end;padding:2rem}@media(max-width:760px){.welcome-banner-card{width:96vw;height:82vh}.welcome-banner-content{padding:2rem;background:linear-gradient(0deg,rgba(5,25,48,.94),rgba(5,25,48,.25));justify-content:flex-end}}.welcome-banner-card h2{margin:.2rem 0;font-size:clamp(2.4rem,5vw,4.5rem);line-height:1}.welcome-banner-card>button{position:absolute;right:18px;top:18px;z-index:20;width:46px;height:46px;border:0;border-radius:50%;background:#fff;color:#10253d;font-size:2rem;line-height:1;cursor:pointer;box-shadow:0 4px 16px #0005;pointer-events:auto}.banner-edit{display:inline-block;margin-top:1rem;padding:.7rem 1rem;border-radius:8px;background:#ffd000;color:#10253d;font-weight:800}.person-card img{height:340px;object-fit:contain;object-position:center top;background:#eef2f6}.entry-content .gallery .gallery-icon{height:auto;aspect-ratio:4/3}.entry-content .gallery img{object-fit:contain!important;background:#eef2f6}.tour-card video{width:100%;height:100%;object-fit:contain;background:#000}.page-quick-nav{position:fixed;right:18px;bottom:20px;z-index:900;display:flex;gap:7px;padding:8px;border:1px solid #ffffff55;border-radius:999px;background:#10253deF;box-shadow:0 8px 28px #0004}.page-quick-nav button{display:grid;place-items:center;width:42px;height:42px;border:0;border-radius:50%;background:#fff;color:#075cad;font-size:1.35rem;font-weight:900;cursor:pointer}.entry-content .gallery{display:grid!important;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:15px}.entry-content .gallery .gallery-icon{height:200px!important;border-radius:10px;overflow:hidden}.entry-content .gallery img{width:100%;height:100%;object-fit:contain!important;background:#eef2f6;cursor:pointer;transition:transform .25s}.gallery-zoomable{cursor:pointer;transition:transform .25s}.gallery-zoomable:hover{transform:scale(1.03)}.image-viewer[hidden]{display:none}.image-viewer{position:fixed;inset:0;z-index:2147483647;display:flex;justify-content:center;align-items:center;background:rgba(0,0,0,.9)}.image-viewer figure{display:flex;flex-direction:column;align-items:center;justify-content:center;width:100%;height:100%;margin:0;padding:30px}.image-viewer img{max-width:90%;max-height:80%;width:auto;height:auto;object-fit:contain}.image-viewer figcaption{padding:10px;color:#fff;text-align:center}.image-viewer button{position:absolute;z-index:2;border:0;background:transparent;color:#fff;font-size:50px;cursor:pointer;user-select:none;padding:20px}.image-viewer [data-viewer-close]{top:8px;right:15px;font-size:40px}.image-viewer [data-viewer-prev]{left:20px;top:50%;transform:translateY(-50%)}.image-viewer [data-viewer-next]{right:20px;top:50%;transform:translateY(-50%)}.viewer-open{overflow:hidden}.standard-organigrama .entry{max-width:none}.standard-organigrama .entry-content{padding:2rem;border-radius:24px;background:#f3f7fb;box-shadow:var(--shadow);text-align:center}.standard-organigrama .entry-content img{width:100%;max-height:none;object-fit:contain;background:#fff;border:1px solid #dce2e9;border-radius:14px}@media(max-width:680px){.page-quick-nav{right:8px;bottom:8px}.page-quick-nav button{width:36px;height:36px}.image-viewer{grid-template-columns:1fr;padding:14px}.image-viewer>[data-viewer-prev],.image-viewer>[data-viewer-next]{position:absolute;top:50%}.image-viewer>[data-viewer-prev]{left:8px}.image-viewer>[data-viewer-next]{right:8px}}');
    $script = get_template_directory() . '/assets/site.js';
    if (is_file($script)) {
        wp_enqueue_script('standard-school', get_template_directory_uri() . '/assets/site.js', array(), (string) filemtime($script), true);
        wp_localize_script('standard-school', 'standardSchoolMedia', array('tourImage' => standard_school_text('tour_image_url'), 'tourVideo' => standard_school_text('tour_video_url')));
    }
});

add_action('customize_register', static function (WP_Customize_Manager $customizer): void {
    $customizer->add_section('standard_home_agenda', array(
        'title' => 'Portada: agenda y galerías',
        'description' => 'Muestra, oculta y cambia los textos de estos bloques de la portada.',
        'priority' => 35,
    ));
    $controls = array(
        'standard_show_events' => array('Mostrar próximos eventos', 'checkbox', false),
        'standard_events_kicker' => array('Texto superior de eventos', 'text', 'Agenda escolar'),
        'standard_events_title' => array('Título de eventos', 'text', 'Próximos eventos'),
        'standard_galleries_kicker' => array('Texto superior de galerías', 'text', 'Vida escolar'),
        'standard_galleries_title' => array('Título de galerías', 'text', 'Galerías'),
    );
    foreach ($controls as $id => $control) {
        $is_checkbox = 'checkbox' === $control[1];
        $customizer->add_setting($id, array(
            'default' => $control[2],
            'sanitize_callback' => $is_checkbox ? 'standard_school_sanitize_checkbox' : 'sanitize_text_field',
            'transport' => 'refresh',
        ));
        $customizer->add_control($id, array('section' => 'standard_home_agenda', 'label' => $control[0], 'type' => $control[1]));
    }
});

function standard_school_sanitize_checkbox($value): bool
{
    return (bool) $value;
}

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
        $network = strtolower(remove_accents($name)); foreach (array('twitter','facebook','youtube','linkedin') as $candidate) { if (str_contains($network, $candidate)) { $url = standard_school_text($candidate . '_url', $url); break; } }
        if ($name !== '' && $url !== '') { $links[] = array('name' => $name, 'url' => $url); }
    }
    return $links;
}

function standard_school_social_icon(string $name): string
{
    $key = strtolower(remove_accents($name));
    $paths = array('twitter'=>'M18.9 2h3.7l-8.1 9.2L24 22h-7.4l-5.8-7.6L4.2 22H.5l8.6-9.8L0 2h7.6l5.2 6.9z','facebook'=>'M14 8h3V4h-3.5C10.9 4 9 5.6 9 8.6V12H6v4h3v8h4v-8h3l1-4h-4V9c0-.8.2-1 1-1z','youtube'=>'M23 6c-.3-1-1-1.7-2-2-2-.4-9-.4-9-.4s-7 0-9 .5C2 4.3 1.3 5 1 6a25 25 0 0 0 0 12c.3 1 1 1.7 2 2 2 .4 9 .4 9 .4s7 0 9-.5c1-.2 1.7-1 2-2a25 25 0 0 0 0-12zM9 16V8l7 4z','linkedin'=>'M5 8H1v14h4V8zM3 1a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zm19 13c0-4-2-6-5-6-2.5 0-3.7 1.4-4 2V8H8v14h5v-7c0-2 .3-3.5 2.5-3.5S18 13.5 18 15v7h4v-8z');
    foreach ($paths as $network => $path) if (str_contains($key, $network)) return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="'.$path.'"/></svg>';
    return '<span>'.esc_html(mb_substr($name,0,1)).'</span>';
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

add_action('init', static function (): void {
 register_post_type('banner_inicio',array('labels'=>array('name'=>'Banners de inicio','singular_name'=>'Banner de inicio','add_new_item'=>'Agregar banner de inicio','edit_item'=>'Editar banner de inicio'),'public'=>false,'show_ui'=>true,'show_in_menu'=>true,'menu_icon'=>'dashicons-format-image','supports'=>array('title','editor','thumbnail','page-attributes'),'show_in_rest'=>true));
});
add_action('wp_body_open', static function (): void {
 if(!is_front_page())return;$items=get_posts(array('post_type'=>'banner_inicio','numberposts'=>1,'post_status'=>'publish','orderby'=>'menu_order date','order'=>'DESC'));if(!$items)return;$b=$items[0];$image=(string)get_the_post_thumbnail_url($b,'full');$has_text=trim($b->post_title.' '.wp_strip_all_tags($b->post_content))!=='';?>
 <aside class="welcome-banner" data-welcome-banner role="dialog" aria-label="<?php echo esc_attr($b->post_title ?: 'Banner informativo');?>"><div class="welcome-banner-card<?php echo $has_text ? ' has-banner-text' : ' banner-image-only';?>"><button type="button" data-banner-close aria-label="Cerrar">×</button><?php if($image):?><div class="welcome-banner-media"><img src="<?php echo esc_url($image);?>" alt="<?php echo esc_attr($b->post_title);?>"></div><?php endif;?><?php if($has_text || current_user_can('edit_post',$b->ID)):?><div class="welcome-banner-content"><?php if($has_text):?><p class="section-kicker">Escuela Standard Temuco</p><?php if($b->post_title):?><h2><?php echo esc_html($b->post_title);?></h2><?php endif;?><?php echo apply_filters('the_content',$b->post_content);?><?php endif;?><?php if(current_user_can('edit_post',$b->ID)):?><a class="banner-edit" href="<?php echo esc_url(get_edit_post_link($b->ID));?>">✎ Editar banner, imagen o video</a><?php endif;?></div><?php endif;?></div></aside><?php
});
add_filter('body_class', static function (array $classes): array { if (is_page('organigrama')) $classes[] = 'standard-organigrama'; return $classes; });
