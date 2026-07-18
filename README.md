<div align="center">

# Style Masr | ستايل مصر

### متجر إلكتروني متكامل للأزياء — مبني بـ Laravel

[![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)](https://php.net)
[![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3.x-06B6D4?logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](https://opensource.org/licenses/MIT)

</div>

---

## نظرة عامة

**Style Masr** هو متجر إلكتروني متكامل للأزياء مصمم خصيصًا للسوق المصري، مستوحى من تجربة المستخدم في متاجر مثل SheIN. يدعم المشروع استيراد المنتجات تلقائيًا من SheIN، إدارة الطلبات والشحن، نظام كوبونات، إشعارات WhatsApp، والمصادقة الثنائية (2FA)، مع واجهة عربية كاملة (RTL) وتصميم متجاوب.

---

## الميزات الرئيسية

### المتجر (Frontend)
- **صفحة رئيسية** ديناميكية: بنرات إعلانية، منتجات جديدة، الأكثر مبيعًا، فئات مميزة، عروض فلاش
- **صفحة المنتجات** مع فلاتر متقدمة (فئة، ماركة، سعر، ألوان، مقاسات) وترتيب وتقسيم صفحات
- **صفحة تفاصيل المنتج**: صور متعددة، ألوان، مقاسات، تقييمات ومراجعات
- **سلة تسوق** كاملة (إضافة، تحديث كمية، حذف)
- **إتمام الطلب (Checkout)** مع عناوين الشحن وطرق الدفع
- **قائمة المفضلة (Wishlist)**
- **ملف المستخدم**: الطلبات، العناوين، الإعدادات
- **دعم ثنائي اللغة** (عربي / إنجليزي) مع RTL كامل
- **PWA** (تطبيق ويب تقدمي) مع Service Worker

### لوحة التحكم (Admin)
- **لوحة تحكم** بإحصائيات شاملة (مبيعات، طلبات، منتجات، عملاء)
- **إدارة المنتجات** CRUD كامل + variants + صور + ألوان
- **إدارة الفئات والماركات**
- **إدارة الطلبات** وتتبع الحالات
- **إدارة الكوبونات** وعروض الفلاش
- **إدارة البنرات الإعلانية** والصفحات الثابتة
- **إدارة الشحن** (طرق وأسعار)
- **إدارة العملاء**
- **نظام الإشعارات** الإدارية
- **قوالب البريد الإلكتروني** وسجل الرسائل
- **قوالب WhatsApp** ومراقبة الرسائل
- **إعدادات الموقع** العامة
- **وضع الصيانة** (Maintenance Mode)

### استيراد من SheIN
- **متصفح منتجات SheIN** داخل لوحة التحكم
- **مزامنة تلقائية** للمنتجات من SheIN إلى المتجر
- **تحويل العملات** (SAR → EGP)
- **إدارة المخزون** المستورد
- **API للإضافة (Extension)** لمزامنة المنتجات مباشرة من المتصفح
- **تكامل Reqable** لمراقبة وحل المشاكل

### الأمان والمصادقة
- **مصادقة ثنائية (2FA)** عبر Google Authenticator
- **Passkeys / WebAuthn** للمصادقة البيومترية
- **OTP** عبر البريد الإلكتروني أو الهاتف
- **Laravel Sanctum** لمصادقة API
- **حماية مسارات Admin** بجلسات منفصلة

---

## التقنيات المستخدمة

| التقنية | الإصدار |
|---------|---------|
| Laravel | 11.x |
| PHP | 8.2+ |
| MySQL | - |
| Tailwind CSS | 3.x |
| Vite | 6.x |
| Alpine.js | 3.x |
| Laravel Breeze | 2.x |
| Laravel Sanctum | 4.x |
| Google2FA | 3.x |
| WebAuthn | 5.x |

---

## هيكل المشروع

```
style-masr/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # 26 متحكم إداري
│   │   │   ├── Api/            # 6 متحكمات API (SheIN, Reqable)
│   │   │   ├── Auth/           # 13 متحكم مصادقة
│   │   │   └── ...             # متحكمات الواجهة
│   │   └── ...
│   └── Models/                 # 35+ موديل
├── database/
│   └── migrations/             # 75+ ملف هجرة
├── resources/
│   └── views/
│       ├── admin/              # 81 ملف Blade إداري
│       ├── auth/               # صفحات المصادقة
│       ├── products/           # صفحات المنتجات
│       ├── cart/               # سلة التسوق
│       ├── checkout/           # إتمام الطلب
│       ├── shein/              # صفحات استيراد SheIN
│       ├── layouts/            # القوالب الرئيسية
│       └── components/         # مكونات Blade
├── routes/
│   ├── web.php                 # مسارات الواجهة والإدارة
│   ├── api.php                 # مسارات API
│   └── auth.php                # مسارات المصادقة
├── config/                     # إعدادات Laravel
└── public/                     # الملفات العامة
```

---

## التثبيت

### المتطلبات
- PHP 8.2+
- MySQL
- Node.js 18+
- Composer
- npm

### الخطوات

```bash
# 1. استنساخ المشروع
git clone https://github.com/islammohamed20/style-masr.git
cd style-masr

# 2. تثبيت حزم PHP
composer install

# 3. تثبيت حزم JavaScript
npm install

# 4. نسخ ملف البيئة
cp .env.example .env

# 5. توليد مفتاح التطبيق
php artisan key:generate

# 6. إعداد قاعدة البيانات في .env
#    DB_DATABASE=style_masr
#    DB_USERNAME=your_user
#    DB_PASSWORD=your_password

# 7. تشغيل الهجرات
php artisan migrate

# 8. تشغيل Seeders (بيانات تجريبية)
php artisan db:seed

# 9. بناء الأصول
npm run build

# 10. تشغيل الخادم
php artisan serve
```

---

## الأوامر المفيدة

```bash
# تشغيل بيئة التطوير
php artisan serve          # خادم Laravel
npm run dev                # خادم Vite (Hot Reload)

# بناء للإنتاج
npm run build

# قاعدة البيانات
php artisan migrate        # تشغيل الهجرات
php artisan db:seed        # بيانات تجريبية
php artisan migrate:fresh --seed  # إعادة تعيين كاملة

# مسح الكاش
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# إنشاء رمز (للتطبيقات الخارجية)
php artisan generate_token.php
```

---

## المسارات الرئيسية

| المسار | الوصف |
|--------|-------|
| `/` | الصفحة الرئيسية |
| `/products` | قائمة المنتجات |
| `/product/{slug}` | تفاصيل المنتج |
| `/cart` | سلة التسوق |
| `/checkout` | إتمام الطلب |
| `/wishlist` | المفضلة |
| `/login` | تسجيل الدخول |
| `/register` | إنشاء حساب |
| `/admin` | لوحة التحكم |
| `/admin/products` | إدارة المنتجات |
| `/admin/orders` | إدارة الطلبات |
| `/admin/shein` | استيراد من SheIN |

---

## API

يحتوي المشروع على API للمزامنة مع إضافة المتصفح:

- `POST /api/shein/extension/products` — استيراد منتج من SheIN
- `GET /api/shein/extension/stock` — التحقق من المخزون
- `POST /api/reqable/report` — تقارير Reqable

المصادقة عبر **Laravel Sanctum** (Bearer Token).

---

## الأمان

- جميع كلمات المرور مشفرة بـ bcrypt
- حماية CSRF في جميع النماذج
- مصادقة ثنائية (2FA) اختيارية
- جلسات إدارية منفصلة
- التحقق من المدخلات (Validation) في جميع الطلبات

---

## الترخيص

هذا المشروع مرخص تحت رخصة [MIT](https://opensource.org/licenses/MIT).

---

<div align="center">

**تطوير:** [islammohamed20](https://github.com/islammohamed20)

</div>
