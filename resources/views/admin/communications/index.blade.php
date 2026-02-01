@extends('layouts.admin')

@section('title', 'Email & SMS - Admin Panel')
@section('page-title', 'Email & SMS')

@section('content')
<div class="max-w-6xl mx-auto space-y-8 lg:space-y-10">
    <!-- Header -->
    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Email & SMS Communications</h1>
            <p class="mt-2 text-sm text-gray-500">Monitor messaging performance, manage campaigns, and review recent activity.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.communications.create') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Create Campaign
            </a>
            <a href="{{ route('admin.leads.index') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2v-9a2 2 0 012-2h2"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12v9m0-9L8 8m4 4l4-4m0-4H8a2 2 0 00-2 2v2h12V6a2 2 0 00-2-2z"></path>
                </svg>
                Upload Audience List
            </a>
        </div>
    </div>

    <div class="bg-blue-50 border border-blue-100 rounded-xl px-4 py-3 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-2 text-sm text-blue-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4H9m4 0h3m-1-4h-2a2 2 0 00-2 2v4h2v4h2v-4h2l-3-6z" />
            </svg>
            <span>ESP and SMS integrations are in sandbox mode. Metrics below use sample data until providers are connected.</span>
        </div>
        <a href="#" class="inline-flex items-center gap-2 text-xs font-semibold text-blue-700 hover:text-blue-800 transition">
            Configure integrations
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($kpis as $kpi)
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ $kpi['title'] }}</p>
                    <span class="inline-flex items-center justify-center h-10 w-10 rounded-full bg-blue-50 text-blue-600">
                        @if ($kpi['icon'] === 'mail')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        @elseif ($kpi['icon'] === 'sms')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72A7.963 7.963 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        @elseif ($kpi['icon'] === 'open')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A2 2 0 0122 9.553v7.894a2 2 0 01-1.447 1.929L15 20M9 20l-4.553-1.724A2 2 0 013 16.347V8.553a2 2 0 011.447-1.829L9 6m6 0l-6 14m6-14L9 4m0 2L3 7" />
                            </svg>
                        @else
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                        @endif
                    </span>
                </div>
                <p class="text-3xl font-bold text-gray-900">{{ $kpi['value'] }}</p>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">{{ $kpi['subtitle'] }}</span>
                    <span class="text-xs font-semibold text-emerald-600">{{ $kpi['change'] }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Filters -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 space-y-4">
        <form class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-6">
            <div>
                <label for="channel" class="block text-xs font-semibold uppercase tracking-wide text-gray-600">Channel</label>
                <select id="channel" name="channel" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="all" @selected($filters['channel'] === 'all')>All channels</option>
                    <option value="email" @selected($filters['channel'] === 'email')>Email</option>
                    <option value="sms" @selected($filters['channel'] === 'sms')>SMS</option>
                </select>
            </div>
            <div>
                <label for="status" class="block text-xs font-semibold uppercase tracking-wide text-gray-600">Status</label>
                <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="all" @selected($filters['status'] === 'all')>All statuses</option>
                    <option value="scheduled" @selected($filters['status'] === 'scheduled')>Scheduled</option>
                    <option value="active" @selected($filters['status'] === 'active')>Active</option>
                    <option value="completed" @selected($filters['status'] === 'completed')>Completed</option>
                </select>
            </div>
            <div>
                <label for="date_range" class="block text-xs font-semibold uppercase tracking-wide text-gray-600">Date Range</label>
                <select id="date_range" name="date_range" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="7d" @selected($filters['date_range'] === '7d')>Last 7 days</option>
                    <option value="30d" @selected($filters['date_range'] === '30d')>Last 30 days</option>
                    <option value="90d" @selected($filters['date_range'] === '90d')>Last 90 days</option>
                    <option value="custom" @selected($filters['date_range'] === 'custom')>Custom range</option>
                </select>
            </div>
            <div>
                <label for="search" class="block text-xs font-semibold uppercase tracking-wide text-gray-600">Search</label>
                <div class="mt-1 relative">
                    <input type="text" id="search" name="search" placeholder="Campaign or audience" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 pl-9">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"></path>
                    </svg>
                </div>
            </div>
            <div class="flex items-end gap-3 md:col-span-2">
                <button type="submit" class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m-1-1v2m1 4h5m-5 0H6m6 4h5m-5 0H6m5 6l-2.5-2.5M11 21l2.5-2.5"></path>
                    </svg>
                    Apply Filters
                </button>
                <a href="{{ route('admin.communications.index') }}" class="inline-flex items-center justify-center px-3 py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                    Reset
                </a>
            </div>
        </form>

        <div class="flex flex-wrap items-center gap-2 text-xs">
            <span class="uppercase tracking-wide text-gray-400">Recent channel mix:</span>
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-100 text-blue-700">Email 68%</span>
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700">SMS 32%</span>
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-100 text-amber-700">Automations 5 active</span>
        </div>
    </div>

    <!-- Campaigns Table -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm">
        <div class="px-4 py-4 sm:px-6 border-b border-gray-200 flex flex-col gap-2 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">Campaigns</h2>
                <p class="text-sm text-gray-500">Monitoring {{ count($campaigns) }} live and scheduled communications.</p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" class="inline-flex items-center gap-2 px-3 py-2 text-xs font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v8m4-4H8" />
                    </svg>
                    Draft Automation
                </button>
                <button type="button" class="inline-flex items-center gap-2 px-3 py-2 text-xs font-medium text-blue-600 border border-blue-100 rounded-lg hover:bg-blue-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    View Analytics
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Campaign</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Channel</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Audience</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sent</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Open Rate</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Click Rate</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 text-sm">
                    @foreach ($campaigns as $campaign)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900">{{ $campaign['name'] }}</div>
                                <div class="mt-1 text-xs text-gray-500">{{ $campaign['schedule'] }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                    @class([
                                        'bg-blue-100 text-blue-700' => $campaign['channel'] === 'Email',
                                        'bg-emerald-100 text-emerald-700' => $campaign['channel'] === 'SMS',
                                    ])">
                                    {{ $campaign['channel'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-700">{{ $campaign['audience'] }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ number_format($campaign['sent']) }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $campaign['open_rate'] }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $campaign['click_rate'] }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                    @class([
                                        'bg-blue-50 text-blue-700' => $campaign['status'] === 'active',
                                        'bg-amber-50 text-amber-700' => $campaign['status'] === 'scheduled',
                                        'bg-gray-100 text-gray-600' => $campaign['status'] === 'completed',
                                    ])">
                                    {{ ucfirst($campaign['status']) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex gap-2">
                                    <button type="button" class="p-2 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-100 transition" title="View">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                    <button type="button" class="p-2 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-100 transition" title="Duplicate">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v10m8-10v10M4 7h16M4 17h16M5 21h14a1 1 0 001-1V4a1 1 0 00-1-1H5a1 1 0 00-1 1v16a1 1 0 001 1z" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Activity & Insights -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm xl:col-span-2">
            <div class="px-4 py-4 sm:px-6 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Activity Timeline</h3>
                <span class="text-xs uppercase tracking-wide text-gray-400">Recent events</span>
            </div>
            <div class="px-4 py-4 sm:px-6 space-y-6">
                @foreach ($activity as $event)
                    <div class="flex gap-3">
                        <div class="flex flex-col items-center">
                            <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                            @if (!$loop->last)
                                <div class="flex-1 w-px bg-gray-200 mt-1"></div>
                            @endif
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-gray-400">{{ $event['time'] }}</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">{{ $event['title'] }}</p>
                            <p class="mt-1 text-sm text-gray-500">{{ $event['detail'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Deliverability tips</h3>
                <span class="text-xs uppercase tracking-wide text-gray-400">Guidance</span>
            </div>
            <ul class="mt-4 space-y-3 text-sm text-gray-600">
                <li class="flex items-start gap-2">
                    <span class="mt-1 h-2.5 w-2.5 rounded-full bg-blue-500"></span>
                    Warm up new sender domains gradually to maintain high inbox placement.
                </li>
                <li class="flex items-start gap-2">
                    <span class="mt-1 h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                    Segment SMS audiences based on engagement to reduce opt-outs.
                </li>
                <li class="flex items-start gap-2">
                    <span class="mt-1 h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                    Schedule follow-up automations triggered by unanswered support tickets.
                </li>
            </ul>
            <p class="mt-4 text-xs text-gray-400">TODO: Replace seeded metrics with real data from ESP/SMS providers once integrated.</p>
        </div>
    </div>
</div>
@endsection

