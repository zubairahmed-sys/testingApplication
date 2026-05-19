<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment reminder</title>
</head>
<body style="font-family: Arial, sans-serif; color: #0f172a; line-height: 1.6;">
    <h2 style="margin: 0 0 12px;">
        @if ($daysRemaining === 0)
            Enrollment closes today
        @else
            {{ $daysRemaining }} day{{ $daysRemaining === 1 ? '' : 's' }} left to complete enrollment
        @endif
    </h2>
    <p>Hello {{ $employeeName }},</p>
    <p>
        This is a reminder to complete your benefits enrollment for <strong>{{ $employerName }}</strong>.
        Open enrollment ends on <strong>{{ $closesOnLabel }}</strong>.
    </p>
    <p style="margin: 20px 0;">
        <a href="{{ $enrollmentUrl }}" style="display: inline-block; background: #4f46e5; color: #fff; text-decoration: none; padding: 10px 18px; border-radius: 8px; font-weight: 600;">
            Continue enrollment
        </a>
    </p>
    <p style="font-size: 13px; color: #64748b;">If the button does not work, copy and paste this link into your browser:<br>{{ $enrollmentUrl }}</p>
</body>
</html>
