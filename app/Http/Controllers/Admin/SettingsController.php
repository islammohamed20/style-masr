<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSettingRequest;
use App\Models\Setting;
use App\Services\SettingsService;
use App\Services\ImageService;

class SettingsController extends Controller
{
    public function __construct(
        protected SettingsService $settingsService,
        protected ImageService $imageService
    ) {}

    public function index()
    {
        $settings = Setting::pluck("value", "key")->toArray();

        $groups = [
            'general' => [
                'title' => 'معلومات الموقع',
                'icon' => 'fa-globe',
                'fields' => [
                    'site_name_ar' => ['label' => 'اسم الموقع (عربي)', 'type' => 'text'],
                    'site_name_en' => ['label' => 'اسم الموقع (English)', 'type' => 'text'],
                    'site_tagline_ar' => ['label' => 'شعار الموقع (عربي)', 'type' => 'text'],
                    'site_tagline_en' => ['label' => 'شعار الموقع (English)', 'type' => 'text'],
                    'site_logo' => ['label' => 'شعار الموقع', 'type' => 'file', 'clearable' => true],
                    'favicon' => ['label' => 'أيقونة الموقع (Favicon)', 'type' => 'file', 'accept' => 'image/x-icon,image/png'],
                    'desktop_logo_height' => ['label' => 'ارتفاع الشعار (بكسل)', 'type' => 'number'],
                ],
            ],
            'contact' => [
                'title' => 'معلومات التواصل',
                'icon' => 'fa-phone',
                'fields' => [
                    'phone' => ['label' => 'رقم الهاتف', 'type' => 'text'],
                    'phone_additional' => ['label' => 'رقم هاتف إضافي', 'type' => 'text'],
                    'email' => ['label' => 'البريد الإلكتروني', 'type' => 'email'],
                    'whatsapp_number' => ['label' => 'رقم واتساب', 'type' => 'text'],
                    'facebook_url' => ['label' => 'رابط فيسبوك', 'type' => 'url'],
                    'instagram_url' => ['label' => 'رابط انستغرام', 'type' => 'url'],
                    'tiktok_url' => ['label' => 'رابط تيك توك', 'type' => 'url'],
                ],
            ],
            'shipping' => [
                'title' => 'إعدادات الشحن',
                'icon' => 'fa-truck',
                'fields' => [
                    'free_shipping_threshold' => ['label' => 'قيمة الشحن المجاني', 'type' => 'number'],
                    'cairo_shipping_cost' => ['label' => 'تكلفة شحن القاهرة', 'type' => 'number'],
                    'other_governorates_shipping_cost' => ['label' => 'تكلفة شحن المحافظات الأخرى', 'type' => 'number'],
                ],
            ],
            'seo' => [
                'title' => 'إعدادات SEO',
                'icon' => 'fa-search',
                'fields' => [
                    'meta_title_ar' => ['label' => 'عنوان الموقع SEO (عربي)', 'type' => 'text'],
                    'meta_title_en' => ['label' => 'عنوان الموقع SEO (English)', 'type' => 'text'],
                    'meta_description_ar' => ['label' => 'وصف الموقع SEO (عربي)', 'type' => 'textarea'],
                    'meta_description_en' => ['label' => 'وصف الموقع SEO (English)', 'type' => 'textarea'],
                ],
            ],
            'slider' => [
                'title' => 'إعدادات السلايدر',
                'icon' => 'fa-images',
                'fields' => [
                    'slider_interval' => ['label' => 'مدة الشريحة (جوال) - ملي ثانية', 'type' => 'number'],
                    'slider_desktop_interval' => ['label' => 'مدة الشريحة (سطح المكتب) - ملي ثانية', 'type' => 'number'],
                    'slider_effect' => ['label' => 'تأثير الانتقال', 'type' => 'select', 'options' => ['fade' => 'Fade (تلاشي)', 'slide' => 'Slide (انزلاق)']],
                    'slider_transition_duration' => ['label' => 'مدة الانتقال - ملي ثانية', 'type' => 'number'],
                ],
            ],
            'checkout' => [
                'title' => 'إعدادات الدفع والشراء',
                'icon' => 'fa-shopping-cart',
                'fields' => [
                    'guest_checkout_enabled' => ['label' => 'السماح بالشراء كزائر (بدون تسجيل دخول)', 'type' => 'checkbox'],
                ],
            ],
            'payments' => [
                'title' => 'إعدادات المدفوعات',
                'icon' => 'fa-credit-card',
                'custom_template' => true,
                'options' => [
                    ['key' => 'payment_cod_enabled',      'label' => 'الدفع عند الاستلام (COD)'],
                    ['key' => 'payment_whatsapp_enabled', 'label' => 'الطلب عبر واتساب'],
                    ['key' => 'payment_stripe_enabled',   'label' => 'الدفع بالبطاقة (Stripe)'],
                    [
                        'key'   => 'payment_local_enabled',
                        'label' => 'الدفع المحلي (PayMob/Fawry)',
                        'sub'   => ['key' => 'payment_local_commission', 'label' => 'عمولة فوري (%)', 'type' => 'number', 'placeholder' => 'مثال: 2.5'],
                    ],
                    [
                        'key'   => 'payment_instapay_enabled',
                        'label' => 'إنستا باي (InstaPay)',
                        'sub'   => ['key' => 'payment_instapay_phone', 'label' => 'رقم الهاتف الذي يظهر في صفحة الدفع', 'type' => 'text', 'placeholder' => 'مثال: 01xxxxxxxxx'],
                    ],
                ],
            ],
        ];

        return view("admin.settings.index", compact("settings", "groups"));
    }

    public function update(StoreSettingRequest $request)
    {
        $data = $request->validated();

        // Handle site logo upload or clear
        if ($request->hasFile("site_logo")) {
            $data["site_logo"] = $this->imageService->upload($request->file("site_logo"), "settings");
        } elseif ($request->has('clear_site_logo') && $request->clear_site_logo) {
            $data["site_logo"] = null;
        }

        if ($request->hasFile("favicon")) {
            $data["favicon"] = $this->imageService->upload($request->file("favicon"), "settings");
        }

        $this->settingsService->updateSettings($data);

        return redirect()->route("control-style.settings.index")->with("success", "تم تحديث الإعدادات بنجاح");
    }
}