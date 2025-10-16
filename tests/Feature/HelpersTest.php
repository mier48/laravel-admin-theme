<?php

namespace Mier48\LaravelAdminTheme\Tests\Feature;

use Mier48\LaravelAdminTheme\Tests\TestCase;

class HelpersTest extends TestCase
{
    /** @test */
    public function it_can_get_admin_config()
    {
        $languages = admin_config('languages');
        
        $this->assertIsArray($languages);
        $this->assertArrayHasKey('es', $languages);
        $this->assertArrayHasKey('en', $languages);
    }

    /** @test */
    public function it_can_get_default_language()
    {
        $defaultLanguage = admin_default_language();
        
        $this->assertEquals('es', $defaultLanguage);
    }

    /** @test */
    public function it_can_get_all_languages()
    {
        $languages = admin_languages();
        
        $this->assertIsArray($languages);
        $this->assertCount(2, $languages);
    }

    /** @test */
    public function it_generates_admin_asset_url()
    {
        $assetUrl = admin_asset('css/app.css');
        
        $this->assertStringContainsString('vendor/admin-theme/css/app.css', $assetUrl);
    }
}
