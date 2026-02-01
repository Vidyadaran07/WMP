<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->client = User::factory()->create(['role' => 'user']);
    }

    public function test_admin_can_create_project(): void
    {
        $projectData = [
            'user_id' => $this->client->id,
            'title' => 'Test Project',
            'description' => 'Project description',
            'start_date' => now()->format('Y-m-d'),
            'deadline' => now()->addDays(30)->format('Y-m-d'),
            'status' => 'planning',
        ];

        $response = $this->actingAs($this->admin)
            ->post('/admin/projects', $projectData);

        $response->assertRedirect();
        $this->assertDatabaseHas('projects', [
            'title' => 'Test Project',
            'user_id' => $this->client->id,
        ]);
    }

    public function test_client_can_view_own_projects(): void
    {
        $project = Project::factory()->create(['user_id' => $this->client->id]);

        $response = $this->actingAs($this->client)
            ->get('/my/projects');

        $response->assertStatus(200);
        $response->assertSee($project->title);
    }

    public function test_client_cannot_view_other_projects(): void
    {
        $otherClient = User::factory()->create(['role' => 'user']);
        $project = Project::factory()->create(['user_id' => $otherClient->id]);

        $response = $this->actingAs($this->client)
            ->get("/my/projects/{$project->id}");

        $response->assertStatus(403);
    }

    public function test_admin_can_assign_staff_to_project(): void
    {
        $project = Project::factory()->create(['user_id' => $this->client->id]);
        $staff = User::factory()->create(['role' => 'staff']);

        $response = $this->actingAs($this->admin)
            ->post("/admin/projects/{$project->id}/assign-staff", [
                'staff_id' => $staff->id,
                'role' => 'Developer',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('project_assignments', [
            'project_id' => $project->id,
            'staff_id' => $staff->id,
        ]);
    }
}

