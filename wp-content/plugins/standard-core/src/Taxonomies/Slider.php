<?php

declare(strict_types=1);

namespace StandardCore\Taxonomies;

final class Slider
{
    public static function register(): void
    {
        register_taxonomy(
            'slider',
            array('slide'),
            array(
                'labels'       => array(
                    'name'          => __('Sliders', 'standard-core'),
                    'singular_name' => __('Slider', 'standard-core'),
                ),
                'public'       => false,
                'show_ui'      => true,
                'show_in_rest' => true,
                'hierarchical' => true,
            )
        );
    }
}
