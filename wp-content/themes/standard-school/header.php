<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width,initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?><a class="skip-link" href="#contenido">Saltar al contenido</a>
<header class="site-header">
<div class="utility-bar"><div class="wrap utility-inner">
<div class="utility-social"><?php foreach (standard_school_social_links() as $social) : ?><a href="<?php echo esc_url($social['url']); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr($social['name']); ?>"><?php echo standard_school_social_icon($social['name']); ?></a><?php endforeach; ?></div>
<div class="utility-links">
<a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', standard_school_option('telefono', '+56 45 2 210153'))); ?>"><span>☎</span><small>Contáctanos<strong><?php echo esc_html(standard_school_option('telefono', '+56 45 2 210153')); ?></strong></small></a>
<a href="mailto:<?php echo esc_attr(standard_school_option('email', 'standard@temuco.cl')); ?>"><span>✉</span><small>Correo institucional<strong><?php echo esc_html(standard_school_option('email', 'standard@temuco.cl')); ?></strong></small></a>
<a href="<?php echo esc_url(home_url('/planta-2/')); ?>"><span>♟</span><small>Comunidad<strong>Equipo escolar</strong></small></a>
<a href="<?php echo esc_url(get_post_type_archive_link('eventos')); ?>"><span>▣</span><small>Calendario<strong>Actividades</strong></small></a>
<a href="<?php echo esc_url(wp_login_url()); ?>"><span>↪</span><small>Acceso interno<strong>Administración</strong></small></a>
</div></div></div>
<div class="main-nav"><div class="wrap nav-row"><a class="brand" href="<?php echo esc_url(home_url('/')); ?>"><?php $logo = standard_school_image('logo', 'medium'); if ($logo) : ?><img src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>"><?php else : ?><span class="brand-mark">ST</span><?php endif; ?><span><small>Escuela Básica</small><strong>Standard Temuco</strong></span></a>
<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-menu"><span></span><span></span><span></span><b>Menú</b></button>
<nav class="primary-nav" aria-label="Navegación principal"><?php wp_nav_menu(array('theme_location' => 'primary', 'container' => false, 'menu_id' => 'primary-menu', 'fallback_cb' => 'wp_page_menu')); ?></nav></div></div>
</header><main id="contenido">