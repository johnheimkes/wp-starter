<?php

namespace Starter\App\Fields;

use Starter\App\Interfaces\WordPressHooks;

/**
 * Class Editor
 *
 * @package Starter\App\Fields
 */
class Editor implements WordPressHooks
{
    /**
     * Add class hooks.
     */
    public function addHooks()
    {
        add_action('admin_head', [$this, 'disableClassicEditor']);
        add_filter('gutenberg_can_edit_post_type', [$this, 'disableGutenberg'], 10, 2);
        add_filter('use_block_editor_for_post_type', [$this, 'disableGutenberg'], 10, 2);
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
}
