# Reqable Traffic - دليل حل المشاكل

## المشكلة
لا تظهر منتجات في `/control-style/shein/traffic-products` بالرغم من إعداد Reqable بشكل صحيح.

## الإعدادات المطلوبة في Reqable

### 1. Server URL
```
https://style-masr.com/api/reqable-report
```

### 2. Matching Rule
```
*shein.com*
```

### 3. Method
- POST
- Content-Type: application/json

## خطوات الفحص

### الخطوة 1: تأكد من وصول البيانات للسيرفر

افتح terminal وشغل:
```bash
tail -f /var/www/style-masr/storage/logs/laravel.log | grep ReqableReport
```

ثم افتح تطبيق SHEIN على التابلت وتصفح بعض المنتجات. يجب أن تظهر رسائل مثل:
```
[2026-06-26 ...] local.INFO: ReqableReport: Request received {"ip":"...","user_agent":"...","content_length":...}
```

**إذا لم تظهر أي رسائل:**
- المشكلة في اتصال التابلت بالسيرفر
- تأكد من أن التابلت والسيرفر على نفس الشبكة
- تأكد من أن Reqable يرسل للـ URL الصحيح
- تأكد من عدم وجود firewall يحجب الاتصال

### الخطوة 2: تأكد من حفظ البيانات في قاعدة البيانات

```bash
cd /var/www/style-masr
php artisan tinker
```

ثم في Tinker:
```php
\App\Models\ReqableTraffic::count()
```

يجب أن يظهر رقم أكبر من 0.

**إذا كان 0:**
```php
// تحقق من آخر الـ logs
\Illuminate\Support\Facades\Log::info('Test log from tinker');
```
ثم:
```bash
tail -20 storage/logs/laravel.log
```

### الخطوة 3: تحقق من البيانات المستخرجة

```bash
cd /var/www/style-masr
php artisan tinker
```

```php
// عدد سجلات SHEIN
\App\Models\ReqableTraffic::where('host', 'like', '%shein%')->count()

// آخر 5 سجلات
\App\Models\ReqableTraffic::latest()->take(5)->get(['id','host','status','url','created_at'])
```

### الخطوة 4: امسح الـ cache

```bash
cd /var/www/style-masr
php artisan cache:clear
php artisan view:clear
```

ثم افتح الصفحة مع cache-bust:
```
https://style-masr.com/control-style/shein/traffic-products?_t=1
```

## اختبار يدوي من curl

من أي جهاز على نفس الشبكة:

```bash
curl -X POST https://style-masr.com/api/reqable-report \
  -H "Content-Type: application/json" \
  -d '{
    "log": {
      "_sessionId": "test-session",
      "entries": [{
        "request": {
          "method": "GET",
          "url": "https://m.shein.com/api/products/list",
          "bodySize": 0
        },
        "response": {
          "status": 200,
          "contentType": "application/json",
          "bodySize": 1000
        },
        "time": 100,
        "startedDateTime": "2026-06-26T00:00:00Z"
      }]
    }
  }'
```

بعدها تحقق:
```bash
cd /var/www/style-masr
php artisan tinker --execute="echo \App\Models\ReqableTraffic::count();"
```

يجب أن يظهر 1 على الأقل.

## الأسباب المحتملة وحلولها

### 1. CSRF Token
✅ **تم الإصلاح**: أضفت `/api/reqable-report` لـ CSRF exceptions في `bootstrap/app.php`

### 2. Firewall/Network
- تأكد من فتح port 443 على السيرفر
- تأكد من أن التابلت والسيرفر على نفس الشبكة أو أن السيرفر accessible من الإنترنت

### 3. SSL Certificate
إذا كان السيرفر يستخدم self-signed certificate، قد يحتاج Reqable لتعطيل SSL verification

### 4. Reqable Settings
في Reqable → Settings → Export:
- تأكد من تفعيل "Auto Export"
- تأكد من "Export Format" = HAR
- تأكد من "Matching Rule" صحيح

### 5. حجم البيانات
إذا كانت البيانات كبيرة جداً، قد يتم رفضها. تحقق من:
```bash
php -i | grep post_max_size
php -i | grep upload_max_filesize
```

يجب أن تكون على الأقل 10M

## التحقق النهائي

```bash
# 1. تحقق من الـ endpoint
curl https://style-masr.com/api/reqable-report

# يجب أن يرجع:
# {"status":"ok","message":"Reqable Report Server endpoint is active..."}

# 2. تحقق من الـ traffic log
tail -20 /var/www/style-masr/storage/logs/traffic.log

# 3. تحقق من عدد السجلات
cd /var/www/style-masr
php artisan tinker --execute="
echo 'Total: ' . \App\Models\ReqableTraffic::count() . PHP_EOL;
echo 'SHEIN: ' . \App\Models\ReqableTraffic::where('host','like','%shein%')->count();
"
```

## جهة الاتصال للدعم
إذا استمرت المشكلة بعد كل الخطوات، تواصل مع المطور.
