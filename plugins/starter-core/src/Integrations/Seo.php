<?php

declare(strict_types=1);

namespace StarterCore\Integrations;

// portfolio:start
use StarterCore\Content\Projects;
// portfolio:end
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
 *   a canonical URL for the blog front page, WebSite + Organization
 *   JSON-LD on the front page, and CreativeWork JSON-LD on single Projects
 *   (portfolio sites).
 *   It switches off automatically when any supported SEO plugin is active,
 *   so there is never duplicate output.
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

        // Rank Math wraps its trail in its own <nav>. Keep only what is
        // inside (and its classes), so the page doesn't get one navigation
        // landmark inside another.
        $extra_class = '';

        if (preg_match('#^\s*(<nav\b[^>]*>)(.*)</nav>\s*$#is', $trail, $match)) {
            $inner       = new \WP_HTML_Tag_Processor($match[1]);
            $extra_class = $inner->next_tag() ? (string) $inner->get_attribute('class') : '';
            $trail       = $match[2];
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
            esc_attr(trim($class . ' starter-breadcrumbs ' . $extra_class)),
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
        $graph = [];

        if (is_front_page()) {
            $graph = $this->schemaGraph();
        }

        // portfolio:start
        if (is_singular(Projects::POST_TYPE)) {
            $post  = get_queried_object();
            $graph = $post instanceof \WP_Post ? $this->projectSchema($post) : [];
        }
        // portfolio:end

        if (! $graph) {
            return;
        }

        wp_print_inline_script_tag(self::encodeJsonLd($graph), ['type' => 'application/ld+json']);
    }

    // portfolio:start
    /**
     * CreativeWork JSON-LD for a single project (portfolio item), after the
     * `starter/project_schema` filter. Password-protected projects get none.
     *
     * @param \WP_Post $post Project.
     *
     * @return array<string, mixed>
     */
    public function projectSchema(\WP_Post $post): array
    {
        if ('' !== $post->post_password) {
            return [];
        }

        $home = home_url('/');
        $url  = (string) get_permalink($post);
        $work = [
            '@context'      => 'https://schema.org',
            '@type'         => 'CreativeWork',
            '@id'           => $url . '#project',
            'name'          => self::plainText(get_the_title($post)),
            'url'           => $url,
            'datePublished' => get_the_date('c', $post),
            'dateModified'  => get_the_modified_date('c', $post),
            'creator'       => [
                '@type' => 'Organization',
                '@id'   => $home . '#organization',
                'name'  => self::plainText(get_bloginfo('name')),
                'url'   => $home,
            ],
            'inLanguage'    => get_bloginfo('language'),
        ];

        $description = $this->postDescription($post);

        if ('' !== $description) {
            $work['description'] = $description;
        }

        $image = get_the_post_thumbnail_url($post, 'full');

        if ($image) {
            $work['image'] = $image;
        }

        $types = get_the_terms($post, Projects::TAXONOMY);

        if (is_array($types) && $types) {
            $work['genre'] = array_values(array_map(static fn ($term) => self::plainText($term->name), $types));
        }

        return (array) apply_filters('starter/project_schema', $work, $post);
    }
    // portfolio:end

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
