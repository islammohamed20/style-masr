# تقرير فحص الأمان والمشاكل المحتملة
## Security & Issues Audit Report

**تاريخ الفحص:** 9 يونيو 2026  
**نوع المشروع:** Laravel 11 E-commerce Application (Style Masr)  
**الحالة:** تم الفحص الشامل

---

## 🔴 المشاكل الحرجة (Critical Issues)

### 1. **ملف API مستقل بدون حماية - Standalone API File**
**الموقع:** `/var/www/html/public/shein_api.php`

**المشكلة:**
- ملف PHP مستقل يتجاوز جميع آليات الحماية في Laravel
- بيانات اتصال قاعدة البيانات مكتوبة مباشرة في الكود (hardcoded)
- لا يوجد أي نوع من المصادقة (authentication)
- يسمح بـ CORS من أي مصدر (`Access-Control-Allow-Origin: *`)
- معرض لهجمات SQL Injection المحتملة
- تعطيل التحقق من SSL (`verify_peer => false`)

**الكود المشكل:**
```php
// Line 21-24
$db_host = '127.0.0.1';
$db_name = 'style_masr';
$db_user = 'root';
$db_pass = 'root';

// Line 6
header('Access-Control-Allow-Origin: *');

// Line 48-49
'verify_peer' => false,
'verify_peer_name' => false,
```

**الخطورة:** 🔴 حرجة جداً
**التأثير:** يمكن لأي شخص إرسال بيانات مباشرة إلى قاعدة البيانات بدون أي قيود

**الحل المقترح:**
1. حذف هذا الملف تماماً واستخدام API Routes في Laravel
2. إضافة مصادقة باستخدام API Token أو Sanctum
3. تقييد CORS للنطاقات المسموحة فقط
4. استخدام متغيرات البيئة (.env) بدلاً من hardcoded credentials

---

### 2. **استثناء CSRF لمسارات API بدون حماية بديلة**
**الموقع:** `/var/www/html/bootstrap/app.php` (Lines 15-22)

**المشكلة:**
```php
$csrfExcept = [
    'payment/callback/*',
    'payment/webhook/*',
    'api/shein/*',
    'api/shein/products',
    'api/shein/categories',
    'api/shein/status',
];
```

**المخاطر:**
- مسارات API الخاصة بـ Shein Extension غير محمية بـ CSRF
- لا يوجد أي آلية مصادقة بديلة (لا API Token، لا Sanctum)
- يمكن لأي شخص إرسال طلبات POST إلى `/api/shein/products`

**الخطورة:** 🔴 حرجة
**التأثير:** إمكانية إضافة منتجات غير مرغوب فيها أو بيانات ضارة

**الحل المقترح:**
1. إضافة Middleware للمصادقة على هذه المسارات
2. استخدام API Tokens مع Laravel Sanctum
3. إضافة rate limiting أكثر صرامة
4. التحقق من IP المصدر إذا كان الامتداد يعمل من جهاز محدد

---

### 3. **تعطيل CSRF في بيئة الاختبار لجميع المسارات**
**الموقع:** `/var/www/html/bootstrap/app.php` (Lines 24-26)

**المشكلة:**
```php
if (env('APP_ENV') === 'testing') {
    $csrfExcept = ['*'];
}
```

**الخطورة:** 🟡 متوسطة (إذا تم نشر التطبيق ببيئة testing)
**التأثير:** تعطيل كامل لحماية CSRF

**الحل المقترح:**
- التأكد من أن `APP_ENV=production` في الإنتاج
- إضافة تحذير في الكود

---

### 4. **تنزيل الصور من مصادر خارجية بدون تحقق**
**الموقع:** 
- `/var/www/html/app/Http/Controllers/Admin/SheinSyncController.php` (Lines 363-390)
- `/var/www/html/public/shein_api.php` (Lines 35-102)

**المشكلة:**
```php
// Line 366-369
$contents = @file_get_contents($url, false, stream_context_create([
    'http' => ['timeout' => 15, 'user_agent' => 'Mozilla/5.0'],
    'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
]));
```

