<?php

/**
 * JavaScriptEditorHook class file.
 *
 * @package CW\App\FieldTypes
 */

namespace CW\App\FieldTypes;

use CW\App\FieldTypes\Acf\JavaScriptEditor;
use CW\App\Interfaces\WordPressHooks;

/**
 * Class JavaScriptEditorHook
 *
 * Interface with the theme's Init function.
 */
class JavaScriptEditorHook implements WordPressHooks
{
    /**
     * Add class hooks.
     */
    public function addHooks()
    {
        add_action(
            'acf/include_field_types',
            function () {
                new JavaScriptEditor();
            }
        );
    }
}
