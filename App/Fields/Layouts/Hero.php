<?php

namespace JBH\App\Fields\Layouts;

use WordPlate\Acf\Fields\Link;
use WordPlate\Acf\Fields\Group;
use WordPlate\Acf\Fields\Image;
use WordPlate\Acf\Fields\Layout;
use WordPlate\Acf\Fields\Select;
use WordPlate\Acf\Fields\Wysiwyg;
use WordPlate\Acf\Fields\Textarea;
use WordPlate\Acf\Fields\ColorPicker;

/**
 * Class Hero
 *
 * @package JBH\App\Fields\Layouts
 */
class Hero extends Layouts
{
    /**
     * Defines fields for this layout.
     *
     * @return object
     */
    public function fields()
    {
        return apply_filters(
            'jbh/layout/hero',
            Layout::make(__('Hero', 'jbh-starter'))
                ->layout('block')
                ->fields([
                    $this->contentTab(),
                    Textarea::make(__('Headline', 'jbh-starter'))
                        ->rows(2),
                    Wysiwyg::make(__('Content', 'jbh-starter'))
                        ->mediaUpload(false),
                    Link::make(__('Button', 'jbh-starter'))
                        ->returnFormat('array'),
                    $this->optionsTab(),
                    Group::make(__('Background', 'jbh-starter'))
                        ->layout('block')
                        ->fields([
                            Image::make(__('Image', 'jbh-starter'))
                                ->previewSize('thumbnail'),
                            ColorPicker::make(__('Color', 'jbh-starter')),
                            Select::make(__('Repeat', 'jbh-starter'))
                                ->choices([
                                    'no-repeat' => __('No Repeat', 'jbh-starter'),
                                    'repeat'    => __('Repeat', 'jbh-starter'),
                                    'repeat-x'  => __('Repeat (X)', 'jbh-starter'),
                                    'repeat-y'  => __('Repeat (Y)', 'jbh-starter'),
                                ])
                                ->defaultValue('no-repeat')
                                ->returnFormat('value')
                                ->wrapper([
                                    'width' => '33.33'
                                ]),
                            Select::make(__('Position', 'jbh-starter'))
                                ->choices([
                                    'left top'      => __('Left / Top', 'jbh-starter'),
                                    'left center'   => __('Left / Center', 'jbh-starter'),
                                    'left bottom'   => __('Left / Bottom', 'jbh-starter'),
                                    'right top'     => __('Right / Top', 'jbh-starter'),
                                    'right center'  => __('Right / Center', 'jbh-starter'),
                                    'right bottom'  => __('Right / Bottom', 'jbh-starter'),
                                    'center top'    => __('Center / Top', 'jbh-starter'),
                                    'center center' => __('Center / Center', 'jbh-starter'),
                                    'center bottom' => __('Center / Bottom', 'jbh-starter'),
                                ])
                                ->defaultValue('center center')
                                ->returnFormat('value')
                                ->wrapper([
                                    'width' => '33.33'
                                ]),
                            Select::make(__('Size', 'jbh-starter'))
                                ->choices([
                                    'auto auto' => __('Auto', 'jbh-starter'),
                                    'cover'     => __('Cover', 'jbh-starter'),
                                    'contain'   => __('Contain', 'jbh-starter'),
                                    'inherit'   => __('Inherit', 'jbh-starter'),
                                ])
                                ->defaultValue('cover')
                                ->returnFormat('value')
                                ->wrapper([
                                    'width' => '33.33'
                                ]),
                        ])
                ])
        );
    }
}
