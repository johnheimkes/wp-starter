<?php

declare(strict_types=1);

namespace StarterCore\Admin;

use StarterCore\Core\WordPressHooks;

/**
 * Class SiteScripts
 *
 * Replaces the old ACF "Additional Scripts" options page.
 * Settings > Site Scripts lets administrators paste tracking/marketing code
 * that is printed in <head>, right after <body>, and before </body>.
 *
 * Only users with the `unfiltered_html` capability can save raw markup.
 *
 * @package StarterCore\Admin
 */
class SiteScripts implements WordPressHooks
{
    /**
     * Option name.
     */
    public const OPTION = 'starter_site_scripts';

    /**
     * Settings page slug.
     */
    public const PAGE = 'starter-site-scripts';

    /**
     * Add class hooks.
     */
    public function addHooks(): void
    {
        add_action('admin_menu', [$this, 'addPage']);
        add_action('admin_init', [$this, 'registerSettings']);
        // Early in <head>, as Google Tag Manager and similar snippets ask.
        add_action('wp_head', [$this, 'printScripts'], 1);
        add_action('wp_body_open', [$this, 'printScripts'], 1);
        add_action('wp_footer', [$this, 'printScripts'], 99);
    }

    /**
     * Locations: option key => label.
     *
     * @return array
     */
    protected function locations(): array
    {
        return [
            'head_scripts'   => __('Head', 'starter-core'),
            'body_scripts'   => __('After opening <body>', 'starter-core'),
            'footer_scripts' => __('Before closing </body>', 'starter-core'),
        ];
    }

    /**
     * Add the settings page.
     */
    public function addPage(): void
    {
        add_options_page(
            __('Site Scripts', 'starter-core'),
            __('Site Scripts', 'starter-core'),
            'manage_options',
            self::PAGE,
            [$this, 'renderPage']
        );
    }

    /**
     * Register the setting and its fields.
     */
    public function registerSettings(): void
    {
        register_setting(self::PAGE, self::OPTION, [
            'type'              => 'array',
            'sanitize_callback' => [$this, 'sanitize'],
            'default'           => [],
            'show_in_rest'      => false,
        ]);

        add_settings_section(
            'starter_site_scripts_section',
            '',
            function () {
                echo '<p>' . esc_html__('Code entered here is output on every page of the site exactly as written. Include the surrounding <script> tags.', 'starter-core') . '</p>';
                printf(
                    '<p class="description">%1$s <a href="%2$s" target="_blank" rel="noopener">%3$s</a></p>',
                    esc_html__('Tip: paste one Google Tag Manager container here (its Head and After opening <body> snippets), then add, change and remove analytics and marketing tags in Tag Manager instead of editing this page.', 'starter-core'),
                    esc_url('https://support.google.com/tagmanager/answer/14847097'),
                    esc_html__('How to install Tag Manager', 'starter-core')
                );
            },
            self::PAGE
        );

        foreach ($this->locations() as $key => $label) {
            add_settings_field(
                $key,
                esc_html($label),
                [$this, 'renderField'],
                self::PAGE,
                'starter_site_scripts_section',
                ['key' => $key, 'label_for' => self::OPTION . '-' . $key]
            );
        }
    }

    /**
     * Sanitize on save.
     *
     * @param mixed $input Submitted values.
     *
     * @return array
     */
    public function sanitize($input): array
    {
        $current = (array) get_option(self::OPTION, []);
        $clean   = [];

        foreach (array_keys($this->locations()) as $key) {
            $value = isset($input[$key]) ? (string) $input[$key] : '';

            if (current_user_can('unfiltered_html')) {
                $clean[$key] = $value;
            } else {
                // Users without unfiltered_html cannot change script content.
                $clean[$key] = $current[$key] ?? '';
            }
        }

        return $clean;
    }

    /**
     * Render one textarea.
     *
     * @param array $args Field args.
     */
    public function renderField(array $args): void
    {
        $options = (array) get_option(self::OPTION, []);
        $key     = $args['key'];

        printf(
            '<textarea id="%1$s" name="%2$s[%3$s]" rows="8" class="large-text code" spellcheck="false"%5$s>%4$s</textarea>',
            esc_attr(self::OPTION . '-' . $key),
            esc_attr(self::OPTION),
            esc_attr($key),
            esc_textarea($options[$key] ?? ''),
            current_user_can('unfiltered_html') ? '' : ' readonly'
        );
    }

    /**
     * Render the settings page.
     */
    public function renderPage(): void
    {
        if (! current_user_can('manage_options')) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <form action="options.php" method="post">
                <?php
                settings_fields(self::PAGE);
                do_settings_sections(self::PAGE);
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }

    /**
     * Print scripts for the current hook.
     */
    public function printScripts(): void
    {
        $map = [
            'wp_head'      => 'head_scripts',
            'wp_body_open' => 'body_scripts',
            'wp_footer'    => 'footer_scripts',
        ];

        $action = current_action();

        if (! isset($map[$action])) {
            return;
        }

        $options = (array) get_option(self::OPTION, []);
        $script  = (string) ($options[$map[$action]] ?? '');

        if ('' === trim($script)) {
            return;
        }

        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Raw admin-supplied markup, saved only by users with unfiltered_html.
        echo $script . "\n";
    }
}
