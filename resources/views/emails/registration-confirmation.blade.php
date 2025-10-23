<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Confirmation</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        .registration-number {
            background: #667eea;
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
            border-left: 4px solid #667eea;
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
            color: #667eea;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #eee;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Registration Confirmed!</h1>
        <p>Thank you for choosing DRBS</p>
    </div>
    
    <div class="content">
        <p>Dear {{ $registration->first_name }} {{ $registration->last_name }},</p>
        
        <p>Thank you for registering with DRBS! We have successfully received your registration and our team will contact you within 24 hours.</p>
        
        <div class="registration-number">
            {{ $registration->registration_number }}
        </div>
        
        <p style="text-align: center; color: #666;">Please save this registration number for tracking purposes.</p>
        
        <div class="info-box">
            <h3 style="margin-top: 0; color: #667eea;">Registration Details</h3>
            
            <div class="info-row">
                <span class="label">Name:</span> {{ $registration->first_name }} {{ $registration->last_name }}
            </div>
            
            <div class="info-row">
                <span class="label">Email:</span> {{ $registration->email }}
            </div>
            
            <div class="info-row">
                <span class="label">Phone:</span> {{ $registration->phone }}
            </div>
            
            <div class="info-row">
                <span class="label">Address:</span> {{ $registration->full_address }}
            </div>
            
            <div class="info-row">
                <span class="label">Building:</span> {{ $registration->building }}, Floor {{ $registration->floor }}, Unit {{ $registration->unit }}
                @if($registration->tower)
                    , Tower {{ $registration->tower }}
                @endif
            </div>
            
            <div class="info-row">
                <span class="label">Selected Plan:</span> {{ strtoupper($registration->plan) }}
            </div>
            
            <div class="info-row">
                <span class="label">Preferred Installation Date:</span> {{ \Carbon\Carbon::parse($registration->preferred_date)->format('F d, Y') }}
            </div>
            
            <div class="info-row">
                <span class="label">Status:</span> <span style="color: #f59e0b;">{{ ucfirst($registration->status) }}</span>
            </div>
        </div>
        
        <h3 style="color: #667eea;">What's Next?</h3>
        <ul>
            <li>Our team will review your registration</li>
            <li>We will contact you within 24 hours to confirm your installation schedule</li>
            <li>You can track your registration status using your registration number</li>
        </ul>
        
        <p>If you have any questions, please don't hesitate to contact us.</p>
        
        <div class="footer">
            <p><strong>DRBS - The Random Byte Solution</strong></p>
            <p>Email: {{ config('mail.from.address') }}</p>
            <p>&copy; {{ date('Y') }} DRBS. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
