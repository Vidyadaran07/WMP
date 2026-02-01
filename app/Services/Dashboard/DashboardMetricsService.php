<?php

namespace App\Services\Dashboard;

use App\Models\Bill;
use App\Models\Lead;
use App\Models\Message;
use App\Models\Payment;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\Quotation;
use App\Models\Staff;
use App\Models\SupportTicket;
use App\Models\SupportTicketConversation;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Support\Facades\DB;

class DashboardMetricsService
{
    public function __construct(private CacheRepository $cache)
    {
    }

    private function cacheStore(): CacheRepository
    {
        try {
            return method_exists($this->cache, 'tags') ? $this->cache->tags(['dashboard']) : $this->cache;
        } catch (\BadMethodCallException $e) {
            return $this->cache;
        }
    }

    public function getStats(?CarbonImmutable $start, ?CarbonImmutable $end, ?User $viewer = null): array
    {
        $cacheKey = $this->key('stats', $start, $end, $viewer);
        $store = $this->cacheStore();
        return $store->remember($cacheKey, now()->addMinutes(5), function () use ($start, $end, $viewer) {
            return [
                'total_leads' => $this->countLeads($start, $end, $viewer),
                'active_projects' => $this->countActiveProjects($viewer),
                'open_tickets' => $this->countOpenTickets($viewer),
                'revenue_month' => $this->sumRevenueForMonth($start, $end, $viewer),
                'pending_quotations' => $this->countPendingQuotations($viewer),
                'pending_bills_count' => $this->countPendingBills($viewer),
                'pending_bills_amount' => $this->sumPendingBillsAmount($viewer),
                'high_priority_tickets' => $this->countHighPriorityTickets($viewer),
                'active_staff' => $this->countActiveStaff($viewer),
                
                // Additional KPIs
                'total_revenue_all_time' => $this->sumTotalRevenueAllTime($viewer),
                'average_project_value' => $this->calculateAverageProjectValue($viewer),
                'lead_conversion_rate' => $this->calculateLeadConversionRate(),
                'active_clients' => $this->countActiveClients(),
                'overdue_bills_count' => $this->countOverdueBills(),
                'overdue_bills_amount' => $this->sumOverdueBillsAmount(),
                'unread_messages' => $this->countUnreadAdminMessages($viewer),
                'avg_response_time' => $this->calculateAverageResponseTime($viewer),
                'monthly_growth' => $this->calculateMonthlyGrowth(),
            ];
        });
    }

    public function getLeadsOverTime(?CarbonImmutable $start, ?CarbonImmutable $end, ?User $viewer = null): array
    {
        $cacheKey = $this->key('leadsSeries', $start, $end, $viewer);
        $store = $this->cacheStore();
        $viewer = $viewer; // keep signature parity
        return $store->remember($cacheKey, now()->addMinutes(5), function () use ($start, $end, $viewer) {
            $from = $start ?? now()->startOfMonth()->toImmutable();
            $to = $end ?? now()->endOfDay()->toImmutable();

            $period = new \DatePeriod($from, new \DateInterval('P1D'), $to->addDay());
            $buckets = [];
            foreach ($period as $date) {
                $key = $date->format('Y-m-d');
                $buckets[$key] = 0;
            }

            $rows = Lead::selectRaw('DATE(created_at) as d, COUNT(*) as c')
                ->when($from, fn($q) => $q->where('created_at', '>=', $from))
                ->when($to, fn($q) => $q->where('created_at', '<=', $to))
                ->when($viewer && method_exists($viewer, 'isStaff') && $viewer->isStaff(), function ($q) use ($viewer) {
                    $q->where('created_by', $viewer->id);
                })
                ->groupBy('d')
                ->orderBy('d')
                ->get();

            foreach ($rows as $r) {
                $buckets[$r->d] = (int) $r->c;
            }
            return [
                'labels' => array_keys($buckets),
                'data' => array_values($buckets),
            ];
        });
    }

    public function getRevenueMonthly(int $months = 6, ?User $viewer = null): array
    {
        $cacheKey = "dash:revenueMonthly:{$months}";
        $store = $this->cacheStore();
        return $store->remember($cacheKey, now()->addMinutes(10), function () use ($months) {
            $labels = [];
            $data = [];
            for ($i = $months - 1; $i >= 0; $i--) {
                $month = now()->copy()->subMonths($i);
                $labels[] = $month->format('M Y');
                $sum = (float) Bill::where('status', 'paid')
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->sum('total');
                $data[] = round($sum, 2);
            }
            return compact('labels', 'data');
        });
    }

    public function getQuotationsByStatus(?User $viewer = null): array
    {
        $cacheKey = 'dash:quotesByStatus';
        $store = $this->cacheStore();
        return $store->remember($cacheKey, now()->addMinutes(10), function () {
            $statuses = ['draft', 'sent', 'accepted', 'rejected'];
            $counts = [];
            foreach ($statuses as $s) {
                $counts[$s] = Quotation::where('status', $s)->count();
            }
            return $counts;
        });
    }

