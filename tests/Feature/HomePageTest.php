<?php

namespace Tests\Feature;

use App\Models\Addon;
use App\Models\Post;
use App\Models\Project;
use App\Models\Review;
use App\Models\SiteType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_content_managed_in_the_admin(): void
    {
        SiteType::factory()->create(['name' => 'Landing Page', 'price' => 150000]);
        SiteType::factory()->inactive()->create(['name' => 'Жасырын тариф']);
        Addon::factory()->create(['name' => 'SEO оңтайландыру']);
        Project::factory()->create(['title' => 'DimashNews']);
        Review::factory()->create(['author' => 'Ержан Жаубай']);
        Post::factory()->create(['title' => 'PHP арқылы көп тілді сайт ашу']);
        Post::factory()->draft()->create(['title' => 'Жоба мақала']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Landing Page')
            ->assertSee('150 000 ₸')
            ->assertSee('SEO оңтайландыру')
            ->assertSee('DimashNews')
            ->assertSee('Ержан Жаубай')
            ->assertSee('PHP арқылы көп тілді сайт ашу')
            ->assertDontSee('Жасырын тариф')
            ->assertDontSee('Жоба мақала');
    }

    public function test_home_page_renders_with_an_empty_database(): void
    {
        $this->get(route('home'))->assertOk();
    }
}
