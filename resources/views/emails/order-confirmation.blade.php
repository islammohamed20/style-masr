<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تأكيد الطلب - Style Masr</title>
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
        .success-icon {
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
        .order-details {
            background-color: #f9f9f9;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .order-details h3 {
            color: #1A1A1A;
            margin: 0 0 15px 0;
            font-size: 18px;
            border-bottom: 2px solid #C9A84C;
            padding-bottom: 10px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            color: #6B6B6B;
            font-size: 14px;
        }
        .detail-value {
            color: #1A1A1A;
            font-weight: bold;
            font-size: 14px;
        }
        .total-row {
            background-color: #1A1A1A;
            color: #ffffff;
            padding: 15px;
            border-radius: 5px;
            margin-top: 15px;
        }
        .total-row .detail-label {
            color: #ffffff;
        }
        .total-row .detail-value {
            color: #C9A84C;
            font-size: 18px;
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
            <div class="success-icon">✅</div>
            
            <h2 class="title">تم تأكيد طلبك بنجاح!</h2>
            
            <p class="order-number">رقم الطلب: #{{ $orderNumber }}</p>
            
            <p class="message">
                شكراً لك {{ $name }}! تم استلام طلبك بنجاح وسنقوم بمعالجته في أسرع وقت.
            </p>
            
            <div class="order-details">
                <h3>📦 تفاصيل الطلب</h3>
                
                @foreach($items as $item)
                <div class="detail-row">
                    <span class="detail-label">{{ $item['name'] }} (x{{ $item['quantity'] }})</span>
                    <span class="detail-value">{{ $item['price'] }} ج.م</span>
                </div>
                @endforeach
                
                <div class="detail-row">
                    <span class="detail-label">الشحن</span>
                    <span class="detail-value">{{ $shipping }} ج.م</span>
                </div>
                
                <div class="total-row detail-row">
                    <span class="detail-label">الإجمالي</span>
                    <span class="detail-value">{{ $total }} ج.م</span>
                </div>
            </div>
            
            <div class="info-box">
                <h3>📍 عنوان الشحن:</h3>
                <p>
                    {{ $address }}<br>
                    {{ $city }} - {{ $country }}
                </p>
            </div>
            
            <div class="info-box">
                <h3>⏱️ وقت التوصيل المتوقع:</h3>
                <p>{{ $deliveryDate }}</p>
            </div>
            
            <p class="message">
                💡 <strong>ملاحظة:</strong> ستصلك رسالة بريد إلكتروني عند شحن الطلب مع رقم التتبع.
            </p>
            
            <div style="text-align: center;">
                <a href="{{ $url }}" class="button">تتبع طلبك</a>
            </div>
            
            <p class="message" style="font-size: 14px; color: #999;">
                إذا كان لديك أي استفسار، يرجى التواصل معنا عبر البريد الإلكتروني: info@stylemasr.com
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
