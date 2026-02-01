@extends('layouts.admin')

@section('title', 'Admin Dashboard - WMP Creative Agency')
@section('page-title', 'Dashboard')

@section('content')
<style>
    /* Mobile-specific optimizations */
    @media (max-width: 640px) {
        /* Improve touch targets on mobile */
        .kpi-card {
            min-height: 120px;
        }
        
        /* Better chart visibility on small screens */
        canvas {
            max-width: 100% !important;
            height: auto !important;
        }
        
        /* Optimize table scrolling */
        .overflow-y-auto {
            -webkit-overflow-scrolling: touch;
        }
        
        /* Improve button spacing */
        .gap-4 > * {
            margin-bottom: 0.5rem;
        }
    }
    
    /* Tablet optimizations */
    @media (min-width: 641px) and (max-width: 1024px) {
        .kpi-card {
            min-height: 140px;
        }
    }
</style>

<div class="max-w-5xl mx-auto space-y-6 lg:space-y-8">

<!-- Filters & Actions Card -->
<x-admin.card title="Filters & Actions" collapsible="true" id="dashboard-filters" defaultCollapsed="false">
    <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">
        <form method="GET" action="{{ route('admin.dashboard') }}" id="rangeForm" class="grid w-full gap-3 sm:grid-cols-2 lg:grid-cols-4 xl:max-w-4xl lg:gap-4">
            <div class="flex flex-col">
                <label for="range" class="block text-xs font-semibold text-gray-600 uppercase tracking-wide">Date Range</label>
                <select id="range" name="range" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Custom</option>
                    <option value="today" {{ request('range')==='today' ? 'selected' : '' }}>Today</option>
                    <option value="7d" {{ request('range')==='7d' ? 'selected' : '' }}>Last 7 days</option>
                    <option value="30d" {{ request('range')==='30d' ? 'selected' : '' }}>Last 30 days</option>
                    <option value="90d" {{ request('range')==='90d' ? 'selected' : '' }}>Last 90 days</option>
                </select>
            </div>
            <div class="flex flex-col">
                <label for="start_date" class="block text-xs font-semibold text-gray-600 uppercase tracking-wide">Start date</label>
                <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="flex flex-col">
                <label for="end_date" class="block text-xs font-semibold text-gray-600 uppercase tracking-wide">End date</label>
                <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="flex flex-col">
                <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition mt-auto">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Apply
                </button>
            </div>
        </form>
        <div class="flex items-center gap-2 flex-wrap justify-start xl:justify-end">
            @if (Route::has('admin.leads.index'))
            <a href="{{ route('admin.leads.index') }}" class="inline-flex items-center px-3 py-2 text-sm bg-gray-100 hover:bg-gray-200 rounded-md text-gray-700 transition">Add Lead</a>
            @endif
            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-3 py-2 text-sm bg-blue-50 hover:bg-blue-100 rounded-md text-blue-700 transition">New Product</a>
            <a href="{{ route('admin.services.create') }}" class="inline-flex items-center px-3 py-2 text-sm bg-green-50 hover:bg-green-100 rounded-md text-green-700 transition">New Service</a>
            
            <!-- Customize Dashboard Button -->
            <button type="button" id="customizeDashboardBtn" class="inline-flex items-center gap-2 px-3 py-2 text-sm bg-purple-50 hover:bg-purple-100 rounded-md text-purple-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                </svg>
                Customize
            </button>
            
            <!-- Export Dropdown -->
            <div class="relative inline-block">
                <button type="button" id="exportBtn" class="inline-flex items-center gap-2 px-3 py-2 text-sm bg-purple-50 hover:bg-purple-100 rounded-md text-purple-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export
                </button>
                <div id="exportDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-10 border border-gray-200">
                    <div class="py-1">
                        <a href="{{ route('admin.export.dashboard.pdf', request()->query()) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" target="_blank">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                                Export as PDF
                            </div>
                        </a>
                        <a href="{{ route('admin.export.dashboard.csv', request()->query()) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Export as CSV
                            </div>
                        </a>
                        <div class="border-t border-gray-200 my-1"></div>
                        <a href="{{ route('admin.export.leads.csv') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            Export Leads CSV
                        </a>
                        <a href="{{ route('admin.export.projects.csv') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            Export Projects CSV
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin.card>

