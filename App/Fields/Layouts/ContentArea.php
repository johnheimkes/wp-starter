<?php

namespace Starter\App\Fields\Layouts;

use Extended\ACF\Fields\ColorPicker;
use Extended\ACF\Fields\Layout;
use Extended\ACF\Fields\WysiwygEditor;
use Extended\ACF\Fields\Textarea;
use Extended\ACF\Fields\Text;

/**
 * Class ContentArea
 *
 * @package Starter\App\Fields\Layouts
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
            'starter/layout/content-area',
            Layout::make(__('Content Area', 'wp-starter'))
                  ->layout('block')
                  ->fields([
                      $this->contentTab(),
                      Text::make(__('Headline', 'wp-starter')),
                      Textarea::make(__('Description', 'wp-starter'))
                              ->rows(2),
                      WysiwygEditor::make(__('Content', 'wp-starter'))
                                   ->mediaUpload(true),
                      $this->optionsTab(),
                      ColorPicker::make(__('Background Color', 'wp-starter'))
                                 ->defaultValue('#FFFFFF')
                  ])
        );
    }
}
