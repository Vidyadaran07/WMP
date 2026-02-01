@extends('layouts.admin')

@section('title', 'Edit Service - WMP Creative Agency')
@section('page-title', 'Edit Service')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="mb-6">
        <a href="{{ route('admin.services.index') }}" class="text-blue-600 hover:text-blue-700 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Services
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

    <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <!-- Service Name -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">Service Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $service->name) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Slug -->
            <div>
                <label for="slug" class="block text-sm font-semibold text-gray-900 mb-2">URL Slug</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $service->slug) }}" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-2 text-sm text-gray-500">Auto-generated from name if left blank. Use lowercase letters, numbers, and hyphens only (e.g., "my-service-name")</p>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-900 mb-2">Description</label>
                <textarea id="description" name="description" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description', $service->description) }}</textarea>
            </div>

            <!-- Category -->
            <div>
                <label for="service_category_id" class="block text-sm font-semibold text-gray-900 mb-2">Category</label>
                <select id="service_category_id" name="service_category_id" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select a Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('service_category_id', $service->service_category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                <p class="mt-2 text-sm text-gray-500">
                    <a href="{{ route('admin.service-categories.create') }}" target="_blank" class="text-blue-600 hover:underline">Create a new category</a>
                </p>
            </div>

            <!-- Subcategory -->
            @if(isset($subcategories) && $subcategories->count() > 0)
            <div>
                <label for="service_sub_category_id" class="block text-sm font-semibold text-gray-900 mb-2">Subcategory</label>
                <select id="service_sub_category_id" name="service_sub_category_id" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500" disabled>
                    <option value="">Select a Subcategory</option>
                </select>
                <p class="mt-2 text-sm text-gray-500">
                    <a href="{{ route('admin.service-sub-categories.create') }}" target="_blank" class="text-blue-600 hover:underline">Create a new subcategory</a>
                </p>
            </div>
            @endif

            <!-- Tags -->
            <div>
                <label for="tags" class="block text-sm font-semibold text-gray-900 mb-2">Tags</label>
                <div class="border border-gray-300 rounded-md p-3 max-h-48 overflow-y-auto">
                    @forelse($tags as $tag)
                        <div class="flex items-center mb-2">
                            <input type="checkbox" id="tag_{{ $tag->id }}" name="tags[]" value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', $service->tags->pluck('id')->toArray())) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                            <label for="tag_{{ $tag->id }}" class="ml-2 block text-sm text-gray-900">
                                <span class="inline-block w-3 h-3 rounded-full mr-2" style="background-color: {{ $tag->color }};"></span>
                                {{ $tag->name }}
                            </label>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">No tags available. <a href="{{ route('admin.service-tags.create') }}" target="_blank" class="text-blue-600 hover:underline">Create one</a></p>
                    @endforelse
                </div>
                <p class="mt-2 text-sm text-gray-500">
                    <a href="{{ route('admin.service-tags.create') }}" target="_blank" class="text-blue-600 hover:underline">Create a new tag</a>
                </p>
            </div>

            <!-- Current Icon -->
            @if($service->icon)
            <div>
                <label class="block text-sm font-semibold text-gray-900 mb-2">Current Icon</label>
                <img src="{{ Storage::url($service->icon) }}" alt="{{ $service->name }}" class="w-20 h-20 rounded-lg object-cover border border-gray-200">
            </div>
            @endif

            <!-- Icon Upload -->
            <div>
                <label for="icon" class="block text-sm font-semibold text-gray-900 mb-2">Change Icon</label>
                <input type="file" id="icon" name="icon" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-2 text-sm text-gray-500">Accepted formats: jpg, png, svg. Max size: 2MB. Recommended size: 64×64 px</p>
            </div>

            <!-- Current Service Image -->
            @if($service->service_image)
            <div>
                <label class="block text-sm font-semibold text-gray-900 mb-2">Current Service Image</label>
                <img src="{{ Storage::url($service->service_image) }}" alt="{{ $service->name }}" class="w-48 h-48 rounded-lg object-cover border border-gray-200">
            </div>
            @endif

            <!-- Service Image Upload -->
            <div>
                <label for="service_image" class="block text-sm font-semibold text-gray-900 mb-2">Change Service Image</label>
                <input type="file" id="service_image" name="service_image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-2 text-sm text-gray-500">Upload a new featured image (max 5MB, jpeg, png, jpg). Recommended size: 1200×600 px</p>
            </div>

            <!-- Meta Title -->
            <div>
                <label for="meta_title" class="block text-sm font-semibold text-gray-900 mb-2">Meta Title (SEO)</label>
                <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $service->meta_title) }}" maxlength="60" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-2 text-sm text-gray-500">Maximum 60 characters for SEO purposes</p>
            </div>

            <!-- Meta Description -->
            <div>
                <label for="meta_description" class="block text-sm font-semibold text-gray-900 mb-2">Meta Description (SEO)</label>
                <textarea id="meta_description" name="meta_description" rows="2" maxlength="160" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('meta_description', $service->meta_description) }}</textarea>
                <p class="mt-2 text-sm text-gray-500">Maximum 160 characters for SEO purposes</p>
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-semibold text-gray-900 mb-2">Status *</label>
                <select id="status" name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="active" {{ old('status', $service->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $service->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end space-x-4 pt-4 border-t">
                <a href="{{ route('admin.services.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                    Update Service
                </button>
            </div>
        </div>
    </form>

    <!-- Packages Section -->
    <div class="mt-8 pt-8 border-t">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-900">Service Packages</h3>
            <button onclick="openPackageModal()" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Package
            </button>
        </div>

        @if($service->packages->isEmpty())
            <div class="text-center py-8 text-gray-500">
                <p>No packages created yet. Click "Add Package" to get started.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Package Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Features</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($service->packages as $package)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $package->name }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-600">{{ Str::limit($package->description, 40) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-gray-900">₹{{ number_format($package->price, 2) }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($package->features && count($package->features) > 0)
                                    <div class="text-sm text-gray-600">{{ count($package->features) }} feature(s)</div>
                                @else
                                    <div class="text-sm text-gray-400">No features</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($package->is_active)
                                    <span class="px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">Active</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold text-gray-800 bg-gray-100 rounded-full">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <button onclick="editPackage({{ $package->id }})" class="text-blue-600 hover:text-blue-900 mr-4">Edit</button>
                                <form action="{{ route('admin.services.packages.destroy', ['service' => $service, 'package' => $package]) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this package?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<!-- Package Modal -->
<div id="packageModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" onclick="closePackageModal()">
    <div class="bg-white rounded-lg max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
        <div class="p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4" id="modalTitle">Add Package</h3>
            <form id="packageForm" method="POST" onsubmit="return submitPackage(event)">
                @csrf
                <div id="methodField"></div>
                
                <div class="space-y-4">
                    <div>
                        <label for="package_name" class="block text-sm font-semibold text-gray-900 mb-2">Package Name *</label>
                        <input type="text" id="package_name" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="package_description" class="block text-sm font-semibold text-gray-900 mb-2">Description</label>
                        <textarea id="package_description" name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>

                    <div>
                        <label for="package_price" class="block text-sm font-semibold text-gray-900 mb-2">Price *</label>
                        <input type="number" id="package_price" name="price" step="0.01" min="0" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="package_features" class="block text-sm font-semibold text-gray-900 mb-2">Features (one per line)</label>
                        <textarea id="package_features" name="features_text" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500" placeholder="Feature 1&#10;Feature 2&#10;Feature 3"></textarea>
                        <input type="hidden" name="features" id="features_json">
                    </div>

                    <div>
                        <label for="package_duration" class="block text-sm font-semibold text-gray-900 mb-2">Duration (days)</label>
                        <input type="number" id="package_duration" name="duration_days" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="package_active" class="flex items-center">
                            <input type="checkbox" id="package_active" name="is_active" value="1" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">Active</span>
                        </label>
                    </div>

                    <div class="flex items-center justify-end space-x-4 pt-4 border-t">
                        <button type="button" onclick="closePackageModal()" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                            Save Package
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Preload subcategories grouped by category
    const allSubcategories = @json($subcategories->map(function($s){ return ['id'=>$s->id,'name'=>$s->name,'service_category_id'=>$s->service_category_id]; }));

    function populateSubcategories(categoryId, preselect) {
        const subSelect = document.getElementById('service_sub_category_id');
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
        const filtered = allSubcategories.filter(s => String(s.service_category_id) === String(categoryId));
        filtered.forEach(s => {
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.textContent = s.name;
            if (preselect && String(preselect) === String(s.id)) opt.selected = true;
            subSelect.appendChild(opt);
        });
        subSelect.disabled = filtered.length === 0;
    }

    const categorySelect = document.getElementById('service_category_id');
    categorySelect?.addEventListener('change', function() {
        populateSubcategories(this.value, null);
    });

    // On load: if category selected previously, repopulate and preselect old subcategory
    document.addEventListener('DOMContentLoaded', function() {
        const selectedCategory = categorySelect?.value || '{{ old('service_category_id', $service->service_category_id) }}';
        const oldSub = '{{ old('service_sub_category_id', $service->service_sub_category_id) }}';
        if (selectedCategory) {
            populateSubcategories(selectedCategory, oldSub);
        }
    });

let currentPackageId = null;

function openPackageModal(packageId = null) {
    currentPackageId = packageId;
    const modal = document.getElementById('packageModal');
    const form = document.getElementById('packageForm');
    const modalTitle = document.getElementById('modalTitle');
    const methodField = document.getElementById('methodField');
    
    // Clear form
    form.reset();
    document.getElementById('package_active').checked = true;
    
    if (packageId) {
        // Edit mode
        modalTitle.textContent = 'Edit Package';
        methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';
        form.action = `/admin/services/{{ $service->id }}/packages/${packageId}`;
        
        // Load package data (you would fetch from server in production)
        // For now, using inline data
        const package = @json($service->packages);
        const pkg = package.find(p => p.id === packageId);
        if (pkg) {
            document.getElementById('package_name').value = pkg.name || '';
            document.getElementById('package_description').value = pkg.description || '';
            document.getElementById('package_price').value = pkg.price || '';
            document.getElementById('package_duration').value = pkg.duration_days || '';
            document.getElementById('package_active').checked = pkg.is_active;
            
            if (pkg.features && pkg.features.length > 0) {
                document.getElementById('package_features').value = pkg.features.join('\n');
            }
        }
    } else {
        // Add mode
        modalTitle.textContent = 'Add Package';
        methodField.innerHTML = '';
        form.action = `/admin/services/{{ $service->id }}/packages`;
    }
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closePackageModal() {
    const modal = document.getElementById('packageModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    currentPackageId = null;
}

function editPackage(packageId) {
    openPackageModal(packageId);
}

function submitPackage(event) {
    event.preventDefault();
    const form = event.target;
    const featuresText = document.getElementById('package_features').value;
    
    // Convert features text to JSON array
    const featuresArray = featuresText.split('\n')
        .map(line => line.trim())
        .filter(line => line.length > 0);
    
    document.getElementById('features_json').value = JSON.stringify(featuresArray);
    
    // Create hidden fields for form submission
    const featuresInputs = document.querySelectorAll('[name="features[]"]');
    featuresInputs.forEach(input => input.remove());
    
    featuresArray.forEach((feature, index) => {
        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'features[]';
        hiddenInput.value = feature;
        form.appendChild(hiddenInput);
    });
    
    // Submit form
    form.submit();
}
</script>
@endsection

