<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password - Goridez</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,600;0,700;1,400&display=swap');
    </style>
</head>
<body style="font-family: 'Poppins', Arial, sans-serif; line-height: 1.6; margin: 0; padding: 0; background-color: #f5f5f5;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <table width="600" cellpadding="0" cellspacing="0" style="background: #ffffff; border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <!-- Header -->
                    <tr>
                        <td style="background: #3b82f6; color: #ffffff; padding: 20px; text-align: center; border-radius: 5px 5px 0 0;">
                            <div style="margin-bottom: 8px;">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle;">
                                    <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <h1 style="margin: 0; font-size: 22px; font-weight: 600;">Password Reset Request</h1>
                        </td>
                    </tr>
                    <!-- Content -->
                    <tr>
                        <td style="padding: 25px;">
                            <h2 style="color: #333333; margin-top: 0; font-weight: 600; font-size: 18px;">Hello {{$user->first_name}},</h2>
                            <p style="color: #555555; margin-bottom: 15px;">We received a request to reset your password for your Goridez account. If you didn't make this request, please ignore this email.</p>
                            
                            <div style="background-color: #f0f9ff; padding: 16px; border-radius: 8px; margin: 20px 0; border: 1px solid #bae6fd; border-left: 4px solid #3b82f6;">
                                <div style="display: flex; align-items: center; margin-bottom: 8px;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2" style="margin-right: 8px; vertical-align: middle;">
                                        <circle cx="12" cy="12" r="10"/>
                                        <path d="M12 16v-4"/>
                                        <path d="M12 8h.01"/>
                                    </svg>
                                    <h3 style="color: #1e40af; margin: 0; font-size: 16px; font-weight: 600;">Security Notice</h3>
                                </div>
                                <p style="margin: 0; color: #1e40af; font-size: 14px;">This password reset link is valid for only 60 minutes for security purposes. Please reset your password as soon as possible.</p>
                            </div>
                            
                            <p style="color: #555555; margin-bottom: 20px;">Click the button below to reset your password:</p>
                            
                            <div style="text-align: center; margin-top: 25px;">
                                <a href="{{route('password.reset', $code)}}" style="display: inline-block; background: #3b82f6; color: #ffffff; padding: 14px 28px; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 16px; box-shadow: 0 2px 4px rgba(59, 130, 246, 0.3); transition: all 0.2s ease;">Reset Password</a>
                            </div>
                            
                            <div style="background-color: #f9fafb; padding: 16px; border-radius: 8px; margin: 25px 0; border: 1px solid #e5e7eb;">
                                <p style="color: #374151; margin: 0; font-size: 14px; font-weight: 600; margin-bottom: 8px;">Having trouble with the button?</p>
                                <p style="color: #6b7280; margin: 0; font-size: 13px;">Copy and paste this URL into your browser:</p>
                                <p style="color: #3b82f6; margin: 8px 0 0 0; font-size: 12px; word-break: break-all; background: #ffffff; padding: 8px; border: 1px solid #d1d5db; border-radius: 4px;">{{route('password.reset', $code)}}</p>
                            </div>
                            
                            <div style="background-color: #fef3c7; padding: 16px; border-radius: 8px; margin: 20px 0; border: 1px solid #fde68a; border-left: 4px solid #f59e0b;">
                                <div style="display: flex; align-items: center; margin-bottom: 8px;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" style="margin-right: 8px; vertical-align: middle;">
                                        <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                        <line x1="12" y1="9" x2="12" y2="13"/>
                                        <line x1="12" y1="17" x2="12.01" y2="17"/>
                                    </svg>
                                    <h4 style="color: #92400e; margin: 0; font-size: 14px; font-weight: 600;">Important Security Tips</h4>
                                </div>
                                <ul style="margin: 0; padding-left: 20px; color: #92400e; font-size: 13px;">
                                    <li style="margin-bottom: 4px;">Never share this email with anyone</li>
                                    <li style="margin-bottom: 4px;">Always verify the sender before clicking links</li>
                                    <li>Use a strong, unique password for your account</li>
                                </ul>
                            </div>
                            
                            <p style="color: #777777; font-size: 13px; margin-top: 25px; border-top: 1px solid #eee; padding-top: 15px;">
                                If you didn't request this password reset or need assistance, please contact our support team at <a href="mailto:support@goridez.com" style="color: #3b82f6; text-decoration: none;">support@goridez.com</a> immediately.
                            </p>
                        </td>
                    </tr>
                    <!-- Footer -->
                    <tr>
                        <td style="background: #333333; color: #ffffff; padding: 16px; text-align: center; border-radius: 0 0 5px 5px; font-size: 12px; line-height: 1.5;">
                            <p style="margin: 0; font-weight: 600;">Stay secure with Goridez</p>
                            <p style="margin: 5px 0 0; font-size: 11px; opacity: 0.8;">© {{date('Y')}} Goridez. All rights reserved.</p>
                            <p style="margin: 5px 0 0; font-size: 11px; opacity: 0.6;">This is an automated email, please do not reply directly to this message.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>