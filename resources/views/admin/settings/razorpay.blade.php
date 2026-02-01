@extends('layouts.admin')

@section('title', 'Payment Gateway Settings - WMP Creative Agency')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="mb-6">
        <a href="{{ route('admin.settings.index') }}" class="text-blue-600 hover:text-blue-700 flex items-center mb-4">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Settings
        </a>
        <h1 class="text-3xl font-bold text-gray-900">Payment Gateway Settings</h1>
        <p class="text-gray-600 mt-2">Configure Razorpay payment gateway credentials</p>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-md">
            <p class="text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-md">
            <ul class="list-disc list-inside text-red-800">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.settings.razorpay.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <div>
                <label for="key_id" class="block text-sm font-medium text-gray-700 mb-2">Razorpay Key ID *</label>
                <input type="text" name="key_id" id="key_id" value="{{ old('key_id', $credentials->key_id ?? '') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-1 text-xs text-gray-500">Your Razorpay API Key ID from dashboard</p>
            </div>

            <div>
                <label for="key_secret" class="block text-sm font-medium text-gray-700 mb-2">Razorpay Key Secret *</label>
                <input type="password" name="key_secret" id="key_secret" value="{{ old('key_secret', $credentials->key_secret ?? '') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-1 text-xs text-gray-500">Your Razorpay API Key Secret (keep this secure)</p>
            </div>

            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $credentials->is_active ?? false) ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700">Enable Razorpay Payment Gateway</span>
                </label>
                <p class="mt-1 text-xs text-gray-500">Toggle payment gateway on or off</p>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <h4 class="text-sm font-semibold text-yellow-800 mb-2">Important Notes:</h4>
                <ul class="list-disc list-inside text-sm text-yellow-700 space-y-1">
                    <li>Keep your API keys secure and never share them publicly</li>
                    <li>Use test keys for development and live keys for production</li>
                    <li>Ensure webhook URL is configured in Razorpay dashboard</li>
                </ul>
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
