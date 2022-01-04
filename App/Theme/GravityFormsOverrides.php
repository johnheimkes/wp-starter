<?php

namespace CW\App\Theme;

use CW\App\Interfaces\WordPressHooks;

/**
 * Class GravityFormsOverrides
 *
 * @package CW\App\Theme
 */
class GravityFormsOverrides implements WordPressHooks
{

    public function addHooks()
    {
        add_filter('gform_submit_button', [$this, 'changeSubmitButtonElement'], 10, 2);
    }

    /**
     * Change Gravity Forms submit button from <input> to <button>
     *
     * @param $button
     * @param $form
     *
     * @return string
     */
    public function changeSubmitButtonElement($button, $form): string
    {
        return "<button class='btn btn--default gform_button' id='gform_submit_button_{$form['id']}'>Submit <i class='bi bi-arrow-right'></i></button>";
    }
}
