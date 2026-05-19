<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Credentials</title>
</head>
<body style="font-family: Arial, sans-serif; color: #0f172a; line-height: 1.6;">
    <h2 style="margin: 0 0 12px;">Client Portal Access</h2>
    <p>Hello {{ $clientName }},</p>

    <p>Your client account has been created. Use the credentials below to sign in:</p>

    <p>
        <strong>Email:</strong> {{ $clientEmail }}<br>
        <strong>Password:</strong> {{ $plainPassword }}
    </p>

    <p>
        <strong>Login URL:</strong>
        <a href="{{ $loginUrl }}">{{ $loginUrl }}</a>
    </p>

    <p>Please change your password after your first login.</p>
</body>
</html>
