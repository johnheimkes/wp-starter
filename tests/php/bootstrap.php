<?php

/**
 * PHPUnit bootstrap. WordPress is already loaded: tests/php/run.php runs under
 * WP-CLI, so WordPress's globals behave as they do on a real request.
 *
 * @package Starter
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite -- CLI message.
    fwrite(STDERR, "Run the PHP tests through WP-CLI: wp eval-file tests/php/run.php --path=/path/to/wordpress\n");
    exit(1);
}

require_once __DIR__ . '/TestCase.php';
