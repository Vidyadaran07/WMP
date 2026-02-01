@extends('layouts.admin')

@section('title', 'Bill #' . $bill->bill_number . ' - WMP Creative Agency')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('admin.bills.index') }}" class="text-blue-600 hover:text-blue-700 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Bills
        </a>
        <div class="flex items-center space-x-3">
            @if($bill->status === 'pending')
                <form action="{{ route('admin.bills.mark-paid', $bill) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition">
                        Mark as Paid
                    </button>
                </form>
                <a href="{{ route('admin.bills.edit', $bill) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                    Edit
                </a>
                <form action="{{ route('admin.bills.cancel', $bill) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to cancel this bill?');">
                    @csrf
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition">
                        Cancel
                    </button>
                </form>
            @endif
            <a href="{{ route('admin.bills.pdf', $bill) }}" target="_blank" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition">
                Download PDF
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-md">
            <p class="text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-md">
            <p class="text-red-800">{{ session('error') }}</p>
        </div>
    @endif

    <!-- Bill Header -->
    <div class="mb-8 pb-6 border-b">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Invoice / Bill</h1>
                <p class="text-gray-600">Bill Number: <span class="font-semibold">{{ $bill->bill_number }}</span></p>
            </div>
            <div class="text-right">
                @php
                    $statusColors = [
                        'pending' => 'bg-yellow-100 text-yellow-800',
                        'paid' => 'bg-green-100 text-green-800',
                        'overdue' => 'bg-red-100 text-red-800',
                        'cancelled' => 'bg-gray-100 text-gray-800',
                    ];
                @endphp
                <span class="px-4 py-2 text-sm font-semibold rounded-full {{ $statusColors[$bill->status] ?? 'bg-gray-100 text-gray-800' }}">
                    {{ ucfirst($bill->status) }}
                </span>
            </div>
        </div>
    </div>

    <!-- Client Information -->
    <div class="grid grid-cols-2 gap-6 mb-8">
        <div>
            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Bill To</h3>
            <div class="text-gray-900">
                <p class="font-semibold">{{ $bill->user->name }}</p>
                <p class="text-sm">{{ $bill->user->email }}</p>
                @if($bill->user->phone)
                    <p class="text-sm">{{ $bill->user->phone }}</p>
                @endif
                @if($bill->user->company)
                    <p class="text-sm">{{ $bill->user->company }}</p>
                @endif
            </div>
        </div>
        <div class="text-right">
            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Bill Details</h3>
            <div class="text-gray-900">
                <p class="text-sm mb-1"><span class="font-semibold">Date:</span> {{ $bill->created_at->format('M d, Y') }}</p>
                <p class="text-sm mb-1"><span class="font-semibold">Due Date:</span> {{ $bill->due_date ? $bill->due_date->format('M d, Y') : 'N/A' }}</p>
                @if($bill->due_date && $bill->due_date->isPast() && $bill->status === 'pending')
                    <p class="text-sm text-red-600 font-semibold">Overdue</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Description -->
    @if($bill->description)
    <div class="mb-6">
        <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Description</h3>
        <p class="text-gray-900">{{ $bill->description }}</p>
    </div>
    @endif

    <!-- Items Table -->
    <div class="mb-8">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Item</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Quantity</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Price</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Amount</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($bill->items as $item)
                <tr>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $item['name'] }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900 text-right">{{ number_format($item['qty'], 2) }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900 text-right">₹{{ number_format($item['price'], 2) }}</td>
                    <td class="px-6 py-4 text-sm font-semibold text-gray-900 text-right">₹{{ number_format($item['qty'] * $item['price'], 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Totals -->
    <div class="flex justify-end">
        <div class="w-64">
            <div class="space-y-2">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal:</span>
                    <span>₹{{ number_format($bill->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Tax ({{ round(($bill->tax / $bill->subtotal) * 100, 2) }}%):</span>
                    <span>₹{{ number_format($bill->tax, 2) }}</span>
                </div>
                <div class="flex justify-between text-2xl font-bold text-gray-900 pt-2 border-t">
                    <span>Total:</span>
                    <span>₹{{ number_format($bill->total, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

