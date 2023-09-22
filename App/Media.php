<?php

namespace Starter\App;

use Starter\App\Interfaces\WordPressHooks;

/**
 * Class Media
 *
 * @package Starter\App
 */
class Media implements WordPressHooks
{
    public function __construct()
    {
        $this->addImageSizes();
    }

    /**
     * Add class hooks.
     */
    public function addHooks()
    {
        add_filter('upload_mimes', [$this, 'mimeTypes']);
        add_filter('wp_check_filetype_and_ext', [$this, 'checkFiletype'], 10, 4);
    }

    /**
     * Retrieve an image to represent an attachment and return the attachment object of the image
     *
     * @param $attachment_id
     *
     * @return object
     */
    public static function getAttachmentByID($attachment_id)
    {
        $attachment = acf_get_attachment($attachment_id);

        return (object)$attachment;
    }

    /**
     * Register new image sizes
     *
     * Use this method to register additional image sizes in the theme
     *
     * @since 1.0.1
     */
    public function addImageSizes()
    {
        add_image_size('blog', 340, 255, true);
    }

    /**
     * Get SVG file from [theme-slug]/assets/images/ directory.
     *
     * @param string $name <p>
     * Only the file name, minus .svg extension
     * example: "red-arrow"
     * </p>
     *
     * @param string $subdirectory <p>
     * $subdirectory should lead with folder name and end with a slash
     * example: "icons/arrows/"
     * </p>
     *
     * @return false|string
     */
    public static function getSvg(string $name = '', string $subdirectory = '')
    {
        $path = STARTER_THEME_DIR . 'assets/images/' . $subdirectory . $name . '.svg';

        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Not a remote URL, but a local file.
        return file_get_contents($path);
    }

    /**
     * Allow uploading of SVG file types within the WP Media Uploader.
     *
     * @param $data
     * @param $file
     * @param $filename
     * @param $mimes
     *
     * @return array
     */
    public function checkFiletype($data, $file, $filename, $mimes)
    {
        $filetype = wp_check_filetype($filename, $mimes);

        return [
            'ext'             => $filetype['ext'],
            'type'            => $filetype['type'],
            'proper_filename' => $data['proper_filename']
        ];
    }

    /**
     * Adds SVGs to array of allowed mime types and file extensions
     *
     * @param $mimes
     *
     * @return mixed
     */
    public function mimeTypes($mimes)
    {
        $mimes['svg'] = 'image/svg+xml';

        return $mimes;
    }
}
