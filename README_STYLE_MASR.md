# Style Masr - منصة التجارة الإلكترونية للأزياء

## نظرة عامة
Style Masr هي منصة تجارة إلكترونية متكاملة للأزياء النسائية مصممة خصيصًا للسوق المصري، مستوحاة من تجربة المستخدم في SheIN.

## التقنيات المستخدمة
- **Backend**: Laravel 11.51.0
- **Frontend**: Blade Templates + Tailwind CSS + Vite
- **Authentication**: Laravel Breeze
- **Database**: MySQL (style_masr)
- **PHP**: 8.3.30
- **Node.js**: 20.20.2

## الميزات الرئيسية

### 1. قاعدة البيانات (23 جدول)
✅ **الجداول الأساسية**:
- users, categories, brands, products
- product_images, product_variants, product_attributes
- attributes, attribute_values
- orders, order_items
- carts, cart_items
- wishlists, addresses
- coupons, coupon_usages
- banners, pages, settings
- product_reviews

✅ **الميزات**:
- دعم اللغتين العربية والإنجليزية
- علاقات كاملة بين الجداول (Foreign Keys)
- Soft Deletes للبيانات الحساسة
- Indexes لتحسين الأداء
- JSON fields للبيانات المرنة

### 2. Models (20 موديل)
✅ جميع الموديلات تحتوي على:
- علاقات كاملة (hasMany, belongsTo, belongsToMany)
- Fillable attributes
- Casts للبيانات
- Accessors & Mutators
- Scopes مفيدة

### 3. Controllers

#### Frontend Controllers:
- **HomeController**: عرض الصفحة الرئيسية (بنرات، منتجات جديدة، الأكثر مبيعًا)
- **ProductController**: قائمة المنتجات + تفاصيل المنتج + فلاتر متقدمة
- **CartController**: إدارة السلة (إضافة، تحديث، حذف)
- **CheckoutController**: إتمام الطلب + معالجة الدفع
- **WishlistController**: المفضلة

#### Admin Controllers:
- **DashboardController**: لوحة تحكم شاملة بالإحصائيات
- **ProductController**: إدارة المنتجات (CRUD)
- **CategoryController**: إدارة الفئات
- **BrandController**: إدارة الماركات
- **OrderController**: إدارة الطلبات
- **CouponController**: إدارة الكوبونات
- **BannerController**: إدارة البنرات الإعلانية

### 4. Views (Blade Templates)

#### Layouts:
- **layouts/frontend.blade.php**: قالب رئيسي بتصميم RTL كامل
  - Header مع بحث وسلة ومفضلة
  - Navigation menu
  - Footer شامل
  - Flash messages
  - دعم RTL كامل
  - خط Cairo للعربية

#### Pages:
- **home.blade.php**: الصفحة الرئيسية
  - Hero slider للبنرات
  - Featured categories
  - New arrivals section
  - Bestsellers section
  - Promotional banners
  - Features section

- **products/index.blade.php**: قائمة المنتجات
  - Sidebar للفلاتر (فئات، ماركات، سعر)
  - Grid للمنتجات
  - Sorting options
  - Pagination

### 5. Routes (web.php)
✅ **Frontend Routes**:
- `/` - Home
- `/products` - Product listing
- `/product/{slug}` - Product details
- `/cart` - Shopping cart
- `/checkout` - Checkout process
- `/wishlist` - User wishlist

✅ **Admin Routes** (prefix: /admin):
- Dashboard
- Products CRUD
- Categories CRUD
- Brands CRUD
- Orders management
- Coupons management
- Banners management

### 6. التصميم

#### Tailwind Configuration:
- دعم RTL كامل
- خط Cairo للعربية
- ألوان مخصصة (Gold theme)
- Utilities إضافية (line-clamp)

#### Color Scheme:
- Primary: Yellow/Gold (#d4af37)
- Black/White للتباين
- Gray shades للخلفيات

## البيانات المُعدّة

### Environment (.env):
```
APP_NAME="Style Masr"
APP_LOCALE=ar
APP_FALLBACK_LOCALE=en
APP_TIMEZONE=Africa/Cairo
DB_DATABASE=style_masr
DB_USERNAME=style_masr
DB_PASSWORD=StyleMasr2026Pass
```

### Database:
- Database: `style_masr`
- User: `style_masr`
- 23 migrations مُنفّذة بنجاح

## الخطوات القادمة المقترحة

### Phase 1 - الوظائف الأساسية:
1. ✅ إنشاء Seeders لبيانات تجريبية
2. ✅ إكمال صفحات المنتجات (show.blade.php)
3. ✅ صفحة السلة والدفع
4. ✅ User profile & orders history

### Phase 2 - Admin Panel:
1. إكمال Admin CRUD views
2. لوحة تحكم إحصائيات متقدمة
3. إدارة الطلبات
4. تقارير المبيعات

### Phase 3 - الميزات المتقدمة:
1. نظام المراجعات والتقييمات
2. تكامل بوابات الدفع (Paymob, Fawry)
3. نظام الإشعارات
4. Email notifications
5. Image optimization
6. Search optimization
7. Performance optimization

### Phase 4 - التحسينات:
1. SEO optimization
2. Caching strategy
3. API للموبايل
4. Multi-vendor support (اختياري)

## الأوامر المفيدة

```bash
# تشغيل السيرفر
php artisan serve

# تشغيل Vite dev server
npm run dev

# Build للإنتاج
npm run build

# تشغيل Migrations
php artisan migrate

# إنشاء Seeder
php artisan make:seeder ProductSeeder

# تشغيل Seeders
php artisan db:seed

# مسح الكاش
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## الوصول

- **Frontend**: http://your-server-ip/
- **Admin**: http://your-server-ip/admin
- **Login**: http://your-server-ip/login
- **Register**: http://your-server-ip/register

## الملاحظات

1. جميع النصوص بالعربية (RTL)
2. دعم ثنائي اللغة في قاعدة البيانات (name_ar, name_en)
3. تصميم مستوحى من SheIN
4. Responsive design (Desktop, Tablet, Mobile)
5. Modern luxury aesthetic

## الدعم الفني

للمساعدة أو الاستفسارات، راجع:
- Laravel Documentation: https://laravel.com/docs/11.x
- Tailwind CSS: https://tailwindcss.com/docs
