<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard - WMP Creative Agency')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">
                        WMP
                    </a>
                    <div class="hidden md:flex items-center space-x-4">
                        <a href="{{ route('user.dashboard') }}" class="text-gray-700 hover:text-blue-600 transition {{ request()->routeIs('user.dashboard') ? 'text-blue-600 font-semibold' : '' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('user.projects.index') }}" class="text-gray-700 hover:text-blue-600 transition {{ request()->routeIs('user.projects*') ? 'text-blue-600 font-semibold' : '' }}">My Projects</a>
                        <a href="{{ route('user.messages.index') }}" class="text-gray-700 hover:text-blue-600 transition {{ request()->routeIs('user.messages*') ? 'text-blue-600 font-semibold' : '' }}">Messages</a>
                        <a href="{{ route('user.quotations.index') }}" class="text-gray-700 hover:text-blue-600 transition {{ request()->routeIs('user.quotations*') ? 'text-blue-600 font-semibold' : '' }}">Quotations</a>
                        <a href="{{ route('user.bills.index') }}" class="text-gray-700 hover:text-blue-600 transition {{ request()->routeIs('user.bills*') ? 'text-blue-600 font-semibold' : '' }}">Bills</a>
                        <a href="{{ route('user.support-tickets.index') }}" class="text-gray-700 hover:text-blue-600 transition {{ request()->routeIs('user.support-tickets*') ? 'text-blue-600 font-semibold' : '' }}">Tickets</a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <!-- Notifications -->
                    <div class="relative" x-data="{ open: false, unreadCount: {{ Auth::user()->unreadNotificationsCount() }} }">
                        <button @click="open = !open" class="text-gray-600 hover:text-gray-900 relative">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            <span x-show="unreadCount > 0" class="absolute top-0 right-0 block h-5 w-5 rounded-full bg-red-500 text-white text-xs flex items-center justify-center font-semibold" x-text="unreadCount"></span>
                        </button>
                        
                        <!-- Notifications Dropdown -->
                        <div x-show="open" 
                             @click.away="open = false"
                             x-transition
                             class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl border border-gray-200 z-50 max-h-96 overflow-y-auto"
                             style="display: none;">
                            <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                                <h3 class="font-semibold text-gray-900">Notifications</h3>
                                <form action="{{ route('user.notifications.read-all') }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs text-blue-600 hover:text-blue-700">Mark all as read</button>
                                </form>
                            </div>
                            <div class="divide-y divide-gray-200">
                                @foreach(Auth::user()->notifications()->latest()->take(10)->get() as $notification)
                                <a href="{{ $notification->link ?? '#' }}" 
                                   class="block p-4 hover:bg-gray-50 transition {{ !$notification->is_read ? 'bg-blue-50' : '' }}"
                                   @if($notification->link)
                                   onclick="event.preventDefault(); 
                                            fetch('{{ route('user.notifications.mark-read', $notification->id) }}', {
                                                method: 'POST',
                                                headers: {
                                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                    'Content-Type': 'application/json'
                                                },
                                                body: JSON.stringify({})
                                            }).then(() => {
                                                unreadCount--;
                                                window.location.href = '{{ $notification->link }}';
                                            });"
                                   @endif>
                                    <div class="flex items-start">
                                        <div class="text-2xl mr-3">{{ $notification->icon }}</div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between">
                                                <p class="text-sm font-semibold text-gray-900">{{ $notification->title }}</p>
                                                @if(!$notification->is_read)
                                                <span class="h-2 w-2 bg-blue-500 rounded-full"></span>
                                                @endif
                                            </div>
                                            <p class="text-xs text-gray-600 mt-1">{{ $notification->message }}</p>
                                            <p class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                </a>
                                @endforeach
                                @if(Auth::user()->notifications()->count() == 0)
                                <div class="p-8 text-center text-gray-500">
                                    <p class="text-sm">No notifications</p>
                                </div>
                                @endif
                            </div>
                            <div class="p-4 border-t border-gray-200 text-center">
                                <a href="{{ route('user.notifications.index') }}" class="text-sm text-blue-600 hover:text-blue-700">View all notifications</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Profile Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-3 text-gray-600 hover:text-gray-900">
                            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span class="hidden md:block font-medium">{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        
                        <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50">
                            <a href="{{ route('user.profile.show') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="md:hidden bg-white border-b border-gray-200">
        <div class="px-4 py-3 space-y-2">
            <a href="{{ route('user.dashboard') }}" class="block text-gray-700 hover:text-blue-600 transition py-2">Dashboard</a>
            <a href="#" class="block text-gray-700 hover:text-blue-600 transition py-2">My Projects</a>
            <a href="#" class="block text-gray-700 hover:text-blue-600 transition py-2">Quotations</a>
            <a href="#" class="block text-gray-700 hover:text-blue-600 transition py-2">Bills</a>
            <a href="#" class="block text-gray-700 hover:text-blue-600 transition py-2">Tickets</a>
        </div>
    </div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center">
                <p class="text-gray-400">&copy; {{ date('Y') }} WMP Creative Agency. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @yield('scripts')
    
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>

