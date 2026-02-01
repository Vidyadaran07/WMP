@extends('layouts.admin')

@section('title', 'Ticket Details - WMP Creative Agency')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('admin.support-tickets.index') }}" class="text-blue-600 hover:text-blue-700 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Tickets
        </a>
        <div class="flex space-x-2">
            <form action="{{ route('admin.support-tickets.update-status', $supportTicket) }}" method="POST" class="inline">
                @csrf
                <select name="status" onchange="this.form.submit()" class="px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500">
                    <option value="open" {{ $supportTicket->status === 'open' ? 'selected' : '' }}>Open</option>
                    <option value="in_progress" {{ $supportTicket->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="resolved" {{ $supportTicket->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                    <option value="closed" {{ $supportTicket->status === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </form>
            <a href="{{ route('admin.support-tickets.edit', $supportTicket) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                Edit Ticket
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-md">
            <p class="text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Ticket Information -->
        <div class="bg-gray-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Ticket Information</h3>
            <dl class="space-y-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Ticket Number</dt>
                    <dd class="mt-1 text-sm font-semibold text-gray-900">#{{ $supportTicket->ticket_number }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Subject</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $supportTicket->subject }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Client</dt>
                    <dd class="mt-1">
                        @if($supportTicket->user)
                            <div class="text-sm text-gray-900">{{ $supportTicket->user->name }}</div>
                            <div class="text-sm text-gray-500">{{ $supportTicket->user->email }}</div>
                        @else
                            <div class="text-sm text-red-600">Client not found</div>
                        @endif
                    </dd>
                </div>
                @if($supportTicket->assignedStaff)
                <div>
                    <dt class="text-sm font-medium text-gray-500">Assigned To</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $supportTicket->assignedStaff->name }}</dd>
                </div>
                @endif
            </dl>
        </div>

        <!-- Status & Priority -->
        <div class="bg-gray-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Status & Priority</h3>
            <dl class="space-y-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500 mb-2">Status</dt>
                    <dd class="mt-1">
                        @php
                            $statusColors = [
                                'open' => 'bg-blue-100 text-blue-800',
                                'in_progress' => 'bg-yellow-100 text-yellow-800',
                                'resolved' => 'bg-green-100 text-green-800',
                                'closed' => 'bg-gray-100 text-gray-800',
                            ];
                        @endphp
                        <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $statusColors[$supportTicket->status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst(str_replace('_', ' ', $supportTicket->status)) }}
                        </span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500 mb-2">Priority</dt>
                    <dd class="mt-1">
                        @php
                            $priorityColors = [
                                'low' => 'bg-gray-100 text-gray-800',
                                'medium' => 'bg-blue-100 text-blue-800',
                                'high' => 'bg-orange-100 text-orange-800',
                                'urgent' => 'bg-red-100 text-red-800',
                            ];
                        @endphp
                        <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $priorityColors[$supportTicket->priority] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($supportTicket->priority) }}
                        </span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Created On</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $supportTicket->created_at->format('F d, Y \a\t g:i A') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $supportTicket->updated_at->format('F d, Y \a\t g:i A') }}</dd>
                </div>
            </dl>

            <!-- Quick Assign -->
            @if(!$supportTicket->assignedStaff || auth()->user()->isAdmin())
            <div class="mt-6 pt-6 border-t border-gray-200">
                <h4 class="text-sm font-semibold text-gray-900 mb-3">Assign Ticket</h4>
                <form action="{{ route('admin.support-tickets.assign', $supportTicket) }}" method="POST" class="flex space-x-2">
                    @csrf
                    <select name="assigned_staff_id" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Unassigned</option>
                        @foreach($staffMembers as $staff)
                            <option value="{{ $staff->id }}" {{ $supportTicket->assigned_staff_id == $staff->id ? 'selected' : '' }}>
                                {{ $staff->name }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                        Assign
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>

    <!-- Description -->
    <div class="bg-gray-50 rounded-lg p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Initial Description</h3>
        <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $supportTicket->description }}</p>
    </div>

    <!-- Conversations -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Conversations</h3>
        
        @if(!$supportTicket->conversations || $supportTicket->conversations->isEmpty())
            <div class="bg-gray-50 rounded-lg p-6 text-center">
                <p class="text-gray-500">No conversations yet.</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach($supportTicket->conversations ?? [] as $conversation)
                    <div class="bg-gray-50 rounded-lg p-4 {{ $conversation->is_internal ? 'border-l-4 border-orange-500' : '' }}">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <div class="flex items-center space-x-2">
                                    <span class="font-semibold text-gray-900">
                                        {{ $conversation->user ? $conversation->user->name : 'System' }}
                                    </span>
                                    @if($conversation->is_internal)
                                        <span class="px-2 py-1 text-xs font-semibold bg-orange-100 text-orange-800 rounded-full">Internal Note</span>
                                    @endif
                                </div>
                                <span class="text-xs text-gray-500">{{ $conversation->created_at->format('M d, Y g:i A') }}</span>
                            </div>
                            @if($conversation->type === 'staff')
                                <span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full">Staff</span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-700 whitespace-pre-wrap mb-3">{{ $conversation->message }}</p>
                        
                        @if($conversation->attachments->count() > 0)
                            <div class="mt-3 pt-3 border-t border-gray-200">
                                <p class="text-xs font-semibold text-gray-500 mb-2">Attachments:</p>
                                <div class="space-y-2">
                                    @foreach($conversation->attachments as $attachment)
                                        <a href="{{ asset('storage/' . $attachment->file_path) }}" target="_blank" class="flex items-center space-x-2 text-sm text-blue-600 hover:text-blue-800">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
                                            </svg>
                                            <span>{{ $attachment->file_name }}</span>
                                            <span class="text-gray-500">({{ $attachment->formatted_file_size }})</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Add Response Form -->
    <div class="bg-gray-50 rounded-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Add Response</h3>
        <form action="{{ route('admin.support-tickets.add-conversation', $supportTicket) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                <textarea name="message" id="message" rows="5" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('message') }}</textarea>
            </div>
            
            @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" name="is_internal" value="1" {{ old('is_internal') ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700">Internal note (visible only to staff/admin)</span>
                </label>
            </div>
            @endif

            <div class="mb-4">
                <label for="attachments" class="block text-sm font-medium text-gray-700 mb-2">Attachments (Optional)</label>
                <input type="file" name="attachments[]" id="attachments" multiple accept="image/*,.pdf,.doc,.docx,.txt" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-1 text-xs text-gray-500">Maximum file size: 10MB per file</p>
            </div>

            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                Send Response
            </button>
        </form>
    </div>
</div>
@endsection