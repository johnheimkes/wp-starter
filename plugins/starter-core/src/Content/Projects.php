<?php

declare(strict_types=1);

namespace StarterCore\Content;

use StarterCore\Core\WordPressHooks;

/**
 * Class Projects
 *
 * An optional "Projects" post type with a "Project types" taxonomy, for
 * portfolio sites. Off by default, so business sites don't see an empty menu.
 * Turn it on under Settings → Reading → Portfolio, or in code:
 *
 *   add_filter('starter/projects_enabled', '__return_true');
 *
 * Projects live at /projects/<slug>/, the archive at /projects/ and each type
 * at /project-type/<slug>/. The theme supplies the matching templates.
 *
 * @package StarterCore\Content
 */
class Projects implements WordPressHooks
{
    public const POST_TYPE = 'project';
    public const TAXONOMY  = 'project_type';
    public const OPTION    = 'starter_projects';

    /**
     * Whether Projects are on before the setting is first saved. The new-site
     * script sets this to true for portfolio sites.
     */
    public const DEFAULT_ENABLED = false;

    /**
     * Add class hooks.
     */
    public function addHooks(): void
    {
        add_action('init', [$this, 'register']);
        add_action('admin_init', [$this, 'registerSettings']);
        add_action('update_option_' . self::OPTION, [$this, 'flushRewriteRules']);
        add_action('add_option_' . self::OPTION, [$this, 'flushRewriteRules']);
    }

    /**
     * Whether the Projects post type is on.
     */
    public static function enabled(): bool
    {
        return (bool) apply_filters('starter/projects_enabled', (bool) get_option(self::OPTION, self::DEFAULT_ENABLED));
    }

    /**
     * Register the post type and taxonomy.
     */
    public function register(): void
    {
        if (! self::enabled()) {
            return;
        }

        PostTypes::registerPostType(
            self::POST_TYPE,
            __('Project', 'starter-core'),
            __('Projects', 'starter-core'),
            [
                'menu_icon'     => 'dashicons-portfolio',
                'menu_position' => 20,
                'has_archive'   => 'projects',
                'rewrite'       => ['slug' => 'projects', 'with_front' => false],
                'supports'      => ['title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'custom-fields'],
            ]
        );

        Taxonomies::registerTaxonomy(
            self::TAXONOMY,
            __('Project type', 'starter-core'),
            __('Project types', 'starter-core'),
            [self::POST_TYPE],
            [
                'show_in_rest' => true,
                'rewrite'      => ['slug' => 'project-type', 'with_front' => false],
            ]
        );
    }

    /**
     * Settings → Reading → Portfolio.
     */
    public function registerSettings(): void
    {
        register_setting('reading', self::OPTION, [
            'type'              => 'boolean',
            'sanitize_callback' => 'rest_sanitize_boolean',
            'default'           => self::DEFAULT_ENABLED,
        ]);

        add_settings_field(
            self::OPTION,
            __('Portfolio', 'starter-core'),
            [$this, 'renderField'],
            'reading',
            'default',
            ['label_for' => self::OPTION]
        );
    }

    /**
     * The settings checkbox.
     */
    public function renderField(): void
    {
        printf(
            '<label><input type="checkbox" id="%1$s" name="%1$s" value="1"%2$s> %3$s</label>',
            esc_attr(self::OPTION),
            checked(self::enabled(), true, false),
            esc_html__('Add a Projects section for portfolio work', 'starter-core')
        );
    }

    /**
     * New or removed post type URLs need fresh rewrite rules. Registering
     * happens on the next request, so flush then.
     */
    public function flushRewriteRules(): void
    {
        delete_option('rewrite_rules');
    }
}
