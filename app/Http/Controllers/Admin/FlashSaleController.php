<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FlashSale;
use App\Models\Product;
use Illuminate\Http\Request;

class FlashSaleController extends Controller
{
    public function index()
    {
        $flashSales = FlashSale::with('product')->latest()->paginate(20);
        return view('admin.flash_sales.index', compact('flashSales'));
    }

    public function create()
    {
        $flashSale = new FlashSale();
        $products = Product::where('is_active', true)->where('status', 'published')->orderBy('name_ar')->get();
        return view('admin.flash_sales.create', compact('flashSale', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'sale_price' => 'required|numeric|min:0',
            'quantity_limit' => 'nullable|integer|min:0',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $flashSale = $flashSale = FlashSale::create($data);

        return redirect()->route('control-style.flash_sales.edit', $flashSale)
            ->with('success', 'تم إضافة العرض بنجاح');
    }

    public function edit(FlashSale $flashSale)
    {
        $products = Product::where('is_active', true)->where('status', 'published')->orderBy('name_ar')->get();
        return view('admin.flash_sales.edit', compact('flashSale', 'products'));
    }

    public function update(Request $request, FlashSale $flashSale)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'sale_price' => 'required|numeric|min:0',
            'quantity_limit' => 'nullable|integer|min:0',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $flashSale->update($data);

        return redirect()->route('control-style.flash_sales.edit', $flashSale)
            ->with('success', 'تم تحديث العرض بنجاح');
    }

    public function destroy(FlashSale $flashSale)
    {
        $flashSale->delete();
        return redirect()->route('control-style.flash_sales.index')
            ->with('success', 'تم حذف العرض بنجاح');
    }
}
