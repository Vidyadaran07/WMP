@extends('layouts.admin')

@section('title', 'Edit Quotation #' . $quotation->quotation_number . ' - WMP Creative Agency')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="mb-6">
        <a href="{{ route('admin.quotations.show', $quotation) }}" class="text-blue-600 hover:text-blue-700 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Quotation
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

    <form action="{{ route('admin.quotations.update', $quotation) }}" method="POST" id="quotationForm">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <!-- Client Selection -->
            <div>
                <label for="user_id" class="block text-sm font-semibold text-gray-900 mb-2">Client *</label>
                <select id="user_id" name="user_id" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select a Client</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ old('user_id', $quotation->user_id) == $client->id ? 'selected' : '' }}>
                            {{ $client->name }} ({{ $client->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-900 mb-2">Description</label>
                <textarea id="description" name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description', $quotation->description) }}</textarea>
            </div>

            <!-- Items Section -->
            <div>
                <div class="flex items-center justify-between mb-4">
                    <label class="block text-sm font-semibold text-gray-900">Items *</label>
                    <button type="button" onclick="addItem()" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition text-sm">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Add Item
                    </button>
                </div>

                <div id="items-container" class="space-y-3">
                    <!-- Items will be added here dynamically -->
                </div>

                <div class="mt-4 p-4 bg-gray-50 rounded-md">
                    <div class="grid grid-cols-2 gap-4 mb-2">
                        <div>
                            <label for="tax_rate" class="block text-sm font-medium text-gray-700 mb-1">Tax Rate (%)</label>
                            <input type="number" id="tax_rate" name="tax_rate" value="{{ old('tax_rate', round(($quotation->tax / $quotation->subtotal) * 100, 2)) }}" step="0.01" min="0" max="100" class="w-full px-3 py-2 border border-gray-300 rounded-md" onchange="calculateTotals()">
                        </div>
                    </div>
                    <div class="flex justify-end space-x-6 mt-4 pt-4 border-t">
                        <div class="text-right">
                            <div class="text-sm text-gray-600">Subtotal:</div>
                            <div class="text-2xl font-bold text-gray-900" id="subtotal-display">₹{{ number_format($quotation->subtotal, 2) }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm text-gray-600">Tax:</div>
                            <div class="text-2xl font-bold text-gray-900" id="tax-display">₹{{ number_format($quotation->tax, 2) }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm text-gray-600">Total:</div>
                            <div class="text-3xl font-bold text-blue-600" id="total-display">₹{{ number_format($quotation->total, 2) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Valid Until -->
            <div>
                <label for="valid_until" class="block text-sm font-semibold text-gray-900 mb-2">Valid Until</label>
                <input type="date" id="valid_until" name="valid_until" value="{{ old('valid_until', $quotation->valid_until ? $quotation->valid_until->format('Y-m-d') : '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-semibold text-gray-900 mb-2">Status *</label>
                <select id="status" name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="draft" {{ old('status', $quotation->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="sent" {{ old('status', $quotation->status) === 'sent' ? 'selected' : '' }}>Sent</option>
                    <option value="accepted" {{ old('status', $quotation->status) === 'accepted' ? 'selected' : '' }}>Accepted</option>
                    <option value="rejected" {{ old('status', $quotation->status) === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end space-x-4 pt-4 border-t">
                <a href="{{ route('admin.quotations.show', $quotation) }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                    Update Quotation
                </button>
            </div>
        </div>
    </form>
</div>

@section('scripts')
<script>
let itemIndex = 0;
const existingItems = @json($quotation->items);

function addItem(name = '', qty = 1, price = 0) {
    const container = document.getElementById('items-container');
    const itemDiv = document.createElement('div');
    itemDiv.className = 'border border-gray-300 rounded-md p-4 bg-white item-row';
    itemDiv.dataset.index = itemIndex;
    
    itemDiv.innerHTML = `
        <div class="grid grid-cols-12 gap-4">
            <div class="col-span-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" name="items[${itemIndex}][name]" value="${name}" required class="w-full px-3 py-2 border border-gray-300 rounded-md item-name" placeholder="Enter item name">
            </div>
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                <input type="number" name="items[${itemIndex}][qty]" value="${qty}" step="0.01" min="0.01" required class="w-full px-3 py-2 border border-gray-300 rounded-md item-qty" onchange="calculateTotals()" oninput="calculateTotals()">
            </div>
            <div class="col-span-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                <input type="number" name="items[${itemIndex}][price]" value="${price}" step="0.01" min="0" required class="w-full px-3 py-2 border border-gray-300 rounded-md item-price" onchange="calculateTotals()" oninput="calculateTotals()">
            </div>
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Amount</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50 item-amount" readonly>
            </div>
        </div>
        <div class="mt-3 flex justify-end">
            <button type="button" onclick="removeItem(this)" class="text-red-600 hover:text-red-900 text-sm font-medium">
                Remove Item
            </button>
        </div>
    `;
    
    container.appendChild(itemDiv);
    itemIndex++;
    calculateTotals();
    
    const inputs = itemDiv.querySelectorAll('.item-qty, .item-price');
    inputs.forEach(input => {
        input.addEventListener('input', calculateTotals);
    });
}

function removeItem(button) {
    button.closest('.item-row').remove();
    calculateTotals();
}

function calculateTotals() {
    let subtotal = 0;
    const rows = document.querySelectorAll('.item-row');
    
    rows.forEach(row => {
        const qty = parseFloat(row.querySelector('.item-qty').value) || 0;
        const price = parseFloat(row.querySelector('.item-price').value) || 0;
        const amount = qty * price;
        subtotal += amount;
        
        row.querySelector('.item-amount').value = '₹' + amount.toFixed(2);
    });
    
    const taxRate = parseFloat(document.getElementById('tax_rate').value) || 0;
    const tax = subtotal * (taxRate / 100);
    const total = subtotal + tax;
    
    document.getElementById('subtotal-display').textContent = '₹' + subtotal.toFixed(2);
    document.getElementById('tax-display').textContent = '₹' + tax.toFixed(2);
    document.getElementById('total-display').textContent = '₹' + total.toFixed(2);
}

// Load existing items on page load
document.addEventListener('DOMContentLoaded', function() {
    if (existingItems && existingItems.length > 0) {
        existingItems.forEach(item => {
            addItem(item.name || '', item.qty || 1, item.price || 0);
        });
    } else {
        addItem();
    }
    
    document.getElementById('quotationForm').addEventListener('submit', function(e) {
        const items = document.querySelectorAll('.item-row');
        if (items.length === 0) {
            e.preventDefault();
            alert('Please add at least one item.');
            return false;
        }
        
        let valid = true;
        items.forEach(row => {
            const name = row.querySelector('.item-name').value.trim();
            const qty = row.querySelector('.item-qty').value;
            const price = row.querySelector('.item-price').value;
            
            if (!name || !qty || !price || parseFloat(qty) <= 0 || parseFloat(price) < 0) {
                valid = false;
            }
        });
        
        if (!valid) {
            e.preventDefault();
            alert('Please ensure all items have valid name, quantity, and price.');
            return false;
        }
    });
});
</script>
@endsection

