<?php

namespace Database\Seeders;

use App\Models\EmailTemplate;
use Illuminate\Database\Seeder;

class EmailTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'name' => 'order_confirmation',
                'subject_ar' => 'تأكيد الطلب #{{order_number}}',
                'subject_en' => 'Order Confirmation #{{order_number}}',
                'body_ar' => '<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تأكيد الطلب</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <div style="text-align: center; padding-bottom: 20px; border-bottom: 1px solid #eee;">
            <h1 style="color: #C9A84C; margin: 0;">Style Masr</h1>
        </div>
        <div style="padding: 20px 0;">
            <h2 style="color: #333;">شكراً لتسوقك معنا!</h2>
            <p>مرحباً {{customer_name}}،</p>
            <p>تم استلام طلبك بنجاح. رقم طلبك هو: <strong>{{order_number}}</strong></p>
            <p>إجمالي المبلغ: <strong>{{total_amount}} ج.م</strong></p>
            <p>طريقة الدفع: <strong>{{payment_method}}</strong></p>
            <p>عنوان الشحن: <strong>{{shipping_address}}</strong></p>
        </div>
        <div style="text-align: center; padding: 20px 0;">
            <a href="{{order_url}}" style="display: inline-block; background-color: #C9A84C; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 4px;">عرض تفاصيل الطلب</a>
        </div>
        <div style="padding-top: 20px; border-top: 1px solid #eee; font-size: 12px; color: #666; text-align: center;">
            <p>© {{year}} Style Masr. جميع الحقوق محفوظة.</p>
        </div>
    </div>
</body>
</html>',
                'body_en' => '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <div style="text-align: center; padding-bottom: 20px; border-bottom: 1px solid #eee;">
            <h1 style="color: #C9A84C; margin: 0;">Style Masr</h1>
        </div>
        <div style="padding: 20px 0;">
            <h2 style="color: #333;">Thank you for your order!</h2>
            <p>Hi {{customer_name}},</p>
            <p>Your order has been received. Order number: <strong>{{order_number}}</strong></p>
            <p>Total amount: <strong>{{total_amount}} EGP</strong></p>
            <p>Payment method: <strong>{{payment_method}}</strong></p>
            <p>Shipping address: <strong>{{shipping_address}}</strong></p>
        </div>
        <div style="text-align: center; padding: 20px 0;">
            <a href="{{order_url}}" style="display: inline-block; background-color: #C9A84C; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 4px;">View Order Details</a>
        </div>
        <div style="padding-top: 20px; border-top: 1px solid #eee; font-size: 12px; color: #666; text-align: center;">
            <p>© {{year}} Style Masr. All rights reserved.</p>
        </div>
    </div>
