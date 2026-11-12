<?php

/**
 * Prepares a fresh WordPress install for the browser tests (run with
 * `wp eval-file tests/e2e/setup.php`):
 * - a "Patterns" page (/patterns/) holding every section pattern of the theme
 * - pretty permalinks
 * - a menu, as on a real site. Without one, the Navigation block falls back to
 *   listing every page, nested inside its own list, which accessibility
 *   checkers rightly flag. That fallback never appears once a menu exists.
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

$links = '';

foreach (['/' => 'Home', '/patterns/' => 'Patterns', '/sample-page/' => 'Sample page'] as $path => $label) {
    $links .= sprintf(
        '<!-- wp:navigation-link {"label":"%1$s","url":"%2$s","kind":"custom","isTopLevelLink":true} /-->',
        $label,
        home_url($path)
    );
}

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

WP_CLI::success(sprintf('Patterns page %d with %d characters; menu ready.', $id, strlen($content)));
