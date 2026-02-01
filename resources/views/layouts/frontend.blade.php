<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- SEO Meta Tags -->
    <x-frontend.meta-tags
        :title="($__env->yieldContent('title') ?: 'WMP Creative Agency - Website Design & Software Development')"
        :description="($__env->yieldContent('description') ?: null)"
        :keywords="($__env->yieldContent('keywords') ?: null)"
        :image="($__env->yieldContent('image') ?: null)"
        :type="($__env->yieldContent('type') ?: 'website')"
        :url="($__env->yieldContent('url') ?: null)"
    />
    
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
        html, body {
            height: 100%;
        }
    </style>
</head>
<body class="bg-white text-gray-900 antialiased">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">
                        WMP
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 transition">Home</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-blue-600 transition">About</a>
                    <a href="{{ route('services') }}" class="text-gray-700 hover:text-blue-600 transition">Services</a>
                    <a href="{{ route('products') }}" class="text-gray-700 hover:text-blue-600 transition">Products</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-blue-600 transition">Contact</a>
                    @auth
                        <a href="{{ route('user.dashboard') }}" class="text-gray-700 hover:text-blue-600 transition">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('contact') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                            Get Quote
                        </a>
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 transition">
                            Login
                        </a>
                    @endauth
                </div>
                <button class="md:hidden text-gray-700" onclick="toggleMobileMenu()">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-gray-200">
            <div class="px-4 py-3 space-y-2">
                <a href="{{ route('home') }}" class="block text-gray-700 hover:text-blue-600 transition">Home</a>
                <a href="{{ route('about') }}" class="block text-gray-700 hover:text-blue-600 transition">About</a>
                <a href="{{ route('services') }}" class="block text-gray-700 hover:text-blue-600 transition">Services</a>
                <a href="{{ route('products') }}" class="block text-gray-700 hover:text-blue-600 transition">Products</a>
                <a href="{{ route('contact') }}" class="block text-gray-700 hover:text-blue-600 transition">Contact</a>
                <a href="{{ route('login') }}" class="block bg-blue-600 text-white px-4 py-2 rounded-md text-center">
                    Login
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen overflow-y-auto">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4">WMP</h3>
                    <p class="text-gray-400">Website Designing and Software Development Company</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Services</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li>Website Design</li>
                        <li>Software Development</li>
                        <li>Digital Marketing</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Company</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ route('about') }}" class="hover:text-white">About Us</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Contact</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li>Email: help@wmpcreativeagency.com</li>
                        <li>Phone: +91 9751564434</li>
                        <li class="text-sm">Subadhar Medu, Kattinayanapalli<br>Krishnagiri - 635001</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} WMP Creative Agency. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        function toggleMobileMenu() {
            document.getElementById('mobileMenu').classList.toggle('hidden');
        }
    </script>
    @yield('scripts')
</body>
</html>