**المخاطر:**
- تعطيل التحقق من شهادات SSL
- عدم التحقق من نوع الملف المحمل
- إمكانية تحميل ملفات ضارة أو كبيرة الحجم
- عدم وجود حد أقصى لحجم الملف

**الخطورة:** 🟠 عالية
**التأثير:** إمكانية تحميل ملفات ضارة أو استنزاف مساحة التخزين

**الحل المقترح:**
1. تفعيل التحقق من SSL
2. التحقق من نوع MIME للملف
3. وضع حد أقصى لحجم الملف
4. فحص الملفات المحملة بـ antivirus إن أمكن
5. استخدام مكتبة آمنة مثل Guzzle بدلاً من file_get_contents

---

## 🟠 المشاكل العالية (High Priority Issues)

### 5. **استخدام DB::raw بدون معاملات محمية**
**الموقع:** `/var/www/html/app/Http/Controllers/Admin/DashboardController.php`

**المشكلة:**
```php
// Lines 30-32
$ordersByStatus = Order::select('status', DB::raw('count(*) as count'))
    ->groupBy('status')
    ->pluck('count', 'status');

// Lines 44-45
DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
DB::raw('SUM(total) as revenue')
```

**الخطورة:** 🟡 متوسطة (حالياً آمن لكن قابل للخطأ)
**التأثير:** إذا تم تعديل الكود لاحقاً وإضافة متغيرات مستخدم، قد يحدث SQL Injection

**الحل المقترح:**
- استخدام Query Builder methods بدلاً من DB::raw حيثما أمكن
- إضافة تعليقات تحذيرية

---

### 6. **عدم وجود Rate Limiting كافي على بعض المسارات**
**الموقع:** `/var/www/html/routes/web.php`

**المشكلة:**
- بعض المسارات لديها rate limiting (مثل cart operations: 60 requests/minute)
- مسارات أخرى ليس لديها rate limiting على الإطلاق
- مسار `/api/counts` لديه 100 طلب/دقيقة وهو كثير جداً

**الخطورة:** 🟠 عالية
**التأثير:** إمكانية هجمات DDoS أو استنزاف الموارد

**الحل المقترح:**
1. إضافة rate limiting لجميع المسارات العامة
2. تقليل حد `/api/counts` إلى 30-60 طلب/دقيقة
3. استخدام rate limiting مختلف للمستخدمين المسجلين وغير المسجلين

---

### 7. **ملفات النسخ الاحتياطي في المجلد العام**
**الموقع:** 
- `/var/www/html/routes/web.php.bak`
- `/var/www/html/routes/web.php.bak2`
- `/var/www/html/routes/api.php.bak`
- `/var/www/html/public/shein_api.php.bak_`
- `/var/www/html/public/shein_api.php.bak_20260601_153446`

**المشكلة:**
- ملفات النسخ الاحتياطي قد تحتوي على معلومات حساسة
- قد تكون قابلة للوصول من المتصفح

**الخطورة:** 🟠 عالية
**التأثير:** تسريب معلومات حساسة أو كود قديم به ثغرات

**الحل المقترح:**
1. حذف جميع ملفات .bak من المشروع
2. إضافة `*.bak` و `*.bak_*` إلى .gitignore
3. استخدام Git للتحكم في الإصدارات بدلاً من ملفات النسخ الاحتياطي

---

### 8. **عدم وجود تحقق من الصلاحيات في بعض العمليات الحساسة**
**الموقع:** `/var/www/html/app/Http/Controllers/Admin/SheinSyncController.php`

**المشكلة:**
- عمليات مثل `clearAll()` (Line 355) تحذف جميع المنتجات بدون تأكيد إضافي
- لا يوجد logging للعمليات الحساسة

**الخطورة:** 🟠 عالية
**التأثير:** إمكانية حذف بيانات مهمة بالخطأ

