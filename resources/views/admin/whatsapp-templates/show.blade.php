@extends('layouts.admin')

@section('title', $whatsAppTemplate->name . ' - WMP Creative Agency')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-900">{{ $whatsAppTemplate->name }}</h1>
    <div class="flex gap-4">
        <a href="{{ route('admin.whatsapp-templates.edit', $whatsAppTemplate) }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            Edit Template
        </a>
        <a href="{{ route('admin.whatsapp-templates.index') }}" 
           class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
            Back to Templates
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Template Details -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900">Template Preview</h2>
                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                    {{ ucfirst($whatsAppTemplate->type) }}
                </span>
            </div>
            
            @if($whatsAppTemplate->template_name)
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">WhatsApp Business Template Name</label>
                <div class="px-4 py-2 bg-gray-50 rounded-lg border border-gray-200">
                    <code>{{ $whatsAppTemplate->template_name }}</code>
                </div>
            </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                <div class="px-4 py-2 bg-green-50 rounded-lg border border-green-200 whitespace-pre-wrap">
                    {{ $whatsAppTemplate->message }}
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Template Information</h2>
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Template Name</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $whatsAppTemplate->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Type</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ ucfirst($whatsAppTemplate->type) }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1">
                        @if($whatsAppTemplate->is_active)
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                        @else
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Inactive</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Created</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $whatsAppTemplate->created_at->format('M d, Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $whatsAppTemplate->updated_at->format('M d, Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Message Length</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ strlen($whatsAppTemplate->message) }} / 4096 characters</dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Actions</h2>
            <div class="space-y-3">
                <a href="{{ route('admin.whatsapp-templates.edit', $whatsAppTemplate) }}" 
                   class="block w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-center">
                    Edit Template
                </a>
                <form action="{{ route('admin.whatsapp-templates.toggle-status', $whatsAppTemplate) }}" method="POST">
                    @csrf
                    <button type="submit" 
                            class="w-full bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition">
                        {{ $whatsAppTemplate->is_active ? 'Deactivate' : 'Activate' }}
                    </button>
                </form>
                <form action="{{ route('admin.whatsapp-templates.destroy', $whatsAppTemplate) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this template?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                        Delete Template
                    </button>
                </form>
            </div>
        </div>

        @if($whatsAppTemplate->variables)
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Available Variables</h2>
            <div class="space-y-2">
                @foreach($whatsAppTemplate->variables as $variable)
                <code class="block bg-gray-50 px-3 py-2 rounded border border-gray-200 text-sm">
                    {{ '{{' . $variable . '}}' }}
                </code>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