</body>
</html>',
                'placeholders' => ['customer_name', 'order_number', 'total_amount', 'payment_method', 'shipping_address', 'order_url', 'year'],
                'is_active' => true,
            ],
            [
                'name' => 'password_reset',
                'subject_ar' => 'إعادة تعيين كلمة المرور',
                'subject_en' => 'Password Reset',
                'body_ar' => '<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إعادة تعيين كلمة المرور</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <div style="text-align: center; padding-bottom: 20px; border-bottom: 1px solid #eee;">
            <h1 style="color: #C9A84C; margin: 0;">Style Masr</h1>
        </div>
        <div style="padding: 20px 0;">
            <h2 style="color: #333;">إعادة تعيين كلمة المرور</h2>
            <p>مرحباً {{name}}،</p>
            <p>تم استلام طلبك لإعادة تعيين كلمة المرور لحسابك.</p>
            <p>اضغط على الرابط التالي لتعيين كلمة مرور جديدة:</p>
        </div>
        <div style="text-align: center; padding: 20px 0;">
            <a href="{{reset_url}}" style="display: inline-block; background-color: #C9A84C; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 4px;">إعادة تعيين كلمة المرور</a>
        </div>
        <div style="padding: 20px 0; font-size: 12px; color: #666;">
            <p>إذا لم تطلب إعادة تعيين كلمة المرور، يرجى تجاهل هذا البريد الإلكتروني.</p>
            <p>هذا الرابط سينتهي صلاحيته خلال {{expires_in}} دقيقة.</p>
        </div>
        <div style="padding-top: 20px; border-top: 1px solid #eee; font-size: 12px; color: #666; text-align: center;">
            <p>© {{year}} Style Masr. جميع الحقوق محفوظة.</p>
        </div>
    </div>
</body>
</html>',
                'body_en' => '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <div style="text-align: center; padding-bottom: 20px; border-bottom: 1px solid #eee;">
            <h1 style="color: #C9A84C; margin: 0;">Style Masr</h1>
        </div>
        <div style="padding: 20px 0;">
            <h2 style="color: #333;">Password Reset</h2>
            <p>Hi {{name}},</p>
            <p>We received a request to reset the password for your account.</p>
            <p>Click the link below to set a new password:</p>
        </div>
        <div style="text-align: center; padding: 20px 0;">
            <a href="{{reset_url}}" style="display: inline-block; background-color: #C9A84C; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 4px;">Reset Password</a>
        </div>
        <div style="padding: 20px 0; font-size: 12px; color: #666;">
            <p>If you did not request a password reset, please ignore this email.</p>
            <p>This link will expire in {{expires_in}} minutes.</p>
        </div>
        <div style="padding-top: 20px; border-top: 1px solid #eee; font-size: 12px; color: #666; text-align: center;">
            <p>© {{year}} Style Masr. All rights reserved.</p>
        </div>
    </div>
</body>
</html>',
                'placeholders' => ['name', 'reset_url', 'expires_in', 'year'],
                'is_active' => true,
            ],
            [
                'name' => 'welcome_email',
                'subject_ar' => 'مرحباً بك في Style Masr',
                'subject_en' => 'Welcome to Style Masr',
                'body_ar' => '<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مرحباً بك</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <div style="text-align: center; padding-bottom: 20px; border-bottom: 1px solid #eee;">
            <h1 style="color: #C9A84C; margin: 0;">Style Masr</h1>
        </div>
        <div style="padding: 20px 0;">
            <h2 style="color: #333;">مرحباً بك {{name}}!</h2>
            <p>شكراً لتسجيلك في Style Masr.</p>
            <p>نحن سعداء بانضمامك إلينا ونتطلع لتقديم أفضل تجربة تسوق لك.</p>
        </div>
        <div style="text-align: center; padding: 20px 0;">
            <a href="{{shop_url}}" style="display: inline-block; background-color: #C9A84C; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 4px;">ابدأ التسوق الآن</a>
        </div>
        <div style="padding-top: 20px; border-top: 1px solid #eee; font-size: 12px; color: #666; text-align: center;">
            <p>© {{year}} Style Masr. جميع الحقوق محفوظة.</p>
        </div>
    </div>
</body>
</html>',
                'body_en' => '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <div style="text-align: center; padding-bottom: 20px; border-bottom: 1px solid #eee;">
            <h1 style="color: #C9A84C; margin: 0;">Style Masr</h1>
        </div>
        <div style="padding: 20px 0;">
            <h2 style="color: #333;">Welcome {{name}}!</h2>
            <p>Thank you for signing up at Style Masr.</p>
            <p>We are excited to have you on board and look forward to providing you with the best shopping experience.</p>
        </div>
        <div style="text-align: center; padding: 20px 0;">
            <a href="{{shop_url}}" style="display: inline-block; background-color: #C9A84C; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 4px;">Start Shopping</a>
        </div>
        <div style="padding-top: 20px; border-top: 1px solid #eee; font-size: 12px; color: #666; text-align: center;">
            <p>© {{year}} Style Masr. All rights reserved.</p>
        </div>
    </div>
</body>
</html>',
                'placeholders' => ['name', 'shop_url', 'year'],
                'is_active' => true,
            ],
            [
                'name' => 'order_shipped',
                'subject_ar' => 'تم شحن طلبك #{{order_number}}',
                'subject_en' => 'Your Order #{{order_number}} Has Been Shipped',
                'body_ar' => '<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تم الشحن</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <div style="text-align: center; padding-bottom: 20px; border-bottom: 1px solid #eee;">
            <h1 style="color: #C9A84C; margin: 0;">Style Masr</h1>
        </div>
        <div style="padding: 20px 0;">
            <h2 style="color: #333;">تم شحن طلبك!</h2>
            <p>مرحباً {{customer_name}}،</p>
            <p>تم شحن طلبك #{{order_number}} بنجاح.</p>
            <p>رقم التتبع: <strong>{{tracking_number}}</strong></p>
            <p>شركة الشحن: <strong>{{shipping_company}}</strong></p>
            <p>الوقت المتوقع للتسليم: <strong>{{estimated_delivery}}</strong></p>
        </div>
        <div style="text-align: center; padding: 20px 0;">
            <a href="{{tracking_url}}" style="display: inline-block; background-color: #C9A84C; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 4px;">تتبع الشحنة</a>
        </div>
        <div style="padding-top: 20px; border-top: 1px solid #eee; font-size: 12px; color: #666; text-align: center;">
            <p>© {{year}} Style Masr. جميع الحقوق محفوظة.</p>
        </div>
    </div>
</body>
</html>',
                'body_en' => '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Shipped</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <div style="text-align: center; padding-bottom: 20px; border-bottom: 1px solid #eee;">
            <h1 style="color: #C9A84C; margin: 0;">Style Masr</h1>
        </div>
        <div style="padding: 20px 0;">
            <h2 style="color: #333;">Your Order Has Been Shipped!</h2>
            <p>Hi {{customer_name}},</p>
            <p>Your order #{{order_number}} has been shipped successfully.</p>
            <p>Tracking number: <strong>{{tracking_number}}</strong></p>
            <p>Shipping company: <strong>{{shipping_company}}</strong></p>
            <p>Estimated delivery: <strong>{{estimated_delivery}}</strong></p>
        </div>
        <div style="text-align: center; padding: 20px 0;">
            <a href="{{tracking_url}}" style="display: inline-block; background-color: #C9A84C; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 4px;">Track Shipment</a>
        </div>
        <div style="padding-top: 20px; border-top: 1px solid #eee; font-size: 12px; color: #666; text-align: center;">
            <p>© {{year}} Style Masr. All rights reserved.</p>
        </div>
    </div>
</body>
</html>',
                'placeholders' => ['customer_name', 'order_number', 'tracking_number', 'shipping_company', 'estimated_delivery', 'tracking_url', 'year'],
                'is_active' => true,
            ],
        ];

        foreach ($templates as $template) {
            EmailTemplate::updateOrCreate(
                ['name' => $template['name']],
                $template
            );
        }
    }
}
