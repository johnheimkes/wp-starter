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
                Image::make('Header Logo')
                     ->returnFormat('array')
                     ->previewSize('thumbnail')
            ]
        );
    }
}
