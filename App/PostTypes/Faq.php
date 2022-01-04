<?php

namespace CW\App\PostTypes;

use CW\App\Interfaces\WordPressHooks;
use CW\App\Posts\PostTypes;

/**
 * Class Faq
 *
 * @package CW\App\PostTypes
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
            __('FAQ', 'cw-starter'),
            __('FAQ', 'cw-starter'),
            [
                'has_archive'        => false,
                'public'             => false,
                'publicly_queryable' => false,
                'menu_icon'          => 'dashicons-list-view'
            ]
        );
    }
}
