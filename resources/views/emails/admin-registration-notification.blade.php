<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Registration</title>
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
            background: #dc2626;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px 10px 0 0;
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
        .info-box {
            background: white;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #dc2626;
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
            color: #dc2626;
            display: inline-block;
            width: 180px;
        }
        .button {
            display: inline-block;
            background: #dc2626;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🔔 New Registration Alert</h1>
    </div>
    
    <div class="content">
        <div class="alert">
            <strong>Action Required:</strong> A new customer has registered and requires follow-up within 24 hours.
        </div>
        
        <div class="info-box">
            <h3 style="margin-top: 0; color: #dc2626;">Registration Information</h3>
            
            <div class="info-row">
                <span class="label">Registration Number:</span> <strong>{{ $registration->registration_number }}</strong>
            </div>
            
            <div class="info-row">
                <span class="label">Registration Date:</span> {{ $registration->created_at->format('F d, Y h:i A') }}
            </div>
            
            <div class="info-row">
                <span class="label">Status:</span> <span style="color: #f59e0b;">{{ ucfirst($registration->status) }}</span>
            </div>
        </div>
        
        <div class="info-box">
            <h3 style="margin-top: 0; color: #dc2626;">Customer Details</h3>
            
            <div class="info-row">
                <span class="label">Name:</span> {{ $registration->first_name }} {{ $registration->last_name }}
            </div>
            
            <div class="info-row">
                <span class="label">Email:</span> <a href="mailto:{{ $registration->email }}">{{ $registration->email }}</a>
            </div>
            
            <div class="info-row">
                <span class="label">Phone:</span> <a href="tel:{{ $registration->phone }}">{{ $registration->phone }}</a>
            </div>
            
            @if($registration->alternate_phone)
            <div class="info-row">
                <span class="label">Alternate Phone:</span> <a href="tel:{{ $registration->alternate_phone }}">{{ $registration->alternate_phone }}</a>
            </div>
            @endif
        </div>
        
        <div class="info-box">
            <h3 style="margin-top: 0; color: #dc2626;">Installation Details</h3>
            
            <div class="info-row">
                <span class="label">Building:</span> {{ $registration->building }}
            </div>
            
            <div class="info-row">
                <span class="label">Floor:</span> {{ $registration->floor }}
            </div>
            
            <div class="info-row">
                <span class="label">Unit:</span> {{ $registration->unit }}
            </div>
            
            @if($registration->tower)
            <div class="info-row">
                <span class="label">Tower:</span> {{ $registration->tower }}
            </div>
            @endif
            
            <div class="info-row">
                <span class="label">Full Address:</span> {{ $registration->full_address }}
            </div>
            
            <div class="info-row">
                <span class="label">Selected Plan:</span> <strong>{{ strtoupper($registration->plan) }}</strong>
            </div>
            
            <div class="info-row">
                <span class="label">Preferred Date:</span> {{ \Carbon\Carbon::parse($registration->preferred_date)->format('F d, Y') }}
            </div>
        </div>
        
        @if($registration->referral_code)
        <div class="info-box">
            <h3 style="margin-top: 0; color: #dc2626;">Additional Information</h3>
            
            <div class="info-row">
                <span class="label">Referral Code:</span> {{ $registration->referral_code }}
            </div>
        </div>
        @endif
        
        @if($registration->notes)
        <div class="info-box">
            <h3 style="margin-top: 0; color: #dc2626;">Customer Notes</h3>
            <p>{{ $registration->notes }}</p>
        </div>
        @endif
        
        @if($registration->documents)
        <div class="info-box">
            <h3 style="margin-top: 0; color: #dc2626;">Uploaded Documents</h3>
            <p>{{ count($registration->documents) }} document(s) uploaded. View in admin panel.</p>
        </div>
        @endif
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ config('app.url') }}/admin/registrations/{{ $registration->id }}" class="button">
                View in Admin Panel
            </a>
        </div>
        
        <div style="background: #fef2f2; padding: 15px; border-radius: 5px; margin-top: 20px;">
            <strong>⏰ Reminder:</strong> Please contact this customer within 24 hours to confirm their installation schedule.
        </div>
    </div>
</body>
</html>
