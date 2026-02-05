<!DOCTYPE html>
<html>
<head>
    <title>New Document Uploaded</title>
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
            width: 120px;
        }
        .action-button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #3498db;
            color: white !important;
            text-decoration: none;
            border-radius: 4px;
            margin: 20px 0;
            font-weight: bold;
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
        .user-info {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        
        
        <h2>New Document Uploaded</h2>
        
        <div class="user-info">
            <div class="detail-row">
                <span class="detail-label">User Name:</span>
                {{ $user['first_name'] }} {{ $user['last_name'] }}
            </div>
            <div class="detail-row">
                <span class="detail-label">User Email:</span>
                <a href="mailto:{{ $user['email'] }}">{{ $user['email'] }}</a>
            </div>
            <div class="detail-row">
                <span class="detail-label">Upload Time:</span>
                {{ date('F j, Y, g:i a') }}
            </div>
        </div>
         
        <div class="detail-row">
            <span class="detail-label">Notes:</span>
            {{ $document['notes'] ?? 'No additional notes provided' }}
        </div>
        
        <div style="text-align: center;">
            <a href="https://www.goridez.com/admin/users" class="action-button">Review Document in Admin Panel</a>
        </div>
        
         
    </div>
</body>
</html>