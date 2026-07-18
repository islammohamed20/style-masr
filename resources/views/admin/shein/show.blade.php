@extends('layouts.admin')

@section('title', 'تفاصيل المنتج - Syncing Shein')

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

    $allImages = [];
    if (is_array($sheinProduct->image_urls ?? null)) {
        $allImages = array_values(array_filter($sheinProduct->image_urls));
    }
    if (!empty($sheinProduct->main_image_url)) {
        array_unshift($allImages, $sheinProduct->main_image_url);
    }
    if (!empty($sheinProduct->colors_json) && is_array($sheinProduct->colors_json)) {
        foreach ($sheinProduct->colors_json as $c) {
            if (!is_array($c)) continue;
            if (!empty($c['image'])) $allImages[] = $c['image'];
            if (!empty($c['all_images']) && is_array($c['all_images'])) {
                foreach ($c['all_images'] as $img) if (!empty($img)) $allImages[] = $img;
            }
        }
    }
    if (!empty($sheinProduct->color_images_json) && is_array($sheinProduct->color_images_json)) {
        foreach ($sheinProduct->color_images_json as $ci) {
            if (!is_array($ci)) continue;
            if (!empty($ci['main_image'])) $allImages[] = $ci['main_image'];
            if (!empty($ci['image'])) $allImages[] = $ci['image'];
            if (!empty($ci['url'])) $allImages[] = $ci['url'];
            if (!empty($ci['all_images']) && is_array($ci['all_images'])) {
                foreach ($ci['all_images'] as $img) if (!empty($img)) $allImages[] = $img;
            }
        }
    }
    $allImages = array_values(array_unique(array_filter($allImages)));
    $heroImage = $allImages[0] ?? null;
@endphp

