<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking Confirmation</title>
     <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
     <link href="https://fonts.googleapis.com/css2?family=Funnel+Display:wght@300..800&display=swap" rel="stylesheet">
   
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
            background-color: #00bc7d;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
            font-family: "Funnel Display", sans-serif;
        }
        .content {
            background-color: #f9f9f9;
            padding: 20px;
            border: 1px solid #ddd;
            font-family: "Be Vietnam Pro", sans-serif;
        }
        .booking-details {
            background-color: white;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .detail-label {
            font-weight: bold;
            color: #555;
        }
        .detail-value {
            color: #333;
        }
        .footer {
            background-color: #333;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 0 0 5px 5px;
            font-size: 12px;
        }
        .success-badge {
            background-color: #00bc7d;
            color: white;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎉 Booking Confirmed!</h1>
        <p>Thank you for your booking</p>
    </div>

    <div class="content">
        <p>Dear {{ $user['first_name'] }} {{ $user['last_name'] }},</p>
        
        <p>Great news! Your booking has been confirmed successfully. Please find your booking details below and attached PDF confirmation.</p>

        <div class="booking-details">
            <h3>Booking Details</h3>
            
            <div class="detail-row">
                <span class="detail-label">PNR:</span>
                <span class="detail-value" style="margin-left:5px;"><strong>{{ $booking['booking_pnr'] }}</strong></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Order ID:</span>
                <span class="detail-value" style="margin-left:5px;">{{ $order_id }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Trip Duration:</span>
                <span class="detail-value" style="margin-left:5px;">  {{ $formatted_start_trip }} - {{ $formatted_end_trip }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Amount Paid:</span>
                <span class="detail-value" style="margin-left:5px;"><strong>₹{{ number_format($amount, 2) }}</strong></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Payment Mode:</span>
                <span class="detail-value" style="margin-left:5px;">Online Payment</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Status:</span>
                <span class="detail-value" style="margin-left:5px;"><span class="success-badge">Confirmed</span></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Contact:</span>
                <span class="detail-value" style="margin-left:5px;">+{{ $booking['phone_code'] }} {{ $booking['phone'] }}</span>
            </div>
        </div>

        <div style="background-color: #e7f3ff; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <h4 style="margin-top: 0; color: #0066cc;">📎 PDF Attachment</h4>
            <p>Your detailed booking confirmation is attached as a PDF file. Please save it for your records and present it when required.</p>
        </div>

        <div style="background-color: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;">
            <h4 style="margin-top: 0; color: #856404;">Important Notes:</h4>
            <ul style="margin-bottom: 0;">
                <li>Please keep your PNR number safe for future reference</li>
                <li>Contact us if you need to make any changes to your booking</li>
                <li>Arrive at the pickup location 15 minutes before scheduled time</li>
            </ul>
        </div>

        <p>If you have any questions or need assistance, feel free to contact our support team.</p>
        
        <p>Thank you for choosing our service!</p>
        
        <p>Best regards,<br>
        <strong>Goridez</strong></p>
    </div>

    <div class="footer">
        <p>&copy; {{ date('Y') }} Goridez. All rights reserved.</p>
        <p>This is an automated email. Please do not reply to this email.</p>
    </div>
</body>
</html>