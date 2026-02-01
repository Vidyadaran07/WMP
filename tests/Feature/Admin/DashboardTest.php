<?php

namespace Tests\Feature\Admin;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_access_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard.index');
    }

    public function test_staff_can_access_dashboard(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $response = $this->actingAs($staff)->get(route('admin.dashboard'));
        $response->assertStatus(200);
    }

    public function test_dashboard_shows_stats(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Lead::factory()->count(5)->create();
        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertSee('Total Leads');
        $response->assertStatus(200);
    }

    public function test_dashboard_date_range_filter(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin)->get(route('admin.dashboard', ['range' => '7d']));
        $response->assertStatus(200);
    }
}
