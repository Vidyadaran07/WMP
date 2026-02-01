@extends('layouts.admin')

@section('title', 'Create Email Template - WMP Creative Agency')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Create Email Template</h1>
    <a href="{{ route('admin.email-templates.index') }}" 
       class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
        Back to Templates
    </a>
</div>

<div class="bg-white rounded-lg shadow-md p-6">
    <form method="POST" action="{{ route('admin.email-templates.store') }}">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Template Name *</label>
                <input type="text" 
                       name="name" 
                       value="{{ old('name') }}"
                       required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Template Type *</label>
                <select name="type" 
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('type') border-red-500 @enderror">
                    <option value="">Select Type</option>
                    <option value="quotation" {{ old('type') == 'quotation' ? 'selected' : '' }}>Quotation</option>
                    <option value="bill" {{ old('type') == 'bill' ? 'selected' : '' }}>Bill</option>
                    <option value="payment" {{ old('type') == 'payment' ? 'selected' : '' }}>Payment</option>
                    <option value="support" {{ old('type') == 'support' ? 'selected' : '' }}>Support</option>
                    <option value="campaign" {{ old('type') == 'campaign' ? 'selected' : '' }}>Campaign</option>
                    <option value="custom" {{ old('type') == 'custom' ? 'selected' : '' }}>Custom</option>
                </select>
                @error('type')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Subject *</label>
            <input type="text" 
                   name="subject" 
                   value="{{ old('subject') }}"
                   required
                   placeholder="e.g., New Quotation from @{{company_name}}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('subject') border-red-500 @enderror">
            @error('subject')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
            <p class="mt-1 text-xs text-gray-500">Use @{{variable_name}} for dynamic content</p>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Email Body *</label>
            <textarea name="body" 
                      rows="15"
                      required
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 font-mono text-sm @error('body') border-red-500 @enderror">{{ old('body') }}</textarea>
            @error('body')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
            <p class="mt-1 text-xs text-gray-500">HTML supported. Use @{{variable_name}} for dynamic content</p>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Available Variables (comma-separated)</label>
            <input type="text" 
                   name="variables" 
                   value="{{ old('variables') }}"
                   placeholder="e.g., name, email, amount, date"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <p class="mt-1 text-xs text-gray-500">List variable names that can be used in this template</p>
        </div>

        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" 
                       name="is_active" 
                       value="1"
                       {{ old('is_active', true) ? 'checked' : '' }}
                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                <span class="ml-2 text-sm text-gray-700">Template is active</span>
            </label>
        </div>

        <div class="flex gap-4">
            <button type="submit" 
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                Create Template
            </button>
            <a href="{{ route('admin.email-templates.index') }}" 
               class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition">
                Cancel
            </a>
        </div>
    </form>
</div>

<div class="mt-6 bg-blue-50 rounded-lg p-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-2">Common Variables</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-sm">
        <code class="bg-white px-2 py-1 rounded">@{{user_name}}</code>
        <code class="bg-white px-2 py-1 rounded">@{{user_email}}</code>
        <code class="bg-white px-2 py-1 rounded">@{{company_name}}</code>
        <code class="bg-white px-2 py-1 rounded">@{{amount}}</code>
        <code class="bg-white px-2 py-1 rounded">@{{date}}</code>
        <code class="bg-white px-2 py-1 rounded">@{{quotation_number}}</code>
        <code class="bg-white px-2 py-1 rounded">@{{bill_number}}</code>
        <code class="bg-white px-2 py-1 rounded">@{{project_name}}</code>
    </div>
</div>
@endsection

