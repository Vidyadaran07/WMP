<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\DashboardMetricsService;
use App\Models\Bill;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Quotation;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Carbon\CarbonImmutable;

class ExportController extends Controller
{
    public function __construct(
        private DashboardMetricsService $metrics
    ) {
        $this->middleware(['auth', 'role:admin,staff']);
    }

    /**
     * Export dashboard data to PDF
     */
    public function dashboardPdf(Request $request, DashboardMetricsService $metrics)
    {
        $range = $request->input('range');
        $start = $request->input('start_date') ? CarbonImmutable::parse($request->input('start_date')) : null;
        $end = $request->input('end_date') ? CarbonImmutable::parse($request->input('end_date'))->endOfDay() : null;

        // Get all dashboard data
        $stats = $metrics->getStats($start, $end, $request->user());
        $leadsSeries = $metrics->getLeadsOverTime($start, $end, $request->user());
        $revenueMonthly = $metrics->getRevenueMonthly(6, $request->user());
        $quotesByStatus = $metrics->getQuotationsByStatus($request->user());
        $revenueTrend = $metrics->getRevenueTrend($request->user());
        $leadSourceBreakdown = $metrics->getLeadSourceBreakdown($request->user());
        $projectStatusDistribution = $metrics->getProjectStatusDistribution($request->user());
        $billPaymentStatus = $metrics->getBillPaymentStatus($request->user());
        $conversionFunnel = $metrics->getConversionFunnel($request->user());
        $topClientsByRevenue = $metrics->getTopClientsByRevenue(5, $request->user());
        $staffPerformance = $metrics->getStaffPerformance($request->user());

        $dateRange = $this->formatDateRange($range, $start, $end);

        // Check if PDF library is available
        if (class_exists('\Barryvdh\DomPDF\Facade\Pdf')) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.exports.dashboard-pdf', compact(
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
                'dateRange'
            ));
            
            return $pdf->download('dashboard-report-' . now()->format('Y-m-d') . '.pdf');
        }

        // Fallback: Return HTML view (can be printed as PDF from browser)
        return view('admin.exports.dashboard-pdf', compact(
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
            'dateRange'
        ));
    }

    /**
     * Export dashboard data to CSV
     */
    public function dashboardCsv(Request $request, DashboardMetricsService $metrics)
    {
        $range = $request->input('range');
        $start = $request->input('start_date') ? CarbonImmutable::parse($request->input('start_date')) : null;
        $end = $request->input('end_date') ? CarbonImmutable::parse($request->input('end_date'))->endOfDay() : null;

        $stats = $metrics->getStats($start, $end, $request->user());
        $leadsSeries = $metrics->getLeadsOverTime($start, $end, $request->user());
        $revenueTrend = $metrics->getRevenueTrend($request->user());
        $topClientsByRevenue = $metrics->getTopClientsByRevenue(10, $request->user());

        $filename = 'dashboard-export-' . now()->format('Y-m-d-H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($stats, $leadsSeries, $revenueTrend, $topClientsByRevenue, $range, $start, $end) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header Section
            fputcsv($file, ['Dashboard Export Report']);
            fputcsv($file, ['Generated:', now()->format('Y-m-d H:i:s')]);
            fputcsv($file, ['Date Range:', $this->formatDateRange($range, $start, $end)]);
            fputcsv($file, []); // Empty row

            // KPI Metrics
            fputcsv($file, ['Key Performance Indicators']);
            fputcsv($file, ['Metric', 'Value']);
            fputcsv($file, ['Total Leads', $stats['total_leads']]);
            fputcsv($file, ['Active Projects', $stats['active_projects']]);
            fputcsv($file, ['Open Tickets', $stats['open_tickets']]);
            fputcsv($file, ['Revenue (This Month)', '₹' . number_format($stats['revenue_month'], 2)]);
            fputcsv($file, ['Pending Quotations', $stats['pending_quotations']]);
            fputcsv($file, ['Active Staff', $stats['active_staff']]);
            fputcsv($file, []); // Empty row

            // Revenue Trend
            fputcsv($file, ['Revenue Trend (Last 12 Months)']);
            fputcsv($file, ['Month', 'Revenue (₹)']);
            foreach ($revenueTrend['labels'] as $index => $label) {
                fputcsv($file, [$label, number_format($revenueTrend['data'][$index] ?? 0, 2)]);
            }
            fputcsv($file, []); // Empty row

            // Leads Over Time
            if (!empty($leadsSeries['labels'])) {
                fputcsv($file, ['Leads Over Time']);
                fputcsv($file, ['Date', 'Leads']);
                foreach ($leadsSeries['labels'] as $index => $label) {
                    fputcsv($file, [$label, $leadsSeries['data'][$index] ?? 0]);
                }
                fputcsv($file, []); // Empty row
            }

            // Top Clients
            fputcsv($file, ['Top Clients by Revenue']);
            fputcsv($file, ['Client Name', 'Revenue (₹)']);
            foreach ($topClientsByRevenue['labels'] as $index => $client) {
                fputcsv($file, [$client, number_format($topClientsByRevenue['data'][$index] ?? 0, 2)]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export leads to CSV
     */
    public function leadsCsv(Request $request)
    {
        $query = Lead::query();
        
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('source') && $request->source) {
            $query->where('source', $request->source);
        }

        $leads = $query->with('creator')->latest()->get();
        $filename = 'leads-export-' . now()->format('Y-m-d-H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($leads) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM for Excel

            fputcsv($file, ['Name', 'Email', 'Phone', 'Company', 'Source', 'Status', 'Created By', 'Created At']);
            
            foreach ($leads as $lead) {
                fputcsv($file, [
                    $lead->name,
                    $lead->email,
                    $lead->phone,
                    $lead->company,
                    ucfirst(str_replace('_', ' ', $lead->source ?? 'other')),
                    ucfirst($lead->status ?? 'new'),
                    $lead->creator->name ?? 'N/A',
                    $lead->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export projects to CSV
     */
    public function projectsCsv(Request $request)
    {
        $query = Project::query()->with('user');
        
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $projects = $query->latest()->get();
        $filename = 'projects-export-' . now()->format('Y-m-d-H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($projects) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, ['Title', 'Client', 'Status', 'Start Date', 'End Date', 'Budget', 'Progress (%)', 'Created At']);
            
            foreach ($projects as $project) {
                fputcsv($file, [
                    $project->title,
                    $project->user->name ?? 'N/A',
                    ucfirst(str_replace('_', ' ', $project->status)),
                    $project->start_date ? $project->start_date->format('Y-m-d') : 'N/A',
                    $project->end_date ? $project->end_date->format('Y-m-d') : 'N/A',
                    $project->budget ? '₹' . number_format($project->budget, 2) : 'N/A',
                    $project->progress ?? 0,
                    $project->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Format date range for display
     */
    private function formatDateRange(?string $range, ?CarbonImmutable $start, ?CarbonImmutable $end): string
    {
        if ($range) {
            return match($range) {
                'today' => 'Today',
                '7d' => 'Last 7 Days',
                '30d' => 'Last 30 Days',
                '90d' => 'Last 90 Days',
                default => 'Custom Range',
            };
        }

        if ($start && $end) {
            return $start->format('M d, Y') . ' - ' . $end->format('M d, Y');
        }

        return 'All Time';
    }
}

