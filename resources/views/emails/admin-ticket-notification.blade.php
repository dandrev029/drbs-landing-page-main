<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Support Ticket</title>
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
            background: #ef4444;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .header-high {
            background: #dc2626;
        }
        .content {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .alert {
            background: #fef2f2;
            border-left: 4px solid #dc2626;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .alert-high {
            background: #fee2e2;
            border-left: 4px solid #991b1b;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }
        .info-box {
            background: white;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #ef4444;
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
            color: #ef4444;
            display: inline-block;
            width: 150px;
        }
        .priority-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: bold;
        }
        .priority-low { background: #d1fae5; color: #065f46; }
        .priority-medium { background: #fef3c7; color: #92400e; }
        .priority-high { background: #fee2e2; color: #991b1b; }
        .button {
            display: inline-block;
            background: #ef4444;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .description-box {
            background: #f3f4f6;
            padding: 15px;
            border-radius: 5px;
            border-left: 3px solid #6b7280;
            white-space: pre-wrap;
            font-family: 'Courier New', monospace;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header {{ $ticket->priority === 'high' ? 'header-high' : '' }}">
        <h1>🎫 New Support Ticket</h1>
        @if($ticket->priority === 'high')
            <p style="font-size: 18px; font-weight: bold;">⚠️ HIGH PRIORITY - URGENT ATTENTION REQUIRED</p>
        @endif
    </div>
    
    <div class="content">
        @if($ticket->priority === 'high')
        <div class="alert alert-high">
            <strong>🚨 URGENT:</strong> This is a HIGH PRIORITY ticket that requires immediate attention!
        </div>
        @else
        <div class="alert">
            <strong>Action Required:</strong> A new support ticket has been submitted and requires review.
        </div>
        @endif
        
        <div class="info-box">
            <h3 style="margin-top: 0; color: #ef4444;">Ticket Information</h3>
            
            <div class="info-row">
                <span class="label">Ticket Number:</span> <strong>{{ $ticket->ticket_number }}</strong>
            </div>
            
            <div class="info-row">
                <span class="label">Submitted:</span> {{ $ticket->created_at->format('F d, Y h:i A') }}
            </div>
            
            <div class="info-row">
                <span class="label">Priority:</span> 
                <span class="priority-badge priority-{{ $ticket->priority }}">
                    {{ strtoupper($ticket->priority) }}
                </span>
            </div>
            
            <div class="info-row">
                <span class="label">Category:</span> {{ $ticket->category_name }}
            </div>
            
            <div class="info-row">
                <span class="label">Status:</span> <span style="color: #2563eb;">{{ ucfirst($ticket->status) }}</span>
            </div>
        </div>
        
        <div class="info-box">
            <h3 style="margin-top: 0; color: #ef4444;">Customer Details</h3>
            
            <div class="info-row">
                <span class="label">Name:</span> {{ $ticket->name }}
            </div>
            
            <div class="info-row">
                <span class="label">Email:</span> <a href="mailto:{{ $ticket->email }}">{{ $ticket->email }}</a>
            </div>
            
            <div class="info-row">
                <span class="label">Phone:</span> <a href="tel:{{ $ticket->phone }}">{{ $ticket->phone }}</a>
            </div>
            
            @if($ticket->account_number)
            <div class="info-row">
                <span class="label">Unit No. / Tower:</span> {{ $ticket->account_number }}
            </div>
            @endif
        </div>
        
        <div class="info-box">
            <h3 style="margin-top: 0; color: #ef4444;">Issue Details</h3>
            
            <div class="info-row">
                <span class="label">Subject:</span> <strong>{{ $ticket->subject }}</strong>
            </div>
            
            <div style="margin-top: 15px;">
                <span class="label" style="display: block; margin-bottom: 10px;">Description:</span>
                <div class="description-box">{{ $ticket->description }}</div>
            </div>
        </div>
        
        @if($ticket->attachments && count($ticket->attachments) > 0)
        <div class="info-box">
            <h3 style="margin-top: 0; color: #ef4444;">Attachments ({{ count($ticket->attachments) }})</h3>
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($ticket->attachments as $attachment)
                <li>
                    {{ $attachment['original_name'] }} 
                    <span style="color: #666; font-size: 12px;">({{ number_format($attachment['size'] / 1024, 2) }} KB)</span>
                </li>
                @endforeach
            </ul>
            <p style="margin-top: 10px; color: #666; font-size: 14px;">View attachments in the admin panel.</p>
        </div>
        @endif
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ config('app.url') }}/admin/tickets/{{ $ticket->id }}" class="button">
                View Ticket in Admin Panel
            </a>
        </div>
        
        <div style="background: #fef3c7; padding: 15px; border-radius: 5px; margin-top: 20px; border-left: 4px solid #f59e0b;">
            <strong>⏰ Response Time SLA:</strong>
            @if($ticket->priority === 'high')
                <span style="color: #dc2626; font-weight: bold;">2-4 hours</span>
            @elseif($ticket->priority === 'medium')
                4-8 hours
            @else
                24 hours
            @endif
        </div>
        
        @if($ticket->priority === 'high')
        <div style="background: #fee2e2; padding: 15px; border-radius: 5px; margin-top: 15px; border-left: 4px solid #dc2626;">
            <strong>🔔 Reminder:</strong> This is a HIGH PRIORITY ticket. Please assign and respond immediately!
        </div>
        @endif
    </div>
</body>
</html>
