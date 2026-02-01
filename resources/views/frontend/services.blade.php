@extends('layouts.frontend')

@section('title', 'Services')

@section('content')
<section class="bg-gradient-to-br from-blue-600 to-blue-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-4xl md:text-5xl font-bold mb-2">Explore Our Services</h1>
                <p class="text-blue-100">Browse categories to find what fits your needs</p>
            </div>
            <form action="{{ route('services') }}" method="GET" class="w-full md:w-1/2 lg:w-1/3 mt-6 md:mt-0">
                <div class="relative">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search categories, subcategories, tags..." class="w-full px-4 py-3 rounded-md text-gray-900 focus:ring-2 focus:ring-blue-300" />
                    <button class="absolute right-1 top-1 bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded-md">Search</button>
                </div>
            </form>
        </div>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(isset($query) && $query)
            <h2 class="text-xl font-semibold mb-4">Search results for "{{ $query }}"</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                @foreach($categories as $category)
                    <div class="border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                        @if($category->image)
                            <img src="{{ Storage::url($category->image) }}" class="w-full h-40 object-cover" alt="{{ $category->name }}">
                        @endif
                        <div class="p-5">
                            <h3 class="text-xl font-bold mb-2">{{ $category->name }}</h3>
                            <div class="flex justify-between items-center mt-4">
                                <a href="{{ route('contact') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md">Enquiry Now</a>
                                <a href="{{ route('services.category', $category->slug) }}" class="text-blue-600 hover:underline">View More</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($subcategories->count() > 0)
                <h3 class="text-lg font-semibold mb-2">Matching Subcategories</h3>
                <div class="flex flex-wrap gap-2 mb-8">
                    @foreach($subcategories as $sub)
                        <a href="{{ route('services.sub', [$sub->category->slug, $sub->slug]) }}" class="px-3 py-1 bg-gray-100 rounded-full text-sm hover:bg-gray-200">{{ $sub->name }}</a>
                    @endforeach
                </div>
            @endif

            @if($tags->count() > 0)
                <h3 class="text-lg font-semibold mb-2">Matching Tags</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($tags as $tag)
                        <span class="px-3 py-1 bg-gray-100 rounded-full text-sm">#{{ $tag->name }}</span>
                    @endforeach
                </div>
            @endif
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($categories as $category)
                    <div class="border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                        @if($category->image)
                            <img src="{{ Storage::url($category->image) }}" class="w-full h-48 object-cover" alt="{{ $category->name }}">
                        @endif
                        <div class="p-6">
                            <h3 class="text-2xl font-bold mb-2">{{ $category->name }}</h3>
                            <p class="text-gray-600">{{ Str::limit($category->description, 120) }}</p>
                            <div class="flex justify-between items-center mt-5">
                                <a href="{{ route('contact') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md">Enquiry Now</a>
                                <a href="{{ route('services.category', $category->slug) }}" class="text-blue-600 hover:underline">View More</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-center text-gray-600">No categories found.</p>
                @endforelse
            </div>
        @endif
    </div>
</section>
@endsection

