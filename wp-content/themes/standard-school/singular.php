<?php
get_header();
?>
<section class="site-main wrap">
<nav class="page-quick-nav" aria-label="Navegación rápida"><button type="button" data-page-back title="Atrás">&larr;</button><button type="button" data-page-forward title="Adelante">&rarr;</button><button type="button" data-page-top title="Subir">&uarr;</button><button type="button" data-page-bottom title="Bajar">&darr;</button></nav>
<?php while (have_posts()) : the_post();
    $postId = get_the_ID();
    $raw = (string) get_post_field('post_content', $postId);
    $people = absint(get_post_meta($postId, 'persona', true));
    $plainText = trim(wp_strip_all_tags(strip_shortcodes($raw)));
    $hasDisplayContent = $plainText !== '' || str_contains($raw, '[gallery') || str_contains($raw, '<img');
    $context = standard_school_recovered_context($postId);
    $object = get_post_type_object(get_post_type());
    $menuChildren = standard_school_menu_children($postId);
?>
<article id="post-<?php the_ID(); ?>" <?php post_class('entry entry-wide'); ?>>
<header><?php if ('page' !== get_post_type()) : ?><p class="eyebrow"><?php echo esc_html($object ? $object->labels->singular_name : 'Escuela Standard'); ?></p><?php endif; ?><h1><?php the_title(); ?></h1><?php if ('post' === get_post_type()) : ?><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time><?php endif; ?></header>
<?php if (has_post_thumbnail()) : ?><div class="entry-media"><?php the_post_thumbnail('large'); ?></div><?php endif; ?>
<div class="entry-content">
<?php if ($hasDisplayContent) : ?>
    <?php the_content(); ?>
<?php elseif ($people < 1 && $context['intro'] !== '') : ?>
    <section class="recovered-summary"><h2><?php echo esc_html($context['title'] ?: get_the_title()); ?></h2><p><?php echo nl2br(esc_html($context['intro'])); ?></p></section>
<?php elseif ($people < 1) : ?>
    <div class="recovery-note"><span aria-hidden="true">▤</span><div><strong>Información editorial pendiente</strong><p>La página existía en el sitio anterior, pero el archivo validado no contenía texto editorial adicional. Su título y ubicación fueron conservados para incorporar la información oficial posteriormente.</p></div></div>
<?php endif; ?>
</div>
<?php if ($menuChildren) : ?><section class="related-pages"><h2>Secciones disponibles</h2><div><?php foreach ($menuChildren as $child) : ?><a href="<?php echo esc_url($child['url']); ?>"><?php echo esc_html($child['title']); ?><span>›</span></a><?php endforeach; ?></div></section><?php endif; ?>
<?php if ($people > 0) : ?>
<section class="people-section"><div class="section-heading"><div><p class="eyebrow">Comunidad educativa</p><h2>Equipo de la Escuela Standard</h2></div><p><?php echo esc_html((string) $people); ?> integrantes recuperados</p></div><div class="people-grid">
<?php for ($i = 0; $i < $people; $i++) :
    $name = (string) get_post_meta($postId, "persona_{$i}_nombre", true);
    $role = (string) get_post_meta($postId, "persona_{$i}_cargo", true);
    $photo = absint(get_post_meta($postId, "persona_{$i}_foto", true));
    if ($name === '' && $role === '') { continue; }
?>
<article class="person-card"><?php if ($photo && get_post_type($photo) === 'attachment') : echo wp_get_attachment_image($photo, 'medium', false, array('alt' => $name, 'loading' => 'lazy')); else : ?><span class="person-placeholder" aria-label="Imagen pendiente">◎</span><?php endif; ?><div><h3><?php echo esc_html($name ?: 'Nombre pendiente'); ?></h3><p><?php echo esc_html($role); ?></p></div></article>
<?php endfor; ?>
</div></section>
<?php endif; ?>
</article>
<?php endwhile; ?>
</section>
<?php get_footer(); ?>