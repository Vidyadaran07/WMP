@extends('layouts.frontend')

@section('title', ($sub->meta_title ?? $sub->name) . ' - Products')

@section('content')
<section class="bg-gradient-to-br from-blue-600 to-blue-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl md:text-5xl font-bold">{{ $sub->name }}</h1>
        <p class="text-blue-100 mt-2">Explore products inside this subcategory</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($children->count() > 0)
            <h2 class="text-2xl font-bold mb-4">Sub-sections</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                @foreach($children as $child)
                    <div class="border rounded-lg p-5">
                        <h3 class="text-lg font-semibold mb-2">{{ $child->name }}</h3>
                        <a href="{{ route('products.sub', [$category->slug, $child->slug]) }}" class="text-blue-600 hover:underline">View More</a>
                    </div>
                @endforeach
            </div>
        @endif

        <h2 class="text-2xl font-bold mb-4">Products</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($products as $product)
                <div class="border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-48 object-cover" alt="{{ $product->name }}">
                    @endif
                    <div class="p-6">
                        <h3 class="text-2xl font-bold mb-2">{{ $product->name }}</h3>
                        <p class="text-gray-600">{{ Str::limit($product->description, 120) }}</p>
                        <div class="flex justify-between items-center mt-5">
                            <a href="{{ route('contact', ['product_id' => $product->id]) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md">Enquiry Now</a>
                            <a href="{{ route('products.show', [$category->slug, $sub->slug, $product->slug]) }}" class="text-blue-600 hover:underline">View More</a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="col-span-full text-center text-gray-600">No products found.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
