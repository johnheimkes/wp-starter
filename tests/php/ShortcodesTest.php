<?php

declare(strict_types=1);

namespace StarterTests;

final class ShortcodesTest extends TestCase
{
    public function testButtonOpensInTheSameTabByDefault(): void
    {
        $html = do_shortcode('[button link="/contact/"]Contact[/button]');

        $this->assertStringContainsString('href="/contact/"', $html);
        $this->assertStringNotContainsString('target=', $html);
        $this->assertStringContainsString('wp-block-button__link wp-element-button', $html);
    }

    public function testNewTabButtonsGetNoopener(): void
    {
        $html = do_shortcode('[button link="https://example.com" target="_blank"]Go[/button]');

        $this->assertStringContainsString('target="_blank" rel="noopener"', $html);
    }

    public function testUnknownTargetFallsBackToTheSameTab(): void
    {
        $this->assertStringNotContainsString('target=', do_shortcode('[button link="/" target="evil"]Go[/button]'));
    }

    public function testWhiteStyleMapsToTheBlockStyle(): void
    {
        $this->assertStringContainsString('is-style-white', do_shortcode('[button link="/" style="white"]Go[/button]'));
    }
}
