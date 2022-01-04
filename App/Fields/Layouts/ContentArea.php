<?php

namespace CW\App\Fields\Layouts;

use WordPlate\Acf\Fields\ColorPicker;
use WordPlate\Acf\Fields\Layout;
use WordPlate\Acf\Fields\Wysiwyg;
use WordPlate\Acf\Fields\Textarea;
use WordPlate\Acf\Fields\Text;

/**
 * Class ContentArea
 *
 * @package CW\App\Fields\Layouts
 */
class ContentArea extends Layouts
{
    /**
     * Defines fields for this layout.
     *
     * @return object
     */
    public function fields()
    {
        return apply_filters(
            'cw/layout/content-area',
            Layout::make(__('Content Area', 'cw-starter'))
                  ->layout('block')
                  ->fields([
                      $this->contentTab(),
                      Text::make(__('Headline', 'cw-starter')),
                      Textarea::make(__('Description', 'cw-starter'))
                              ->rows(2),
                      Wysiwyg::make(__('Content', 'cw-starter'))
                             ->mediaUpload(true),
                      $this->optionsTab(),
                      ColorPicker::make(__('Background Color', 'cw-starter'))
                                 ->defaultValue('#FFFFFF')
                  ])
        );
    }
}
