<?php

namespace Starter\App\Fields\FieldGroups;

use Starter\App\Fields\Options\AdditionalScripts;
use Starter\App\Fields\Options\Branding;
use Starter\App\Fields\Options\Footer;
use Extended\ACF\Location;

/**
 * Class SiteOptionsFieldGroup
 *
 * @package Starter\App\Fields\SiteOptionsFieldGroup
 */
class SiteOptionsFieldGroup extends RegisterFieldGroups
{
    /**
     * Register Field Group via Wordplate
     */
    public function registerFieldGroup()
    {
        register_extended_field_group([
            'title'    => __('Site Options', 'wp-starter'),
            'fields'   => $this->getFields(),
            'location' => [
                Location::where('options_page', 'theme-general-options')
            ],
            'style' => 'default'
        ]);
    }

    /**
     * Register the fields that will be available to this Field Group.
     *
     * @return array
     */
    public function getFields()
    {
        return apply_filters(
            'starter/field-group/site-options/fields',
            array_merge(
                (new AdditionalScripts())->fields(),
                (new Branding())->fields(),
                (new Footer())->fields()
            )
        );
    }
}
