<?php

namespace Tests\Feature;

use App\Enums\LeadStatus;
use App\Models\Addon;
use App\Models\Lead;
use App\Models\SiteType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadSubmissionTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Нұрлан',
            'phone' => '+7 (700) 123-45-67',
            'email' => 'nurlan@example.kz',
            'task' => 'Дүкенге сайт керек',
            'service' => 'Интернет-дүкен',
            'budget' => '300 000 — 600 000 ₸',
        ], $overrides);
    }

    public function test_lead_is_stored_with_normalized_phone(): void
    {
        $this->postJson(route('leads.store'), $this->validPayload())
            ->assertCreated()
            ->assertJsonStructure(['message']);

        $lead = Lead::sole();

        $this->assertSame('+77001234567', $lead->phone);
        $this->assertSame('Интернет-дүкен', $lead->service);
        $this->assertSame(LeadStatus::New, $lead->status);
        $this->assertNull($lead->estimate);
    }

    public function test_estimate_is_recalculated_on_the_server_and_forged_price_is_ignored(): void
    {
        $siteType = SiteType::factory()->create(['price' => 150000, 'days' => 7]);
        $addon = Addon::factory()->create(['price' => 40000, 'days' => 2]);
        $hiddenAddon = Addon::factory()->inactive()->create(['price' => 999000]);

        $this->postJson(route('leads.store'), $this->validPayload([
            'site_type_id' => $siteType->id,
            'addons' => [$addon->id],
            'express' => '1',
            'total' => 1,
            'estimate' => ['total' => 1],
        ]))->assertCreated();

        $estimate = Lead::sole()->estimate;

        // (150 000 + 40 000) × 1.3 = 247 000 → вверх до 250 000; (7 + 2) × 0.6 ≈ 5 дней.
        $this->assertSame(250000, $estimate['total']);
        $this->assertSame(5, $estimate['days']);
        $this->assertTrue($estimate['express']);
        $this->assertSame([$addon->id], array_column($estimate['addons'], 'id'));

        $this->postJson(route('leads.store'), $this->validPayload([
            'site_type_id' => $siteType->id,
            'addons' => [$hiddenAddon->id],
        ]))->assertUnprocessable()->assertJsonValidationErrors('addons.0');

        $this->assertDatabaseCount('leads', 1);
    }

    public function test_invalid_lead_returns_kazakh_validation_messages(): void
    {
        $this->postJson(route('leads.store'), $this->validPayload([
            'name' => '',
            'phone' => '123',
            'service' => 'Ойдан шығарылған',
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'name' => 'Атыңызды жазыңыз.',
                'phone' => 'Телефон нөмірі дұрыс емес.',
                'service' => 'Қызметті тізімнен таңдаңыз.',
            ]);

        $this->assertDatabaseEmpty('leads');
    }

    public function test_inactive_site_type_is_rejected(): void
    {
        $siteType = SiteType::factory()->inactive()->create();

        $this->postJson(route('leads.store'), $this->validPayload(['site_type_id' => $siteType->id]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('site_type_id');
    }

    public function test_honeypot_pretends_success_but_stores_nothing(): void
    {
        $this->postJson(route('leads.store'), $this->validPayload(['website' => 'http://spam.example']))
            ->assertCreated();

        $this->assertDatabaseEmpty('leads');
    }

    public function test_form_without_javascript_redirects_back_to_contacts(): void
    {
        $this->post(route('leads.store'), $this->validPayload())
            ->assertRedirect(route('kk.home').'#contacts')
            ->assertSessionHas('lead_sent');

        $this->assertDatabaseCount('leads', 1);

        $this->from(route('kk.home'))
            ->post(route('leads.store'), $this->validPayload(['name' => '']))
            ->assertSessionHasErrors('name');
    }

    public function test_submissions_are_rate_limited(): void
    {
        foreach (range(1, 5) as $attempt) {
            $this->postJson(route('leads.store'), $this->validPayload())->assertCreated();
        }

        $this->postJson(route('leads.store'), $this->validPayload())->assertTooManyRequests();
    }
}
