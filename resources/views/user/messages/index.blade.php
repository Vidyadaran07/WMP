@extends('layouts.user')

@section('title', 'Messages - WMP Creative Agency')

@section('content')
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold">Messages</h1>
                <p class="text-blue-100 mt-2">Communicate with your project team</p>
            </div>
            @if($unreadCount > 0)
            <span class="bg-red-500 text-white px-4 py-2 rounded-full text-sm font-semibold">
                {{ $unreadCount }} Unread
            </span>
            @endif
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if($conversations->count() > 0)
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="divide-y divide-gray-200">
            @foreach($conversations as $conversation)
            <a href="{{ route('user.messages.show', $conversation['user']) }}" 
               class="block p-6 hover:bg-gray-50 transition">
                <div class="flex items-center justify-between">
                    <div class="flex items-center flex-1">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                            <span class="text-blue-600 font-semibold text-lg">
                                {{ strtoupper(substr($conversation['user']->name, 0, 1)) }}
                            </span>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center">
                                <h3 class="text-lg font-semibold text-gray-900">
                                    {{ $conversation['user']->name }}
                                </h3>
                                @if($conversation['unread_count'] > 0)
                                <span class="ml-2 bg-blue-600 text-white text-xs font-semibold px-2 py-1 rounded-full">
                                    {{ $conversation['unread_count'] }}
                                </span>
                                @endif
                            </div>
                            <p class="text-gray-600 text-sm mt-1">
                                {{ Str::limit($conversation['last_message']->message, 80) }}
                            </p>
                            @if($conversation['project'])
                            <p class="text-gray-500 text-xs mt-1">
                                Project: {{ $conversation['project']->title }}
                            </p>
                            @endif
                            <p class="text-gray-400 text-xs mt-1">
                                {{ $conversation['last_message']->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                    <div>
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @else
    <div class="bg-white rounded-lg shadow-md p-12 text-center">
        <svg class="mx-auto h-16 w-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
        </svg>
        <h3 class="text-lg font-medium text-gray-900 mb-2">No messages yet</h3>
        <p class="text-gray-500">Start a conversation from a project page or contact your team member.</p>
    </div>
    @endif
</div>
@endsection

