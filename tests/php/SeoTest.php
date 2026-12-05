<?php

declare(strict_types=1);

namespace StarterTests;

use StarterCore\Integrations\Seo;

final class SeoTest extends TestCase
{
    public function testNoSeoPluginInTheTestSite(): void
    {
        $this->assertFalse(Seo::hasSeoPlugin());
    }

    public function testBreadcrumbsKeepTheCoreTrailWithoutAnSeoPlugin(): void
    {
        $core = '<nav class="wp-block-breadcrumbs"><ol><li>Home</li></ol></nav>';

        $this->assertSame($core, (new Seo())->breadcrumbs($core, ['blockName' => 'core/breadcrumbs']));
    }

    public function testBreadcrumbsShowTheSeoPluginTrailInsideTheBlockWrapper(): void
    {
        $this->addFilter('starter/breadcrumbs', static fn () => '<a href="/">Home</a> » Page');

        $html = (new Seo())->breadcrumbs(
            '<nav class="wp-block-breadcrumbs has-small-font-size" style="margin-top:1rem"><ol></ol></nav>',
            ['blockName' => 'core/breadcrumbs']
        );

        $this->assertStringContainsString('class="wp-block-breadcrumbs has-small-font-size starter-breadcrumbs"', $html);
        $this->assertStringContainsString('style="margin-top:1rem"', $html);
        $this->assertStringContainsString('<a href="/">Home</a> » Page', $html);
    }

    public function testProtectedPostsGetNoMetaDescription(): void
    {
        $post = get_post(wp_insert_post([
            'post_title'    => 'Members only',
            'post_content'  => 'Secret members text.',
            'post_status'   => 'publish',
            'post_password' => 'hunter2',
        ]));

        try {
            $this->assertSame('', (new Seo())->postDescription($post));
        } finally {
            wp_delete_post($post->ID, true);
        }
    }

    public function testPublicPostsUseTheirContentAsMetaDescription(): void
    {
        $post = get_post(wp_insert_post([
            'post_title'   => 'Open',
            'post_content' => '<!-- wp:paragraph --><p>Plain   public text.</p><!-- /wp:paragraph -->',
            'post_status'  => 'publish',
        ]));

        try {
            $this->assertSame('Plain public text.', (new Seo())->postDescription($post));
        } finally {
            wp_delete_post($post->ID, true);
        }
    }

    public function testSchemaUsesThePlainSiteName(): void
    {
        $this->setOption('blogname', 'Smith & Co');

        $graph = (new Seo())->schemaGraph();

        $this->assertSame('Smith & Co', $graph['@graph'][1]['name']);
    }

    public function testJsonLdCannotCloseTheScriptElement(): void
    {
        $json = Seo::encodeJsonLd(['name' => '</script><script>alert(1)</script>']);

        $this->assertStringNotContainsString('</script>', $json);
        $this->assertSame(['name' => '</script><script>alert(1)</script>'], json_decode($json, true));
    }

    public function testBreadcrumbsDoNotNestNavigationLandmarks(): void
    {
        $this->addFilter('starter/breadcrumbs', static fn () => '<nav aria-label="breadcrumbs" class="rank-math-breadcrumb"><p><a href="/">Home</a> » Page</p></nav>');

        $html = (new Seo())->breadcrumbs('<nav class="wp-block-breadcrumbs"><ol></ol></nav>', ['blockName' => 'core/breadcrumbs']);

        $this->assertSame(1, substr_count($html, '<nav'));
        $this->assertStringContainsString('starter-breadcrumbs rank-math-breadcrumb', $html);
        $this->assertStringContainsString('<p><a href="/">Home</a> » Page</p>', $html);
    }
}
