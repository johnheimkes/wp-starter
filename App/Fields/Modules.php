<?php

namespace CW\App\Fields;

use CW\App\Interfaces\WordPressHooks;

/**
 * Class Modules
 *
 * @package CW\App\Fields
 */
class Modules implements WordPressHooks
{
    /**
     * Add class hooks.
     */
    public function addHooks()
    {
        add_action('cw/modules/output', [$this, 'outputFlexibleModules']);
        add_action('admin_head', [$this, 'disableClassicEditor']);
        add_filter('gutenberg_can_edit_post_type', [$this, 'disableGutenberg'], 10, 2);
        add_filter('use_block_editor_for_post_type', [$this, 'disableGutenberg'], 10, 2);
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
        $meta = ACF::getPostMeta($post_id);

        if (empty($meta['modules']) || ! is_array($meta['modules'])) {
            return;
        }

        $modules = ACF::getRowsLayout('modules', $meta);
        $index = 0;
        while (have_rows('modules', $post_id)) {
            the_row();
            $module = $meta['modules'][$index];
            $data   = $modules[$index];
            $file = locate_template("components/modules/{$module}.php");
            if (file_exists($file)) {
                include($file);
            }
            $index++;
        }
    }

    /**
     * Disable Classic Editor by template
     */
    public function disableClassicEditor()
    {
        $post_id = filter_input(INPUT_GET, 'post', FILTER_SANITIZE_NUMBER_INT);
        $screen  = get_current_screen();
        if ('page' !== $screen->id || ! isset($post_id)) {
            return;
        }
        if (! self::disableEditor($_GET['post'])) {
            remove_post_type_support('page', 'editor');
        }
    }

    /**
     * Templates and Page IDs without editor
     *
     * @param bool $id
     *
     * @return bool
     */
    public static function disableEditor($id = false)
    {
        $disabled_templates = [
            'templates/page-builder.php',
            'templates/about.php',
        ];

        if (empty($id)) {
            return false;
        }

        $template = get_page_template_slug($id);

        return ! in_array($template, $disabled_templates);
    }

    /**
     * Disable Gutenberg by template
     *
     * @param $can_edit
     * @param $post_type
     *
     * @return bool
     */
    public function disableGutenberg($can_edit, $post_type)
    {
        $post_id = filter_input(INPUT_GET, 'post', FILTER_SANITIZE_NUMBER_INT);
        if (! (is_admin() && ! empty($post_id))) {
            return $can_edit;
        }

        return self::disableEditor($post_id);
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
}
