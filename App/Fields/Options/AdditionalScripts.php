<?php

namespace CW\App\Fields\Options;

use CW\App\FieldTypes\WordPlate\JavaScriptEditor;
use WordPlate\Acf\Fields\Tab;

/**
 * Class MarketingJavaScript
 *
 * @package CW\App\Fields\Options
 */
class AdditionalScripts
{
    /**
     * Defines fields used within Options tab.
     *
     * @return array
     */
    public function fields()
    {
        return apply_filters(
            'cw/options/additional-scripts',
            [
                Tab::make('Additional Scripts')
                   ->placement('left'),
                JavaScriptEditor::make(__('Head Scripts', 'cw-starter'), 'head_scripts')
                        ->instructions(__('Embed additional Javascript snippets just before the closing head tag of your site. Code needs to be wrapped in script tags.', 'cw-starter'))
                        ->rows(12),
                JavaScriptEditor::make(__('Body Scripts', 'cw-starter'), 'body_scripts')
                        ->instructions(__('Embed additional Javascript snippets right after the opening body tag of your site. Code needs to be wrapped in script tags.', 'cw-starter'))
                        ->rows(12),
                JavaScriptEditor::make(__('Footer Scripts', 'cw-starter'), 'footer_scripts')
                        ->instructions(__('Embed additional Javascript snippets right before the closing body tag of your site. Code needs to be wrapped in script tags.', 'cw-starter'))
                        ->rows(12)
            ]
        );
    }
}
