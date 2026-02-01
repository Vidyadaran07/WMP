@extends('layouts.admin')

@section('title', 'Subscribers - WMP Creative Agency')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Subscribers</h1>
    <div class="flex gap-4">
        <a href="{{ route('admin.subscribers.create') }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            Add Subscriber
        </a>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <form method="GET" action="{{ route('admin.subscribers.index') }}" class="flex gap-4">
        <input type="text" 
               name="search" 
               value="{{ request('search') }}" 
               placeholder="Search by email, name, or phone..." 
               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
        
        <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <option value="">All Status</option>
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active ({{ $statusCounts['active'] }})</option>
            <option value="unsubscribed" {{ request('status') == 'unsubscribed' ? 'selected' : '' }}>Unsubscribed ({{ $statusCounts['unsubscribed'] }})</option>
            <option value="bounced" {{ request('status') == 'bounced' ? 'selected' : '' }}>Bounced ({{ $statusCounts['bounced'] }})</option>
        </select>
        
        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            Filter
        </button>
        
        @if(request('search') || request('status'))
        <a href="{{ route('admin.subscribers.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
            Clear
        </a>
        @endif
    </form>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="text-sm text-gray-600 mb-1">Total Subscribers</div>
        <div class="text-3xl font-bold text-gray-900">{{ $statusCounts['all'] }}</div>
    </div>
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="text-sm text-gray-600 mb-1">Active</div>
        <div class="text-3xl font-bold text-green-600">{{ $statusCounts['active'] }}</div>
    </div>
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="text-sm text-gray-600 mb-1">Unsubscribed</div>
        <div class="text-3xl font-bold text-orange-600">{{ $statusCounts['unsubscribed'] }}</div>
    </div>
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="text-sm text-gray-600 mb-1">Bounced</div>
        <div class="text-3xl font-bold text-red-600">{{ $statusCounts['bounced'] }}</div>
    </div>
</div>

<!-- Subscribers Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subscribed</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($subscribers as $subscriber)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">{{ $subscriber->email }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ $subscriber->name ?? '—' }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ $subscriber->phone ?? '—' }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <form action="{{ route('admin.subscribers.toggle-status', $subscriber) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" 
                                class="px-3 py-1 text-xs font-semibold rounded-full transition
                                @if($subscriber->status == 'active') bg-green-100 text-green-800 hover:bg-green-200
                                @elseif($subscriber->status == 'unsubscribed') bg-orange-100 text-orange-800 hover:bg-orange-200
                                @else bg-red-100 text-red-800 hover:bg-red-200
                                @endif">
                            {{ ucfirst($subscriber->status) }}
                        </button>
                    </form>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-500">{{ $subscriber->subscribed_at->format('M d, Y') }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <a href="{{ route('admin.subscribers.edit', $subscriber) }}" 
                       class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                    <form action="{{ route('admin.subscribers.destroy', $subscriber) }}" 
                          method="POST" class="inline" 
                          onsubmit="return confirm('Are you sure you want to delete this subscriber?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <p>No subscribers found.</p>
                    <a href="{{ route('admin.subscribers.create') }}" 
                       class="mt-4 inline-block text-blue-600 hover:text-blue-700">Add your first subscriber</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="mt-6">
    {{ $subscribers->links() }}
</div>
@endsection

