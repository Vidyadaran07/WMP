<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Ticket Reply</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: linear-gradient(to right, #2563eb, #1d4ed8); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0;">
        <h1 style="margin: 0; font-size: 28px;">WMP Creative Agency</h1>
        <p style="margin: 10px 0 0; opacity: 0.9;">Support Ticket Update</p>
    </div>
    
    <div style="background: #f9fafb; padding: 30px; border: 1px solid #e5e7eb; border-top: none;">
        <h2 style="color: #1f2937; margin-top: 0;">Dear {{ $user->name }},</h2>
        <p>You have received a new reply on your support ticket.</p>
        
        <div style="background: white; padding: 20px; border-radius: 8px; margin: 20px 0;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px 0; color: #6b7280; width: 40%;">Ticket Number:</td>
                    <td style="padding: 8px 0; font-weight: bold; color: #1f2937;">#{{ $supportTicket->ticket_number }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #6b7280;">Subject:</td>
                    <td style="padding: 8px 0; color: #1f2937;">{{ $supportTicket->subject }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #6b7280;">Status:</td>
                    <td style="padding: 8px 0;">
                        <span style="display: inline-block; padding: 4px 12px; border-radius: 20px; 
                            @if($supportTicket->status == 'closed') background: #d1fae5; color: #065f46;
                            @elseif($supportTicket->status == 'in_progress') background: #dbeafe; color: #1e40af;
                            @else background: #fef3c7; color: #92400e;
                            @endif">
                            {{ ucfirst(str_replace('_', ' ', $supportTicket->status)) }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #6b7280;">Replied At:</td>
                    <td style="padding: 8px 0; color: #1f2937;">{{ $conversation->created_at->format('F d, Y h:i A') }}</td>
                </tr>
            </table>
        </div>

        <div style="background: white; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #2563eb;">
            <h3 style="color: #1f2937; margin-top: 0;">Message:</h3>
            <p style="color: #374151; white-space: pre-wrap;">{{ $conversation->message }}</p>
        </div>

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ url('/my/support-tickets/' . $supportTicket->id) }}" 
               style="display: inline-block; background: #2563eb; color: white; padding: 12px 30px; text-decoration: none; border-radius: 6px; font-weight: 600;">
                View Ticket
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

