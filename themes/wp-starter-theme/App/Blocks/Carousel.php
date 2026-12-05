<?php

declare(strict_types=1);

namespace Starter\App\Blocks;

use Starter\App\Interfaces\WordPressHooks;
use Starter\App\Theme\Assets;
use WP_HTML_Processor;
use WP_HTML_Tag_Processor;

/**
 * Class Carousel
 *
 * Carousel and Slider group styles, built on the Interactivity API.
 *
 * On the server, a Group block with the "Carousel" or "Slider" style gets its
 * final markup: the slides are wrapped in a scrolling, snap-aligned track, and
 * previous / next buttons and a dots container are added, with Interactivity
 * API directives. The `wp-starter/carousel` script module (assets/js/carousel.js)
 * hydrates it: arrows, dots (one per scroll position, re-counted on resize),
 * arrow keys and optional autoplay.
 *
 * Without JavaScript the track still scrolls and the controls stay hidden.
 * Add the class `has-autoplay` to advance every 6 seconds (paused on hover and
 * focus, and never for visitors who prefer reduced motion).
 *
 * @package Starter\App\Blocks
 */
class Carousel implements WordPressHooks
{
    public const MODULE = 'wp-starter/carousel';

    /**
     * Add class hooks.
     */
    public function addHooks(): void
    {
        add_action('init', [$this, 'registerModule']);
        add_filter('render_block_core/group', [$this, 'render'], 10, 2);
    }

    /**
     * Register the view script module.
     */
    public function registerModule(): void
    {
        wp_register_script_module(
            self::MODULE,
            get_theme_file_uri('assets/js/carousel.js'),
            [['id' => '@wordpress/interactivity', 'import' => 'static']],
            Assets::version('assets/js/carousel.js')
        );
    }

