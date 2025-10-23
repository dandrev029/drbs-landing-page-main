<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Ticket Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .ticket-number {
            background: #10b981;
            color: white;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin: 20px 0;
        }
        .info-box {
            background: white;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #10b981;
        }
        .info-row {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: bold;
            color: #10b981;
        }
        .priority-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }
        .priority-low { background: #d1fae5; color: #065f46; }
        .priority-medium { background: #fef3c7; color: #92400e; }
        .priority-high { background: #fee2e2; color: #991b1b; }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            background: #dbeafe;
            color: #1e40af;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #eee;
            color: #666;
            font-size: 14px;
        }
        .alert-box {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>✓ Ticket Received</h1>
        <p>We're here to help you!</p>
    </div>
    
    <div class="content">
        <p>Dear {{ $ticket->name }},</p>
        
        <p>Thank you for contacting DRBS Support. We have received your support ticket and our team will review it shortly.</p>
        
        <div class="ticket-number">
            {{ $ticket->ticket_number }}
        </div>
        
        <p style="text-align: center; color: #666;">Please save this ticket number for tracking purposes.</p>
        
        <div class="info-box">
            <h3 style="margin-top: 0; color: #10b981;">Ticket Details</h3>
            
            <div class="info-row">
                <span class="label">Ticket ID:</span> {{ $ticket->ticket_number }}
            </div>
            
            <div class="info-row">
                <span class="label">Subject:</span> {{ $ticket->subject }}
            </div>
            
            <div class="info-row">
                <span class="label">Category:</span> {{ $ticket->category_name }}
            </div>
            
            <div class="info-row">
                <span class="label">Priority:</span> 
                <span class="priority-badge priority-{{ $ticket->priority }}">
                    {{ strtoupper($ticket->priority) }}
                </span>
            </div>
            
            <div class="info-row">
                <span class="label">Status:</span> 
                <span class="status-badge">
                    {{ ucfirst($ticket->status) }}
                </span>
            </div>
            
            <div class="info-row">
                <span class="label">Submitted:</span> {{ $ticket->created_at->format('F d, Y h:i A') }}
            </div>
        </div>
        
        <div class="info-box">
            <h3 style="margin-top: 0; color: #10b981;">Your Message</h3>
            <p style="white-space: pre-wrap; margin: 0;">{{ $ticket->description }}</p>
        </div>
        
        @if($ticket->account_number)
        <div class="info-box">
            <h3 style="margin-top: 0; color: #10b981;">Location Information</h3>
            <div class="info-row">
                <span class="label">Unit No. / Tower:</span> {{ $ticket->account_number }}
            </div>
        </div>
        @endif
        
        @if($ticket->attachments && count($ticket->attachments) > 0)
        <div class="info-box">
            <h3 style="margin-top: 0; color: #10b981;">Attachments</h3>
            <p>{{ count($ticket->attachments) }} file(s) attached to your ticket.</p>
        </div>
        @endif
        
        <div class="alert-box">
            <strong>⏰ Response Time:</strong>
            @if($ticket->priority === 'high')
                Our team will respond within 2-4 hours.
            @elseif($ticket->priority === 'medium')
                Our team will respond within 4-8 hours.
            @else
                Our team will respond within 24 hours.
            @endif
        </div>
        
        <h3 style="color: #10b981;">What's Next?</h3>
        <ul>
            <li>Our support team will review your ticket</li>
            <li>We will contact you via email or phone</li>
            <li>You can track your ticket status using your ticket number</li>
            <li>We'll keep you updated on the progress</li>
        </ul>
        
        <h3 style="color: #10b981;">Contact Information</h3>
        <div class="info-box">
            <div class="info-row">
                <span class="label">Name:</span> {{ $ticket->name }}
            </div>
            <div class="info-row">
                <span class="label">Email:</span> {{ $ticket->email }}
            </div>
            <div class="info-row">
                <span class="label">Phone:</span> {{ $ticket->phone }}
            </div>
        </div>
        
        <p>If you need to add more information to this ticket, please reply to this email with your ticket number in the subject line.</p>
        
        <div class="footer">
            <p><strong>DRBS - The Random Byte Solution</strong></p>
            <p>Support Email: {{ config('mail.from.address') }}</p>
            <p>&copy; {{ date('Y') }} DRBS. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
