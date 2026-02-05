<!DOCTYPE html>
<html>
<head>
    <title>New Booking Notification</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #f8f9fa; padding: 15px; text-align: center; }
        .content { padding: 20px; }
        .detail-row { margin-bottom: 10px; }
        .detail-label { font-weight: bold; display: inline-block; width: 120px; }
        .footer { margin-top: 20px; padding-top: 10px; border-top: 1px solid #eee; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>New Booking Received</h2>
        </div>
        
        <div class="content">
            <div class="detail-row">
                <span class="detail-label">Booking PNR:</span>
                {{ $booking['booking_pnr'] }}
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Customer:</span>
                {{ $user['first_name'] }} {{ $user['last_name'] }}
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Email:</span>
                <a href="mailto:{{ $user['email'] }}">{{ $user['email'] }}</a>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Trip Dates:</span>
                {{ $trip_duration }}
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Amount:</span>
                ₹{{ number_format($amount, 2) }}
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Order ID:</span>
                {{ $order_id }}
            </div>
        </div>
        
        <div class="footer">
            <p>Please review this booking in the admin panel.</p>
            <p>This is an automated notification. Please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>