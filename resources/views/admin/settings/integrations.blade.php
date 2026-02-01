@extends('layouts.admin')

@section('title', 'Google Integrations - WMP Creative Agency')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="mb-6">
        <a href="{{ route('admin.settings.index') }}" class="text-blue-600 hover:text-blue-700 flex items-center mb-4">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Settings
        </a>
        <h1 class="text-3xl font-bold text-gray-900">Google Integrations</h1>
        <p class="text-gray-600 mt-2">Configure Google Analytics, Tag Manager, and Search Console</p>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-md">
            <p class="text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    <form action="{{ route('admin.settings.integrations.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <!-- Google Analytics -->
            <div class="border border-gray-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    Google Analytics
                </h3>
                <div>
                    <label for="google_analytics_id" class="block text-sm font-medium text-gray-700 mb-2">Measurement ID</label>
                    <input type="text" name="google_analytics_id" id="google_analytics_id" value="{{ old('google_analytics_id', $settings['google_analytics_id']) }}" placeholder="G-XXXXXXXXXX" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <p class="mt-1 text-xs text-gray-500">Your Google Analytics 4 Measurement ID (format: G-XXXXXXXXXX)</p>
                </div>
            </div>

            <!-- Google Tag Manager -->
            <div class="border border-gray-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                    Google Tag Manager
                </h3>
                <div>
                    <label for="google_tag_manager_id" class="block text-sm font-medium text-gray-700 mb-2">Container ID</label>
                    <input type="text" name="google_tag_manager_id" id="google_tag_manager_id" value="{{ old('google_tag_manager_id', $settings['google_tag_manager_id']) }}" placeholder="GTM-XXXXXXX" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <p class="mt-1 text-xs text-gray-500">Your Google Tag Manager Container ID (format: GTM-XXXXXXX)</p>
                </div>
            </div>

            <!-- Google Search Console -->
            <div class="border border-gray-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Google Search Console
                </h3>
                <div class="space-y-4">
                    <div>
                        <label for="google_search_console_property_id" class="block text-sm font-medium text-gray-700 mb-2">Property ID</label>
                        <input type="text" name="google_search_console_property_id" id="google_search_console_property_id" value="{{ old('google_search_console_property_id', $settings['google_search_console_property_id']) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <p class="mt-1 text-xs text-gray-500">Your Search Console property ID</p>
                    </div>
                    <div>
                        <label for="google_search_console_verification_token" class="block text-sm font-medium text-gray-700 mb-2">Verification Token</label>
                        <input type="text" name="google_search_console_verification_token" id="google_search_console_verification_token" value="{{ old('google_search_console_verification_token', $settings['google_search_console_verification_token']) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <p class="mt-1 text-xs text-gray-500">Meta verification token for Search Console</p>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                <h4 class="text-sm font-semibold text-gray-800 mb-2">Setup Instructions:</h4>
                <ul class="list-disc list-inside text-sm text-gray-700 space-y-1">
                    <li><strong>Analytics:</strong> Create GA4 property and copy Measurement ID</li>
                    <li><strong>Tag Manager:</strong> Create container and copy Container ID</li>
                    <li><strong>Search Console:</strong> Add property and use verification token for meta tag</li>
                </ul>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.settings.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                    Save Settings
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
