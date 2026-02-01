<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $bill->bill_number }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            margin-bottom: 30px;
        }
        .company-info {
            margin-bottom: 20px;
        }
        .company-info h1 {
            font-size: 24px;
            margin: 0 0 10px 0;
            color: #1a202c;
        }
        .company-info p {
            margin: 3px 0;
            color: #666;
        }
        .document-info {
            margin-top: 20px;
        }
        .document-info h2 {
            font-size: 28px;
            margin: 0 0 20px 0;
            color: #1a202c;
        }
        .client-info {
            margin: 30px 0;
            padding: 15px;
            background: #f7fafc;
            border-radius: 4px;
        }
        .client-info h3 {
            font-size: 12px;
            text-transform: uppercase;
            color: #718096;
            margin: 0 0 10px 0;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
        }
        .items-table th {
            background: #edf2f7;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid #cbd5e0;
        }
        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        .items-table tr:last-child td {
            border-bottom: none;
        }
        .totals {
            margin-top: 30px;
            text-align: right;
        }
        .totals-table {
            width: 300px;
            margin-left: auto;
            border-collapse: collapse;
        }
        .totals-table td {
            padding: 8px 15px;
            border-bottom: 1px solid #e2e8f0;
        }
        .totals-table .total-row {
            font-size: 18px;
            font-weight: bold;
            border-top: 2px solid #1a202c;
            border-bottom: 2px solid #1a202c;
            padding: 15px;
        }
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            font-size: 10px;
            color: #718096;
            text-align: center;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-pending { background: #feebc8; color: #7c2d12; }
        .status-paid { background: #c6f6d5; color: #22543d; }
        .status-overdue { background: #fed7d7; color: #742a2a; }
        .status-cancelled { background: #e2e8f0; color: #4a5568; }
        .payment-info {
            margin-top: 30px;
            padding: 15px;
            background: #edf2f7;
            border-radius: 4px;
            border-left: 4px solid #3182ce;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-info">
            <h1>WMP Creative Agency</h1>
            <p>Subadhar Medu, Kattinayanapalli</p>
            <p>Krishnagiri - 635001</p>
            <p>Phone: +91 9751564434</p>
            <p>Email: help@wmpcreativeagency.com</p>
        </div>
        
        <div class="document-info">
            <h2>INVOICE / BILL</h2>
            <p><strong>Bill Number:</strong> {{ $bill->bill_number }}</p>
            <p><strong>Date:</strong> {{ $bill->created_at->format('F d, Y') }}</p>
            <p><strong>Due Date:</strong> {{ $bill->due_date ? $bill->due_date->format('F d, Y') : 'N/A' }}</p>
            <p><strong>Status:</strong> 
                <span class="status-badge status-{{ $bill->status }}">
                    {{ ucfirst($bill->status) }}
                </span>
            </p>
        </div>
    </div>

    <div class="client-info">
        <h3>Bill To</h3>
        <p><strong>{{ $bill->user->name }}</strong></p>
        <p>{{ $bill->user->email }}</p>
        @if($bill->user->phone)
            <p>{{ $bill->user->phone }}</p>
        @endif
        @if($bill->user->company)
            <p>{{ $bill->user->company }}</p>
        @endif
    </div>

    @if($bill->description)
    <div style="margin: 20px 0;">
        <h3 style="font-size: 12px; text-transform: uppercase; color: #718096; margin: 0 0 10px 0;">Description</h3>
        <p>{{ $bill->description }}</p>
    </div>
    @endif

    <table class="items-table">
        <thead>
            <tr>
                <th>Item Description</th>
                <th style="text-align: right;">Quantity</th>
                <th style="text-align: right;">Unit Price</th>
                <th style="text-align: right;">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bill->items as $item)
            <tr>
                <td>{{ $item['name'] }}</td>
                <td style="text-align: right;">{{ number_format($item['qty'], 2) }}</td>
                <td style="text-align: right;">₹{{ number_format($item['price'], 2) }}</td>
                <td style="text-align: right; font-weight: 600;">₹{{ number_format($item['qty'] * $item['price'], 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <table class="totals-table">
            <tr>
                <td>Subtotal:</td>
                <td style="text-align: right;">₹{{ number_format($bill->subtotal, 2) }}</td>
            </tr>
            <tr>
                <td>Tax ({{ round(($bill->tax / $bill->subtotal) * 100, 2) }}%):</td>
                <td style="text-align: right;">₹{{ number_format($bill->tax, 2) }}</td>
            </tr>
            <tr class="total-row">
                <td>Total:</td>
                <td style="text-align: right;">₹{{ number_format($bill->total, 2) }}</td>
            </tr>
        </table>
    </div>

    @if($bill->status === 'pending')
    <div class="payment-info">
        <h3 style="font-size: 12px; text-transform: uppercase; color: #2d3748; margin: 0 0 10px 0;">Payment Instructions</h3>
        <p>Please make payment of <strong>₹{{ number_format($bill->total, 2) }}</strong> by {{ $bill->due_date ? $bill->due_date->format('F d, Y') : 'the due date' }}.</p>
        <p>You can pay online through our payment gateway or contact us for alternative payment methods.</p>
    </div>
    @endif

    <div class="footer">
        <p>This is a computer-generated invoice. For any queries, please contact us.</p>
        <p>WMP Creative Agency - Your Trusted Partner for Digital Solutions</p>
    </div>
</body>
</html>
