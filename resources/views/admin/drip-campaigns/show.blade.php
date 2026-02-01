@extends('layouts.admin')

@section('title', $dripCampaign->name . ' - WMP Creative Agency')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">{{ $dripCampaign->name }}</h1>
        @if($dripCampaign->description)
        <p class="text-gray-600 mt-2">{{ $dripCampaign->description }}</p>
        @endif
    </div>
    <div class="flex gap-4">
        <a href="{{ route('admin.drip-campaigns.edit', $dripCampaign) }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            Edit Campaign
        </a>
        <form action="{{ route('admin.drip-campaigns.toggle-status', $dripCampaign) }}" method="POST" class="inline">
            @csrf
            <button type="submit" 
                    class="px-4 py-2 rounded-lg
                    @if($dripCampaign->is_active) bg-green-100 text-green-800 hover:bg-green-200
                    @else bg-gray-100 text-gray-800 hover:bg-gray-200
                    @endif">
                {{ $dripCampaign->is_active ? 'Active' : 'Inactive' }}
            </button>
        </form>
    </div>
</div>

<!-- Campaign Details -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h2 class="text-xl font-bold text-gray-900 mb-4">Campaign Details</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Trigger Type</label>
            <p class="text-gray-900">{{ ucfirst(str_replace('_', ' ', $dripCampaign->trigger_type)) }}</p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Channel</label>
            <p class="text-gray-900 capitalize">{{ $dripCampaign->channel }}</p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Initial Delay</label>
            <p class="text-gray-900">{{ $dripCampaign->delay_minutes }} minutes</p>
        </div>
    </div>
</div>

<!-- Email Timeline -->
<div class="bg-white rounded-lg shadow-md p-6">
    <h2 class="text-xl font-bold text-gray-900 mb-4">Email Sequence ({{ $dripCampaign->emails->count() }} emails)</h2>
    
    <div class="space-y-4">
        @foreach($dripCampaign->emails as $index => $email)
        <div class="border-l-4 border-blue-500 pl-4 py-4 {{ $index > 0 ? 'mt-6' : '' }}">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center gap-4 mb-2">
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                            Step {{ $email->sequence_order }}
                        </span>
                        @if($email->is_active)
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Active</span>
                        @else
                        <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm">Inactive</span>
                        @endif
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $email->subject }}</h3>
                    <p class="text-gray-600 mb-2">{{ Str::limit(strip_tags($email->body), 150) }}</p>
                    <div class="flex items-center gap-4 text-sm text-gray-500">
                        <span>Delay: {{ $email->delay_minutes }} minutes</span>
                        <span>Scheduled: After step {{ $email->sequence_order > 1 ? $email->sequence_order - 1 : 'trigger' }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

