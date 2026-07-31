<?php

declare(strict_types=1);

namespace StandardCore\PostTypes;

final class Event
{
    public static function register(): void
    {
        register_post_type(
            'eventos',
            array(
                'labels'       => array(
                    'name'          => __('Eventos', 'standard-core'),
                    'singular_name' => __('Evento', 'standard-core'),
                ),
                'public'       => true,
                'show_in_rest' => true,
                'menu_icon'    => 'dashicons-calendar-alt',
                'supports'     => array('title', 'editor', 'excerpt', 'thumbnail', 'author', 'revisions'),
                'has_archive'  => true,
                'rewrite'      => array('slug' => 'eventos'),
            )
        );
    }
}
