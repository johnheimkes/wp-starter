<?php

declare(strict_types=1);

namespace StarterTests;

use StarterCore\Content\Projects;

final class ProjectsTest extends TestCase
{
    protected function tearDown(): void
    {
        parent::tearDown();

        // Leave the post type as the site's own setting has it.
        if (! Projects::enabled() && post_type_exists(Projects::POST_TYPE)) {
            unregister_taxonomy(Projects::TAXONOMY);
            unregister_post_type(Projects::POST_TYPE);
        }
    }

    public function testOffByDefault(): void
    {
        $this->setOption(Projects::OPTION, null);

        $this->assertFalse(Projects::enabled());
    }

    public function testTheSettingTurnsItOn(): void
    {
        $this->setOption(Projects::OPTION, true);

        $this->assertTrue(Projects::enabled());
    }

    public function testTheFilterOverridesTheSetting(): void
    {
        $this->setOption(Projects::OPTION, true);
        $this->addFilter('starter/projects_enabled', '__return_false');

        $this->assertFalse(Projects::enabled());
    }

    public function testRegistersThePostTypeAndTaxonomy(): void
    {
        $this->addFilter('starter/projects_enabled', '__return_true');
        (new Projects())->register();

        $type = get_post_type_object(Projects::POST_TYPE);

        $this->assertNotNull($type);
        $this->assertSame('projects', $type->has_archive);
        $this->assertTrue($type->show_in_rest);
        $this->assertTrue(is_object_in_taxonomy(Projects::POST_TYPE, Projects::TAXONOMY));
        $this->assertTrue(get_taxonomy(Projects::TAXONOMY)->show_in_rest);
    }
}
