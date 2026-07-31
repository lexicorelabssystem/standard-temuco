<?php

declare(strict_types=1);

namespace StandardCore\Fields;

final class EventFields
{
    public static function register(): void
    {
        register_post_meta(
            'eventos',
            'fecha',
            array(
                'type'              => 'string',
                'single'            => true,
                'show_in_rest'      => true,
                'sanitize_callback' => 'sanitize_text_field',
                'auth_callback'     => static fn (): bool => current_user_can('edit_posts'),
            )
        );
    }
}
