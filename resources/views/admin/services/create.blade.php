@extends('layouts.admin')

@section('title', 'Add New Service - WMP Creative Agency')
@section('page-title', 'Add New Service')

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

    <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="space-y-6">
            <!-- Service Name -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">Service Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Slug -->
            <div>
                <label for="slug" class="block text-sm font-semibold text-gray-900 mb-2">URL Slug</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug') }}" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-2 text-sm text-gray-500">Auto-generated from name if left blank. Use lowercase letters, numbers, and hyphens only (e.g., "my-service-name")</p>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-900 mb-2">Description</label>
                <textarea id="description" name="description" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
            </div>

            <!-- Category -->
            <div>
                <label for="service_category_id" class="block text-sm font-semibold text-gray-900 mb-2">Category</label>
                <select id="service_category_id" name="service_category_id" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select a Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('service_category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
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
                            <input type="checkbox" id="tag_{{ $tag->id }}" name="tags[]" value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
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

            <!-- Icon Upload -->
            <div>
                <label for="icon" class="block text-sm font-semibold text-gray-900 mb-2">Service Icon</label>
                <input type="file" id="icon" name="icon" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-2 text-sm text-gray-500">Accepted formats: jpg, png, svg. Max size: 2MB. Recommended size: 64×64 px</p>
            </div>

            <!-- Service Image -->
            <div>
                <label for="service_image" class="block text-sm font-semibold text-gray-900 mb-2">Service Image</label>
                <input type="file" id="service_image" name="service_image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-2 text-sm text-gray-500">Upload a featured image (max 5MB, jpeg, png, jpg). Recommended size: 1200×600 px</p>
            </div>

            <!-- Meta Title -->
            <div>
                <label for="meta_title" class="block text-sm font-semibold text-gray-900 mb-2">Meta Title (SEO)</label>
                <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title') }}" maxlength="60" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-2 text-sm text-gray-500">Maximum 60 characters for SEO purposes</p>
            </div>

            <!-- Meta Description -->
            <div>
                <label for="meta_description" class="block text-sm font-semibold text-gray-900 mb-2">Meta Description (SEO)</label>
                <textarea id="meta_description" name="meta_description" rows="2" maxlength="160" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('meta_description') }}</textarea>
                <p class="mt-2 text-sm text-gray-500">Maximum 160 characters for SEO purposes</p>
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-semibold text-gray-900 mb-2">Status *</label>
                <select id="status" name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end space-x-4 pt-4 border-t">
                <a href="{{ route('admin.services.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                    Create Service
                </button>
            </div>
        </div>
    </form>
</div>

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
        const selectedCategory = categorySelect?.value || '{{ old('service_category_id') }}';
        const oldSub = '{{ old('service_sub_category_id') }}';
        if (selectedCategory) {
            populateSubcategories(selectedCategory, oldSub);
        }
    });
</script>
@endsection