<!-- Key Metrics Card -->
<x-admin.card title="Key Metrics" collapsible="true" id="key-metrics" defaultCollapsed="false">
    <x-admin.metrics-grid columns="4">
        <x-admin.kpi-card data-widget="kpi_total_leads" class="h-full" :title="'Total Leads'" :value="$stats['total_leads']" :subtitle="'All time leads'">
        <x-slot:icon>
            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        </x-slot:icon>
        <x-slot:iconBg>bg-blue-100</x-slot:iconBg>
    </x-admin.kpi-card>
    <x-admin.kpi-card data-widget="kpi_active_projects" class="h-full" :title="'Active Projects'" :value="$stats['active_projects']" :subtitle="'Currently in progress'">
        <x-slot:icon>
            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
        </x-slot:icon>
        <x-slot:iconBg>bg-green-100</x-slot:iconBg>
    </x-admin.kpi-card>
    <x-admin.kpi-card data-widget="kpi_open_tickets" class="h-full" :title="'Open Tickets'" :value="$stats['open_tickets']" :subtitle="'Requiring attention'">
        <x-slot:icon>
            <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        </x-slot:icon>
        <x-slot:iconBg>bg-orange-100</x-slot:iconBg>
    </x-admin.kpi-card>
    <x-admin.kpi-card data-widget="kpi_revenue_month" class="h-full" :title="'Revenue (This Month)'" :value="'₹' . number_format($stats['revenue_month'], 2)" :subtitle="'Current month earnings'">
        <x-slot:icon>
            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
        <x-slot:iconBg>bg-purple-100</x-slot:iconBg>
    </x-admin.kpi-card>
    <x-admin.kpi-card data-widget="kpi_pending_quotations" class="h-full" :title="'Pending Quotations'" :value="$stats['pending_quotations']" :subtitle="'Awaiting response'">
        <x-slot:icon>
            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </x-slot:icon>
        <x-slot:iconBg>bg-yellow-100</x-slot:iconBg>
    </x-admin.kpi-card>
    <x-admin.kpi-card data-widget="kpi_pending_bills" class="h-full" :title="'Pending Bills'" :value="$stats['pending_bills_count'] ?? 0" :subtitle="'Amount: ₹' . number_format($stats['pending_bills_amount'] ?? 0, 2)">
        <x-slot:icon>
            <svg class="w-8 h-8 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
        <x-slot:iconBg>bg-rose-100</x-slot:iconBg>
    </x-admin.kpi-card>
    <x-admin.kpi-card data-widget="kpi_active_staff" class="h-full" :title="'Active Staff'" :value="$stats['active_staff']" :subtitle="'Team members'">
        <x-slot:icon>
            <svg class="w-8 h-8 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
        </x-slot:icon>
        <x-slot:iconBg>bg-teal-100</x-slot:iconBg>
    </x-admin.kpi-card>
    <!-- Additional KPI Cards -->
    <x-admin.kpi-card data-widget="kpi_total_revenue_all_time" class="h-full" :title="'Total Revenue (All Time)'" :value="'₹' . number_format($stats['total_revenue_all_time'] ?? 0, 2)" :subtitle="'Lifetime earnings'">
        <x-slot:icon>
            <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
        <x-slot:iconBg>bg-emerald-100</x-slot:iconBg>
    </x-admin.kpi-card>
    <x-admin.kpi-card data-widget="kpi_average_project_value" class="h-full" :title="'Average Project Value'" :value="'₹' . number_format($stats['average_project_value'] ?? 0, 2)" :subtitle="'Per project average'">
        <x-slot:icon>
            <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        </x-slot:icon>
        <x-slot:iconBg>bg-indigo-100</x-slot:iconBg>
    </x-admin.kpi-card>
    <x-admin.kpi-card data-widget="kpi_lead_conversion_rate" class="h-full" :title="'Lead Conversion Rate'" :value="($stats['lead_conversion_rate'] ?? 0) . '%'" :subtitle="'Leads to projects'">
        <x-slot:icon>
            <svg class="w-8 h-8 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
        </x-slot:icon>
        <x-slot:iconBg>bg-pink-100</x-slot:iconBg>
    </x-admin.kpi-card>
    <x-admin.kpi-card data-widget="kpi_active_clients" class="h-full" :title="'Active Clients'" :value="$stats['active_clients'] ?? 0" :subtitle="'With active projects'">
        <x-slot:icon>
            <svg class="w-8 h-8 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </x-slot:icon>
        <x-slot:iconBg>bg-cyan-100</x-slot:iconBg>
    </x-admin.kpi-card>
    <x-admin.kpi-card data-widget="kpi_overdue_bills_count" class="h-full" :title="'Overdue Bills'" :value="$stats['overdue_bills_count'] ?? 0" :subtitle="'Amount: ₹' . number_format($stats['overdue_bills_amount'] ?? 0, 2)">
        <x-slot:icon>
            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </x-slot:icon>
        <x-slot:iconBg>bg-red-100</x-slot:iconBg>
    </x-admin.kpi-card>
    <x-admin.kpi-card data-widget="kpi_unread_messages" class="h-full" :title="'Unread Messages'" :value="$stats['unread_messages'] ?? 0" :subtitle="'Requiring attention'">
        <x-slot:icon>
            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
        </x-slot:icon>
        <x-slot:iconBg>bg-blue-100</x-slot:iconBg>
    </x-admin.kpi-card>
    <x-admin.kpi-card data-widget="kpi_high_priority_tickets" class="h-full" :title="'High Priority Tickets'" :value="$stats['high_priority_tickets'] ?? 0" :subtitle="'Urgent or high priority tickets'">
        <x-slot:icon>
            <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </x-slot:icon>
        <x-slot:iconBg>bg-orange-100</x-slot:iconBg>
    </x-admin.kpi-card>
    <x-admin.kpi-card data-widget="kpi_avg_response_time" class="h-full" :title="'Avg Response Time'" :value="($stats['avg_response_time'] ?? 0) . ' hrs'" :subtitle="'Support tickets'">
        <x-slot:icon>
            <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-slot:icon>
        <x-slot:iconBg>bg-amber-100</x-slot:iconBg>
    </x-admin.kpi-card>
    <x-admin.kpi-card data-widget="kpi_monthly_growth" class="h-full"
        :title="'Monthly Growth'" 
        :value="(($stats['monthly_growth'] ?? 0) >= 0 ? '+' : '') . ($stats['monthly_growth'] ?? 0) . '%'" 
        :subtitle="'vs last month'">
        <x-slot:icon>
            <svg class="w-8 h-8 {{ ($stats['monthly_growth'] ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
        </x-slot:icon>
        <x-slot:iconBg>{{ ($stats['monthly_growth'] ?? 0) >= 0 ? 'bg-green-100' : 'bg-red-100' }}</x-slot:iconBg>
    </x-admin.kpi-card>
    </x-admin.metrics-grid>
</x-admin.card>

<!-- Quick Actions Card -->
<x-admin.card title="Quick Actions" collapsible="false">
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 sm:gap-6 items-stretch">
        <a href="{{ route('admin.leads.create') }}" class="flex flex-col items-center justify-center p-4 border-2 border-blue-600 text-blue-600 rounded-lg hover:bg-blue-50 transition">
            <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
            <span class="font-semibold text-sm">Add Lead</span>
        </a>
        <a href="{{ route('admin.quotations.create') }}" class="flex flex-col items-center justify-center p-4 border-2 border-green-600 text-green-600 rounded-lg hover:bg-green-50 transition">
            <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <span class="font-semibold text-sm">Create Quotation</span>
        </a>
        <a href="{{ route('admin.projects.create') }}" class="flex flex-col items-center justify-center p-4 border-2 border-purple-600 text-purple-600 rounded-lg hover:bg-purple-50 transition">
            <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
            </svg>
            <span class="font-semibold text-sm">New Project</span>
        </a>
        <a href="{{ route('admin.support-tickets.create') }}" class="flex flex-col items-center justify-center p-4 border-2 border-orange-600 text-orange-600 rounded-lg hover:bg-orange-50 transition">
            <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            <span class="font-semibold text-sm">New Ticket</span>
        </a>
        <a href="{{ route('admin.quotations.index', ['status' => 'sent']) }}" class="flex flex-col items-center justify-center p-4 border-2 border-yellow-500 text-yellow-600 rounded-lg hover:bg-yellow-50 transition">
            <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <span class="font-semibold text-sm text-center">Review Pending Quotes</span>
        </a>
        <a href="{{ route('admin.bills.index', ['status' => 'pending']) }}" class="flex flex-col items-center justify-center p-4 border-2 border-rose-500 text-rose-600 rounded-lg hover:bg-rose-50 transition">
            <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span class="font-semibold text-sm text-center">Collect Pending Bills</span>
        </a>
        <a href="{{ route('admin.support-tickets.index', ['status' => 'open']) }}" class="flex flex-col items-center justify-center p-4 border-2 border-amber-500 text-amber-600 rounded-lg hover:bg-amber-50 transition">
            <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 13V6a3 3 0 00-3-3H9a3 3 0 00-3 3v7m12 0h1a1 1 0 011 1v4a1 1 0 01-1 1H6a1 1 0 01-1-1v-4a1 1 0 011-1h1m10 0H8"></path>
            </svg>
            <span class="font-semibold text-sm text-center">Handle Open Tickets</span>
        </a>
    </div>
</x-admin.card>

