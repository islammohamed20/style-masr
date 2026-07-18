<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function index()
    {
        $shippingMethods = ShippingMethod::orderBy('sort_order')->orderBy('name_ar')->get();
        $settings = [
            'cairo_shipping_cost' => Setting::get('cairo_shipping_cost', 80),
            'other_governorates_shipping_cost' => Setting::get('other_governorates_shipping_cost', 110),
            'free_shipping_threshold' => Setting::get('free_shipping_threshold', 500),
        ];
        return view('admin.shipping.index', compact('shippingMethods', 'settings'));
    }

    public function create()
    {
        $governorates = [
            'القاهرة', 'الجيزة', 'الإسكندرية', 'الشرقية', 'الدقهلية', 'البحيرة',
            'المنيا', 'القليوبية', 'سوهاج', 'كفر الشيخ', 'الغربية', 'المنوفية',
            'قنا', 'بورسعيد', 'دمياط', 'الفيوم', 'أسيوط', 'الأقصر',
            'السويس', 'الإسماعيلية', 'أسوان', 'شمال سيناء', 'جنوب سيناء', 'بني سويف',
            'مطروح', 'الوادي الجديد', 'البحر الأحمر',
        ];
        return view('admin.shipping.create', compact('governorates'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'base_cost' => 'required|numeric|min:0',
            'free_shipping_threshold' => 'nullable|numeric|min:0',
            'estimated_delivery_days' => 'nullable|string|max:255',
            'governorates' => 'nullable|array',
            'governorates.*' => 'string',
            'is_active' => 'sometimes|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $request->sort_order ?? 0;

        $shipping = $shipping = ShippingMethod::create($validated);

        return redirect()->route('control-style.shipping.edit', $shipping)
            ->with('success', 'تم إضافة طريقة الشحن بنجاح');
    }

    public function edit(ShippingMethod $shipping)
    {
        $governorates = [
            'القاهرة', 'الجيزة', 'الإسكندرية', 'الشرقية', 'الدقهلية', 'البحيرة',
            'المنيا', 'القليوبية', 'سوهاج', 'كفر الشيخ', 'الغربية', 'المنوفية',
            'قنا', 'بورسعيد', 'دمياط', 'الفيوم', 'أسيوط', 'الأقصر',
            'السويس', 'الإسماعيلية', 'أسوان', 'شمال سيناء', 'جنوب سيناء', 'بني سويف',
            'مطروح', 'الوادي الجديد', 'البحر الأحمر',
        ];
        return view('admin.shipping.edit', compact('shipping', 'governorates'));
    }

    public function update(Request $request, ShippingMethod $shipping)
    {
        $validated = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'base_cost' => 'required|numeric|min:0',
            'free_shipping_threshold' => 'nullable|numeric|min:0',
            'estimated_delivery_days' => 'nullable|string|max:255',
            'governorates' => 'nullable|array',
            'governorates.*' => 'string',
            'is_active' => 'sometimes|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $request->sort_order ?? 0;

        $shipping->update($validated);

        return redirect()->route('control-style.shipping.edit', $shipping)
            ->with('success', 'تم تحديث طريقة الشحن بنجاح');
    }

    public function destroy(ShippingMethod $shipping)
    {
        $shipping->delete();

        return redirect()->route('control-style.shipping.index')
            ->with('success', 'تم حذف طريقة الشحن بنجاح');
    }

    public function updatePrices(Request $request)
    {
        $validated = $request->validate([
            'cairo_shipping_cost' => 'required|numeric|min:0',
            'other_governorates_shipping_cost' => 'required|numeric|min:0',
            'free_shipping_threshold' => 'nullable|numeric|min:0',
        ]);

        Setting::set('cairo_shipping_cost', $validated['cairo_shipping_cost'], 'string', 'shipping');
        Setting::set('other_governorates_shipping_cost', $validated['other_governorates_shipping_cost'], 'string', 'shipping');

        Setting::set('free_shipping_threshold', $validated['free_shipping_threshold'] ?? 0, 'string', 'shipping');

        return redirect()->route('control-style.shipping.index')
            ->with('success', 'تم تحديث أسعار الشحن بنجاح');
    }
}

