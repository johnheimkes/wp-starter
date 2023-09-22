<?php

namespace Starter\App\Fields\FieldGroups;

use Starter\App\Fields\Layouts\ContentArea;
use Starter\App\Fields\Layouts\ContentColumns;
use Starter\App\Fields\Layouts\Hero;
use Starter\App\Fields\Layouts\Image;
use Extended\ACF\Location;
use Extended\ACF\Fields\FlexibleContent;

/**
 * Class PageBuilderFieldGroup
 *
 * @package Starter\App\Fields\PageBuilderFieldGroup
 */
class PageBuilderFieldGroup extends RegisterFieldGroups
{
    /**
     * Register Field Group via Wordplate
     */
    public function registerFieldGroup()
    {
        register_extended_field_group([
            'title'    => __('Page Builder', 'wp-starter'),
            'fields'   => $this->getFields(),
            'location' => [
                Location::where('page_template', 'templates/page-builder.php')
            ],
            'style'    => 'default'
        ]);
    }

    /**
     * Register the fields that will be available to this Field Group.
     *
     * @return array
     */
    public function getFields()
    {
        return apply_filters('starter/field-group/page-builder/fields', [
            FlexibleContent::make(__('Modules', 'wp-starter'))
                           ->buttonLabel(__('Add Module', 'wp-starter'))
                           ->layouts([
                               (new ContentArea())->fields(),
                               (new ContentColumns())->fields(),
                               (new Hero())->fields(),
                               (new Image())->fields(),
                           ])
        ]);
    }
}
