<?php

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
    public function addHooks()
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
                'label' => __('Eyebrow', 'wp-starter'),
            ]);
        }
    }
}
