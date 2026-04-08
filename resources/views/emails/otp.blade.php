<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="font-family: ui-sans-serif, system-ui, sans-serif; line-height: 1.6; color: #0f172a; background: #f8fafc; padding: 24px;">
    <div style="max-width: 480px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 32px; border: 1px solid #e2e8f0;">
        <h1 style="font-size: 18px; margin: 0 0 16px;">{{ $heading }}</h1>
        <p style="margin: 0 0 16px;">Your one-time code is:</p>
        <p style="font-size: 28px; font-weight: 700; letter-spacing: 0.25em; margin: 0 0 16px;">{{ $otpCode }}</p>
        <p style="margin: 0; font-size: 14px; color: #64748b;">This code expires in 5 minutes. If you did not request it, you can ignore this email.</p>
    </div>
</body>
</html>
