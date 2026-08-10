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
        $existing = get_option(self::OPTION, array());
        if (! is_array($existing)) $existing = array();
        if (! is_array($input) || ! current_user_can('manage_options')) {
            return $existing;
        }

        $allowed = array(
            'logo', 'logo_footer', 'logo_temuco', 'favico', 'frase_header', 'frase_footer',
            'direccion_header', 'direccion_footer', 'telefonos_header', 'telefonos_footer',
            'emails_header', 'emails_footer', 'direccion_daem_footer', 'telefonos_daem_footer',
            'emails_daem_footer', 'telefonos_contacto', 'emails_contacto', 'redes_sociales', 'mapa', 'menu_lateral', 'enlaces_rapidos',
            'accesos_directos', 'sitios_de_interes', 'categorias_noticias_inicio',
        );
        $clean   = $existing;

        foreach ($input as $key => $value) {
            if (! is_string($key) || ! is_scalar($value)) continue;
            foreach ($allowed as $root) {
                if ($key === $root || str_starts_with($key, $root . '_')) {
                    $clean[$key] = wp_kses_post((string) $value);
                    break;
                }
            }
        }

        return $clean;
    }
}
