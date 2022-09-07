<?php

namespace CW\App\Fields\FieldGroups;

use CW\App\Fields\Options\AdditionalScripts;
use CW\App\Fields\Options\Branding;
use CW\App\Fields\Options\Footer;
use WordPlate\Acf\Location;

/**
 * Class SiteOptionsFieldGroup
 *
 * @package CW\App\Fields\SiteOptionsFieldGroup
 */
class SiteOptionsFieldGroup extends RegisterFieldGroups
{
    /**
     * Register Field Group via Wordplate
     */
    public function registerFieldGroup()
    {
        register_extended_field_group([
            'title'    => __('Site Options', 'cw-starter'),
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
            'cw/field-group/site-options/fields',
            array_merge(
                (new AdditionalScripts())->fields(),
                (new Branding())->fields(),
                (new Footer())->fields()
            )
        );
    }
}
