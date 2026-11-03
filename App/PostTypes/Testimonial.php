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
        add_action('init', [$this, 'registerTestimonial']);
    }

    /**
     * Register Testimonial Post Type.
     */
    public function registerTestimonial()
    {
        PostTypes::registerPostType(
            'testimonial',
            __('Testimonial', 'wp-starter'),
            __('Testimonials', 'wp-starter'),
            [
                'has_archive'        => false,
                'public'             => false,
                'publicly_queryable' => false,
                'menu_icon'          => 'dashicons-format-quote',
                'supports'           => ['title', 'editor', 'thumbnail']
            ]
        );
    }
}
