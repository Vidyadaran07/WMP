@extends('layouts.admin')

@section('title', 'Edit Lead - WMP Creative Agency')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="mb-6">
        <a href="{{ route('admin.leads.show', $lead) }}" class="text-blue-600 hover:text-blue-700 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Lead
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

    <form action="{{ route('admin.leads.update', $lead) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $lead->name) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-900 mb-2">Email *</label>
                <input type="email" id="email" name="email" value="{{ old('email', $lead->email) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Phone -->
            <div>
                <label for="phone" class="block text-sm font-semibold text-gray-900 mb-2">Phone</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $lead->phone) }}" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Company -->
            <div>
                <label for="company" class="block text-sm font-semibold text-gray-900 mb-2">Company</label>
                <input type="text" id="company" name="company" value="{{ old('company', $lead->company) }}" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Service -->
            <div>
                <label for="service_id" class="block text-sm font-semibold text-gray-900 mb-2">Service Interested In</label>
                <select id="service_id" name="service_id" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select a Service</option>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}" {{ old('service_id', $lead->service_id) == $service->id ? 'selected' : '' }}>{{ $service->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Message -->
            <div>
                <label for="message" class="block text-sm font-semibold text-gray-900 mb-2">Message</label>
                <textarea id="message" name="message" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('message', $lead->message) }}</textarea>
            </div>

            <!-- Source -->
            <div>
                <label for="source" class="block text-sm font-semibold text-gray-900 mb-2">Source *</label>
                <select id="source" name="source" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="contact_form" {{ old('source', $lead->source) === 'contact_form' ? 'selected' : '' }}>Contact Form</option>
                    <option value="manual" {{ old('source', $lead->source) === 'manual' ? 'selected' : '' }}>Manual Entry</option>
                    <option value="phone" {{ old('source', $lead->source) === 'phone' ? 'selected' : '' }}>Phone</option>
                    <option value="email" {{ old('source', $lead->source) === 'email' ? 'selected' : '' }}>Email</option>
                    <option value="whatsapp" {{ old('source', $lead->source) === 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                    <option value="referral" {{ old('source', $lead->source) === 'referral' ? 'selected' : '' }}>Referral</option>
                    <option value="other" {{ old('source', $lead->source) === 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-semibold text-gray-900 mb-2">Status *</label>
                <select id="status" name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="new" {{ old('status', $lead->status) === 'new' ? 'selected' : '' }}>New</option>
                    <option value="contacted" {{ old('status', $lead->status) === 'contacted' ? 'selected' : '' }}>Contacted</option>
                    <option value="qualified" {{ old('status', $lead->status) === 'qualified' ? 'selected' : '' }}>Qualified</option>
                    <option value="converted" {{ old('status', $lead->status) === 'converted' ? 'selected' : '' }}>Converted</option>
                    <option value="lost" {{ old('status', $lead->status) === 'lost' ? 'selected' : '' }}>Lost</option>
                </select>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end space-x-4 pt-4 border-t">
                <a href="{{ route('admin.leads.show', $lead) }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                    Update Lead
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
