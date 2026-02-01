@extends('layouts.admin')

@section('title', 'Marketing Automation - Admin Panel')
@section('page-title', 'Marketing Automation')

@section('content')
<div class="max-w-6xl mx-auto space-y-8 lg:space-y-10">
    <!-- Header -->
    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Marketing Automations</h1>
            <p class="mt-2 text-sm text-gray-500">Monitor lifecycle workflows, optimize journeys, and keep customers engaged automatically.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="#" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                New Automation
            </a>
            <a href="{{ route('admin.communications.index') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2v-9a2 2 0 012-2h2"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12v9m0-9L8 8m4 4l4-4m0-4H8a2 2 0 00-2 2v2h12V6a2 2 0 00-2-2z"></path>
                </svg>
                Manage Campaigns
            </a>
        </div>
    </div>

    <div class="bg-blue-50 border border-blue-100 rounded-xl px-4 py-3 text-sm text-blue-700 flex flex-col gap-2 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L3 20l.75-6L15 3l6 6-9 9z" />
            </svg>
            <span>Automations run in preview mode. Integrate with your ESP/SMS providers to activate live journeys.</span>
        </div>
        <a href="{{ route('admin.settings.integrations') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-blue-700 hover:text-blue-800 transition">
            Configure integrations
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>

    <!-- KPIs -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($kpis as $kpi)
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 flex flex-col gap-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ $kpi['title'] }}</p>
                <p class="text-3xl font-bold text-gray-900">
                    @if (is_numeric($kpi['value'])) {{ number_format($kpi['value']) }} @else {{ $kpi['value'] }} @endif
                </p>
                <span class="text-xs font-semibold text-emerald-600">{{ $kpi['change'] }}</span>
            </div>
        @endforeach
    </div>

    <!-- Filters -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 space-y-4">
        <form class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-5">
            <div>
                <label for="status" class="block text-xs font-semibold uppercase tracking-wide text-gray-600">Status</label>
                <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="active" @selected($filters['status'] === 'active')>Active</option>
                    <option value="all" @selected($filters['status'] === 'all')>All</option>
                    <option value="paused" @selected($filters['status'] === 'paused')>Paused</option>
                    <option value="draft" @selected($filters['status'] === 'draft')>Draft</option>
                </select>
            </div>
            <div>
                <label for="channel" class="block text-xs font-semibold uppercase tracking-wide text-gray-600">Channel</label>
                <select id="channel" name="channel" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="all" @selected($filters['channel'] === 'all')>All</option>
                    <option value="email" @selected($filters['channel'] === 'email')>Email</option>
                    <option value="sms" @selected($filters['channel'] === 'sms')>SMS</option>
                    <option value="whatsapp" @selected($filters['channel'] === 'whatsapp')>WhatsApp</option>
                </select>
            </div>
            <div>
                <label for="search" class="block text-xs font-semibold uppercase tracking-wide text-gray-600">Search</label>
                <div class="mt-1 relative">
                    <input type="text" id="search" name="search" placeholder="Workflow or tag" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 pl-9">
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
                <a href="{{ route('admin.automations.index') }}" class="inline-flex items-center justify-center px-3 py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                    Reset
                </a>
            </div>
        </form>

        <div class="flex flex-wrap items-center gap-2 text-xs">
            <span class="uppercase tracking-wide text-gray-400">Channel mix:</span>
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-100 text-blue-700">Multi-channel 6</span>
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700">Email-only 4</span>
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-100 text-amber-700">SMS only 2</span>
        </div>
    </div>

    <!-- Workflows -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm">
        <div class="px-4 py-4 sm:px-6 border-b border-gray-200 flex flex-col gap-2 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">Automation Workflows</h2>
                <p class="text-sm text-gray-500">Review {{ count($workflows) }} flows currently staged in the sandbox.</p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" class="inline-flex items-center gap-2 px-3 py-2 text-xs font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-3-9 7-7-9-3-3 9-7 7z" />
                    </svg>
                    Clone Template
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Workflow</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Channels</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Steps</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contacts</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Updated</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 text-sm">
                    @foreach ($workflows as $workflow)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-gray-900">{{ $workflow['name'] }}</p>
                                <p class="mt-1 text-xs text-gray-500">{{ ucfirst($workflow['status']) }} flow</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($workflow['channel'] as $channel)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                            @class([
                                                'bg-blue-100 text-blue-700' => strtolower($channel) === 'email',
                                                'bg-emerald-100 text-emerald-700' => strtolower($channel) === 'sms',
                                                'bg-purple-100 text-purple-700' => strtolower($channel) === 'whatsapp',
                                            ])">
                                            {{ $channel }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-700">{{ $workflow['steps'] }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ number_format($workflow['contacts']) }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                    @class([
                                        'bg-blue-50 text-blue-700' => $workflow['status'] === 'active',
                                        'bg-amber-50 text-amber-700' => $workflow['status'] === 'paused',
                                        'bg-gray-100 text-gray-600' => $workflow['status'] === 'draft',
                                    ])">
                                    {{ ucfirst($workflow['status']) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-gray-700">{{ $workflow['updated_at']->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Activity & Playbooks -->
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
                <h3 class="text-lg font-semibold text-gray-900">Automation playbooks</h3>
                <span class="text-xs uppercase tracking-wide text-gray-400">Tips</span>
            </div>
            <ul class="mt-4 space-y-3 text-sm text-gray-600">
                <li class="flex items-start gap-2">
                    <span class="mt-1 h-2.5 w-2.5 rounded-full bg-blue-500"></span>
                    Segment flows by lifecycle stage to keep messaging relevant and reduce fatigue.
                </li>
                <li class="flex items-start gap-2">
                    <span class="mt-1 h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                    Use wait steps with behavior checks (opens/clicks) to branch journeys intelligently.
                </li>
                <li class="flex items-start gap-2">
                    <span class="mt-1 h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                    Schedule quarterly audits for paused automations to retire or reactivate flows.
                </li>
            </ul>
            <p class="mt-4 text-xs text-gray-400">TODO: Sync with the real automation engine to display live stats, error alerts, and execution logs.</p>
        </div>
    </div>
</div>
@endsection

