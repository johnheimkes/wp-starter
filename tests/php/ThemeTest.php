<?php

declare(strict_types=1);

namespace StarterTests;

use Starter\App\Blocks\Carousel;
use Starter\App\Theme\Branding;
use Starter\App\Theme\ColorScheme;

final class ThemeTest extends TestCase
{
    public function testDefaultSchemeIsDarkAndSwitchesAutomatically(): void
    {
        $this->assertTrue(ColorScheme::isDark());
        $this->assertTrue(ColorScheme::isAuto());
    }

    public function testAutomaticSwitchingCanBeTurnedOff(): void
    {
        $this->addFilter('starter/auto_color_scheme', '__return_false');

        $this->assertFalse(ColorScheme::isAuto());
    }

    public function testLightVariablesComeFromTheLightPreset(): void
    {
        $this->assertSame('#ffffff', ColorScheme::lightPalette()['base'] ?? null);
        $this->assertStringContainsString('--wp--preset--color--base:#ffffff;', ColorScheme::lightVariables());
    }

    public function testCarouselWrapsSlidesInATrackWithControls(): void
    {
        $html = $this->carousel(3);

        $this->assertSame(3, substr_count($html, 'starter-carousel__slide'));
        $this->assertStringContainsString('data-wp-interactive="wp-starter/carousel"', $html);
        $this->assertStringContainsString('class="starter-carousel__track"', $html);
        $this->assertStringContainsString('aria-label="1 of 3"', $html);
        $this->assertStringContainsString('starter-carousel__arrow--next', $html);
    }

    public function testCarouselWithOneSlideIsLeftAlone(): void
    {
        $this->assertStringNotContainsString('starter-carousel__track', $this->carousel(1));
    }

    public function testOtherGroupsAreLeftAlone(): void
    {
        $group = '<div class="wp-block-group"><p>A</p><p>B</p></div>';

        $this->assertSame($group, (new Carousel())->render($group, ['attrs' => ['className' => '']]));
    }

    public function testPlaceholderLogoShowsTheMarkAndSiteName(): void
    {
        $html = (new Branding())->defaultLogo('', ['attrs' => []]);

        $this->assertStringContainsString('starter-default-logo', $html);
        $this->assertStringContainsString('<svg', $html);
        $this->assertStringContainsString(esc_html(get_bloginfo('name')), $html);
    }

    public function testCopyrightBindingUsesTheCurrentYear(): void
    {
        $html = do_blocks('<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"wp-starter/copyright"}}}} --><p></p><!-- /wp:paragraph -->');

        $this->assertStringContainsString('© ' . wp_date('Y'), $html);
    }

    public function testAutoplayCarouselHasAPauseButton(): void
    {
        $html = $this->carousel(3, 'is-style-carousel has-autoplay');

        $this->assertStringContainsString('class="starter-carousel__play"', $html);
        $this->assertStringContainsString('aria-label="Pause slideshow"', $html);
        $this->assertStringContainsString('data-wp-on--click="actions.togglePlay"', $html);
    }

    public function testCarouselWithoutAutoplayHasNoPauseButton(): void
    {
        $this->assertStringNotContainsString('starter-carousel__play', $this->carousel(3));
    }

    private function carousel(int $slides, string $class = 'is-style-carousel'): string
    {
        $inner = '';

        for ($i = 1; $i <= $slides; $i++) {
            $inner .= '<div class="wp-block-group"><p>Card ' . $i . '</p></div>';
        }

        return (new Carousel())->render(
            '<div class="wp-block-group ' . $class . '">' . $inner . '</div>',
            ['attrs' => ['className' => $class]]
        );
    }
}
