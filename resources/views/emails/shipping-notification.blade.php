<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تم شحن طلبك - Style Masr</title>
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
            color: #1A1A1A;
        }
        .content {
            padding: 40px 30px;
        }
        .shipping-icon {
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
        .order-number {
            text-align: center;
            font-size: 18px;
            color: #C9A84C;
            font-weight: bold;
            margin-bottom: 30px;
        }
        .message {
            color: #6B6B6B;
            line-height: 1.8;
            font-size: 16px;
            margin-bottom: 30px;
        }
        .tracking-box {
            background-color: #1A1A1A;
            color: #ffffff;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            margin: 30px 0;
        }
        .tracking-title {
            font-size: 16px;
            margin-bottom: 10px;
            opacity: 0.9;
        }
        .tracking-number {
            font-size: 24px;
            font-weight: bold;
            color: #C9A84C;
            letter-spacing: 1px;
            margin: 15px 0;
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
            font-size: 16px;
        }
        .info-box p {
            color: #6B6B6B;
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
        .timeline {
            margin: 30px 0;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
        }
        .timeline-item {
            display: flex;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .timeline-item:last-child {
            border-bottom: none;
        }
        .timeline-icon {
            font-size: 20px;
            margin-left: 15px;
        }
        .timeline-text {
            flex: 1;
            color: #6B6B6B;
            font-size: 14px;
        }
        .timeline-text.completed {
            color: #2D6A4F;
            font-weight: bold;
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
            <div class="shipping-icon">🚚</div>
            
            <h2 class="title">تم شحن طلبك!</h2>
            
            <p class="order-number">رقم الطلب: #{{ $orderNumber }}</p>
            
            <p class="message">
                أخبار رائعة {{ $name }}! طلبك في الطريق إليك الآن. تم شحن البضائع وستصلك قريباً.
            </p>
            
            <div class="tracking-box">
                <div class="tracking-title">📦 رقم التتبع</div>
                <div class="tracking-number">{{ $trackingNumber }}</div>
                <p style="font-size: 14px; opacity: 0.8;">استخدمي هذا الرقم لتتبع طلبك</p>
            </div>
            
            <div class="timeline">
                <div class="timeline-item">
                    <span class="timeline-icon">✅</span>
                    <span class="timeline-text completed">تم استلام الطلب</span>
                </div>
                <div class="timeline-item">
                    <span class="timeline-icon">✅</span>
                    <span class="timeline-text completed">تم معالجة الطلب</span>
                </div>
                <div class="timeline-item">
                    <span class="timeline-icon">✅</span>
                    <span class="timeline-text completed">تم الشحن</span>
                </div>
                <div class="timeline-item">
                    <span class="timeline-icon">🚚</span>
                    <span class="timeline-text">في الطريق إليك (متوقع: {{ $deliveryDate }})</span>
                </div>
                <div class="timeline-item">
                    <span class="timeline-icon">📦</span>
                    <span class="timeline-text">تم التسليم</span>
                </div>
            </div>
            
            <div class="info-box">
                <h3>📍 عنوان التسليم:</h3>
                <p>
                    {{ $address }}<br>
                    {{ $city }} - {{ $country }}
                </p>
            </div>
            
            <div class="info-box">
                <h3>📞 شركة الشحن:</h3>
                <p>{{ $shippingCompany }}</p>
            </div>
            
            <div style="text-align: center;">
                <a href="{{ $trackingUrl }}" class="button">تتبع طلبك الآن</a>
            </div>
            
            <p class="message" style="font-size: 14px; color: #999;">
                إذا كان لديك أي استفسار حول الشحن، يرجى التواصل معنا عبر البريد الإلكتروني: info@stylemasr.com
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
