<?php

declare(strict_types=1);

namespace StarterCore\Content;

use StarterCore\Core\WordPressHooks;

/**
 * Class Shortcodes
 *
 * @package StarterCore\Content
 */
class Shortcodes implements WordPressHooks
{
    /**
     * Add class hooks.
     */
    public function addHooks(): void
    {
        add_action('init', [$this, 'register']);
    }

    /**
     * Register shortcodes.
     *
     * @return void
     */
    public function register()
    {
        add_shortcode('button', [$this, 'button']);
        add_shortcode('tooltip', [$this, 'tooltip']);
    }

    /**
     * Button shortcode, kept for content written with the classic theme.
     * New content should use the core Buttons block.
     *
     * [button link="/contact" target="_self" style="white" block="true"]Contact us[/button]
     *
     * @param array|string $atts    Shortcode attributes.
     * @param string|null  $content Button label.
     *
     * @return string
     */
    public function button($atts, $content = null)
    {
        $atts = shortcode_atts(
            [
                'link'    => '#',
                'target'  => '_self',
                'classes' => '',
                'style'   => '',
                'block'   => '',
            ],
            $atts,
            'button'
        );

        $wrapper = ['wp-block-button'];

        // Map classic style names onto the theme's block styles.
        if (in_array($atts['style'], ['white', 'btn--white'], true)) {
            $wrapper[] = 'is-style-white';
        }

        if ('true' === $atts['block']) {
            $wrapper[] = 'has-custom-width wp-block-button__width-100';
        }

        $link_classes = trim('wp-block-button__link wp-element-button ' . $atts['classes']);
        $target       = in_array($atts['target'], ['_blank', '_self', '_parent', '_top'], true) ? $atts['target'] : '_self';
        $target_attr  = '_self' === $target ? '' : sprintf(' target="%s"', esc_attr($target));
        $rel          = '_blank' === $target ? ' rel="noopener"' : '';

        return sprintf(
            '<div class="wp-block-buttons"><div class="%1$s"><a class="%2$s" href="%3$s"%4$s%5$s>%6$s</a></div></div>',
            esc_attr(implode(' ', $wrapper)),
            esc_attr($link_classes),
            esc_url($atts['link']),
            $target_attr,
            $rel,
            wp_kses_post(do_shortcode((string) $content))
        );
    }

    /**
     * Tooltip shortcode. Outputs a native title tooltip.
     *
     * [tooltip text="More info"]hover me[/tooltip]
     *
     * @param array|string $atts    Shortcode attributes.
     * @param string|null  $content Wrapped content.
     *
     * @return string
     */
    public function tooltip($atts, $content = null)
    {
        $atts = shortcode_atts(
            [
                'text'      => '',
                'placement' => 'top',
            ],
            $atts,
            'tooltip'
        );

        return sprintf(
            '<span class="starter-tooltip" title="%1$s" data-placement="%2$s">%3$s</span>',
            esc_attr($atts['text']),
            esc_attr($atts['placement']),
            wp_kses_post(do_shortcode((string) $content))
        );
    }
}
