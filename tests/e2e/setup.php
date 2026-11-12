<?php

/**
 * Prepares a fresh WordPress install for the browser tests (run with
 * `wp eval-file tests/e2e/setup.php`):
 * - a "Patterns" page (/patterns/) holding every section pattern of the theme
 * - pretty permalinks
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

WP_CLI::success(sprintf('Patterns page %d with %d characters.', $id, strlen($content)));
