<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Form Submission</title>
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
            background: linear-gradient(135deg, #2f4880, #4f6a8c);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 0 0 8px 8px;
        }
        .contact-info {
            background: white;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
            border-left: 4px solid #2f4880;
        }
        .field {
            margin: 10px 0;
        }
        .label {
            font-weight: bold;
            color: #2f4880;
        }
        .value {
            margin-left: 10px;
        }
        .message-box {
            background: white;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>New Contact Form Submission</h1>
        <p>Someone has submitted a contact form on your website</p>
    </div>
    
    <div class="content">
        <div class="contact-info">
            <div class="field">
                <span class="label">Name:</span>
                <span class="value">{{ $contactData['full_name'] }}</span>
            </div>
            <div class="field">
                <span class="label">Email:</span>
                <span class="value">{{ $contactData['email'] }}</span>
            </div>
            <div class="field">
                <span class="label">Phone:</span>
                <span class="value">{{ $contactData['phone'] }}</span>
            </div>
            <div class="field">
                <span class="label">Subject:</span>
                <span class="value">{{ $contactData['subject'] }}</span>
            </div>
        </div>
        
        <div class="message-box">
            <div class="field">
                <span class="label">Message:</span>
            </div>
            <div class="value">
                {{ $contactData['message'] }}
            </div>
        </div>
        
        <p><strong>Please respond to this inquiry within 24 hours as promised on your website.</strong></p>
    </div>
    
    <div class="footer">
        <p>This email was sent from the contact form on Prince IT Solution website.</p>
        <p>Time: {{ now()->format('F j, Y, g:i a') }}</p>
    </div>
</body>
</html>

