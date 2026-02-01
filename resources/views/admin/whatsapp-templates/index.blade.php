@extends('layouts.admin')

@section('title', 'WhatsApp Templates - WMP Creative Agency')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-900">WhatsApp Templates</h1>
    <a href="{{ route('admin.whatsapp-templates.create') }}" 
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
        Create Template
    </a>
</div>

<!-- Filters -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <form method="GET" action="{{ route('admin.whatsapp-templates.index') }}" class="flex gap-4">
        <input type="text" 
               name="search" 
               value="{{ request('search') }}" 
               placeholder="Search templates..." 
               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
        
        <select name="type" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <option value="">All Types</option>
            <option value="quotation" {{ request('type') == 'quotation' ? 'selected' : '' }}>Quotation</option>
            <option value="bill" {{ request('type') == 'bill' ? 'selected' : '' }}>Bill</option>
            <option value="payment" {{ request('type') == 'payment' ? 'selected' : '' }}>Payment</option>
            <option value="lead" {{ request('type') == 'lead' ? 'selected' : '' }}>Lead</option>
            <option value="campaign" {{ request('type') == 'campaign' ? 'selected' : '' }}>Campaign</option>
            <option value="custom" {{ request('type') == 'custom' ? 'selected' : '' }}>Custom</option>
        </select>
        
        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            Filter
        </button>
        
        @if(request('search') || request('type'))
        <a href="{{ route('admin.whatsapp-templates.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
            Clear
        </a>
        @endif
    </form>
</div>

<!-- Templates List -->
@if($templates->count() > 0)
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Template Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message Preview</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($templates as $template)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">{{ $template->name }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                        {{ ucfirst($template->type) }}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ $template->template_name ?? '—' }}</div>
                </td>
                <td class="px-6 py-4">
                    <div class="text-sm text-gray-900">{{ Str::limit($template->message, 60) }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($template->is_active)
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                    @else
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Inactive</span>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.whatsapp-templates.show', $template) }}" 
                           class="text-blue-600 hover:text-blue-900">View</a>
                        <a href="{{ route('admin.whatsapp-templates.edit', $template) }}" 
                           class="text-indigo-600 hover:text-indigo-900">Edit</a>
                        <form action="{{ route('admin.whatsapp-templates.toggle-status', $template) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-yellow-600 hover:text-yellow-900">
                                {{ $template->is_active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.whatsapp-templates.destroy', $template) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $templates->links() }}
</div>
@else
<div class="bg-white rounded-lg shadow-md p-12 text-center">
    <svg class="mx-auto h-16 w-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
    </svg>
    <h3 class="text-lg font-medium text-gray-900 mb-2">No WhatsApp templates found</h3>
    <p class="text-gray-500 mb-4">Create your first WhatsApp template to get started.</p>
    <a href="{{ route('admin.whatsapp-templates.create') }}" class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
        Create Template
    </a>
</div>
@endif
@endsection

