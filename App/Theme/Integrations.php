<?php

namespace CW\App\Theme;

use CW\App\Interfaces\WordPressHooks;

/**
 * Class Integrations
 *
 * @package CW\App\Theme
 */
class Integrations implements WordPressHooks
{

    public function addHooks()
    {
        add_action('wp_head', [$this, 'hotjarEmbed'], 20);
    }

    /**
     * Add Hotjar embed code to <head>
     *
     */
    public function hotjarEmbed()
    {
        echo '';
    }
}
