<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Product;
use App\Models\ProductColorImage;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductVariantController extends Controller
{
    public function index(Product $product)
    {
        $product->load('variants');
        return view('admin.products.variants.index', compact('product'));
    }

    public function create(Product $product)
    {
        $product->load('attributes.activeValues');
        $attributes = $product->attributes;
        return view('admin.products.variants.create', compact('product', 'attributes'));
    }

    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'stock_quantity' => 'required_without:bulk_mode|integer|min:0',
            'stock_status' => ['required_without:bulk_mode', Rule::in(['in_stock', 'out_of_stock'])],
            'is_active' => 'nullable|boolean',
            'is_default' => 'nullable|boolean',
            'variant_attributes' => 'nullable|array',
            'variant_attributes.*' => 'nullable|integer|exists:attribute_values,id',
            'color_value_id' => 'nullable|integer|exists:attribute_values,id',
            'size_rows' => 'nullable|array',
            'size_rows.*.size_value_id' => 'nullable|integer|exists:attribute_values,id',
            'size_rows.*.stock_quantity' => 'nullable|integer|min:0',
            'size_rows.*.stock_status' => ['nullable', Rule::in(['in_stock', 'out_of_stock'])],
            'size_rows.*.is_active' => 'nullable|boolean',
            'color_images' => 'nullable|array|max:12',
            'color_images.*' => 'nullable|image|max:4096',
        ]);

        if ($request->boolean('bulk_mode')) {
            return $this->storeBulkByColorAndSizes($request, $product);
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_default'] = $request->boolean('is_default');

        // Get attribute values to generate labels and SKU
        $attributeValueIds = $request->input('variant_attributes', []);
        $selectedValues = AttributeValue::with('attribute')
            ->whereIn('id', array_filter($attributeValueIds))
            ->get();

        // Generate name from selected attributes (e.g., "أبيض - Large")
        $names = [];
        foreach ($selectedValues as $val) {
            $names[] = $val->value_ar;
        }
        $validated['name_ar'] = implode(' - ', $names) ?: 'متغير';
        $validated['name_en'] = implode(' - ', $selectedValues->pluck('value_en')->filter()->toArray()) ?: 'Variant';

        // Generate deterministic unique SKU from product SKU + selected value IDs.
        $validated['sku'] = $this->generateVariantSku($product, $attributeValueIds);

        // Use product price by default
        $validated['price'] = $product->price;
        $validated['sale_price'] = $product->sale_price;

        // Store selected attribute values as JSON
        $validated['attributes'] = $attributeValueIds;

        // Handle image upload
        if ($request->hasFile('image')) {
            $imageFile = $request->file('image');
            $path = $imageFile->store('product-variants', 'public');
            $validated['image'] = $path;
        }

        if ($validated['is_default']) {
            $product->variants()->update(['is_default' => false]);
        }

        $variant = $product->variants()->create($validated);

        $this->storeColorImagesIfProvided($request, $product, (array) ($validated['attributes'] ?? []));

        // Update product stock to sum of variants
        $totalStock = $product->variants()->sum('stock_quantity');
        $product->update(['stock_quantity' => $totalStock]);

        return redirect()->route('control-style.products.edit', $product)->with('success', 'تم إضافة المتغير بنجاح.');
    }

    public function edit(Product $product, ProductVariant $variant)
    {
        $product->load('attributes.activeValues');
        $attributes = $product->attributes;
        return view('admin.products.variants.edit', compact('product', 'variant', 'attributes'));
    }

    public function update(Request $request, Product $product, ProductVariant $variant)
    {
        $validated = $request->validate([
            'stock_quantity' => 'required|integer|min:0',
            'stock_status' => ['required', Rule::in(['in_stock', 'out_of_stock'])],
            'is_active' => 'nullable|boolean',
            'is_default' => 'nullable|boolean',
            'variant_attributes' => 'nullable|array',
            'variant_attributes.*' => 'nullable|integer|exists:attribute_values,id',
            'color_images' => 'nullable|array|max:12',
            'color_images.*' => 'nullable|image|max:4096',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_default'] = $request->boolean('is_default');

        // Get attribute values to generate labels and SKU
        $attributeValueIds = $request->input('variant_attributes', []);
        $selectedValues = AttributeValue::with('attribute')
            ->whereIn('id', array_filter($attributeValueIds))
            ->get();

        // Generate name from selected attributes
        $names = [];
        foreach ($selectedValues as $val) {
            $names[] = $val->value_ar;
        }
        $validated['name_ar'] = implode(' - ', $names) ?: 'متغير';
        $validated['name_en'] = implode(' - ', $selectedValues->pluck('value_en')->filter()->toArray()) ?: 'Variant';

        $validated['sku'] = $this->generateVariantSku($product, $attributeValueIds, $variant->id);

        // Use product price
        $validated['price'] = $product->price;
        $validated['sale_price'] = $product->sale_price;

        // Store selected attribute values as JSON
        $validated['attributes'] = $attributeValueIds;

        // Handle image upload
        if ($request->hasFile('image')) {
            $imageFile = $request->file('image');
            // Delete old image if exists
            if ($variant->image) {
                Storage::disk('public')->delete($variant->image);
            }
            $path = $imageFile->store('product-variants', 'public');
            $validated['image'] = $path;
        }

        if ($validated['is_default']) {
            $product->variants()->where('id', '!=', $variant->id)->update(['is_default' => false]);
        }

        $variant->update($validated);

        $this->storeColorImagesIfProvided($request, $product, (array) ($validated['attributes'] ?? []));

        // Keep product stock always in sync with variants total.
        $this->syncProductStock($product);

        return redirect()->route('control-style.products.edit', $product)->with('success', 'تم تحديث المتغير بنجاح.');
    }

public function destroy(Product $product, ProductVariant $variant)
    {
        // Delete variant image
        if ($variant->image) {
            Storage::disk('public')->delete($variant->image);
        }

        $variant->delete();

        $this->syncProductStock($product);

        return redirect()->route('control-style.products.edit', $product)->with('success', 'تم حذف المتغير بنجاح.');
    }

    private function generateVariantSku(Product $product, array $attributeValueIds, ?int $ignoreVariantId = null): string
    {
        $sortedIds = collect($attributeValueIds)
            ->filter(fn($id) => !empty($id))
            ->map(fn($id) => (int) $id)
            ->sort()
            ->values();

        $base = strtoupper(Str::slug($product->sku, '-'));
        if ($base === '') {
            $base = 'PRD-' . $product->id;
        }

        if ($sortedIds->isEmpty()) {
            $candidate = $base . '-VAR';
        } else {
            $candidate = $base . '-' . $sortedIds->implode('-');
        }

        $sku = $candidate;
        $counter = 1;
        while (
            ProductVariant::where('sku', $sku)
                ->when($ignoreVariantId, fn($q) => $q->where('id', '!=', $ignoreVariantId))
                ->exists()
        ) {
            $counter++;
            $sku = $candidate . '-' . $counter;
        }

        return $sku;
    }

    private function syncProductStock(Product $product): void
    {
        $totalStock = (int) $product->variants()->sum('stock_quantity');
        $product->update(['stock_quantity' => $totalStock]);
    }

    private function storeBulkByColorAndSizes(Request $request, Product $product)
    {
        [$colorAttributeId, $sizeAttributeId] = $this->resolveColorAndSizeAttributeIds($product);

        if (!$colorAttributeId || !$sizeAttributeId) {
            return redirect()
                ->route('control-style.products.edit', $product)
                ->with('error', 'يجب أن يحتوي المنتج على خاصية لون وخاصية مقاس لتفعيل إنشاء المتغيرات بهذه الطريقة.');
        }

        $colorValueId = (int) $request->input('color_value_id');
        if (!$colorValueId) {
            return redirect()->route('control-style.products.edit', $product)->with('error', 'يرجى اختيار اللون.');
        }

        $rows = collect($request->input('size_rows', []))
            ->filter(fn($row) => !empty($row['size_value_id']))
            ->values();

        if ($rows->isEmpty()) {
            return redirect()->route('control-style.products.edit', $product)->with('error', 'يرجى إضافة مقاس واحد على الأقل.');
        }

        $selectedValueIds = collect([$colorValueId])
            ->merge($rows->pluck('size_value_id')->map(fn($id) => (int) $id))
            ->unique()
            ->values();

        $valuesMap = AttributeValue::query()
            ->whereIn('id', $selectedValueIds)
            ->get()
            ->keyBy('id');

        foreach ($rows as $row) {
            $sizeValueId = (int) $row['size_value_id'];
            $stockQty = max(0, (int) ($row['stock_quantity'] ?? 0));
            $stockStatus = ($row['stock_status'] ?? 'in_stock') === 'out_of_stock' ? 'out_of_stock' : 'in_stock';
            $isActive = isset($row['is_active']) ? (bool) $row['is_active'] : true;

            $attributeMap = [
                $colorAttributeId => $colorValueId,
                $sizeAttributeId => $sizeValueId,
            ];

            $nameAr = trim(implode(' - ', array_filter([
                optional($valuesMap->get($colorValueId))->value_ar,
                optional($valuesMap->get($sizeValueId))->value_ar,
            ])));
            $nameEn = trim(implode(' - ', array_filter([
                optional($valuesMap->get($colorValueId))->value_en,
                optional($valuesMap->get($sizeValueId))->value_en,
            ])));

            $sku = $this->generateVariantSku($product, array_values($attributeMap));

            $expectedColorId = $colorAttributeId;
            $expectedSizeId = $sizeAttributeId;
            $existing = $product->variants()
                ->get()
                ->first(function ($variant) use ($attributeMap, $expectedColorId, $expectedSizeId) {
                    $attrs = (array) ($variant->attributes ?? []);
                    return isset($attrs[$expectedColorId])
                        && isset($attrs[$expectedSizeId])
                        && (int) $attrs[$expectedColorId] === (int) $attributeMap[$expectedColorId]
                        && (int) $attrs[$expectedSizeId] === (int) $attributeMap[$expectedSizeId];
                });

            $payload = [
                'name_ar' => $nameAr ?: 'متغير',
                'name_en' => $nameEn ?: 'Variant',
                'sku' => $existing ? $existing->sku : $sku,
                'price' => $product->price,
                'sale_price' => $product->sale_price,
                'stock_quantity' => $stockQty,
                'stock_status' => $stockStatus,
                'is_active' => $isActive,
                'is_default' => false,
                'attributes' => $attributeMap,
            ];

            if ($existing) {
                $existing->update($payload);
            } else {
                $product->variants()->create($payload);
            }
        }

        $this->storeColorImagesByColorValue($request, $product, $colorValueId);
        $this->syncProductStock($product);

        return redirect()->route('control-style.products.edit', $product)->with('success', 'تم إضافة متغيرات اللون والمقاسات بنجاح.');
    }

    private function storeColorImagesIfProvided(Request $request, Product $product, array $attributes): void
    {
        if (!$request->hasFile('color_images')) {
            return;
        }

        [$colorAttributeId] = $this->resolveColorAndSizeAttributeIds($product);
        if (!$colorAttributeId) {
            return;
        }

        $colorValueId = isset($attributes[$colorAttributeId]) ? (int) $attributes[$colorAttributeId] : 0;
        if (!$colorValueId) {
            return;
        }

        $this->storeColorImagesByColorValue($request, $product, $colorValueId);
    }

    private function storeColorImagesByColorValue(Request $request, Product $product, int $colorValueId): void
    {
        $files = $request->file('color_images', []);
        if (empty($files)) {
            return;
        }

        $lastOrder = (int) ProductColorImage::where('product_id', $product->id)
            ->where('color_value_id', $colorValueId)
            ->max('sort_order');

        foreach ($files as $index => $file) {
            if (!$file) continue;
            $path = $file->store('product-color-variants', 'public');
            ProductColorImage::create([
                'product_id' => $product->id,
                'color_value_id' => $colorValueId,
                'image_path' => $path,
                'sort_order' => $lastOrder + $index + 1,
            ]);
        }
    }

    private function resolveColorAndSizeAttributeIds(Product $product): array
    {
        $color = Attribute::where('type', 'color')->first();

        $size = Attribute::where(function ($q) {
            $q->where('type', '!=', 'color')
              ->where(function ($sq) {
                  $sq->whereRaw('LOWER(slug) LIKE ?', ['%size%'])
                     ->orWhereRaw('LOWER(name_ar) LIKE ?', ['%مقاس%'])
                     ->orWhereRaw('LOWER(name_en) LIKE ?', ['%size%'])
                     ->orWhereIn('type', ['button', 'select', 'radio']);
              });
        })->first();

        return [$color?->id, $size?->id];
    }
}
