<?php

namespace Starter\App\Fields\Options;

use Extended\ACF\Fields\Tab;
use Extended\ACF\Fields\Image;

/**
 * Class Branding
 *
 * @package Starter\App\Fields\Options
 */
class Branding
{
    /**
     * Defines fields used within Options tab.
     *
     * @return array
     */
    public function fields()
    {
        return apply_filters(
            'starter/options/branding',
            [
                Tab::make('Branding')
                   ->placement('left'),
                Image::make('Header Logo', 'header_logo')
                     ->returnFormat('array')
                     ->previewSize('thumbnail')
                     ->instructions(__('If logo is not set here, default will be WordPress\'s logo', 'wp-starter')),
                Image::make('Favicon', 'favicon')
                     ->returnFormat('array')
                     ->previewSize('thumbnail')
                     ->instructions(__('Upload an SVG for your favicon. If not set here, default will be WordPress\'s favicon', 'wp-starter')),
            ]
        );
    }
}
