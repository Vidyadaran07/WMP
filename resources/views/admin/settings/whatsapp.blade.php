@extends('layouts.admin')

@section('title', 'WhatsApp API Settings - WMP Creative Agency')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="mb-6">
        <a href="{{ route('admin.settings.index') }}" class="text-blue-600 hover:text-blue-700 flex items-center mb-4">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Settings
        </a>
        <h1 class="text-3xl font-bold text-gray-900">WhatsApp API Settings</h1>
        <p class="text-gray-600 mt-2">Configure WhatsApp Business API integration</p>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-md">
            <p class="text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    <form action="{{ route('admin.settings.whatsapp.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <div>
                <label for="whatsapp_api_token" class="block text-sm font-medium text-gray-700 mb-2">API Token</label>
                <input type="password" name="whatsapp_api_token" id="whatsapp_api_token" value="{{ old('whatsapp_api_token', $settings['whatsapp_api_token']) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-1 text-xs text-gray-500">Your WhatsApp Business API access token</p>
            </div>

            <div>
                <label for="whatsapp_phone_number_id" class="block text-sm font-medium text-gray-700 mb-2">Phone Number ID</label>
                <input type="text" name="whatsapp_phone_number_id" id="whatsapp_phone_number_id" value="{{ old('whatsapp_phone_number_id', $settings['whatsapp_phone_number_id']) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-1 text-xs text-gray-500">Your WhatsApp Business Phone Number ID</p>
            </div>

            <div>
                <label for="whatsapp_business_account_id" class="block text-sm font-medium text-gray-700 mb-2">Business Account ID</label>
                <input type="text" name="whatsapp_business_account_id" id="whatsapp_business_account_id" value="{{ old('whatsapp_business_account_id', $settings['whatsapp_business_account_id']) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-1 text-xs text-gray-500">Your WhatsApp Business Account ID</p>
            </div>

            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="whatsapp_is_active" value="1" {{ old('whatsapp_is_active', $settings['whatsapp_is_active']) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700">Enable WhatsApp Integration</span>
                </label>
            </div>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h4 class="text-sm font-semibold text-blue-800 mb-2">WhatsApp Business API Setup:</h4>
                <ol class="list-decimal list-inside text-sm text-blue-700 space-y-1">
                    <li>Create a WhatsApp Business Account on Meta for Developers</li>
                    <li>Get your API token from the dashboard</li>
                    <li>Configure webhook URL for receiving messages</li>
                    <li>Verify your phone number and business profile</li>
                </ol>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.settings.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                    Save Settings
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
