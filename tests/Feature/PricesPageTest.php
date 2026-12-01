<?php

namespace Tests\Feature;

use App\Models\PricePlan;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Страница «Бағалар» (/prices) и блоки страницы услуг: форма заявки
 * и «Біздің клиенттер».
 */
class PricesPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_prices_page_lists_active_plans_with_features_and_a_lead_form(): void
    {
        PricePlan::factory()->create([
            'category' => 'seo',
            'name' => ['kk' => 'SEO Старт', 'ru' => 'SEO Старт'],
            'features' => ['kk' => "Кілт сөздер\nАй сайын есеп", 'ru' => "Ключевые запросы\nОтчёт"],
            'price' => 60000,
            'period' => 'month',
        ]);
        PricePlan::factory()->inactive()->create(['name' => ['kk' => 'Жасырын пакет']]);

        $this->get('/prices')
            ->assertOk()
            ->assertSee('SEO Старт')
            ->assertSee('60 000 ₸ бастап')
            ->assertSeeInOrder(['<li>', 'Кілт сөздер', '</span>', 'Ай сайын есеп'], false)
            ->assertSee('id="lead-form"', false)
            ->assertSee('data-pick-service="SEO жылжыту"', false)
            ->assertDontSee('Жасырын пакет');

        $this->get('/ru/prices')
            ->assertOk()
            ->assertSee('от 60 000 ₸')
            ->assertSee('Отчёт');
    }

    public function test_category_page_shows_only_its_plans_and_unknown_or_empty_ones_are_not_found(): void
    {
        PricePlan::factory()->create(['category' => 'seo', 'name' => ['kk' => 'SEO аудит']]);
        PricePlan::factory()->create(['category' => 'design', 'name' => ['kk' => 'Логотип']]);

        $this->get('/prices/seo')
            ->assertOk()
            ->assertSee('SEO аудит')
            ->assertDontSee('Логотип');

        $this->get('/prices/smm')->assertNotFound();
        $this->get('/prices/unknown')->assertNotFound();
    }

    public function test_services_page_has_a_lead_form_and_client_work(): void
    {
        Project::factory()->create(['title' => ['kk' => 'Жаңалықтар порталы']]);

        $this->get('/services')
            ->assertOk()
            ->assertSee('id="lead-form"', false)
            ->assertSee('Біздің клиенттер')
            ->assertSee('Жаңалықтар порталы');
    }

    public function test_sitemap_lists_prices_pages(): void
    {
        PricePlan::factory()->create(['category' => 'seo']);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('<loc>'.url('/prices').'</loc>', false)
            ->assertSee('<loc>'.url('/ru/prices/seo').'</loc>', false)
            ->assertDontSee(url('/prices/smm'));
    }
}
