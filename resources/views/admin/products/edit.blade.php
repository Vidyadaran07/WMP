@extends('layouts.admin')

@section('title', 'Edit Product - WMP Creative Agency')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="mb-6">
        <a href="{{ route('admin.products.index') }}" class="text-blue-600 hover:text-blue-700 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Products
        </a>
    </div>

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-md">
            <ul class="list-disc list-inside text-red-800">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <!-- Product Name -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">Product Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Slug -->
            <div>
                <label for="slug" class="block text-sm font-semibold text-gray-900 mb-2">URL Slug</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $product->slug) }}" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-2 text-sm text-gray-500">Auto-generated from name if left blank. Use lowercase letters, numbers, and hyphens only (e.g., "my-product-name")</p>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-900 mb-2">Description</label>
                <textarea id="description" name="description" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description', $product->description) }}</textarea>
            </div>

            <!-- Category -->
            <div>
                <label for="product_category_id" class="block text-sm font-semibold text-gray-900 mb-2">Category</label>
                <select id="product_category_id" name="product_category_id" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select a Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('product_category_id', $product->product_category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                <p class="mt-2 text-sm text-gray-500">
                    <a href="{{ route('admin.product-categories.create') }}" target="_blank" class="text-blue-600 hover:underline">Create a new category</a>
                </p>
            </div>

            <!-- Subcategory -->
            @if(isset($subcategories) && $subcategories->count() > 0)
            <div>
                <label for="product_sub_category_id" class="block text-sm font-semibold text-gray-900 mb-2">Subcategory</label>
                <select id="product_sub_category_id" name="product_sub_category_id" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500" disabled>
                    <option value="">Select a Subcategory</option>
                </select>
                <p class="mt-2 text-sm text-gray-500">
                    <a href="{{ route('admin.product-sub-categories.create') }}" target="_blank" class="text-blue-600 hover:underline">Create a new subcategory</a>
                </p>
            </div>
            @endif

            <!-- Tags -->
            <div>
                <label for="tags" class="block text-sm font-semibold text-gray-900 mb-2">Tags</label>
                <div class="border border-gray-300 rounded-md p-3 max-h-48 overflow-y-auto">
                    @forelse($tags as $tag)
                        <div class="flex items-center mb-2">
                            <input type="checkbox" id="tag_{{ $tag->id }}" name="tags[]" value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', $product->tags->pluck('id')->toArray())) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                            <label for="tag_{{ $tag->id }}" class="ml-2 block text-sm text-gray-900">
                                <span class="inline-block w-3 h-3 rounded-full mr-2" style="background-color: {{ $tag->color }};"></span>
                                {{ $tag->name }}
                            </label>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">No tags available. <a href="{{ route('admin.product-tags.create') }}" target="_blank" class="text-blue-600 hover:underline">Create one</a></p>
                    @endforelse
                </div>
                <p class="mt-2 text-sm text-gray-500">
                    <a href="{{ route('admin.product-tags.create') }}" target="_blank" class="text-blue-600 hover:underline">Create a new tag</a>
                </p>
            </div>

            <!-- Purchase Option -->
            <div>
                <label for="purchase_option" class="block text-sm font-semibold text-gray-900 mb-2">Purchase Option *</label>
                <select id="purchase_option" name="purchase_option" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="quotation" {{ old('purchase_option', $product->purchase_option) === 'quotation' ? 'selected' : '' }}>Contact for Quote</option>
                    <option value="direct" {{ old('purchase_option', $product->purchase_option) === 'direct' ? 'selected' : '' }}>Buy Direct</option>
                </select>
            </div>

            <!-- Plan Type -->
            <div>
                <label for="plan_type" class="block text-sm font-semibold text-gray-900 mb-2">Plan Type</label>
                <select id="plan_type" name="plan_type" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select Plan Type</option>
                    <option value="subscription" {{ old('plan_type', $product->plan_type) === 'subscription' ? 'selected' : '' }}>Subscription Plan</option>
                    <option value="rental" {{ old('plan_type', $product->plan_type) === 'rental' ? 'selected' : '' }}>Rental Plan</option>
                </select>
                <p class="mt-2 text-sm text-gray-500">Choose whether this product is available as a subscription or rental plan</p>
            </div>

            <!-- Current Image -->
            @if($product->image)
            <div>
                <label class="block text-sm font-semibold text-gray-900 mb-2">Current Image</label>
                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-48 h-48 rounded-lg object-cover border border-gray-200">
            </div>
            @endif

            <!-- Image Upload -->
            <div>
                <label for="image" class="block text-sm font-semibold text-gray-900 mb-2">Change Image</label>
                <input type="file" id="image" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-2 text-sm text-gray-500">Upload a new product image (max 5MB, jpeg, png, jpg, gif, svg). Recommended size: 1200×600 px</p>
            </div>

            <!-- Meta Title -->
            <div>
                <label for="meta_title" class="block text-sm font-semibold text-gray-900 mb-2">Meta Title (SEO)</label>
                <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $product->meta_title) }}" maxlength="60" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-2 text-sm text-gray-500">Maximum 60 characters for SEO purposes</p>
            </div>

            <!-- Meta Description -->
            <div>
                <label for="meta_description" class="block text-sm font-semibold text-gray-900 mb-2">Meta Description (SEO)</label>
                <textarea id="meta_description" name="meta_description" rows="2" maxlength="160" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('meta_description', $product->meta_description) }}</textarea>
                <p class="mt-2 text-sm text-gray-500">Maximum 160 characters for SEO purposes</p>
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-semibold text-gray-900 mb-2">Status *</label>
                <select id="status" name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="active" {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $product->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end space-x-4 pt-4 border-t">
                <a href="{{ route('admin.products.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                    Update Product
                </button>
            </div>
        </div>
    </form>

    @section('scripts')
    <script>
        // Preload subcategories grouped by category
        const allSubcategories = @json($subcategories->map(function($s){ return ['id'=>$s->id,'name'=>$s->name,'product_category_id'=>$s->product_category_id]; }));

        function populateSubcategories(categoryId, preselect) {
            const subSelect = document.getElementById('product_sub_category_id');
            if (!subSelect) return;
            
            subSelect.innerHTML = '';
            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = 'Select a Subcategory';
            subSelect.appendChild(placeholder);

            if (!categoryId) {
                subSelect.disabled = true;
                return;
            }
            const filtered = allSubcategories.filter(s => String(s.product_category_id) === String(categoryId));
            filtered.forEach(s => {
                const opt = document.createElement('option');
                opt.value = s.id;
                opt.textContent = s.name;
                if (preselect && String(preselect) === String(s.id)) opt.selected = true;
                subSelect.appendChild(opt);
            });
            subSelect.disabled = filtered.length === 0;
        }

        const categorySelect = document.getElementById('product_category_id');
        categorySelect?.addEventListener('change', function() {
            populateSubcategories(this.value, null);
        });

        // On load: if category selected previously, repopulate and preselect old subcategory
        document.addEventListener('DOMContentLoaded', function() {
            const selectedCategory = categorySelect?.value || '{{ old('product_category_id', $product->product_category_id) }}';
            const oldSub = '{{ old('product_sub_category_id', $product->product_sub_category_id) }}';
            if (selectedCategory) {
                populateSubcategories(selectedCategory, oldSub);
            }
        });

        // Package management functions
        function addFeatureField() {
            const featuresList = document.getElementById('features-list');
            const newFeatureField = document.createElement('div');
            newFeatureField.classList.add('flex', 'items-center', 'mb-2');
            newFeatureField.innerHTML = `
                <input type="text" name="features[]" class="block w-full border-gray-300 rounded-md shadow-sm mr-2 px-3 py-2" placeholder="Feature description">
                <button type="button" onclick="removeFeatureField(this)" class="bg-red-500 text-white px-3 py-2 rounded-md hover:bg-red-600 text-sm">Remove</button>
            `;
            featuresList.appendChild(newFeatureField);
        }

        function addFeatureFieldEdit(packageId) {
            const featuresList = document.getElementById('features-edit-' + packageId);
            const newFeatureField = document.createElement('div');
            newFeatureField.classList.add('flex', 'items-center', 'mb-2');
            newFeatureField.innerHTML = `
                <input type="text" name="features[]" class="block w-full border-gray-300 rounded-md mr-2 px-3 py-2" placeholder="Feature description">
                <button type="button" onclick="removeFeatureField(this)" class="bg-red-500 text-white px-3 py-2 rounded-md hover:bg-red-600 text-sm">Remove</button>
            `;
            featuresList.insertBefore(newFeatureField, featuresList.lastElementChild);
        }

        function removeFeatureField(button) {
            button.parentNode.remove();
        }

        function editPackage(packageId) {
            const editForm = document.getElementById('edit-form-' + packageId);
            editForm.classList.remove('hidden');
            editForm.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function cancelEditPackage(packageId) {
            const editForm = document.getElementById('edit-form-' + packageId);
            editForm.classList.add('hidden');
        }
    </script>
    @endsection

    <!-- Packages Management Section -->
    <div class="mt-8 bg-white rounded-lg shadow-md p-6 border-t">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Packages for {{ $product->name }}</h2>
        <div class="space-y-4 mb-6">
            @forelse($product->packages as $package)
                <div class="border border-gray-200 rounded-lg p-4 mb-4" id="package-{{ $package->id }}">
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex-1">
                            <h3 class="text-xl font-semibold text-gray-900">{{ $package->name }}</h3>
                            <p class="text-gray-600 mt-1">{{ $package->description }}</p>
                            <p class="text-blue-600 font-bold mt-2">₹{{ number_format($package->price ?? 0, 2) }}</p>
                            @if($package->features && count($package->features) > 0)
                                <ul class="mt-2 space-y-1">
                                    @foreach($package->features as $feature)
                                        @if($feature)
                                            <li class="text-sm text-gray-600 flex items-center">
                                                <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                {{ $feature }}
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            @endif
                            <div class="mt-2">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $package->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $package->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3 ml-4">
                            <button type="button" onclick="editPackage({{ $package->id }})" class="text-blue-600 hover:text-blue-900 font-medium">Edit</button>
                            <form action="{{ route('admin.products.packages.destroy', [$product, $package]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this package?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 font-medium">Delete</button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Edit Form (Hidden by default) -->
                    <form id="edit-form-{{ $package->id }}" action="{{ route('admin.products.packages.update', [$product, $package]) }}" method="POST" class="hidden mt-4 bg-gray-50 p-4 rounded-lg border border-gray-200">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Package Name</label>
                                <input type="text" name="name" value="{{ $package->name }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                                <input type="number" name="price" value="{{ $package->price }}" step="0.01" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea name="description" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md">{{ $package->description }}</textarea>
                        </div>
                        <div class="mt-4" id="features-edit-{{ $package->id }}">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Features</label>
                            @if($package->features && count($package->features) > 0)
                                @foreach($package->features as $index => $feature)
                                    @if($feature)
                                        <div class="flex items-center mb-2">
                                            <input type="text" name="features[]" value="{{ $feature }}" class="block w-full border-gray-300 rounded-md mr-2 px-3 py-2" placeholder="Feature description">
                                            <button type="button" onclick="removeFeatureField(this)" class="bg-red-500 text-white px-3 py-2 rounded-md hover:bg-red-600 text-sm">Remove</button>
                                        </div>
                                    @endif
                                @endforeach
                            @else
                                <div class="flex items-center mb-2">
                                    <input type="text" name="features[]" class="block w-full border-gray-300 rounded-md mr-2 px-3 py-2" placeholder="Feature description">
                                    <button type="button" onclick="removeFeatureField(this)" class="bg-red-500 text-white px-3 py-2 rounded-md hover:bg-red-600 text-sm">Remove</button>
                                </div>
                            @endif
                            <button type="button" onclick="addFeatureFieldEdit({{ $package->id }})" class="mt-2 bg-green-500 text-white px-3 py-2 rounded-md hover:bg-green-600 text-sm">Add Feature</button>
                        </div>
                        <div class="flex items-center mt-4">
                            <input type="checkbox" name="is_active" id="edit_is_active_{{ $package->id }}" {{ $package->is_active ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                            <label for="edit_is_active_{{ $package->id }}" class="ml-2 block text-sm text-gray-900">Active</label>
                        </div>
                        <div class="flex justify-end space-x-3 mt-4">
                            <button type="button" onclick="cancelEditPackage({{ $package->id }})" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Update Package</button>
                        </div>
                    </form>
                </div>
            @empty
                <p class="text-gray-600">No packages defined for this product. Add your first package below.</p>
            @endforelse
        </div>

        <h3 class="text-xl font-bold text-gray-800 mb-4">Add New Package</h3>
        <form action="{{ route('admin.products.packages.store', $product) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="package_name" class="block text-sm font-medium text-gray-700">Package Name</label>
                <input type="text" name="name" id="package_name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>
            <div>
                <label for="package_description" class="block text-sm font-medium text-gray-700">Description (Optional)</label>
                <textarea name="description" id="package_description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
            </div>
            <div>
                <label for="package_price" class="block text-sm font-medium text-gray-700">Price (Optional)</label>
                <input type="number" name="price" id="package_price" step="0.01" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>
            <div id="features-list">
                <label class="block text-sm font-medium text-gray-700 mb-2">Features</label>
                <div class="flex items-center mb-2">
                    <input type="text" name="features[]" class="block w-full border-gray-300 rounded-md shadow-sm mr-2" placeholder="Feature description">
                    <button type="button" onclick="addFeatureField()" class="bg-green-500 text-white px-3 py-1 rounded-md hover:bg-green-600">Add Feature</button>
                </div>
            </div>
            <div class="flex items-center">
                <input type="checkbox" name="is_active" id="package_is_active" checked class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                <label for="package_is_active" class="ml-2 block text-sm text-gray-900">Active</label>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">Add Package</button>
            </div>
        </form>
    </div>
</div>
@endsection

