<?php

namespace CW\App\Fields\Layouts;

use Extended\ACF\Fields\ColorPicker;
use Extended\ACF\Fields\Layout;
use Extended\ACF\Fields\WysiwygEditor;
use Extended\ACF\Fields\Textarea;
use Extended\ACF\Fields\Text;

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
                      WysiwygEditor::make(__('Content', 'cw-starter'))
                                   ->mediaUpload(true),
                      $this->optionsTab(),
                      ColorPicker::make(__('Background Color', 'cw-starter'))
                                 ->defaultValue('#FFFFFF')
                  ])
        );
    }
}
