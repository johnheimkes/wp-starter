<?php

namespace Starter\App\Fields\FieldGroups;

use Starter\App\Interfaces\WordPressHooks;

/**
 * Class RegisterFieldGroups
 *
 * @package Starter\App\Fields
 */
abstract class RegisterFieldGroups implements WordPressHooks
{
    /**
     * Add class hooks.
     */
    public function addHooks()
    {
        add_action('after_setup_theme', [$this, 'registerFieldGroup']);
    }

    /**
     * Register Field Group via WordPlate
     */
    abstract public function registerFieldGroup();

    /**
     * Register the fields that will be available to this Field Group.
     *
     * @return array
     */
    abstract public function getFields();
}
