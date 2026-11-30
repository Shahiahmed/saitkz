<?php

namespace Tests\Feature;

use App\Models\Lead;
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

        $this->actingAs(User::factory()->create());

        foreach (['/admin', '/admin/leads', '/admin/site-types', '/admin/addons', '/admin/projects', '/admin/reviews', '/admin/posts', '/admin/projects/create', '/admin/posts/create'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get("/admin/leads/{$lead->id}")->assertOk()->assertSee('Нұрлан');
        $this->get("/admin/leads/{$lead->id}/edit")->assertOk();
    }
}
