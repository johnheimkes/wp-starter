<?php

declare(strict_types=1);

namespace StarterTests;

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
}
