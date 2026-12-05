<?php

declare(strict_types=1);

namespace StarterTests;

use StarterCore\Content\SvgSanitizer;
use StarterCore\Content\Uploads;

final class UploadsTest extends TestCase
{
    public function testAdministratorsMayUploadSvg(): void
    {
        $this->actAs('administrator');

        $this->assertArrayHasKey('svg', (new Uploads())->mimeTypes([]));
    }

    public function testOtherUsersMayNot(): void
    {
        $this->actAs('author');

        $this->assertArrayNotHasKey('svg', (new Uploads())->mimeTypes([]));
    }

    public function testSvgTypeIsRecognisedForAdministrators(): void
    {
        $this->actAs('administrator');

        $data = (new Uploads())->checkFiletype(['ext' => false, 'type' => false], '/tmp/logo.svg', 'logo.svg', []);

        $this->assertSame('image/svg+xml', $data['type']);
    }

    public function testSanitizerRemovesScriptsHandlersAndExternalLinks(): void
    {
        $svg = SvgSanitizer::sanitize(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 10 10" onload="alert(1)">'
            . '<script>alert(2)</script>'
            . '<a href="javascript:alert(3)"><path d="M0 0h10" fill="url(#g)"/></a>'
            . '<use href="https://example.com/x.svg#a"/>'
            . '<foreignObject><div>html</div></foreignObject>'
            . '<style>@import url(https://example.com/x.css);.a{fill:red}</style>'
            . '</svg>'
        );

        $this->assertIsString($svg);
        $this->assertStringNotContainsString('alert', $svg);
        $this->assertStringNotContainsString('onload', $svg);
        $this->assertStringNotContainsString('example.com', $svg);
        $this->assertStringNotContainsString('foreignObject', $svg);
        $this->assertStringContainsString('<path d="M0 0h10" fill="url(#g)"/>', $svg);
        $this->assertStringContainsString('.a{fill:red}', $svg);
    }

    public function testSanitizerRefusesDoctypesAndNonSvg(): void
    {
        $this->assertNull(SvgSanitizer::sanitize('<!DOCTYPE svg [<!ENTITY x "y">]><svg xmlns="http://www.w3.org/2000/svg">&x;</svg>'));
        $this->assertNull(SvgSanitizer::sanitize('<html></html>'));
        $this->assertNull(SvgSanitizer::sanitize('not xml'));
    }

    public function testThemeLogoSurvivesSanitizing(): void
    {
        $logo = (string) file_get_contents(get_theme_file_path('assets/images/main-logo.svg'));

        $this->assertSame(
            substr_count($logo, '<rect'),
            substr_count((string) SvgSanitizer::sanitize($logo), '<rect')
        );
    }

    public function testUploadedSvgIsCleanedInPlace(): void
    {
        $path = (string) tempnam(sys_get_temp_dir(), 'svg');
        file_put_contents($path, '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"><rect width="1" height="1"/></svg>');

        try {
            $file = (new Uploads())->sanitizeUpload(['name' => 'logo.svg', 'tmp_name' => $path, 'error' => 0, 'size' => 1]);

            $this->assertSame(0, $file['error']);
            $this->assertStringNotContainsString('onload', (string) file_get_contents($path));
        } finally {
            unlink($path);
        }
    }

    public function testUnreadableSvgIsRefused(): void
    {
        $path = (string) tempnam(sys_get_temp_dir(), 'svg');
        file_put_contents($path, '<!DOCTYPE svg><svg/>');

        try {
            $file = (new Uploads())->sanitizeUpload(['name' => 'bad.svg', 'tmp_name' => $path, 'error' => 0, 'size' => 1]);

            $this->assertIsString($file['error']);
        } finally {
            unlink($path);
        }
    }
}
