<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_can_view_leads(): void
    {
        Lead::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)
            ->get('/admin/leads');

        $response->assertStatus(200);
        $response->assertSee('Leads');
    }

    public function test_admin_can_create_lead(): void
    {
        $leadData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '1234567890',
            'source' => 'website',
            'status' => 'new',
        ];

        $response = $this->actingAs($this->admin)
            ->post('/admin/leads', $leadData);

        $response->assertRedirect();
        $this->assertDatabaseHas('leads', [
            'email' => 'john@example.com',
            'name' => 'John Doe',
        ]);
    }

    public function test_admin_can_update_lead_status(): void
    {
        $lead = Lead::factory()->create();

        $response = $this->actingAs($this->admin)
            ->put("/admin/leads/{$lead->id}/status", [
                'status' => 'contacted',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('leads', [
            'id' => $lead->id,
            'status' => 'contacted',
        ]);
    }

    public function test_user_cannot_access_leads(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)
            ->get('/admin/leads');

        $response->assertStatus(403);
    }
}