<!-- Pending Items Card -->
<x-admin.card title="Pending Items Requiring Attention" collapsible="false">
    <div x-data="{ activeTab: 'pending-actions' }">
        <div class="border-b border-gray-200 mb-4">
            <nav class="flex space-x-4 -mb-px overflow-x-auto">
                <button @click="activeTab = 'pending-actions'" 
                        :class="activeTab === 'pending-actions' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="py-2 px-1 border-b-2 font-medium text-sm transition-colors duration-200 whitespace-nowrap"
                        type="button">
                    Pending Actions
                    <span class="ml-2 bg-gray-100 text-gray-600 py-0.5 px-2 rounded-full text-xs font-semibold">{{ ($stats['pending_quotations'] ?? 0) + ($stats['pending_bills_count'] ?? 0) + ($stats['high_priority_tickets'] ?? 0) + ($stats['overdue_bills_count'] ?? 0) }}</span>
                </button>
                <button @click="activeTab = 'pending-quotations'" 
                        :class="activeTab === 'pending-quotations' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="py-2 px-1 border-b-2 font-medium text-sm transition-colors duration-200 whitespace-nowrap"
                        type="button">
                    Quotations
                    <span class="ml-2 bg-gray-100 text-gray-600 py-0.5 px-2 rounded-full text-xs font-semibold">{{ count($pendingItems['quotations'] ?? []) }}</span>
                </button>
                <button @click="activeTab = 'pending-bills'" 
                        :class="activeTab === 'pending-bills' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="py-2 px-1 border-b-2 font-medium text-sm transition-colors duration-200 whitespace-nowrap"
                        type="button">
                    Bills
                    <span class="ml-2 bg-gray-100 text-gray-600 py-0.5 px-2 rounded-full text-xs font-semibold">{{ count($pendingItems['bills'] ?? []) }}</span>
                </button>
                <button @click="activeTab = 'pending-tickets'" 
                        :class="activeTab === 'pending-tickets' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="py-2 px-1 border-b-2 font-medium text-sm transition-colors duration-200 whitespace-nowrap"
                        type="button">
                    Tickets
                    <span class="ml-2 bg-gray-100 text-gray-600 py-0.5 px-2 rounded-full text-xs font-semibold">{{ count($pendingItems['tickets'] ?? []) }}</span>
                </button>
            </nav>
        </div>
        
        <!-- Pending Actions Tab -->
        <div x-show="activeTab === 'pending-actions'" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 items-stretch">
                <a href="{{ route('admin.quotations.index', ['status' => 'sent']) }}" class="group border-2 border-yellow-200 rounded-lg p-4 hover:border-yellow-400 hover:bg-yellow-50 transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-yellow-600 uppercase tracking-wide">Pending Quotations</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['pending_quotations'] ?? 0 }}</p>
                            <p class="text-xs text-gray-500 mt-2">Includes drafts and sent quotes awaiting decision.</p>
                        </div>
                        <svg class="w-10 h-10 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <p class="inline-flex items-center text-sm text-yellow-600 mt-3 group-hover:text-yellow-700">
                        Review quotations
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </p>
                </a>

                <a href="{{ route('admin.bills.index', ['status' => 'pending']) }}" class="group border-2 border-rose-200 rounded-lg p-4 hover:border-rose-400 hover:bg-rose-50 transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-rose-600 uppercase tracking-wide">Pending Bills</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['pending_bills_count'] ?? 0 }}</p>
                            <p class="text-xs text-gray-500 mt-2">Outstanding total: ₹{{ number_format($stats['pending_bills_amount'] ?? 0, 2) }}</p>
                        </div>
                        <svg class="w-10 h-10 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="inline-flex items-center text-sm text-rose-600 mt-3 group-hover:text-rose-700">
                        Collect payments
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </p>
                </a>

                <a href="{{ route('admin.support-tickets.index', ['priority' => 'high']) }}" class="group border-2 border-orange-200 rounded-lg p-4 hover:border-orange-400 hover:bg-orange-50 transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-orange-600 uppercase tracking-wide">High Priority Tickets</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['high_priority_tickets'] ?? 0 }}</p>
                            <p class="text-xs text-gray-500 mt-2">Focus on urgent and high-priority customer issues.</p>
                        </div>
                        <svg class="w-10 h-10 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <p class="inline-flex items-center text-sm text-orange-600 mt-3 group-hover:text-orange-700">
                        Triage tickets
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </p>
                </a>

                <a href="{{ route('admin.bills.index', ['status' => 'overdue']) }}" class="group border-2 border-red-200 rounded-lg p-4 hover:border-red-400 hover:bg-red-50 transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-red-600 uppercase tracking-wide">Overdue Bills</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['overdue_bills_count'] ?? 0 }}</p>
                            <p class="text-xs text-gray-500 mt-2">Amount overdue: ₹{{ number_format($stats['overdue_bills_amount'] ?? 0, 2) }}</p>
                        </div>
                        <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <p class="inline-flex items-center text-sm text-red-600 mt-3 group-hover:text-red-700">
                        Send reminders
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </p>
                </a>
            </div>
        </div>
        
        <!-- Pending Quotations Tab -->
        <div x-show="activeTab === 'pending-quotations'" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            @php
        $statusBadgeClasses = [
            'draft' => 'bg-gray-100 text-gray-800',
            'sent' => 'bg-blue-100 text-blue-800',
            'pending' => 'bg-yellow-100 text-yellow-800',
            'overdue' => 'bg-red-100 text-red-800',
            'open' => 'bg-orange-100 text-orange-800',
            'in_progress' => 'bg-blue-100 text-blue-800',
            'resolved' => 'bg-green-100 text-green-800',
        ];

        $priorityBadgeClasses = [
            'urgent' => 'bg-red-100 text-red-800',
            'high' => 'bg-orange-100 text-orange-800',
            'medium' => 'bg-yellow-100 text-yellow-800',
            'low' => 'bg-green-100 text-green-800',
        ];
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">
        <!-- Pending Quotations -->
        <div class="bg-white rounded-lg shadow-md p-4 md:p-6 flex flex-col">
            <div class="flex items-center justify-between gap-4 pb-3 border-b border-gray-100">
                <h3 class="text-base md:text-lg font-semibold text-gray-900">Pending Quotations</h3>
                <a href="{{ route('admin.quotations.index', ['status' => 'sent']) }}" class="text-xs text-blue-600 hover:text-blue-800">View all</a>
            </div>
            <div class="space-y-3 flex-1">
                @forelse($pendingItems['quotations'] ?? [] as $quotation)
                    <div class="border border-gray-200 rounded-md p-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-semibold text-gray-900">{{ $quotation['number'] }}</span>
                            <span class="text-xs font-semibold px-2 py-1 rounded {{ $statusBadgeClasses[$quotation['status']] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ strtoupper(str_replace('_', ' ', $quotation['status'])) }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">{{ $quotation['client'] }}</p>
                        <p class="text-sm font-semibold text-gray-800 mt-2">₹{{ number_format($quotation['amount'], 2) }}</p>
                        <div class="flex items-center justify-between mt-3 text-xs text-gray-500">
                            <span>{{ $quotation['age'] }}</span>
                            @if($quotation['valid_until'])
                                <span>Valid till {{ $quotation['valid_until'] }}</span>
                            @endif
                        </div>
                        <a href="{{ $quotation['link'] }}" class="mt-3 inline-flex items-center text-xs font-semibold text-blue-600 hover:text-blue-800">
                            Review
                            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 text-center py-6">No pending quotations right now.</p>
                @endforelse
            </div>
        </div>

        <!-- Pending Bills -->
        <div class="bg-white rounded-lg shadow-md p-4 md:p-6 flex flex-col">
            <div class="flex items-center justify-between gap-4 pb-3 border-b border-gray-100">
                <h3 class="text-base md:text-lg font-semibold text-gray-900">Pending Bills</h3>
                <a href="{{ route('admin.bills.index', ['status' => 'pending']) }}" class="text-xs text-rose-600 hover:text-rose-700">View all</a>
            </div>
            <div class="space-y-3 flex-1">
                @forelse($pendingItems['bills'] ?? [] as $bill)
                    <div class="border border-gray-200 rounded-md p-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-semibold text-gray-900">{{ $bill['number'] }}</span>
                            <span class="text-xs font-semibold px-2 py-1 rounded {{ $statusBadgeClasses[$bill['status']] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ strtoupper(str_replace('_', ' ', $bill['status'])) }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">{{ $bill['client'] }}</p>
                        <p class="text-sm font-semibold text-gray-800 mt-2">₹{{ number_format($bill['amount'], 2) }}</p>
                        <div class="flex items-center justify-between mt-3 text-xs text-gray-500">
                            <span>{{ $bill['age'] }}</span>
                            <span>{{ $bill['due_date'] ? 'Due ' . $bill['due_date'] : 'No due date' }}</span>
                        </div>
                        <a href="{{ $bill['link'] }}" class="mt-3 inline-flex items-center text-xs font-semibold text-rose-600 hover:text-rose-700">
                            Follow up
                            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 text-center py-6">No pending bills right now.</p>
                @endforelse
            </div>
        </div>

        <!-- Pending Support Tickets -->
        <div class="bg-white rounded-lg shadow-md p-4 md:p-6 flex flex-col">
            <div class="flex items-center justify-between gap-4 pb-3 border-b border-gray-100">
                <h3 class="text-base md:text-lg font-semibold text-gray-900">Open Support Tickets</h3>
                <a href="{{ route('admin.support-tickets.index', ['status' => 'open']) }}" class="text-xs text-amber-600 hover:text-amber-700">View all</a>
            </div>
            <div class="space-y-3 flex-1">
                @forelse($pendingItems['tickets'] ?? [] as $ticket)
                    <div class="border border-gray-200 rounded-md p-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-semibold text-gray-900">{{ $ticket['ticket_number'] }}</span>
                            <span class="text-xs font-semibold px-2 py-1 rounded {{ $priorityBadgeClasses[$ticket['priority']] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ strtoupper($ticket['priority']) }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">{{ $ticket['subject'] }}</p>
                        <p class="text-xs text-gray-500">{{ $ticket['client'] }}</p>
                        <div class="flex items-center justify-between mt-3 text-xs text-gray-500">
                            <span>{{ $ticket['age'] }}</span>
                            <span class="inline-flex items-center gap-1">
                                <span class="text-[10px] font-semibold px-2 py-1 rounded {{ $statusBadgeClasses[$ticket['status']] ?? 'bg-gray-100 text-gray-700' }}">{{ strtoupper(str_replace('_', ' ', $ticket['status'])) }}</span>
                            </span>
                        </div>
                        @if($ticket['assigned_to'])
                            <p class="text-xs text-gray-500 mt-1">Assigned to {{ $ticket['assigned_to'] }}</p>
                        @endif
                        <a href="{{ $ticket['link'] }}" class="mt-3 inline-flex items-center text-xs font-semibold text-amber-600 hover:text-amber-700">
                            Respond
                            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 text-center py-6">No open support tickets.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-admin.card>

