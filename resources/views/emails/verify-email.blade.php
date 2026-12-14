<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify Your Email</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f8fafc; color: #0f172a; margin: 0; padding: 24px;">
    <div style="max-width: 540px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden;">
        <div style="background: #059669; color: #ffffff; padding: 20px 24px;">
            <p style="margin: 0; font-size: 12px; letter-spacing: 0.08em; text-transform: uppercase;">Traveler Account Verification</p>
            <h1 style="margin: 6px 0 0; font-size: 20px;">Verify your email address</h1>
        </div>
        <div style="padding: 24px; font-size: 14px; line-height: 1.6;">
            <p style="margin-top: 0;">Hello <strong>{{ $user->name }}</strong>,</p>
            <p>Thank you for registering with Traveler. Please click the button below to verify your email address and activate your account:</p>

            <p style="margin: 24px 0; text-align: center;">
                <a href="{{ $verificationUrl }}" style="display: inline-block; background: #059669; color: #ffffff; text-decoration: none; font-weight: 700; padding: 12px 24px; border-radius: 10px;">
                    Verify Email Address
                </a>
            </p>

            <p style="font-size: 12px; color: #64748b;">This link expires in 24 hours. If you did not create an account, you can safely ignore this email.</p>
        </div>
    </div>
</body>
</html>
