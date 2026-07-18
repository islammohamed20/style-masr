<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رمز التحقق - Style Masr</title>
    <style>
        body {
            font-family: 'Cairo', Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #1A1A1A 0%, #2d2d2d 100%);
            padding: 30px;
            text-align: center;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #ffffff;
            margin: 0;
        }
        .logo span {
            color: #C9A84C;
        }
        .content {
            padding: 40px 30px;
        }
        .otp-icon {
            text-align: center;
            font-size: 60px;
            margin-bottom: 20px;
        }
        .title {
            font-size: 24px;
            color: #1A1A1A;
            margin-bottom: 15px;
            font-weight: bold;
            text-align: center;
        }
        .message {
            color: #6B6B6B;
            line-height: 1.8;
            font-size: 16px;
            margin-bottom: 30px;
            text-align: center;
        }
        .otp-box {
            background: linear-gradient(135deg, #C9A84C 0%, #A88A3A 100%);
            color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            margin: 30px 0;
        }
        .otp-title {
            font-size: 16px;
            margin-bottom: 10px;
            opacity: 0.9;
        }
        .otp-code {
            font-size: 48px;
            font-weight: bold;
            letter-spacing: 8px;
            margin: 15px 0;
            color: #ffffff;
        }
        .warning-box {
            background-color: #FFF3CD;
            border: 2px solid #FFC107;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .warning-box p {
            color: #856404;
            margin: 0;
            font-size: 14px;
            line-height: 1.6;
        }
        .info-box {
            background-color: #E3F2FD;
            border: 2px solid #2196F3;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .info-box h3 {
            color: #1976D2;
            margin: 0 0 10px 0;
            font-size: 16px;
        }
        .info-box p {
            color: #6B6B6B;
            margin: 0;
            font-size: 14px;
            line-height: 1.6;
        }
        .footer {
            background-color: #1A1A1A;
            color: #ffffff;
            padding: 30px;
            text-align: center;
            font-size: 14px;
        }
        .footer a {
            color: #C9A84C;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="logo">Style <span>Masr</span></h1>
        </div>
        
        <div class="content">
            <div class="otp-icon">🔐</div>
            
            <h2 class="title">رمز التحقق الخاص بك</h2>
            
            <p class="message">
                استلمتِ طلباً للتحقق من هويتك في <strong>Style Masr</strong>.
            </p>
            
            <div class="otp-box">
                <div class="otp-title">رمز التحقق الخاص بك هو:</div>
                <div class="otp-code">{{ $otp }}</div>
                <p style="font-size: 14px; opacity: 0.9;">صالح لمدة 10 دقائق</p>
            </div>
            
            <p class="message">
                استخدمي هذا الرمز لإكمال عملية {{ $type == 'registration' ? 'التسجيل' : 'تسجيل الدخول' }}.
            </p>
            
            <div class="info-box">
                <h3>🛡️ لماذا نرسل هذا الرمز؟</h3>
                <p>
                    هذه الخطوة الإضافية لحماية حسابك والتأكد من أنك من تحاول إتمام العملية. نحن نحرص على أمان بياناتك وخصوصيتك.
                </p>
            </div>
            
            <div class="warning-box">
                <p>
                    ⚠️ <strong>تنبيه هام:</strong><br>
                    - لا تشاركي هذا الرمز مع أي شخص<br>
                    - فريق Style Masr لن يطلب منك أبداً إرسال هذا الرمز<br>
                    - إذا لم تقومي بطلب هذا الرمز، يرجى تجاهل هذا البريد الإلكتروني
                </p>
            </div>
            
            <p class="message" style="font-size: 14px; color: #999;">
                إذا واجهتِ أي مشكلة أو كان لديكِ أي استفسار، يرجى التواصل معنا عبر البريد الإلكتروني: info@stylemasr.com
            </p>
        </div>
        
        <div class="footer">
            <p>© {{ date('Y') }} Style Masr. جميع الحقوق محفوظة.</p>
            <p style="margin-top: 10px; font-size: 12px;">
                <a href="#">سياسة الخصوصية</a> | 
                <a href="#">الشروط والأحكام</a>
            </p>
        </div>
    </div>
</body>
</html>
