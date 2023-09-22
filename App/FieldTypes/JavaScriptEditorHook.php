<?php

/**
 * JavaScriptEditorHook class file.
 *
 * @package Starter\App\FieldTypes
 */

namespace Starter\App\FieldTypes;

use Starter\App\FieldTypes\Acf\JavaScriptEditor;
use Starter\App\Interfaces\WordPressHooks;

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
