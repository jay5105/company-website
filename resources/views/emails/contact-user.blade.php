<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank you for contacting Prince IT Solution</title>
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
        .message {
            background: white;
            padding: 20px;
            margin: 15px 0;
            border-radius: 5px;
            border-left: 4px solid #2f4880;
        }
        .contact-details {
            background: white;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        .contact-item {
            margin: 10px 0;
            display: flex;
            align-items: center;
        }
        .contact-icon {
            width: 20px;
            margin-right: 10px;
            color: #2f4880;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 12px;
        }
        .highlight {
            color: #2f4880;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Thank You for Contacting Us!</h1>
        <p>We've received your message and will get back to you soon</p>
    </div>
    
    <div class="content">
        <div class="message">
            <p>Dear <span class="highlight">{{ $contactData['full_name'] }}</span>,</p>
            
            <p>Thank you for reaching out to Prince IT Solution! We have successfully received your message regarding <strong>"{{ $contactData['subject'] }}"</strong>.</p>
            
            <p>As promised on our website, our team will review your inquiry and get back to you within <span class="highlight">24 hours</span>.</p>
            
            <p>Here's a summary of what you submitted:</p>
            <ul>
                <li><strong>Subject:</strong> {{ $contactData['subject'] }}</li>
                <li><strong>Message:</strong> {{ $contactData['message'] }}</li>
            </ul>
        </div>
        
        <div class="contact-details">
            <h3>Need immediate assistance?</h3>
            <p>If you need urgent help, you can reach us through:</p>
            
            <div class="contact-item">
                <span class="contact-icon">📞</span>
                <span><strong>Phone:</strong> +91 90237 96107</span>
            </div>
            
            <div class="contact-item">
                <span class="contact-icon">📧</span>
                <span><strong>Email:</strong> info@princeitsolution.com</span>
            </div>
            
            <div class="contact-item">
                <span class="contact-icon">📍</span>
                <span><strong>Address:</strong> 374, AR Mall, Mota Varachha, Surat, Gujarat 394101</span>
            </div>
        </div>
        
        <p>We look forward to helping you with your project!</p>
        
        <p>Best regards,<br>
        <strong>The Prince IT Solution Team</strong></p>
    </div>
    
    <div class="footer">
        <p>This is an automated confirmation email from Prince IT Solution.</p>
        <p>Time: {{ now()->format('F j, Y, g:i a') }}</p>
    </div>
</body>
</html>

