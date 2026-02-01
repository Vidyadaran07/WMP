@extends('layouts.frontend')

@section('title', 'Our Products - WMP Creative Agency')

@section('content')
<!-- Page Hero -->
<section class="bg-gradient-to-br from-blue-600 to-blue-900 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl md:text-6xl font-bold mb-6">Our Products</h1>
        <p class="text-xl md:text-2xl text-blue-100 max-w-3xl mx-auto">
            Ready-to-use solutions and portfolio of successful projects
        </p>
    </div>
</section>

<!-- Products Grid -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($products as $product)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-64 object-cover">
                @else
                    <div class="w-full h-64 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                        <svg class="w-20 h-20 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                @endif
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ $product->name }}</h3>
                    @if($product->category)
                        <span class="inline-block bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full mb-3">{{ $product->category }}</span>
                    @endif
                    <p class="text-gray-600 mb-4">{{ Str::limit($product->description, 120) }}</p>
                    <button onclick="showProductDetails({{ $product->id }})" class="text-blue-600 hover:text-blue-700 font-semibold">
                        View Details →
                    </button>
                </div>
            </div>

            <!-- Product Detail Modal -->
            <div id="modal-{{ $product->id }}" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50 p-4" onclick="closeModal({{ $product->id }})">
                <div class="bg-white rounded-lg max-w-2xl w-full max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
                    <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex justify-between items-center">
                        <h3 class="text-2xl font-bold text-gray-900">{{ $product->name }}</h3>
                        <button onclick="closeModal({{ $product->id }})" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="p-6">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-64 object-cover rounded-lg mb-6">
                        @endif
                        <div class="prose max-w-none mb-6">
                            <p class="text-gray-700">{{ $product->description }}</p>
                        </div>
                        @if($product->packages && $product->packages->count() > 0)
                            <div class="border-t border-gray-200 pt-6">
                                <h4 class="text-xl font-bold text-gray-900 mb-4">Available Packages</h4>
                                <div class="space-y-4">
                                    @foreach($product->packages as $package)
                                    <div class="border border-gray-200 rounded-lg p-4">
                                        <div class="flex justify-between items-start mb-2">
                                            <h5 class="font-bold text-gray-900">{{ $package->name }}</h5>
                                            @if($package->price)
                                                <span class="text-lg font-bold text-blue-600">₹{{ number_format($package->price, 2) }}</span>
                                            @else
                                                <span class="text-gray-600">Contact for Pricing</span>
                                            @endif
                                        </div>
                                        @if($package->features && count($package->features) > 0)
                                            <ul class="space-y-1">
                                                @foreach($package->features as $feature)
                                                <li class="flex items-start text-sm text-gray-600">
                                                    <svg class="w-4 h-4 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                    {{ $feature }}
                                                </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        <div class="mt-6 flex gap-4">
                            @if($product->purchase_option === 'direct')
                                <a href="{{ route('contact') }}" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition font-semibold">
                                    Buy Now
                                </a>
                            @else
                                <a href="{{ route('contact') }}" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition font-semibold">
                                    Get Quote
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-16">
                <p class="text-gray-600 text-lg">No products available at the moment. Please check back later.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold mb-6">Need Something Custom?</h2>
        <p class="text-xl mb-8 text-blue-100 max-w-2xl mx-auto">
            We can create a custom solution tailored specifically to your business needs.
        </p>
        <a href="{{ route('contact') }}" class="bg-white text-blue-600 px-8 py-4 rounded-md hover:bg-gray-100 transition font-semibold text-lg inline-block">
            Contact Us
        </a>
    </div>
</section>
@endsection

@section('scripts')
<script>
function showProductDetails(productId) {
    document.getElementById('modal-' + productId).classList.remove('hidden');
}

function closeModal(productId) {
    document.getElementById('modal-' + productId).classList.add('hidden');
}

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('[id^="modal-"]').forEach(modal => {
            modal.classList.add('hidden');
        });
    }
});
</script>
@endsection

