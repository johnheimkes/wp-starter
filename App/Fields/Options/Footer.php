<?php

namespace Starter\App\Fields\Options;

use Extended\ACF\Fields\Group;
use Extended\ACF\Fields\Tab;
use Extended\ACF\Fields\Image;
use Extended\ACF\Fields\Text;
use Extended\ACF\Fields\Textarea;
use Extended\ACF\Fields\Url;

/**
 * Class Footer
 *
 * @package Starter\App\Fields\Options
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
            'starter/options/footer',
            [
                Tab::make('Footer')
                   ->placement('left'),
                Image::make('Footer Logo')
                     ->returnFormat('array'),
                Text::make(__('Phone', 'wp-starter'))
                    ->wrapper([
                        'width' => '50'
                    ]),
                Text::make(__('Email', 'wp-starter'))
                    ->wrapper([
                        'width' => '50'
                    ]),
                Group::make(__('Socials', 'wp-starter'))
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
