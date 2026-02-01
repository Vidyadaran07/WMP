@extends('layouts.admin')

@section('title', $emailTemplate->name . ' - WMP Creative Agency')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-900">{{ $emailTemplate->name }}</h1>
    <div class="flex gap-4">
        <a href="{{ route('admin.email-templates.edit', $emailTemplate) }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            Edit Template
        </a>
        <a href="{{ route('admin.email-templates.index') }}" 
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
                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                    {{ ucfirst($emailTemplate->type) }}
                </span>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                <div class="px-4 py-2 bg-gray-50 rounded-lg border border-gray-200">
                    {{ $emailTemplate->subject }}
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email Body</label>
                <div class="px-4 py-2 bg-gray-50 rounded-lg border border-gray-200 max-h-96 overflow-auto">
                    {!! nl2br(e($emailTemplate->body)) !!}
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Template Information</h2>
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Template Name</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $emailTemplate->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Type</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ ucfirst($emailTemplate->type) }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                    <dd class="mt-1">
                        @if($emailTemplate->is_active)
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                        @else
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Inactive</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Created</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $emailTemplate->created_at->format('M d, Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $emailTemplate->updated_at->format('M d, Y H:i') }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Actions</h2>
            <div class="space-y-3">
                <a href="{{ route('admin.email-templates.edit', $emailTemplate) }}" 
                   class="block w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-center">
                    Edit Template
                </a>
                <form action="{{ route('admin.email-templates.toggle-status', $emailTemplate) }}" method="POST">
                    @csrf
                    <button type="submit" 
                            class="w-full bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition">
                        {{ $emailTemplate->is_active ? 'Deactivate' : 'Activate' }}
                    </button>
                </form>
                <form action="{{ route('admin.email-templates.destroy', $emailTemplate) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this template?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                        Delete Template
                    </button>
                </form>
            </div>
        </div>

        @if($emailTemplate->variables)
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Available Variables</h2>
            <div class="space-y-2">
                @foreach($emailTemplate->variables as $variable)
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

