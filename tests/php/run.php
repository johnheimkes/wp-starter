<?php

/**
 * Runs the PHP tests inside a WordPress install that has the theme and the
 * plugin active. WP-CLI loads WordPress first, then this starts PHPUnit:
 *
 *   composer install
 *   wp eval-file tests/php/run.php --path=/path/to/wordpress
 *
 * The tests create a few users and change options, restoring the options
 * afterwards. Use a test or development site, never a live one.
 *
 * @package Starter
 */

declare(strict_types=1);

$root = dirname(__DIR__, 2);

require_once $root . '/vendor/autoload.php';

$code = (new PHPUnit\TextUI\Application())->run([
    'phpunit',
    '--configuration',
    $root . '/phpunit.xml.dist',
]);

exit($code);
