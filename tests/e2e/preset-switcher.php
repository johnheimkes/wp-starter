<?php

/**
 * Plugin Name: WP Starter test helper: colour presets
 * Description: Browser tests only. Loading a page with ?preset=<slug> applies that style variation's palette (themes/wp-starter-theme/styles/<slug>.json) for that request, as if it were chosen under Styles. Never install this on a real site.
 *
 * @package Starter
 */

declare(strict_types=1);

add_filter('wp_theme_json_data_user', static function ($data) {
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only test switch.
    $slug = isset($_GET['preset']) ? sanitize_key(wp_unslash($_GET['preset'])) : '';
    $file = $slug ? get_theme_file_path('styles/' . $slug . '.json') : '';

    if (! $file || ! is_readable($file)) {
        return $data;
    }

    $variation = wp_json_file_decode($file, ['associative' => true]);

    return $data->update_with([
        'version'  => 3,
        'settings' => $variation['settings'] ?? [],
        'styles'   => $variation['styles'] ?? [],
    ]);
});
