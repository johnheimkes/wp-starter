<?php

declare(strict_types=1);

namespace StarterCore\Content;

use StarterCore\Core\WordPressHooks;

/**
 * Class Uploads
 *
 * Lets administrators upload SVG files to the Media Library (used for logos
 * and icons). Only users with `unfiltered_html` may upload them, because an SVG
 * can contain script. Uploaded SVGs are also cleaned (SvgSanitizer): scripts,
 * event handlers and external references are removed.
 *
 * Filter `starter/allow_svg_uploads` (bool) turns this off.
 *
 * @package StarterCore\Content
 */
class Uploads implements WordPressHooks
{
    /**
     * Add class hooks.
     */
    public function addHooks(): void
    {
        add_filter('upload_mimes', [$this, 'mimeTypes']);
        add_filter('wp_check_filetype_and_ext', [$this, 'checkFiletype'], 10, 4);
        add_filter('wp_handle_upload_prefilter', [$this, 'sanitizeUpload']);
        add_filter('wp_handle_sideload_prefilter', [$this, 'sanitizeUpload']);
    }

    /**
     * Clean an uploaded SVG before it is saved (see SvgSanitizer), or refuse
     * it when it can't be read as a safe SVG.
     *
     * Filter `starter/sanitize_svg_uploads` (bool) turns cleaning off.
     *
     * @param array $file Upload data from $_FILES.
     *
     * @return array
     */
    public function sanitizeUpload($file)
    {
        $file = (array) $file;
        $name = (string) ($file['name'] ?? '');
        $path = (string) ($file['tmp_name'] ?? '');

        if ('svg' !== strtolower(pathinfo($name, PATHINFO_EXTENSION)) || ! empty($file['error'])) {
            return $file;
        }

        if (! apply_filters('starter/sanitize_svg_uploads', true) || ! is_readable($path)) {
            return $file;
        }

        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local upload temp file.
        $clean = SvgSanitizer::sanitize((string) file_get_contents($path));

        if (null === $clean) {
            $file['error'] = __('This SVG file could not be read safely, so it was not uploaded. Re-export it from your design tool as a plain SVG.', 'starter-core');

            return $file;
        }

        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Local upload temp file.
        file_put_contents($path, $clean);
        $file['size'] = strlen($clean);

        return $file;
    }

    /**
     * Whether the current user may upload SVGs.
     */
    protected function allowed(): bool
    {
        return (bool) apply_filters('starter/allow_svg_uploads', current_user_can('unfiltered_html'));
    }

    /**
     * Add SVG to the allowed upload types.
     *
     * @param array $mimes Allowed mime types.
     *
     * @return array
     */
    public function mimeTypes($mimes)
    {
        if ($this->allowed()) {
            $mimes['svg'] = 'image/svg+xml';
        }

        return $mimes;
    }

    /**
     * WordPress can't detect the type of an SVG from its contents; trust the
     * extension for SVGs when uploads are allowed.
     *
     * @param array  $data     File data.
     * @param string $file     Full path to the file.
     * @param string $filename File name.
     * @param array  $mimes    Allowed mime types.
     *
     * @return array
     */
    public function checkFiletype($data, $file, $filename, $mimes)
    {
        if (! empty($data['ext']) && ! empty($data['type'])) {
            return $data;
        }

        if ($this->allowed() && 'svg' === strtolower(pathinfo((string) $filename, PATHINFO_EXTENSION))) {
            $data['ext']  = 'svg';
            $data['type'] = 'image/svg+xml';
        }

        return $data;
    }
}
