<?php

namespace CW\App\Theme;

use CW\App\Interfaces\WordPressHooks;
use WP_Role;

/**
 * Class UserCapabilities
 *
 * @package CW\App\Theme
 */
class UserCapabilities implements WordPressHooks
{
    public function addHooks()
    {
        add_action('admin_init', [$this, 'giveRolesThemeOptions']);
    }

    /**
     * Give certain user roles in array access to a limited Appearance menu.
     * This will allow Editors and SEO Managers to edit the nav menus.
     *
     * @return void
     */
    public function giveRolesThemeOptions(): void
    {
        $roles = [
            'editor',
            'wpseo_manager'
        ];

        foreach ($roles as $role_name) {
            $role = $this->getUserRole($role_name);

            if (is_null($role)) {
                continue;
            }

            $this->addThemeOptionsCapability($role);

            // remove Themes from the submenu.
            remove_submenu_page('themes.php', 'themes.php');

            // remove Customize from the options
            global $submenu;
            unset($submenu['themes.php'][6]);
        }
    }

    /**
     * Get the user role object.
     *
     * @param string $role
     *
     * @return WP_Role|null
     */
    private function getUserRole(string $role): ?WP_Role
    {
        return get_role($role);
    }

    /**
     * Add capability to the specific role.
     *
     * @param object $role
     *
     * @return void
     */
    private function addThemeOptionsCapability(object $role): void
    {
        $role->add_cap('edit_theme_options');
    }
}
