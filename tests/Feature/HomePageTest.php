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
        SiteType::factory()->create(['name' => ['kk' => 'Landing Page'], 'price' => 150000]);
        SiteType::factory()->inactive()->create(['name' => ['kk' => 'Жасырын тариф']]);
        Addon::factory()->create(['name' => ['kk' => 'SEO оңтайландыру']]);
        Project::factory()->create(['title' => ['kk' => 'DimashNews']]);
        Project::factory()->notFeatured()->create(['title' => ['kk' => 'Тек портфолиода']]);
        Review::factory()->create(['author' => 'Ержан Жаубай']);
        Post::factory()->create(['title' => ['kk' => 'PHP арқылы көп тілді сайт ашу']]);
        Post::factory()->draft()->create(['title' => ['kk' => 'Жоба мақала']]);

        $this->get(route('kk.home'))
            ->assertOk()
            ->assertSee('Landing Page')
            ->assertSee('150 000 ₸')
            ->assertSee('SEO оңтайландыру')
            ->assertSee('DimashNews')
            ->assertSee('Ержан Жаубай')
            ->assertSee('PHP арқылы көп тілді сайт ашу')
            ->assertDontSee('Жасырын тариф')
            ->assertDontSee('Тек портфолиода')
            ->assertDontSee('Жоба мақала');
    }

    public function test_home_page_renders_with_an_empty_database(): void
    {
        $this->get(route('kk.home'))->assertOk();
    }

    public function test_home_page_is_translated(): void
    {
        SiteType::factory()->create(['name' => ['kk' => 'Корпоративтік сайт', 'ru' => 'Корпоративный сайт']]);

        $this->get('/ru')
            ->assertOk()
            ->assertSee('<html lang="ru"', false)
            ->assertSee('Корпоративный сайт')
            ->assertSee(__('site.nav.services', locale: 'ru'));

        $this->get('/zh')
            ->assertOk()
            ->assertSee('<html lang="zh"', false)
            ->assertSee(__('site.nav.services', locale: 'zh'));
    }

    public function test_every_language_version_links_to_the_others(): void
    {
        $this->get('/en')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.url('/en').'">', false)
            ->assertSee('hreflang="kk" href="'.url('/').'"', false)
            ->assertSee('hreflang="ru" href="'.url('/ru').'"', false)
            ->assertSee('hreflang="zh" href="'.url('/zh').'"', false)
            ->assertSee('hreflang="x-default" href="'.url('/').'"', false);
    }

    public function test_old_kz_prefix_redirects_to_the_kazakh_version(): void
    {
        $this->get('/kz')->assertMovedPermanently()->assertRedirect('/');
        $this->get('/kz/services')->assertMovedPermanently()->assertRedirect('/services');
    }
}
