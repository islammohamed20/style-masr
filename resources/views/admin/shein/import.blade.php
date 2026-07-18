@extends('layouts.admin')

@section('title', 'استيراد منتج - Syncing Shein')

@section('content')
@php
    $toEgp = function ($amount, $currency = 'EGP') {
        if (!is_numeric($amount)) return null;
        $curr = mb_strtoupper(trim((string)$currency));
        $curr = str_replace(['ر.س', 'SR'], 'SAR', $curr);
        $rates = [
            'EGP' => 1.0,
            'SAR' => 12.67,
            'USD' => 47.50,
            'AED' => 12.94,
            'KWD' => 154.70,
        ];
        $rate = $rates[$curr] ?? 1.0;
        return (float)$amount * $rate;
    };

    $basePriceEgp = $toEgp($sheinProduct->price, $sheinProduct->currency);
    $salePriceEgp = $toEgp($sheinProduct->sale_price, $sheinProduct->currency);

    $previewImages = [];
    if (is_array($sheinProduct->image_urls ?? null)) {
        $previewImages = array_values(array_filter($sheinProduct->image_urls));
    }
    if (!empty($sheinProduct->main_image_url)) {
        array_unshift($previewImages, $sheinProduct->main_image_url);
    }
    if (!empty($sheinProduct->colors_json) && is_array($sheinProduct->colors_json)) {
        foreach ($sheinProduct->colors_json as $c) {
            if (is_array($c) && !empty($c['image'])) $previewImages[] = $c['image'];
            if (is_array($c) && !empty($c['all_images']) && is_array($c['all_images'])) {
                foreach ($c['all_images'] as $img) if (!empty($img)) $previewImages[] = $img;
            }
        }
    }
    $previewImages = array_values(array_unique(array_filter($previewImages)));
@endphp

