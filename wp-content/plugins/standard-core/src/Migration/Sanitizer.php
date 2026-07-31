<?php

declare(strict_types=1);

namespace StandardCore\Migration;

use RuntimeException;

final class Sanitizer
{
    private const POST_TYPES = array('post', 'page', 'eventos', 'galerias', 'slide', 'attachment');
    private const STATUSES   = array('publish', 'draft', 'pending', 'private', 'inherit');
    private const SHORTCODES = array(
        'contact-form-7', 'gallery', 'caption', 'audio', 'video', 'boton_volver',
        'view_slider', 'proximos_eventos', 'galerias_destacadas_1', 'noticias_destacadas_1',
        'noticias_destacadas_2', 'contacto', 'redes_sociales', 'telefonos', 'emails',
        'direccion', 'sitios_interes', 'mapa_contacto', 'menu_footer',
    );

    public function postType(string $value): string
    {
        if (! in_array($value, self::POST_TYPES, true)) {
            throw new RuntimeException('Post type no permitido: ' . $value);
        }
        return $value;
    }

    public function status(string $value): string
    {
        if (! in_array($value, self::STATUSES, true)) {
            throw new RuntimeException('Estado no permitido: ' . $value);
        }
        return $value;
    }

    public function content(string $value): string
    {
        if (preg_match('/<\?(?:php|=)|<script\b|<iframe\b|javascript\s*:|php:\/\/input/i', $value)) {
            throw new RuntimeException('Contenido activo detectado durante la importación.');
        }

        if (preg_match_all('/\[(?!\/)([A-Za-z][A-Za-z0-9_-]*)(?:\s|\]|\/)/', $value, $matches)) {
            foreach (array_unique($matches[1]) as $shortcode) {
                if (! in_array(strtolower($shortcode), self::SHORTCODES, true)) {
                    throw new RuntimeException('Shortcode no permitido: ' . $shortcode);
                }
            }
        }

        return wp_kses_post($value);
    }
}
