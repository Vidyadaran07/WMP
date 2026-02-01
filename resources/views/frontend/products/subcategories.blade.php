@extends('layouts.frontend')

@section('title', $category->meta_title ?? ($category->name . ' - Subcategories'))

@section('content')
<section class="bg-gradient-to-br from-blue-600 to-blue-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl md:text-5xl font-bold">{{ $category->name }}</h1>
        <p class="text-blue-100 mt-2">Browse subcategories</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($subcategories as $sub)
                <div class="border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                    @if($sub->image)
                        <img src="{{ Storage::url($sub->image) }}" class="w-full h-48 object-cover" alt="{{ $sub->name }}">
                    @endif
                    <div class="p-6">
                        <h3 class="text-2xl font-bold mb-2">{{ $sub->name }}</h3>
                        <p class="text-gray-600">{{ Str::limit($sub->description, 120) }}</p>
                        <div class="flex justify-between items-center mt-5">
                            <a href="{{ route('contact') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md">Enquiry Now</a>
                            <a href="{{ route('products.sub', [$category->slug, $sub->slug]) }}" class="text-blue-600 hover:underline">View More</a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="col-span-full text-center text-gray-600">No subcategories found.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
