@extends('layouts.admin')

@section('title', 'Create Drip Campaign - WMP Creative Agency')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Create Drip Campaign</h1>
</div>

<form method="POST" action="{{ route('admin.drip-campaigns.store') }}" x-data="{ emailCount: 1 }" class="space-y-6">
    @csrf
    
    <!-- Campaign Details -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Campaign Information</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Campaign Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Trigger Type *</label>
                <select name="trigger_type" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="lead_created" {{ old('trigger_type') == 'lead_created' ? 'selected' : '' }}>Lead Created</option>
                    <option value="enquiry_created" {{ old('trigger_type') == 'enquiry_created' ? 'selected' : '' }}>Enquiry Created</option>
                    <option value="user_registered" {{ old('trigger_type') == 'user_registered' ? 'selected' : '' }}>User Registered</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Channel *</label>
                <select name="channel" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="email" {{ old('channel') == 'email' ? 'selected' : '' }}>Email</option>
                    <option value="whatsapp" {{ old('channel') == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                    <option value="both" {{ old('channel') == 'both' ? 'selected' : '' }}>Both</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Initial Delay (minutes) *</label>
                <input type="number" name="delay_minutes" value="{{ old('delay_minutes', 0) }}" min="0" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700">Active</span>
                </label>
            </div>
        </div>
    </div>

    <!-- Campaign Emails -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-900">Campaign Emails</h2>
            <button type="button" @click="emailCount++"
                    class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                Add Email
            </button>
        </div>

        <div class="space-y-6" x-data="{}">
            <template x-for="i in Array.from({length: emailCount}, (_, i) => i)" :key="i">
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Subject *</label>
                            <input type="text" :name="`emails[${i}][subject]`" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Sequence Order *</label>
                            <input type="number" :name="`emails[${i}][sequence_order]`" :value="i + 1" min="1" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Delay After Previous (minutes) *</label>
                            <input type="number" :name="`emails[${i}][delay_minutes]`" value="0" min="0" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        </div>
                        <div>
                            <label class="flex items-center mt-6">
                                <input type="checkbox" :name="`emails[${i}][is_active]`" value="1" checked
                                       class="rounded border-gray-300 text-blue-600">
                                <span class="ml-2 text-sm text-gray-700">Active</span>
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Body *</label>
                        <textarea :name="`emails[${i}][body]`" rows="5" required
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                                  placeholder="Enter email content..."></textarea>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <div class="flex justify-end gap-4">
        <a href="{{ route('admin.drip-campaigns.index') }}" 
           class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
            Cancel
        </a>
        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            Create Campaign
        </button>
    </div>
</form>
@endsection