<!-- Analytics & Insights Card -->
<x-admin.card title="Analytics & Insights" collapsible="true" id="analytics-insights" defaultCollapsed="false">
    <div x-data="{ activeTab: 'overview' }">
        <div class="border-b border-gray-200 mb-4">
            <nav class="flex space-x-4 -mb-px overflow-x-auto">
                <button @click="activeTab = 'overview'" 
                        :class="activeTab === 'overview' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="py-2 px-1 border-b-2 font-medium text-sm transition-colors duration-200 whitespace-nowrap"
                        type="button">
                    Overview
                </button>
                <button @click="activeTab = 'revenue'" 
                        :class="activeTab === 'revenue' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="py-2 px-1 border-b-2 font-medium text-sm transition-colors duration-200 whitespace-nowrap"
                        type="button">
                    Revenue
                </button>
                <button @click="activeTab = 'leads'" 
                        :class="activeTab === 'leads' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="py-2 px-1 border-b-2 font-medium text-sm transition-colors duration-200 whitespace-nowrap"
                        type="button">
                    Leads
                </button>
                <button @click="activeTab = 'conversions'" 
                        :class="activeTab === 'conversions' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="py-2 px-1 border-b-2 font-medium text-sm transition-colors duration-200 whitespace-nowrap"
                        type="button">
                    Conversions
                </button>
                <button @click="activeTab = 'performance'" 
                        :class="activeTab === 'performance' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="py-2 px-1 border-b-2 font-medium text-sm transition-colors duration-200 whitespace-nowrap"
                        type="button">
                    Performance
                </button>
            </nav>
        </div>
        
        <!-- Overview Tab -->
        <div x-show="activeTab === 'overview'" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">
    <div class="bg-white rounded-lg shadow-md p-6 lg:col-span-2" data-widget="chart_leads_over_time">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Leads Over Time</h3>
        <div style="height: 280px"><canvas id="leadsChart"></canvas></div>
    </div>
    <div class="bg-white rounded-lg shadow-md p-6" data-widget="chart_quotations_by_status">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Quotations by Status</h3>
        <div style="height: 280px"><canvas id="quotesChart"></canvas></div>
    </div>
    <div class="bg-white rounded-lg shadow-md p-6 lg:col-span-3" data-widget="chart_revenue_monthly">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Revenue (Last 6 Months)</h3>
        <div style="height: 280px"><canvas id="revenueChart"></canvas></div>
    </div>
            </div>
        </div>
        
        <!-- Revenue Tab -->
        <div x-show="activeTab === 'revenue'" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
                <!-- Revenue Trend Chart (12 Months) -->
                <div class="bg-white rounded-lg shadow-md p-4 md:p-6">
                    <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-3 md:mb-4">Revenue Trend (12 Months)</h3>
                    <div style="height: 250px; min-height: 200px"><canvas id="revenueTrendChart"></canvas></div>
                </div>

                <!-- Bill Payment Status -->
                <div class="bg-white rounded-lg shadow-md p-4 md:p-6">
                    <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-3 md:mb-4">Bill Payment Status (6 Months)</h3>
                    <div style="height: 250px; min-height: 200px"><canvas id="billPaymentChart"></canvas></div>
                </div>

                <!-- Top Clients by Revenue -->
                <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:col-span-2">
                    <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-3 md:mb-4">Top 5 Clients by Revenue</h3>
                    <div style="height: 250px; min-height: 200px"><canvas id="topClientsChart"></canvas></div>
                </div>
            </div>
        </div>
        
        <!-- Leads Tab -->
        <div x-show="activeTab === 'leads'" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
                <!-- Lead Source Breakdown -->
                <div class="bg-white rounded-lg shadow-md p-4 md:p-6">
                    <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-3 md:mb-4">Lead Source Breakdown</h3>
                    <div style="height: 250px; min-height: 200px"><canvas id="leadSourceChart"></canvas></div>
                </div>

                <!-- Quotations by Status -->
                <div class="bg-white rounded-lg shadow-md p-4 md:p-6">
                    <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-3 md:mb-4">Quotations by Status</h3>
                    <div style="height: 250px; min-height: 200px"><canvas id="quotesChart"></canvas></div>
                </div>
            </div>
        </div>
        
        <!-- Conversions Tab -->
        <div x-show="activeTab === 'conversions'" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <!-- Conversion Funnel -->
            <div class="bg-white rounded-lg shadow-md p-4 md:p-6">
                <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-3 md:mb-4">Conversion Funnel</h3>
                <div class="mb-3 md:mb-4 text-xs md:text-sm text-gray-600">
                    <p class="flex flex-wrap gap-2 md:gap-4">
                        <span>Lead → Quote: <strong>{{ $conversionFunnel['conversionRates']['lead_to_quote'] ?? 0 }}%</strong></span>
                        <span>Quote → Bill: <strong>{{ $conversionFunnel['conversionRates']['quote_to_bill'] ?? 0 }}%</strong></span>
                        <span>Bill → Paid: <strong>{{ $conversionFunnel['conversionRates']['bill_to_paid'] ?? 0 }}%</strong></span>
                    </p>
                </div>
                <div style="height: 300px; min-height: 250px"><canvas id="conversionFunnelChart"></canvas></div>
            </div>
        </div>
        
        <!-- Performance Tab -->
        <div x-show="activeTab === 'performance'" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
                <!-- Project Status Distribution -->
                <div class="bg-white rounded-lg shadow-md p-4 md:p-6">
                    <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-3 md:mb-4">Project Status Distribution</h3>
                    <div style="height: 250px; min-height: 200px"><canvas id="projectStatusChart"></canvas></div>
                </div>

                <!-- Staff Performance -->
                <div class="bg-white rounded-lg shadow-md p-4 md:p-6">
                    <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-3 md:mb-4">Staff Performance</h3>
                    <div style="height: 250px; min-height: 200px"><canvas id="staffPerformanceChart"></canvas></div>
                </div>
            </div>
        </div>
    </div>
