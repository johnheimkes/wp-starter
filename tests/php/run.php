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
 * No strict_types declaration here: WP-CLI evaluates this file as code, where
 * one isn't allowed. The test files themselves declare it.
 *
 * @package Starter
 */

$root = dirname(__DIR__, 2);

require_once $root . '/vendor/autoload.php';

$code = (new PHPUnit\TextUI\Application())->run([
    'phpunit',
    '--configuration',
    $root . '/phpunit.xml.dist',
]);

exit($code);
