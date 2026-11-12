<?php

declare(strict_types=1);

namespace StarterCore\Core;

/**
 * Interface Hooks provides a contract for classes that add WordPress hooks
 *
 * @package StarterCore\Core
 */
interface WordPressHooks
{
    public function addHooks(): void;
}
