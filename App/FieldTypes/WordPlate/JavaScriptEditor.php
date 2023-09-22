<?php

/**
 * JavaScriptEditor WordPlate Field class.
 *
 * This is to make the custom ACF javascript_editor field type
 * available for use with Extended\ACF.
 *
 * @package Starter\App\FieldTypes\WordPlate
 */

namespace Starter\App\FieldTypes\WordPlate;

use Extended\ACF\Fields\Settings\ConditionalLogic;
use Extended\ACF\Fields\Settings\DefaultValue;
use Extended\ACF\Fields\Settings\Instructions;
use Extended\ACF\Fields\Settings\Placeholder;
use Extended\ACF\Fields\Settings\Required;
use Extended\ACF\Fields\Settings\Wrapper;
use Extended\ACF\Fields\Field;

class JavaScriptEditor extends Field
{
    use ConditionalLogic;
    use DefaultValue;
    use Instructions;
    use Placeholder;
    use Required;
    use Wrapper;

    /**
     * The Field Type.
     *
     * @var string|null
     */
    protected ?string $type = 'javascript_editor';

    /**
     * Rows method.
     *
     * @param int $rows
     *
     * @return static
     */
    public function rows(int $rows): static
    {
        $this->settings['rows'] = $rows;

        return $this;
    }
}
