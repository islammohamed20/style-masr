<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>أهلاً وسهلاً بك في Style Masr</title>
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
            background: linear-gradient(135deg, #C9A84C 0%, #A88A3A 100%);
            padding: 40px 30px;
            text-align: center;
        }
        .logo {
            font-size: 32px;
            font-weight: bold;
            color: #ffffff;
            margin: 0 0 10px 0;
        }
        .logo span {
            color: #1A1A1A;
        }
        .tagline {
            color: #ffffff;
            font-size: 16px;
            margin: 0;
            opacity: 0.9;
        }
        .content {
            padding: 40px 30px;
        }
        .welcome-title {
            font-size: 28px;
            color: #1A1A1A;
            margin-bottom: 15px;
            font-weight: bold;
            text-align: center;
        }
        .subtitle {
            font-size: 18px;
            color: #C9A84C;
            margin-bottom: 30px;
            text-align: center;
            font-weight: 600;
        }
        .message {
            color: #6B6B6B;
            line-height: 1.8;
            font-size: 16px;
            margin-bottom: 25px;
        }
        .features {
            display: flex;
            justify-content: space-around;
            margin: 30px 0;
            flex-wrap: wrap;
        }
        .feature {
            text-align: center;
            padding: 15px;
            flex: 1;
            min-width: 120px;
        }
        .feature-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }
        .feature-title {
            font-size: 14px;
            font-weight: bold;
            color: #1A1A1A;
            margin-bottom: 5px;
        }
        .feature-desc {
            font-size: 12px;
            color: #6B6B6B;
        }
        .discount-box {
            background: linear-gradient(135deg, #1A1A1A 0%, #2d2d2d 100%);
            color: #ffffff;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            margin: 30px 0;
        }
        .discount-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .discount-code {
            font-size: 28px;
            font-weight: bold;
            color: #C9A84C;
            letter-spacing: 2px;
            margin: 15px 0;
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
            <p class="tagline">شباكة مصرية، بجودة عالمية</p>
        </div>
        
        <div class="content">
            <h2 class="welcome-title">أهلاً وسهلاً بك {{ $name }}! 🎉</h2>
            <p class="subtitle">ابدئي رحلتك في عالم الأناقة</p>
            
            <p class="message">
                يسعدنا جداً انضمامك لعائلة <strong>Style Masr</strong>. نحن ملتزمون بتقديم أفضل تجربة تسوق لك مع أحدث صيحات الموضة والأزياء العصرية.
            </p>
            
            <div class="features">
                <div class="feature">
                    <div class="feature-icon">👗</div>
                    <div class="feature-title">أزياء عصرية</div>
                    <div class="feature-desc">أحدث الصيحات</div>
                </div>
                <div class="feature">
                    <div class="feature-icon">🚚</div>
                    <div class="feature-title">شحن سريع</div>
                    <div class="feature-desc">توصيل لجميع المحافظات</div>
                </div>
                <div class="feature">
                    <div class="feature-icon">💳</div>
                    <div class="feature-title">دفع آمن</div>
                    <div class="feature-desc">طرق دفع متعددة</div>
                </div>
                <div class="feature">
                    <div class="feature-icon">🎁</div>
                    <div class="feature-title">عروض حصرية</div>
                    <div class="feature-desc">خصومات خاصة</div>
                </div>
            </div>
            
            <div class="discount-box">
                <div class="discount-title">🎁 خصم خاص بك!</div>
                <p>استخدمي هذا الكود للحصول على خصم 15% على أول طلب لك</p>
                <div class="discount-code">WELCOME15</div>
                <p style="font-size: 12px; opacity: 0.8;">*صالح لمدة 7 أيام</p>
            </div>
            
            <p class="message">
                💡 <strong>نصائح لتجربة أفضل:</strong>
            </p>
            <ul style="color: #6B6B6B; line-height: 2; font-size: 15px; margin-bottom: 25px;">
                <li>أكملي ملفك الشخصي للحصول على توصيات مخصصة</li>
                <li>تابعينا على وسائل التواصل الاجتماعي لآخر العروض</li>
                <li>اشتركي في النشرة البريدية للحصول على خصومات حصرية</li>
            </ul>
            
            <div style="text-align: center;">
                <a href="{{ $url }}" class="button">ابدئي التسوق الآن</a>
            </div>
        </div>
        
        <div class="footer">
            <p>© {{ date('Y') }} Style Masr. جميع الحقوق محفوظة.</p>
            <div class="social-links">
                <a href="#">📘</a>
                <a href="#">📸</a>
                <a href="#">🐦</a>
                <a href="#">📱</a>
            </div>
            <p style="margin-top: 20px; font-size: 12px;">
                <a href="#">سياسة الخصوصية</a> | 
                <a href="#">الشروط والأحكام</a> | 
                <a href="#">اتصل بنا</a>
            </p>
        </div>
    </div>
</body>
</html>
