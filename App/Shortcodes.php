<?php

namespace CW\App;

use CW\App\Interfaces\WordPressHooks;

/**
 * Class Shortcodes
 *
 * @package CW\App
 */
class Shortcodes implements WordPressHooks
{

    /**
     * Add class hooks.
     */
    public function addHooks()
    {
        add_shortcode('button', [$this, 'button']);
        add_shortcode('tooltip', [$this, 'tooltip']);
        add_shortcode('image-map', [$this, 'imageMap']);
    }

    /**
     * Generate Image Map
     */
    public function imageMap()
    {
        ob_start();
        include CW_THEME_DIR . 'content/image-map.php';

        return ob_get_clean();
    }

    /**
     * Generate button markup
     *
     * @param $atts
     * @param null $content
     *
     * @return string
     */
    public function button($atts, $content = null)
    {
        $atts = shortcode_atts(
            [
                'link'    => '#',
                'target'  => '_blank',
                'classes' => 'btn',
                'style'   => 'btn-default',
                'block'   => ''
            ],
            $atts,
            'button'
        );

        $classes = $atts['classes'] . ' ' . $atts['style'];
        $classes .= (! empty($atts['block']) && 'true' === $atts['block']) ? ' btn-block' : '';

        return "<a class=\"{$classes}\" href=\"{$atts['link']}\" target=\"{$atts['target']}\">{$content}</a>";
    }

    /**
     * Bootstrap tooltip markup
     *
     * @param $atts
     * @param null $content
     *
     * @return string
     */
    public function tooltip($atts, $content = null)
    {
        $atts = shortcode_atts(
            [
                'text'      => 'NO TEXT ENTERED',
                'placement' => 'top'
            ],
            $atts,
            'tooltip'
        );

        return "<span data-toggle=\"tooltip\" data-placement=\"{$atts['placement']}\" title=\"{$atts['text']}\">" . do_shortcode($content) . "</span>";
    }
}
