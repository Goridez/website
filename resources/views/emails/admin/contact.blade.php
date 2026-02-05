<!DOCTYPE html>
<html>
<head>
    <title>New Contact Message</title>
    <style type="text/css">
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f9f9f9;
        }
        .email-container {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        h2 {
            color: #2c3e50;
            margin-top: 0;
            font-size: 24px;
            border-bottom: 2px solid #f1f1f1;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .detail-row {
            margin-bottom: 15px;
        }
        .detail-label {
            font-weight: bold;
            color: #2c3e50;
            display: inline-block;
            width: 80px;
        }
        .message-content {
            background-color: #f8f9fa;
            padding: 15px;
            border-left: 3px solid #3498db;
            margin: 20px 0;
            border-radius: 0 4px 4px 0;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 14px;
            color: #7f8c8d;
            text-align: center;
        }
        .logo {
            text-align: center;
            margin-bottom: 20px;
        }
        .logo img {
            max-height: 50px;
        }
    </style>
</head>
<body>
    <div class="email-container">
         
        
        <h2>New Contact Message Received</h2>
        
        <div class="detail-row">
            <span class="detail-label">Name:</span>
            {{ $contact['first_name'] }} {{ $contact['last_name'] }}
        </div>
        
        <div class="detail-row">
            <span class="detail-label">Email:</span>
            <a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a>
        </div>
        
        <div class="detail-row">
            <span class="detail-label">Phone:</span>
            <a href="tel:{{ $contact['phone'] }}">{{ $contact['phone'] }}</a>
        </div>
        
        <div class="detail-row">
            <span class="detail-label">Message:</span>
        </div>
        
        <div class="message-content">
            {{ $contact['message'] }}
        </div>
        
        <div class="footer">
            <p>Please respond to this inquiry within 24 hours.</p>
            <p>© {{ date('Y') }} Goridez. All rights reserved.</p>
        </div>
    </div>
</body>
</html>