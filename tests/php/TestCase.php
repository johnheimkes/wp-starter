<?php

declare(strict_types=1);

namespace StarterTests;

/**
 * Base test case: WordPress is already loaded (tests/php/run.php runs under
 * WP-CLI). Restores options, filters and the current user after each test.
 */
abstract class TestCase extends \PHPUnit\Framework\TestCase
{
    /** @var array<string, mixed> Option values to restore. */
    private array $savedOptions = [];

    /** @var array<int, array{string, callable, int}> Filters added by the test. */
    private array $addedFilters = [];

    private int $savedUser = 0;

    protected function setUp(): void
    {
        parent::setUp();
        $this->savedUser = get_current_user_id();
    }

    protected function tearDown(): void
    {
        foreach ($this->savedOptions as $name => $value) {
            false === $value ? delete_option($name) : update_option($name, $value);
        }

        foreach ($this->addedFilters as [$hook, $callback, $priority]) {
            remove_filter($hook, $callback, $priority);
        }

        wp_set_current_user($this->savedUser);
        $this->savedOptions = [];
        $this->addedFilters = [];
        parent::tearDown();
    }

    /** Set an option for this test only. */
    protected function setOption(string $name, mixed $value): void
    {
        if (! array_key_exists($name, $this->savedOptions)) {
            $this->savedOptions[$name] = get_option($name);
        }

        null === $value ? delete_option($name) : update_option($name, $value);
    }

    /** Add a filter for this test only. */
    protected function addFilter(string $hook, callable $callback, int $priority = 10, int $args = 1): void
    {
        add_filter($hook, $callback, $priority, $args);
        $this->addedFilters[] = [$hook, $callback, $priority];
    }

    /** Sign in as a (new) user with the given role for this test. */
    protected function actAs(string $role): void
    {
        $login = 'starter_test_' . $role;
        $user  = get_user_by('login', $login);
        $id    = $user ? $user->ID : wp_insert_user([
            'user_login' => $login,
            'user_pass'  => wp_generate_password(),
            'user_email' => $login . '@example.com',
            'role'       => $role,
        ]);

        wp_set_current_user((int) $id);
    }
}
