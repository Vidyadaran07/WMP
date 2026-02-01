@extends('layouts.admin')

@section('title', 'SMTP Email Settings - WMP Creative Agency')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="mb-6">
        <a href="{{ route('admin.settings.index') }}" class="text-blue-600 hover:text-blue-700 flex items-center mb-4">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Settings
        </a>
        <h1 class="text-3xl font-bold text-gray-900">SMTP Email Settings</h1>
        <p class="text-gray-600 mt-2">Configure email server for sending emails</p>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-md">
            <p class="text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    <form action="{{ route('admin.settings.smtp.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="mail_mailer" class="block text-sm font-medium text-gray-700 mb-2">Mail Driver *</label>
                <select name="mail_mailer" id="mail_mailer" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="smtp" {{ $settings['mail_mailer'] === 'smtp' ? 'selected' : '' }}>SMTP</option>
                    <option value="sendmail" {{ $settings['mail_mailer'] === 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                    <option value="mailgun" {{ $settings['mail_mailer'] === 'mailgun' ? 'selected' : '' }}>Mailgun</option>
                </select>
            </div>

            <div>
                <label for="mail_host" class="block text-sm font-medium text-gray-700 mb-2">SMTP Host *</label>
                <input type="text" name="mail_host" id="mail_host" value="{{ old('mail_host', $settings['mail_host']) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-1 text-xs text-gray-500">e.g., smtp.gmail.com</p>
            </div>

            <div>
                <label for="mail_port" class="block text-sm font-medium text-gray-700 mb-2">SMTP Port *</label>
                <input type="text" name="mail_port" id="mail_port" value="{{ old('mail_port', $settings['mail_port']) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-1 text-xs text-gray-500">Usually 587 (TLS) or 465 (SSL)</p>
            </div>

            <div>
                <label for="mail_encryption" class="block text-sm font-medium text-gray-700 mb-2">Encryption *</label>
                <select name="mail_encryption" id="mail_encryption" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="tls" {{ $settings['mail_encryption'] === 'tls' ? 'selected' : '' }}>TLS</option>
                    <option value="ssl" {{ $settings['mail_encryption'] === 'ssl' ? 'selected' : '' }}>SSL</option>
                </select>
            </div>

            <div>
                <label for="mail_username" class="block text-sm font-medium text-gray-700 mb-2">Username *</label>
                <input type="text" name="mail_username" id="mail_username" value="{{ old('mail_username', $settings['mail_username']) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-1 text-xs text-gray-500">Your email address</p>
            </div>

            <div>
                <label for="mail_password" class="block text-sm font-medium text-gray-700 mb-2">Password *</label>
                <input type="password" name="mail_password" id="mail_password" value="{{ old('mail_password', $settings['mail_password']) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="mt-1 text-xs text-gray-500">App password for Gmail or regular password</p>
            </div>

            <div>
                <label for="mail_from_address" class="block text-sm font-medium text-gray-700 mb-2">From Email Address *</label>
                <input type="email" name="mail_from_address" id="mail_from_address" value="{{ old('mail_from_address', $settings['mail_from_address']) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label for="mail_from_name" class="block text-sm font-medium text-gray-700 mb-2">From Name *</label>
                <input type="text" name="mail_from_name" id="mail_from_name" value="{{ old('mail_from_name', $settings['mail_from_name']) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
        </div>

        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h4 class="text-sm font-semibold text-blue-800 mb-2">Gmail Setup Instructions:</h4>
            <ol class="list-decimal list-inside text-sm text-blue-700 space-y-1">
                <li>Enable 2-Step Verification in your Google Account</li>
                <li>Generate an App Password: Google Account → Security → App passwords</li>
                <li>Use the generated app password (not your regular password)</li>
                <li>SMTP Host: smtp.gmail.com, Port: 587, Encryption: TLS</li>
            </ol>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('admin.settings.index') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                Save Settings
            </button>
        </div>
    </form>
</div>
@endsection
