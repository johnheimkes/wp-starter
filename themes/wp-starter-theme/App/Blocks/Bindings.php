<?php

declare(strict_types=1);

namespace Starter\App\Blocks;

use Starter\App\Interfaces\WordPressHooks;

/**
 * Class Bindings
 *
 * Block Bindings sources used by the theme's templates and patterns.
 *
 * `wp-starter/copyright` replaces the old ACF footer "Copyright" option.
 * It always prints the current year, so the footer never goes stale:
 *
 *   <!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"wp-starter/copyright"}}}} -->
 *   <p></p>
 *   <!-- /wp:paragraph -->
 *
 * Optional custom text (what follows "© 2026 "):
 *   {"source":"wp-starter/copyright","args":{"text":"Acme Inc. Some rights reserved."}}
 *
 * @package Starter\App\Blocks
 */
class Bindings implements WordPressHooks
{
    /**
     * Add class hooks.
     */
    public function addHooks(): void
    {
        add_action('init', [$this, 'register']);
    }

    /**
     * Register binding sources.
     */
    public function register(): void
    {
        if (! function_exists('register_block_bindings_source')) {
            return;
        }

        register_block_bindings_source('wp-starter/copyright', [
            'label'              => __('Copyright notice', 'wp-starter-theme'),
            'get_value_callback' => [$this, 'copyright'],
        ]);
    }

    /**
     * Copyright line with the current year.
     *
     * @param array $source_args Binding args.
     *
     * @return string
     */
    public function copyright(array $source_args): string
    {
        $year = wp_date('Y');

        if (! empty($source_args['text'])) {
            return sprintf(
                '© %1$s %2$s',
                esc_html($year),
                esc_html($source_args['text'])
            );
        }

        return sprintf(
            /* translators: 1: current year, 2: site name. */
            esc_html__('© %1$s %2$s. All Rights Reserved.', 'wp-starter-theme'),
            esc_html($year),
            esc_html(get_bloginfo('name'))
        );
    }
}
