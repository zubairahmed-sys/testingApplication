<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login OTP</title>
</head>
<body style="font-family: Arial, sans-serif; color: #0f172a; line-height: 1.6;">
    <h2 style="margin: 0 0 12px;">{{ $roleLabel }} Login Verification</h2>
    <p>Hello {{ $recipientName }},</p>
    <p>Your one-time verification code is:</p>
    <p style="font-size: 28px; letter-spacing: 4px; font-weight: bold; margin: 8px 0 16px;">{{ $otpCode }}</p>
    <p>This code expires in {{ $expiresInMinutes }} minutes.</p>
    <p>If you did not try to log in, please ignore this email.</p>
</body>
</html>
