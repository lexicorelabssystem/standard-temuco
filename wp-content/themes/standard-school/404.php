<?php

declare(strict_types=1);

get_header();
?>
<section>
    <h1><?php esc_html_e('Página no encontrada', 'standard-school'); ?></h1>
    <p><?php esc_html_e('El contenido solicitado no está disponible.', 'standard-school'); ?></p>
    <?php get_search_form(); ?>
</section>
<?php
get_footer();
