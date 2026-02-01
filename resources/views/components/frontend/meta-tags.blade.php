@props([
    'title' => null,
    'description' => null,
    'keywords' => null,
    'image' => null,
    'type' => 'website',
    'url' => null,
])

@php
    $siteTitle = \App\Models\SystemSetting::get('site_title', config('app.name'));
    $siteDescription = \App\Models\SystemSetting::get('site_description', '');
    $siteKeywords = \App\Models\SystemSetting::get('site_keywords', '');
    $ogImage = \App\Models\SystemSetting::get('og_image', '');
    $twitterCard = \App\Models\SystemSetting::get('twitter_card', 'summary_large_image');
    
    $pageTitle = $title ?? $siteTitle;
    $pageDescription = $description ?? $siteDescription;
    $pageKeywords = $keywords ?? $siteKeywords;
    $pageImage = $image ?? $ogImage;
    $pageUrl = $url ?? url()->current();
@endphp

<!-- Primary Meta Tags -->
<title>{{ $pageTitle }}</title>
<meta name="title" content="{{ $pageTitle }}">
<meta name="description" content="{{ $pageDescription }}">
@if($pageKeywords)
<meta name="keywords" content="{{ $pageKeywords }}">
@endif

<!-- Open Graph / Facebook -->
<meta property="og:type" content="{{ $type }}">
<meta property="og:url" content="{{ $pageUrl }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDescription }}">
@if($pageImage)
<meta property="og:image" content="{{ $pageImage }}">
@endif

<!-- Twitter -->
<meta property="twitter:card" content="{{ $twitterCard }}">
<meta property="twitter:url" content="{{ $pageUrl }}">
<meta property="twitter:title" content="{{ $pageTitle }}">
<meta property="twitter:description" content="{{ $pageDescription }}">
@if($pageImage)
<meta property="twitter:image" content="{{ $pageImage }}">
@endif
