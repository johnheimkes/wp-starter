<?php

namespace Starter\App\PostTypes;

use Starter\App\Interfaces\WordPressHooks;
use Starter\App\Posts\PostTypes;

/**
 * Class Faq
 *
 * @package Starter\App\PostTypes
 */
class Faq implements WordPressHooks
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
            'faq',
            __('FAQ', 'wp-starter'),
            __('FAQ', 'wp-starter'),
            [
                'has_archive'        => false,
                'public'             => false,
                'publicly_queryable' => false,
                'menu_icon'          => 'dashicons-list-view'
            ]
        );
    }
}
