@extends('layouts.admin')

@section('title', 'Create Campaign - Admin Panel')
@section('page-title', 'Create Campaign')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 lg:space-y-10">
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm">
        <div class="px-6 py-5 border-b border-gray-200 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">New Email/SMS Campaign</h1>
                <p class="mt-1 text-sm text-gray-500">Craft a targeted campaign using the sandbox data. Integrations are not active yet, so nothing will be sent.</p>
            </div>
            <a href="{{ route('admin.communications.index') }}" class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Email & SMS
            </a>
        </div>

        <form action="{{ route('admin.communications.store') }}" method="POST" class="px-6 py-6 space-y-8">
            @csrf

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Campaign Name <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="e.g. Welcome Series – Week 1">
                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="channel" class="block text-sm font-medium text-gray-700">Channel <span class="text-red-500">*</span></label>
                    <select id="channel" name="channel" class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="email" @selected(old('channel', 'email') === 'email')>Email</option>
                        <option value="sms" @selected(old('channel') === 'sms')>SMS</option>
                    </select>
                    @error('channel')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="audience" class="block text-sm font-medium text-gray-700">Audience Segment <span class="text-red-500">*</span></label>
                    <input type="text" id="audience" name="audience" value="{{ old('audience') }}" required class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="e.g. New Leads (last 30 days)">
                    @error('audience')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="schedule_type" class="block text-sm font-medium text-gray-700">Schedule <span class="text-red-500">*</span></label>
                    <select id="schedule_type" name="schedule_type" class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="immediate" @selected(old('schedule_type', 'immediate') === 'immediate')>Send immediately</option>
                        <option value="specific" @selected(old('schedule_type') === 'specific')>Send at specific date/time</option>
                        <option value="automation" @selected(old('schedule_type') === 'automation')>Attach to automation</option>
                    </select>
                    @error('schedule_type')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="md:col-span-2">
                    <label for="scheduled_at" class="block text-sm font-medium text-gray-700">Scheduled Date & Time (optional)</label>
                    <input type="datetime-local" id="scheduled_at" name="scheduled_at" value="{{ old('scheduled_at') }}" class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    @error('scheduled_at')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <label for="subject" class="block text-sm font-medium text-gray-700">Email Subject / SMS Title</label>
                    <input type="text" id="subject" name="subject" value="{{ old('subject') }}" class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Appears in inbox or internal dashboards">
                    @error('subject')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="email_preview" class="block text-sm font-medium text-gray-700">Preview Text</label>
                    <input type="text" id="email_preview" name="email_preview" value="{{ old('email_preview') }}" class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Short teaser that appears next to subject line">
                    @error('email_preview')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-blue-100 text-blue-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-blue-800">Email Content</p>
                            <p class="text-xs text-blue-600">Use the sandbox editor to preview HTML layouts. Real ESP integration pending.</p>
                        </div>
                    </div>
                    <textarea rows="6" class="block w-full rounded-md border-blue-200 bg-white text-sm text-blue-900 focus:border-blue-400 focus:ring-blue-400" placeholder="Paste or draft sample HTML/content here">{{ old('email_body') }}</textarea>
                </div>
                <div class="bg-emerald-50 border border-emerald-100 rounded-lg p-4 space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-emerald-100 text-emerald-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72A7.963 7.963 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-emerald-800">SMS Message</p>
                            <p class="text-xs text-emerald-600">Short copy for SMS delivery. Character counter is a placeholder.</p>
                        </div>
                    </div>
                    <textarea id="sms_message" name="sms_message" rows="6" class="block w-full rounded-md border-emerald-200 bg-white text-sm text-emerald-900 focus:border-emerald-400 focus:ring-emerald-400" placeholder="Write SMS text here (max 300 chars)">{{ old('sms_message') }}</textarea>
                    @error('sms_message')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="rounded-lg bg-orange-50 border border-orange-100 p-4 text-sm text-orange-700">
                <strong>Reminder:</strong> Campaign drafts are saved in memory only. Integrate with ESP/SMS providers to enable live sending. Update the controller to persist records once ready.
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.communications.index') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition">Cancel</a>
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Save Campaign Draft
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

