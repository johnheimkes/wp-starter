<?php

/**
 * Taxonomies class file.
 *
 * @package StarterCore\Content
 */

declare(strict_types=1);

namespace StarterCore\Content;

/**
 * Class Taxonomies
 *
 * @package StarterCore\Content
 */
class Taxonomies
{
    /**
     * Taxonomies constructor.
     *
     * Example Usage:
     *
     * Taxonomies::registerTaxonomy(
     *     'location',
     *     __( 'Location', 'wp-starter-core' ),
     *     __( 'Locations', 'wp-starter-core' ),
     *     [ 'project' ]
     * );
     *
     * @param string $slug     Taxonomy key, must not exceed 32 characters and
     *                         may only contain lowercase alphanumeric characters,
     *                         dashes, and underscores. See sanitize_key().
     * @param string $singular Singular name for one object of this taxonomy.
     * @param string $plural   Plural name for multiple objects of this taxonomy.
     * @param array  $types    Object types with which the taxonomy should be associated.
     * @param array  $args     Arguments for registering a taxonomy.
     *
     * @return void
     */
    public static function registerTaxonomy(
        string $slug,
        string $singular,
        string $plural,
        array $types = [],
        array $args = []
    ): void {
        $labels = [
            'name'              => $plural,
            'singular_name'     => $singular,
            'menu_name'         => $plural,
            // Translators: 1: taxonomy plural name.
            'search_items'      => sprintf(__('Search %1$s', 'wp-starter-core'), $plural),
            // Translators: 1: taxonomy plural name.
            'all_items'         => sprintf(__('All %1$s', 'wp-starter-core'), $plural),
            // Translators: 1: taxonomy singular name.
            'parent_item'       => sprintf(__('Parent %1$s', 'wp-starter-core'), $singular),
            // Translators: 1: taxonomy singular name.
            'parent_item_colon' => sprintf(__('Parent %1$s:', 'wp-starter-core'), $singular),
            // Translators: 1: taxonomy singular name.
            'edit_item'         => sprintf(__('Edit %1$s', 'wp-starter-core'), $singular),
            // Translators: 1: taxonomy singular name.
            'update_item'       => sprintf(__('Update %1$s', 'wp-starter-core'), $singular),
            // Translators: 1: taxonomy singular name.
            'add_new_item'      => sprintf(__('Add New %1$s', 'wp-starter-core'), $singular),
            // Translators: 1: taxonomy singular name.
            'new_item_name'     => sprintf(__('New %1$s Name', 'wp-starter-core'), $singular),
        ];

        $defaults = [
            'labels'            => $labels,
            'hierarchical'      => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
        ];

        register_taxonomy(
            $slug,
            $types,
            wp_parse_args($args, $defaults)
        );

        /**
         * As noted in the register_taxonomy documentation:
         *
         * Better to be safe than sorry when registering custom taxonomies for
         * custom post types. Use register_taxonomy_for_object_type() right after
         * the function to interconnect them. Else you could run into mine traps
         * where the post type isn’t attached inside filter callback that run
         * during parse_request or pre_get_posts.
         *
         * @link https://developer.wordpress.org/reference/functions/register_taxonomy/#more-information
         *
         * @var string $object_type Name of the object type.
         */
        foreach ($types as $object_type) {
            register_taxonomy_for_object_type(
                $slug,
                $object_type
            );
        }
    }
}
