@extends('layouts.frontend')

@section('title', __('messages.checkout.title') . ' - Style Masr')

@section('content')
<div class="container mx-auto px-4 py-8" x-data="checkoutApp()">

    {{-- Page Title --}}
    <h1 class="text-2xl font-bold mb-6 text-gray-800">{{ __('messages.checkout.title') }}</h1>

    {{-- Progress Bar --}}
    <div class="mb-8">
        <div class="flex items-center justify-center">

            {{-- Step 1: Shipping --}}
            <div class="flex flex-col items-center">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-colors duration-300"
                     :class="currentStep >= 1
                         ? 'bg-primary-500 text-white shadow-md'
                         : 'bg-gray-200 text-gray-500'">
                    <span x-show="currentStep > 1"><i class="fas fa-check text-xs"></i></span>
                    <span x-show="currentStep <= 1">1</span>
                </div>
                <span class="mt-2 text-xs font-semibold transition-colors duration-300"
                      :class="currentStep >= 1 ? 'text-primary-600' : 'text-gray-400'">
                    {{ __('messages.checkout.shipping_details') }}
                </span>
            </div>

            {{-- Connector 1-2 --}}
            <div class="flex-1 h-1 mx-3 rounded transition-colors duration-300 max-w-24"
                 :class="currentStep >= 2 ? 'bg-primary-500' : 'bg-gray-200'"></div>

            {{-- Step 2: Payment --}}
            <div class="flex flex-col items-center">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-colors duration-300"
                     :class="currentStep >= 2
                         ? 'bg-primary-500 text-white shadow-md'
                         : 'bg-gray-200 text-gray-500'">
                    <span x-show="currentStep > 2"><i class="fas fa-check text-xs"></i></span>
                    <span x-show="currentStep <= 2">2</span>
                </div>
                <span class="mt-2 text-xs font-semibold transition-colors duration-300"
                      :class="currentStep >= 2 ? 'text-primary-600' : 'text-gray-400'">
                    {{ __('messages.checkout.payment_method') }}
                </span>
            </div>

            {{-- Connector 2-3 --}}
            <div class="flex-1 h-1 mx-3 rounded transition-colors duration-300 max-w-24"
                 :class="currentStep >= 3 ? 'bg-primary-500' : 'bg-gray-200'"></div>

            {{-- Step 3: Review --}}
            <div class="flex flex-col items-center">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-colors duration-300"
                     :class="currentStep >= 3
                         ? 'bg-primary-500 text-white shadow-md'
                         : 'bg-gray-200 text-gray-500'">
                    3
                </div>
                <span class="mt-2 text-xs font-semibold transition-colors duration-300"
                      :class="currentStep >= 3 ? 'text-primary-600' : 'text-gray-400'">
                    {{ __('messages.checkout.step_review') }}
                </span>
            </div>

        </div>
    </div>

    {{-- Two-Column Layout --}}
    <div class="flex flex-col lg:flex-row gap-8">

        {{-- Left Column: Step Content (2/3) --}}
        <div class="w-full lg:w-2/3">

            {{-- Step 1: Shipping --}}
            <div x-show="currentStep === 1"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-x-4"
                 x-transition:enter-end="opacity-100 translate-x-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-x-0"
                 x-transition:leave-end="opacity-0 -translate-x-4"
                 class="card p-6">
                <h2 class="text-lg font-bold mb-4 text-gray-800 flex items-center gap-2">
                    <i class="fas fa-map-marker-alt text-primary-500"></i>
                    {{ __('messages.checkout.shipping_details') }}
                </h2>

                {{-- Saved Addresses --}}
                @if($addresses && $addresses->count())
                <div class="mb-6">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">{{ __('messages.checkout.saved_addresses') }}</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($addresses as $addr)
                        <button type="button"
                                @click="selectAddress({{ $addr->id }})"
                                class="text-right p-3 border-2 rounded-lg transition-all duration-200 hover:border-primary-400 hover:bg-primary-50 focus:outline-none focus:border-primary-500"
                                :class="selectedAddressId === {{ $addr->id }} ? 'border-primary-500 bg-primary-50' : 'border-gray-200 bg-white'">
                            <div class="flex items-start gap-2">
                                <i class="fas fa-map-marker-alt text-primary-400 mt-0.5 flex-shrink-0"></i>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-gray-800 truncate">
                                        {{ $addr->first_name }} {{ $addr->last_name }}
                                        @if($addr->is_default)
                                        <span class="text-xs bg-primary-100 text-primary-700 px-1.5 py-0.5 rounded mr-1">{{ __('messages.checkout.default') }}</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-gray-500 truncate">{{ $addr->street_address }}, {{ $addr->city }}</p>
                                    <p class="text-xs text-gray-400">{{ $addr->governorate }}</p>
                                </div>
                            </div>
                        </button>
                        @endforeach
                    </div>
                    <div class="mt-3 border-t border-gray-100 pt-3">
                        <p class="text-xs text-gray-400 text-center">{{ __('messages.checkout.or_new_address') }}</p>
                    </div>
                </div>
                @endif

                {{-- Error Banner --}}
                <div x-show="errors.length > 0"
                     x-transition
                     class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg flex items-center gap-2 text-sm text-red-700">
                    <i class="fas fa-exclamation-circle flex-shrink-0"></i>
                    <span>{{ __('messages.checkout.fill_required') }}</span>
                </div>

                {{-- Shipping Form --}}
                <div class="space-y-4">

                    {{-- First Name + Last Name --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                {{ __('messages.checkout.first_name') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   x-model="shippingData.first_name"
                                   placeholder="مثال: أحمد"
                                   class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-300 transition-colors"
                                   :class="errors.includes('first_name') ? 'border-red-400 bg-red-50' : 'border-gray-300'">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                {{ __('messages.checkout.last_name') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   x-model="shippingData.last_name"
                                   placeholder="مثال: محمد"
                                   class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-300 transition-colors"
                                   :class="errors.includes('last_name') ? 'border-red-400 bg-red-50' : 'border-gray-300'">
                        </div>
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            {{ __('messages.checkout.phone') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="tel"
                               x-model="shippingData.phone"
                               dir="ltr"
                               placeholder="01xxxxxxxxx"
                               class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-300 transition-colors"
                               :class="errors.includes('phone') ? 'border-red-400 bg-red-50' : 'border-gray-300'">
                    </div>

                    {{-- Governorate --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            {{ __('messages.checkout.governorate') }} <span class="text-red-500">*</span>
                        </label>
                        <select x-model="shippingData.governorate"
                                class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-300 transition-colors bg-white"
                                :class="errors.includes('governorate') ? 'border-red-400 bg-red-50' : 'border-gray-300'">
                            <option value="">اختر {{ __('messages.checkout.governorate') }}</option>
                            <option value="القاهرة">القاهرة</option>
                            <option value="الجيزة">الجيزة</option>
                            <option value="الإسكندرية">الإسكندرية</option>
                            <option value="القليوبية">القليوبية</option>
                            <option value="الشرقية">الشرقية</option>
                            <option value="الدقهلية">الدقهلية</option>
                            <option value="البحيرة">البحيرة</option>
                            <option value="المنوفية">المنوفية</option>
                            <option value="الغربية">الغربية</option>
                            <option value="كفر الشيخ">كفر الشيخ</option>
                            <option value="دمياط">دمياط</option>
                            <option value="بورسعيد">بورسعيد</option>
                            <option value="الإسماعيلية">الإسماعيلية</option>
                            <option value="السويس">السويس</option>
                            <option value="شمال سيناء">شمال سيناء</option>
                            <option value="جنوب سيناء">جنوب سيناء</option>
                            <option value="الفيوم">الفيوم</option>
                            <option value="بني سويف">بني سويف</option>
                            <option value="المنيا">المنيا</option>
                            <option value="أسيوط">أسيوط</option>
                            <option value="سوهاج">سوهاج</option>
                            <option value="قنا">قنا</option>
                            <option value="الأقصر">الأقصر</option>
                            <option value="أسوان">أسوان</option>
                            <option value="البحر الأحمر">البحر الأحمر</option>
                            <option value="الوادي الجديد">الوادي الجديد</option>
                            <option value="مطروح">مطروح</option>
                        </select>
                    </div>

                    {{-- City + Area --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                {{ __('messages.checkout.city') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   x-model="shippingData.city"
                                   placeholder="مثال: مدينة نصر"
                                   class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-300 transition-colors"
                                   :class="errors.includes('city') ? 'border-red-400 bg-red-50' : 'border-gray-300'">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                {{ __('messages.checkout.area') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   x-model="shippingData.area"
                                   placeholder="مثال: الحي العاشر"
                                   class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-300 transition-colors"
                                   :class="errors.includes('area') ? 'border-red-400 bg-red-50' : 'border-gray-300'">
                        </div>
                    </div>

                    {{-- Street Address --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            {{ __('messages.checkout.street_address') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               x-model="shippingData.street_address"
                               placeholder="مثال: شارع التحرير، بجوار مسجد النور"
                               class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-300 transition-colors"
                               :class="errors.includes('street_address') ? 'border-red-400 bg-red-50' : 'border-gray-300'">
                    </div>

                    {{-- Building + Floor + Apartment --}}
                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.checkout.building') }}</label>
                            <input type="text"
                                   x-model="shippingData.building_number"
                                   placeholder="مثال: 12"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-300 transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.checkout.floor') }}</label>
                            <input type="text"
                                   x-model="shippingData.floor_number"
                                   placeholder="مثال: 3"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-300 transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.checkout.apartment') }}</label>
                            <input type="text"
                                   x-model="shippingData.apartment_number"
                                   placeholder="مثال: 5"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-300 transition-colors">
                        </div>
                    </div>

                    {{-- Landmark (optional) --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            {{ __('messages.checkout.landmark') }}
                            <span class="text-xs text-gray-400 font-normal">(اختياري)</span>
                        </label>
                        <input type="text"
                               x-model="shippingData.landmark"
                               placeholder="مثال: بجوار مدرسة النيل"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-300 transition-colors">
                    </div>

                </div>
            </div>

            {{-- Step 2: Payment --}}
            <div x-show="currentStep === 2"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-x-4"
                 x-transition:enter-end="opacity-100 translate-x-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-x-0"
                 x-transition:leave-end="opacity-0 -translate-x-4"
                 class="card p-6">
                <h2 class="text-lg font-bold mb-4 text-gray-800 flex items-center gap-2">
                    <i class="fas fa-credit-card text-primary-500"></i>
                    {{ __('messages.checkout.payment_method') }}
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach([
                        ['value' => 'cod', 'icon' => 'fas fa-money-bill-wave', 'title' => __('messages.checkout.cod'), 'desc' => 'ادفعي نقداً عند استلام طلبك', 'color' => 'text-green-600', 'bg' => 'bg-green-50'],
                        ['value' => 'paymob', 'icon' => 'fas fa-credit-card', 'title' => 'Paymob', 'desc' => 'بطاقة ائتمان / فيزا / ماستركارد', 'color' => 'text-blue-600', 'bg' => 'bg-blue-50'],
                        ['value' => 'fawry', 'icon' => 'fas fa-store', 'title' => __('messages.checkout.fawry'), 'desc' => 'ادفعي في أقرب منفذ ' . __('messages.checkout.fawry'), 'color' => 'text-orange-600', 'bg' => 'bg-orange-50'],
                        ['value' => 'card', 'icon' => 'fas fa-wallet', 'title' => __('messages.checkout.card'), 'desc' => 'فودافون كاش / اتصالات كاش / أورانج كاش', 'color' => 'text-purple-600', 'bg' => 'bg-purple-50'],
                    ] as $method)
                    <button type="button"
                            @click="paymentMethod = '{{ $method['value'] }}'"
                            class="relative p-4 rounded-xl border-2 text-right transition-all duration-200 focus:outline-none"
                            :class="paymentMethod === '{{ $method['value'] }}'
                                ? 'border-primary-500 bg-primary-50 shadow-md'
                                : 'border-gray-200 bg-white hover:border-gray-300'">

                        {{-- Selected indicator --}}
                        <div class="absolute top-3 left-3 w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all"
                             :class="paymentMethod === '{{ $method['value'] }}'
                                 ? 'border-primary-500 bg-primary-500'
                                 : 'border-gray-300'">
                            <i class="fas fa-check text-white text-[10px]"
                               x-show="paymentMethod === '{{ $method['value'] }}'"></i>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl {{ $method['bg'] }} flex items-center justify-center flex-shrink-0">
                                <i class="{{ $method['icon'] }} {{ $method['color'] }}"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">{{ $method['title'] }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $method['desc'] }}</p>
                            </div>
                        </div>
                    </button>
                    @endforeach
                </div>

                {{-- COD note --}}
                <div x-show="paymentMethod === 'cod'" x-transition class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg text-sm text-yellow-800 flex items-start gap-2">
                    <i class="fas fa-info-circle flex-shrink-0 mt-0.5"></i>
                    <span>سيتم تحصيل المبلغ نقداً عند استلام الطلب. يرجى التأكد من توفر المبلغ الكامل.</span>
                </div>

                {{-- Paymob note --}}
                <div x-show="paymentMethod === 'paymob'" x-transition class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg text-sm text-blue-800 flex items-start gap-2">
                    <i class="fas fa-info-circle flex-shrink-0 mt-0.5"></i>
                    <span>سيتم تحويلك إلى بوابة دفع Paymob الآمنة لإتمام عملية الدفع بعد {{ __('messages.checkout.place_order') }}.</span>
                </div>

                {{-- Fawry note --}}
                <div x-show="paymentMethod === 'fawry'" x-transition class="mt-4 p-3 bg-orange-50 border border-orange-200 rounded-lg text-sm text-orange-800 flex items-start gap-2">
                    <i class="fas fa-info-circle flex-shrink-0 mt-0.5"></i>
                    <span>ستحصلين على كود مرجعي {{ __('messages.checkout.fawry') }} لدفع المبلغ في أقرب منفذ {{ __('messages.checkout.fawry') }} خلال 48 ساعة.</span>
                </div>

                {{-- E-wallet note --}}
                <div x-show="paymentMethod === 'card'" x-transition class="mt-4 p-3 bg-purple-50 border border-purple-200 rounded-lg text-sm text-purple-800 flex items-start gap-2">
                    <i class="fas fa-info-circle flex-shrink-0 mt-0.5"></i>
                    <span>ادفعي بسهولة عبر محفظتك الإلكترونية (فودافون كاش، اتصالات كاش، أورانج كاش).</span>
                </div>
            </div>

            {{-- Step 3: Review --}}
            <div x-show="currentStep === 3"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-x-4"
                 x-transition:enter-end="opacity-100 translate-x-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-x-0"
                 x-transition:leave-end="opacity-0 -translate-x-4"
                 class="card p-6">
                <h2 class="text-lg font-bold mb-6 text-gray-800 flex items-center gap-2">
                    <i class="fas fa-clipboard-check text-primary-500"></i>
                    {{ __('messages.checkout.step_review') }}
                </h2>

                {{-- Shipping Summary --}}
                <div class="mb-5 p-4 bg-gray-50 rounded-xl border border-gray-100">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2 text-sm">
                            <i class="fas fa-map-marker-alt text-primary-500"></i>
                            {{ __("messages.checkout.shipping_address") }}
                        </h3>
                        <button type="button" @click="currentStep = 1"
                                class="text-xs text-primary-600 hover:text-primary-700 hover:underline transition">
                            {{ __("messages.checkout.address_edit") }}
                        </button>
                    </div>
                    <div class="text-sm text-gray-600 space-y-1" dir="rtl">
                        <p class="font-semibold text-gray-800" x-text="shippingData.first_name + ' ' + shippingData.last_name"></p>
                        <p x-text="shippingData.phone" dir="ltr" class="text-right"></p>
                        <p x-text="shippingData.street_address + (shippingData.building_number ? '، مبنى ' + shippingData.building_number : '') + (shippingData.floor_number ? '، طابق ' + shippingData.floor_number : '') + (shippingData.apartment_number ? '، شقة ' + shippingData.apartment_number : '')"></p>
                        <p x-text="shippingData.area + '، ' + shippingData.city + '، ' + shippingData.governorate"></p>
                        <p x-show="shippingData.landmark" x-text="'{{ __('messages.checkout.landmark') }}: ' + shippingData.landmark" class="text-gray-400 text-xs"></p>
                    </div>
                </div>

                {{-- Payment Method Summary --}}
                <div class="mb-5 p-4 bg-gray-50 rounded-xl border border-gray-100">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2 text-sm">
                            <i class="fas fa-credit-card text-primary-500"></i>
                            {{ __('messages.checkout.payment_method') }}
                        </h3>
                        <button type="button" @click="currentStep = 2"
                                class="text-xs text-primary-600 hover:text-primary-700 hover:underline transition">
                            {{ __("messages.checkout.address_edit") }}
                        </button>
                    </div>
                    <p class="text-sm text-gray-700 flex items-center gap-2">
                        <i class="fas fa-check-circle text-green-500 text-xs"></i>
                        <span x-text="{
                            'cod': '{{ __('messages.checkout.cod') }}',
                            'paymob': __('messages.checkout.paymob_desc'),
                            'fawry': __('messages.checkout.fawry') + ' - ' + __('messages.checkout.fawry_desc'),
                            'card': __('messages.checkout.card_desc')
                        }[paymentMethod]"></span>
                    </p>
                </div>

                {{-- Order Items Summary --}}
                <div class="mb-5 p-4 bg-gray-50 rounded-xl border border-gray-100">
                    <h3 class="font-semibold text-gray-800 text-sm mb-3 flex items-center gap-2">
                        <i class="fas fa-shopping-bag text-primary-500"></i>
                        {{ __("messages.orders.items") }} ({{ $cart->items->count() }})
                    </h3>
                    <div class="space-y-2">
                        @foreach($cart->items as $item)
                        <div class="flex items-center gap-3">
                            @if($item->product && $item->product->primaryImage)
                            @php
                                $imgPath = $item->product->primaryImage->thumbnail_path ?? $item->product->primaryImage->image_path;
                                $imgUrl = str_starts_with($imgPath, 'http') ? $imgPath : asset('storage/' . $imgPath);
                            @endphp
                            <img src="{{ $imgUrl }}"
                                 alt="{{ localized($item->product, 'name') }}"
                                 class="w-12 h-12 rounded-lg object-cover flex-shrink-0">
                            @endif
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-800 truncate">{{ localized($item->product, 'name') ?? __('messages.product.unknown') }}</p>
                                @if($item->variant)
                                <p class="text-xs text-gray-500">{{ localized($item->variant, 'name') }}</p>
                                @endif
                                <p class="text-xs text-gray-400">{{ __("messages.cart.quantity") }}: {{ $item->quantity }}</p>
                            </div>
                            <p class="text-sm font-bold text-gray-800 flex-shrink-0">{{ number_format($item->subtotal) }} ج.م</p>
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-3 pt-3 border-t border-gray-200 flex justify-between font-bold text-gray-900">
                        <span>{{ __("messages.cart.total") }}</span>
                        <span class="text-primary-600">{{ number_format($cart->total) }} ج.م</span>
                    </div>
                </div>

                {{-- Customer Notes --}}
                <div class="mb-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __("messages.checkout.order_notes") }}
                        <span class="text-xs text-gray-400 font-normal">(اختياري)</span>
                    </label>
                    <textarea x-model="notes" rows="3"
                              placeholder="أي تعليمات خاصة للتوصيل أو ملاحظات للبائع..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-300 resize-none transition-colors"></textarea>
                </div>
            </div>

            {{-- Hidden form for final submission --}}
            <form id="checkout-form" action="{{ route('checkout.store') }}" method="POST" style="display:none;">
                @csrf
                <template x-for="[key, val] in Object.entries(shippingData)" :key="key">
                    <input type="hidden" :name="key" :value="val ?? ''">
                </template>
                <input type="hidden" name="payment_method" :value="paymentMethod">
                <input type="hidden" name="customer_notes" :value="notes">
            </form>

            {{-- Navigation Buttons --}}
            <div class="flex items-center justify-between mt-6">

                {{-- Previous Button --}}
                <button
                    x-show="currentStep > 1"
                    @click="prevStep()"
                    type="button"
                    class="btn-secondary flex items-center gap-2">
                    <i class="fas fa-arrow-right"></i>
                    {{ __('messages.checkout.back') }}
                </button>

                {{-- Spacer when on step 1 --}}
                <div x-show="currentStep === 1"></div>

                {{-- Next Button (steps 1 & 2) --}}
                <button
                    x-show="currentStep < 3"
                    @click="nextStep()"
                    type="button"
                    class="btn-primary flex items-center gap-2">
                    {{ __('messages.common.next') }}
                    <i class="fas fa-arrow-left"></i>
                </button>

                {{-- Place Order Button (step 3) --}}
                <button
                    x-show="currentStep === 3"
                    type="button"
                    x-data="{ submitting: false }"
                    @click="submitting = true; document.getElementById('checkout-form').submit()"
                    :disabled="submitting"
                    class="btn-primary flex items-center gap-2 px-8 disabled:opacity-70 disabled:cursor-not-allowed">
                    <span x-show="!submitting"><i class="fas fa-check-circle"></i></span>
                    <span x-show="submitting"><i class="fas fa-spinner fa-spin"></i></span>
                    <span x-text="submitting ? 'جاري {{ __('messages.checkout.place_order') }}...' : '{{ __('messages.checkout.place_order') }}'"></span>
                </button>

            </div>
        </div>

        {{-- Right Column: Order Summary Sidebar (1/3) --}}
        <div class="w-full lg:w-1/3">
            <div class="card p-6 lg:sticky lg:top-24">
                <h2 class="text-lg font-bold mb-4 text-gray-800 flex items-center gap-2">
                    <i class="fas fa-receipt text-primary-500"></i>
                    {{ __("messages.checkout.order_summary") }}
                </h2>

                {{-- Cart Items --}}
                <div class="space-y-3 mb-4 max-h-64 overflow-y-auto">
                    @foreach($cart->items as $item)
                    <div class="flex items-center gap-3 py-2 border-b border-gray-100 last:border-0">
                        {{-- Product Image --}}
                        @if($item->product && $item->product->primaryImage)
                        @php
                            $imgPath = $item->product->primaryImage->thumbnail_path ?? $item->product->primaryImage->image_path;
                            $imgUrl = str_starts_with($imgPath, 'http') ? $imgPath : asset('storage/' . $imgPath);
                        @endphp
                        <img src="{{ $imgUrl }}"
                             loading="lazy"
                             alt="{{ localized($item->product, 'name') }}"
                             class="w-14 h-14 object-cover rounded-lg flex-shrink-0">
                        @else
                        <div class="w-14 h-14 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-image text-gray-300"></i>
                        </div>
                        @endif

                        {{-- Product Info --}}
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-800 truncate">
                                {{ localized($item->product, 'name') ?? __('messages.product.unknown') }}
                            </p>
                            @if($item->variant)
                            <p class="text-xs text-gray-500">{{ localized($item->variant, 'name') ?? '' }}</p>
                            @endif
                            <p class="text-xs text-gray-500">الكمية: {{ $item->quantity }}</p>
                        </div>

                        {{-- Item Price --}}
                        <div class="text-sm font-bold text-gray-800 flex-shrink-0">
                            {{ number_format($item->subtotal) }}
                            <span class="text-xs font-normal text-gray-500">ج.م</span>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Totals --}}
                <div class="space-y-2 pt-3 border-t border-gray-200">
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>المجموع الفرعي</span>
                        <span>{{ number_format($cart->subtotal) }} ج.م</span>
                    </div>

                    @if($cart->discount > 0)
                    <div class="flex justify-between text-sm text-green-600">
                        <span>الخصم
                            @if($cart->coupon)
                            <span class="text-xs bg-green-100 text-green-700 px-1.5 py-0.5 rounded mr-1">{{ $cart->coupon->code }}</span>
                            @endif
                        </span>
                        <span>- {{ number_format($cart->discount) }} ج.م</span>
                    </div>
                    @endif

                    <div class="flex justify-between text-sm text-gray-600">
                        <span>الشحن</span>
                        <span class="text-gray-400 text-xs">{{ __('messages.checkout.calculated_next') }}</span>
                    </div>

                    <div class="flex justify-between font-bold text-gray-900 text-base pt-2 border-t border-gray-200">
                        <span>{{ __("messages.cart.total") }}</span>
                        <span class="text-primary-600">{{ number_format($cart->total) }} ج.م</span>
                    </div>
                </div>

                {{-- Security Badge --}}
                <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-center gap-2 text-xs text-gray-400">
                    <i class="fas fa-lock text-green-500"></i>
                    <span>دفع آمن ومشفر</span>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
function checkoutApp() {
    // Map of saved addresses keyed by ID (populated from PHP)
    const savedAddresses = {!! $addressesJson !!};

    // Pre-fill from default address if available
    const defaultAddress = {!! $defaultAddressJson !!};

    return {
        currentStep: 1,
        errors: [],
        selectedAddressId: {{ $defaultAddress ? $defaultAddress->id : 'null' }},
        shippingData: defaultAddress ? { ...defaultAddress } : {
            first_name: '',
            last_name: '',
            phone: '',
            governorate: '',
            city: '',
            area: '',
            street_address: '',
            building_number: '',
            floor_number: '',
            apartment_number: '',
            landmark: ''
        },
        paymentMethod: 'cod',
        notes: '',

        selectAddress(id) {
            const addr = savedAddresses[id];
            if (!addr) return;
            this.selectedAddressId = id;
            this.shippingData = { ...addr };
            this.errors = [];
        },

        nextStep() {
            if (this.currentStep === 1) {
                const required = ['first_name', 'last_name', 'phone', 'governorate', 'city', 'area', 'street_address'];
                const missing = required.filter(f => !this.shippingData[f] || !this.shippingData[f].trim());
                if (missing.length > 0) {
                    this.errors = missing;
                    return;
                }
                this.errors = [];
            }
            if (this.currentStep < 3) this.currentStep++;
        },

        prevStep() {
            if (this.currentStep > 1) this.currentStep--;
        }
    }
}
</script>
@endpush
