<?php

declare(strict_types=1);

namespace StarterCore\Integrations;

use StarterCore\Core\WordPressHooks;

/**
 * Class Seo
 *
 * Sites are built to be used with an SEO plugin (Yoast SEO, free or
 * premium, is the reference). Titles, meta descriptions, canonical URLs,
 * Open Graph/Twitter tags, schema and XML sitemaps belong to that plugin, so
 * nothing here outputs any of them while one is active.
 *
 * What this adds:
 *
 * - Breadcrumbs: the theme uses the core Breadcrumbs block. When Yoast SEO or
 *   Rank Math is active, the block shows that plugin's trail instead, so the
 *   breadcrumbs match the plugin's schema and settings. `yoast-seo-breadcrumbs`
 *   support is declared, which turns Yoast's breadcrumbs on.
 *
 * - A minimal fallback for sites without an SEO plugin: a meta description,
 *   a canonical URL for the blog front page, and WebSite + Organization
 *   JSON-LD. It switches off automatically when any supported SEO plugin is
 *   active, so there is never duplicate output.
 *
 * @package StarterCore\Integrations
 */
class Seo implements WordPressHooks
{
    /**
     * Add class hooks.
     */
    public function addHooks(): void
    {
        add_action('after_setup_theme', [$this, 'addSupports']);
        add_filter('render_block_core/breadcrumbs', [$this, 'breadcrumbs'], 10, 2);
        add_action('wp', [$this, 'maybeAddFallback']);
    }

    /**
     * Whether an SEO plugin is handling metadata.
     *
     * @return bool
     */
    public static function hasSeoPlugin(): bool
    {
        $active = defined('WPSEO_VERSION')                 // Yoast SEO.
            || defined('RANK_MATH_VERSION')                // Rank Math.
            || defined('SEOPRESS_VERSION')                 // SEOPress.
            || defined('AIOSEO_VERSION')                   // All in One SEO.
            || defined('THE_SEO_FRAMEWORK_VERSION')        // The SEO Framework.
            || defined('SLIM_SEO_VER');                    // Slim SEO.

        return (bool) apply_filters('starter/has_seo_plugin', $active);
    }

    /**
     * Theme supports used by SEO plugins.
     */
    public function addSupports(): void
    {
        // Yoast SEO: enables breadcrumbs without a trip to its settings.
        add_theme_support('yoast-seo-breadcrumbs');
    }

    /**
     * Show the SEO plugin's breadcrumb trail in the core Breadcrumbs block.
     *
     * Without Yoast SEO or Rank Math the core block renders as it is.
     *
     * @param string $content Rendered core/breadcrumbs block.
     * @param array  $block   Parsed block.
     *
     * @return string
     */
    public function breadcrumbs(string $content, array $block): string
    {
        $trail = '';

        if (function_exists('yoast_breadcrumb')) {
            $trail = (string) yoast_breadcrumb('', '', false);
        } elseif (function_exists('rank_math_get_breadcrumbs')) {
            $trail = (string) rank_math_get_breadcrumbs();
        }

        $trail = (string) apply_filters('starter/breadcrumbs', $trail, $block);

        if ('' === trim(wp_strip_all_tags($trail))) {
            return $content;
        }

        // Keep the block's wrapper (classes, colours, spacing) around the trail.
        $class = 'wp-block-breadcrumbs';
        $style = '';
        $tags  = new \WP_HTML_Tag_Processor($content);

        if ($tags->next_tag()) {
            $class = (string) $tags->get_attribute('class') ?: $class;
            $style = (string) $tags->get_attribute('style');
        }

        return sprintf(
            '<nav class="%1$s"%2$s aria-label="%3$s">%4$s</nav>',
            esc_attr($class . ' starter-breadcrumbs'),
            $style ? ' style="' . esc_attr($style) . '"' : '',
            esc_attr__('Breadcrumbs', 'starter-core'),
            $trail
        );
    }

    /**
     * Hook the fallback output when no SEO plugin is active.
     */
    public function maybeAddFallback(): void
    {
        if (self::hasSeoPlugin() || is_admin()) {
            return;
        }

        add_action('wp_head', [$this, 'printMetaDescription'], 2);
        add_action('wp_head', [$this, 'printFrontPageCanonical'], 2);
        add_action('wp_head', [$this, 'printSchema'], 20);
    }

