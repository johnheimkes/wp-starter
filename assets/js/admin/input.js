/* global _, acf, jQuery, wp */

/**
 * Register the javascript_editor with ACF's JS API,
 * and initialize wp.codeEditor (CodeMirror).
 *
 * @link https://www.advancedcustomfields.com/resources/javascript-api
 */

(function ($) {

  if (typeof acf === 'undefined') {
    return;
  }

  /**
   * Extend the acf.Field model for our javascript_editor custom field type.
   *
   * @link https://www.advancedcustomfields.com/resources/javascript-api/#models-extend
   */
  var JavaScriptEditor = acf.Field.extend(
    {
      /**
       * The field type name.
       *
       * @link https://www.advancedcustomfields.com/resources/javascript-api/#acf.field-type
       */
      type: 'javascript_editor',

      /**
       * Initialize wp.codeEditor (CodeMirror) on the input textarea.
       *
       * @link https://www.advancedcustomfields.com/resources/javascript-api/#models-initialize
       */
      initialize: function () {
        this.editor = wp.codeEditor.initialize(
          this.$input(),
          wp.codeEditor.defaultSettings
        );

        field = this;

        this.editor.codemirror.on('change', function () {
          field.editor.codemirror.save();
          field.$input().change();
        });
      },
    }
  );

  /**
   * Register this field type model.
   *
   * Needed for ACF to correctly select this model during initialization.
   */
  acf.registerFieldType(JavaScriptEditor);

})(jQuery);
