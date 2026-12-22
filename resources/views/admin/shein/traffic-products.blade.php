@extends('layouts.admin')

@section('title', 'منتجات Traffic - تطبيق SHEIN')

@section('content')
<div class="container mx-auto px-4 py-8">
    {{-- Header --}}
    <div class="mb-6" x-data="bulkImportData()">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('control-style.shein.index') }}" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-arrow-right"></i>
                </a>
                <div>
                    <h1 class="text-2xl font-bold">منتجات Traffic</h1>
                    <p class="text-gray-600 text-sm">المنتجات المستخرجة من تطبيق SHEIN عبر Reqable Traffic</p>
                </div>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <div class="flex flex-col gap-1 w-48 shrink-0">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-gray-700">
                            <i class="fas fa-box text-primary-600"></i>
                            <span id="product-count">{{ $totalProducts }}</span>/{{ $trafficLimit }} منتج
                        </span>
                    </div>
                    <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div id="traffic-progress" class="bg-primary-500 h-full rounded-full transition-all duration-500" style="width: {{ min(100, ($totalProducts / $trafficLimit) * 100) }}%"></div>
                    </div>
                </div>
                <span id="limit-message" class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold {{ $reachedLimit ? '' : 'hidden' }}">
                    تم الوصول لـ {{ $trafficLimit }} منتج
                </span>
                <button id="btn-refresh" onclick="refreshProducts()" class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-bold hover:bg-blue-200 transition">
                    <i class="fas fa-sync-alt" id="refresh-icon"></i> تحديث
                </button>
                <form method="POST" action="{{ route('control-style.shein.traffic-clear') }}" onsubmit="return confirm('هل أنت متأكد من مسح جميع بيانات Traffic؟ سيتم حذف جميع السجلات نهائياً.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-bold hover:bg-red-200 transition">
                        <i class="fas fa-trash-alt"></i> مسح
                    </button>
                </form>
            </div>
        </div>

        {{-- Bulk Import Action Bar --}}
        <div x-show="selectedCount > 0" 
             x-transition
             class="mt-4 bg-gradient-to-r from-primary-500 to-primary-700 text-white rounded-xl p-4 shadow-md border border-white/10">
            <div class="flex items-center justify-between flex-wrap gap-3">
                <div class="flex items-center gap-3">
                    <i class="fas fa-check-circle text-xl"></i>
                    <span class="font-bold text-lg">
                        <span x-text="selectedCount"></span> منتج محدد
                    </span>
                    <span class="text-sm bg-white/20 px-2 py-1 rounded" x-show="bulkCategoryId && bulkCategoryId !== 'auto'">
                        سيتم استيرادهم إلى تصنيف به <span x-text="categoryProductCounts[bulkCategoryId] ?? 0"></span> منتج حالياً
                    </span>
                    <span class="text-sm bg-white/20 px-2 py-1 rounded" x-show="bulkCategoryId === 'auto'">
                        سيتم تحديد الفئة تلقائيًا لكل منتج
                    </span>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    <div class="flex items-center gap-2 bg-white/20 rounded-lg px-3 py-2 flex-1 min-w-[200px]">
                        <label class="text-sm whitespace-nowrap">التصنيف:</label>
                        <select x-model="bulkCategoryId" @change="updateCategoryInfo()" class="bg-white text-gray-900 px-3 py-1 rounded text-sm focus:ring-2 focus:ring-white w-full">
                            <option value="auto">تحديد تلقائي لكل منتج</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" x-text="getCategoryOptionText({{ $cat->id }}, '{{ $cat->name_ar }}')">{{ $cat->name_ar }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button @click="bulkImport()" :disabled="importing" 
                            class="px-4 py-2 bg-white text-primary-700 rounded-lg font-bold hover:bg-primary-50 transition disabled:opacity-50 disabled:cursor-not-allowed whitespace-nowrap">
                        <i class="fas fa-download" :class="{'fa-spin': importing}"></i>
                        <span x-text="importing ? 'جاري...' : 'استيراد'"></span>
                    </button>
                    <button @click="clearSelection()" class="px-3 py-2 bg-white/20 hover:bg-white/30 rounded-lg transition whitespace-nowrap">
                        <i class="fas fa-times"></i> إلغاء
                    </button>
                </div>
            </div>
            <div x-show="importing" class="mt-3">
                <div class="bg-white/20 rounded-full h-2 overflow-hidden">
                    <div class="bg-white h-full transition-all duration-300" 
                         :style="`width: ${importProgress}%`"></div>
                </div>
                <p class="text-sm mt-1 text-center">
                    <span x-text="importedCount"></span> من <span x-text="selectedCount"></span> تم استيرادهم
                </p>
            </div>
        </div>
    </div>

    @php
    $pageProducts = $paginator->items();
    @endphp

    {{-- Filters & Sorting --}}
    @if($totalProducts > 0)
    <div class="bg-white rounded-lg shadow border border-gray-100 p-4 mb-6" x-data="filtersData()">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- Search --}}
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">بحث في اسم المنتج</label>
                <input type="text" x-model="filters.search" @input="applyFilters()" 
                       placeholder="ابحث..."
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
            </div>

            {{-- Category Filter --}}
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">تصنيف الموقع</label>
                <select x-model="filters.category" @change="applyFilters()"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
                    <option value="">الكل</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name_ar }}</option>
                    @endforeach
                    <option value="unmapped">غير مصنف (بحاجة لتحديد)</option>
                </select>
            </div>

            {{-- Price Range --}}
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">نطاق السعر (SAR)</label>
                <div class="flex gap-2">
                    <input type="number" x-model.number="filters.minPrice" @input="applyFilters()" 
                           placeholder="من" min="0"
                           class="w-1/2 px-2 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
                    <input type="number" x-model.number="filters.maxPrice" @input="applyFilters()" 
                           placeholder="إلى" min="0"
                           class="w-1/2 px-2 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
                </div>
            </div>

            {{-- Discount Filter --}}
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">الخصومات</label>
                <select x-model="filters.hasDiscount" @change="applyFilters()"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
                    <option value="">الكل</option>
                    <option value="yes">منتجات عليها خصم فقط</option>
                    <option value="no">بدون خصم</option>
                </select>
            </div>
        </div>

        {{-- Sorting & Actions --}}
        <div class="flex items-center justify-between mt-4 pt-4 border-t flex-wrap gap-3">
            <div class="flex items-center gap-3 flex-wrap">
                <label class="flex items-center gap-2 cursor-pointer px-3 py-1.5 bg-purple-50 text-purple-700 rounded-lg hover:bg-purple-100 transition">
                    <input type="checkbox" 
                           @change="window.dispatchEvent(new CustomEvent('toggle-all-products', { detail: $event.target.checked }))"
                           class="rounded border-purple-300 text-purple-600 focus:ring-purple-500">
                    <span class="text-sm font-medium">تحديد الكل</span>
                </label>
                <div class="hidden sm:block h-6 w-px bg-gray-300"></div>
                <label class="text-xs font-medium text-gray-700 whitespace-nowrap">ترتيب:</label>
                <select x-model="filters.sortBy" @change="applyFilters()"
                        class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
                    <option value="newest">الأحدث</option>
                    <option value="price_asc">الأقل → الأعلى</option>
                    <option value="price_desc">الأعلى → الأقل</option>
                    <option value="discount_desc">خصم: الأعلى</option>
                    <option value="name_asc">الاسم: أ - ي</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button @click="resetFilters()" class="px-3 py-1.5 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200 transition">
                    <i class="fas fa-undo"></i> تعيين
                </button>
                <span class="text-sm text-gray-600">
                    <span x-text="filteredCount"></span>/{{ $totalProducts }}
                </span>
            </div>
        </div>
    </div>
    @endif

    {{-- Products Grid --}}
    @if($totalProducts > 0)
    <div id="products-grid" x-data="{}" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
        @foreach($paginator->items() as $product)
        @php
            // EGP price (what the user actually sees) — computed early so the
            // filter data-attributes use the same value shown on the card.
            $rawPrice  = (float)($product['sale_price'] ?? $product['price'] ?? 0);
            $rawRetail = (float)($product['retail_price'] ?? 0);
            $egpPrice  = $rawPrice * $egpRate * (1 + $markupPercentage / 100);
            $egpRetail = $rawRetail * $egpRate * (1 + $markupPercentage / 100);

            // Find mapped local category ID using scoring system
            $mappedCategoryId = '';
            $sheinCat = mb_strtolower($product['category'] ?? '');
            $productNameLower = mb_strtolower($product['name'] ?? '');
            $searchText = $sheinCat . ' ' . $productNameLower;
            
            $scores = [];
            foreach ($categoryMapping as $keyword => $catId) {
                $kw = mb_strtolower(trim($keyword));
                if ($kw !== '' && mb_strpos($searchText, $kw) !== false) {
                    $score = mb_strlen($kw);
                    if (!isset($scores[$catId]) || $scores[$catId] < $score) {
                        $scores[$catId] = $score;
                    }
                }
            }
            if (!empty($scores)) {
                arsort($scores);
                $mappedCategoryId = array_key_first($scores);
            }
        @endphp
        <div class="bg-white rounded-lg shadow border border-gray-100 overflow-hidden hover:shadow-lg transition group product-card flex flex-col h-full"
             data-product-name="{{ strtolower($product['name'] ?? '') }}"
             data-product-category="{{ $product['category'] ?? '' }}"
             data-product-local-category="{{ $mappedCategoryId }}"
             data-product-price="{{ floatval($product['sale_price'] ?? $product['price'] ?? 0) }}"
             data-product-egp-price="{{ number_format($egpPrice, 2, '.', '') }}"
             data-product-retail="{{ floatval($product['retail_price'] ?? 0) }}"
             data-product-egp-retail="{{ number_format($egpRetail, 2, '.', '') }}"
             data-product-discount="{{ (floatval($product['retail_price'] ?? 0) > floatval($product['sale_price'] ?? $product['price'] ?? 0) && floatval($product['retail_price'] ?? 0) > 0) ? 'yes' : 'no' }}"
             data-goods-id="{{ $product['goods_id'] }}">
            <div class="relative">
                {{-- Selection Checkbox --}}
                <div class="absolute top-2 right-2 z-30">
                    <input type="checkbox" 
                           class="product-select-checkbox w-5 h-5 rounded border-2 border-white shadow bg-white checked:bg-primary-600 checked:border-primary-600 text-primary-600 focus:ring-2 focus:ring-primary-500 cursor-pointer"
                           data-goods-id="{{ $product['goods_id'] }}"
                           @change="window.dispatchEvent(new CustomEvent('product-selected', { detail: { goodsId: '{{ $product['goods_id'] }}', checked: $event.target.checked } }))">
                </div>
                {{-- Selected overlay --}}
                <div class="selected-overlay absolute inset-0 z-10 flex items-center justify-center opacity-0 transition-opacity pointer-events-none"
                     data-goods-id="{{ $product['goods_id'] }}">
                    <div class="w-14 h-14 rounded-full bg-primary-500/90 text-white flex items-center justify-center shadow-lg">
                        <i class="fas fa-check text-2xl"></i>
                    </div>
                </div>
                @if(!empty($product['main_image']))
                <img src="{{ $product['main_image'] }}"
                     alt="{{ $product['name'] }}"
                     class="w-full aspect-[3/4] object-cover group-hover:scale-105 transition"
                     onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'300\' height=\'400\'%3E%3Crect fill=\'%23f3f4f6\' width=\'300\' height=\'400\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' font-family=\'sans-serif\' font-size=\'16\' fill=\'%23d1d5db\' text-anchor=\'middle\' dy=\'.35em\'%3ENo Image%3C/text%3E%3C/svg%3E';">
                @else
                <div class="w-full aspect-[3/4] bg-gray-100 flex items-center justify-center">
                    <i class="fas fa-image text-gray-300 text-3xl"></i>
                </div>
                @endif
                <div class="absolute top-2 left-2 z-20 bg-black/60 text-white text-xs px-2 py-1 rounded">
                    #{{ $product['goods_id'] }}
                </div>
                @if(!empty($product['colors']) || !empty($product['sizes_with_stock']))
                <div class="absolute bottom-2 left-2 z-20 flex gap-1">
                    @if(!empty($product['colors']))
                    <span class="bg-purple-600 text-white text-[10px] px-1.5 py-0.5 rounded-full">
                        <i class="fas fa-palette"></i> {{ count($product['colors']) }}
                    </span>
                    @endif
                    @if(!empty($product['sizes_with_stock']))
                    @php
                        $sizesCount = count($product['sizes_with_stock']);
                        $totalStock = array_sum($product['sizes_with_stock']);
                    @endphp
                    <span class="bg-blue-600 text-white text-[10px] px-1.5 py-0.5 rounded-full">
                        <i class="fas fa-ruler"></i> {{ $sizesCount }}
                    </span>
                    @if($totalStock > 0)
                    <span class="bg-green-600 text-white text-[10px] px-1.5 py-0.5 rounded-full">
                        <i class="fas fa-box"></i> {{ $totalStock }}
                    </span>
                    @endif
                    @endif
                </div>
                @endif
            </div>
            <div class="p-2 sm:p-3 flex flex-col flex-1">
                <h3 class="font-medium text-xs sm:text-sm mb-1 line-clamp-2 min-h-[2.5rem]" title="{{ $product['name'] }}">
                    {{ $product['name'] }}
                </h3>

                @if(!empty($product['color_images']) || !empty($product['colors']))
                <div class="flex items-center gap-1 mb-1 -space-x-1">
                    @php
                        $previewColors = array_slice($product['color_images'] ?? $product['colors'] ?? [], 0, 3);
                        $extraCount = (count($product['color_images'] ?? $product['colors'] ?? []) - 3);
                    @endphp
                    @foreach($previewColors as $colorItem)
                        @if(!empty($product['color_images']))
                            <img src="{{ $colorItem }}" alt="" class="w-5 h-5 rounded-full border border-gray-200 object-cover shadow-sm" loading="lazy">
                        @else
                            <span class="w-5 h-5 rounded-full border border-gray-200 bg-gray-100 flex items-center justify-center text-[8px] text-gray-500 shadow-sm">{{ is_string($colorItem) ? mb_substr($colorItem, 0, 1) : '' }}</span>
                        @endif
                    @endforeach
                    @if($extraCount > 0)
                        <span class="w-5 h-5 rounded-full border border-gray-200 bg-gray-200 flex items-center justify-center text-[8px] text-gray-600 shadow-sm">+{{ $extraCount }}</span>
                    @endif
                </div>
                @endif

                @if(!empty($product['price']) || !empty($product['sale_price']))
                @php
                    $rawPrice = (float)($product['sale_price'] ?? $product['price'] ?? 0);
                    $rawRetail = (float)($product['retail_price'] ?? 0);
                    $egpPrice = $rawPrice * $egpRate * (1 + $markupPercentage / 100);
                    $egpRetail = $rawRetail * $egpRate * (1 + $markupPercentage / 100);
                    $hasDiscount = $rawRetail > $rawPrice && $rawRetail > 0;
                    $discountPct = $hasDiscount ? round(($rawRetail - $rawPrice) / $rawRetail * 100) : 0;
                @endphp
                <div class="flex items-center gap-2 mb-1 flex-wrap">
                    @if($hasDiscount)
                    <span class="text-xs bg-red-500 text-white px-1.5 py-0.5 rounded font-bold">-{{ $discountPct }}%</span>
                    <span class="text-xs text-gray-400 line-through">{{ number_format($rawRetail, 2) }} {{ $product['currency'] }}</span>
                    @endif
                    <span class="text-xs sm:text-sm font-bold text-pink-600">{{ number_format($egpPrice, 2) }} EGP</span>
                </div>
                @if(($product['currency'] ?? '') !== 'EGP')
                <div class="text-xs text-gray-400 mb-2">السعر الأصلي: {{ $rawPrice }} {{ $product['currency'] }}</div>
                @else
                <div class="mb-2"></div>
                @endif
                @endif
                @if(!empty($product['category']))
                <div class="text-xs text-gray-400 mb-2">
                    <i class="fas fa-folder"></i> {{ $product['category'] }}
                </div>
                @endif
                <div class="flex gap-1 mt-auto pt-2">
                    @if(!empty($product['url']))
                    <a href="{{ $product['url'] }}" target="_blank" class="flex-1 text-center px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs hover:bg-gray-200 transition">
                        <i class="fas fa-external-link-alt"></i> SHEIN
                    </a>
                    @endif
                    <button onclick="openQuickView({{ json_encode($product['goods_id']) }})" class="flex-1 px-2 py-1 bg-pink-100 text-pink-700 rounded text-xs hover:bg-pink-200 transition">
                        <i class="fas fa-eye"></i> عرض سريع
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-6 flex justify-center">
        {{ $paginator->links('pagination::bootstrap-4') }}
    </div>
    @else
    <div class="bg-white p-12 rounded-lg shadow border border-gray-100 text-center">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-wifi text-gray-400 text-2xl"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">لا توجد منتجات في Traffic</h3>
        <p class="text-gray-500 mb-4 max-w-md mx-auto">
            لم يتم العثور على بيانات منتجات في طلبات Traffic الحالية. تأكد من أن:
        </p>
        <ul class="text-right text-gray-600 text-sm max-w-md mx-auto mb-6 space-y-1">
            <li><i class="fas fa-check text-green-500 ml-1"></i> تطبيق Reqable على التابلت يُرسل Traffic إلى الـ Report Server</li>
            <li><i class="fas fa-check text-green-500 ml-1"></i> الـ Report Server يُرسل البيانات إلى <code>/api/reqable-report</code></li>
            <li><i class="fas fa-check text-green-500 ml-1"></i> التطبيق يتفاعل مع منتجات في SHEIN (يفتح صفحات منتجات)</li>
        </ul>
        <a href="{{ route('control-style.shein.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
            <i class="fas fa-arrow-right"></i> العودة لإدارة SHEIN
        </a>
    </div>
    @endif
