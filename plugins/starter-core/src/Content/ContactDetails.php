<?php

declare(strict_types=1);

namespace StarterCore\Content;

use StarterCore\Core\WordPressHooks;

/**
 * Class ContactDetails
 *
 * The site's phone number, email, address and opening hours, entered once under
 * Settings → General → Contact details and shown anywhere through the
 * `wp-starter/contact` block binding.
 *
 * Bind a paragraph's content and list the fields to show, one per line:
 *
 *   <!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"wp-starter/contact","args":{"fields":"phone,email"}}}}} -->
 *   <p><a href="tel:5555555555">(555) 555-5555</a><br><a href="mailto:hello@example.com">hello@example.com</a></p>
 *   <!-- /wp:paragraph -->
 *
 * The phone number and email become links. Until a field is filled in, the
 * paragraph keeps its own placeholder text, so patterns still look right.
 *
 * @package StarterCore\Content
 */
class ContactDetails implements WordPressHooks
{
    public const OPTION = 'starter_contact';
    public const SOURCE = 'wp-starter/contact';

    /**
     * Add class hooks.
     */
    public function addHooks(): void
    {
        add_action('init', [$this, 'registerSource']);
        add_action('admin_init', [$this, 'registerSettings']);
        add_action('enqueue_block_editor_assets', [$this, 'enqueueEditorScript']);
    }

    /**
     * Field keys and labels.
     *
     * @return array<string, string>
     */
    public static function fields(): array
    {
        return [
            'phone'   => __('Phone', 'starter-core'),
            'email'   => __('Email', 'starter-core'),
            'address' => __('Address', 'starter-core'),
            'hours'   => __('Opening hours', 'starter-core'),
        ];
    }

    /**
     * Saved values, keyed like fields().
     *
     * @return array<string, string>
     */
    public static function values(): array
    {
        $saved = get_option(self::OPTION, []);

        return array_map('strval', array_intersect_key(is_array($saved) ? $saved : [], self::fields()));
    }

    /**
     * Register the block binding source.
     */
    public function registerSource(): void
    {
        if (! function_exists('register_block_bindings_source')) {
            return;
        }

        register_block_bindings_source(self::SOURCE, [
            'label'              => __('Contact details', 'starter-core'),
            'get_value_callback' => [$this, 'value'],
        ]);
    }

    /**
     * Bound value: the requested fields as HTML, one per line.
     *
     * @param array $args Binding args: `fields`, a comma-separated list.
     *
     * @return string|null Null keeps the block's own content.
     */
    public function value(array $args): ?string
    {
        $values = self::values();
        $lines  = [];
        $keys   = array_filter(array_map('trim', explode(',', (string) ($args['fields'] ?? 'phone,email'))));

        foreach ($keys as $key) {
            $value = trim($values[$key] ?? '');

            if ('' === $value) {
                continue;
            }

            if ('phone' === $key) {
                $lines[] = sprintf('<a href="tel:%1$s">%2$s</a>', esc_attr(preg_replace('/[^0-9+]/', '', $value)), esc_html($value));
            } elseif ('email' === $key && is_email($value)) {
                $lines[] = sprintf('<a href="mailto:%1$s">%1$s</a>', esc_html(antispambot($value)));
            } else {
                $lines[] = nl2br(esc_html($value), false);
            }
        }

        return $lines ? implode('<br>', $lines) : null;
    }

    /**
     * Show the saved values in connected blocks in the editor too.
     */
    public function enqueueEditorScript(): void
    {
        $fields = [];

        foreach (array_keys(self::fields()) as $key) {
            $fields[$key] = (string) $this->value(['fields' => $key]);
        }

        wp_enqueue_script(
            'starter-contact-binding',
            STARTER_CORE_URL . 'assets/contact-binding.js',
            ['wp-blocks', 'wp-data'],
            STARTER_CORE_VERSION,
            ['in_footer' => true]
        );

        wp_add_inline_script(
            'starter-contact-binding',
            'window.starterContactBinding = ' . wp_json_encode(['fields' => $fields]) . ';',
            'before'
        );
    }

    /**
     * Settings → General → Contact details.
     */
    public function registerSettings(): void
    {
        register_setting('general', self::OPTION, [
            'type'              => 'object',
            'sanitize_callback' => [$this, 'sanitize'],
            'default'           => [],
        ]);

        add_settings_section(
            'starter_contact',
            __('Contact details', 'starter-core'),
            static function (): void {
                echo '<p>' . esc_html__('Shown in the footer and anywhere a block is connected to "Contact details".', 'starter-core') . '</p>';
            },
            'general'
        );

        foreach (self::fields() as $key => $label) {
            add_settings_field(
                'starter_contact_' . $key,
                $label,
                [$this, 'renderField'],
                'general',
                'starter_contact',
                ['key' => $key, 'label_for' => 'starter_contact_' . $key]
            );
        }
    }

    /**
     * One settings field.
     *
     * @param array $args Field args.
     */
    public function renderField(array $args): void
    {
        $key   = $args['key'];
        $value = self::values()[$key] ?? '';
        $name  = self::OPTION . '[' . $key . ']';
        $id    = 'starter_contact_' . $key;

        if (in_array($key, ['address', 'hours'], true)) {
            printf('<textarea id="%1$s" name="%2$s" rows="3" class="regular-text">%3$s</textarea>', esc_attr($id), esc_attr($name), esc_textarea($value));

            return;
        }

        printf(
            '<input type="%1$s" id="%2$s" name="%3$s" value="%4$s" class="regular-text">',
            'email' === $key ? 'email' : 'text',
            esc_attr($id),
            esc_attr($name),
            esc_attr($value)
        );
    }

    /**
     * Sanitize the saved fields.
     *
     * @param mixed $input Submitted value.
     *
     * @return array<string, string>
     */
    public function sanitize($input): array
    {
        $input = is_array($input) ? $input : [];

        return [
            'phone'   => sanitize_text_field((string) ($input['phone'] ?? '')),
            'email'   => sanitize_email((string) ($input['email'] ?? '')),
            'address' => sanitize_textarea_field((string) ($input['address'] ?? '')),
            'hours'   => sanitize_textarea_field((string) ($input['hours'] ?? '')),
        ];
    }
}
