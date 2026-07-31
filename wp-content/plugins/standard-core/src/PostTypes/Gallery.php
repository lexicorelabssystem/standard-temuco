<?php

declare(strict_types=1);

namespace StandardCore\PostTypes;

final class Gallery
{
    public static function register(): void
    {
        register_post_type(
            'galerias',
            array(
                'labels'       => array(
                    'name'          => __('Galerías', 'standard-core'),
                    'singular_name' => __('Galería', 'standard-core'),
                ),
                'public'       => true,
                'show_in_rest' => true,
                'menu_icon'    => 'dashicons-format-gallery',
                'supports'     => array('title', 'editor', 'excerpt', 'thumbnail', 'author', 'revisions'),
                'has_archive'  => true,
                'rewrite'      => array('slug' => 'galerias'),
            )
        );
    }
}
