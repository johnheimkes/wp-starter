<?php

namespace CW\App\Fields\FieldGroups;

use CW\App\Fields\Layouts\ContentArea;
use CW\App\Fields\Layouts\ContentColumns;
use CW\App\Fields\Layouts\Hero;
use CW\App\Fields\Layouts\Image;
use WordPlate\Acf\Location;
use WordPlate\Acf\Fields\FlexibleContent;

/**
 * Class PageBuilderFieldGroup
 *
 * @package CW\App\Fields\PageBuilderFieldGroup
 */
class PageBuilderFieldGroup extends RegisterFieldGroups
{
    /**
     * Register Field Group via Wordplate
     */
    public function registerFieldGroup()
    {
        register_extended_field_group([
            'title'    => __('Page Builder', 'cw-starter'),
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
        return apply_filters('cw/field-group/page-builder/fields', [
            FlexibleContent::make(__('Modules', 'cw-starter'))
                           ->buttonLabel(__('Add Module', 'cw-starter'))
                           ->layouts([
                               (new ContentArea())->fields(),
                               (new ContentColumns())->fields(),
                               (new Hero())->fields(),
                               (new Image())->fields(),
                           ])
        ]);
    }
}
