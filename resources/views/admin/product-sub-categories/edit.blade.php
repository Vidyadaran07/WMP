@extends('layouts.admin')

@section('title', 'Edit Subcategory - WMP Creative Agency')
@section('page-title', 'Edit Subcategory')

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="mb-6">
        <a href="{{ route('admin.product-sub-categories.index') }}" class="text-blue-600 hover:text-blue-700 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Subcategories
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

    <form action="{{ route('admin.product-sub-categories.update', $productSubCategory) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <!-- Category -->
            <div>
                <label for="product_category_id" class="block text-sm font-semibold text-gray-900 mb-2">Category *</label>
                <select id="product_category_id" name="product_category_id" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select Category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('product_category_id', $productSubCategory->product_category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Parent Subcategory (optional) -->
            <div>
                <label for="parent_id" class="block text-sm font-semibold text-gray-900 mb-2">Parent Subcategory (Optional)</label>
                <select id="parent_id" name="parent_id" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">None</option>
                    @foreach($parents as $parent)
                        <option value="{{ $parent->id }}" {{ old('parent_id', $productSubCategory->parent_id) == $parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
                    @endforeach
                </select>
                <p class="mt-2 text-sm text-gray-500">Choose a parent to create sub-sub category.</p>
            </div>

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">Subcategory Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $productSubCategory->name) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-900 mb-2">Description</label>
                <textarea id="description" name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description', $productSubCategory->description) }}</textarea>
            </div>

            <!-- Current Icon -->
            @if($productSubCategory->icon)
            <div>
                <label class="block text-sm font-semibold text-gray-900 mb-2">Current Icon</label>
                <img src="{{ Storage::url($productSubCategory->icon) }}" alt="{{ $productSubCategory->name }}" class="w-20 h-20 rounded-lg object-cover border border-gray-200">
            </div>
            @endif

            <!-- Icon Upload -->
            <div>
                <label for="icon" class="block text-sm font-semibold text-gray-900 mb-2">Change Icon</label>
                <input type="file" id="icon" name="icon" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-2 text-sm text-gray-500">Upload a new icon (max 2MB, jpeg, png, jpg, gif, svg)</p>
            </div>

            <!-- Current Image -->
            @if($productSubCategory->image)
            <div>
                <label class="block text-sm font-semibold text-gray-900 mb-2">Current Image</label>
                <img src="{{ Storage::url($productSubCategory->image) }}" alt="{{ $productSubCategory->name }}" class="w-48 h-48 rounded-lg object-cover border border-gray-200">
            </div>
            @endif

            <!-- Image Upload -->
            <div>
                <label for="image" class="block text-sm font-semibold text-gray-900 mb-2">Change Image</label>
                <input type="file" id="image" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-2 text-sm text-gray-500">Upload a new image (max 5MB, jpeg, png, jpg)</p>
            </div>

            <!-- Sort Order -->
            <div>
                <label for="sort_order" class="block text-sm font-semibold text-gray-900 mb-2">Sort Order</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $productSubCategory->sort_order) }}" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Meta Title -->
            <div>
                <label for="meta_title" class="block text-sm font-semibold text-gray-900 mb-2">Meta Title (SEO)</label>
                <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $productSubCategory->meta_title) }}" maxlength="60" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-2 text-sm text-gray-500">Maximum 60 characters for SEO purposes</p>
            </div>

            <!-- Meta Description -->
            <div>
                <label for="meta_description" class="block text-sm font-semibold text-gray-900 mb-2">Meta Description (SEO)</label>
                <textarea id="meta_description" name="meta_description" rows="2" maxlength="160" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('meta_description', $productSubCategory->meta_description) }}</textarea>
                <p class="mt-2 text-sm text-gray-500">Maximum 160 characters for SEO purposes</p>
            </div>

            <!-- Is Active -->
            <div class="flex items-center">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $productSubCategory->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                <label for="is_active" class="ml-2 block text-sm text-gray-900">Active</label>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end space-x-4 pt-4 border-t">
                <a href="{{ route('admin.product-sub-categories.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                    Update Subcategory
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
