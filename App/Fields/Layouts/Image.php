<?php

namespace CW\App\Fields\Layouts;

use Extended\ACF\Fields\Image as WPImage;
use Extended\ACF\Fields\Layout;

/**
 * Class Image
 *
 * @package CW\App\Fields\Layouts
 */
class Image extends Layouts
{
    /**
     * Defines fields for this layout.
     *
     * @return object
     */
    public function fields()
    {
        return apply_filters(
            'cw/layout/image',
            Layout::make('Image')
                ->layout('block')
                ->fields([
                    $this->contentTab(),
                    WPImage::make('Image')
                        ->returnFormat('array')
                ])
        );
    }
}
