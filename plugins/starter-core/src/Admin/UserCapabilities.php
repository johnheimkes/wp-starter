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
     * Option recording that the capability once stored on roles was removed.
     */
    public const CLEANUP_OPTION = 'starter_theme_options_cap_cleaned';

    /**
     * Roles that may edit navigation menus. Filter with `starter/theme_options_roles`.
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
        add_filter('user_has_cap', [$this, 'grantThemeOptions'], 10, 4);
        add_action('admin_init', [$this, 'removeStoredCapability']);
        add_action('admin_menu', [$this, 'removeSubMenuPages']);
        add_action('wp_before_admin_bar_render', [$this, 'removeCustomizeFromAdminBar']);
        add_action('after_setup_theme', [$this, 'hideAdminBar']);
    }

    /**
     * Roles given `edit_theme_options`.
     *
     * @return string[]
     */
    public function roles(): array
    {
        return array_values(array_map('strval', (array) apply_filters('starter/theme_options_roles', $this->roles)));
    }

    /**
     * Give users in the roles above `edit_theme_options` while the plugin is
     * active, so Editors and SEO Managers can edit navigation menus.
     *
     * The capability is granted at runtime and never saved to the role, so
     * it goes away when the plugin is deactivated. In a block theme it also
     * opens the Site Editor (templates and styles), so keep the list short.
     *
     * @param array<string, bool> $allcaps The user's capabilities.
     * @param string[]            $caps    Primitive capabilities being checked.
     * @param array               $args    Arguments to the capability check.
     * @param \WP_User            $user    The user.
     *
     * @return array<string, bool>
     */
    public function grantThemeOptions($allcaps, $caps, $args, $user): array
    {
        $allcaps = (array) $allcaps;

        if (! in_array(self::CAP, (array) $caps, true) || ! empty($allcaps[self::CAP])) {
            return $allcaps;
        }

        if ($user instanceof WP_User && array_intersect($this->roles(), (array) $user->roles)) {
            $allcaps[self::CAP] = true;
        }

        return $allcaps;
    }

    /**
     * Earlier versions saved `edit_theme_options` on the roles, where it
     * stayed after the plugin was deactivated. Take it off once.
     */
    public function removeStoredCapability(): void
    {
        if (get_option(self::CLEANUP_OPTION)) {
            return;
        }

        foreach ($this->roles as $role_name) {
            $role = get_role($role_name);

            if ($role instanceof WP_Role && $role->has_cap(self::CAP)) {
                $role->remove_cap(self::CAP);
            }
        }

        update_option(self::CLEANUP_OPTION, 1, false);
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

        return (bool) count(array_intersect($this->roles(), $user->roles));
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
