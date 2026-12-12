<?php

declare(strict_types=1);

namespace Starter\App\Integrations;

use Starter\App\Interfaces\WordPressHooks;

/**
 * Class FluentForms
 *
 * Integration with the free Fluent Forms plugin (https://wordpress.org/plugins/fluentform/).
 * Does nothing unless the plugin is active.
 *
 * - Submit buttons drop Fluent Forms' own colours and use the theme's
 *   button styles from theme.json (via the core `wp-element-button` class).
 * - Registers a "Contact" pattern containing the site's contact form.
 *
 * @package Starter\App\Integrations
 */
class FluentForms implements WordPressHooks
{
    /**
     * Add class hooks.
     */
    public function addHooks(): void
    {
        if (! self::isActive()) {
            return;
        }

        add_filter('fluentform/submit_button_force_no_style', '__return_true');
        add_filter('fluentform/rendering_field_data_button', [$this, 'submitButtonClass']);
        // After the theme's own patterns (init, 10), so this Contact page replaces
        // the one in patterns/page-contact.php.
        add_action('init', [$this, 'registerPatterns'], 20);
    }

    /**
     * Whether Fluent Forms is active.
     *
     * @return bool
     */
    public static function isActive(): bool
    {
        return defined('FLUENTFORM');
    }

    /**
     * Add the core button class so theme.json button styles apply.
     *
     * @param array $data Submit button field data.
     *
     * @return array
     */
    public function submitButtonClass(array $data): array
    {
        $class = (string) ($data['attributes']['class'] ?? '');

        if (false === strpos($class, 'wp-element-button')) {
            $data['attributes']['class'] = trim($class . ' wp-element-button');
        }

        return $data;
    }

    /**
     * ID of the form used by the Contact pattern.
     *
     * Defaults to the oldest published form (Fluent Forms creates a
     * "Contact Form Demo" on activation). Override with:
     *   add_filter('starter/contact_form_id', fn () => 3);
     *
     * @return int
     */
    public static function contactFormId(): int
    {
        $id = wp_cache_get('contact_form_id', 'wp-starter');

        if (false === $id) {
            global $wpdb;

            // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- Small cached lookup in the plugin's own table.
            $id = (int) $wpdb->get_var(
                "SELECT id FROM {$wpdb->prefix}fluentform_forms WHERE status = 'published' ORDER BY id ASC LIMIT 1"
            );

            wp_cache_set('contact_form_id', $id, 'wp-starter', HOUR_IN_SECONDS);
        }

        return (int) apply_filters('starter/contact_form_id', $id);
    }

    /**
     * Register form patterns.
     */
    public function registerPatterns(): void
    {
        $form_id = self::contactFormId();

        if (! $form_id) {
            return;
        }

        register_block_pattern('wp-starter/contact', [
            'title'         => __('Contact', 'wp-starter-theme'),
            'description'   => __('Contact details beside a Fluent Forms contact form.', 'wp-starter-theme'),
            'categories'    => ['wp-starter', 'call-to-action'],
            'keywords'      => ['contact', 'form', 'fluent forms'],
            'viewportWidth' => 1400,
            'content'       => $this->contactPattern($form_id),
        ]);

        register_block_pattern('wp-starter/page-contact', [
            'title'         => __('Contact page', 'wp-starter-theme'),
            'description'   => __('Page header, contact form, location and hours, and FAQ. Use with the Page Builder template.', 'wp-starter-theme'),
            'categories'    => ['wp-starter', 'page'],
            'blockTypes'    => ['core/post-content'],
            'postTypes'     => ['page'],
            'templateTypes' => ['page-builder'],
            'viewportWidth' => 1400,
            'content'       => implode("\n\n", [
                '<!-- wp:pattern {"slug":"wp-starter/page-header"} /-->',
                '<!-- wp:pattern {"slug":"wp-starter/contact"} /-->',
                '<!-- wp:pattern {"slug":"wp-starter/location"} /-->',
                '<!-- wp:pattern {"slug":"wp-starter/faq"} /-->',
            ]),
        ]);
    }

    /**
     * Contact pattern markup.
     *
     * @param int $form_id Fluent Forms form ID.
     *
     * @return string
     */
    protected function contactPattern(int $form_id): string
    {
        ob_start();
        ?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"base-alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-alt-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60","top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e('Get in touch', 'wp-starter-theme'); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e('Questions, project ideas or just want to say hello? Send us a message and we will get back to you shortly.', 'wp-starter-theme'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><strong><?php esc_html_e('Phone', 'wp-starter-theme'); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"wp-starter/contact","args":{"fields":"phone"}}},"name":"Phone"}} -->
<p><a href="tel:5555555555">(555) 555-5555</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><strong><?php esc_html_e('Email', 'wp-starter-theme'); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"wp-starter/contact","args":{"fields":"email"}}},"name":"Email"}} -->
<p><a href="mailto:hello@example.com">hello@example.com</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%"><!-- wp:fluentfom/guten-block {"formId":"<?php echo (int) $form_id; ?>"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
        <?php
        return (string) ob_get_clean();
    }
}
