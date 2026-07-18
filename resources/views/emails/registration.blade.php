<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مرحباً بك في Style Masr</title>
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
        .welcome {
            font-size: 24px;
            color: #1A1A1A;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .message {
            color: #6B6B6B;
            line-height: 1.8;
            font-size: 16px;
            margin-bottom: 30px;
        }
        .info-box {
            background-color: #FFF9EC;
            border: 2px solid #C9A84C;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .info-box h3 {
            color: #C9A84C;
            margin: 0 0 10px 0;
            font-size: 18px;
        }
        .info-box p {
            color: #6B6B6B;
            margin: 0;
            font-size: 14px;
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
        .social-links {
            margin-top: 20px;
        }
        .social-links a {
            display: inline-block;
            margin: 0 10px;
            color: #ffffff;
            text-decoration: none;
            font-size: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="logo">Style <span>Masr</span></h1>
        </div>
        
        <div class="content">
            <h2 class="welcome">مرحباً {{ $name }}! 👋</h2>
            
            <p class="message">
                يسعدنا أن تنضمي إلى عائلة <strong>Style Masr</strong>. تم إنشاء حسابك بنجاح!
            </p>
            
            <div class="info-box">
                <h3>📧 تفاصيل حسابك:</h3>
                <p>
                    <strong>البريد الإلكتروني:</strong> {{ $email }}<br>
                    @if(isset($phone))
                    <strong>رقم الهاتف:</strong> {{ $phone }}
                    @endif
                </p>
            </div>
            
            <p class="message">
                الآن يمكنك الاستمتاع بتجربة تسوق فريدة مع أحدث صيحات الموضة والأزياء العصرية. اكتشفي مجموعتنا المميزة من الملابس والإكسسوارات بأسعار مناسبة.
            </p>
            
            <p class="message">
                💡 <strong>نصيحة:</strong> أكملي ملفك الشخصي للحصول على تجربة تسوق مخصصة وعروض حصرية!
            </p>
            
            <div style="text-align: center;">
                <a href="{{ $url }}" class="button">تسوقي الآن</a>
            </div>
            
            <p class="message" style="font-size: 14px; color: #999;">
                إذا لم تقومي بإنشاء هذا الحساب، يرجى تجاهل هذا البريد الإلكتروني.
            </p>
        </div>
        
        <div class="footer">
            <p>© {{ date('Y') }} Style Masr. جميع الحقوق محفوظة.</p>
            <div class="social-links">
                <a href="#">📘</a>
                <a href="#">📸</a>
                <a href="#">🐦</a>
            </div>
            <p style="margin-top: 20px; font-size: 12px;">
                <a href="#">سياسة الخصوصية</a> | 
                <a href="#">الشروط والأحكام</a>
            </p>
        </div>
    </div>
</body>
</html>
