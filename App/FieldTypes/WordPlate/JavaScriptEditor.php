<?php

/**
 * JavaScriptEditor WordPlate Field class.
 *
 * This is to make the custom ACF javascript_editor field type
 * available for use with WordPlate\Acf.
 *
 * @package CW\App\FieldTypes\WordPlate
 */

namespace CW\App\FieldTypes\WordPlate;

use WordPlate\Acf\Fields\Settings\ConditionalLogic;
use WordPlate\Acf\Fields\Settings\DefaultValue;
use WordPlate\Acf\Fields\Settings\Instructions;
use WordPlate\Acf\Fields\Settings\Required;
use WordPlate\Acf\Fields\Settings\Wrapper;
use WordPlate\Acf\Fields\Field;

class JavaScriptEditor extends Field
{
    use ConditionalLogic;
    use DefaultValue;
    use Instructions;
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
