<?php

declare(strict_types=1);

namespace StandardCore\Fields;

final class InstitutionalFields
{
    public const OPTION = 'standard_institutional';

    public static function register(): void
    {
        register_setting(
            'standard_institutional',
            self::OPTION,
            array(
                'type'              => 'object',
                'default'           => array(),
                'sanitize_callback' => array(self::class, 'sanitize'),
                'show_in_rest'      => false,
            )
        );
    }

    /**
     * @param mixed $input Raw settings.
     * @return array<string, string>
     */
    public static function sanitize($input): array
    {
        if (! is_array($input) || ! current_user_can('manage_options')) {
            return array();
        }

        $allowed = array(
            'logo', 'logo_footer', 'logo_temuco', 'favico', 'frase_header', 'frase_footer',
            'direccion_header', 'direccion_footer', 'telefonos_header', 'telefonos_footer',
            'emails_header', 'emails_footer', 'direccion_daem_footer', 'telefonos_daem_footer',
            'emails_daem_footer', 'redes_sociales', 'mapa', 'menu_lateral', 'enlaces_rapidos',
            'accesos_directos', 'sitios_de_interes', 'categorias_noticias_inicio',
        );
        $clean   = array();

        foreach ($allowed as $key) {
            if (isset($input[$key]) && is_scalar($input[$key])) {
                $clean[$key] = wp_kses_post((string) $input[$key]);
            }
        }

        return $clean;
    }
}
