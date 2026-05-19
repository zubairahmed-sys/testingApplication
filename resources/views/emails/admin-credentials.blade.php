<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your MEMS Admin Credentials</title>
    <style>
        body { font-family: Arial, sans-serif; color: #0f172a; line-height: 1.6; margin: 0; padding: 0; background-color: #f1f5f9; }
        .wrapper { max-width: 560px; margin: 40px auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        .header { background-color: #1e293b; padding: 28px 32px; }
        .header h1 { color: #ffffff; margin: 0; font-size: 20px; font-weight: 700; letter-spacing: 0.5px; }
        .header p { color: #94a3b8; margin: 4px 0 0; font-size: 13px; }
        .body { padding: 28px 32px; }
        .greeting { font-size: 15px; color: #0f172a; margin-bottom: 16px; }
        .intro { font-size: 14px; color: #475569; margin-bottom: 24px; }
        .creds-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px 20px; margin-bottom: 24px; }
        .creds-box table { width: 100%; border-collapse: collapse; font-size: 14px; }
        .creds-box td { padding: 6px 0; }
        .creds-box td:first-child { color: #64748b; width: 100px; font-weight: 600; }
        .creds-box td:last-child { color: #0f172a; font-family: monospace; font-size: 13px; word-break: break-all; }
        .btn { display: inline-block; margin-top: 8px; background-color: #1e293b; color: #ffffff !important; text-decoration: none; padding: 10px 22px; border-radius: 8px; font-size: 14px; font-weight: 600; }
        .note { margin-top: 20px; font-size: 12px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 16px; }
        .footer { padding: 16px 32px; background: #f8fafc; border-top: 1px solid #e2e8f0; font-size: 12px; color: #94a3b8; text-align: center; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <h1>MEMS Benefits</h1>
            <p>Admin Portal Access</p>
        </div>
        <div class="body">
            <p class="greeting">Hello {{ $adminName }},</p>
            <p class="intro">
                You have been added as an <strong>Administrator</strong> on the MEMS Benefits platform
                by <strong>{{ $createdByName }}</strong>. Use the credentials below to sign in and get started.
            </p>

            <div class="creds-box">
                <table>
                    <tr>
                        <td>Email</td>
                        <td>{{ $adminEmail }}</td>
                    </tr>
                    <tr>
                        <td>Password</td>
                        <td>{{ $plainPassword }}</td>
                    </tr>
                </table>
            </div>

            <a class="btn" href="{{ $loginUrl }}">Sign in to Admin Portal</a>

            <p class="note">
                For security, please change your password immediately after your first login.
                Keep these credentials confidential and do not share them with anyone.
            </p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} MEMS Benefits. All rights reserved.
        </div>
    </div>
</body>
</html>
