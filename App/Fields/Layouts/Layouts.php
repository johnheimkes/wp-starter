<?php

namespace Starter\App\Fields\Layouts;

use Starter\App\Fields\ACF;
use Extended\ACF\Fields\Tab;

/**
 * Class Layouts
 *
 * @package Starter\App\Fields\Layouts
 */
abstract class Layouts
{
    /**
     * Defines fields for layout.
     *
     * @return object
     */
    abstract public function fields();

    /**
     * Creates Content Tab Field.
     *
     * @return object
     */
    public function contentTab()
    {
        return Tab::make(__('Content', 'wp-starter'), 'content-tab')
            ->placement('left');
    }

    /**
     * Creates Options Tab Field.
     *
     * @return object
     */
    public function optionsTab()
    {
        return Tab::make(__('Options', 'wp-starter'), 'options-tab')
            ->placement('left');
    }
}
