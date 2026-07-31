<?php

declare(strict_types=1);

namespace StandardCore\Fields;

final class GalleryFields
{
    public static function register(): void
    {
        foreach (array('tipo', 'tipo_de_galeria_de_imagenes', 'album_facebook') as $key) {
            register_post_meta(
                'galerias',
                $key,
                array(
                    'type'              => 'string',
                    'single'            => true,
                    'show_in_rest'      => true,
                    'sanitize_callback' => 'sanitize_text_field',
                    'auth_callback'     => static fn (): bool => current_user_can('edit_posts'),
                )
            );
        }

        foreach (array('imagenes', 'videos') as $key) {
            register_post_meta(
                'galerias',
                $key,
                array(
                    'type'          => 'array',
                    'single'        => true,
                    'show_in_rest'  => array(
                        'schema' => array(
                            'type'  => 'array',
                            'items' => array('type' => 'integer'),
                        ),
                    ),
                    'auth_callback' => static fn (): bool => current_user_can('edit_posts'),
                )
            );
        }
    }
}
