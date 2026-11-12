<?php

declare(strict_types=1);

namespace StarterCore\Content;

/**
 * Class PostTypes
 *
 * @package StarterCore\Content
 */
class PostTypes
{
    /**
     * PostTypes constructor.
     *
     * Example Usage:
     *
     * PostTypes::registerPostType(
     * 'project',
     * __( 'Project', 'wp-starter-core' ),
     * __( 'Projects', 'wp-starter-core' ),
     * [
     * 'menu_icon'   => 'dashicons-portfolio'
     * ]
     * );
     *
     * @param $slug
     * @param $singular
     * @param $plural
     * @param array $args
     */
    public static function registerPostType($slug, $singular, $plural, $args = [])
    {
        $labels = [
            'name'               => $plural,
            'singular_name'      => $singular,
            'menu_name'          => $plural,
            'name_admin_bar'     => $singular,
            // Translators: 1: post type singular name.
            'add_new'            => sprintf(__('Add %1$s', 'wp-starter-core'), $singular),
            // Translators: 1: post type singular name.
            'add_new_item'       => sprintf(__('Add New %1$s', 'wp-starter-core'), $singular),
            // Translators: 1: post type singular name.
            'new_item'           => sprintf(__('New %1$s', 'wp-starter-core'), $singular),
            // Translators: 1: post type singular name.
            'edit_item'          => sprintf(__('Edit %1$s', 'wp-starter-core'), $singular),
            // Translators: 1: post type plural name.
            'view_item'          => sprintf(__('View %1$s', 'wp-starter-core'), $plural),
            // Translators: 1: post type plural name.
            'all_items'          => sprintf(__('All %1$s', 'wp-starter-core'), $plural),
            // Translators: 1: post type plural name.
            'search_items'       => sprintf(__('search %1$s', 'wp-starter-core'), $plural),
            // Translators: 1: post type plural name.
            'parent_item_colon'  => sprintf(__('Parent %1$s:', 'wp-starter-core'), $plural),
            // Translators: 1: post type plural name.
            'not_found'          => sprintf(__('No %1$s found.', 'wp-starter-core'), $plural),
            // Translators: 1: post type plural name.
            'not_found_in_trash' => sprintf(__('No %1$s found in Trash.', 'wp-starter-core'), $plural),
        ];

        $defaults = [
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'show_in_rest'       => true,
            'query_var'          => true,
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => null,
            'supports'           => ['title', 'editor', 'thumbnail'],
            'menu_icon'          => 'dashicons-admin-site'
        ];

        register_post_type($slug, wp_parse_args($args, $defaults));
    }
}
