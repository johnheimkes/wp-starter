<?php

namespace Starter\App\Fields;

use Starter\App\Interfaces\WordPressHooks;

/**
 * Class ACF
 *
 * @package Starter\App\Fields
 */
class ACF implements WordPressHooks
{
    /**
     * Add hooks.
     */
    public function addHooks()
    {
        // ACF field PHP exports will wrap text in the wp-starter text domain.
        add_filter('acf/settings/l10n_textdomain', function () {
            return 'wp-starter';
        });
    }

    /**
     * Custom db query for grabbing all post meta while excluding ACF field key rows
     *
     * @param $post_id
     *
     * @return bool|mixed
     */
    public static function getPostMeta(int $post_id, bool $strip_field_key_row = true): array
    {
        /**
         * @var array $post_meta
         */
        $post_meta = (array)get_post_meta(
            $post_id,
            '',
            true
        );

        return (array)self::transform(
            $post_meta,
            $strip_field_key_row
        );
    }

    /**
     * This function loops through Flexible Modules or Repeater Fields and compiles a multidimensional array
     * containing the field keys/values in the post meta.
     *
     * @param $selector
     * @param $meta
     *
     * @return mixed $modules
     */
    public static function getRowsLayout($selector = '', $meta = [])
    {
        $modules = [];
        if (! $selector || empty($meta[$selector])) {
            return $modules;
        }

        // check if this selector is a flexible module or a repeater row
        $counter = is_array($meta[$selector]) ? count($meta[$selector]) : $meta[$selector];

        for ($i = 0; $i < $counter; $i++) {
            $prefix = $selector . '_' . $i . '_';
            // Loop through meta and set selector rows into our array.
            foreach ($meta as $key => $value) {
                // check if our key matches the selector we need.
                if (strpos($key, $prefix) === 0) {
                    // strip the current key of its prefixed selector to clean up our return array.
                    $new_key = str_replace($prefix, '', $key);

                    // set our key and value.
                    $modules[$i][$new_key] = $value;
                }
            }
        }

        return $modules;
    }

    /**
     * Check for and return the selected key value from the array passed in.
     * A default return value can be passed if the key value does not exist.
     *
     * @param $selector
     * @param $data
     * @param string $default
     *
     * @return string
     */
    public static function getField($selector, $data, $default = '')
    {
        return ! empty($data[$selector]) ? $data[$selector] : $default;
    }

    /**
     * Check if the given "row" of a get_post_meta array is an ACF Field Key Row.
     *
     * ACF Field Key Rows have a meta key that begins with the string '_',
     * and a meta value that begins with the string 'field_'.
     *
     * Example post meta array structure of an ACF Field Key Row...
     *     $post_meta = [
     *         '_event_start_date' => [
     *             0 => 'field_7b36ee44',
     *         ],
     *     ];
     *
     * @param string $meta_key   A meta key string as returned by get_post_meta.
     * @param string $meta_value A meta value string as returned by get_post_meta.
     *
     * @return bool
     */
    public static function isAcfFieldKeyRow(string $meta_key, string $meta_value): bool
    {
        if (
            0 === strpos($meta_key, '_')
            && 0 === strpos($meta_value, 'field_')
        ) {
            return true;
        }

        return false;
    }

    /**
     * Transform the shape of a get_post_meta array, to that of the getPostMeta method.
     *
     * "Flattens" the meta value from a single member,
     * 0 indexed array, to the actual value.
     * Optionally removes ACF Field Key Rows from the return.
     *
     * This method does no validation on your input array,
     * it is assumed that you are passing in an appropriately shaped array
     * obtained via get_post_meta.
     *
     * Example post meta array structure...
     *     $post_meta = [
     *         'event_start_date'  => [
     *             0 => '20220812',
     *         ],
     *         'event_end_date'    => [
     *             0 => '20220814',
     *         ],
     *     ];
     *
     * Example transformed array structure...
     *     $transformed = [
     *         'event_start_date' => '20220812',
     *         'event_end_date'   => '20220814',
     *     ];
     *
     * @param array $post_meta           Array of meta as returned by get_post_meta.
     * @param bool  $strip_field_key_row Whether to remove ACF Field Key Rows.
     *
     * @return array The transformed array.
     */
    public static function transform(array $post_meta, bool $strip_field_key_row = true): array
    {
        if (empty($post_meta)) {
            return $post_meta;
        }

        $transformed = [];

        /**
         * @var string $meta_key   The post meta key.
         * @var array  $meta_value The post meta value array.
         */
        foreach ($post_meta as $meta_key => $meta_value) {
            // Maybe remove ACF Field Key Rows.
            if (
                true === $strip_field_key_row
                && is_string($meta_value[0])
                && self::isAcfFieldKeyRow($meta_key, $meta_value[0])
            ) {
                continue;
            }

            $transformed[$meta_key] = maybe_unserialize($meta_value[0]);
        }

        return $transformed;
    }
}
