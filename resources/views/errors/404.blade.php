@extends('layouts.frontend')

@section('title', '404 - Page Not Found')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full text-center">
        <div class="mb-8">
            <h1 class="text-9xl font-bold text-blue-600">404</h1>
            <h2 class="text-3xl font-bold text-gray-900 mt-4">Page Not Found</h2>
            <p class="text-gray-600 mt-2">The page you're looking for doesn't exist or has been moved.</p>
        </div>
        <div class="space-y-4">
            <a href="{{ route('home') }}" 
               class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                Go to Homepage
            </a>
            <div>
                <button onclick="window.history.back()" 
                        class="text-blue-600 hover:text-blue-700">
                    ← Go Back
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

