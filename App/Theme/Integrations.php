<?php

namespace Starter\App\Theme;

use Starter\App\Interfaces\WordPressHooks;

/**
 * Class Integrations
 *
 * @package Starter\App\Theme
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
