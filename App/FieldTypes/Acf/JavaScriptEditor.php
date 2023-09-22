<?php

/**
 * JavaScriptEditor ACF Field class.
 *
 * This is to register a javascript_editor field type
 * with Advanced Custom Fields Pro v5.
 * This extends ACF Core's acf_field class,
 * so the signatures must match the parent class.
 *
 * @package Starter\App\FieldTypes\Acf
 */

namespace Starter\App\FieldTypes\Acf;

use acf_field;

use function acf_register_field_type;

// phpcs:disable PSR1.Methods.CamelCapsMethodName.NotCamelCaps -- Extending acf_field class, we have no control over their method names.

/**
 * JavaScriptEditor ACF Field Type class.
 *
 * Construct on the `acf/include_field_types` hook (ACF 5).
 *
 * Adds a new JavaScript Editor field type to ACF.
 */
class JavaScriptEditor extends acf_field
{
    /**
     * Single word, no spaces.
     *
     * Underscores allowed.
     *
     * @var string
     */
    public $name = '';

    /**
     * Multiple words, can include spaces.
     *
     * Visible when selecting a field type.
     *
     * @var string|void
     */
    public $label = '';

    /**
     * Category of the field type.
     *
     * basic | content | choice | relational | jquery | layout | CUSTOM GROUP NAME
     *
     * @var string
     */
    public $category = '';

    /**
     * Array of default settings which are merged into the field object.
     *
     * These are used later in settings
     *
     * @var array|int[]
     */
    public $defaults = [];

    /**
     * Array of strings that are used in JavaScript.
     *
     * This allows JS strings to be translated in PHP
     * and loaded via "var message = acf._e('FIELD_NAME', 'error');".
     *
     * @var array
     */
    public $l10n = [];

    /**
     * Presumably whether this is or is not a private field type.
     * Poorly documented in ACF.
     *
     * @var bool
     */
    public $public = true;

    /**
     * This function will initialize the field type.
     *
     * @param $settings
     */
    public function __construct()
    {
        $this->label    = __('JavaScript Editor', 'wp-starter');
        $this->name     = 'javascript_editor';
        $this->category = 'content';
        $this->defaults = [
            'mode'  => 'javascript',
            'theme' => 'default',
            'rows'  => '16',
            'cols'  => '20',
            'class' => 'acf-code-field-box',
        ];
        parent::__construct();
    }

    /**
     * Create the HTML interface for your field.
     *
     * @param array $field An array holding all the field's data.
     *
     * @return void
     */
    public function render_field(array $field): void
    {

        $keys = [
            'id',
            'class',
            'name',
            'rows',
            'cols',
            'mode',
            'theme',
            'placeholder',
        ];

        $attrs = wp_array_slice_assoc(
            $field,
            $keys
        );

        ?>

        <textarea <?php echo acf_esc_attrs($attrs); ?>><?php echo (isset($field['value'])) ? esc_textarea($field['value']) : ''; ?></textarea>

        <?php
    }

    /**
     * Create extra settings for your field. These are visible when editing a field.
     *
     * The value of $field['name'] can be used (like bellow) to save extra data to the $field
     *
     * @param array $field An array holding all the field's data.
     *
     * @return void
     */
    public function render_field_settings(array $field): void
    {
        acf_render_field_setting(
            $field,
            [
                'label'        => __('Default Value', 'wp-starter'),
                'instructions' => __('Appears when creating a new post', 'wp-starter'),
                'type'         => 'textarea',
                'name'         => 'default_value',
            ]
        );

        acf_render_field_setting(
            $field,
            [
                'label'        => __('Placeholder Text', 'wp-starter'),
                'instructions' => __('Appears within the input', 'wp-starter'),
                'type'         => 'text',
                'name'         => 'placeholder',
            ]
        );

        acf_render_field_setting(
            $field,
            [
                'label'        => __('Rows', 'wp-starter'),
                'instructions' => __('Sets the editor height', 'wp-starter'),
                'type'         => 'number',
                'name'         => 'rows',
                'placeholder'  => 16,
            ]
        );
    }

    /**
     * This action is called in the admin_enqueue_scripts action on the edit screen where your field is created.
     *
     * Use this action to add CSS + JavaScript to assist your render_field() action.
     *
     * @return void
     */
    public function input_admin_enqueue_scripts(): void
    {
        wp_enqueue_style('wp-codemirror');

        $settings = wp_enqueue_code_editor(
            [
                'type' => 'text/html',
            ]
        );

        if (false === $settings) {
            return;
        }

        wp_enqueue_script(
            'acf-input-code-field-input',
            STARTER_THEME_PATH_URL . 'assets/js/admin/input.js',
            [
                'code-editor',
                'jquery',
            ],
            filemtime(STARTER_THEME_DIR . 'assets/js/admin/input.js')
        );
    }
}
