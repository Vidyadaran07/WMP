<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation #{{ $quotation->quotation_number }}</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: linear-gradient(to right, #2563eb, #1d4ed8); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0;">
        <h1 style="margin: 0; font-size: 28px;">WMP Creative Agency</h1>
        <p style="margin: 10px 0 0; opacity: 0.9;">Quotation Details</p>
    </div>
    
    <div style="background: #f9fafb; padding: 30px; border: 1px solid #e5e7eb; border-top: none;">
        <h2 style="color: #1f2937; margin-top: 0;">Dear {{ $user->name }},</h2>
        <p>Thank you for your interest in our services. Please find the quotation details below:</p>
        
        <div style="background: white; padding: 20px; border-radius: 8px; margin: 20px 0;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px 0; color: #6b7280; width: 40%;">Quotation Number:</td>
                    <td style="padding: 8px 0; font-weight: bold; color: #1f2937;">#{{ $quotation->quotation_number }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #6b7280;">Date:</td>
                    <td style="padding: 8px 0; color: #1f2937;">{{ $quotation->created_at->format('F d, Y') }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #6b7280;">Status:</td>
                    <td style="padding: 8px 0;">
                        <span style="display: inline-block; padding: 4px 12px; border-radius: 20px; background: #fef3c7; color: #92400e;">
                            {{ ucfirst($quotation->status) }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #6b7280;">Total Amount:</td>
                    <td style="padding: 8px 0; font-weight: bold; font-size: 18px; color: #059669;">₹{{ number_format($quotation->total, 2) }}</td>
                </tr>
            </table>
        </div>

        <div style="margin: 30px 0;">
            <h3 style="color: #1f2937; margin-bottom: 15px;">Items:</h3>
            <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden;">
                <thead style="background: #f3f4f6;">
                    <tr>
                        <th style="padding: 12px; text-align: left; color: #374151; font-weight: 600;">Description</th>
                        <th style="padding: 12px; text-align: right; color: #374151; font-weight: 600;">Quantity</th>
                        <th style="padding: 12px; text-align: right; color: #374151; font-weight: 600;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($quotation->items as $item)
                    <tr style="border-top: 1px solid #e5e7eb;">
                        <td style="padding: 12px; color: #1f2937;">{{ $item['name'] ?? '' }}</td>
                        <td style="padding: 12px; text-align: right; color: #6b7280;">{{ $item['qty'] ?? 0 }}</td>
                        <td style="padding: 12px; text-align: right; color: #1f2937; font-weight: 600;">₹{{ number_format(($item['qty'] ?? 0) * ($item['price'] ?? 0), 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot style="background: #f9fafb; border-top: 2px solid #e5e7eb;">
                    <tr>
                        <td colspan="2" style="padding: 12px; text-align: right; font-weight: 600; color: #1f2937;">Total:</td>
                        <td style="padding: 12px; text-align: right; font-weight: bold; font-size: 16px; color: #059669;">₹{{ number_format($quotation->total, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ url('/my/quotations/' . $quotation->id) }}" 
               style="display: inline-block; background: #2563eb; color: white; padding: 12px 30px; text-decoration: none; border-radius: 6px; font-weight: 600; margin: 0 10px;">
                View Quotation
            </a>
        </div>
    </div>
    
    <div style="background: #1f2937; color: #9ca3af; padding: 20px; text-align: center; border-radius: 0 0 10px 10px; font-size: 12px;">
        <p style="margin: 0;">WMP Creative Agency</p>
        <p style="margin: 5px 0;">Subadhar Medu, Kattinayanapalli, Krishnagiri - 635001</p>
        <p style="margin: 5px 0;">Phone: +91 9751564434 | Email: help@wmpcreativeagency.com</p>
        <p style="margin: 10px 0 0;">© {{ date('Y') }} WMP Creative Agency. All rights reserved.</p>
    </div>
</body>
</html>

