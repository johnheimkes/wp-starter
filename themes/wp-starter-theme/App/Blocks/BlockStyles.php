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

        register_block_style('core/paragraph', [
            'name'  => 'chip',
            'label' => __('Chip', 'wp-starter-theme'),
        ]);

        register_block_style('core/group', [
            'name'  => 'carousel',
            'label' => __('Carousel', 'wp-starter-theme'),
        ]);
        register_block_style('core/group', [
            'name'  => 'slider',
            'label' => __('Slider', 'wp-starter-theme'),
        ]);

        register_block_style('core/list', [
            'name'  => 'checklist',
            'label' => __('Checklist', 'wp-starter-theme'),
        ]);

        register_block_style('core/image', [
            'name'  => 'logo',
            'label' => __('Logo', 'wp-starter-theme'),
        ]);

        register_block_style('core/accordion', [
            'name'  => 'bordered',
            'label' => __('Bordered', 'wp-starter-theme'),
        ]);
    }
}