<div class="mb-6">
    <a href="{{ route('control-style.shein.index') }}" class="text-sm text-gray-500 hover:text-gray-700 transition">
        <i class="fas fa-arrow-right"></i> العودة للقائمة
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Import Form --}}
    <div class="lg:col-span-2">
        <form action="{{ route('control-style.shein.import-store', $sheinProduct) }}" method="POST">
            @csrf
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 space-y-5">
                <h2 class="text-xl font-black text-gray-900 flex items-center gap-2">
                    <i class="fas fa-download text-green-500"></i> استيراد المنتج
                </h2>

                {{-- Shein Preview --}}
                <div class="bg-gray-50 rounded-xl p-4 flex items-center gap-4">
                    @if($sheinProduct->main_image_url)
                    <img src="{{ $sheinProduct->main_image_url }}" alt="" class="w-20 h-20 rounded-xl object-cover">
                    @endif
                    <div>
                        <div class="font-bold text-gray-900">{{ $sheinProduct->name ?? 'بدون اسم' }}</div>
                        <div class="text-sm text-gray-500">Shein ID: {{ $sheinProduct->shein_id }} | القسم: {{ $sheinProduct->shein_category }}</div>
                        <div class="text-sm">
                            @if($salePriceEgp)
                            <span class="text-red-600 font-bold">{{ number_format($salePriceEgp, 2) }} EGP</span>
                            @if($basePriceEgp)
                            <span class="line-through text-gray-400 mx-1">{{ number_format($basePriceEgp, 2) }} EGP</span>
                            @endif
                            @else
                            <span class="font-bold">{{ $basePriceEgp ? number_format($basePriceEgp, 2) . ' EGP' : '—' }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Category --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">التصنيف *</label>
                    <select name="category_id" required class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white py-2.5 px-3">
                        <option value="">اختر التصنيف</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name_ar }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Brand --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">العلامة التجارية</label>
                    @if($sheinProduct->brand_name)
                    <div class="flex items-center gap-2 mb-2 p-2 bg-pink-50 rounded-lg">
                        <i class="fas fa-tag text-pink-500 text-xs"></i>
                        <span class="text-xs text-pink-700">التجارة من Shein: <strong>{{ $sheinProduct->brand_name }}</strong></span>
                        <span class="text-xs text-pink-400">— سيتم إنشاؤها تلقائياً إذا لم تختر واحدة</span>
                    </div>
                    @endif
                    <select name="brand_id" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white py-2.5 px-3">
                        <option value="">اختر علامة تجارية موجودة (اختياري)</option>
                        @foreach($brands as $b)
                        <option value="{{ $b->id }}" {{ old('brand_id') == $b->id || $sheinProduct->brand_id == $b->id ? 'selected' : '' }}>{{ $b->name_ar }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Names --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">الاسم بالعربية *</label>
                        <input type="text" name="name_ar" value="{{ old('name_ar', $sheinProduct->name) }}" required
                               class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white py-2.5 px-3">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">الاسم بالإنجليزية</label>
                        <input type="text" name="name_en" value="{{ old('name_en', $sheinProduct->name) }}"
                               class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white py-2.5 px-3">
                    </div>
                </div>

                {{-- Prices --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">السعر (EGP) *</label>
                        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $basePriceEgp) }}" required
                               class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white py-2.5 px-3">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">سعر التخفيض (EGP)</label>
                        <input type="number" step="0.01" min="0" name="sale_price" value="{{ old('sale_price', $salePriceEgp) }}"
                               class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white py-2.5 px-3">
                    </div>
                </div>

                {{-- Descriptions --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">الوصف بالعربية</label>
                    <textarea name="description_ar" rows="4" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white py-2.5 px-3">{{ old('description_ar', $sheinProduct->description) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">الوصف بالإنجليزية</label>
                    <textarea name="description_en" rows="4" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white py-2.5 px-3">{{ old('description_en', $sheinProduct->description) }}</textarea>
                </div>

                {{-- Is Active --}}
                <div class="flex items-center gap-3">
                    <label class="flex items-center gap-2 text-sm cursor-pointer p-2 rounded-lg hover:bg-white transition">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-400 text-green-600">
                        تفعيل المنتج بعد الاستيراد
                    </label>
                </div>

                {{-- Submit --}}
                <div class="flex gap-3 pt-2">
                    <a href="{{ route('control-style.shein.index') }}" class="btn-outline py-2.5 px-6">إلغاء</a>
                    <button type="submit" class="bg-gradient-to-r from-green-500 to-emerald-600 text-white py-2.5 px-8 rounded-xl font-bold hover:from-green-600 hover:to-emerald-700 transition shadow-lg">
                        <i class="fas fa-download"></i> استيراد المنتج
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Sidebar: Images Preview --}}
    <div class="space-y-4">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                <i class="fas fa-images text-[#C9A84C]"></i> الصور ({{ count($previewImages) }})
            </h3>
            <p class="text-xs text-gray-400 mb-3">سيتم تحميل الصور تلقائياً عند الاستيراد</p>
            <div class="grid grid-cols-3 gap-2">
                @if(!empty($previewImages[0]))
                <div class="aspect-square rounded-lg overflow-hidden ring-2 ring-green-400">
                    <img src="{{ $previewImages[0] }}" alt="" class="w-full h-full object-cover">
                </div>
                @endif
                @foreach(array_slice($previewImages, 1) as $imgUrl)
                <div class="aspect-square rounded-lg overflow-hidden">
                    <img src="{{ $imgUrl }}" alt="" class="w-full h-full object-cover" loading="lazy">
                </div>
                @endforeach
            </div>
        </div>

        @if($sheinProduct->variants_json)
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                <i class="fas fa-palette text-[#C9A84C]"></i> المتغيرات
            </h3>
            <div class="max-h-72 overflow-y-auto border border-gray-100 rounded-xl">
                <table class="w-full text-xs">
                    <thead class="bg-gray-50 sticky top-0">
                        <tr>
                            <th class="text-right px-3 py-2">اللون</th>
                            <th class="text-right px-3 py-2">المقاس</th>
                            <th class="text-right px-3 py-2">السعر</th>
                            <th class="text-right px-3 py-2">الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sheinProduct->variants_json as $variant)
                        @php
                            $v = is_array($variant) ? $variant : [];
                            $vColor = $v['color'] ?? '—';
                            $vSize = $v['size'] ?? '—';
                            $vPrice = $v['price'] ?? null;
                            $vCurrency = $v['currency'] ?? $sheinProduct->currency;
                            $vPriceEgp = $toEgp($vPrice, $vCurrency);
                            $vAvailable = array_key_exists('available', $v) ? (bool)$v['available'] : true;
                        @endphp
                        <tr class="border-t border-gray-100">
                            <td class="px-3 py-2 text-gray-700">{{ $vColor }}</td>
                            <td class="px-3 py-2 text-gray-700">{{ $vSize }}</td>
                            <td class="px-3 py-2 text-gray-900 font-semibold">
                                @if(is_numeric($vPriceEgp) && (float)$vPriceEgp > 0)
                                    {{ number_format((float)$vPriceEgp, 2) }} EGP
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-3 py-2">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full {{ $vAvailable ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">
                                    {{ $vAvailable ? 'متاح' : 'نفد' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        {{-- Colors Preview --}}
        @if($sheinProduct->colors_json && count($sheinProduct->colors_json) > 0)
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                <i class="fas fa-palette text-pink-500"></i> الألوان ({{ count($sheinProduct->colors_json) }})
            </h3>
            <p class="text-xs text-gray-400 mb-2">سيتم إنشاء متغير لكل لون</p>
            <div class="flex flex-wrap gap-2">
                @foreach($sheinProduct->colors_json as $color)
                    @php
                        $colorName = is_array($color) ? ($color['name'] ?? $color['value'] ?? json_encode($color, JSON_UNESCAPED_UNICODE)) : $color;
                        $colorHex = is_array($color) ? ($color['hex'] ?? $color['code'] ?? null) : null;
                        $colorImage = is_array($color) ? ($color['image'] ?? (!empty($color['all_images'][0]) ? $color['all_images'][0] : null)) : null;
                    @endphp
                    <div class="flex items-center gap-1.5 bg-gray-50 rounded-lg px-2.5 py-1.5">
                        @if($colorImage)
                        <img src="{{ $colorImage }}" alt="{{ $colorName }}" class="w-4 h-4 rounded-full object-cover border border-gray-200">
                        @endif
                        @if($colorHex)
                        <span class="w-4 h-4 rounded-full border border-gray-200" style="background-color: {{ $colorHex }}"></span>
                        @endif
                        <span class="text-xs font-medium text-gray-700">{{ $colorName }}</span>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Sizes Preview --}}
        @if($sheinProduct->sizes_json && count($sheinProduct->sizes_json) > 0)
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                <i class="fas fa-ruler text-blue-500"></i> المقاسات ({{ count($sheinProduct->sizes_json) }})
            </h3>
            <p class="text-xs text-gray-400 mb-2">سيتم إنشاء متغير لكل مقاس</p>
            <div class="flex flex-wrap gap-1.5">
                @foreach($sheinProduct->sizes_json as $size)
                    @php
                        $sizeName = is_array($size) ? ($size['name'] ?? $size['value'] ?? json_encode($size, JSON_UNESCAPED_UNICODE)) : $size;
                    @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-lg bg-gray-50 text-xs font-semibold text-gray-700 border border-gray-200">
                        {{ $sizeName }}
                    </span>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Variants Matrix Preview --}}
        @if(($sheinProduct->colors_json && count($sheinProduct->colors_json) > 0) && ($sheinProduct->sizes_json && count($sheinProduct->sizes_json) > 0))
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-900 mb-2 flex items-center gap-2">
                <i class="fas fa-th text-green-500"></i> مصفوفة المتغيرات
            </h3>
            <p class="text-xs text-gray-400 mb-3">سيتم إنشاء {{ count($sheinProduct->colors_json) }} × {{ count($sheinProduct->sizes_json) }} = <strong class="text-green-600">{{ count($sheinProduct->colors_json) * count($sheinProduct->sizes_json) }}</strong> متغير</p>
        </div>
        @elseif($sheinProduct->colors_json && count($sheinProduct->colors_json) > 0)
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-900 mb-2 flex items-center gap-2">
                <i class="fas fa-th text-green-500"></i> المتغيرات المتوقعة
            </h3>
            <p class="text-xs text-gray-400">سيتم إنشاء <strong class="text-green-600">{{ count($sheinProduct->colors_json) }}</strong> متغير (لون واحد لكل متغير)</p>
        </div>
        @elseif($sheinProduct->sizes_json && count($sheinProduct->sizes_json) > 0)
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-900 mb-2 flex items-center gap-2">
                <i class="fas fa-th text-green-500"></i> المتغيرات المتوقعة
            </h3>
            <p class="text-xs text-gray-400">سيتم إنشاء <strong class="text-green-600">{{ count($sheinProduct->sizes_json) }}</strong> متغير (مقاس واحد لكل متغير)</p>
        </div>
        @endif
    </div>
</div>
@endsection
