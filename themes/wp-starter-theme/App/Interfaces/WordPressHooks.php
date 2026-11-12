<?php

declare(strict_types=1);

namespace Starter\App\Interfaces;

/**
 * Interface Hooks provides a contract for classes that add WordPress hooks
 *
 * @package Starter\App\Interfaces
 */
interface WordPressHooks
{
    public function addHooks(): void;
}
