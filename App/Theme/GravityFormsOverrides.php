<?php

namespace Starter\App\Theme;

use Starter\App\Interfaces\WordPressHooks;

/**
 * Class GravityFormsOverrides
 *
 * @package Starter\App\Theme
 */
class GravityFormsOverrides implements WordPressHooks
{
    public function addHooks()
    {
        add_filter('gform_submit_button', [$this, 'changeSubmitButtonElement'], 10, 2);
    }

    /**
     * Change Gravity Forms submit button from <input> to <button>,
     * styled like the theme's core buttons.
     *
     * @param $button
     * @param $form
     *
     * @return string
     */
    public function changeSubmitButtonElement($button, $form): string
    {
        return sprintf(
            '<button type="submit" class="gform_button button wp-element-button" id="gform_submit_button_%1$s">%2$s</button>',
            esc_attr($form['id']),
            esc_html($form['button']['text'] ?? __('Submit', 'wp-starter'))
        );
    }
}
