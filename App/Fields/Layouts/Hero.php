<?php

namespace CW\App\Fields\Layouts;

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
 * @package CW\App\Fields\Layouts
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
            'cw/layout/hero',
            Layout::make(__('Hero', 'cw-starter'))
                  ->layout('block')
                  ->fields([
                      $this->contentTab(),
                      Text::make(__('Headline', 'cw-starter')),
                      Textarea::make(__('Subheading', 'cw-starter'))
                              ->rows(2),
                      Group::make(__('Button', 'cw-starter'))
                           ->layout('table')
                           ->fields([
                               Text::make(__('Title', 'cw-starter')),
                               PageLink::make(__('Link', 'cw-starter'))
                                       ->allowNull(),
                           ]),
                      $this->optionsTab(),
                      Group::make(__('Background', 'cw-starter'))
                           ->layout('block')
                           ->fields([
                               Image::make(__('Image', 'cw-starter')),
                               File::make(__('Video File', 'cw-starter'))
                                   ->instructions(__('If video is to be uploaded, add the MP4 file here', 'cw-starter'))
                                   ->mimeTypes(['mp4']),
                               Text::make(__('Video URL', 'cw-starter'))
                                   ->instructions(__('If video is from S3, paste URL here', 'cw-starter')),
                           ])
                  ])
        );
    }
}
