@extends('layouts.admin')

@section('title', 'Edit WhatsApp Template - WMP Creative Agency')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Edit WhatsApp Template</h1>
    <div class="flex gap-4">
        <a href="{{ route('admin.whatsapp-templates.show', $whatsAppTemplate) }}" 
           class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
            View Template
        </a>
        <a href="{{ route('admin.whatsapp-templates.index') }}" 
           class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
            Back to Templates
        </a>
    </div>
</div>

<div class="bg-white rounded-lg shadow-md p-6">
    <form method="POST" action="{{ route('admin.whatsapp-templates.update', $whatsAppTemplate) }}">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Template Name *</label>
                <input type="text" 
                       name="name" 
                       value="{{ old('name', $whatsAppTemplate->name) }}"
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
                    <option value="quotation" {{ old('type', $whatsAppTemplate->type) == 'quotation' ? 'selected' : '' }}>Quotation</option>
                    <option value="bill" {{ old('type', $whatsAppTemplate->type) == 'bill' ? 'selected' : '' }}>Bill</option>
                    <option value="payment" {{ old('type', $whatsAppTemplate->type) == 'payment' ? 'selected' : '' }}>Payment</option>
                    <option value="lead" {{ old('type', $whatsAppTemplate->type) == 'lead' ? 'selected' : '' }}>Lead</option>
                    <option value="campaign" {{ old('type', $whatsAppTemplate->type) == 'campaign' ? 'selected' : '' }}>Campaign</option>
                    <option value="custom" {{ old('type', $whatsAppTemplate->type) == 'custom' ? 'selected' : '' }}>Custom</option>
                </select>
                @error('type')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">WhatsApp Business Template Name</label>
            <input type="text" 
                   name="template_name" 
                   value="{{ old('template_name', $whatsAppTemplate->template_name) }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('template_name') border-red-500 @enderror">
            @error('template_name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Message *</label>
            <textarea name="message" 
                      rows="10"
                      required
                      maxlength="4096"
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('message') border-red-500 @enderror">{{ old('message', $whatsAppTemplate->message) }}</textarea>
            @error('message')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Available Variables (comma-separated)</label>
            <input type="text" 
                   name="variables" 
                   value="{{ old('variables', is_array($whatsAppTemplate->variables) ? implode(',', $whatsAppTemplate->variables) : '') }}"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" 
                       name="is_active" 
                       value="1"
                       {{ old('is_active', $whatsAppTemplate->is_active) ? 'checked' : '' }}
                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                <span class="ml-2 text-sm text-gray-700">Template is active</span>
            </label>
        </div>

        <div class="flex gap-4">
            <button type="submit" 
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                Update Template
            </button>
            <a href="{{ route('admin.whatsapp-templates.index') }}" 
               class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection

