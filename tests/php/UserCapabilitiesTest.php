<?php

declare(strict_types=1);

namespace StarterTests;

use StarterCore\Admin\UserCapabilities;

final class UserCapabilitiesTest extends TestCase
{
    public function testEditorsCanEditMenus(): void
    {
        $this->actAs('editor');

        $this->assertTrue(current_user_can(UserCapabilities::CAP));
    }

    public function testAuthorsCannotEditMenus(): void
    {
        $this->actAs('author');

        $this->assertFalse(current_user_can(UserCapabilities::CAP));
    }

    public function testTheCapabilityIsNotSavedOnTheRole(): void
    {
        get_role('editor')->add_cap(UserCapabilities::CAP);
        $this->setOption(UserCapabilities::CLEANUP_OPTION, null);

        (new UserCapabilities())->removeStoredCapability();

        $this->assertFalse(get_role('editor')->has_cap(UserCapabilities::CAP));
    }

    public function testRolesCanBeFiltered(): void
    {
        $this->addFilter('starter/theme_options_roles', static fn () => []);
        $this->actAs('editor');

        $this->assertFalse(current_user_can(UserCapabilities::CAP));
    }
}
