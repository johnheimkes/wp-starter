<?php

namespace CW\App\Posts;

/**
 * Class Taxonomies
 *
 * @package CW\App\Posts
 */
class Taxonomies
{

    /**
     * Taxonomies constructor.
     *
     * Example Usage:
     *
     * Taxonomies::registerTaxonomy(
     * 'location',
     * __( 'Location', 'cw-starter' ),
     * __( 'Locations', 'cw-starter' ),
     * [ 'project' ]
     * );
     *
     * @param $slug
     * @param $singular
     * @param $plural
     * @param array $types Object type or array of object types
     * @param array $args
     */
    public static function registerTaxonomy($slug, $singular, $plural, $types = [], $args = [])
    {
        $labels = [
            'name'              => $plural,
            'singular_name'     => $singular,
            'menu_name'         => $plural,
            // Translators: 1: taxonomy plural name.
            'search_items'      => sprintf(__('Search %1$s', 'cw-starter'), $plural),
            // Translators: 1: taxonomy plural name.
            'all_items'         => sprintf(__('All %1$s', 'cw-starter'), $plural),
            // Translators: 1: taxonomy singular name.
            'parent_item'       => sprintf(__('Parent %1$s', 'cw-starter'), $singular),
            // Translators: 1: taxonomy singular name.
            'parent_item_colon' => sprintf(__('Parent %1$s:', 'cw-starter'), $singular),
            // Translators: 1: taxonomy singular name.
            'edit_item'         => sprintf(__('Edit %1$s', 'cw-starter'), $singular),
            // Translators: 1: taxonomy singular name.
            'update_item'       => sprintf(__('Update %1$s', 'cw-starter'), $singular),
            // Translators: 1: taxonomy singular name.
            'add_new_item'      => sprintf(__('Add New %1$s', 'cw-starter'), $singular),
            // Translators: 1: taxonomy singular name.
            'new_item_name'     => sprintf(__('New %1$s Name', 'cw-starter'), $singular)
        ];

        $defaults = [
            'labels'            => $labels,
            'hierarchical'      => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true
        ];

        register_taxonomy($slug, $types, wp_parse_args($args, $defaults));
    }
}
