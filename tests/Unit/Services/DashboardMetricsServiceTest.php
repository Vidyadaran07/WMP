<?php

namespace Tests\Unit\Services;

use App\Models\Bill;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Quotation;
use App\Models\SupportTicket;
use App\Models\User;
use App\Services\Dashboard\DashboardMetricsService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class DashboardMetricsServiceTest extends TestCase
{
    use RefreshDatabase;

    private DashboardMetricsService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new DashboardMetricsService(Cache::store());
    }

    public function test_get_stats_returns_array(): void
    {
        $stats = $this->service->getStats(null, null, null);
        $this->assertIsArray($stats);
        $this->assertArrayHasKey('total_leads', $stats);
        $this->assertArrayHasKey('active_projects', $stats);
    }

    public function test_get_stats_counts_leads(): void
    {
        Lead::factory()->count(3)->create();
        $stats = $this->service->getStats(null, null, null);
        $this->assertEquals(3, $stats['total_leads']);
    }

    public function test_get_leads_over_time(): void
    {
        Lead::factory()->create(['created_at' => now()->subDays(2)]);
        $series = $this->service->getLeadsOverTime(null, null, null);
        $this->assertArrayHasKey('labels', $series);
        $this->assertArrayHasKey('data', $series);
    }

    public function test_staff_scoped_leads(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        Lead::factory()->create(['created_by' => $staff->id]);
        Lead::factory()->create(['created_by' => null]);
        $stats = $this->service->getStats(null, null, $staff);
        $this->assertEquals(1, $stats['total_leads']);
    }
}
