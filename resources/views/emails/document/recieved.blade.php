<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documents Received</title>
    <style>
                @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,600;0,700;1,400&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: sans-serif;
        }
       
        
        .email-container {
            max-width: 850px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }
         
        .header h1 {
            color: white;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }
        
        .header p {
            color: rgba(255,255,255,0.9);
            font-size: 16px;
            position: relative;
            z-index: 1;
        }
        
        .content {
            padding: 50px 40px;
            text-align: center;
        }
         
        
        .message {
            margin-bottom: 40px;
        }
        
        .message h2 {
            color: #1f2937;
            font-size: 24px;
            margin-bottom: 16px;
            font-weight: 600;
        }
        
        .message p {
            color: #6b7280;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 16px;
        }
        
        .info-box {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-left: 4px solid #4f46e5;
            padding: 20px;
            border-radius: 8px;
            margin: 30px 0;
            text-align: left;
        }
        
        .info-box h3 {
            color: #1f2937;
            font-size: 18px;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .info-box p {
            color: #4b5563;
            font-size: 14px;
            margin: 0;
        }
        
        .timeline {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 40px 0;
            gap: 20px;
        }
        
        .timeline-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            position: relative;
        }
        
        .timeline-step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 15px;
            right: -10px;
            width: 20px;
            height: 2px;
            background: #e5e7eb;
            z-index: 0;
        }
        
        .timeline-step.active::after {
            background: #4f46e5;
        }
        
        .timeline-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }
        
        .timeline-step.active .timeline-icon {
            background: #4f46e5;
            color: white;
        }
        
        .timeline-step:not(.active) .timeline-icon {
            background: #e5e7eb;
            color: #9ca3af;
        }
        
        .timeline-text {
            font-size: 12px;
            color: #6b7280;
            text-align: center;
        }
        
        .footer {
            background: #f9fafb;
            padding: 30px 40px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
        }
        
        .footer p {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 20px;
        }
        
        .contact-info {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #4b5563;
            font-size: 14px;
        }
        
        .contact-item svg {
            width: 16px;
            height: 16px;
            fill: #6b7280;
        }
        
        @media (max-width: 600px) {
            body {
                padding: 10px;
            }
            
            .content {
                padding: 30px 20px;
            }
            
            .header {
                padding: 30px 20px;
            }
            
            .footer {
                padding: 20px;
            }
            
            .timeline {
                flex-direction: column;
                gap: 15px;
            }
            
            .timeline-step::after {
                display: none;
            }
            
            .contact-info {
               display: flex;
               align-content: center;
               justify-content: center;
               margin: 10px;
            }
        }
    </style>
</head>
<body  style="font-family: 'Poppins', Arial, sans-serif; line-height: 1.6; margin: 0; padding: 0; background-color: #f5f5f5;">
    <div class="email-container">
        <div class="header">
             
            <h1>Document Received</h1>
            <p>Your submission has been successfully received</p>
        </div>
        
        <div class="content">
            <div class="checkmark">
                <svg viewBox="0 0 24 24">
                    <path d="M9,20.42L2.79,14.21L5.62,11.38L9,14.77L18.88,4.88L21.71,7.71L9,20.42Z"/>
                </svg>
            </div>
            
            <div class="message">
                <h2>Thank You!</h2>
                <p style="text-align: justify;">Your uploaded documents have been successfully received by our system. We appreciate you taking the time to submit the required documentation.Our team will carefully review your documents and reach out to you shortly with an update on your submission status.</p>
             
            </div>
            
            <div class="info-box">
                <h3>What happens next?</h3>
                <p>Our verification team will review your documents within 2-3 business days. You'll receive an email notification once the review is complete, regardless of the outcome.</p>
            </div>
            
            
        </div>
        
        <div class="footer text-center">
            <p>If you have any questions or concerns, please don't hesitate to contact our support team.</p>
            {{-- <div class="contact-info">
                <div class="contact-item">
                    <svg viewBox="0 0 24 24">
                        <path d="M20,4H4C2.89,4 2,4.89 2,6V18A2,2 0 0,0 4,20H20A2,2 0 0,0 22,18V6C22,4.89 21.1,4 20,4M20,8L12,13L4,8V6L12,11L20,6V8Z"/>
                    </svg>
                    contact@goridez.com
                </div>
                <div class="contact-item ">
                    <svg viewBox="0 0 24 24">
                        <path d="M6.62,10.79C8.06,13.62 10.38,15.94 13.21,17.38L15.41,15.18C15.69,14.9 16.08,14.82 16.43,14.93C17.55,15.3 18.75,15.5 20,15.5A1,1 0 0,1 21,16.5V20A1,1 0 0,1 20,21A17,17 0 0,1 3,4A1,1 0 0,1 4,3H7.5A1,1 0 0,1 8.5,4C8.5,5.25 8.7,6.45 9.07,7.57C9.18,7.92 9.1,8.31 8.82,8.59L6.62,10.79Z"/>
                    </svg>
                    +91 8761080440
                </div>
            </div> --}}
        </div>
    </div>
</body>
</html>