    /**
     * Meta description fallback.
     */
    public function printMetaDescription(): void
    {
        $description = '';

        if (is_singular()) {
            $post        = get_queried_object();
            $description = $post instanceof \WP_Post ? $this->postDescription($post) : '';
        } elseif (is_front_page() || is_home()) {
            $description = get_bloginfo('description');
        } elseif (is_category() || is_tag() || is_tax()) {
            $description = term_description();
        } elseif (is_author()) {
            $description = get_the_author_meta('description', (int) get_query_var('author'));
        }

        $description = $this->cleanText((string) $description);

        if ('' === $description) {
            return;
        }

        printf('<meta name="description" content="%s">' . "\n", esc_attr($description));
    }

    /**
     * Meta description for a single post: its excerpt, or the start of its
     * content. Password-protected posts get none, so their text never
     * appears in the page source.
     *
     * @param \WP_Post $post Post.
     *
     * @return string
     */
    public function postDescription(\WP_Post $post): string
    {
        if ('' !== $post->post_password) {
            return '';
        }

        return $this->cleanText(has_excerpt($post) ? get_the_excerpt($post) : $post->post_content);
    }

    /**
     * WordPress only prints a canonical URL for singular views; add one for the
     * front page when it shows the theme homepage / latest posts.
     */
    public function printFrontPageCanonical(): void
    {
        if (! is_front_page() || is_singular() || is_paged()) {
            return;
        }

        printf('<link rel="canonical" href="%s">' . "\n", esc_url(home_url('/')));
    }

    /**
     * WebSite + Organization JSON-LD fallback.
     */
    public function printSchema(): void
    {
        if (! is_front_page()) {
            return;
        }

        printf(
            '<script type="application/ld+json">%s</script>' . "\n",
            self::encodeJsonLd($this->schemaGraph())
        );
    }

    /**
     * The WebSite + Organization graph, after the `starter/schema_graph` filter.
     *
     * @return array<string, mixed>
     */
    public function schemaGraph(): array
    {
        $home = home_url('/');
        $name = self::plainText(get_bloginfo('name'));

        $organization = [
            '@type' => 'Organization',
            '@id'   => $home . '#organization',
            'name'  => $name,
            'url'   => $home,
        ];

        $logo_id = (int) get_theme_mod('custom_logo') ?: (int) get_option('site_icon');

        if ($logo_id && ($logo = wp_get_attachment_image_src($logo_id, 'full'))) {
            $organization['logo'] = [
                '@type'  => 'ImageObject',
                'url'    => $logo[0],
                'width'  => $logo[1],
                'height' => $logo[2],
            ];
        }

        $graph = [
            '@context' => 'https://schema.org',
            '@graph'   => [
                [
                    '@type'       => 'WebSite',
                    '@id'         => $home . '#website',
                    'url'         => $home,
                    'name'        => $name,
                    'description' => self::plainText(get_bloginfo('description')),
                    'publisher'   => ['@id' => $home . '#organization'],
                    'inLanguage'  => get_bloginfo('language'),
                ],
                $organization,
            ],
        ];

        return (array) apply_filters('starter/schema_graph', $graph);
    }

    /**
     * JSON for a `<script type="application/ld+json">` element. `<` and `>`
     * are escaped (JSON_HEX_TAG), so no value can close the script element.
     *
     * @param array<mixed> $data Data.
     *
     * @return string
     */
    public static function encodeJsonLd(array $data): string
    {
        return (string) wp_json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
    }

    /**
     * WordPress stores the site name and tagline HTML-escaped ("Smith &amp; Co").
     * Structured data wants the plain text.
     *
     * @param string $text Escaped text.
     *
     * @return string
     */
    public static function plainText(string $text): string
    {
        return html_entity_decode(wp_strip_all_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Strip blocks/markup and trim to a search-snippet length.
     *
     * @param string $text Raw text or post content.
     *
     * @return string
     */
    protected function cleanText(string $text): string
    {
        $text = excerpt_remove_blocks(strip_shortcodes($text));
        $text = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags($text)));

        return wp_html_excerpt($text, 155, '…');
    }
}
