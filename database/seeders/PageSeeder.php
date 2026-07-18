<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'title_ar' => 'سياسة الخصوصية',
                'title_en' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'type' => 'privacy',
                'is_active' => true,
                'order' => 1,
                'meta_title_ar' => 'سياسة الخصوصية - Style Masr',
                'meta_title_en' => 'Privacy Policy - Style Masr',
                'meta_description_ar' => 'تعرف على سياسة الخصوصية الخاصة بمتجر Style Masr وكيفية حماية بياناتك الشخصية',
                'meta_description_en' => 'Learn about Style Masr privacy policy and how we protect your personal data',
                'content_ar' => $this->privacyContentAr(),
                'content_en' => $this->privacyContentEn(),
            ],
            [
                'title_ar' => 'الشروط والأحكام',
                'title_en' => 'Terms & Conditions',
                'slug' => 'terms-and-conditions',
                'type' => 'terms',
                'is_active' => true,
                'order' => 2,
                'meta_title_ar' => 'الشروط والأحكام - Style Masr',
                'meta_title_en' => 'Terms & Conditions - Style Masr',
                'meta_description_ar' => 'تعرف على الشروط والأحكام الخاصة باستخدام موقع متجر Style Masr',
                'meta_description_en' => 'Learn about the terms and conditions for using Style Masr website',
                'content_ar' => $this->termsContentAr(),
                'content_en' => $this->termsContentEn(),
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['slug' => $page['slug']],
                $page
            );
        }
    }

    private function privacyContentAr(): string
    {
        return "نحن في Style Masr نولي خصوصيتك أهمية قصوى. توضح هذه السياسة كيفية جمعنا واستخدامنا وحمايتنا لمعلوماتك الشخصية عند استخدامك لموقعنا الإلكتروني وخدماتنا.

\n\n## المعلومات التي نجمعها

\n\n- **المعلومات الشخصية:** الاسم، البريد الإلكتروني، رقم الهاتف، عنوان الشحن عند إنشاء حساب أو إتمام عملية شراء.
\n- **معلومات الطلب:** تفاصيل المنتجات المشتراة، عناوين الشحن، وسائل الدفع المستخدمة.
\n- **معلومات التصفح:** عنوان IP، نوع المتصفح، الصفحات التي تزورها، وقت الزيارة عبر ملفات تعريف الارتباط (Cookies).

\n\n## كيفية استخدام معلوماتك

\n\n- معالجة طلباتك وتوصيل المنتجات إليك.
\n- التواصل معك بخصوص طلباتك واستفساراتك.
\n- إرسال العروض الترويجية والنشرة البريدية (يمكنك إلغاء الاشتراك في أي وقت).
\n- تحسين تجربة التسوق وخدماتنا.
\n- الامتثال للمتطلبات القانونية.

\n\n## حماية بياناتك

\n\nنتخذ إجراءات أمنية مناسبة لحماية معلوماتك الشخصية من الوصول غير المصرح به أو التعديل أو الإفصاح. تشمل هذه الإجراءات تشفير كلمات المرور واستخدام بروتوكولات آمنة لنقل البيانات.

\n\n## ملفات تعريف الارتباط (Cookies)

\n\nيستخدم موقعنا ملفات تعريف الارتباط لتحسين تجربة التصفح وتخصيص المحتوى لك. يمكنك تعطيل ملفات تعريف الارتباط من إعدادات متصفحك، لكن قد يؤثر ذلك على بعض وظائف الموقع.

\n\n## مشاركة المعلومات مع أطراف ثالثة

\n\nلا نبيع أو نؤجر معلوماتك الشخصية لأي طرف ثالث. قد نشارك بعض المعلومات مع:

\n\n- شركات الشحن لتوصيل طلباتك.
\n- مزودي خدمات الدفع لمعالجة عمليات الدفع.
\n- الجهات الحكومية عند الضرورة القانونية.

\n\n## حقوقك

\n\n- حق الوصول إلى معلوماتك الشخصية المخزنة.
\n- حق تصحيح أو حذف بياناتك.
\n- حق إلغاء الاشتراك في النشرة البريدية.
\n- حق الاعتراض على معالجة بياناتك.

\n\n## التعديلات على سياسة الخصوصية

\n\nقد نقوم بتحديث سياسة الخصوصية من وقت لآخر. سيتم نشر أي تغييرات على هذه الصفحة مع تحديث تاريخ آخر تعديل.

\n\n## التواصل معنا

\n\nإذا كان لديك أي أسئلة حول سياسة الخصوصية، يمكنك التواصل معنا عبر:
\n- البريد الإلكتروني: info@stylemasr.com
\n- الهاتف: 01234567890

\n\nآخر تحديث: " . date('Y-m-d');
    }

    private function privacyContentEn(): string
    {
        return "At Style Masr, we take your privacy seriously. This policy explains how we collect, use, and protect your personal information when you use our website and services.

\n\n## Information We Collect

\n\n- **Personal Information:** Name, email, phone number, shipping address when creating an account or completing a purchase.
\n- **Order Information:** Product details, shipping addresses, payment methods used.
\n- **Browsing Information:** IP address, browser type, pages visited, visit time through cookies.

\n\n## How We Use Your Information

\n\n- Processing your orders and delivering products.
\n- Communicating with you about your orders and inquiries.
\n- Sending promotional offers and newsletters (you can unsubscribe at any time).
\n- Improving your shopping experience and our services.
\n- Complying with legal requirements.

\n\n## Data Protection

\n\nWe take appropriate security measures to protect your personal information from unauthorized access, alteration, or disclosure. These measures include password encryption and secure data transfer protocols.

\n\n## Cookies

\n\nOur website uses cookies to enhance your browsing experience and personalize content. You can disable cookies in your browser settings, but this may affect some site functionality.

\n\n## Sharing Information with Third Parties

\n\nWe do not sell or rent your personal information to any third party. We may share some information with:

\n\n- Shipping companies to deliver your orders.
\n- Payment service providers to process payments.
\n- Government authorities when legally required.

\n\n## Your Rights

\n\n- Right to access your stored personal information.
\n- Right to correct or delete your data.
\n- Right to unsubscribe from the newsletter.
\n- Right to object to data processing.

\n\n## Changes to Privacy Policy

\n\nWe may update this privacy policy from time to time. Any changes will be posted on this page with an updated date.

\n\n## Contact Us

\n\nIf you have any questions about our privacy policy, you can contact us at:
\n- Email: info@stylemasr.com
\n- Phone: 01234567890

\n\nLast updated: " . date('Y-m-d');
    }

    private function termsContentAr(): string
    {
        return "مرحباً بك في Style Masr. باستخدامك لموقعنا الإلكتروني وخدماتنا، فإنك توافق على الشروط والأحكام التالية. يرجى قراءتها بعناية.

\n\n## قبول الشروط

\n\nباستخدامك لموقع Style Masr أو إتمام أي عملية شراء، فإنك تقر بأنك قرأت ووافقت على هذه الشروط والأحكام. إذا كنت لا توافق عليها، يرجى عدم استخدام الموقع.

\n\n## استخدام الموقع

\n\n- يقتصر استخدام الموقع على الأشخاص الذين بلغوا السن القانونية (18 سنة فأكثر).
\n- يُمنع استخدام الموقع لأي أغراض غير قانونية أو مخالفة للآداب.
\n- لا يجوز نسخ أو إعادة استخدام محتوى الموقع دون الحصول على إذن مسبق.

\n\n## الحسابات

\n\n- أنت مسؤول عن الحفاظ على سرية حسابك وكلمة المرور.
\n- أنت مسؤول عن جميع الأنشطة التي تتم عبر حسابك.
\n- يجب إبلاغنا فوراً عن أي استخدام غير مصرح به لحسابك.

\n\n## المنتجات والأسعار

\n\n- جميع الأسعار معروضة بالجنيه المصري وتشمل الضرائب المطبقة.
\n- نحتفظ بالحق في تعديل الأسعار في أي وقت دون إشعار مسبق.
\n- ألوان وصور المنتجات قد تختلف قليلاً عن الواقع بسبب إعدادات الشاشة.
\n- نحتفظ بالحق في رفض أو إلغاء أي طلب قبل تأكيده.

\n\n## الطلبات والدفع

\n\n- عند تقديم طلب، ستصلك رسالة تأكيد عبر البريد الإلكتروني أو الواتساب.
\n- طرق الدفع المتاحة تشمل الدفع عند الاستلام، البطاقات الائتمانية، والمحافظ الإلكترونية.
\n- يتم تأكيد الطلب بعد التحقق من توفر المنتج واستلام الدفع (في حالة الدفع الإلكتروني).

\n\n## الشحن والتوصيل

\n\n- يتم توصيل الطلبات خلال 2-7 أيام عمل حسب المحافظة.
\n- قد تتأخر التوصيلات بسبب ظروف خارجة عن إرادتنا (الأحوال الجوية، العطلات، إلخ).
\n- رسوم الشحن تُحسب تلقائياً عند إتمام الطلب حسب المحافظة.

\n\n## الاسترجاع والاستبدال

\n\n- يمكنك إرجاع المنتج خلال 14 يوماً من استلامه بشرط أن يكون في حالته الأصلية.
\n- بعض المنتجات غير قابلة للاسترجاع (مثل المنتجات المخفضة، الإكسسوارات).
\n- لطلب الاسترجاع، تواصل معنا خلال المدة المحددة.

\n\n## حدود المسؤولية

\n\n- لا يتحمل Style Masr مسؤولية أي أضرار غير مباشرة ناتجة عن استخدام الموقع.
\n- الموقع يُقدم \"كما هو\" دون أي ضمانات صريحة أو ضمنية.

\n\n## الملكية الفكرية

\n\nجميع المحتويات على موقع Style Masr (الشعار، النصوص، الصور، التصميم) محمية بحقوق الملكية الفكرية ولا يجوز استخدامها دون إذن.

\n\n## التعديلات على الشروط

\n\nقد نقوم بتعديل هذه الشروط من وقت لآخر. الاستمرار في استخدام الموقع بعد التعديلات يعني موافقتك على الشروط المعدلة.

\n\n## القانون الحاكم

\n\nتخضع هذه الشروط والأحكام للقوانين المصرية، وتُفسر وفقاً لها.

\n\n## التواصل معنا

\n\nإذا كان لديك أي أسئلة حول الشروط والأحكام، يمكنك التواصل معنا عبر:
\n- البريد الإلكتروني: info@stylemasr.com
\n- الهاتف: 01234567890

\n\nآخر تحديث: " . date('Y-m-d');
    }

    private function termsContentEn(): string
    {
        return "Welcome to Style Masr. By using our website and services, you agree to the following terms and conditions. Please read them carefully.

\n\n## Acceptance of Terms

\n\nBy using the Style Masr website or completing any purchase, you acknowledge that you have read and agreed to these terms and conditions. If you do not agree, please do not use the website.

\n\n## Use of the Website

\n\n- The website is intended for individuals of legal age (18 years and older).
\n- The website must not be used for any illegal or unethical purposes.
\n- Content from the website may not be copied or reused without prior permission.

\n\n## Accounts

\n\n- You are responsible for maintaining the confidentiality of your account and password.
\n- You are responsible for all activities that occur through your account.
\n- You must notify us immediately of any unauthorized use of your account.

\n\n## Products and Pricing

\n\n- All prices are displayed in Egyptian Pounds and include applicable taxes.
\n- We reserve the right to change prices at any time without prior notice.
\n- Product colors and images may differ slightly due to screen settings.
\n- We reserve the right to refuse or cancel any order before confirmation.

\n\n## Orders and Payment

\n\n- When placing an order, you will receive a confirmation via email or WhatsApp.
\n- Available payment methods include cash on delivery, credit cards, and e-wallets.
\n- Orders are confirmed after verifying product availability and receiving payment (for electronic payments).

\n\n## Shipping and Delivery

\n\n- Orders are delivered within 2-7 business days depending on the governorate.
\n- Deliveries may be delayed due to circumstances beyond our control (weather, holidays, etc.).
\n- Shipping fees are calculated automatically at checkout based on the governorate.

\n\n## Returns and Exchanges

\n\n- You can return a product within 14 days of receipt, provided it is in its original condition.
\n- Some products are non-returnable (such as discounted items, accessories).
\n- To request a return, contact us within the specified period.

\n\n## Limitation of Liability

\n\n- Style Masr is not liable for any indirect damages resulting from the use of the website.
\n- The website is provided \"as is\" without any express or implied warranties.

\n\n## Intellectual Property

\n\nAll content on the Style Masr website (logo, texts, images, design) is protected by intellectual property rights and may not be used without permission.

\n\n## Changes to Terms

\n\nWe may modify these terms from time to time. Continued use of the website after changes constitutes acceptance of the modified terms.

\n\n## Governing Law

\n\nThese terms and conditions are governed by and interpreted in accordance with Egyptian law.

\n\n## Contact Us

\n\nIf you have any questions about the terms and conditions, you can contact us at:
\n- Email: info@stylemasr.com
\n- Phone: 01234567890

\n\nLast updated: " . date('Y-m-d');
    }
}
