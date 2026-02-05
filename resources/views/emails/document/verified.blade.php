<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Verification Complete - Goridez</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,600;0,700;1,400&display=swap');
    </style>
</head>
<body style="font-family: 'Poppins', Arial, sans-serif; line-height: 1.6; margin: 0; padding: 0; background-color: #f5f5f5;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <table width="600" cellpadding="0" cellspacing="0" style="background: #ffffff; border-radius: 5px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                    <!-- Header -->
                    <tr>
                        <td style="background: #22c55e; color: #ffffff; padding: 22px; text-align: center; border-radius: 5px 5px 0 0;">
                            <h1 style="margin: 0; font-size: 22px; font-weight: 600;">Document Verification Complete</h1>
                        </td>
                    </tr>
                    <!-- Content -->
                    <tr>
                        <td style="padding: 25px;">
                            <div style="text-align: center; margin-bottom: 20px;">
                                <span style="display: inline-block; background: #dcfce7; color: #22c55e; width: 60px; height: 60px; line-height: 60px; border-radius: 50%; font-size: 28px;">✓</span>
                            </div>
                            
                            <h2 style="color: #333333; margin-top: 0; font-weight: 600; font-size: 18px;">Dear {{$user->first_name}},</h2>
                            <p style="color: #555555; margin-bottom: 15px;">We're pleased to inform you that your document submission has been successfully verified by our security team.</p>
                            
                            <div style="background-color: #f0fdf4; padding: 16px; border-radius: 4px; margin: 20px 0; border: 1px solid #bbf7d0;">
                                <h3 style="color: #22c55e; margin-top: 0; font-size: 16px; font-weight: 600;">What this means for you:</h3>
                                <ul style="margin: 8px 0 0 0; padding-left: 20px; color: #555555;">
                                    <li style="margin-bottom: 6px;">Full access to all platform features</li>
                                    <li style="margin-bottom: 6px;">Faster booking approvals</li>
                                    <li>Enhanced account security</li>
                                </ul>
                            </div>
                            
                            <p style="color: #555555; margin-bottom: 20px;">Thank you for completing this important security step. Your account is now fully activated.</p>
                            
                            <div style="text-align: center; margin-top: 25px;">
                                <a href="{{route('dashboard')}}" style="display: inline-block; background: #22c55e; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 4px; font-weight: 600; font-size: 14px;">Access Your Account</a>
                            </div>
                            
                            <p style="color: #777777; font-size: 13px; margin-top: 25px; border-top: 1px solid #eee; padding-top: 15px;">
                                Having trouble? Contact our support team at <a href="mailto:support@goridez.com" style="color: #22c55e;">support@goridez.com</a>.
                            </p>
                        </td>
                    </tr>
                    <!-- Footer -->
                    <tr>
                        <td style="background: #333333; color: #ffffff; padding: 16px; text-align: center; border-radius: 0 0 5px 5px; font-size: 12px; line-height: 1.5;">
                            <p style="margin: 0;">Goridez Verification Team</p>
                            <p style="margin: 5px 0 0; font-size: 11px;">© {{date('Y')}} Goridez. All rights reserved.</p>
                            
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>