<?php

namespace CW\App\Fields\Layouts;

use WordPlate\Acf\Fields\File;
use WordPlate\Acf\Fields\Group;
use WordPlate\Acf\Fields\Image;
use WordPlate\Acf\Fields\Layout;
use WordPlate\Acf\Fields\PageLink;
use WordPlate\Acf\Fields\Text;
use WordPlate\Acf\Fields\Textarea;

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
                               PageLink::make(__('Button Link', 'cw-starter'))
                                       ->allowNull(),
                               Text::make(__('Page Anchor', 'cw-starter'))
                                   ->instructions(__('Add anchor name with hash. Add anchor name no hash in Marketing Calendly Module. When filled in, this will override the Button Link Field', 'cw-starter')),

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