**الحل المقترح:**
1. إضافة تأكيد مزدوج للعمليات الخطيرة
2. إضافة Activity Logging لجميع عمليات الحذف
3. إمكانية استرجاع البيانات المحذوفة (Soft Deletes)

---

## 🟡 المشاكل المتوسطة (Medium Priority Issues)

### 9. **عدم وجود حماية ضد Brute Force على تسجيل الدخول**
**الموقع:** نظام المصادقة

**المشكلة:**
- لا يوجد rate limiting واضح على صفحة تسجيل الدخول
- عدم وجود CAPTCHA بعد عدة محاولات فاشلة

**الخطورة:** 🟡 متوسطة
**التأثير:** إمكانية هجمات تخمين كلمات المرور

**الحل المقترح:**
1. إضافة rate limiting على مسار تسجيل الدخول (5 محاولات/دقيقة)
2. إضافة CAPTCHA بعد 3 محاولات فاشلة
3. قفل الحساب مؤقتاً بعد 5 محاولات فاشلة

---

### 10. **عدم وجود Content Security Policy (CSP)**
**الموقع:** Headers

**المشكلة:**
- لا يوجد CSP headers لحماية من XSS
- لا يوجد X-Frame-Options للحماية من Clickjacking

**الخطورة:** 🟡 متوسطة
**التأثير:** زيادة احتمالية نجاح هجمات XSS

**الحل المقترح:**
إضافة Security Headers في Middleware:
```php
'Content-Security-Policy' => "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval'; style-src 'self' 'unsafe-inline';",
'X-Frame-Options' => 'SAMEORIGIN',
'X-Content-Type-Options' => 'nosniff',
'X-XSS-Protection' => '1; mode=block',
```

---

### 11. **استخدام SQLite في الإنتاج**
**الموقع:** `/var/www/html/config/database.php` (Line 19)

**المشكلة:**
```php
'default' => env('DB_CONNECTION', 'sqlite'),
```

**الخطورة:** 🟡 متوسطة
**التأثير:** 
- أداء أقل مع عدد كبير من المستخدمين
- محدودية في الميزات المتقدمة
- صعوبة في النسخ الاحتياطي والاستعادة

**الحل المقترح:**
- استخدام MySQL أو PostgreSQL في الإنتاج
- الاحتفاظ بـ SQLite للتطوير فقط

---

### 12. **عدم وجود تشفير لبيانات حساسة في قاعدة البيانات**
**الموقع:** Models

**المشكلة:**
- بيانات مثل أرقام الهواتف والعناوين مخزنة بدون تشفير
- معلومات الدفع (إن وجدت) قد تكون غير مشفرة

**الخطورة:** 🟡 متوسطة
**التأثير:** في حالة اختراق قاعدة البيانات، البيانات الحساسة مكشوفة

**الحل المقترح:**
1. استخدام Laravel Encryption للبيانات الحساسة
2. عدم تخزين معلومات الدفع محلياً
3. استخدام Tokenization لبيانات الدفع

---

## 🟢 الممارسات الجيدة الموجودة (Good Practices Found)

✅ **استخدام Laravel Eloquent ORM** - حماية جيدة من SQL Injection  
✅ **CSRF Protection مفعل** - للمسارات الأساسية  
✅ **Password Hashing** - استخدام bcrypt من خلال Laravel  
✅ **Middleware للتحقق من الصلاحيات** - `EnsureAdmin` middleware  
✅ **Form Request Validation** - التحقق من المدخلات في Request classes  
✅ **IDOR Prevention** - في CartController (Lines 38-39, 60-61)  
✅ **Rate Limiting** - على بعض المسارات الحساسة  
✅ **Mass Assignment Protection** - استخدام $fillable في Models  

---

## 📋 توصيات عامة (General Recommendations)

