@extends('layouts.frontend')

@section('title', $product->meta_title ?? ($product->name . ' - ' . $category->name))

@section('content')
<section class="bg-gradient-to-br from-blue-600 to-blue-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center space-x-2 text-blue-200 mb-4">
            <a href="{{ route('products') }}" class="hover:text-white">Products</a>
            <span>></span>
            <a href="{{ route('products.category', $category->slug) }}" class="hover:text-white">{{ $category->name }}</a>
            @if($sub)
                <span>></span>
                <a href="{{ route('products.sub', [$category->slug, $sub->slug]) }}" class="hover:text-white">{{ $sub->name }}</a>
            @endif
            <span>></span>
            <span>{{ $product->name }}</span>
        </div>
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h1 class="text-4xl md:text-5xl font-bold">{{ $product->name }}</h1>
                <p class="text-blue-100 mt-2">{{ $product->meta_description ?? Str::limit($product->description, 160) }}</p>
            </div>
            @php
                $startingPrice = optional($product->packages->whereNotNull('price'))->min('price');
            @endphp
            @if(!is_null($startingPrice))
                <div class="flex items-center">
                    <span class="inline-flex items-center px-4 py-2 bg-white/10 border border-white/20 rounded-lg">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                        </svg>
                        <span class="text-sm md:text-base">Starting at <span class="font-semibold">₹{{ number_format($startingPrice, 2) }}</span></span>
                    </span>
                </div>
            @endif
        </div>
    </div>
</section>

@if($product->image)
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full rounded-lg shadow-lg max-h-96 object-cover">
    </div>
</section>
@endif

<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">About This Product</h2>
                    <div class="prose max-w-none">
                        {!! nl2br(e($product->description)) !!}
                    </div>
                </div>

                @if($product->tags->count() > 0)
                <div class="bg-white rounded-lg shadow-md p-8 mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Tags</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach($product->tags as $tag)
                            <span class="inline-block px-4 py-2 rounded-full text-sm font-medium" style="background-color: {{ $tag->color }}20; color: {{ $tag->color }};">
                                {{ $tag->name }}
                            </span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-8">
                <!-- CTA Card -->
                <div class="bg-blue-600 text-white rounded-lg shadow-lg p-8">
                    <h3 class="text-2xl font-bold mb-4">Get This Product</h3>
                    @if(!is_null($startingPrice))
                        <p class="mb-2 text-blue-100">Starting at</p>
                        <p class="mb-6 text-4xl font-extrabold">₹{{ number_format($startingPrice, 2) }}</p>
                    @else
                        <p class="mb-6">Ready to purchase?</p>
                    @endif
                    @if($product->purchase_option === 'direct')
                        <a href="{{ route('contact', ['product_id' => $product->id]) }}" class="block w-full bg-white text-blue-600 text-center px-6 py-3 rounded-md font-semibold hover:bg-blue-50 transition">
                            Buy Now
                        </a>
                    @else
                        <a href="{{ route('contact', ['product_id' => $product->id]) }}" class="block w-full bg-white text-blue-600 text-center px-6 py-3 rounded-md font-semibold hover:bg-blue-50 transition">
                            Request Quote
                        </a>
                    @endif
                    <a href="{{ route('contact') }}" class="block w-full text-center px-6 py-3 rounded-md font-semibold hover:bg-blue-700 transition mt-3">
                        Contact Us
                    </a>
                </div>

                <!-- Quick Info -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h4 class="text-lg font-bold text-gray-900 mb-4">Product Info</h4>
                    <div class="space-y-3">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-blue-600 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                            <div>
                                <p class="font-semibold text-gray-900">Category</p>
                                <p class="text-gray-600">{{ $category->name }}</p>
                            </div>
                        </div>
                        @if($sub)
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-blue-600 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                            <div>
                                <p class="font-semibold text-gray-900">Subcategory</p>
                                <p class="text-gray-600">{{ $sub->name }}</p>
                            </div>
                        </div>
                        @endif
                        @if($product->plan_type)
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-blue-600 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <div>
                                <p class="font-semibold text-gray-900">Type</p>
                                <p class="text-gray-600 capitalize">{{ $product->plan_type }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Packages Section -->
        @if($product->packages->count() > 0)
        <div class="mt-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Our Pricing Plans</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($product->packages as $package)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden transform transition hover:scale-105">
                        @if($loop->index === 1)
                            <div class="bg-blue-600 text-white text-center py-2 font-semibold">Most Popular</div>
                        @endif
                        <div class="p-8">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $package->name }}</h3>
                            @if($package->description)
                                <p class="text-gray-600 mb-4">{{ $package->description }}</p>
                            @endif
                            <div class="text-4xl font-bold text-blue-600 mb-6">
                                ₹{{ number_format($package->price, 2) }}
                            </div>
                            @if($package->features && count($package->features) > 0)
                                <ul class="space-y-3 mb-6">
                                    @foreach($package->features as $feature)
                                        <li class="flex items-start">
                                            <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            <span class="text-gray-700">{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                            <a href="{{ route('contact', ['product_id' => $product->id, 'package' => $package->id]) }}" class="block w-full bg-blue-600 text-white text-center px-6 py-3 rounded-md font-semibold hover:bg-blue-700 transition">
                                Get This Plan
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
