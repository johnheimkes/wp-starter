<?php

namespace CW\App\PostTypes;

use CW\App\Interfaces\WordPressHooks;
use CW\App\Posts\PostTypes;

/**
 * Class Testimonial
 *
 * @package CW\App\PostTypes
 */
class Testimonial implements WordPressHooks
{

    public function addHooks()
    {
        add_action('init', [$this, 'registerFaq']);
    }

    /**
     * Register FAQ Post Type.
     */
    public function registerFaq()
    {
        PostTypes::registerPostType(
            'testimonial',
            __('Testimonials', 'cw-starter'),
            __('Testimonial', 'cw-starter'),
            [
                'has_archive'        => false,
                'public'             => false,
                'publicly_queryable' => false,
                'menu_icon'          => 'dashicons-format-quote',
                'supports'           => ['title']
            ]
        );
    }
}
