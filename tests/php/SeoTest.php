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
}
