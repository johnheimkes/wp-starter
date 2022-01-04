<?php

namespace CW\App\Fields\FieldGroups;

use CW\App\Fields\Layouts\Brands;
use CW\App\Fields\Layouts\MarketingCalendly;
use CW\App\Fields\Layouts\ContentArea;
use CW\App\Fields\Layouts\ContentColumns;
use CW\App\Fields\Layouts\DedicatedSupport;
use CW\App\Fields\Layouts\FaqBlock;
use CW\App\Fields\Layouts\FiftyFifty;
use CW\App\Fields\Layouts\FullWidthImage;
use CW\App\Fields\Layouts\GoodSamPark;
use CW\App\Fields\Layouts\Hero;
use CW\App\Fields\Layouts\HomeFiftyFifty;
use CW\App\Fields\Layouts\Image;
use CW\App\Fields\Layouts\LargeCarousel;
use CW\App\Fields\Layouts\MarketingNumbers;
use CW\App\Fields\Layouts\OurServices;
use CW\App\Fields\Layouts\PrintSolution;
use CW\App\Fields\Layouts\ReportingFeatures;
use CW\App\Fields\Layouts\SmallCarousel;
use CW\App\Fields\Layouts\Testimonials;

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
                Location::if('page_template', 'templates/page-builder.php')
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
                               (new Brands())->fields(),
                               (new ContentArea())->fields(),
                               (new ContentColumns())->fields(),
                               (new DedicatedSupport())->fields(),
                               (new FaqBlock())->fields(),
                               (new FiftyFifty())->fields(),
                               (new FullWidthImage())->fields(),
                               (new GoodSamPark())->fields(),
                               (new Hero())->fields(),
                               (new HomeFiftyFifty())->fields(),
                               (new Image())->fields(),
                               (new LargeCarousel())->fields(),
                               (new MarketingCalendly())->fields(),
                               (new MarketingNumbers())->fields(),
                               (new OurServices())->fields(),
                               (new PrintSolution())->fields(),
                               (new ReportingFeatures())->fields(),
                               (new SmallCarousel())->fields(),
                               (new Testimonials())->fields(),
                           ])
        ]);
    }
}
