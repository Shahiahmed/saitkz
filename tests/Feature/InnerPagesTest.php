<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Внутренние страницы, перенесённые со старого sait.kz с теми же адресами:
 * /services, /services/{раздел}, /service/{услуга}, /portfolio, /contacts.
 */
class InnerPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_services_page_lists_published_services(): void
    {
        Service::factory()->create(['name' => ['kk' => 'Веб-сайт ашу']]);
        Service::factory()->hidden()->create(['name' => ['kk' => 'Жасырын қызмет']]);

        $this->get('/services')
            ->assertOk()
            ->assertSee('Веб-сайт ашу')
            ->assertDontSee('Жасырын қызмет');
    }

    public function test_service_category_page_lists_only_its_services(): void
    {
        $website = ServiceCategory::factory()->create(['slug' => 'website', 'name' => ['kk' => 'Сайт жасау']]);
        Service::factory()->create(['service_category_id' => $website->id, 'name' => ['kk' => 'Landing page жасау']]);
        Service::factory()->create(['name' => ['kk' => 'Логотип жасау']]);

        $this->get('/services/website')
            ->assertOk()
            ->assertSee('Сайт жасау')
            ->assertSee('Landing page жасау')
            ->assertDontSee('Логотип жасау');

        $this->get('/services/unknown')->assertNotFound();
    }

    public function test_service_page_shows_text_and_a_lead_form_with_the_service_preselected(): void
    {
        $design = ServiceCategory::factory()->create(['slug' => 'design']);
        Service::factory()->create([
            'service_category_id' => $design->id,
            'slug' => 'website-development',
            'name' => ['kk' => 'Веб-сайт ашу', 'ru' => 'Создание сайтов'],
            'body' => ['kk' => '<p>Қызмет сипаттамасы</p>', 'ru' => '<p>Описание услуги</p>'],
        ]);

        $this->get('/service/website-development')
            ->assertOk()
            ->assertSee('<title>Веб-сайт ашу — Sait.kz</title>', false)
            ->assertSee('Қызмет сипаттамасы')
            ->assertSee('"@type":"Service"', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('id="form-service-input" value="Дизайн / Бренд"', false);

        $this->get('/ru/service/website-development')
            ->assertOk()
            ->assertSee('Создание сайтов')
            ->assertSee('Описание услуги');
    }

    public function test_hidden_service_is_not_found(): void
    {
        $service = Service::factory()->hidden()->create();

        $this->get('/service/'.$service->slug)->assertNotFound();
    }

    public function test_portfolio_shows_all_published_work_and_filters_by_category(): void
    {
        Project::factory()->create(['title' => ['kk' => 'Жаңалықтар порталы'], 'category' => 'website']);
        Project::factory()->notFeatured()->create(['title' => ['kk' => 'Логотип жобасы'], 'category' => 'design']);
        Project::factory()->create(['title' => ['kk' => 'Жасырын жоба'], 'is_published' => false]);

        $this->get('/portfolio')
            ->assertOk()
            ->assertSee('Жаңалықтар порталы')
            ->assertSee('Логотип жобасы')
            ->assertDontSee('Жасырын жоба');

        $this->get('/portfolio/design')
            ->assertOk()
            ->assertSee('Логотип жобасы')
            ->assertDontSee('Жаңалықтар порталы');

        $this->get('/portfolio/other')->assertNotFound();
    }

    public function test_contacts_page_has_the_form_and_business_markup(): void
    {
        $this->get('/contacts')
            ->assertOk()
            ->assertSee('"@type":"ProfessionalService"', false)
            ->assertSee('name="phone"', false)
            ->assertSee('name="locale" value="kk"', false);

        $this->get('/en/contacts')
            ->assertOk()
            ->assertSee('name="locale" value="en"', false);
    }
}