</x-admin.card>

<!-- Interactive Widgets & Top Performers Card -->
<x-admin.card title="Interactive Widgets & Top Performers" collapsible="true" id="interactive-widgets" defaultCollapsed="false">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
        <!-- Upcoming Deadlines Widget -->
        <div class="bg-white rounded-lg shadow-md p-4 md:p-6">
            <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-3 md:mb-4">Upcoming Deadlines (Next 7 Days)</h3>
            <div class="space-y-2 md:space-y-3 max-h-80 md:max-h-96 overflow-y-auto">
                @forelse($upcomingDeadlines ?? [] as $deadline)
                    <div class="border-l-4 
                        @if($deadline['urgency'] === 'urgent') border-red-500 bg-red-50
                        @elseif($deadline['urgency'] === 'high') border-orange-500 bg-orange-50
                        @else border-yellow-500 bg-yellow-50
                        @endif p-3 rounded-r">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-xs font-semibold px-2 py-1 rounded 
                                        @if($deadline['type'] === 'project') bg-blue-100 text-blue-800
                                        @elseif($deadline['type'] === 'bill') bg-purple-100 text-purple-800
                                        @else bg-yellow-100 text-yellow-800
                                        @endif">
                                        {{ strtoupper($deadline['type']) }}
                                    </span>
                                    <span class="text-xs text-gray-500">{{ $deadline['deadline'] }}</span>
                                </div>
                                <a href="{{ $deadline['link'] }}" class="text-gray-900 font-medium hover:text-blue-600">
                                    {{ $deadline['title'] }}
                                </a>
                                <p class="text-xs text-gray-600 mt-1">{{ $deadline['user'] }}</p>
                                @if(isset($deadline['amount']))
                                    <p class="text-xs font-semibold text-gray-700 mt-1">{{ $deadline['amount'] }}</p>
                                @endif
                            </div>
                            <div class="text-right">
                                <span class="text-xs font-bold 
                                    @if($deadline['urgency'] === 'urgent') text-red-600
                                    @elseif($deadline['urgency'] === 'high') text-orange-600
                                    @else text-yellow-600
                                    @endif">
                                    {{ $deadline['days_left'] }} day(s)
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm text-center py-4">No upcoming deadlines</p>
                @endforelse
            </div>
        </div>

        <!-- Alerts & Notifications Widget -->
        <div class="bg-white rounded-lg shadow-md p-4 md:p-6">
            <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-3 md:mb-4">Alerts & Notifications</h3>
            <div class="space-y-2 md:space-y-3 max-h-80 md:max-h-96 overflow-y-auto">
                @forelse($alertsAndNotifications ?? [] as $alert)
                    <div class="border-l-4 
                        @if($alert['priority'] === 'urgent') border-red-500 bg-red-50
                        @elseif($alert['priority'] === 'high') border-orange-500 bg-orange-50
                        @else border-yellow-500 bg-yellow-50
                        @endif p-3 rounded-r">
                        <a href="{{ $alert['link'] }}" class="block hover:text-blue-600">
                            <p class="font-semibold text-sm text-gray-900 mb-1">{{ $alert['title'] }}</p>
                            <p class="text-xs text-gray-600">{{ $alert['message'] }}</p>
                            <span class="inline-block mt-2 text-xs px-2 py-1 rounded 
                                @if($alert['priority'] === 'urgent') bg-red-200 text-red-800
                                @elseif($alert['priority'] === 'high') bg-orange-200 text-orange-800
                                @else bg-yellow-200 text-yellow-800
                                @endif">
                                {{ strtoupper($alert['priority']) }} PRIORITY
                            </span>
                        </a>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm text-center py-4">No alerts at this time</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Top Performers Widget -->
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6">
        <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-3 md:mb-4">Top Performers</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
            <!-- Top Clients -->
            <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-3">Top 5 Clients</h4>
                <div class="space-y-2">
                    @foreach($topPerformers['top_clients'] ?? [] as $client)
                        <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                            <span class="text-sm text-gray-700 truncate flex-1">{{ $client['name'] }}</span>
                            <span class="text-xs font-semibold text-green-600 ml-2">₹{{ number_format($client['revenue'], 0) }}</span>
                        </div>
                    @endforeach
                    @if(empty($topPerformers['top_clients'] ?? []))
                        <p class="text-gray-400 text-xs">No data available</p>
                    @endif
                </div>
            </div>

            <!-- Top Services -->
            <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-3">Top 5 Services</h4>
                <div class="space-y-2">
                    @foreach($topPerformers['top_services'] ?? [] as $service)
                        <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                            <span class="text-sm text-gray-700 truncate flex-1">{{ $service['name'] }}</span>
                            <span class="text-xs font-semibold text-blue-600 ml-2">{{ $service['sales'] }} packages</span>
                        </div>
                    @endforeach
                    @if(empty($topPerformers['top_services'] ?? []))
                        <p class="text-gray-400 text-xs">No data available</p>
                    @endif
                </div>
            </div>

            <!-- Top Products -->
            <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-3">Top 5 Products</h4>
                <div class="space-y-2">
                    @foreach($topPerformers['top_products'] ?? [] as $product)
                        <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                            <span class="text-sm text-gray-700 truncate flex-1">{{ $product['name'] }}</span>
                            <span class="text-xs font-semibold text-purple-600 ml-2">{{ $product['sales'] }} packages</span>
                        </div>
                    @endforeach
                    @if(empty($topPerformers['top_products'] ?? []))
                        <p class="text-gray-400 text-xs">No data available</p>
                    @endif
                </div>
            </div>

            <!-- Best Lead Sources -->
            <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-3">Best Lead Sources</h4>
                <div class="space-y-2">
                    @foreach($topPerformers['best_lead_sources'] ?? [] as $source)
                        <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                            <span class="text-sm text-gray-700 truncate flex-1">{{ $source['name'] }}</span>
                            <span class="text-xs font-semibold text-indigo-600 ml-2">{{ $source['conversion_rate'] }}%</span>
                        </div>
                    @endforeach
                    @if(empty($topPerformers['best_lead_sources'] ?? []))
                        <p class="text-gray-400 text-xs">No data available</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Table -->
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6">
        <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-3 md:mb-4">Quick Stats Breakdown</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
            <!-- Service Categories -->
            <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-3">Service Categories</h4>
                <div class="space-y-2">
                    @foreach($quickStats['service_categories'] ?? [] as $category)
                        <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                            <span class="text-sm text-gray-700">{{ $category['category'] }}</span>
                            <span class="text-xs font-semibold text-gray-600">{{ $category['count'] }} services</span>
                        </div>
                    @endforeach
                    @if(empty($quickStats['service_categories'] ?? []))
                        <p class="text-gray-400 text-xs">No categories available</p>
                    @endif
                </div>
            </div>

            <!-- Payment Methods -->
            <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-3">Payment Methods</h4>
                <div class="space-y-2">
                    @foreach($quickStats['payment_methods'] ?? [] as $method)
                        <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                            <span class="text-sm text-gray-700">{{ $method['method'] }}</span>
                            <div class="text-right">
                                <span class="text-xs font-semibold text-gray-600 block">{{ $method['count'] }} payments</span>
                                <span class="text-xs text-green-600">₹{{ number_format($method['total'], 0) }}</span>
                            </div>
                        </div>
                    @endforeach
                    @if(empty($quickStats['payment_methods'] ?? []))
                        <p class="text-gray-400 text-xs">No payment data available</p>
                    @endif
                </div>
            </div>

            <!-- Peak Hours -->
            <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-3">Peak Lead Hours</h4>
                <div class="space-y-2">
                    @foreach($quickStats['peak_hours'] ?? [] as $peak)
                        <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                            <span class="text-sm text-gray-700">{{ $peak['time'] }}</span>
                            <span class="text-xs font-semibold text-blue-600">{{ $peak['count'] }} leads</span>
                        </div>
                    @endforeach
                    @if(empty($quickStats['peak_hours'] ?? []))
                        <p class="text-gray-400 text-xs">No lead data available</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-admin.card>

