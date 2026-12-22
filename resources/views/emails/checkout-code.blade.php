@php $rtl = app()->getLocale() === 'ar'; @endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width"></head>
<body style="margin:0;background:#F7F4EF;font-family:Tahoma,Arial,sans-serif;color:#111111;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:32px 16px;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:480px;background:#ffffff;border:1px solid #E6E1D9;">
        <tr><td align="center" style="padding:28px 24px 0;font-family:Georgia,serif;font-size:22px;letter-spacing:3px;" dir="ltr">STYLE MASR</td></tr>
        <tr><td align="center" style="padding:24px 24px 0;font-size:20px;">{{ __('messages.ui.co_mail_title') }}</td></tr>
        <tr><td align="center" style="padding:20px 24px;"><span dir="ltr" style="display:inline-block;border:1px solid #111111;padding:14px 22px;font-size:30px;letter-spacing:8px;font-weight:bold;">{{ $otp }}</span></td></tr>
        <tr><td align="center" style="padding:0 24px;font-size:15px;line-height:1.7;">{{ __('messages.ui.co_mail_text') }}</td></tr>
        <tr><td align="center" style="padding:20px 24px 28px;font-size:13px;line-height:1.7;color:#6B655D;">{{ __('messages.ui.co_mail_ignore') }}</td></tr>
    </table>
</td></tr></table>
</body>
</html>
