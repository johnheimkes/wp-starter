<?php

namespace CW\App\Theme;

use CW\App\Fields\ACF;
use CW\App\Fields\Options;

/**
 * Class Footer
 *
 * @package CW\App
 */
class Footer
{
    /**
     * Returns copyright text
     *
     * @return string
     */
    public static function getCopyright()
    {
        $options   = Options::getSiteOptions();
        $copyright = ACF::getField('copyright', $options);

        if (empty($copyright)) {
            $output = sprintf(
                '&copy %1$s %2$s. ' . __('All Rights Reserved.', 'cw-starter'),
                date('Y'),
                get_bloginfo('name')
            );
        } else {
            $output = '&copy; ' . date('Y') . ' ' .  wp_kses($copyright, wp_kses_allowed_html('display'));
        }

        return $output;
    }
}
