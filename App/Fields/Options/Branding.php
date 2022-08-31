<?php

namespace CW\App\Fields\Options;

use WordPlate\Acf\Fields\Tab;
use WordPlate\Acf\Fields\Image;

/**
 * Class Branding
 *
 * @package CW\App\Fields\Options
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
            'cw/options/branding',
            [
                Tab::make('Branding')
                   ->placement('left'),
                Image::make('Header Logo', 'header_logo')
                     ->returnFormat('array')
                     ->previewSize('thumbnail'),
                Image::make('Favicon', 'favicon')
                     ->returnFormat('array')
                     ->previewSize('thumbnail')
                     ->instructions(__('Upload an SVG for your favicon. If not set here, default will be GoodSam\'s favicon', 'cw-starter')),
            ]
        );
    }
}
