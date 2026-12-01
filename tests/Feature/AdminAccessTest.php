<?php

namespace Tests\Feature;

use App\Models\Addon;
use App\Models\Lead;
use App\Models\Post;
use App\Models\PricePlan;
use App\Models\Project;
use App\Models\Review;
use App\Models\Service;
use App\Models\SiteType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/leads')->assertRedirect('/admin/login');
    }

    public function test_admin_can_open_every_section(): void
    {
        $lead = Lead::factory()->create(['name' => 'Нұрлан']);
        PricePlan::factory()->create();

        $this->actingAs(User::factory()->create());

        foreach ([
            '/admin', '/admin/leads', '/admin/site-types', '/admin/price-plans', '/admin/addons', '/admin/projects', '/admin/reviews',
            '/admin/posts', '/admin/post-categories', '/admin/services', '/admin/service-categories',
            '/admin/projects/create', '/admin/posts/create', '/admin/services/create',
        ] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get("/admin/leads/{$lead->id}")->assertOk()->assertSee('Нұрлан');
        $this->get("/admin/leads/{$lead->id}/edit")->assertOk();
    }

    /**
     * Переводимые поля — массивы {kk, ru…}. Проверяем, что списки и формы
     * редактирования с реальными записями показывают казахский текст, а не
     * падают на массиве.
     */
    public function test_admin_lists_and_forms_show_translated_records(): void
    {
        $service = Service::factory()->create(['name' => ['kk' => 'Веб-сайт ашу', 'ru' => 'Создание сайтов']]);
        $post = Post::factory()->create(['title' => ['kk' => 'Блог мақаласы']]);
        $project = Project::factory()->create(['title' => ['kk' => 'DimashNews']]);
        SiteType::factory()->create(['name' => ['kk' => 'Каталог сайт']]);
        Addon::factory()->create(['name' => ['kk' => 'Онлайн төлем']]);
        Review::factory()->create(['quote' => ['kk' => 'Керемет жұмыс']]);

        $this->actingAs(User::factory()->create());

        $this->get('/admin/services')->assertOk()->assertSee('Веб-сайт ашу');
        $this->get('/admin/service-categories')->assertOk()->assertSee($service->category->name['kk']);
        $this->get('/admin/posts')->assertOk()->assertSee('Блог мақаласы');
        $this->get('/admin/projects')->assertOk()->assertSee('DimashNews');
        $this->get('/admin/site-types')->assertOk()->assertSee('Каталог сайт');
        $this->get('/admin/addons')->assertOk()->assertSee('Онлайн төлем');
        $this->get('/admin/reviews')->assertOk()->assertSee('Керемет жұмыс');

        $this->get("/admin/services/{$service->slug}/edit")->assertOk()->assertSee('Веб-сайт ашу');
        $this->get("/admin/posts/{$post->slug}/edit")->assertOk()->assertSee('Блог мақаласы');
        $this->get("/admin/projects/{$project->id}/edit")->assertOk()->assertSee('DimashNews');
    }
}
