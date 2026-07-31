<?php

declare(strict_types=1);

namespace StandardCore\Fields;

final class PageFields
{
    public static function register(): void
    {
        foreach (array('documentos', 'bajada_imagen', 'equipo', 'titulo_objetivos', 'objetivos', 'persona', 'bloques') as $key) {
            register_post_meta(
                'page',
                $key,
                array(
                    'type'              => 'string',
                    'single'            => true,
                    'show_in_rest'      => true,
                    'sanitize_callback' => 'wp_kses_post',
                    'auth_callback'     => static fn (): bool => current_user_can('edit_pages'),
                )
            );
        }
    }
}
