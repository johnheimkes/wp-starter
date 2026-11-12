<?php

declare(strict_types=1);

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
     *
     * SVG uploads moved to the companion plugin (wp-starter-core).
     */
    public function addHooks(): void
    {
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
}