<!-- Recent Activity Card -->
<x-admin.card title="Recent Activity & Timeline" collapsible="true" id="recent-activity" defaultCollapsed="false">
    <div class="space-y-6">
        <!-- Recent Activity Feed -->
        <div>
            <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Recent Activity Feed</h3>
    <div class="space-y-4">
        @forelse($recentActivities ?? [] as $activity)
            <div class="flex items-start space-x-4 pb-4 {{ !$loop->last ? 'border-b border-gray-200' : '' }}">
                <div class="w-10 h-10 {{ $activity['iconBg'] }} rounded-full flex items-center justify-center flex-shrink-0">
                    {!! $activity['icon'] !!}
                </div>
                <div class="flex-1">
                    <p class="text-gray-900 font-medium">{{ $activity['title'] }}</p>
                    <p class="text-gray-500 text-sm">{{ $activity['description'] }}</p>
                    @if(isset($activity['link']))
                        <a href="{{ $activity['link'] }}" class="text-blue-600 hover:text-blue-800 text-xs mt-1 inline-block">{{ $activity['linkText'] ?? 'View' }}</a>
                    @endif
                    <p class="text-gray-400 text-xs mt-1">{{ $activity['time'] }}</p>
                </div>
            </div>
        @empty
            <div class="flex items-start space-x-4 pb-4 border-b border-gray-200">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-gray-900 font-medium">Welcome to WMP Creative Agency Admin Dashboard</p>
                    <p class="text-gray-500 text-sm">System initialized and ready to use</p>
                    <p class="text-gray-400 text-xs mt-1">{{ now()->diffForHumans() }}</p>
                </div>
            </div>
            
            <div class="text-center py-8 text-gray-500">
                <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p>No recent activity to display</p>
                <p class="text-sm mt-1">Activities will appear here as the system is used</p>
            </div>
        @endforelse
            </div>
        </div>
        
        <!-- Activity Timeline Widget -->
        <div data-widget="activity_timeline">
            <div class="flex items-center justify-between gap-4 pb-3 border-b border-gray-100 mb-4">
                <h3 class="text-base md:text-lg font-semibold text-gray-900">Activity Timeline</h3>
                <a href="{{ route('admin.activity-logs.index') }}" class="text-sm text-blue-600 hover:text-blue-800">
                    View All →
                </a>
            </div>
    <div class="space-y-3 max-h-96 overflow-y-auto">
        @forelse(($recentActivitiesTimeline ?? collect([])) as $activity)
            <div class="border-l-4 {{ $activity->color_class }} border-opacity-50 bg-gray-50 rounded-r-lg p-3 hover:bg-gray-100 transition">
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0 w-8 h-8 {{ $activity->color_class }} rounded-full flex items-center justify-center text-sm">
                        {{ $activity->icon }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900">{{ $activity->description }}</p>
                        <div class="flex items-center gap-3 mt-1 text-xs text-gray-600">
                            @if($activity->user)
                                <span>{{ $activity->user->name }}</span>
                            @endif
                            <span>{{ $activity->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-8 text-gray-500 text-sm">
                <p>No recent activities</p>
            </div>
        @endforelse
            </div>
        </div>
    </div>
</x-admin.card>

<!-- Dashboard Customization Modal -->
<div id="customizeModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-200 flex justify-between items-center sticky top-0 bg-white z-10">
            <h2 class="text-2xl font-bold text-gray-900">Customize Dashboard</h2>
            <button type="button" id="closeCustomizeModal" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="p-6">
            <div id="customizeContent">
                <p class="text-gray-600 mb-4">Loading customization options...</p>
            </div>
            <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-gray-200">
                <button type="button" id="resetPreferences" class="px-4 py-2 text-sm bg-gray-100 hover:bg-gray-200 rounded-md text-gray-700">
                    Reset to Defaults
                </button>
                <button type="button" id="savePreferences" class="px-4 py-2 text-sm bg-blue-600 hover:bg-blue-700 rounded-md text-white">
                    Save Preferences
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    (function(){
        const range = document.getElementById('range');
        const start = document.getElementById('start_date');
        const end = document.getElementById('end_date');
        if (range) {
            range.addEventListener('change', function(){
                if (this.value) {
                    // Clear custom dates when preset is chosen
                    if (start) start.value = '';
                    if (end) end.value = '';
                }
                document.getElementById('rangeForm').submit();
            });
        }

        // Export dropdown toggle
        const exportBtn = document.getElementById('exportBtn');
        const exportDropdown = document.getElementById('exportDropdown');
        if (exportBtn && exportDropdown) {
            exportBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                exportDropdown.classList.toggle('hidden');
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!exportBtn.contains(e.target) && !exportDropdown.contains(e.target)) {
                    exportDropdown.classList.add('hidden');
                }
            });
        }

        const leadsCtx = document.getElementById('leadsChart');
        if (leadsCtx && window.Chart) {
            new Chart(leadsCtx, {
                type: 'line',
                data: {
                    labels: @json($leadsSeries['labels'] ?? []),
                    datasets: [{
                        label: 'Leads',
                        data: @json($leadsSeries['data'] ?? []),
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37,99,235,0.15)',
                        tension: 0.3,
                        fill: true,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true } }
                }
            });
        }

        const quotesCtx = document.getElementById('quotesChart');
        if (quotesCtx && window.Chart) {
            const q = @json($quotesByStatus ?? []);
            new Chart(quotesCtx, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(q),
                    datasets: [{
                        data: Object.values(q),
                        backgroundColor: ['#94a3b8','#3b82f6','#10b981','#ef4444'],
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }

        const revenueCtx = document.getElementById('revenueChart');
        if (revenueCtx && window.Chart) {
            const r = @json($revenueMonthly ?? ['labels'=>[], 'data'=>[]]);
            new Chart(revenueCtx, {
                type: 'bar',
                data: {
                    labels: r.labels,
                    datasets: [{
                        label: 'Revenue',
                        data: r.data,
                        backgroundColor: 'rgba(16,185,129,0.5)',
                        borderColor: '#10b981',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true } }
                }
            });
        }

        // Revenue Trend Chart (12 Months)
        const revenueTrendCtx = document.getElementById('revenueTrendChart');
        if (revenueTrendCtx && window.Chart) {
            const rt = @json($revenueTrend ?? ['labels'=>[], 'data'=>[]]);
            new Chart(revenueTrendCtx, {
                type: 'line',
                data: {
                    labels: rt.labels,
                    datasets: [{
                        label: 'Revenue',
                        data: rt.data,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16,185,129,0.1)',
                        tension: 0.4,
                        fill: true,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { 
                        y: { 
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '₹' + value.toLocaleString();
                                }
                            }
                        } 
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Revenue: ₹' + context.parsed.y.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        }

        // Lead Source Breakdown (Pie Chart)
        const leadSourceCtx = document.getElementById('leadSourceChart');
        if (leadSourceCtx && window.Chart) {
            const ls = @json($leadSourceBreakdown ?? ['labels'=>[], 'data'=>[], 'colors'=>[]]);
            new Chart(leadSourceCtx, {
                type: 'pie',
                data: {
                    labels: ls.labels,
                    datasets: [{
                        data: ls.data,
                        backgroundColor: ls.colors,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        }
                    }
                }
            });
        }

        // Project Status Distribution (Doughnut Chart)
        const projectStatusCtx = document.getElementById('projectStatusChart');
        if (projectStatusCtx && window.Chart) {
            const ps = @json($projectStatusDistribution ?? ['labels'=>[], 'data'=>[], 'colors'=>[]]);
            new Chart(projectStatusCtx, {
                type: 'doughnut',
                data: {
                    labels: ps.labels,
                    datasets: [{
                        data: ps.data,
                        backgroundColor: ps.colors,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        }
                    }
                }
            });
        }

        // Bill Payment Status (Stacked Bar Chart)
        const billPaymentCtx = document.getElementById('billPaymentChart');
        if (billPaymentCtx && window.Chart) {
            const bp = @json($billPaymentStatus ?? ['labels'=>[], 'datasets'=>[]]);
            new Chart(billPaymentCtx, {
                type: 'bar',
                data: {
                    labels: bp.labels,
                    datasets: bp.datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { stacked: true },
                        y: { 
                            stacked: true,
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '₹' + value.toLocaleString();
                                }
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ₹' + context.parsed.y.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        }

        // Conversion Funnel (Bar Chart - vertical)
        const conversionFunnelCtx = document.getElementById('conversionFunnelChart');
        if (conversionFunnelCtx && window.Chart) {
            const cf = @json($conversionFunnel ?? ['labels'=>[], 'data'=>[], 'colors'=>[]]);
            new Chart(conversionFunnelCtx, {
                type: 'bar',
                data: {
                    labels: cf.labels,
                    datasets: [{
                        label: 'Count',
                        data: cf.data,
                        backgroundColor: cf.colors,
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { beginAtZero: true }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Count: ' + context.parsed.x;
                                }
                            }
                        }
                    }
                }
            });
        }

        // Top Clients by Revenue (Horizontal Bar Chart)
        const topClientsCtx = document.getElementById('topClientsChart');
        if (topClientsCtx && window.Chart) {
            const tc = @json($topClientsByRevenue ?? ['labels'=>[], 'data'=>[]]);
            new Chart(topClientsCtx, {
                type: 'bar',
                data: {
                    labels: tc.labels,
                    datasets: [{
                        label: 'Revenue',
                        data: tc.data,
                        backgroundColor: 'rgba(59,130,246,0.8)',
                        borderColor: '#3b82f6',
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '₹' + value.toLocaleString();
                                }
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Revenue: ₹' + context.parsed.x.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        }

        // Staff Performance (Bar Chart)
        const staffPerformanceCtx = document.getElementById('staffPerformanceChart');
        if (staffPerformanceCtx && window.Chart) {
            const sp = @json($staffPerformance ?? ['labels'=>[], 'datasets'=>[]]);
            new Chart(staffPerformanceCtx, {
                type: 'bar',
                data: {
                    labels: sp.labels,
                    datasets: sp.datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    }
                }
            });
        }

        // Auto-refresh functionality
        (function() {
            let isRefreshing = false;
            let refreshInterval = null;
            const refreshIntervalMs = 60000; // 60 seconds
            let refreshEnabled = true;

            // Create refresh indicator
            const refreshIndicator = document.createElement('div');
            refreshIndicator.id = 'refreshIndicator';
            refreshIndicator.className = 'fixed bottom-4 right-4 bg-blue-600 text-white px-4 py-2 rounded-lg shadow-lg z-50 hidden';
            refreshIndicator.innerHTML = '<span class="inline-block animate-spin mr-2">⟳</span> Updating dashboard...';
            document.body.appendChild(refreshIndicator);

            // Function to refresh dashboard metrics (simplified - checks for updates)
            async function refreshDashboard() {
                if (isRefreshing || !refreshEnabled) return;
                
                isRefreshing = true;
                refreshIndicator.classList.remove('hidden');

                try {
                    const url = new URL('{{ route('admin.notifications.dashboard-metrics') }}');
                    url.searchParams.append('range', '{{ request('range') ?? '' }}');
                    @if(request('start_date'))
                    url.searchParams.append('start_date', '{{ request('start_date') }}');
                    @endif
                    @if(request('end_date'))
                    url.searchParams.append('end_date', '{{ request('end_date') }}');
                    @endif

                    const response = await fetch(url);
                    const data = await response.json();

                    if (data.success && data.data) {
                        // Check if there are new alerts
                        if (data.data.alerts_count > 0) {
                            console.log('New alerts detected:', data.data.alerts_count);
                            // Optionally trigger a visual indicator or page refresh notification
                        }

                        // Show success message briefly
                        refreshIndicator.innerHTML = '<span class="mr-2">✓</span> Dashboard checked';
                        refreshIndicator.classList.remove('bg-blue-600');
                        refreshIndicator.classList.add('bg-green-600');
                    }
                } catch (error) {
                    console.error('Error refreshing dashboard:', error);
                    refreshIndicator.innerHTML = '<span class="mr-2">✗</span> Check failed';
                    refreshIndicator.classList.remove('bg-blue-600');
                    refreshIndicator.classList.add('bg-red-600');
                } finally {
                    setTimeout(() => {
                        refreshIndicator.classList.add('hidden');
                        refreshIndicator.classList.remove('bg-green-600', 'bg-red-600');
                        refreshIndicator.classList.add('bg-blue-600');
                        refreshIndicator.innerHTML = '<span class="inline-block animate-spin mr-2">⟳</span> Updating dashboard...';
                        isRefreshing = false;
                    }, 1500);
                }
            }

            // Initialize auto-refresh
            document.addEventListener('DOMContentLoaded', function() {
                // Start auto-refresh if enabled (checks for updates every minute)
                if (refreshEnabled) {
                    refreshInterval = setInterval(refreshDashboard, refreshIntervalMs);
                    
                    // Also refresh when page becomes visible again
                    document.addEventListener('visibilitychange', function() {
                        if (!document.hidden && !isRefreshing) {
                            refreshDashboard();
                        }
                    });
                }
            });

            // Cleanup on page unload
            window.addEventListener('beforeunload', function() {
                if (refreshInterval) {
                    clearInterval(refreshInterval);
                }
            });

            // Expose refresh function for manual refresh
            window.refreshDashboard = refreshDashboard;
        })();

        // Dashboard Customization
        (function() {
            const customizeBtn = document.getElementById('customizeDashboardBtn');
            const customizeModal = document.getElementById('customizeModal');
            const closeModal = document.getElementById('closeCustomizeModal');
            const saveBtn = document.getElementById('savePreferences');
            const resetBtn = document.getElementById('resetPreferences');
            const customizeContent = document.getElementById('customizeContent');
            
            let preferences = @json($preferences ?? []);
            let widgetVisibility = {};

            // Load preferences on page load
            async function loadPreferences() {
                try {
                    const response = await fetch('{{ route('admin.dashboard-preferences.index') }}');
                    const data = await response.json();
                    if (data.success) {
                        preferences = data.data;
                        updateWidgetVisibility();
                    }
                } catch (error) {
                    console.error('Error loading preferences:', error);
                }
            }

            // Initialize widget visibility from preferences
            function updateWidgetVisibility() {
                if (!preferences) return;
                
                widgetVisibility = {
                    kpi_cards: preferences.kpi_cards || {},
                    charts: preferences.charts || {},
                    widgets: preferences.widgets || {},
                };

                // Hide/show widgets based on preferences
                Object.keys(widgetVisibility.kpi_cards || {}).forEach(key => {
                    const visible = widgetVisibility.kpi_cards[key] !== false;
                    const elements = document.querySelectorAll(`[data-widget="kpi_${key}"]`);
                    elements.forEach(el => {
                        el.style.display = visible ? '' : 'none';
                    });
                });

                Object.keys(widgetVisibility.charts || {}).forEach(key => {
                    const visible = widgetVisibility.charts[key] !== false;
                    const elements = document.querySelectorAll(`[data-widget="chart_${key}"]`);
                    elements.forEach(el => {
                        el.style.display = visible ? '' : 'none';
                    });
                });

                Object.keys(widgetVisibility.widgets || {}).forEach(key => {
                    const visible = widgetVisibility.widgets[key] !== false;
                    const elements = document.querySelectorAll(`[data-widget="${key}"]`);
                    elements.forEach(el => {
                        el.style.display = visible ? '' : 'none';
                    });
                });
            }

            // Build customization UI
            function buildCustomizeUI() {
                if (!customizeContent) return;

                let html = '<div class="space-y-6">';
                
                // KPI Cards Section
                html += '<div><h3 class="text-lg font-semibold text-gray-900 mb-3">KPI Cards</h3><div class="grid grid-cols-2 md:grid-cols-3 gap-3">';
                const kpiCards = {
                    'total_leads': 'Total Leads',
                    'active_projects': 'Active Projects',
                    'open_tickets': 'Open Tickets',
                    'revenue_month': 'Revenue (This Month)',
                    'pending_quotations': 'Pending Quotations',
                    'active_staff': 'Active Staff',
                    'total_revenue_all_time': 'Total Revenue (All Time)',
                    'average_project_value': 'Average Project Value',
                    'lead_conversion_rate': 'Lead Conversion Rate',
                    'active_clients': 'Active Clients',
                    'overdue_bills_count': 'Overdue Bills',
                    'unread_messages': 'Unread Messages',
                    'avg_response_time': 'Avg Response Time',
                    'monthly_growth': 'Monthly Growth',
                };
                Object.keys(kpiCards).forEach(key => {
                    const checked = (widgetVisibility.kpi_cards && widgetVisibility.kpi_cards[key] !== false) ? 'checked' : '';
                    html += `<label class="flex items-center space-x-2 p-2 border rounded cursor-pointer hover:bg-gray-50">
                        <input type="checkbox" data-category="kpi_cards" data-widget="${key}" ${checked} class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-sm text-gray-700">${kpiCards[key]}</span>
                    </label>`;
                });
                html += '</div></div>';

                // Charts Section
                html += '<div><h3 class="text-lg font-semibold text-gray-900 mb-3">Charts</h3><div class="grid grid-cols-2 md:grid-cols-3 gap-3">';
                const charts = {
                    'leads_over_time': 'Leads Over Time',
                    'revenue_monthly': 'Revenue Monthly',
                    'quotations_by_status': 'Quotations by Status',
                    'revenue_trend': 'Revenue Trend',
                    'lead_source_breakdown': 'Lead Source Breakdown',
                    'project_status_distribution': 'Project Status Distribution',
                    'bill_payment_status': 'Bill Payment Status',
                    'conversion_funnel': 'Conversion Funnel',
                    'top_clients_by_revenue': 'Top Clients by Revenue',
                    'staff_performance': 'Staff Performance',
                };
                Object.keys(charts).forEach(key => {
                    const checked = (widgetVisibility.charts && widgetVisibility.charts[key] !== false) ? 'checked' : '';
                    html += `<label class="flex items-center space-x-2 p-2 border rounded cursor-pointer hover:bg-gray-50">
                        <input type="checkbox" data-category="charts" data-widget="${key}" ${checked} class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-sm text-gray-700">${charts[key]}</span>
                    </label>`;
                });
                html += '</div></div>';

                // Widgets Section
                html += '<div><h3 class="text-lg font-semibold text-gray-900 mb-3">Interactive Widgets</h3><div class="grid grid-cols-2 md:grid-cols-3 gap-3">';
                const widgets = {
                    'upcoming_deadlines': 'Upcoming Deadlines',
                    'top_performers': 'Top Performers',
                    'alerts_and_notifications': 'Alerts & Notifications',
                    'quick_stats': 'Quick Stats',
                    'recent_activities': 'Recent Activities',
                    'activity_timeline': 'Activity Timeline',
                };
                Object.keys(widgets).forEach(key => {
                    const checked = (widgetVisibility.widgets && widgetVisibility.widgets[key] !== false) ? 'checked' : '';
                    html += `<label class="flex items-center space-x-2 p-2 border rounded cursor-pointer hover:bg-gray-50">
                        <input type="checkbox" data-category="widgets" data-widget="${key}" ${checked} class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-sm text-gray-700">${widgets[key]}</span>
                    </label>`;
                });
                html += '</div></div>';

                html += '</div>';
                customizeContent.innerHTML = html;

                // Add event listeners to checkboxes
                customizeContent.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
                    checkbox.addEventListener('change', function() {
                        const category = this.dataset.category;
                        const widget = this.dataset.widget;
                        if (!widgetVisibility[category]) widgetVisibility[category] = {};
                        widgetVisibility[category][widget] = this.checked;
                    });
                });
            }

            // Save preferences
            async function savePreferences() {
                try {
                    const response = await fetch('{{ route('admin.dashboard-preferences.store') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        body: JSON.stringify({
                            widgets: widgetVisibility,
                        }),
                    });
                    const data = await response.json();
                    if (data.success) {
                        preferences = data.data;
                        updateWidgetVisibility();
                        customizeModal.classList.add('hidden');
                        alert('Dashboard preferences saved successfully!');
                        // Reload page to apply changes
                        window.location.reload();
                    }
                } catch (error) {
                    console.error('Error saving preferences:', error);
                    alert('Error saving preferences. Please try again.');
                }
            }

            // Reset preferences
            async function resetPreferences() {
                if (!confirm('Are you sure you want to reset all dashboard preferences to defaults?')) return;
                
                try {
                    const response = await fetch('{{ route('admin.dashboard-preferences.reset') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                    });
                    const data = await response.json();
                    if (data.success) {
                        preferences = null;
                        widgetVisibility = {};
                        loadPreferences();
                        buildCustomizeUI();
                        alert('Dashboard preferences reset to defaults!');
                    }
                } catch (error) {
                    console.error('Error resetting preferences:', error);
                    alert('Error resetting preferences. Please try again.');
                }
            }

            // Event listeners
            if (customizeBtn) {
                customizeBtn.addEventListener('click', function() {
                    buildCustomizeUI();
                    customizeModal.classList.remove('hidden');
                });
            }

            if (closeModal) {
                closeModal.addEventListener('click', function() {
                    customizeModal.classList.add('hidden');
                });
            }

            if (saveBtn) {
                saveBtn.addEventListener('click', savePreferences);
            }

            if (resetBtn) {
                resetBtn.addEventListener('click', resetPreferences);
            }

            // Close modal on outside click
            if (customizeModal) {
                customizeModal.addEventListener('click', function(e) {
                    if (e.target === customizeModal) {
                        customizeModal.classList.add('hidden');
                    }
                });
            }

            // Initialize on page load
            document.addEventListener('DOMContentLoaded', function() {
                loadPreferences();
            });
        })();
    })();
</script>
@endsection

