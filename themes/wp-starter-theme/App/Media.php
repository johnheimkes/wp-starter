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
    /**
     * Add class hooks.
     *
     * SVG uploads moved to the companion plugin (starter-core). The unused
     * "blog" image size was removed in 5.9.0.
     */
    public function addHooks(): void
    {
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
    public static function getSvg(string $name = '', string $subdirectory = ''): false|string
    {
        $path = STARTER_THEME_DIR . 'assets/images/' . $subdirectory . $name . '.svg';

        if (! is_readable($path)) {
            return false;
        }

        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Not a remote URL, but a local file.
        return file_get_contents($path);
    }
}