### الأمان (Security)
1. ✅ **حذف shein_api.php فوراً** واستبداله بـ API محمي
2. ✅ **إضافة مصادقة API** باستخدام Sanctum
3. ✅ **تفعيل SSL/TLS** في الإنتاج
4. ✅ **مراجعة جميع استثناءات CSRF** وإضافة حماية بديلة
5. ✅ **إضافة Security Headers** (CSP, X-Frame-Options, etc.)
6. ✅ **تفعيل Two-Factor Authentication** للمسؤولين
7. ✅ **مراجعة صلاحيات الملفات** على السيرفر (755 للمجلدات، 644 للملفات)

### الأداء (Performance)
1. ⚡ **استخدام Redis** للـ Cache والـ Sessions
2. ⚡ **تفعيل Query Caching** للاستعلامات المتكررة
3. ⚡ **استخدام CDN** للصور والملفات الثابتة
4. ⚡ **تحسين الصور** قبل التخزين (compression, resizing)
5. ⚡ **استخدام Lazy Loading** للصور في الواجهة

### الصيانة (Maintenance)
1. 🔧 **إضافة Logging شامل** لجميع العمليات الحساسة
2. 🔧 **إعداد Monitoring** (مثل Laravel Telescope أو Sentry)
3. 🔧 **نسخ احتياطي تلقائي** لقاعدة البيانات
4. 🔧 **تحديث Dependencies** بانتظام
5. 🔧 **إضافة Unit Tests** للوظائف الحرجة

### البيئة (Environment)
1. 🌍 **التأكد من `APP_DEBUG=false`** في الإنتاج
2. 🌍 **التأكد من `APP_ENV=production`** في الإنتاج
3. 🌍 **استخدام HTTPS** فقط
4. 🌍 **إخفاء معلومات السيرفر** (Server header)
5. 🌍 **تعطيل Directory Listing**

---

## 🎯 خطة العمل ذات الأولوية (Priority Action Plan)

### الأسبوع الأول (Week 1) - حرج
1. 🔴 حذف `/public/shein_api.php` وإنشاء API محمي بديل
2. 🔴 إضافة مصادقة API باستخدام Sanctum
3. 🔴 حذف جميع ملفات .bak
4. 🔴 مراجعة وتشديد CORS policies
5. 🔴 التأكد من `APP_DEBUG=false` في الإنتاج

### الأسبوع الثاني (Week 2) - عالي
1. 🟠 إضافة Security Headers
2. 🟠 تحسين Rate Limiting
3. 🟠 إضافة Activity Logging
4. 🟠 تفعيل SSL verification في تنزيل الصور
5. 🟠 إضافة Brute Force Protection

### الأسبوع الثالث (Week 3) - متوسط
1. 🟡 الانتقال من SQLite إلى MySQL/PostgreSQL
2. 🟡 إضافة Content Security Policy
3. 🟡 تشفير البيانات الحساسة
4. 🟡 إعداد Monitoring والـ Logging
5. 🟡 إضافة Automated Backups

---

## 📊 ملخص الفحص (Audit Summary)

| الفئة | العدد | الحالة |
|------|------|--------|
| مشاكل حرجة | 4 | 🔴 تحتاج إصلاح فوري |
| مشاكل عالية | 4 | 🟠 تحتاج إصلاح قريب |
| مشاكل متوسطة | 4 | 🟡 تحتاج تخطيط |
| ممارسات جيدة | 8 | ✅ مستمرة |

**التقييم العام:** 6.5/10  
**الحالة:** يحتاج تحسينات أمنية مهمة قبل الإطلاق الكامل

---

## 📞 ملاحظات ختامية

هذا التقرير يغطي الجوانب الأمنية الرئيسية للموقع ولوحة التحكم. يُنصح بشدة بمعالجة المشاكل الحرجة (🔴) قبل إطلاق الموقع للجمهور. المشروع مبني بشكل جيد على Laravel ويستخدم العديد من الممارسات الأمنية الصحيحة، لكن يحتاج إلى معالجة بعض الثغرات الحرجة خاصة المتعلقة بـ API الخارجي.

**تاريخ التقرير:** 9 يونيو 2026  
**المدقق:** Cascade AI Security Audit  
**الإصدار:** 1.0
