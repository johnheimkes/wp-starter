<?php

namespace Starter\App\Fields\Layouts;

use Extended\ACF\Fields\ColorPicker;
use Extended\ACF\Fields\RadioButton;
use Extended\ACF\Fields\Group;
use Extended\ACF\Fields\Layout;
use Extended\ACF\Fields\PageLink;
use Extended\ACF\Fields\Repeater;
use Extended\ACF\Fields\WysiwygEditor;
use Extended\ACF\Fields\Text;

/**
 * Class ContentColumns
 *
 * @package Starter\App\Fields\Layouts
 */
class ContentColumns extends Layouts
{
    /**
     * Defines fields for this layout.
     *
     * @return object
     */
    public function fields()
    {
        return apply_filters(
            'starter/layout/content-columns',
            Layout::make(__('Content Columns', 'wp-starter'))
                  ->layout('block')
                  ->fields([
                      $this->contentTab(),
                      Text::make(__('Headline', 'wp-starter')),
                      Text::make(__('Subheading', 'wp-starter')),
                      Group::make(__('Button', 'wp-starter'))
                           ->layout('table')
                           ->fields([
                               Text::make(__('Title', 'wp-starter')),
                               PageLink::make(__('Link', 'wp-starter'))
                                       ->allowNull(),
                           ]),
                      Repeater::make('Column')
                              ->instructions(__('Add up to four (4) columns containing text or image', 'wp-starter'))
                              ->fields([
                                  WysiwygEditor::make(__('Content', 'wp-starter'))
                                               ->mediaUpload(true)
                                               ->toolbar('simple')
                                               ->required(),
                              ])
                              ->buttonLabel(__('Add Column', 'wp-starter'))
                              ->layout('block')
                              ->max(4)
                              ->required(),
                      $this->optionsTab(),
                      ColorPicker::make(__('Background Color', 'wp-starter'))
                                 ->defaultValue('#ffffff'),
                      RadioButton::make(__('Header Alignment', 'wp-starter'))
                                 ->instructions(__('Alignment of Headline, Subheading and Button', 'wp-starter'))
                                 ->choices([
                                     'left'   => 'Left',
                                     'center' => 'Center',
                                     'right'  => 'Right'
                                 ])
                                 ->defaultValue('left')
                  ])
        );
    }
}
