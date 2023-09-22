<?php

namespace Starter\App;

use Starter\App\Fields\Options;
use Starter\App\Interfaces\WordPressHooks;
use DirectoryIterator;
use Throwable;

/**
 * Class Scripts
 *
 * @package Starter\App
 */
class Scripts implements WordPressHooks
{
    /**
     * The JS build directory path component.
     *
     * @var string
     */
    public const JS_DIR = 'build/js/';

    /**
     * The CSS build directory path component.
     *
     * @var string
     */
    public const CSS_DIR = 'build/css/';

    /**
     * Add class hooks.
     */
    public function addHooks()
    {
        add_action('wp_enqueue_scripts', [$this, 'enqueueScripts']);
        add_action('wp_enqueue_scripts', [$this, 'enqueueStyles']);
        add_action('wp_head', [$this, 'printAdditionalScripts']);
        add_action('wp_body_open', [$this, 'printAdditionalScripts']);
        add_action('wp_footer', [$this, 'printAdditionalScripts']);
    }

    /**
     * Load scripts for the front end.
     */
    public function enqueueScripts()
    {
        /**
         * wp_enqueue_script(
         * 'wp-starter-vendor',
         * get_stylesheet_directory_uri() . '/build/js/vendor.min.js',
         * ['jquery'],
         * THEME_VERSION,
         * true
         * );
         */

        try {
            $iterator = new DirectoryIterator(
                STARTER_THEME_DIR . self::JS_DIR
            );
        } catch (Throwable $e) {
            // Log error and return to prevent fatal error.
            error_log($e->getMessage());
            return;
        }

        foreach ($iterator as $file) {
            // Skip directories and files that don't have a .js extension.
            if (!$file->isFile() || 'js' !== $file->getExtension()) {
                continue;
            }

            $name_parts = explode('.', $file->getBasename());

            wp_enqueue_script(
                $name_parts[0],
                STARTER_THEME_PATH_URL . self::JS_DIR . $file->getFilename(),
                ['jquery'],
                $file->getMTime(),
                true
            );
        }

        wp_enqueue_script(
            'wp-starter-slick',
            'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js',
            [],
            false,
            true
        );


        if (is_singular() && comments_open() && get_option('thread_comments')) {
            wp_enqueue_script('comment-reply');
        }
    }

    /**
     * Load stylesheets for the front end.
     */
    public function enqueueStyles()
    {
        try {
            $iterator = new DirectoryIterator(
                STARTER_THEME_DIR . self::CSS_DIR
            );
        } catch (Throwable $e) {
            // Log error and return to prevent fatal error.
            error_log($e->getMessage());
            return;
        }

        foreach ($iterator as $file) {
            // Skip directories and files that don't have a .css extension.
            if (!$file->isFile() || 'css' !== $file->getExtension()) {
                continue;
            }

            $name_parts = explode('.', $file->getBasename());

            if ('editor' === $name_parts[0]) {
                continue;
            }

            wp_enqueue_style(
                $name_parts[0],
                STARTER_THEME_PATH_URL . self::CSS_DIR . $file->getFilename(),
                [],
                $file->getMTime()
            );
        }

        wp_enqueue_style(
            'bootstrap-icons',
            'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css'
        );

        wp_enqueue_style(
            'slick',
            'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css'
        );

        wp_enqueue_style(
            'slick-theme',
            'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css'
        );
    }

    /**
     * Print additonal scripts from theme options.
     *
     * @return void
     */
    public function printAdditionalScripts(): void
    {
        /**
         * Use the currently executing action
         * as a switch to get the appropriate option.
         */
        $action = current_action();

        switch ($action) {
            case 'wp_head':
                $option = 'head_scripts';
                break;
            case 'wp_body_open':
                $option = 'body_scripts';
                break;
            case 'wp_footer':
                $option = 'footer_scripts';
                break;
            default:
                $option = null;
        }

        if (null === $option) {
            return;
        }

        $script = Options::getSiteOption($option);

        if (empty($script)) {
            return;
        }

        echo $script;
    }
}
