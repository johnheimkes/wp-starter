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
     * __( 'Project', 'starter-core' ),
     * __( 'Projects', 'starter-core' ),
     * [
     * 'menu_icon'   => 'dashicons-portfolio'
     * ]
     * );
     *
     * @param string $slug     Post type key (max. 20 characters, see sanitize_key()).
     * @param string $singular Singular label.
     * @param string $plural   Plural label.
     * @param array  $args     Arguments for register_post_type().
     *
     * @return void
     */
    public static function registerPostType(string $slug, string $singular, string $plural, array $args = []): void
    {
        $labels = [
            'name'               => $plural,
            'singular_name'      => $singular,
            'menu_name'          => $plural,
            'name_admin_bar'     => $singular,
            // Translators: 1: post type singular name.
            'add_new'            => sprintf(__('Add %1$s', 'starter-core'), $singular),
            // Translators: 1: post type singular name.
            'add_new_item'       => sprintf(__('Add New %1$s', 'starter-core'), $singular),
            // Translators: 1: post type singular name.
            'new_item'           => sprintf(__('New %1$s', 'starter-core'), $singular),
            // Translators: 1: post type singular name.
            'edit_item'          => sprintf(__('Edit %1$s', 'starter-core'), $singular),
            // Translators: 1: post type singular name.
            'view_item'          => sprintf(__('View %1$s', 'starter-core'), $singular),
            // Translators: 1: post type plural name.
            'view_items'         => sprintf(__('View %1$s', 'starter-core'), $plural),
            // Translators: 1: post type plural name.
            'all_items'          => sprintf(__('All %1$s', 'starter-core'), $plural),
            // Translators: 1: post type plural name.
            'search_items'       => sprintf(__('Search %1$s', 'starter-core'), $plural),
            // Translators: 1: post type plural name.
            'parent_item_colon'  => sprintf(__('Parent %1$s:', 'starter-core'), $plural),
            // Translators: 1: post type plural name.
            'not_found'          => sprintf(__('No %1$s found.', 'starter-core'), $plural),
            // Translators: 1: post type plural name.
            'not_found_in_trash' => sprintf(__('No %1$s found in Trash.', 'starter-core'), $plural),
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
            'menu_icon'          => 'dashicons-admin-site',
        ];

        register_post_type($slug, wp_parse_args($args, $defaults));
    }
}
