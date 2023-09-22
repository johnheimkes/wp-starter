<?php

namespace Starter\App\Fields\Layouts;

use Extended\ACF\Fields\File;
use Extended\ACF\Fields\Group;
use Extended\ACF\Fields\Image;
use Extended\ACF\Fields\Layout;
use Extended\ACF\Fields\PageLink;
use Extended\ACF\Fields\Text;
use Extended\ACF\Fields\Textarea;

/**
 * Class Hero
 *
 * @package Starter\App\Fields\Layouts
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
            'starter/layout/hero',
            Layout::make(__('Hero', 'wp-starter'))
                  ->layout('block')
                  ->fields([
                      $this->contentTab(),
                      Text::make(__('Headline', 'wp-starter')),
                      Textarea::make(__('Subheading', 'wp-starter'))
                              ->rows(2),
                      Group::make(__('Button', 'wp-starter'))
                           ->layout('table')
                           ->fields([
                               Text::make(__('Title', 'wp-starter')),
                               PageLink::make(__('Link', 'wp-starter'))
                                       ->allowNull(),
                           ]),
                      $this->optionsTab(),
                      Group::make(__('Background', 'wp-starter'))
                           ->layout('block')
                           ->fields([
                               Image::make(__('Image', 'wp-starter')),
                               File::make(__('Video File', 'wp-starter'))
                                   ->instructions(__('If video is to be uploaded, add the MP4 file here', 'wp-starter'))
                                   ->mimeTypes(['mp4']),
                               Text::make(__('Video URL', 'wp-starter'))
                                   ->instructions(__('If video is from S3, paste URL here', 'wp-starter')),
                           ])
                  ])
        );
    }
}