    /**
     * Turn a Carousel / Slider group into an interactive carousel.
     *
     * @param string $content Rendered block.
     * @param array  $block   Parsed block.
     */
    public function render(string $content, array $block): string
    {
        $class = (string) ($block['attrs']['className'] ?? '');

        if (is_admin() || ! preg_match('/\bis-style-(carousel|slider)\b/', $class)) {
            return $content;
        }

        // Split the group into its opening tag, its children and its closing tag.
        if (! preg_match('/^(\s*<([a-z][a-z0-9]*)\b[^>]*>)(.*)(<\/\2>\s*)$/is', $content, $parts)) {
            return $content;
        }

        [, $open, , $inner, $close] = $parts;

        $slides = $this->markSlides($inner);

        if ($slides['count'] < 2) {
            return $content;
        }

        wp_enqueue_script_module(self::MODULE);

        $label    = __('Carousel', 'wp-starter-theme');
        $autoplay = (bool) preg_match('/\bhas-autoplay\b/', $class);
        $root  = new WP_HTML_Tag_Processor($open);

        if ($root->next_tag()) {
            $label = (string) ($root->get_attribute('aria-label') ?: $label);
            $root->add_class('is-ready');
            $root->set_attribute('data-wp-interactive', self::MODULE);
            $root->set_attribute('data-wp-context', (string) wp_json_encode([
                'current'  => 0,
                'pages'    => [],
                'hydrated' => false,
                'paused'   => false,
                'stopped'  => false,
                'autoplay' => $autoplay,
                'labels'   => [
                    'pause' => __('Pause slideshow', 'wp-starter-theme'),
                    'play'  => __('Play slideshow', 'wp-starter-theme'),
                ],
                /* translators: %d: slide number. */
                'dotLabel' => __('Go to slide %d', 'wp-starter-theme'),
            ]));
            $root->set_attribute('data-wp-init', 'callbacks.init');
            $root->set_attribute('data-wp-class--is-hydrated', 'context.hydrated');
            $root->set_attribute('data-wp-on-window--resize', 'callbacks.measure');
            $root->set_attribute('data-wp-on-window--load', 'callbacks.measure');
            $root->set_attribute('data-wp-on--mouseenter', 'actions.pause');
            $root->set_attribute('data-wp-on--mouseleave', 'actions.resume');
            $root->set_attribute('data-wp-on--focusin', 'actions.pause');
            $root->set_attribute('data-wp-on--focusout', 'actions.resume');
            $open = $root->get_updated_html();
        }

        $arrow = static function (string $dir, string $text): string {
            $path = 'prev' === $dir ? 'M15 5l-7 7 7 7' : 'M9 5l7 7-7 7';

            return sprintf(
                '<button type="button" class="starter-carousel__arrow starter-carousel__arrow--%1$s" aria-label="%2$s" data-wp-on--click="actions.%1$s">'
                . '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="%3$s" fill="none" stroke="currentColor" stroke-width="1.5"/></svg></button>',
                esc_attr($dir),
                esc_attr($text),
                esc_attr($path)
            );
        };

        $track = sprintf(
            '<div class="starter-carousel__track" tabindex="0" role="region" aria-roledescription="%1$s" aria-label="%2$s" data-wp-on-async--scroll="actions.onScroll" data-wp-on--keydown="actions.onKey">%3$s</div>',
            esc_attr__('carousel', 'wp-starter-theme'),
            esc_attr($label),
            $slides['html']
        );

        // Autoplay needs a visible way to stop it (WCAG 2.2.2 Pause, Stop, Hide).
        $play = $autoplay ? sprintf(
            '<button type="button" class="starter-carousel__play" aria-label="%1$s" data-wp-on--click="actions.togglePlay" data-wp-bind--aria-label="state.playLabel" data-wp-bind--hidden="!context.autoplay" data-wp-class--is-stopped="context.stopped">'
            . '<svg class="starter-carousel__pause-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M9 6v12M15 6v12" fill="none" stroke="currentColor" stroke-width="2"/></svg>'
            . '<svg class="starter-carousel__play-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8 5.5v13l10-6.5z" fill="currentColor"/></svg></button>',
            esc_attr__('Pause slideshow', 'wp-starter-theme')
        ) : '';

        $dots = '<div class="starter-carousel__dots">'
            . $play
            . '<template data-wp-each--page="context.pages">'
            . '<button type="button" class="starter-carousel__dot" data-wp-on--click="actions.goTo" data-wp-bind--aria-label="context.page.label" data-wp-bind--aria-current="state.isCurrentPage"></button>'
            . '</template></div>';

        return $open
            . $track
            . $arrow('prev', __('Previous slide', 'wp-starter-theme'))
            . $arrow('next', __('Next slide', 'wp-starter-theme'))
            . $dots
            . $close;
    }

    /**
     * Add slide classes and labels to the group's top-level children.
     *
     * @param string $html The group's inner HTML.
     *
     * @return array{html: string, count: int}
     */
    protected function markSlides(string $html): array
    {
        $count = $this->countChildren($html);

        if ($count < 2) {
            return ['html' => $html, 'count' => $count];
        }

        $tags  = WP_HTML_Processor::create_fragment($html);
        $base  = null;
        $index = 0;

        if (! $tags) {
            return ['html' => $html, 'count' => 0];
        }

        while ($tags->next_tag()) {
            $depth = $tags->get_current_depth();
            $base  = $base ?? $depth;

            if ($depth !== $base) {
                continue;
            }

            ++$index;
            $tags->add_class('starter-carousel__slide');
            $tags->set_attribute('role', 'group');
            $tags->set_attribute('aria-roledescription', __('slide', 'wp-starter-theme'));
            /* translators: 1: slide number, 2: number of slides. */
            $tags->set_attribute('aria-label', sprintf(__('%1$d of %2$d', 'wp-starter-theme'), $index, $count));
        }

        return ['html' => $tags->get_updated_html(), 'count' => $count];
    }

    /**
     * Number of top-level elements in an HTML fragment.
     *
     * @param string $html HTML fragment.
     */
    protected function countChildren(string $html): int
    {
        $tags  = WP_HTML_Processor::create_fragment($html);
        $base  = null;
        $count = 0;

        while ($tags && $tags->next_tag()) {
            $depth = $tags->get_current_depth();
            $base  = $base ?? $depth;

            if ($depth === $base) {
                ++$count;
            }
        }

        return $count;
    }
}
