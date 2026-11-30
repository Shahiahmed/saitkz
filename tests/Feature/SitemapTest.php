<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_every_page_in_every_language(): void
    {
        $service = Service::factory()->create();
        $post = Post::factory()->create();
        $draft = Post::factory()->draft()->create();

        $response = $this->get('/sitemap.xml')
            ->assertOk();

        $this->assertStringStartsWith('application/xml', $response->headers->get('Content-Type'));

        foreach (['', '/ru', '/en', '/zh'] as $prefix) {
            $response
                ->assertSee('<loc>'.url($prefix ?: '/').'</loc>', false)
                ->assertSee('<loc>'.url($prefix.'/services/'.$service->category->slug).'</loc>', false)
                ->assertSee('<loc>'.url($prefix.'/service/'.$service->slug).'</loc>', false)
                ->assertSee('<loc>'.url($prefix.'/blog/'.$post->slug).'</loc>', false)
                ->assertSee('<loc>'.url($prefix.'/contacts').'</loc>', false);
        }

        $response
            ->assertSee('hreflang="x-default" href="'.url('/service/'.$service->slug).'"', false)
            ->assertDontSee($draft->slug);

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml, 'Карта сайта должна быть корректным XML.');
    }

    public function test_robots_txt_points_to_the_sitemap_and_hides_the_admin(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));

        $this->assertStringContainsString('Disallow: /admin', $robots);
        $this->assertStringContainsString('Sitemap: https://sait.kz/sitemap.xml', $robots);
    }
}