    /**
     * Get revenue trend data for the last 12 months (line chart)
     */
    public function getRevenueTrend(?User $viewer = null): array
    {
        $cacheKey = 'dash:revenueTrend:12';
        $store = $this->cacheStore();
        return $store->remember($cacheKey, now()->addMinutes(10), function () {
            $labels = [];
            $data = [];
            for ($i = 11; $i >= 0; $i--) {
                $month = now()->copy()->subMonths($i);
                $labels[] = $month->format('M Y');
                $sum = (float) Bill::where('status', 'paid')
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->sum('total');
                $data[] = round($sum, 2);
            }
            return compact('labels', 'data');
        });
    }

    /**
     * Get lead source breakdown (pie chart)
     */
    public function getLeadSourceBreakdown(?User $viewer = null): array
    {
        $cacheKey = 'dash:leadSourceBreakdown';
        $store = $this->cacheStore();
        return $store->remember($cacheKey, now()->addMinutes(10), function () use ($viewer) {
            $query = Lead::selectRaw('source, COUNT(*) as count')
                ->groupBy('source');
            
            if ($viewer && method_exists($viewer, 'isStaff') && $viewer->isStaff()) {
                $query->where('created_by', $viewer->id);
            }
            
            $results = $query->get();
            $labels = [];
            $data = [];
            $colorsMap = [
                'contact_form' => '#3b82f6',
                'manual' => '#10b981',
                'phone' => '#f59e0b',
                'email' => '#ef4444',
                'whatsapp' => '#06b6d4',
                'referral' => '#8b5cf6',
                'other' => '#64748b',
            ];
            
            // Create a map of existing results
            $resultMap = [];
            foreach ($results as $result) {
                $source = $result->source ?? 'other';
                $resultMap[$source] = (int) $result->count;
            }
            
            // Build labels, data, and colors arrays in consistent order
            $allSources = ['contact_form', 'manual', 'phone', 'email', 'whatsapp', 'referral', 'other'];
            $colors = [];
            
            foreach ($allSources as $source) {
                $label = ucfirst(str_replace('_', ' ', $source));
                $labels[] = $label;
                $data[] = $resultMap[$source] ?? 0;
                $colors[] = $colorsMap[$source];
            }
            
            return [
                'labels' => $labels,
                'data' => $data,
                'colors' => $colors,
            ];
        });
    }

    /**
     * Get project status distribution (doughnut chart)
     */
    public function getProjectStatusDistribution(?User $viewer = null): array
    {
        $cacheKey = 'dash:projectStatusDist';
        $store = $this->cacheStore();
        return $store->remember($cacheKey, now()->addMinutes(10), function () {
            $statuses = ['planning', 'in_progress', 'on_hold', 'completed', 'cancelled'];
            $counts = [];
            $colors = [
                'planning' => '#3b82f6',
                'in_progress' => '#10b981',
                'on_hold' => '#f59e0b',
                'completed' => '#06b6d4',
                'cancelled' => '#ef4444',
            ];
            
            foreach ($statuses as $status) {
                $counts[$status] = Project::where('status', $status)->count();
            }
            
            return [
                'labels' => array_map(fn($s) => ucfirst(str_replace('_', ' ', $s)), $statuses),
                'data' => array_values($counts),
                'colors' => array_values($colors),
            ];
        });
    }