</div>

{{-- Quick View Modal --}}
<div id="quick-view-modal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden flex flex-col mx-2">
        {{-- Modal Header --}}
        <div class="p-3 sm:p-4 border-b flex items-center justify-between bg-gray-50">
            <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                <span class="bg-pink-600 text-white text-xs font-bold px-2 py-1 rounded flex-shrink-0" id="qv-id">#</span>
                <h3 class="font-bold text-sm sm:text-lg truncate" id="qv-name">اسم المنتج</h3>
            </div>
            <button onclick="closeQuickView()" class="text-gray-400 hover:text-gray-600 transition flex-shrink-0">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        {{-- Modal Body --}}
        <div class="overflow-auto flex-1 p-0">
            <div class="grid grid-cols-1 md:grid-cols-2">
                {{-- Left: Images --}}
                <div class="p-3 sm:p-4 bg-gray-50">
                    {{-- Main Image --}}
                    <div class="mb-3 rounded-lg overflow-hidden bg-white border">
                        <img id="qv-main-image" src="" alt=""
                             class="w-full aspect-[3/4] object-cover"
                             onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'500\'%3E%3Crect fill=\'%23f3f4f6\' width=\'400\' height=\'500\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' font-family=\'sans-serif\' font-size=\'16\' fill=\'%23d1d5db\' text-anchor=\'middle\' dy=\'.35em\'%3ENo Image%3C/text%3E%3C/svg%3E';">
                    </div>
                    {{-- Thumbnails --}}
                    <div id="qv-thumbnails" class="flex gap-2 overflow-x-auto pb-2"></div>
                </div>

                {{-- Right: Details --}}
                <div class="p-3 sm:p-4 space-y-4">
                    {{-- Prices --}}
                    <div class="bg-pink-50 rounded-lg p-4 border border-pink-100">
                        <h4 class="font-bold text-pink-800 mb-3 text-sm">
                            <i class="fas fa-tag ml-1"></i> السعر
                        </h4>
                        <div class="space-y-2">
                            <div id="qv-retail-price-row" class="hidden flex items-center justify-between">
                                <span class="text-gray-600 text-sm">السعر قبل الخصم:</span>
                                <span id="qv-retail-price" class="text-gray-400 line-through text-sm"></span>
                            </div>
                            <div id="qv-discount-row" class="hidden flex items-center justify-between">
                                <span class="text-gray-600 text-sm">نسبة الخصم:</span>
                                <span id="qv-discount-badge" class="bg-red-500 text-white text-xs px-2 py-0.5 rounded font-bold"></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600 text-sm">السعر على تطبيق SHEIN:</span>
                                <span id="qv-price-original" class="text-sm text-gray-500"></span>
                            </div>
                            <div class="flex items-center justify-between border-t border-pink-200 pt-2">
                                <span class="text-gray-600 text-sm">السعر بالجنيه المصري:</span>
                                <span id="qv-price" class="font-bold text-pink-700 text-xl"></span>
                            </div>
                            <div class="text-xs text-gray-400">
                                سعر الصرف: 1 SAR = {{ number_format($egpRate, 2) }} EGP + ربح {{ number_format($markupPercentage, 0) }}%
                            </div>
                        </div>
                    </div>

                    {{-- Colors --}}
                    <div id="qv-colors-section" class="hidden">
                        <h4 class="font-bold text-gray-800 mb-2 text-sm">
                            <i class="fas fa-palette ml-1"></i> الألوان المتاحة
                        </h4>
                        <div id="qv-colors" class="flex flex-wrap gap-2"></div>
                    </div>

                    {{-- Sizes --}}
                    <div id="qv-sizes-section" class="hidden">
                        <h4 class="font-bold text-gray-800 mb-2 text-sm">
                            <i class="fas fa-ruler ml-1"></i> المقاسات والمخزون
                        </h4>
                        <div id="qv-sizes" class="flex flex-wrap gap-2"></div>
                    </div>

                    {{-- Stock Status --}}
                    <div id="qv-stock-section" class="hidden">
                        <div class="flex items-center gap-2 text-sm">
                            <i class="fas fa-box text-gray-500"></i>
                            <span id="qv-stock-text" class="text-gray-600"></span>
                        </div>
                    </div>

                    {{-- Category --}}
                    <div id="qv-category-section" class="hidden">
                        <h4 class="font-bold text-gray-800 mb-1 text-sm">
                            <i class="fas fa-folder ml-1"></i> التصنيف
                        </h4>
                        <span id="qv-category" class="text-gray-600 text-sm"></span>
                    </div>

                    {{-- Description --}}
                    <div id="qv-desc-section" class="hidden">
                        <h4 class="font-bold text-gray-800 mb-1 text-sm">
                            <i class="fas fa-align-right ml-1"></i> الوصف
                        </h4>
                        <p id="qv-description" class="text-gray-600 text-sm leading-relaxed"></p>
                    </div>

                    {{-- Import to Store --}}
                    <div class="bg-green-50 rounded-lg p-4 border border-green-200">
                        <h4 class="font-bold text-green-800 mb-3 text-sm">
                            <i class="fas fa-download ml-1"></i> استيراد للمتجر
                        </h4>
                        <div class="space-y-3">
                            <div>
                                <label class="text-xs text-gray-600 block mb-1">اختر التصنيف:</label>
                                <select id="qv-import-category" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                    <option value="auto">تحديد تلقائي</option>
                                    @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name_ar }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button id="qv-import-btn" onclick="importProduct()" class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm font-bold">
                                <i class="fas fa-plus-circle"></i> استيراد المنتج للمتجر
                            </button>
                            <div id="qv-import-result" class="hidden"></div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex gap-2 pt-2">
                        <a id="qv-shein-link" href="#" target="_blank" class="flex-1 text-center px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900 transition text-sm">
                            <i class="fas fa-external-link-alt"></i> فتح في SHEIN
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
const productsData = @json(collect($paginator->items())->keyBy('goods_id'));
const importUrl = '{{ route("control-style.shein.traffic-import") }}';
const egpRate = {{ $egpRate ?? 13.0 }};
const markupPercentage = {{ $markupPercentage ?? 20.0 }};
let currentGoodsId = null;

