<?php

declare(strict_types=1);

namespace StandardCore\PostTypes;

final class Slide
{
    public static function register(): void
    {
        register_post_type(
            'slide',
            array(
                'labels'       => array(
                    'name'          => __('Slides', 'standard-core'),
                    'singular_name' => __('Slide', 'standard-core'),
                ),
                'public'       => false,
                'show_ui'      => true,
                'show_in_rest' => true,
                'menu_icon'    => 'dashicons-images-alt2',
                'supports'     => array('title', 'editor', 'thumbnail', 'page-attributes', 'revisions'),
            )
        );
    }
}