    /**
     * Get bill payment status (stacked bar chart)
     */
    public function getBillPaymentStatus(?User $viewer = null): array
    {
        $cacheKey = 'dash:billPaymentStatus';
        $store = $this->cacheStore();
        return $store->remember($cacheKey, now()->addMinutes(10), function () {
            $labels = [];
            $paidData = [];
            $pendingData = [];
            
            // Get data for last 6 months
            for ($i = 5; $i >= 0; $i--) {
                $month = now()->copy()->subMonths($i);
                $labels[] = $month->format('M Y');
                
                $paid = (float) Bill::where('status', 'paid')
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->sum('total');
                $paidData[] = round($paid, 2);
                
                $pending = (float) Bill::where('status', '!=', 'paid')
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->sum('total');
                $pendingData[] = round($pending, 2);
            }
            
            return [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Paid',
                        'data' => $paidData,
                        'backgroundColor' => '#10b981',
                    ],
                    [
                        'label' => 'Pending',
                        'data' => $pendingData,
                        'backgroundColor' => '#f59e0b',
                    ],
                ],
            ];
        });
    }

    /**
     * Get conversion funnel data (Lead → Quotation → Bill → Payment)
     */
    public function getConversionFunnel(?User $viewer = null): array
    {
        $cacheKey = 'dash:conversionFunnel';
        $store = $this->cacheStore();
        return $store->remember($cacheKey, now()->addMinutes(10), function () {
            $totalLeads = Lead::count();
            $totalQuotations = Quotation::count();
            $totalBills = Bill::count();
            $totalPaidBills = Bill::where('status', 'paid')->count();
            
            // Calculate conversion rates
            $leadToQuoteRate = $totalLeads > 0 ? ($totalQuotations / $totalLeads) * 100 : 0;
            $quoteToBillRate = $totalQuotations > 0 ? ($totalBills / $totalQuotations) * 100 : 0;
            $billToPaidRate = $totalBills > 0 ? ($totalPaidBills / $totalBills) * 100 : 0;
            
            return [
                'labels' => ['Leads', 'Quotations', 'Bills', 'Paid'],
                'data' => [$totalLeads, $totalQuotations, $totalBills, $totalPaidBills],
                'conversionRates' => [
                    'lead_to_quote' => round($leadToQuoteRate, 2),
                    'quote_to_bill' => round($quoteToBillRate, 2),
                    'bill_to_paid' => round($billToPaidRate, 2),
                ],
                'colors' => ['#3b82f6', '#10b981', '#f59e0b', '#06b6d4'],
            ];
        });
    }

    /**
     * Get top clients by revenue (horizontal bar chart)
     */
    public function getTopClientsByRevenue(int $limit = 5, ?User $viewer = null): array
    {
        $cacheKey = "dash:topClients:{$limit}";
        $store = $this->cacheStore();
        return $store->remember($cacheKey, now()->addMinutes(10), function () use ($limit) {
            $clients = User::where('role', 'user')
                ->withSum(['bills' => function($query) {
                    $query->where('status', 'paid');
                }], 'total')
                ->having('bills_sum_total', '>', 0)
                ->orderByDesc('bills_sum_total')
                ->limit($limit)
                ->get();
            
            $labels = [];
            $data = [];
            
            foreach ($clients as $client) {
                $labels[] = $client->name ?: $client->email;
                $data[] = (float) ($client->bills_sum_total ?? 0);
            }
            
            return [
                'labels' => $labels,
                'data' => $data,
            ];
        });
    }

    /**
     * Get staff performance metrics
     */
    public function getStaffPerformance(?User $viewer = null): array
    {
        $cacheKey = 'dash:staffPerformance';
        $store = $this->cacheStore();
        return $store->remember($cacheKey, now()->addMinutes(10), function () {
            $staffMembers = Staff::with('user')
                ->where('is_active', true)
                ->get();
            
            $labels = [];
            $projectsData = [];
            $ticketsData = [];
            
            foreach ($staffMembers as $staff) {
                $user = $staff->user;
                if (!$user) continue;
                
                $labels[] = $user->name ?: $user->email;
                
                // Count projects assigned to this staff member
                $projectCount = ProjectAssignment::where('staff_id', $staff->id)->count();
                $projectsData[] = $projectCount;
                
                // Count support tickets assigned to this staff member's user account
                $ticketCount = SupportTicket::where('assigned_staff_id', $user->id)->count();
                $ticketsData[] = $ticketCount;
            }
            
            return [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Projects',
                        'data' => $projectsData,
                        'backgroundColor' => '#3b82f6',
                    ],
                    [
                        'label' => 'Support Tickets',
                        'data' => $ticketsData,
                        'backgroundColor' => '#10b981',
                    ],
                ],
            ];
        });
    }

    private function countLeads(?CarbonImmutable $start, ?CarbonImmutable $end, ?User $viewer): int
    {
        $q = Lead::query();
        if ($start) { $q->where('created_at', '>=', $start); }
        if ($end) { $q->where('created_at', '<=', $end); }
        if ($viewer && method_exists($viewer, 'isStaff') && $viewer->isStaff()) {
            $q->where('created_by', $viewer->id);
        }
        return $q->count();
    }

    private function countActiveProjects(?User $viewer): int
    {
        $query = Project::whereIn('status', ['planning', 'in_progress']);
        
        // If staff member, only count their assigned projects
        if ($viewer && method_exists($viewer, 'isStaff') && $viewer->isStaff()) {
            $staff = Staff::where('user_id', $viewer->id)->first();
            if ($staff) {
                $projectIds = ProjectAssignment::where('staff_id', $staff->id)
                    ->pluck('project_id');
                $query->whereIn('id', $projectIds);
            } else {
                return 0;
            }
        }
        
        return $query->count();
    }

    private function countOpenTickets(?User $viewer): int
    {
        $q = SupportTicket::whereIn('status', ['open', 'in_progress']);
        if ($viewer && method_exists($viewer, 'isStaff') && $viewer->isStaff()) {
            $q->where('assigned_staff_id', $viewer->id);
        }
        return $q->count();
    }

    private function countHighPriorityTickets(?User $viewer): int
    {
        $q = SupportTicket::whereIn('status', ['open', 'in_progress'])
            ->whereIn('priority', ['high', 'urgent']);

        if ($viewer && method_exists($viewer, 'isStaff') && $viewer->isStaff()) {
            $q->where('assigned_staff_id', $viewer->id);
        }

        return $q->count();
    }

    private function sumRevenueForMonth(?CarbonImmutable $start, ?CarbonImmutable $end, ?User $viewer): float
    {
        // If a range is provided, sum within range; otherwise current month
        $q = Bill::where('status', 'paid');
        if ($start) { $q->where('created_at', '>=', $start); }
        if ($end) { $q->where('created_at', '<=', $end); }
        if (!$start && !$end) {
            $q->whereMonth('created_at', now()->month);
        }
        return (float) $q->sum('total');
    }

    private function countPendingQuotations(?User $viewer): int
    {
        return Quotation::whereIn('status', ['draft', 'sent'])->count();
    }

    private function countPendingBills(?User $viewer): int
    {
        $query = Bill::where('status', 'pending');

        if ($viewer && method_exists($viewer, 'isStaff') && $viewer->isStaff()) {
            $staff = Staff::where('user_id', $viewer->id)->first();
            if ($staff) {
                $projectIds = ProjectAssignment::where('staff_id', $staff->id)
                    ->pluck('project_id');
                $query->whereHas('user.projects', function ($q) use ($projectIds) {
                    $q->whereIn('id', $projectIds);
                });
            } else {
                return 0;
            }
        }

        return $query->count();
    }

    private function sumPendingBillsAmount(?User $viewer): float
    {
        $query = Bill::where('status', 'pending');

        if ($viewer && method_exists($viewer, 'isStaff') && $viewer->isStaff()) {
            $staff = Staff::where('user_id', $viewer->id)->first();
            if ($staff) {
                $projectIds = ProjectAssignment::where('staff_id', $staff->id)
                    ->pluck('project_id');
                $query->whereHas('user.projects', function ($q) use ($projectIds) {
                    $q->whereIn('id', $projectIds);
                });
            } else {
                return 0.0;
            }
        }

        return (float) $query->sum('total');
    }

    private function countActiveStaff(?User $viewer): int
    {
        return User::where('role', 'staff')->where('status', 'active')->count();
    }

    /**
     * Get consolidated pending items for quick admin action.
     */
    public function getPendingItems(?User $viewer = null): array
    {
        $cacheKey = 'dash:pendingItems:' . ($viewer?->id ?? 'all');
        $store = $this->cacheStore();

        return $store->remember($cacheKey, now()->addMinutes(2), function () use ($viewer) {
            $isStaff = $viewer && method_exists($viewer, 'isStaff') && $viewer->isStaff();
            $projectIds = collect();

            if ($isStaff) {
                $staff = Staff::where('user_id', $viewer->id)->first();
                if ($staff) {
                    $projectIds = ProjectAssignment::where('staff_id', $staff->id)->pluck('project_id');
                }
            }

            // Pending quotations
            $quotationsQuery = Quotation::with('user')
                ->whereIn('status', ['draft', 'sent'])
                ->orderByDesc('created_at');

            if ($isStaff) {
                if ($projectIds->isEmpty()) {
                    $quotationsCollection = collect();
                } else {
                    $quotationsCollection = $quotationsQuery
                        ->whereHas('user.projects', function ($q) use ($projectIds) {
                            $q->whereIn('id', $projectIds);
                        })
                        ->limit(5)
                        ->get();
                }
            } else {
                $quotationsCollection = $quotationsQuery->limit(5)->get();
            }

            $quotations = $quotationsCollection->map(function (Quotation $quotation) {
                $client = $quotation->user?->name ?: $quotation->user?->email ?: 'N/A';

                return [
                    'id' => $quotation->id,
                    'number' => $quotation->quotation_number,
                    'client' => $client,
                    'amount' => (float) $quotation->total,
                    'status' => $quotation->status,
                    'created_at' => $quotation->created_at?->format('M d, Y'),
                    'age' => $quotation->created_at?->diffForHumans(),
                    'valid_until' => $quotation->valid_until?->format('M d, Y'),
                    'link' => route('admin.quotations.show', $quotation),
                ];
            })->values()->all();

            // Pending bills
            $billsQuery = Bill::with('user')
                ->whereIn('status', ['pending', 'overdue'])
                ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')
                ->orderBy('due_date');

            if ($isStaff) {
                if ($projectIds->isEmpty()) {
                    $billsCollection = collect();
                } else {
                    $billsCollection = $billsQuery
                        ->whereHas('user.projects', function ($q) use ($projectIds) {
                            $q->whereIn('id', $projectIds);
                        })
                        ->limit(5)
                        ->get();
                }
            } else {
                $billsCollection = $billsQuery->limit(5)->get();
            }

            $bills = $billsCollection->map(function (Bill $bill) {
                $client = $bill->user?->name ?: $bill->user?->email ?: 'N/A';

                return [
                    'id' => $bill->id,
                    'number' => $bill->bill_number,
                    'client' => $client,
                    'amount' => (float) $bill->total,
                    'status' => $bill->status,
                    'due_date' => $bill->due_date?->format('M d, Y'),
                    'age' => $bill->created_at?->diffForHumans(),
                    'link' => route('admin.bills.show', $bill),
                ];
            })->values()->all();

            // Pending support tickets
            $ticketsQuery = SupportTicket::with(['user', 'assignedStaff'])
                ->whereIn('status', ['open', 'in_progress'])
                ->orderByRaw("FIELD(priority, 'urgent', 'high', 'medium', 'low')")
                ->orderBy('created_at');

            if ($isStaff) {
                $ticketsQuery->where('assigned_staff_id', $viewer->id);
            }

            $tickets = $ticketsQuery->limit(5)->get()->map(function (SupportTicket $ticket) {
                $client = $ticket->user?->name ?: $ticket->user?->email ?: 'N/A';

                return [
                    'id' => $ticket->id,
                    'ticket_number' => $ticket->ticket_number,
                    'subject' => $ticket->subject,
                    'client' => $client,
                    'priority' => $ticket->priority,
                    'status' => $ticket->status,
                    'created_at' => $ticket->created_at?->format('M d, Y'),
                    'age' => $ticket->created_at?->diffForHumans(),
                    'assigned_to' => $ticket->assignedStaff?->name,
                    'link' => route('admin.support-tickets.show', $ticket),
                ];
            })->values()->all();

            return [
                'quotations' => $quotations,
                'bills' => $bills,
                'tickets' => $tickets,
            ];
        });
    }

    /**
     * Get upcoming deadlines widget data (projects, bills, quotations)
     */
    public function getUpcomingDeadlines(?User $viewer = null): array
    {
        $cacheKey = 'dash:upcomingDeadlines:' . ($viewer?->id ?? 'all');
        $store = $this->cacheStore();
        return $store->remember($cacheKey, now()->addMinutes(5), function () use ($viewer) {
            $sevenDaysFromNow = now()->addDays(7);
            $deadlines = [];

            // Projects with deadlines in next 7 days
            $projectQuery = Project::whereNotNull('end_date')
                ->where('end_date', '<=', $sevenDaysFromNow)
                ->where('end_date', '>=', now())
                ->whereNotIn('status', ['completed', 'cancelled']);
            
            // Filter by staff assignments if staff member
            if ($viewer && method_exists($viewer, 'isStaff') && $viewer->isStaff()) {
                $staff = Staff::where('user_id', $viewer->id)->first();
                if ($staff) {
                    $projectIds = ProjectAssignment::where('staff_id', $staff->id)
                        ->pluck('project_id');
                    $projectQuery->whereIn('id', $projectIds);
                } else {
                    $projectQuery->whereRaw('1 = 0'); // No results for staff without assignments
                }
            }
            
            $projects = $projectQuery->with('user')
                ->orderBy('end_date')
                ->limit(10)
                ->get();

            foreach ($projects as $project) {
                $daysLeft = now()->startOfDay()->diffInDays($project->end_date->startOfDay(), false);
                $deadlines[] = [
                    'type' => 'project',
                    'title' => $project->title,
                    'deadline' => $project->end_date->format('M d, Y'),
                    'days_left' => $daysLeft,
                    'urgency' => $daysLeft <= 1 ? 'urgent' : ($daysLeft <= 3 ? 'high' : 'medium'),
                    'link' => route('admin.projects.show', $project),
                    'user' => $project->user->name ?? 'N/A',
                ];
            }

            // Bills with due dates approaching
            $billQuery = Bill::whereNotNull('due_date')
                ->where('due_date', '<=', $sevenDaysFromNow)
                ->where('due_date', '>=', now())
                ->where('status', '!=', 'paid');
            
            // Filter by staff assignments if staff member
            if ($viewer && method_exists($viewer, 'isStaff') && $viewer->isStaff()) {
                $staff = Staff::where('user_id', $viewer->id)->first();
                if ($staff) {
                    $projectIds = ProjectAssignment::where('staff_id', $staff->id)
                        ->pluck('project_id');
                    $billQuery->whereHas('user.projects', function($q) use ($projectIds) {
                        $q->whereIn('id', $projectIds);
                    });
                } else {
                    $billQuery->whereRaw('1 = 0');
                }
            }
            
            $bills = $billQuery->with('user')
                ->orderBy('due_date')
                ->limit(10)
                ->get();

            foreach ($bills as $bill) {
                $daysLeft = now()->startOfDay()->diffInDays($bill->due_date->startOfDay(), false);
                $deadlines[] = [
                    'type' => 'bill',
                    'title' => $bill->bill_number,
                    'deadline' => $bill->due_date->format('M d, Y'),
                    'days_left' => $daysLeft,
                    'urgency' => $daysLeft <= 1 ? 'urgent' : ($daysLeft <= 3 ? 'high' : 'medium'),
                    'link' => route('admin.bills.show', $bill),
                    'amount' => '₹' . number_format($bill->total, 2),
                    'user' => $bill->user->name ?? 'N/A',
                ];
            }

            // Quotations expiring soon
            $quotationQuery = Quotation::whereNotNull('valid_until')
                ->where('valid_until', '<=', $sevenDaysFromNow)
                ->where('valid_until', '>=', now())
                ->whereNotIn('status', ['accepted', 'rejected']);
            
            // Filter by staff assignments if staff member
            if ($viewer && method_exists($viewer, 'isStaff') && $viewer->isStaff()) {
                $staff = Staff::where('user_id', $viewer->id)->first();
                if ($staff) {
                    $projectIds = ProjectAssignment::where('staff_id', $staff->id)
                        ->pluck('project_id');
                    $quotationQuery->whereHas('user.projects', function($q) use ($projectIds) {
                        $q->whereIn('id', $projectIds);
                    });
                } else {
                    $quotationQuery->whereRaw('1 = 0');
                }
            }
            
            $quotations = $quotationQuery->with('user')
                ->orderBy('valid_until')
                ->limit(10)
                ->get();

            foreach ($quotations as $quotation) {
                $daysLeft = now()->startOfDay()->diffInDays($quotation->valid_until->startOfDay(), false);
                $deadlines[] = [
                    'type' => 'quotation',
                    'title' => $quotation->quotation_number,
                    'deadline' => $quotation->valid_until->format('M d, Y'),
                    'days_left' => $daysLeft,
                    'urgency' => $daysLeft <= 1 ? 'urgent' : ($daysLeft <= 3 ? 'high' : 'medium'),
                    'link' => route('admin.quotations.show', $quotation),
                    'amount' => '₹' . number_format($quotation->total, 2),
                    'user' => $quotation->user->name ?? 'N/A',
                ];
            }

            // Sort by urgency and days left
            usort($deadlines, function($a, $b) {
                if ($a['urgency'] !== $b['urgency']) {
                    $urgencyOrder = ['urgent' => 0, 'high' => 1, 'medium' => 2];
                    return $urgencyOrder[$a['urgency']] <=> $urgencyOrder[$b['urgency']];
                }
                return $a['days_left'] <=> $b['days_left'];
            });

            return array_slice($deadlines, 0, 10); // Return top 10 most urgent
        });
    }

    /**
     * Get top performers widget data
     */
    public function getTopPerformers(?User $viewer = null): array
    {
        $cacheKey = 'dash:topPerformers';
        $store = $this->cacheStore();
        return $store->remember($cacheKey, now()->addMinutes(10), function () {
            // Top 5 clients by revenue
            $topClients = User::where('role', 'user')
                ->withSum(['bills' => function($query) {
                    $query->where('status', 'paid');
                }], 'total')
                ->having('bills_sum_total', '>', 0)
                ->orderByDesc('bills_sum_total')
                ->limit(5)
                ->get()
                ->map(function($client) {
                    return [
                        'name' => $client->name ?: $client->email,
                        'revenue' => (float) ($client->bills_sum_total ?? 0),
                        'type' => 'client',
                    ];
                });

            // Top 5 services by sales (if we track service sales)
            // This would require a relationship between services and bills/quotations
            // For now, we'll use service packages count as a proxy
            $topServices = \App\Models\Service::withCount('packages')
                ->orderByDesc('packages_count')
                ->limit(5)
                ->get()
                ->map(function($service) {
                    return [
                        'name' => $service->name,
                        'sales' => $service->packages_count,
                        'type' => 'service',
                    ];
                });

            // Top 5 products by sales
            $topProducts = \App\Models\Product::withCount('packages')
                ->orderByDesc('packages_count')
                ->limit(5)
                ->get()
                ->map(function($product) {
                    return [
                        'name' => $product->name,
                        'sales' => $product->packages_count,
                        'type' => 'product',
                    ];
                });

            // Best converting lead sources
            $leadSources = Lead::selectRaw('source, COUNT(*) as total, 
                SUM(CASE WHEN EXISTS (
                    SELECT 1 FROM projects WHERE projects.user_id = leads.created_by
                ) THEN 1 ELSE 0 END) as converted')
                ->groupBy('source')
                ->get()
                ->map(function($source) {
                    $conversionRate = $source->total > 0 
                        ? round(($source->converted / $source->total) * 100, 2)
                        : 0;
                    return [
                        'name' => ucfirst(str_replace('_', ' ', $source->source ?? 'other')),
                        'conversion_rate' => $conversionRate,
                        'total_leads' => $source->total,
                        'type' => 'lead_source',
                    ];
                })
                ->sortByDesc('conversion_rate')
                ->take(5);

            // Most active staff members
            $activeStaff = Staff::with('user')
                ->where('is_active', true)
                ->get()
                ->map(function($staff) {
                    $user = $staff->user;
                    if (!$user) return null;
                    
                    $projectCount = ProjectAssignment::where('staff_id', $staff->id)->count();
                    $ticketCount = SupportTicket::where('assigned_staff_id', $user->id)->count();
                    
                    return [
                        'name' => $user->name ?: $user->email,
                        'projects' => $projectCount,
                        'tickets' => $ticketCount,
                        'activity_score' => $projectCount + ($ticketCount * 0.5),
                        'type' => 'staff',
                    ];
                })
                ->filter()
                ->sortByDesc('activity_score')
                ->take(5);

            return [
                'top_clients' => $topClients->values()->all(),
                'top_services' => $topServices->values()->all(),
                'top_products' => $topProducts->values()->all(),
                'best_lead_sources' => $leadSources->values()->all(),
                'most_active_staff' => $activeStaff->values()->all(),
            ];
        });
    }

    /**
     * Get alerts and notifications widget data
     */
    public function getAlertsAndNotifications(?User $viewer = null): array
    {
        $cacheKey = 'dash:alertsNotifications:' . ($viewer?->id ?? 'all');
        $store = $this->cacheStore();
        return $store->remember($cacheKey, now()->addMinutes(5), function () use ($viewer) {
            $alerts = [];

            // Overdue bills requiring attention
            $overdueBillQuery = Bill::where('status', '!=', 'paid')
                ->whereNotNull('due_date')
                ->where('due_date', '<', now()->startOfDay());
            
            // Filter by staff assignments if staff member
            if ($viewer && method_exists($viewer, 'isStaff') && $viewer->isStaff()) {
                $staff = Staff::where('user_id', $viewer->id)->first();
                if ($staff) {
                    $projectIds = ProjectAssignment::where('staff_id', $staff->id)
                        ->pluck('project_id');
                    $overdueBillQuery->whereHas('user.projects', function($q) use ($projectIds) {
                        $q->whereIn('id', $projectIds);
                    });
                } else {
                    $overdueBillQuery->whereRaw('1 = 0');
                }
            }
            
            $overdueBills = $overdueBillQuery->with('user')
                ->orderByDesc('due_date')
                ->limit(5)
                ->get();

            foreach ($overdueBills as $bill) {
                $alerts[] = [
                    'type' => 'overdue_bill',
                    'title' => 'Overdue Bill: ' . $bill->bill_number,
                    'message' => 'Bill of ₹' . number_format($bill->total, 2) . ' is overdue',
                    'priority' => 'high',
                    'link' => route('admin.bills.show', $bill),
                    'created_at' => $bill->due_date,
                ];
            }

            // High-priority support tickets
            $ticketQuery = SupportTicket::whereIn('priority', ['high', 'urgent'])
                ->whereIn('status', ['open', 'in_progress']);
            
            if ($viewer && method_exists($viewer, 'isStaff') && $viewer->isStaff()) {
                $ticketQuery->where('assigned_staff_id', $viewer->id);
            }
            
            $highPriorityTickets = $ticketQuery->with('user')
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();

            foreach ($highPriorityTickets as $ticket) {
                $alerts[] = [
                    'type' => 'high_priority_ticket',
                    'title' => 'High Priority Ticket: ' . $ticket->ticket_number,
                    'message' => $ticket->subject . ' - ' . ucfirst($ticket->priority) . ' priority',
                    'priority' => $ticket->priority === 'urgent' ? 'urgent' : 'high',
                    'link' => route('admin.support-tickets.show', $ticket),
                    'created_at' => $ticket->created_at,
                ];
            }

            // Projects behind schedule
            $behindScheduleQuery = Project::whereNotNull('end_date')
                ->where('end_date', '<', now()->startOfDay())
                ->whereNotIn('status', ['completed', 'cancelled']);
            
            // Filter by staff assignments if staff member
            if ($viewer && method_exists($viewer, 'isStaff') && $viewer->isStaff()) {
                $staff = Staff::where('user_id', $viewer->id)->first();
                if ($staff) {
                    $projectIds = ProjectAssignment::where('staff_id', $staff->id)
                        ->pluck('project_id');
                    $behindScheduleQuery->whereIn('id', $projectIds);
                } else {
                    $behindScheduleQuery->whereRaw('1 = 0');
                }
            }
            
            $behindScheduleProjects = $behindScheduleQuery->with('user')
                ->orderBy('end_date')
                ->limit(5)
                ->get();

            foreach ($behindScheduleProjects as $project) {
                $daysOverdue = now()->diffInDays($project->end_date);
                $alerts[] = [
                    'type' => 'behind_schedule',
                    'title' => 'Project Behind Schedule: ' . $project->title,
                    'message' => 'Deadline was ' . $daysOverdue . ' day(s) ago',
                    'priority' => 'medium',
                    'link' => route('admin.projects.show', $project),
                    'created_at' => $project->end_date,
                ];
            }

            // Sort by priority and date
            usort($alerts, function($a, $b) {
                $priorityOrder = ['urgent' => 0, 'high' => 1, 'medium' => 2];
                if ($priorityOrder[$a['priority']] !== $priorityOrder[$b['priority']]) {
                    return $priorityOrder[$a['priority']] <=> $priorityOrder[$b['priority']];
                }
                return $b['created_at'] <=> $a['created_at'];
            });

            return array_slice($alerts, 0, 10); // Return top 10 alerts
        });
    }

    /**
     * Get quick stats table data
     */
    public function getQuickStats(?User $viewer = null): array
    {
        $cacheKey = 'dash:quickStats';
        $store = $this->cacheStore();
        return $store->remember($cacheKey, now()->addMinutes(10), function () {
            // Breakdown by service category
            $serviceCategories = \App\Models\ServiceCategory::withCount('services')
                ->orderByDesc('services_count')
                ->get()
                ->map(function($category) {
                    return [
                        'category' => $category->name,
                        'count' => $category->services_count,
                        'type' => 'service_category',
                    ];
                });

            // Revenue by payment method (if tracked in payments)
            $paymentMethods = Payment::selectRaw('payment_method, COUNT(*) as count, SUM(amount) as total')
                ->where('status', 'completed')
                ->groupBy('payment_method')
                ->get()
                ->map(function($payment) {
                    return [
                        'method' => ucfirst($payment->payment_method ?? 'Unknown'),
                        'count' => $payment->count,
                        'total' => (float) $payment->total,
                        'type' => 'payment_method',
                    ];
                });

            // Time-based analytics (peak hours)
            $peakHours = Lead::selectRaw('HOUR(created_at) as hour, COUNT(*) as count')
                ->groupBy('hour')
                ->orderByDesc('count')
                ->limit(5)
                ->get()
                ->map(function($hour) {
                    $timeLabel = $hour->hour < 12 
                        ? ($hour->hour . ':00 AM')
                        : (($hour->hour == 12 ? '12:00 PM' : ($hour->hour - 12) . ':00 PM'));
                    return [
                        'time' => $timeLabel,
                        'count' => $hour->count,
                        'type' => 'peak_time',
                    ];
                });

            return [
                'service_categories' => $serviceCategories->values()->all(),
                'payment_methods' => $paymentMethods->values()->all(),
                'peak_hours' => $peakHours->values()->all(),
            ];
        });
    }

    /**
     * Calculate total revenue (all time) from paid bills
     */
    private function sumTotalRevenueAllTime(?User $viewer): float
    {
        $query = Bill::where('status', 'paid');
        
        // If staff member, only count revenue from their assigned projects
        if ($viewer && method_exists($viewer, 'isStaff') && $viewer->isStaff()) {
            // Get staff ID
            $staff = Staff::where('user_id', $viewer->id)->first();
            if ($staff) {
                $projectIds = ProjectAssignment::where('staff_id', $staff->id)
                    ->pluck('project_id');
                $query->whereHas('user.projects', function($q) use ($projectIds) {
                    $q->whereIn('id', $projectIds);
                });
            } else {
                return 0.0;
            }
        }
        
        return (float) $query->sum('total');
    }

    /**
     * Calculate average project value (average bill amount)
     */
    private function calculateAverageProjectValue(?User $viewer): float
    {
        $query = Bill::query();
        
        if ($viewer && method_exists($viewer, 'isStaff') && $viewer->isStaff()) {
            $staff = Staff::where('user_id', $viewer->id)->first();
            if ($staff) {
                $projectIds = ProjectAssignment::where('staff_id', $staff->id)
                    ->pluck('project_id');
                $query->whereHas('user.projects', function($q) use ($projectIds) {
                    $q->whereIn('id', $projectIds);
                });
            } else {
                return 0.0;
            }
        }
        
        $avg = $query->avg('total');
        return $avg ? round((float) $avg, 2) : 0.0;
    }

    /**
     * Calculate lead conversion rate (leads that became projects)
     */
    private function calculateLeadConversionRate(): float
    {
        $totalLeads = Lead::count();
        if ($totalLeads === 0) {
            return 0.0;
        }
        
        // Count leads where user exists with same email and has projects
        $convertedCount = Lead::whereExists(function($query) {
            $query->select(DB::raw(1))
                ->from('users')
                ->whereColumn('users.email', 'leads.email')
                ->whereExists(function($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('projects')
                        ->whereColumn('projects.user_id', 'users.id');
                });
        })->count();
        
        if ($convertedCount > 0) {
            return round(($convertedCount / $totalLeads) * 100, 2);
        }
        
        // Fallback: Simple calculation based on projects vs leads
        $totalProjects = Project::count();
        if ($totalProjects > 0 && $totalLeads > 0) {
            return round(min(($totalProjects / $totalLeads) * 100, 100), 2);
        }
        
        return 0.0;
    }

    /**
     * Count active clients (users with active projects)
     */
    private function countActiveClients(): int
    {
        return User::where('role', 'user')
            ->whereHas('projects', function($query) {
                $query->whereIn('status', ['planning', 'in_progress']);
            })
            ->distinct()
            ->count('users.id');
    }

    /**
     * Count overdue bills
     */
    private function countOverdueBills(): int
    {
        return Bill::where('status', '!=', 'paid')
            ->whereNotNull('due_date')
            ->where('due_date', '<', now()->startOfDay())
            ->count();
    }

    /**
     * Sum overdue bills amount
     */
    private function sumOverdueBillsAmount(): float
    {
        return (float) Bill::where('status', '!=', 'paid')
            ->whereNotNull('due_date')
            ->where('due_date', '<', now()->startOfDay())
            ->sum('total');
    }

    /**
     * Count unread messages for admin/staff
     */
    private function countUnreadAdminMessages(?User $viewer): int
    {
        if (!$viewer || ($viewer->role !== 'admin' && !$viewer->isStaff())) {
            return 0;
        }
        
        // Count messages where admin/staff is recipient and not read
        return Message::where('recipient_id', $viewer->id)
            ->where('is_read', false)
            ->count();
    }

    /**
     * Calculate average response time for support tickets (in hours)
     */
    private function calculateAverageResponseTime(?User $viewer): float
    {
        $query = SupportTicket::query()
            ->whereNotNull('assigned_staff_id');
        
        if ($viewer && method_exists($viewer, 'isStaff') && $viewer->isStaff()) {
            $query->where('assigned_staff_id', $viewer->id);
        }
        
        // Get tickets with first response times
        $tickets = $query->get();
        
        $responseTimes = [];
        foreach ($tickets as $ticket) {
            // Get first staff response (conversation by assigned staff)
            $firstStaffResponse = SupportTicketConversation::where('support_ticket_id', $ticket->id)
                ->where('created_by', $ticket->assigned_staff_id)
                ->orderBy('created_at')
                ->first();
            
            if ($firstStaffResponse && $ticket->created_at) {
                $hours = $ticket->created_at->diffInHours($firstStaffResponse->created_at);
                if ($hours >= 0) {
                    $responseTimes[] = $hours;
                }
            }
        }
        
        if (empty($responseTimes)) {
            return 0.0;
        }
        
        return round(array_sum($responseTimes) / count($responseTimes), 2);
    }

    /**
     * Calculate monthly growth percentage
     */
    private function calculateMonthlyGrowth(): float
    {
        $currentMonth = Bill::where('status', 'paid')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total');
        
        $lastMonth = Bill::where('status', 'paid')
            ->whereYear('created_at', now()->subMonth()->year)
            ->whereMonth('created_at', now()->subMonth()->month)
            ->sum('total');
        
        if ($lastMonth == 0) {
            return $currentMonth > 0 ? 100.0 : 0.0;
        }
        
        $growth = (($currentMonth - $lastMonth) / $lastMonth) * 100;
        return round($growth, 2);
    }

    private function key(string $prefix, ?CarbonImmutable $start, ?CarbonImmutable $end, ?User $viewer): string
    {
        $uid = $viewer?->id ?? 'all';
        $s = $start?->toDateString() ?? 'null';
        $e = $end?->toDateString() ?? 'null';
        return "dash:{$prefix}:{$uid}:{$s}:{$e}";
    }
}


