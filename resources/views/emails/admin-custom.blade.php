<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f5f5f5; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #1a1a1a; color: #d4a853; text-align: center; padding: 30px; }
        .header h1 { margin: 0; font-size: 24px; }
        .body { background: #ffffff; padding: 30px; line-height: 1.8; color: #333; }
        .footer { background: #1a1a1a; color: #999; text-align: center; padding: 15px; font-size: 12px; }
        @media (prefers-color-scheme: dark) {
            .body { background: #ffffff; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Style Masr</h1>
        </div>
        <div class="body">
            @if($recipientName)
                <p>عزيزي/عزيزتي {{ $recipientName }}،</p>
            @endif
            {!! nl2br(e($mailBody)) !!}
            <p style="margin-top: 20px;">مع تحيات،<br><strong>فريق Style Masr</strong></p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} Style Masr. جميع الحقوق محفوظة.
        </div>
    </div>
</body>
</html>
