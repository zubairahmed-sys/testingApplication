<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment received</title>
</head>
<body style="font-family: Arial, sans-serif; color: #0f172a; line-height: 1.6;">
    <h2 style="margin: 0 0 12px;">We received your enrollment</h2>
    <p>Hello {{ $employeeName }},</p>
    <p>
        Thank you — your enrollment submission for <strong>{{ $employerName }}</strong> has been received.
    </p>
    @if (!empty($coverageEffectiveLabel))
        <p>
            <strong>Coverage effective date:</strong> {{ $coverageEffectiveLabel }}
        </p>
    @endif
    <p style="margin: 20px 0;">
        <a href="{{ $enrollmentViewUrl }}" style="display: inline-block; background: #4f46e5; color: #fff; text-decoration: none; padding: 10px 18px; border-radius: 8px; font-weight: 600;">
            View enrollment summary
        </a>
    </p>
    <p style="font-size: 13px; color: #64748b;">If the button does not work, copy and paste this link into your browser:<br>{{ $enrollmentViewUrl }}</p>
</body>
</html>
