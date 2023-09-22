<?php

namespace Starter\App\PostTypes;

use Starter\App\Interfaces\WordPressHooks;
use Starter\App\Posts\PostTypes;

/**
 * Class Testimonial
 *
 * @package Starter\App\PostTypes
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
            __('Testimonials', 'wp-starter'),
            __('Testimonial', 'wp-starter'),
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
