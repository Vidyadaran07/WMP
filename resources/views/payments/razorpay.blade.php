<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pay Bill - {{ $bill->bill_number }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f3f4f6;
        }
    </style>
</head>
<body>
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8 bg-white rounded-lg shadow-lg p-8">
            <div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    Pay Bill
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Bill Number: {{ $bill->bill_number }}
                </p>
            </div>

            <div class="mt-8 space-y-6">
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Payment Details</h3>
                    <dl class="space-y-2">
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Amount:</dt>
                            <dd class="text-2xl font-bold text-gray-900">₹{{ number_format($bill->total, 2) }}</dd>
                        </div>
                        @if($bill->description)
                        <div>
                            <dt class="text-sm text-gray-500">Description:</dt>
                            <dd class="text-sm text-gray-900">{{ $bill->description }}</dd>
                        </div>
                        @endif
                        @if($bill->due_date)
                        <div>
                            <dt class="text-sm text-gray-500">Due Date:</dt>
                            <dd class="text-sm text-gray-900">{{ $bill->due_date->format('M d, Y') }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>

                <div id="payment-button-container">
                    <button id="razorpay-pay-button" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Pay ₹{{ number_format($bill->total, 2) }}
                    </button>
                </div>

                <div id="payment-status" class="hidden"></div>

                <form id="payment-form" action="{{ route('payment.callback') }}" method="POST">
                    @csrf
                    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                    <input type="hidden" name="razorpay_order_id" id="razorpay_order_id" value="{{ $order['id'] }}">
                    <input type="hidden" name="razorpay_signature" id="razorpay_signature">
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('razorpay-pay-button').onclick = function(e){
            e.preventDefault();
            
            var options = {
                "key": "{{ $keyId }}",
                "amount": {{ $order['amount'] }},
                "currency": "INR",
                "name": "WMP Creative Agency",
                "description": "Payment for Bill {{ $bill->bill_number }}",
                "image": "{{ asset('favicon.ico') }}",
                "order_id": "{{ $order['id'] }}",
                "handler": function (response){
                    document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                    document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
                    document.getElementById('razorpay_signature').value = response.razorpay_signature;
                    document.getElementById('payment-form').submit();
                },
                "prefill": {
                    "name": "{{ auth()->user()->name }}",
                    "email": "{{ auth()->user()->email }}",
                    "contact": "{{ auth()->user()->phone ?? '' }}"
                },
                "notes": {
                    "bill_id": "{{ $bill->id }}",
                    "bill_number": "{{ $bill->bill_number }}"
                },
                "theme": {
                    "color": "#3b82f6"
                },
                "modal": {
                    "ondismiss": function(){
                        window.location.href = "{{ route('user.bills.show', $bill) }}";
                    }
                }
            };
            
            var rzp = new Razorpay(options);
            rzp.on('payment.failed', function (response){
                alert('Payment failed: ' + response.error.description);
                window.location.href = "{{ route('user.bills.show', $bill) }}";
            });
            rzp.open();
        }
    </script>
</body>
</html>
