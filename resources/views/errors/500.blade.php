@extends('layouts.frontend')

@section('title', '500 - Server Error')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full text-center">
        <div class="mb-8">
            <h1 class="text-9xl font-bold text-red-600">500</h1>
            <h2 class="text-3xl font-bold text-gray-900 mt-4">Server Error</h2>
            <p class="text-gray-600 mt-2">Something went wrong on our end. We're working to fix it.</p>
        </div>
        <div class="space-y-4">
            <a href="{{ route('home') }}" 
               class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                Go to Homepage
            </a>
            <div>
                <button onclick="window.location.reload()" 
                        class="text-blue-600 hover:text-blue-700">
                    Try Again
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