function openQuickView(goodsId) {
    const product = productsData[goodsId];
    if (!product) return;

    document.getElementById('qv-id').textContent = '#' + product.goods_id;
    document.getElementById('qv-name').textContent = product.name || 'منتج SHEIN';

    // Images
    const mainImg = document.getElementById('qv-main-image');
    const images = product.all_images || [];
    if (images.length > 0) {
        mainImg.src = images[0];
    } else if (product.main_image) {
        mainImg.src = product.main_image;
    } else {
        mainImg.src = 'data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'500\'%3E%3Crect fill=\'%23f3f4f6\' width=\'400\' height=\'500\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' font-family=\'sans-serif\' font-size=\'16\' fill=\'%23d1d5db\' text-anchor=\'middle\' dy=\'.35em\'%3ENo Image%3C/text%3E%3C/svg%3E';
    }

    // Thumbnails
    const thumbsContainer = document.getElementById('qv-thumbnails');
    thumbsContainer.innerHTML = '';
    if (images.length > 1) {
        images.forEach((img, idx) => {
            const thumb = document.createElement('img');
            thumb.src = img;
            thumb.className = 'w-16 h-20 object-cover rounded border-2 border-transparent hover:border-pink-500 cursor-pointer transition flex-shrink-0';
            thumb.onclick = () => { mainImg.src = img; };
            thumbsContainer.appendChild(thumb);
        });
    }

    // Price — convert from SAR to EGP with markup
    const priceEl = document.getElementById('qv-price');
    const priceOriginalEl = document.getElementById('qv-price-original');
    const salePrice = parseFloat(product.sale_price || product.price || 0);
    const retailPrice = parseFloat(product.retail_price || 0);
    if (salePrice > 0) {
        const egpPrice = salePrice * egpRate * (1 + markupPercentage / 100);
        const formatted = egpPrice.toLocaleString('ar-EG', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        priceEl.textContent = formatted + ' EGP';
        priceOriginalEl.textContent = salePrice.toLocaleString('ar-EG', { minimumFractionDigits: 2 }) + ' ' + (product.currency || 'SAR');
    } else {
        priceEl.textContent = 'غير متوفر';
        priceOriginalEl.textContent = '';
    }

    // Retail price (before discount) — show in original currency (SAR)
    const retailRow = document.getElementById('qv-retail-price-row');
    const retailEl = document.getElementById('qv-retail-price');
    const discountRow = document.getElementById('qv-discount-row');
    const discountBadge = document.getElementById('qv-discount-badge');
    if (retailRow && retailEl && retailPrice > salePrice && retailPrice > 0) {
        retailEl.textContent = retailPrice.toLocaleString('ar-EG', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ' + (product.currency || 'SAR');
        retailRow.classList.remove('hidden');
        // Show discount percentage
        const discountPct = Math.round((retailPrice - salePrice) / retailPrice * 100);
        if (discountRow && discountBadge && discountPct > 0) {
            discountBadge.textContent = '-' + discountPct + '%';
            discountRow.classList.remove('hidden');
        }
    } else {
        if (retailRow) retailRow.classList.add('hidden');
        if (discountRow) discountRow.classList.add('hidden');
    }

    // Colors — show color image swatches, clickable to change main image
    const colorsSection = document.getElementById('qv-colors-section');
    const colorsContainer = document.getElementById('qv-colors');
    colorsContainer.innerHTML = '';
    if (product.colors && product.colors.length > 0) {
        colorsSection.classList.remove('hidden');
        // Try to extract real color names from product name
        const nameLower = (product.name || '').toLowerCase();
        const colorKeywords = {
            'أسود': ['black', 'أسود', 'اسود'],
            'أبيض': ['white', 'أبيض', 'ابيض'],
            'أحمر': ['red', 'أحمر', 'احمر'],
            'أزرق': ['blue', 'أزرق', 'ازرق', 'navy', 'كحلي'],
            'أخضر': ['green', 'أخضر', 'اخضر'],
            'وردي': ['pink', 'وردي', 'زهري'],
            'أصفر': ['yellow', 'أصفر', 'اصفر'],
            'بنفسجي': ['purple', 'بنفسجي', 'violet'],
            'بني': ['brown', 'بني', 'بيج', 'beige'],
            'رمادي': ['gray', 'grey', 'رمادي', 'gris'],
            'برتقالي': ['orange', 'برتقالي'],
            'فضي': ['silver', 'فضي'],
            'ذهبي': ['gold', 'ذهبي', 'gold'],
            'كحلي': ['navy', 'كحلي'],
            'خمري': ['burgundy', 'خمري', 'wine'],
            'زيتي': ['olive', 'زيتي', 'khaki'],
            'مرجاني': ['coral', 'مرجاني'],
            'تركواز': ['teal', 'turquoise', 'تركواز'],
        };
        
        product.colors.forEach((c, idx) => {
            const wrapper = document.createElement('div');
            wrapper.className = 'flex flex-col items-center gap-1';
            
            // Use the color name directly (now comes from HTML page with real names)
            let displayName = c;
            if (c.startsWith('لون ') || c === 'اللون الأساسي') {
                // Still generic — try to extract from product name
                for (const [arName, keywords] of Object.entries(colorKeywords)) {
                    if (keywords.some(kw => nameLower.includes(kw))) {
                        displayName = arName;
                        break;
                    }
                }
            }
            
            // Color image swatch if available
            if (product.color_images && product.color_images[idx]) {
                const swatchUrl = product.color_images[idx];
                
                // Use color_goods_images (larger product image per color) if available
                const colorGoodsImg = (product.color_goods_images && product.color_goods_images[idx]) 
                    ? product.color_goods_images[idx] : null;
                const largeUrl = colorGoodsImg || swatchUrl
                    .replace('_square.png', '_thumbnail_405x552.jpg')
                    .replace('_square.jpg', '_thumbnail_405x552.jpg');
                
                const img = document.createElement('img');
                img.src = swatchUrl;
                img.className = 'w-12 h-12 rounded-full border-2 border-gray-200 object-cover cursor-pointer hover:border-purple-500 transition';
                img.title = displayName;
                img.onerror = function() { this.style.display = 'none'; };
                
                // Click to change main image to this color's large image
                img.onclick = function() {
                    const mainImg = document.getElementById('qv-main-image');
                    mainImg.src = largeUrl;
                    // Highlight selected
                    colorsContainer.querySelectorAll('img').forEach(i => i.classList.remove('border-purple-500'));
                    this.classList.add('border-purple-500');
                };
                wrapper.appendChild(img);
            }
            // Color name label
            const label = document.createElement('span');
            label.className = 'text-xs text-gray-600';
            label.textContent = displayName;
            wrapper.appendChild(label);
            colorsContainer.appendChild(wrapper);
        });
    } else {
        colorsSection.classList.add('hidden');
    }

    // Sizes — show with stock info if available
    const sizesSection = document.getElementById('qv-sizes-section');
    const sizesContainer = document.getElementById('qv-sizes');
    sizesContainer.innerHTML = '';
    if (product.sizes && product.sizes.length > 0) {
        sizesSection.classList.remove('hidden');
        const hasInferredSizes = product.sizes.length === 1 && product.sizes[0] === 'مقاسات متعددة';
        if (hasInferredSizes) {
            const note = document.createElement('p');
            note.className = 'text-xs text-gray-500 italic';
            note.textContent = 'هذا المنتج له مقاسات متعددة — سيتم تحديدها عند الاستيراد';
            sizesContainer.appendChild(note);
        } else {
            const sizesWithStock = product.sizes_with_stock || {};
            const totalStock = product.total_stock;
            
            // Show total stock badge if available
            if (totalStock !== undefined && totalStock !== null) {
                const stockBadge = document.createElement('div');
                stockBadge.className = 'mb-2 text-xs ';
                const stockColor = totalStock > 10 ? 'text-green-600' : (totalStock > 0 ? 'text-orange-600' : 'text-red-600');
                stockBadge.innerHTML = '<i class="fas fa-warehouse"></i> <span class="' + stockColor + ' font-bold">إجمالي المخزون: ' + totalStock + '</span>';
                sizesContainer.appendChild(stockBadge);
            }
            
            const sizesWithPrices = product.sizes_with_prices || {};
            const formatMoney = (n) => n.toLocaleString('ar-EG', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            const computeEgp = (sar) => sar * egpRate * (1 + markupPercentage / 100);

            product.sizes.forEach(s => {
                const chip = document.createElement('span');
                chip.className = 'inline-flex flex-col items-center px-3 py-1 rounded-full text-xs font-medium leading-tight';
                const stock = sizesWithStock[s];
                const sizePriceInfo = sizesWithPrices[s] || {};
                const rawPrice = parseFloat(sizePriceInfo.sale_price || product.sale_price || product.price || 0);
                const egpPrice = computeEgp(rawPrice);

                let baseClass, stockText, priceText = '';
                if (stock !== undefined) {
                    if (stock === 0) {
                        baseClass = 'bg-red-100 text-red-500';
                        stockText = 'نفذ';
                    } else if (stock <= 5) {
                        baseClass = 'bg-orange-100 text-orange-700';
                        stockText = stock + ' متبقي';
                    } else {
                        baseClass = 'bg-green-100 text-green-700';
                        stockText = stock;
                    }
                } else {
                    baseClass = 'bg-blue-100 text-blue-700';
                    stockText = '';
                }
                if (rawPrice > 0) {
                    priceText = '<span class="opacity-90">' + formatMoney(rawPrice) + ' ' + (product.currency || 'SAR') + ' / ' + formatMoney(egpPrice) + ' EGP</span>';
                }
                chip.className += ' ' + baseClass;
                chip.innerHTML = '<span class="font-medium">' + s + (stockText ? ' (' + stockText + ')' : '') + '</span>' + (priceText ? '<span class="text-[10px]">' + priceText + '</span>' : '');
                sizesContainer.appendChild(chip);
            });
        }
    } else {
        sizesSection.classList.add('hidden');
    }

    // Stock status
    const stockSection = document.getElementById('qv-stock-section');
    const stockText = document.getElementById('qv-stock-text');
    if (product.is_on_sale !== undefined && product.is_on_sale !== null) {
        stockSection.classList.remove('hidden');
        if (product.is_on_sale == 1) {
            stockText.innerHTML = '<span class="text-green-600 font-bold">متاح للبيع</span>';
        } else {
            stockText.innerHTML = '<span class="text-red-600 font-bold">غير متاح حالياً</span>';
        }
    } else {
        stockSection.classList.add('hidden');
    }

    // Category — show SHEIN category and auto-mapped local category
    const catSection = document.getElementById('qv-category-section');
    if (product.category) {
        catSection.classList.remove('hidden');
        let catText = product.category;
        const select = document.getElementById('qv-import-category');
        if (select) {
            select.value = product.local_category_id || 'auto';
        }
        const selectedOption = select && select.options[select.selectedIndex];
        if (selectedOption) {
            catText += ' ← <span class="text-green-600 font-bold">' + selectedOption.text + '</span>';
        }
        document.getElementById('qv-category').innerHTML = catText;
    } else {
        catSection.classList.add('hidden');
    }

    // Description
    const descSection = document.getElementById('qv-desc-section');
    if (product.description) {
        descSection.classList.remove('hidden');
        document.getElementById('qv-description').textContent = product.description;
    } else {
        descSection.classList.add('hidden');
    }

    // SHEIN Link
    const link = document.getElementById('qv-shein-link');
    if (product.url) {
        link.href = product.url;
        link.classList.remove('hidden');
    } else {
        link.classList.add('hidden');
    }

    // Reset import section
    currentGoodsId = goodsId;
    document.getElementById('qv-import-result').classList.add('hidden');
    document.getElementById('qv-import-btn').disabled = false;
    document.getElementById('qv-import-btn').innerHTML = '<i class="fas fa-plus-circle"></i> استيراد المنتج للمتجر';

    // Show modal
    const modal = document.getElementById('quick-view-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function importProduct() {
    if (!currentGoodsId) return;
    const categoryId = document.getElementById('qv-import-category').value;
    const btn = document.getElementById('qv-import-btn');
    const resultDiv = document.getElementById('qv-import-result');

    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الاستيراد...';
    resultDiv.classList.add('hidden');

    fetch(importUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify({
            goods_id: currentGoodsId,
            category_id: categoryId,
        })
    })
    .then(res => res.json())
    .then(data => {
        resultDiv.classList.remove('hidden');
        if (data.success) {
            resultDiv.className = 'bg-green-100 text-green-700 rounded-lg p-3 text-sm text-center';
            resultDiv.innerHTML = '<i class="fas fa-check-circle"></i> ' + data.message;
            btn.innerHTML = '<i class="fas fa-check"></i> تم الاستيراد';
        } else {
            resultDiv.className = 'bg-red-100 text-red-700 rounded-lg p-3 text-sm text-center';
            resultDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + (data.message || 'فشل الاستيراد');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-plus-circle"></i> استيراد المنتج للمتجر';
        }
    })
    .catch(err => {
        resultDiv.classList.remove('hidden');
        resultDiv.className = 'bg-red-100 text-red-700 rounded-lg p-3 text-sm text-center';
        resultDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> خطأ في الاتصال';
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-plus-circle"></i> استيراد المنتج للمتجر';
    });
}

function closeQuickView() {
    const modal = document.getElementById('quick-view-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
}

// Close on backdrop click
document.getElementById('quick-view-modal').addEventListener('click', function(e) {
    if (e.target === this) closeQuickView();
});

// Close on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeQuickView();
});

// Refresh products — clears cache and reloads page
function refreshProducts() {
    const btn = document.getElementById('btn-refresh');
    const icon = document.getElementById('refresh-icon');
    btn.disabled = true;
    icon.classList.add('fa-spin');
    // Add cache-bust param to force re-extraction
    const url = new URL(window.location.href);
    url.searchParams.set('_t', Date.now());
    window.location.href = url.toString();
}

// Auto-refresh: use the server-side extraction cache and avoid rebuilding the
// last 500 traffic entries on every poll.
let autoRefreshTimer = null;
let lastProductCount = parseInt(document.getElementById('product-count').textContent) || 0;
function startAutoRefresh() {
    if (autoRefreshTimer) clearInterval(autoRefreshTimer);
    autoRefreshTimer = setInterval(function() {
        if (document.hidden) return;
        const modal = document.getElementById('quick-view-modal');
        if (modal.classList.contains('hidden')) {
            // Use lightweight JSON endpoint instead of full HTML to reduce server load
            fetch(window.location.pathname + '?live=1', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                const newCount = data.total || 0;
                const limit = data.limit || 100;
                const reached = data.reached_limit || newCount >= limit;

                const countEl = document.getElementById('product-count');
                if (countEl) countEl.textContent = newCount;

                const progressEl = document.getElementById('traffic-progress');
                if (progressEl) {
                    progressEl.style.width = Math.min(100, (newCount / limit) * 100) + '%';
                }

                const limitMessage = document.getElementById('limit-message');
                if (limitMessage) {
                    if (reached) limitMessage.classList.remove('hidden');
                    else limitMessage.classList.add('hidden');
                }

                if (newCount !== lastProductCount) {
                    // Show a subtle notification
                    const btn = document.getElementById('btn-refresh');
                    btn.classList.add('animate-pulse', 'bg-yellow-100', 'text-yellow-700');
                    btn.title = 'يوجد منتجات جديدة! اضغط للتحديث';
                }
                lastProductCount = newCount;
            })
            .catch(() => {});
        }
    }, 30000);
}
startAutoRefresh();

// Bulk Import functionality
function bulkImportData() {
    return {
        selectedProducts: new Set(),
        selectedCount: 0,
        bulkCategoryId: 'auto',
        importing: false,
        importedCount: 0,
        importProgress: 0,
        resyncing: false,
        categoryProductCounts: {},
        selectedProductsPerCategory: {}, // Count of selected products mapped to each category
        categoryMapping: @json($categoryMapping ?? []), // SHEIN category -> Local category mapping
        
        init() {
            // Load initial product counts per category
            this.loadCategoryCounts();
            
            // Listen for product selection events
            window.addEventListener('product-selected', (e) => {
                if (e.detail.checked) {
                    this.selectedProducts.add(e.detail.goodsId);
                } else {
                    this.selectedProducts.delete(e.detail.goodsId);
                }
                this.selectedCount = this.selectedProducts.size;
                this.updateSelectedPerCategory();
                this.updateProductCardVisual(e.detail.goodsId, e.detail.checked);
            });
            
            // Listen for toggle all event
            window.addEventListener('toggle-all-products', (e) => {
                const checkboxes = document.querySelectorAll('.product-select-checkbox');
                checkboxes.forEach(cb => {
                    const visibleCard = cb.closest('.product-card');
                    if (visibleCard && visibleCard.style.display !== 'none') {
                        cb.checked = e.detail;
                        const goodsId = cb.dataset.goodsId;
                        if (e.detail) {
                            this.selectedProducts.add(goodsId);
                        } else {
                            this.selectedProducts.delete(goodsId);
                        }
                        this.updateProductCardVisual(goodsId, e.detail);
                    }
                });
                this.selectedCount = this.selectedProducts.size;
                this.updateSelectedPerCategory();
            });
        },
        
        updateSelectedPerCategory() {
            // Count how many selected products belong to each category
            this.selectedProductsPerCategory = {};
            
            this.selectedProducts.forEach(goodsId => {
                const product = productsData[goodsId];
                if (product) {
                    // Prefer the PHP-computed local category; fall back to keyword matching
                    const localCategoryId = product.local_category_id || this.findLocalCategoryId(product.category, product.name);
                    if (localCategoryId) {
                        if (!this.selectedProductsPerCategory[localCategoryId]) {
                            this.selectedProductsPerCategory[localCategoryId] = 0;
                        }
                        this.selectedProductsPerCategory[localCategoryId]++;
                    }
                }
            });
        },
        
        updateProductCardVisual(goodsId, selected) {
            const card = document.querySelector(`.product-card[data-goods-id="${goodsId}"]`);
            if (!card) return;
            const cb = card.querySelector('.product-select-checkbox');
            if (cb) cb.checked = selected;
            const overlay = card.querySelector('.selected-overlay');
            if (overlay) {
                if (selected) {
                    overlay.classList.remove('opacity-0');
                    overlay.classList.add('opacity-100');
                } else {
                    overlay.classList.remove('opacity-100');
                    overlay.classList.add('opacity-0');
                }
            }
            if (selected) {
                card.classList.add('ring-2', 'ring-primary-500', 'ring-offset-2');
            } else {
                card.classList.remove('ring-2', 'ring-primary-500', 'ring-offset-2');
            }
        },
        
        findLocalCategoryId(sheinCategory, productName) {
            if (!sheinCategory && !productName) return null;
            
            const searchText = ((sheinCategory || '') + ' ' + (productName || '')).toLowerCase();
            const scores = {};
            
            for (const [keyword, categoryId] of Object.entries(this.categoryMapping)) {
                const kw = keyword.trim().toLowerCase();
                if (kw === '') continue;
                // Word-boundary match to avoid short keywords matching inside words (e.g. 'ring' in 'Spring')
                const escaped = kw.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                const regex = new RegExp('\\b' + escaped + '\\b', 'iu');
                if (regex.test(searchText)) {
                    const score = kw.length;
                    if (!scores[categoryId] || scores[categoryId] < score) {
                        scores[categoryId] = score;
                    }
                }
            }
            
            if (Object.keys(scores).length > 0) {
                // Return category with highest score
                return parseInt(Object.keys(scores).reduce((a, b) => scores[a] > scores[b] ? a : b));
            }
            
            return null;
        },
        
        getCategoryOptionText(categoryId, categoryName) {
            const selectedCount = this.selectedProductsPerCategory[categoryId] || 0;
            const totalCount = this.categoryProductCounts[categoryId] || 0;
            if (selectedCount > 0) {
                return `${categoryName} (${selectedCount} محدد، ${totalCount} موجود)`;
            }
            return `${categoryName} (${totalCount} موجود)`;
        },
        
        async loadCategoryCounts() {
            try {
                const response = await fetch('{{ route("control-style.shein.traffic-category-counts") }}', {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();
                if (data.success) {
                    this.categoryProductCounts = data.counts;
                }
            } catch (e) {
                console.error('Failed to load category counts:', e);
            }
        },
        
        updateCategoryInfo() {
            // Re-calculate selected products per category when category changes
            // This ensures the dropdown options update with new counts
            this.updateSelectedPerCategory();
        },
        
        async bulkImport() {
            if (this.selectedProducts.size === 0) return;
            if (!this.bulkCategoryId) {
                alert('الرجاء اختيار التصنيف');
                return;
            }
            
            this.importing = true;
            this.importedCount = 0;
            this.importProgress = 0;
            
            const goodsIds = Array.from(this.selectedProducts);
            const total = goodsIds.length;
            
            // Import in batches of 5
            const batchSize = 5;
            for (let i = 0; i < goodsIds.length; i += batchSize) {
                const batch = goodsIds.slice(i, i + batchSize);
                
                try {
                    const response = await fetch('{{ route("control-style.shein.traffic-bulk-import") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: JSON.stringify({
                            goods_ids: batch,
                            category_id: this.bulkCategoryId
                        })
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        this.importedCount += data.imported_count || batch.length;
                    } else {
                        console.error('Batch import failed:', data.message);
                    }
                } catch (error) {
                    console.error('Import error:', error);
                }
                
                this.importProgress = Math.round((Math.min(i + batchSize, total) / total) * 100);
            }
            
            // Show success message
            if (this.importedCount > 0) {
                alert(`تم استيراد ${this.importedCount} منتج بنجاح! 🎉`);
                // Reload category counts to reflect new imports
                this.loadCategoryCounts();
            }
            
            // Clear selection
            this.clearSelection();
            this.importing = false;
        },
        
        clearSelection() {
            this.selectedProducts.clear();
            this.selectedCount = 0;
            this.importedCount = 0;
            this.importProgress = 0;
            this.selectedProductsPerCategory = {};
            document.querySelectorAll('.product-select-checkbox').forEach(cb => {
                cb.checked = false;
                this.updateProductCardVisual(cb.dataset.goodsId, false);
            });
        },
        
        async resyncVariants() {
            if (this.selectedProducts.size === 0) {
                alert('الرجاء تحديد منتجات أولاً');
                return;
            }
            
            if (!confirm(`هل تريد تحديث المقاسات والألوان لـ ${this.selectedProducts.size} منتج؟`)) return;
            
            this.resyncing = true;
            const goodsIds = Array.from(this.selectedProducts);
            
            try {
                const response = await fetch('{{ route("control-style.shein.traffic-resync-variants") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ goods_ids: goodsIds })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    let msg = `تم تحديث ${data.synced_count} منتج من أصل ${data.total}`;
                    if (data.failed_count > 0) {
                        msg += `\nفشل ${data.failed_count} منتج`;
                        if (data.errors && data.errors.length > 0) {
                            msg += '\n\nأخطاء:\n' + data.errors.slice(0, 5).join('\n');
                        }
                    }
                    alert(msg);
                } else {
                    alert('فشل التحديث: ' + (data.message || 'خطأ غير معروف'));
                }
            } catch (error) {
                console.error('Resync error:', error);
                alert('حدث خطأ أثناء التحديث');
            }
            
            this.resyncing = false;
        }
    };
}

// Filters & Sorting functionality
function filtersData() {
    return {
        filters: {
            search: '',
            category: '',
            minPrice: '',
            maxPrice: '',
            hasDiscount: '',
            sortBy: 'newest'
        },
        filteredCount: {{ $paginator->count() }},
        filteredProducts: [],
        
        init() {
            this.applyFilters();
        },
        
        applyFilters() {
            const grid = document.getElementById('products-grid');
            const cards = Array.from(grid.querySelectorAll('.product-card'));
            let visible = 0;
            const productsArray = [];

            cards.forEach((card, index) => {
                const name = card.dataset.productName || '';
                const category = card.dataset.productLocalCategory || '';
                // Filter by the EGP price actually shown to the user.
                const price = parseFloat(card.dataset.productEgpPrice || 0);
                const retail = parseFloat(card.dataset.productEgpRetail || 0);
                const hasDiscount = card.dataset.productDiscount || 'no';
                const goodsId = card.dataset.goodsId;

                let show = true;

                // Search filter
                if (this.filters.search && !name.includes(this.filters.search.toLowerCase())) {
                    show = false;
                }

                // Category filter (local mapped category)
                if (this.filters.category) {
                    if (this.filters.category === 'unmapped') {
                        if (category !== '') {
                            show = false;
                        }
                    } else if (category !== this.filters.category) {
                        show = false;
                    }
                }

                // Price filter (EGP)
                if (this.filters.minPrice && price < this.filters.minPrice) {
                    show = false;
                }
                if (this.filters.maxPrice && price > this.filters.maxPrice) {
                    show = false;
                }

                // Discount filter
                if (this.filters.hasDiscount === 'yes' && hasDiscount !== 'yes') {
                    show = false;
                }
                if (this.filters.hasDiscount === 'no' && hasDiscount === 'yes') {
                    show = false;
                }

                if (show) {
                    visible++;
                    productsArray.push({ card, name, category, price, retail, hasDiscount, goodsId, order: index });
                }
            });

            // Apply sorting
            productsArray.sort((a, b) => {
                switch (this.filters.sortBy) {
                    case 'price_asc':
                        return a.price - b.price;
                    case 'price_desc':
                        return b.price - a.price;
                    case 'discount_desc':
                        const discountA = a.retail > 0 ? ((a.retail - a.price) / a.retail * 100) : 0;
                        const discountB = b.retail > 0 ? ((b.retail - b.price) / b.retail * 100) : 0;
                        return discountB - discountA;
                    case 'name_asc':
                        return a.name.localeCompare(b.name, 'ar');
                    case 'newest':
                    default:
                        // Preserve the original server-rendered order.
                        return a.order - b.order;
                }
            });

            // Show/hide and reorder cards
            cards.forEach(card => card.style.display = 'none');

            productsArray.forEach(item => {
                item.card.style.display = '';
                grid.appendChild(item.card); // Re-append to reorder
            });

            this.filteredCount = visible;
        },
        
        resetFilters() {
            this.filters = {
                search: '',
                category: '',
                minPrice: '',
                maxPrice: '',
                hasDiscount: '',
                sortBy: 'newest'
            };
            this.applyFilters();
        }
    };
}
</script>
@endpush
@endsection
