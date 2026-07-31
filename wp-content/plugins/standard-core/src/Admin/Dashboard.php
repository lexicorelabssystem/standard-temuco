<?php

declare(strict_types=1);

namespace StandardCore\Admin;

final class Dashboard
{
    public static function register(): void
    {
        if (! current_user_can('manage_options')) {
            return;
        }

        wp_add_dashboard_widget(
            'standard_security_status',
            __('Estado de migración segura', 'standard-core'),
            array(self::class, 'render')
        );
    }

    public static function render(): void
    {
        echo '<p>' . esc_html__('La importación solo está disponible mediante WP-CLI y requiere aprobación del dry-run.', 'standard-core') . '</p>';
        echo '<p><strong>' . esc_html__('No cargue SQL ni código del sitio legado.', 'standard-core') . '</strong></p>';
    }
}
