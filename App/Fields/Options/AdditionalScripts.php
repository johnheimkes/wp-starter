<?php

namespace Starter\App\Fields\Options;

use Starter\App\FieldTypes\WordPlate\JavaScriptEditor;
use Extended\ACF\Fields\Tab;

/**
 * Class MarketingJavaScript
 *
 * @package Starter\App\Fields\Options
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
            'starter/options/additional-scripts',
            [
                Tab::make('Additional Scripts')
                   ->placement('left'),
                JavaScriptEditor::make(__('Head Scripts', 'wp-starter'), 'head_scripts')
                        ->instructions(__('Embed additional Javascript snippets just before the closing head tag of your site. Code needs to be wrapped in script tags.', 'wp-starter'))
                        ->rows(12),
                JavaScriptEditor::make(__('Body Scripts', 'wp-starter'), 'body_scripts')
                        ->instructions(__('Embed additional Javascript snippets right after the opening body tag of your site. Code needs to be wrapped in script tags.', 'wp-starter'))
                        ->rows(12),
                JavaScriptEditor::make(__('Footer Scripts', 'wp-starter'), 'footer_scripts')
                        ->instructions(__('Embed additional Javascript snippets right before the closing body tag of your site. Code needs to be wrapped in script tags.', 'wp-starter'))
                        ->rows(12)
            ]
        );
    }
}
