@extends('layouts.user')

@section('title', 'Notifications - WMP Creative Agency')

@section('content')
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold">Notifications</h1>
                <p class="text-blue-100 mt-2">Stay updated with your latest activities</p>
            </div>
            @if(Auth::user()->unreadNotificationsCount() > 0)
            <form action="{{ route('user.notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="bg-white text-blue-600 px-6 py-2 rounded-lg hover:bg-blue-50 transition font-semibold">
                    Mark All as Read
                </button>
            </form>
            @endif
        </div>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <form method="GET" action="{{ route('user.notifications.index') }}" class="flex gap-4">
            <select name="type" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">All Types</option>
                <option value="message" {{ request('type') == 'message' ? 'selected' : '' }}>Messages</option>
                <option value="bill" {{ request('type') == 'bill' ? 'selected' : '' }}>Bills</option>
                <option value="quotation" {{ request('type') == 'quotation' ? 'selected' : '' }}>Quotations</option>
                <option value="project" {{ request('type') == 'project' ? 'selected' : '' }}>Projects</option>
                <option value="ticket" {{ request('type') == 'ticket' ? 'selected' : '' }}>Support Tickets</option>
                <option value="payment" {{ request('type') == 'payment' ? 'selected' : '' }}>Payments</option>
            </select>
            
            <select name="read" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">All</option>
                <option value="false" {{ request('read') == 'false' ? 'selected' : '' }}>Unread</option>
                <option value="true" {{ request('read') == 'true' ? 'selected' : '' }}>Read</option>
            </select>
            
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Filter
            </button>
            
            @if(request('type') || request('read'))
            <a href="{{ route('user.notifications.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                Clear
            </a>
            @endif
        </form>
    </div>

    <!-- Notifications List -->
    @if($notifications->count() > 0)
    <div class="space-y-4">
        @foreach($notifications as $notification)
        <div class="bg-white rounded-lg shadow-md p-6 {{ !$notification->is_read ? 'border-l-4 border-blue-500' : '' }}">
            <div class="flex items-start justify-between">
                <div class="flex items-start flex-1">
                    <div class="text-3xl mr-4">{{ $notification->icon }}</div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $notification->title }}</h3>
                            @if(!$notification->is_read)
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">New</span>
                            @endif
                        </div>
                        <p class="text-gray-700 mb-2">{{ $notification->message }}</p>
                        <div class="flex items-center gap-4 text-sm text-gray-500">
                            <span>{{ $notification->created_at->format('M d, Y h:i A') }}</span>
                            <span>{{ $notification->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2 ml-4">
                    @if(!$notification->is_read)
                    <form action="{{ route('user.notifications.mark-read', $notification->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-blue-600 hover:text-blue-700 text-sm">Mark as read</button>
                    </form>
                    @endif
                    @if($notification->link)
                    <a href="{{ $notification->link }}" class="text-blue-600 hover:text-blue-700 text-sm font-semibold">View →</a>
                    @endif
                    <form action="{{ route('user.notifications.destroy', $notification->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this notification?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-700 text-sm">Delete</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $notifications->links() }}
    </div>
    @else
    <div class="bg-white rounded-lg shadow-md p-12 text-center">
        <svg class="mx-auto h-16 w-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
        </svg>
        <h3 class="text-lg font-medium text-gray-900 mb-2">No notifications found</h3>
        <p class="text-gray-500">You're all caught up!</p>
    </div>
    @endif
</div>
@endsection

