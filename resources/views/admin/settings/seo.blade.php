@extends('layouts.admin')

@section('title', 'SEO Settings - WMP Creative Agency')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="mb-6">
        <a href="{{ route('admin.settings.index') }}" class="text-blue-600 hover:text-blue-700 flex items-center mb-4">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Settings
        </a>
        <h1 class="text-3xl font-bold text-gray-900">SEO Settings</h1>
        <p class="text-gray-600 mt-2">Configure SEO meta tags and settings</p>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-md">
            <p class="text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    <form action="{{ route('admin.settings.seo.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <div>
                <label for="site_title" class="block text-sm font-medium text-gray-700 mb-2">Site Title *</label>
                <input type="text" name="site_title" id="site_title" value="{{ old('site_title', $settings['site_title']) }}" required maxlength="255" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-1 text-xs text-gray-500">Appears in browser tab and search results (recommended: 50-60 characters)</p>
            </div>

            <div>
                <label for="site_description" class="block text-sm font-medium text-gray-700 mb-2">Meta Description</label>
                <textarea name="site_description" id="site_description" rows="3" maxlength="500" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('site_description', $settings['site_description']) }}</textarea>
                <p class="mt-1 text-xs text-gray-500">Brief description of your site (recommended: 150-160 characters)</p>
            </div>

            <div>
                <label for="site_keywords" class="block text-sm font-medium text-gray-700 mb-2">Meta Keywords</label>
                <input type="text" name="site_keywords" id="site_keywords" value="{{ old('site_keywords', $settings['site_keywords']) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-1 text-xs text-gray-500">Comma-separated keywords (e.g., web design, software development, creative agency)</p>
            </div>

            <div>
                <label for="og_image" class="block text-sm font-medium text-gray-700 mb-2">Open Graph Image URL</label>
                <input type="url" name="og_image" id="og_image" value="{{ old('og_image', $settings['og_image']) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-1 text-xs text-gray-500">URL to image for social media sharing (recommended: 1200x630px)</p>
            </div>

            <div>
                <label for="twitter_card" class="block text-sm font-medium text-gray-700 mb-2">Twitter Card Type</label>
                <select name="twitter_card" id="twitter_card" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="summary" {{ $settings['twitter_card'] === 'summary' ? 'selected' : '' }}>Summary</option>
                    <option value="summary_large_image" {{ $settings['twitter_card'] === 'summary_large_image' ? 'selected' : '' }}>Summary with Large Image</option>
                </select>
            </div>

            <div>
                <label for="robots_txt" class="block text-sm font-medium text-gray-700 mb-2">Robots.txt Content</label>
                <textarea name="robots_txt" id="robots_txt" rows="8" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-mono text-sm">{{ old('robots_txt', $settings['robots_txt']) }}</textarea>
                <p class="mt-1 text-xs text-gray-500">Custom robots.txt content (leave empty for default). Example:</p>
                <pre class="mt-1 text-xs text-gray-400 bg-gray-50 p-2 rounded font-mono">User-agent: *
Allow: /
Disallow: /admin/
Disallow: /user/</pre>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <h4 class="text-sm font-semibold text-yellow-800 mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Sitemap & Robots.txt
                </h4>
                <div class="text-sm text-yellow-700 space-y-1">
                    <p>• Sitemap is automatically generated at: <a href="{{ route('sitemap') }}" target="_blank" class="text-blue-600 hover:underline">{{ url('/sitemap.xml') }}</a></p>
                    <p>• Robots.txt is available at: <a href="{{ route('robots') }}" target="_blank" class="text-blue-600 hover:underline">{{ url('/robots.txt') }}</a></p>
                    <p>• Sitemap includes all active services and products</p>
                    <p>• Submit your sitemap to Google Search Console for better indexing</p>
                </div>
            </div>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h4 class="text-sm font-semibold text-blue-800 mb-2">SEO Best Practices:</h4>
                <ul class="list-disc list-inside text-sm text-blue-700 space-y-1">
                    <li>Use descriptive, keyword-rich titles and descriptions</li>
                    <li>Keep titles under 60 characters for better display</li>
                    <li>Write compelling descriptions that encourage clicks</li>
                    <li>Use high-quality images for social sharing</li>
                    <li>Regularly update your content for better rankings</li>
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
