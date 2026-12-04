<?php

declare(strict_types=1);

namespace StarterCore\Admin;

use StarterCore\Core\WordPressHooks;
use WP_Admin_Bar;
use WP_Role;
use WP_User;

/**
 * Class UserCapabilities
 *
 * @package StarterCore\Admin
 */
class UserCapabilities implements WordPressHooks
{
    /**
     * The capability we are adding for the roles.
     *
     * @var string
     */
    public const CAP = 'edit_theme_options';

    /**
     * Array of roles to add nav menu editing caps to.
     *
     * @var string[]
     */
    public $roles = [
        'editor',
        'wpseo_manager',
    ];

    /**
     * Add class hooks.
     */
    public function addHooks(): void
    {
        add_action('admin_init', [$this, 'giveRolesThemeOptions']);
        add_action('admin_menu', [$this, 'removeSubMenuPages']);
        add_action('wp_before_admin_bar_render', [$this, 'removeCustomizeFromAdminBar']);
        add_action('after_setup_theme', [$this, 'hideAdminBar']);
    }

    /**
     * Give certain user roles in array access to a limited Appearance menu.
     * This will allow Editors and SEO Managers to edit the nav menus.
     *
     * @return void
     */
    public function giveRolesThemeOptions(): void
    {
        foreach ($this->roles as $role_name) {
            $role = $this->getUserRole($role_name);

            if (is_null($role)) {
                continue;
            }

            if (! $role->has_cap(self::CAP)) {
                $this->addThemeOptionsCapability($role);
            }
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
        $role->add_cap(self::CAP);
    }

    /**
     * Remove the Themes and Customize submenus for specific roles.
     *
     * @return void
     * @global array $submenu
     *
     */
    public function removeSubMenuPages(): void
    {
        // Not worried about users who do not have this cap.
        if (! current_user_can(self::CAP)) {
            return;
        }

        if (! $this->shouldRemoveCustomizer()) {
            return;
        }

        global $submenu;

        if (! isset($submenu['themes.php'])) {
            return;
        }

        // Avoid hardcoding index number, it can change.
        foreach ($submenu['themes.php'] as $index => $menu_item) {
            // Remove Customize submenu.
            if (count(array_intersect(['Customize', 'customize'], $menu_item))) {
                unset($submenu['themes.php'][$index]);
            }
        }

        // Remove Themes submenu.
        remove_submenu_page(
            'themes.php',
            'themes.php'
        );
    }

    /**
     * Remove Customize from the front facing Admin Bar.
     *
     * @return void
     * @global WP_Admin_Bar $wp_admin_bar
     *
     */
    public function removeCustomizeFromAdminBar(): void
    {
        // Not worried about users who do not have this cap.
        if (! current_user_can(self::CAP)) {
            return;
        }

        if (! $this->shouldRemoveCustomizer()) {
            return;
        }

        global $wp_admin_bar;

        $wp_admin_bar->remove_menu('customize');
    }

    /**
     * Determine if the current user should not see the Customizer menu options.
     *
     * @return bool
     */
    protected function shouldRemoveCustomizer(): bool
    {
        /**
         * The current logged in user object.
         *
         * @var WP_User $user
         */
        $user = wp_get_current_user();

        return (bool)count(array_intersect($this->roles, $user->roles));
    }

    /**
     * Hide the front-end admin bar for everyone but administrators.
     *
     * Filter `starter/show_admin_bar` (bool) to change who sees it.
     */
    public function hideAdminBar(): void
    {
        if (is_admin()) {
            return;
        }

        if (! apply_filters('starter/show_admin_bar', current_user_can('manage_options'))) {
            show_admin_bar(false);
        }
    }
}
