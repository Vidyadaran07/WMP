<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill #{{ $bill->bill_number }}</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: linear-gradient(to right, #2563eb, #1d4ed8); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0;">
        <h1 style="margin: 0; font-size: 28px;">WMP Creative Agency</h1>
        <p style="margin: 10px 0 0; opacity: 0.9;">Bill Notification</p>
    </div>
    
    <div style="background: #f9fafb; padding: 30px; border: 1px solid #e5e7eb; border-top: none;">
        <h2 style="color: #1f2937; margin-top: 0;">Dear {{ $user->name }},</h2>
        <p>A new bill has been generated for your account. Please find the details below:</p>
        
        <div style="background: white; padding: 20px; border-radius: 8px; margin: 20px 0;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px 0; color: #6b7280; width: 40%;">Bill Number:</td>
                    <td style="padding: 8px 0; font-weight: bold; color: #1f2937;">#{{ $bill->bill_number }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #6b7280;">Date:</td>
                    <td style="padding: 8px 0; color: #1f2937;">{{ $bill->created_at->format('F d, Y') }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #6b7280;">Due Date:</td>
                    <td style="padding: 8px 0; color: #1f2937;">{{ $bill->due_date ? $bill->due_date->format('F d, Y') : 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #6b7280;">Status:</td>
                    <td style="padding: 8px 0;">
                        <span style="display: inline-block; padding: 4px 12px; border-radius: 20px; 
                            @if($bill->status == 'paid') background: #d1fae5; color: #065f46;
                            @elseif($bill->status == 'pending') background: #fef3c7; color: #92400e;
                            @else background: #fee2e2; color: #991b1b;
                            @endif">
                            {{ ucfirst($bill->status) }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #6b7280;">Total Amount:</td>
                    <td style="padding: 8px 0; font-weight: bold; font-size: 18px; color: #dc2626;">₹{{ number_format($bill->total, 2) }}</td>
                </tr>
                @if($bill->status == 'pending')
                <tr>
                    <td style="padding: 8px 0; color: #6b7280;">Remaining:</td>
                    <td style="padding: 8px 0; font-weight: bold; color: #dc2626;">₹{{ number_format($bill->remaining_amount, 2) }}</td>
                </tr>
                @endif
            </table>
        </div>

        @if($bill->status == 'pending')
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ url('/my/bills/' . $bill->id) }}" 
               style="display: inline-block; background: #dc2626; color: white; padding: 12px 30px; text-decoration: none; border-radius: 6px; font-weight: 600;">
                Pay Now
            </a>
        </div>
        @endif
    </div>
    
    <div style="background: #1f2937; color: #9ca3af; padding: 20px; text-align: center; border-radius: 0 0 10px 10px; font-size: 12px;">
        <p style="margin: 0;">WMP Creative Agency</p>
        <p style="margin: 5px 0;">Subadhar Medu, Kattinayanapalli, Krishnagiri - 635001</p>
        <p style="margin: 5px 0;">Phone: +91 9751564434 | Email: help@wmpcreativeagency.com</p>
        <p style="margin: 10px 0 0;">© {{ date('Y') }} WMP Creative Agency. All rights reserved.</p>
    </div>
</body>
</html>

