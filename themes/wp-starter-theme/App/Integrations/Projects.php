<?php

declare(strict_types=1);

namespace Starter\App\Integrations;

use Starter\App\Interfaces\WordPressHooks;

/**
 * Class Projects
 *
 * The portfolio patterns that list projects need the "project" post type,
 * which Starter Core adds when Settings → Reading → Portfolio is on. Without
 * it, those patterns would only show "No projects yet", so they are hidden.
 * The templates (single-project, archive-project, taxonomy-project_type) are
 * simply unused until then.
 *
 * @package Starter\App\Integrations
 */
class Projects implements WordPressHooks
{
    public const PATTERNS = [
        'wp-starter/projects-grid',
        'wp-starter/projects-archive',
        'wp-starter/page-portfolio',
    ];

    /**
     * Add class hooks.
     */
    public function addHooks(): void
    {
        // After the plugin registers the post type and the theme its patterns (init, 10).
        add_action('init', [$this, 'hidePatterns'], 20);
    }

    /**
     * Unregister the project patterns when there are no projects.
     */
    public function hidePatterns(): void
    {
        if (post_type_exists('project')) {
            return;
        }

        $registry = \WP_Block_Patterns_Registry::get_instance();

        foreach (self::PATTERNS as $name) {
            if ($registry->is_registered($name)) {
                unregister_block_pattern($name);
            }
        }
    }
}
