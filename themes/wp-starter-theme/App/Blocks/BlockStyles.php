<?php

declare(strict_types=1);

namespace Starter\App\Blocks;

use Starter\App\Interfaces\WordPressHooks;

/**
 * Class BlockStyles
 *
 * Extra block style variations that only need a class name.
 * Variations that change colours/typography live as JSON in /styles.
 *
 * @package Starter\App\Blocks
 */
class BlockStyles implements WordPressHooks
{
    /**
     * Add class hooks.
     */
    public function addHooks(): void
    {
        add_action('init', [$this, 'register']);
    }

    /**
     * Register block styles.
     */
    public function register(): void
    {
        foreach (['core/paragraph', 'core/heading', 'core/post-title'] as $block) {
            register_block_style($block, [
                'name'  => 'eyebrow',
                'label' => __('Eyebrow', 'wp-starter-theme'),
            ]);
        }

        // Small pill label, e.g. "New" or "Benefits" above a heading.
        register_block_style('core/paragraph', [
            'name'  => 'chip',
            'label' => __('Chip', 'wp-starter-theme'),
        ]);

        // Groups that become a scrolling carousel / one-at-a-time slider
        // (assets/js/theme.js). Add the class "has-autoplay" to auto-advance.
        register_block_style('core/group', [
            'name'  => 'carousel',
            'label' => __('Carousel', 'wp-starter-theme'),
        ]);
        register_block_style('core/group', [
            'name'  => 'slider',
            'label' => __('Slider', 'wp-starter-theme'),
        ]);

        // List with a check mark before each item, e.g. pricing plan features.
        register_block_style('core/list', [
            'name'  => 'checklist',
            'label' => __('Checklist', 'wp-starter-theme'),
        ]);

        // Client or partner logo: greyscale and faded until hovered.
        register_block_style('core/image', [
            'name'  => 'logo',
            'label' => __('Logo', 'wp-starter-theme'),
        ]);

        // Accordion with bordered rows.
        register_block_style('core/accordion', [
            'name'  => 'bordered',
            'label' => __('Bordered', 'wp-starter-theme'),
        ]);
    }
}
