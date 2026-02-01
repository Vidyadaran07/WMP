@extends('layouts.frontend')

@section('title', $category->meta_title ?? ($category->name . ' - Services'))

@section('content')
<section class="bg-gradient-to-br from-blue-600 to-blue-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl md:text-5xl font-bold">{{ $category->name }}</h1>
        <p class="text-blue-100 mt-2">Browse our services</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($services as $service)
                <div class="border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                    @if($service->service_image)
                        <img src="{{ Storage::url($service->service_image) }}" class="w-full h-48 object-cover" alt="{{ $service->name }}">
                    @endif
                    <div class="p-6">
                        <h3 class="text-2xl font-bold mb-2">{{ $service->name }}</h3>
                        <p class="text-gray-600">{{ Str::limit($service->description, 120) }}</p>
                        <div class="flex justify-between items-center mt-5">
                            <a href="{{ route('contact', ['service_id' => $service->id]) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md">Enquiry Now</a>
                            @if($service->subCategory)
                                <a href="{{ route('services.show', [$category->slug, $service->subCategory->slug, $service->slug]) }}" class="text-blue-600 hover:underline">View More</a>
                            @else
                                <a href="{{ route('services.show-direct', [$category->slug, $service->slug]) }}" class="text-blue-600 hover:underline">View More</a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <p class="col-span-full text-center text-gray-600">No services found.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
