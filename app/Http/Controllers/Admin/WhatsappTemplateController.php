<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhatsappTemplate;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class WhatsappTemplateController extends Controller
{
    public function index()
    {
        $templates = WhatsappTemplate::latest()->paginate(20);

        return view('admin.whatsapp_templates.index', compact('templates'));
    }

    public function create()
    {
        $events = $this->getAvailableEvents();

        return view('admin.whatsapp_templates.create', compact('events'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:whatsapp_templates,slug',
            'trigger_event' => 'nullable|string|max:255',
            'content' => 'required|string',
            'is_active' => 'boolean',
            'auto_send' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['auto_send'] = $request->boolean('auto_send', false);

        WhatsappTemplate::create($validated);

        return redirect()->route('control-style.whatsapp.templates.index')
            ->with('success', 'تم إنشاء القالب بنجاح');
    }

    public function edit(WhatsappTemplate $template)
    {
        $events = $this->getAvailableEvents();

        return view('admin.whatsapp_templates.edit', compact('template', 'events'));
    }

    public function update(Request $request, WhatsappTemplate $template)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:whatsapp_templates,slug,' . $template->id,
            'trigger_event' => 'nullable|string|max:255',
            'content' => 'required|string',
            'is_active' => 'boolean',
            'auto_send' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['auto_send'] = $request->boolean('auto_send', false);

        $template->update($validated);

        return redirect()->route('control-style.whatsapp.templates.index')
            ->with('success', 'تم تحديث القالب بنجاح');
    }

    public function destroy(WhatsappTemplate $template)
    {
        $template->delete();

        return redirect()->route('control-style.whatsapp.templates.index')
            ->with('success', 'تم حذف القالب بنجاح');
    }

    public function test(Request $request, WhatsappTemplate $template)
    {
        $request->validate([
            'phone' => 'required|string',
        ]);

        $data = $request->input('data', []);
        $message = $template->render($data);

        $result = app(WhatsAppService::class)->send($request->phone, $message);

        return response()->json($result);
    }

    private function getAvailableEvents(): array
    {
        return [
            'order.created' => 'إنشاء طلب جديد',
            'order.confirmed' => 'تأكيد الطلب',
            'order.shipped' => 'شحن الطلب',
            'order.delivered' => 'توصيل الطلب',
            'order.cancelled' => 'إلغاء الطلب',
            'otp.registration' => 'رمز تحقق - تسجيل جديد',
            'otp.login' => 'رمز تحقق - تسجيل الدخول',
            'cart.abandoned' => 'عربة متروكة',
            'welcome' => 'ترحيب بعميل جديد',
            'coupon.sent' => 'إرسال كوبون',
            'manual' => 'إرسال يدوي',
        ];
    }
}
