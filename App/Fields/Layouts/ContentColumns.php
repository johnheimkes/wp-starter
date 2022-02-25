<?php

namespace CW\App\Fields\Layouts;

use WordPlate\Acf\Fields\ColorPicker;
use WordPlate\Acf\Fields\RadioButton;
use WordPlate\Acf\Fields\Group;
use WordPlate\Acf\Fields\Layout;
use WordPlate\Acf\Fields\PageLink;
use WordPlate\Acf\Fields\Repeater;
use WordPlate\Acf\Fields\WysiwygEditor;
use WordPlate\Acf\Fields\Text;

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
