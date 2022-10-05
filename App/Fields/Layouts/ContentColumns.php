<?php

namespace CW\App\Fields\Layouts;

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
 * @package CW\App\Fields\Layouts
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
            'cw/layout/content-columns',
            Layout::make(__('Content Columns', 'cw-starter'))
                  ->layout('block')
                  ->fields([
                      $this->contentTab(),
                      Text::make(__('Headline', 'cw-starter')),
                      Text::make(__('Subheading', 'cw-starter')),
                      Group::make(__('Button', 'cw-starter'))
                           ->layout('table')
                           ->fields([
                               Text::make(__('Title', 'cw-starter')),
                               PageLink::make(__('Link', 'cw-starter'))
                                       ->allowNull(),
                           ]),
                      Repeater::make('Column')
                              ->instructions(__('Add up to four (4) columns containing text or image', 'cw-starter'))
                              ->fields([
                                  WysiwygEditor::make(__('Content', 'cw-starter'))
                                               ->mediaUpload(true)
                                               ->toolbar('simple')
                                               ->required(),
                              ])
                              ->buttonLabel(__('Add Column', 'cw-starter'))
                              ->layout('block')
                              ->max(4)
                              ->required(),
                      $this->optionsTab(),
                      ColorPicker::make(__('Background Color', 'cw-starter'))
                                 ->defaultValue('#ffffff'),
                      RadioButton::make(__('Header Alignment', 'cw-starter'))
                                 ->instructions(__('Alignment of Headline, Subheading and Button', 'cw-starter'))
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
