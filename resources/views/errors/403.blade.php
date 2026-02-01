@extends('layouts.frontend')

@section('title', '403 - Access Denied')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full text-center">
        <div class="mb-8">
            <h1 class="text-9xl font-bold text-orange-600">403</h1>
            <h2 class="text-3xl font-bold text-gray-900 mt-4">Access Denied</h2>
            <p class="text-gray-600 mt-2">You don't have permission to access this resource.</p>
        </div>
        <div class="space-y-4">
            <a href="{{ route('home') }}" 
               class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                Go to Homepage
            </a>
            @auth
            <div>
                <a href="{{ auth()->user()->isAdmin() || auth()->user()->isStaff() ? route('admin.dashboard') : route('user.dashboard') }}" 
                   class="text-blue-600 hover:text-blue-700">
                    Go to Dashboard
                </a>
            </div>
            @endauth
        </div>
    </div>
</div>
@endsection