<div class="mb-6">
    <a href="{{ route('control-style.shein.index') }}" class="text-sm text-gray-500 hover:text-gray-700 transition">
        <i class="fas fa-arrow-right"></i> العودة للقائمة
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Product Info --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-start gap-4">
                @if($heroImage)
                <img src="{{ $heroImage }}" alt="" class="w-32 h-32 rounded-2xl object-cover bg-gray-100 flex-shrink-0">
                @else
                <div class="w-32 h-32 rounded-2xl bg-gray-100 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-image text-4xl text-gray-300"></i>
                </div>
                @endif
                <div class="flex-1">
                    <h1 class="text-xl font-black text-gray-900 mb-2">{{ $sheinProduct->name ?? 'بدون اسم' }}</h1>
                    <div class="flex flex-wrap gap-2 mb-3">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-pink-100 text-pink-700">
                            Shein ID: {{ $sheinProduct->shein_id }}
                        </span>
                        @php
                        $statusColors = ['pending' => 'yellow', 'selected' => 'blue', 'imported' => 'green', 'skipped' => 'gray'];
                        $statusLabels = ['pending' => 'بانتظار', 'selected' => 'محدد', 'imported' => 'مستورد', 'skipped' => 'تخطي'];
                        $color = $statusColors[$sheinProduct->status] ?? 'gray';
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-{{ $color }}-100 text-{{ $color }}-700">
                            {{ $statusLabels[$sheinProduct->status] ?? $sheinProduct->status }}
                        </span>
                    </div>
                    <div class="text-sm text-gray-500">القسم: <span class="font-semibold text-gray-700">{{ $sheinProduct->shein_category }}</span></div>
                </div>
            </div>
        </div>

        {{-- Price Info --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h2 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                <i class="fas fa-dollar-sign text-[#C9A84C]"></i> بيانات السعر
            </h2>
            <div class="grid grid-cols-3 gap-4">
                <div class="bg-gray-50 rounded-xl p-4 text-center">
                    <div class="text-xs text-gray-500 mb-1">السعر</div>
                    <div class="text-lg font-black text-gray-900">{{ $basePriceEgp ? number_format($basePriceEgp, 2) : '—' }}</div>
                    <div class="text-xs text-gray-400">EGP</div>
                </div>
                <div class="bg-gray-50 rounded-xl p-4 text-center">
                    <div class="text-xs text-gray-500 mb-1">سعر التخفيض</div>
                    <div class="text-lg font-black text-red-600">{{ $salePriceEgp ? number_format($salePriceEgp, 2) : '—' }}</div>
                </div>
                <div class="bg-gray-50 rounded-xl p-4 text-center">
                    <div class="text-xs text-gray-500 mb-1">العملة</div>
                    <div class="text-lg font-black text-gray-900">EGP</div>
                </div>
            </div>
        </div>

        {{-- Description --}}
        @if($sheinProduct->brand_name)
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h2 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                <i class="fas fa-tag text-pink-500"></i> العلامة التجارية
            </h2>
            <div class="flex items-center gap-3">
                @if($sheinProduct->brand)
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold bg-pink-100 text-pink-700">
                    <i class="fas fa-check-circle text-xs ml-1"></i> {{ $sheinProduct->brand->name_ar }}
                </span>
                <span class="text-xs text-gray-400">(مرتبطة بالفعل)</span>
                @else
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold bg-gray-100 text-gray-700">
                    {{ $sheinProduct->brand_name }}
                </span>
                <span class="text-xs text-gray-400">— سيتم إنشاؤها عند الاستيراد</span>
                @endif
            </div>
        </div>
        @endif

        {{-- Description --}}
        @if($sheinProduct->description)
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h2 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                <i class="fas fa-align-left text-[#C9A84C]"></i> الوصف
            </h2>
            <p class="text-sm text-gray-600 leading-relaxed">{{ $sheinProduct->description }}</p>
        </div>
        @endif

        {{-- Images Gallery --}}
        @if(count($allImages) > 0)
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h2 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                <i class="fas fa-images text-[#C9A84C]"></i> صور المنتج ({{ count($allImages) }})
            </h2>
            <div class="grid grid-cols-4 md:grid-cols-6 gap-3">
                @foreach($allImages as $imgUrl)
                <a href="{{ $imgUrl }}" target="_blank" class="block rounded-xl overflow-hidden bg-gray-100 aspect-square hover:opacity-80 transition">
                    <img src="{{ $imgUrl }}" alt="" class="w-full h-full object-cover" loading="lazy">
                </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Variants --}}
        @if($sheinProduct->variants_json)
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h2 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                <i class="fas fa-palette text-[#C9A84C]"></i> المتغيرات
            </h2>
            <div class="max-h-80 overflow-y-auto border border-gray-100 rounded-xl">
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
                            $vPrice = $v['price'] ?? ($v['sale_price'] ?? null);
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

        {{-- Attributes JSON --}}
        @if($sheinProduct->attributes_json)
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h2 class="font-bold text-gray-900 mb-3 flex items-center gap-2">
                <i class="fas fa-list text-[#C9A84C]"></i> الخصائص
            </h2>
            <pre class="bg-gray-50 rounded-xl p-4 text-xs text-gray-600 overflow-x-auto max-h-64">{{ json_encode($sheinProduct->attributes_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
        </div>
        @endif

        {{-- Colors --}}
        @if($sheinProduct->colors_json && count($sheinProduct->colors_json) > 0)
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h2 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                <i class="fas fa-palette text-pink-500"></i> الألوان ({{ count($sheinProduct->colors_json) }})
            </h2>
            <div class="flex flex-wrap gap-3">
                @foreach($sheinProduct->colors_json as $color)
                    @php
                        $colorName = is_array($color) ? ($color['name'] ?? $color['value'] ?? json_encode($color, JSON_UNESCAPED_UNICODE)) : $color;
                        $colorHex = is_array($color) ? ($color['hex'] ?? $color['code'] ?? null) : null;
                        $colorImg = is_array($color) ? ($color['image'] ?? null) : null;
                    @endphp
                    <div class="flex items-center gap-2 bg-gray-50 rounded-xl px-3 py-2">
                        @if($colorHex)
                        <span class="w-6 h-6 rounded-full border-2 border-gray-200 flex-shrink-0" style="background-color: {{ $colorHex }}"></span>
                        @elseif($colorImg)
                        <img src="{{ $colorImg }}" class="w-6 h-6 rounded-full object-cover border-2 border-gray-200 flex-shrink-0">
                        @else
                        <span class="w-6 h-6 rounded-full bg-gray-200 flex-shrink-0 flex items-center justify-center">
                            <i class="fas fa-circle text-[8px] text-gray-400"></i>
                        </span>
                        @endif
                        <span class="text-sm font-medium text-gray-700">{{ $colorName }}</span>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Sizes --}}
        @if($sheinProduct->sizes_json && count($sheinProduct->sizes_json) > 0)
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h2 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                <i class="fas fa-ruler text-blue-500"></i> المقاسات ({{ count($sheinProduct->sizes_json) }})
            </h2>
            <div class="flex flex-wrap gap-2">
                @foreach($sheinProduct->sizes_json as $size)
                    @php
                        $sizeName = is_array($size) ? ($size['name'] ?? $size['value'] ?? json_encode($size, JSON_UNESCAPED_UNICODE)) : $size;
                    @endphp
                    <span class="inline-flex items-center px-4 py-2 rounded-xl bg-gray-50 text-sm font-semibold text-gray-700 border border-gray-200">
                        {{ $sizeName }}
                    </span>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Color Images --}}
        @if($sheinProduct->color_images_json && count($sheinProduct->color_images_json) > 0)
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h2 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                <i class="fas fa-image text-purple-500"></i> صور الألوان ({{ count($sheinProduct->color_images_json) }})
            </h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                @foreach($sheinProduct->color_images_json as $ciKey => $ci)
                    @php
                        $ciColor = is_array($ci) ? ($ci['color'] ?? $ci['name'] ?? (is_string($ciKey) ? $ciKey : 'غير محدد')) : (is_string($ciKey) ? $ciKey : 'غير محدد');
                        $ciUrl = is_array($ci) ? ($ci['main_image'] ?? ($ci['image'] ?? ($ci['url'] ?? (!empty($ci['all_images'][0]) ? $ci['all_images'][0] : null)))) : null;
                    @endphp
                    @if($ciUrl)
                    <div class="text-center">
                        <img src="{{ $ciUrl }}" alt="{{ $ciColor }}" class="w-full aspect-square rounded-xl object-cover bg-gray-100 mb-1">
                        <span class="text-xs text-gray-500">{{ $ciColor }}</span>
                    </div>
                    @endif
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Sidebar Actions --}}
    <div class="space-y-4">
        {{-- Status Change --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-900 mb-4">تغيير الحالة</h3>
            <form action="{{ route('control-style.shein.update-status', $sheinProduct) }}" method="POST">
                @csrf
                @method('PATCH')
                <select name="status" class="w-full rounded-xl border-gray-300 bg-gray-50 text-sm py-2.5 px-3 mb-3">
                    <option value="pending" {{ $sheinProduct->status === 'pending' ? 'selected' : '' }}>بانتظار المراجعة</option>
                    <option value="selected" {{ $sheinProduct->status === 'selected' ? 'selected' : '' }}>محدد للاستيراد</option>
                    <option value="imported" {{ $sheinProduct->status === 'imported' ? 'selected' : '' }}>تم الاستيراد</option>
                    <option value="skipped" {{ $sheinProduct->status === 'skipped' ? 'selected' : '' }}>تم التخطي</option>
                </select>
                <button type="submit" class="w-full btn-primary py-2.5 text-sm">تحديث الحالة</button>
            </form>
        </div>

        {{-- Import Action --}}
        @if($sheinProduct->status !== 'imported')
        <a href="{{ route('control-style.shein.import', $sheinProduct) }}" class="block bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-2xl p-4 text-center font-bold hover:from-green-600 hover:to-emerald-700 transition shadow-lg">
            <i class="fas fa-download text-lg mb-1"></i><br>
            استيراد المنتج
        </a>
        @else
        <div class="bg-green-50 rounded-2xl p-4 text-center">
            <i class="fas fa-check-circle text-2xl text-green-500 mb-1"></i>
            <p class="text-sm font-semibold text-green-700">تم استيراد هذا المنتج</p>
            @if($sheinProduct->product_id)
            <a href="{{ route('control-style.products.show', $sheinProduct->product_id) }}" class="text-xs text-green-600 hover:underline mt-1 block">
                عرض المنتج #{{ $sheinProduct->product_id }}
            </a>
            @endif
        </div>
        @endif

        {{-- Shein Link --}}
        @if($sheinProduct->url)
        <a href="{{ $sheinProduct->url }}" target="_blank" class="block bg-white rounded-2xl p-4 shadow-sm border border-gray-100 hover:bg-gray-50 transition">
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 bg-pink-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-external-link-alt text-pink-600"></i>
                </span>
                <div>
                    <div class="text-sm font-semibold text-gray-900">رابط Shein</div>
                    <div class="text-xs text-gray-400 truncate max-w-[180px]">{{ $sheinProduct->url }}</div>
                </div>
            </div>
        </a>
        @endif

        {{-- Linked Category --}}
        @if($sheinProduct->category)
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
            <div class="text-xs text-gray-500 mb-1">التصنيف المرتبط</div>
            <div class="text-sm font-semibold text-gray-900">{{ $sheinProduct->category->name_ar }}</div>
        </div>
        @endif

        {{-- Delete --}}
        <form action="{{ route('control-style.shein.destroy', $sheinProduct) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
            @csrf
            @method('DELETE')
            <button type="submit" class="w-full bg-red-50 text-red-600 rounded-2xl p-3 text-sm font-semibold hover:bg-red-100 transition">
                <i class="fas fa-trash-alt"></i> حذف من القائمة
            </button>
        </form>
    </div>
</div>
@endsection
