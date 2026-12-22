@extends('layouts.frontend')

@section('title', __('messages.checkout.title') . ' - Style Masr')

@section('body_bg', 'bg-ivory')

@section('content')
<div class="container-lux py-5 lg:py-8" x-data="checkoutApp()">

    {{-- Page Title --}}
    <h1 class="text-2xl lg:text-3xl font-extrabold mb-6 text-ink">{{ __('messages.checkout.title') }}</h1>

    {{-- Progress Bar --}}
    <div class="mb-8">
        <div class="flex items-center justify-center">

            {{-- Step 1: Shipping --}}
            <div class="flex flex-col items-center">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-colors duration-300"
                     :class="currentStep >= 1
                         ? 'bg-ink text-paper shadow-md'
                         : 'bg-gray-200 text-gray-500'">
                    <span x-show="currentStep > 1"><i class="fas fa-check text-xs"></i></span>
                    <span x-show="currentStep <= 1">1</span>
                </div>
                <span class="mt-2 text-xs font-semibold transition-colors duration-300"
                      :class="currentStep >= 1 ? 'text-ink' : 'text-muted-300'">
                    {{ __('messages.checkout.shipping_details') }}
                </span>
            </div>

            {{-- Connector 1-2 --}}
            <div class="flex-1 h-1 mx-3 rounded transition-colors duration-300 max-w-24"
                 :class="currentStep >= 2 ? 'bg-ink' : 'bg-gray-200'"></div>

            {{-- Step 2: Payment --}}
            <div class="flex flex-col items-center">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-colors duration-300"
                     :class="currentStep >= 2
                         ? 'bg-ink text-paper shadow-md'
                         : 'bg-gray-200 text-gray-500'">
                    <span x-show="currentStep > 2"><i class="fas fa-check text-xs"></i></span>
                    <span x-show="currentStep <= 2">2</span>
                </div>
                <span class="mt-2 text-xs font-semibold transition-colors duration-300"
                      :class="currentStep >= 2 ? 'text-ink' : 'text-muted-300'">
                    {{ __('messages.checkout.payment_method') }}
                </span>
            </div>

            {{-- Connector 2-3 --}}
            <div class="flex-1 h-1 mx-3 rounded transition-colors duration-300 max-w-24"
                 :class="currentStep >= 3 ? 'bg-ink' : 'bg-gray-200'"></div>

            {{-- Step 3: Review --}}
            <div class="flex flex-col items-center">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-colors duration-300"
                     :class="currentStep >= 3
                         ? 'bg-ink text-paper shadow-md'
                         : 'bg-gray-200 text-gray-500'">
                    3
                </div>
                <span class="mt-2 text-xs font-semibold transition-colors duration-300"
                      :class="currentStep >= 3 ? 'text-ink' : 'text-muted-300'">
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
                    <i class="fas fa-map-marker-alt text-ink"></i>
                    {{ __('messages.checkout.shipping_details') }}
                </h2>

                {{-- Problems reported by the server --}}
                @if($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-sm text-sm text-red-700" role="alert">
                    @foreach($errors->all() as $message)<p>{{ $message }}</p>@endforeach
                </div>
                @endif

                {{-- Guest: email instead of an account --}}
                @guest
                <div class="mb-6 pb-6 border-b border-gray-100">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                        <label for="checkout-email" class="block text-sm font-medium text-gray-700">
                            {{ __('messages.ui.co_email') }} <span class="text-red-500">*</span>
                        </label>
                        <a href="{{ route('checkout.sign-in') }}" class="text-xs text-ink hover:underline">{{ __('messages.ui.co_have_account') }}</a>
                    </div>
                    <input id="checkout-email" type="email" x-model="email" dir="ltr" autocomplete="email" inputmode="email"
                           placeholder="name@example.com"
                           class="w-full px-3.5 py-3 border rounded-[6px] text-base focus:outline-none focus:ring-2 focus:ring-line-strong transition-colors"
                           :class="errors.includes('email') ? 'border-red-400 bg-red-50' : 'border-gray-300'">
                    <p class="text-xs text-gray-500 mt-1.5">{{ __('messages.ui.co_email_hint') }}</p>
                </div>
                @endguest

                {{-- Saved Addresses --}}
                @if($addresses && $addresses->count())
                <div class="mb-6">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">{{ __('messages.checkout.saved_addresses') }}</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($addresses as $addr)
                        <button type="button"
                                @click="selectAddress({{ $addr->id }})"
                                class="text-right p-3 border-2 rounded-sm transition-all duration-200 hover:border-ink hover:bg-ivory focus:outline-none focus:border-ink"
                                :class="selectedAddressId === {{ $addr->id }} ? 'border-ink bg-ivory' : 'border-gray-200 bg-white'">
                            <div class="flex items-start gap-2">
                                <i class="fas fa-map-marker-alt text-ink mt-0.5 flex-shrink-0"></i>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-gray-800 truncate">
                                        {{ $addr->first_name }} {{ $addr->last_name }}
                                        @if($addr->is_default)
                                        <span class="text-xs bg-ivory-200 text-ink px-1.5 py-0.5 rounded mr-1">{{ __('messages.checkout.default') }}</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-gray-500 truncate">{{ $addr->street_address }}, {{ $addr->city }}</p>
                                    <p class="text-xs text-muted-300">{{ $addr->governorate }}</p>
                                </div>
                            </div>
                        </button>
                        @endforeach
                    </div>
                    <div class="mt-3 border-t border-gray-100 pt-3">
                        <p class="text-xs text-muted-300 text-center">{{ __('messages.checkout.or_new_address') }}</p>
                    </div>
                </div>
                @endif

                {{-- Error Banner --}}
                <div x-show="errors.length > 0"
                     x-transition
                     class="mb-4 p-3 bg-red-50 border border-red-200 rounded-sm flex items-center gap-2 text-sm text-red-700">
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
                                   placeholder="{{ __('messages.ui.eg', ['value' => app()->getLocale() === 'ar' ? 'سارة' : 'Sara']) }}"
                                   class="w-full px-3.5 py-3 border rounded-[6px] text-base focus:outline-none focus:ring-2 focus:ring-line-strong transition-colors"
                                   :class="errors.includes('first_name') ? 'border-red-400 bg-red-50' : 'border-gray-300'">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                {{ __('messages.checkout.last_name') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   x-model="shippingData.last_name"
                                   placeholder="{{ __('messages.ui.eg', ['value' => app()->getLocale() === 'ar' ? 'محمد' : 'Mohamed']) }}"
                                   class="w-full px-3.5 py-3 border rounded-[6px] text-base focus:outline-none focus:ring-2 focus:ring-line-strong transition-colors"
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
                               class="w-full px-3.5 py-3 border rounded-[6px] text-base focus:outline-none focus:ring-2 focus:ring-line-strong transition-colors"
                               :class="errors.includes('phone') ? 'border-red-400 bg-red-50' : 'border-gray-300'">
                    </div>

                    {{-- Governorate --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            {{ __('messages.checkout.governorate') }} <span class="text-red-500">*</span>
                        </label>
                        <select x-model="shippingData.governorate"
                                class="w-full px-3.5 py-3 border rounded-[6px] text-base focus:outline-none focus:ring-2 focus:ring-line-strong transition-colors bg-white"
                                :class="errors.includes('governorate') ? 'border-red-400 bg-red-50' : 'border-gray-300'">
                            <option value="">{{ __('messages.ui.choose_gov') }}</option>
                            <option value="القاهرة">{{ app()->getLocale() === 'ar' ? 'القاهرة' : 'Cairo' }}</option>
                            <option value="الجيزة">{{ app()->getLocale() === 'ar' ? 'الجيزة' : 'Giza' }}</option>
                            <option value="الإسكندرية">{{ app()->getLocale() === 'ar' ? 'الإسكندرية' : 'Alexandria' }}</option>
                            <option value="القليوبية">{{ app()->getLocale() === 'ar' ? 'القليوبية' : 'Qalyubia' }}</option>
                            <option value="الشرقية">{{ app()->getLocale() === 'ar' ? 'الشرقية' : 'Sharqia' }}</option>
                            <option value="الدقهلية">{{ app()->getLocale() === 'ar' ? 'الدقهلية' : 'Dakahlia' }}</option>
                            <option value="البحيرة">{{ app()->getLocale() === 'ar' ? 'البحيرة' : 'Beheira' }}</option>
                            <option value="المنوفية">{{ app()->getLocale() === 'ar' ? 'المنوفية' : 'Monufia' }}</option>
                            <option value="الغربية">{{ app()->getLocale() === 'ar' ? 'الغربية' : 'Gharbia' }}</option>
                            <option value="كفر الشيخ">{{ app()->getLocale() === 'ar' ? 'كفر الشيخ' : 'Kafr El Sheikh' }}</option>
                            <option value="دمياط">{{ app()->getLocale() === 'ar' ? 'دمياط' : 'Damietta' }}</option>
                            <option value="بورسعيد">{{ app()->getLocale() === 'ar' ? 'بورسعيد' : 'Port Said' }}</option>
                            <option value="الإسماعيلية">{{ app()->getLocale() === 'ar' ? 'الإسماعيلية' : 'Ismailia' }}</option>
                            <option value="السويس">{{ app()->getLocale() === 'ar' ? 'السويس' : 'Suez' }}</option>
                            <option value="شمال سيناء">{{ app()->getLocale() === 'ar' ? 'شمال سيناء' : 'North Sinai' }}</option>
                            <option value="جنوب سيناء">{{ app()->getLocale() === 'ar' ? 'جنوب سيناء' : 'South Sinai' }}</option>
                            <option value="الفيوم">{{ app()->getLocale() === 'ar' ? 'الفيوم' : 'Faiyum' }}</option>
                            <option value="بني سويف">{{ app()->getLocale() === 'ar' ? 'بني سويف' : 'Beni Suef' }}</option>
                            <option value="المنيا">{{ app()->getLocale() === 'ar' ? 'المنيا' : 'Minya' }}</option>
                            <option value="أسيوط">{{ app()->getLocale() === 'ar' ? 'أسيوط' : 'Asyut' }}</option>
                            <option value="سوهاج">{{ app()->getLocale() === 'ar' ? 'سوهاج' : 'Sohag' }}</option>
                            <option value="قنا">{{ app()->getLocale() === 'ar' ? 'قنا' : 'Qena' }}</option>
                            <option value="الأقصر">{{ app()->getLocale() === 'ar' ? 'الأقصر' : 'Luxor' }}</option>
                            <option value="أسوان">{{ app()->getLocale() === 'ar' ? 'أسوان' : 'Aswan' }}</option>
                            <option value="البحر الأحمر">{{ app()->getLocale() === 'ar' ? 'البحر الأحمر' : 'Red Sea' }}</option>
                            <option value="الوادي الجديد">{{ app()->getLocale() === 'ar' ? 'الوادي الجديد' : 'New Valley' }}</option>
                            <option value="مطروح">{{ app()->getLocale() === 'ar' ? 'مطروح' : 'Matrouh' }}</option>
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
                                   placeholder="{{ __('messages.ui.eg', ['value' => app()->getLocale() === 'ar' ? 'مدينة نصر' : 'Nasr City']) }}"
                                   class="w-full px-3.5 py-3 border rounded-[6px] text-base focus:outline-none focus:ring-2 focus:ring-line-strong transition-colors"
                                   :class="errors.includes('city') ? 'border-red-400 bg-red-50' : 'border-gray-300'">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                {{ __('messages.checkout.area') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   x-model="shippingData.area"
                                   placeholder="{{ __('messages.ui.eg', ['value' => app()->getLocale() === 'ar' ? 'الحي العاشر' : '10th District']) }}"
                                   class="w-full px-3.5 py-3 border rounded-[6px] text-base focus:outline-none focus:ring-2 focus:ring-line-strong transition-colors"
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
                               placeholder="{{ __('messages.ui.eg', ['value' => app()->getLocale() === 'ar' ? '15 شارع التحرير' : '15 Tahrir Street']) }}"
                               class="w-full px-3.5 py-3 border rounded-[6px] text-base focus:outline-none focus:ring-2 focus:ring-line-strong transition-colors"
                               :class="errors.includes('street_address') ? 'border-red-400 bg-red-50' : 'border-gray-300'">
                    </div>

                    {{-- Building + Floor + Apartment --}}
                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.checkout.building') }}</label>
                            <input type="text"
                                   x-model="shippingData.building_number"
                                   placeholder="{{ __('messages.ui.eg', ['value' => '12']) }}"
                                   class="w-full px-3.5 py-3 border border-gray-300 rounded-[6px] text-base focus:outline-none focus:ring-2 focus:ring-line-strong transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.checkout.floor') }}</label>
                            <input type="text"
                                   x-model="shippingData.floor_number"
                                   placeholder="{{ __('messages.ui.eg', ['value' => '3']) }}"
                                   class="w-full px-3.5 py-3 border border-gray-300 rounded-[6px] text-base focus:outline-none focus:ring-2 focus:ring-line-strong transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.checkout.apartment') }}</label>
                            <input type="text"
                                   x-model="shippingData.apartment_number"
                                   placeholder="{{ __('messages.ui.eg', ['value' => '5']) }}"
                                   class="w-full px-3.5 py-3 border border-gray-300 rounded-[6px] text-base focus:outline-none focus:ring-2 focus:ring-line-strong transition-colors">
                        </div>
                    </div>

                    {{-- Landmark (optional) --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            {{ __('messages.checkout.landmark') }}
                            <span class="text-xs text-muted-300 font-normal">{{ __('messages.ui.optional') }}</span>
                        </label>
                        <input type="text"
                               x-model="shippingData.landmark"
                               placeholder="{{ __('messages.ui.eg', ['value' => app()->getLocale() === 'ar' ? 'جنب مدرسة النيل' : 'Next to Nile School']) }}"
                               class="w-full px-3.5 py-3 border border-gray-300 rounded-[6px] text-base focus:outline-none focus:ring-2 focus:ring-line-strong transition-colors">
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
                    <i class="fas fa-credit-card text-ink"></i>
                    {{ __('messages.checkout.payment_method') }}
                </h2>

                {{-- Only what works right now: PaymentService::availableMethods() --}}
                @php
                    $paymentOptions = array_intersect_key([
                        'cod' => ['value' => 'cod', 'icon' => 'fas fa-money-bill-wave', 'title' => __('messages.checkout.cod'), 'desc' => __('messages.ui.pay_cod_desc'), 'note' => __('messages.ui.pay_cod_note')],
                        'paymob' => ['value' => 'paymob', 'icon' => 'fas fa-credit-card', 'title' => __('messages.ui.pay_paymob'), 'desc' => __('messages.ui.pay_paymob_desc'), 'note' => __('messages.ui.pay_paymob_note')],
                        'fawry' => ['value' => 'fawry', 'icon' => 'fas fa-store', 'title' => __('messages.checkout.fawry'), 'desc' => __('messages.ui.pay_fawry_desc'), 'note' => __('messages.ui.pay_fawry_note')],
                    ], array_flip($paymentMethods));
                @endphp
                @if(!$paymentOptions)
                <p class="p-4 bg-red-50 border border-red-200 rounded-sm text-sm text-red-700">{{ __('messages.ui.pay_none') }}</p>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($paymentOptions as $method)
                    <button type="button"
                            @click="paymentMethod = '{{ $method['value'] }}'"
                            class="relative p-4 rounded-sm border-2 text-start transition-all duration-200 focus:outline-none"
                            :class="paymentMethod === '{{ $method['value'] }}'
                                ? 'border-ink bg-ivory shadow-md'
                                : 'border-gray-200 bg-white hover:border-gray-300'">

                        {{-- Selected indicator --}}
                        <div class="absolute top-3 end-3 w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all"
                             :class="paymentMethod === '{{ $method['value'] }}'
                                 ? 'border-ink bg-ink'
                                 : 'border-gray-300'">
                            <i class="fas fa-check text-paper text-[10px]"
                               x-show="paymentMethod === '{{ $method['value'] }}'"></i>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-sm bg-ivory flex items-center justify-center flex-shrink-0">
                                <i class="{{ $method['icon'] }} text-ink"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">{{ $method['title'] }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $method['desc'] }}</p>
                            </div>
                        </div>
                    </button>
                    @endforeach
                </div>

                @foreach($paymentOptions as $method)
                <div x-show="paymentMethod === '{{ $method['value'] }}'" class="mt-4 p-3 bg-ivory border border-line rounded-sm text-sm text-ink flex items-start gap-2">
                    <i class="fas fa-info-circle flex-shrink-0 mt-0.5"></i>
                    <span>{{ $method['note'] }}</span>
                </div>
                @endforeach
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
                    <i class="fas fa-clipboard-check text-ink"></i>
                    {{ __('messages.checkout.step_review') }}
                </h2>

                {{-- Shipping Summary --}}
                <div class="mb-5 p-4 bg-gray-50 rounded-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2 text-sm">
                            <i class="fas fa-map-marker-alt text-ink"></i>
                            {{ __("messages.checkout.shipping_address") }}
                        </h3>
                        <button type="button" @click="currentStep = 1"
                                class="text-xs text-ink hover:text-ink hover:underline transition">
                            {{ __("messages.checkout.address_edit") }}
                        </button>
                    </div>
                    <div class="text-sm text-gray-600 space-y-1">
                        <p class="font-semibold text-gray-800" x-text="shippingData.first_name + ' ' + shippingData.last_name"></p>
                        <p x-text="shippingData.phone" dir="ltr" class="text-right"></p>
                        <p x-text="shippingData.street_address + (shippingData.building_number ? ', {{ __('messages.ui.building_n') }} ' + shippingData.building_number : '') + (shippingData.floor_number ? ', {{ __('messages.ui.floor_n') }} ' + shippingData.floor_number : '') + (shippingData.apartment_number ? ', {{ __('messages.ui.apartment_n') }} ' + shippingData.apartment_number : '')"></p>
                        <p x-text="shippingData.area + ', ' + shippingData.city + ', ' + shippingData.governorate"></p>
                        <p x-show="shippingData.landmark" x-text="'{{ __('messages.checkout.landmark') }}: ' + shippingData.landmark" class="text-muted-300 text-xs"></p>
                    </div>
                </div>

                {{-- Payment Method Summary --}}
                <div class="mb-5 p-4 bg-gray-50 rounded-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-semibold text-gray-800 flex items-center gap-2 text-sm">
                            <i class="fas fa-credit-card text-ink"></i>
                            {{ __('messages.checkout.payment_method') }}
                        </h3>
                        <button type="button" @click="currentStep = 2"
                                class="text-xs text-ink hover:text-ink hover:underline transition">
                            {{ __("messages.checkout.address_edit") }}
                        </button>
                    </div>
                    <p class="text-sm text-gray-700 flex items-center gap-2">
                        <i class="fas fa-check-circle text-green-500 text-xs"></i>
<span x-text="@js(array_column($paymentOptions, 'title', 'value'))[paymentMethod]"></span>
                    </p>
                </div>

                {{-- Order Items Summary --}}
                <div class="mb-5 p-4 bg-gray-50 rounded-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-800 text-sm mb-3 flex items-center gap-2">
                        <i class="fas fa-shopping-bag text-ink"></i>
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
                                 class="w-12 h-12 rounded-sm object-cover flex-shrink-0">
                            @endif
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-800 truncate">{{ localized($item->product, 'name') ?? __('messages.product.unknown') }}</p>
                                @if($item->variant)
                                <p class="text-xs text-gray-500">{{ localized($item->variant, 'name') }}</p>
                                @endif
                                <p class="text-xs text-muted-300">{{ __("messages.cart.quantity") }}: {{ $item->quantity }}</p>
                            </div>
                            <p class="text-sm font-bold text-gray-800 flex-shrink-0">{{ money($item->subtotal) }}</p>
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-3 pt-3 border-t border-gray-200 flex justify-between font-bold text-gray-900">
                        <span>{{ __("messages.cart.total") }}</span>
                        <span class="text-ink">{{ money($cart->total) }}</span>
                    </div>
                </div>

                {{-- Customer Notes --}}
                <div class="mb-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __("messages.checkout.order_notes") }}
                        <span class="text-xs text-muted-300 font-normal">{{ __('messages.ui.optional') }}</span>
                    </label>
                    <textarea x-model="notes" rows="3"
                              placeholder="{{ __('messages.ui.order_notes_ph') }}"
                              class="w-full px-3.5 py-3 border border-gray-300 rounded-[6px] text-base focus:outline-none focus:ring-2 focus:ring-line-strong resize-none transition-colors"></textarea>
                </div>
            </div>

            {{-- Hidden form for final submission --}}
            <form id="checkout-form" action="{{ route('checkout.store') }}" method="POST" style="display:none;">
                @csrf
                <template x-for="[key, val] in Object.entries(shippingData)" :key="key">
                    <input type="hidden" :name="key" :value="val ?? ''">
                </template>
                @guest
                <input type="hidden" name="email" :value="email.trim()">
                @endguest
                <input type="hidden" name="payment_method" :value="paymentMethod">
                <input type="hidden" name="customer_notes" :value="notes">
            </form>

            @guest
            <p x-show="currentStep === 3" class="mt-5 p-3 bg-ivory border border-line-strong rounded-sm text-sm text-gray-700">
                {{ __('messages.ui.co_code_notice') }} <strong dir="ltr" x-text="email"></strong>
            </p>
            @endguest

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
                    <span x-text="submitting ? '{{ __('messages.ui.placing_order') }}' : '{{ __('messages.checkout.place_order') }}'"></span>
                </button>

            </div>
        </div>

        {{-- Right Column: Order Summary Sidebar (1/3) --}}
        <div class="w-full lg:w-1/3">
            <div class="card p-6 lg:sticky lg:top-[84px]">
                <h2 class="text-lg font-bold mb-4 text-gray-800 flex items-center gap-2">
                    <i class="fas fa-receipt text-ink"></i>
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
                             class="w-14 h-14 object-cover rounded-sm flex-shrink-0">
                        @else
                        <div class="w-14 h-14 bg-gray-100 rounded-sm flex items-center justify-center flex-shrink-0">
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
                            <p class="text-xs text-gray-500">{{ __('messages.ui.qty') }}: {{ $item->quantity }}</p>
                        </div>

                        {{-- Item Price --}}
                        <div class="text-sm font-bold text-gray-800 flex-shrink-0">
                            {{ money($item->subtotal) }}
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Totals --}}
                <div class="space-y-2 pt-3 border-t border-gray-200">
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>{{ __('messages.cart.subtotal') }}</span>
                        <span>{{ money($cart->subtotal) }}</span>
                    </div>

                    @if($cart->discount > 0)
                    <div class="flex justify-between text-sm text-green-600">
                        <span>{{ __('messages.cart.discount') }}
                            @if($cart->coupon)
                            <span class="text-xs bg-green-100 text-green-700 px-1.5 py-0.5 rounded mr-1">{{ $cart->coupon->code }}</span>
                            @endif
                        </span>
                        <span>- {{ money($cart->discount) }}</span>
                    </div>
                    @endif

                    <div class="flex justify-between text-sm text-gray-600">
                        <span>{{ __('messages.cart.shipping') }}</span>
                        <span class="text-muted-300 text-xs">{{ __('messages.checkout.calculated_next') }}</span>
                    </div>

                    <div class="flex justify-between font-bold text-gray-900 text-base pt-2 border-t border-gray-200">
                        <span>{{ __("messages.cart.total") }}</span>
                        <span class="text-ink">{{ money($cart->total) }}</span>
                    </div>
                </div>

                {{-- Security Badge --}}
                <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-center gap-2 text-xs text-muted-300">
                    <i class="fas fa-lock text-green-500"></i>
                    <span>{{ __('messages.ui.secure_payment') }}</span>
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

    // What was already typed (after an error, or coming back from the code page)
    const previous = @js((object) $previous);

    // Pre-fill from default address if available
    const defaultAddress = {!! $defaultAddressJson !!};

    return {
        currentStep: 1,
        errors: [],
        selectedAddressId: {{ $defaultAddress ? $defaultAddress->id : 'null' }},
        email: previous.email ?? '',
        shippingData: previous.first_name !== undefined ? Object.fromEntries([
            'first_name', 'last_name', 'phone', 'governorate', 'city', 'area', 'street_address',
            'building_number', 'floor_number', 'apartment_number', 'landmark'
        ].map(f => [f, previous[f] ?? ''])) : defaultAddress ? { ...defaultAddress } : {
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
        paymentMethod: @js($paymentMethods).includes(previous.payment_method) ? previous.payment_method : @js($paymentMethods[0] ?? ''),
        notes: previous.customer_notes ?? '',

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
                @guest
                if (!/^\S+@\S+\.\S+$/.test(this.email.trim())) missing.unshift('email');
                @endguest
                if (missing.length > 0) {
                    this.errors = missing;
                    return;
                }
                this.errors = [];
            }
            if (this.currentStep === 2 && !this.paymentMethod) return;
            if (this.currentStep < 3) this.currentStep++;
        },

        prevStep() {
            if (this.currentStep > 1) this.currentStep--;
        }
    }
}
</script>
@endpush
