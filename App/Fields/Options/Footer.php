<?php

namespace CW\App\Fields\Options;

use WordPlate\Acf\Fields\Group;
use WordPlate\Acf\Fields\Tab;
use WordPlate\Acf\Fields\Image;
use WordPlate\Acf\Fields\Text;
use WordPlate\Acf\Fields\Textarea;
use WordPlate\Acf\Fields\Url;

/**
 * Class Footer
 *
 * @package CW\App\Fields\Options
 */
class Footer
{
    /**
     * Defines fields used within Options tab.
     *
     * @return array
     */
    public function fields()
    {
        return apply_filters(
            'cw/options/footer',
            [
                Tab::make('Footer')
                   ->placement('left'),
                Image::make('Footer Logo')
                     ->returnFormat('array'),
                Text::make(__('Phone', 'cw-starter'))
                    ->wrapper([
                        'width' => '50'
                    ]),
                Text::make(__('Email', 'cw-starter'))
                    ->wrapper([
                        'width' => '50'
                    ]),
                Group::make(__('Socials', 'cw-starter'))
                     ->fields([
                         Url::make('Facebook URL')
                            ->wrapper([
                                'width' => '50'
                            ]),
                         Url::make('Twitter URL')
                            ->wrapper([
                                'width' => '50'
                            ]),
                         Url::make('Pinterest URL')
                            ->wrapper([
                                'width' => '50'
                            ]),
                         Url::make('Instagram URL')
                            ->wrapper([
                                'width' => '50'
                            ])
                     ]),
                Textarea::make('Copyright')
                        ->instructions('Symbol and year are already included in template. Only enter everything after'),
            ]
        );
    }
}
