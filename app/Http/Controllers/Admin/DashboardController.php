<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\DateRangeRequest;
use App\Services\Dashboard\DashboardMetricsService;
use App\Models\Lead;
use App\Models\Project;
use App\Models\SupportTicket;
use App\Models\Bill;
use App\Models\Quotation;
use App\Models\User;
use App\Models\UserPreference;
use App\Services\ActivityLogService;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function index(DateRangeRequest $request, DashboardMetricsService $metrics)
    {
        $range = $request->validatedRange();
        $start = $range['start']?->toImmutable();
        $end = $range['end']?->toImmutable();
        $stats = $metrics->getStats($start, $end, $request->user());
        $leadsSeries = $metrics->getLeadsOverTime($start, $end, $request->user());
        $revenueMonthly = $metrics->getRevenueMonthly(6, $request->user());
        $quotesByStatus = $metrics->getQuotationsByStatus($request->user());
        
        // Advanced Charts
        $revenueTrend = $metrics->getRevenueTrend($request->user());
        $leadSourceBreakdown = $metrics->getLeadSourceBreakdown($request->user());
        $projectStatusDistribution = $metrics->getProjectStatusDistribution($request->user());
        $billPaymentStatus = $metrics->getBillPaymentStatus($request->user());
        $conversionFunnel = $metrics->getConversionFunnel($request->user());
        $topClientsByRevenue = $metrics->getTopClientsByRevenue(5, $request->user());
        $staffPerformance = $metrics->getStaffPerformance($request->user());
        
        // Interactive Widgets
        $pendingItems = $metrics->getPendingItems($request->user());
        $upcomingDeadlines = $metrics->getUpcomingDeadlines($request->user());
        $topPerformers = $metrics->getTopPerformers($request->user());
        $alertsAndNotifications = $metrics->getAlertsAndNotifications($request->user());
        $quickStats = $metrics->getQuickStats($request->user());
        
        $recentActivities = $this->getRecentActivities();
        
        // Load user's dashboard preferences
        $preferences = UserPreference::getValue($request->user()->id, 'dashboard_widgets', null);
        
        // Get recent activities for timeline widget
        try {
            $recentActivitiesTimeline = app(ActivityLogService::class)
                ->getRecentActivities(20, null, null);
        } catch (\Exception $e) {
            // If activity logs table doesn't exist or service fails, return empty collection
            $recentActivitiesTimeline = new Collection([]);
        }

        return view('admin.dashboard.index', compact(
            'stats', 
            'leadsSeries', 
            'revenueMonthly', 
            'quotesByStatus', 
            'revenueTrend',
            'leadSourceBreakdown',
            'projectStatusDistribution',
            'billPaymentStatus',
            'conversionFunnel',
            'topClientsByRevenue',
            'staffPerformance',
               'pendingItems',
               'upcomingDeadlines',
               'topPerformers',
               'alertsAndNotifications',
               'quickStats',
               'recentActivities',
               'preferences',
               'recentActivitiesTimeline'
           ));
    }

    /**
     * Get recent activities for the dashboard
     */
    private function getRecentActivities(): array
    {
        $activities = [];

        // Recent Leads
        $recentLeads = Lead::with('creator')->latest()->take(3)->get();
        foreach ($recentLeads as $lead) {
            $activities[] = [
                'title' => 'New Lead: ' . $lead->name,
                'description' => 'Source: ' . ucfirst(str_replace('_', ' ', $lead->source ?? 'unknown')),
                'time' => $lead->created_at->diffForHumans(),
                'link' => route('admin.leads.show', $lead),
                'linkText' => 'View Lead',
                'icon' => '<svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>',
                'iconBg' => 'bg-blue-100',
                'created_at' => $lead->created_at,
            ];
        }

        // Recent Projects
        $recentProjects = Project::with('user')->latest()->take(3)->get();
        foreach ($recentProjects as $project) {
            $activities[] = [
                'title' => 'Project: ' . ($project->title ?? $project->name ?? 'Untitled'),
                'description' => 'Status: ' . ucfirst(str_replace('_', ' ', $project->status ?? 'unknown')),
                'time' => $project->created_at->diffForHumans(),
                'link' => route('admin.projects.show', $project),
                'linkText' => 'View Project',
                'icon' => '<svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>',
                'iconBg' => 'bg-green-100',
                'created_at' => $project->created_at,
            ];
        }

        // Recent Quotations
        $recentQuotations = Quotation::with('user')->latest()->take(3)->get();
        foreach ($recentQuotations as $quotation) {
            $activities[] = [
                'title' => 'Quotation: ' . $quotation->quotation_number,
                'description' => 'Amount: ₹' . number_format($quotation->total, 2) . ' | Status: ' . ucfirst($quotation->status),
                'time' => $quotation->created_at->diffForHumans(),
                'link' => route('admin.quotations.show', $quotation),
                'linkText' => 'View Quotation',
                'icon' => '<svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
                'iconBg' => 'bg-yellow-100',
                'created_at' => $quotation->created_at,
            ];
        }

        // Recent Bills
        $recentBills = Bill::with('user')->latest()->take(3)->get();
        foreach ($recentBills as $bill) {
            $activities[] = [
                'title' => 'Bill: ' . $bill->bill_number,
                'description' => 'Amount: ₹' . number_format($bill->total, 2) . ' | Status: ' . ucfirst($bill->status),
                'time' => $bill->created_at->diffForHumans(),
                'link' => route('admin.bills.show', $bill),
                'linkText' => 'View Bill',
                'icon' => '<svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
                'iconBg' => 'bg-purple-100',
                'created_at' => $bill->created_at,
            ];
        }

        // Recent Support Tickets
        $recentTickets = SupportTicket::with(['user', 'assignedStaff'])->latest()->take(3)->get();
        foreach ($recentTickets as $ticket) {
            $activities[] = [
                'title' => 'Ticket: ' . $ticket->ticket_number,
                'description' => $ticket->subject . ' | Priority: ' . ucfirst($ticket->priority ?? 'medium'),
                'time' => $ticket->created_at->diffForHumans(),
                'link' => route('admin.support-tickets.show', $ticket),
                'linkText' => 'View Ticket',
                'icon' => '<svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>',
                'iconBg' => 'bg-orange-100',
                'created_at' => $ticket->created_at,
            ];
        }

        // Sort by created_at descending and take latest 10
        usort($activities, function($a, $b) {
            return $b['created_at'] <=> $a['created_at'];
        });

        return array_slice($activities, 0, 10);
    }
}
