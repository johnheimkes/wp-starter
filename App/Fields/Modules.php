<?php

namespace Starter\App\Fields;

use Starter\App\Interfaces\WordPressHooks;

/**
 * Class Modules
 *
 * @package Starter\App\Fields
 */
class Modules implements WordPressHooks
{
    /**
     * Add class hooks.
     */
    public function addHooks()
    {
        add_action('starter/modules/output', [$this, 'outputFlexibleModules']);
    }

    /**
     * Loop through flexible modules meta and include each module file to the page.
     * $data is set to the scope of just the current module,
     * so that only relevant values are passed to each file.
     *
     * @param int $post_id The post ID.
     *
     * @return void
     */
    public function outputFlexibleModules(int $post_id): void
    {
        $modules = self::getModulesData($post_id);

        $index = 0;

        while (have_rows('modules', $post_id)) {
            the_row();
            if (isset($modules[$index])) {
                self::doModule($modules[$index]);
            }
            $index++;
        }
    }

    /**
     * Get module data for the given post ID.
     *
     * @param int $post_id The post ID where the module data is saved.
     *
     * @return mixed[]
     */
    public static function getModulesData(int $post_id): array
    {
        $module_data = [];

        $meta = ACF::getPostMeta($post_id);

        if (empty($meta['modules']) || ! is_array($meta['modules'])) {
            return $module_data;
        }

        /**
         * Array of module names.
         *
         * Example...
         * $modules = [
         *     0 => 'hero',
         *     1 => 'content_columns',
         *     2 => 'image',
         *     3 => 'content_area',
         * ];
         *
         * @var array $modules
         */
        $modules = $meta['modules'];

        $rows = ACF::getRowsLayout('modules', $meta);

        $count = count($modules);

        /**
         * Some ACF Fields, such as "Message" do not have data,
         * so it is possible to have a module layout
         * that contains a single field that has no data.
         *
         * @var int    $index       The index of this module in the larger modules array.
         * @var string $module_name The module name.
         */
        foreach ($modules as $index => $module_name) {
            $module_data[$index] = [
                'post_id' => $post_id,
                'count'   => $count,
                'index'   => $index,
                'name'    => $module_name,
                'data'    => $rows[$index] ?? null,
            ];
        }

        return $module_data;
    }

    /**
     * Output the given module.
     *
     * Since this could be used to output a module
     * from a post other than the current global post,
     * we should setup_postdata and reset_postdata,
     * so that any WP functions that rely on the global post object
     * continue to work as expected.
     *
     * @see self::getModulesData()
     *
     * @global \WP_Post $post   Global post object.
     *
     * @param array     $module {
     *     The array of module data in the shape returned by getModulesData.
     *
     *     @type int    $post_id The post ID where the module data came from.
     *     @type int    $count   The count of total modules from the post.
     *     @type int    $index   The index of the module in the larger modules array.
     *     @type string $name    The name key of the module.
     *     @type ?array $data    The module data.
     * }
     *
     * @return void
     */
    public static function doModule(array $module): void
    {
        $file = locate_template("components/modules/{$module['name']}.php");

        if (! is_readable($file)) {
            return;
        }

        global $post;

        $post = get_post($module['post_id']);

        setup_postdata($post);

        /**
         * For back compat, make $data available as a standalone array.
         * Technically, any variable that is defined in this function's scope
         * is available in the partial, including the larger input $module array itself.
         */
        $data = (array)$module['data'] ?? [];

        include $file;

        wp_reset_postdata();
    }
}
