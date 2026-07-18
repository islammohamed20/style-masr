<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>استعادة كلمة المرور - Style Masr</title>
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
        .icon {
            text-align: center;
            font-size: 60px;
            margin-bottom: 20px;
        }
        .title {
            font-size: 24px;
            color: #1A1A1A;
            margin-bottom: 20px;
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
        .button {
            display: inline-block;
            background-color: #C9A84C;
            color: #ffffff;
            padding: 15px 40px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            font-size: 16px;
            margin: 20px 0;
        }
        .button:hover {
            background-color: #A88A3A;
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
            <div class="icon">🔐</div>
            
            <h2 class="title">استعادة كلمة المرور</h2>
            
            <p class="message">
                استلمنا طلباً لاستعادة كلمة المرور لحسابك في <strong>Style Masr</strong>.
            </p>
            
            <p class="message">
                اضغطي على الزر أدناه لإنشاء كلمة مرور جديدة:
            </p>
            
            <div style="text-align: center;">
                <a href="{{ $url }}" class="button">إعادة تعيين كلمة المرور</a>
            </div>
            
            <div class="warning-box">
                <p>
                    ⚠️ <strong>هذا الرابط صالح لمدة 60 دقيقة فقط.</strong><br>
                    إذا لم تقومي بطلب استعادة كلمة المرور، يرجى تجاهل هذا البريد الإلكتروني.
                </p>
            </div>
            
            <p class="message" style="font-size: 14px; color: #999;">
                إذا واجهتِ أي مشكلة، يرجى التواصل معنا عبر البريد الإلكتروني: info@stylemasr.com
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
