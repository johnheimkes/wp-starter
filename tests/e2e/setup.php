<?php

/**
 * Prepares a fresh WordPress install for the browser tests (run with
 * `wp eval-file tests/e2e/setup.php`):
 * - a "Patterns" page (/patterns/) holding every section pattern of the theme
 * - pretty permalinks
 * - Projects turned on (Starter Core), with one sample project using the Case
 *   study layout, so the portfolio templates and patterns are tested too
 * - a menu with a dropdown, as on a real site. Without a menu, the Navigation
 *   block falls back to listing every page, nested inside its own list, which
 *   accessibility checkers rightly flag. That fallback never appears once a
 *   menu exists.
 *
 * @package Starter
 */

update_option('permalink_structure', '/%postname%/');
flush_rewrite_rules();

$content = '';

foreach (WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern) {
    // Section patterns only: skip whole-page compositions and template-part patterns.
    if (0 !== strpos($pattern['name'], 'wp-starter/') || preg_match('#/(page-|header|footer)#', $pattern['name'])) {
        continue;
    }

    $content .= $pattern['content'] . "\n\n";
}

$existing = get_page_by_path('patterns');

$id = wp_insert_post([
    'ID'           => $existing ? $existing->ID : 0,
    'post_type'    => 'page',
    'post_status'  => 'publish',
    'post_title'   => 'Patterns',
    'post_name'    => 'patterns',
    'post_content' => $content,
]);

// Projects: on for the following requests. Register now so this request can add one.
update_option('starter_projects', true);
(new StarterCore\Content\Projects())->register();
flush_rewrite_rules();

$project = get_page_by_path('sample-project', OBJECT, 'project');
$type    = term_exists('Branding', 'project_type') ?: wp_insert_term('Branding', 'project_type');

$project_id = wp_insert_post([
    'ID'           => $project ? $project->ID : 0,
    'post_type'    => 'project',
    'post_status'  => 'publish',
    'post_title'   => 'Sample project',
    'post_name'    => 'sample-project',
    'post_excerpt' => 'A short summary of the project.',
    'post_content' => '<!-- wp:pattern {"slug":"wp-starter/page-case-study"} /-->',
]);

wp_set_object_terms($project_id, [(int) $type['term_id']], 'project_type');

$links = '';

foreach (['/' => 'Home', '/patterns/' => 'Patterns', '/sample-page/' => 'Sample page'] as $path => $label) {
    $links .= sprintf(
        '<!-- wp:navigation-link {"label":"%1$s","url":"%2$s","kind":"custom","isTopLevelLink":true} /-->',
        $label,
        home_url($path)
    );
}

// A dropdown, as most real menus have one: the browser tests open it over the
// hero to check it isn't hidden behind the page.
$links .= sprintf(
    '<!-- wp:navigation-submenu {"label":"Projects","url":"%1$s","kind":"custom","isTopLevelItem":true} -->'
    . '<!-- wp:navigation-link {"label":"Sample project","url":"%2$s","kind":"custom"} /-->'
    . '<!-- /wp:navigation-submenu -->',
    home_url('/projects/'),
    home_url('/projects/sample-project/')
);

// The Navigation block uses the most recently published menu.
$menu = get_posts(['post_type' => 'wp_navigation', 'title' => 'Main menu', 'numberposts' => 1]);

wp_insert_post([
    'ID'           => $menu ? $menu[0]->ID : 0,
    'post_type'    => 'wp_navigation',
    'post_status'  => 'publish',
    'post_title'   => 'Main menu',
    'post_content' => $links,
    'post_date'    => current_time('mysql'),
]);

WP_CLI::success(sprintf('Patterns page %d with %d characters; sample project %d; menu ready.', $id, strlen($content), $project_id));
