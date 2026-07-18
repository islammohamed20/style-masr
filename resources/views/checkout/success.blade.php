@extends('layouts.frontend')

@section('title', __('messages.checkout.success_title') . ' - Style Masr')

@section('content')
<div class="container mx-auto px-4 py-12 max-w-3xl">

    {{-- Success Icon & Header --}}
    <div class="text-center mb-10">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
            <i class="fas fa-check-circle text-green-500 text-5xl"></i>
        </div>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ __('messages.checkout.success_title') }}</h1>
        <p class="text-gray-500 text-lg">{{ __('messages.checkout.success_message_customer') }}</p>
        <div class="mt-4 inline-flex items-center gap-2 bg-primary-50 border border-primary-200 text-primary-700 px-5 py-2.5 rounded-full font-semibold">
            <i class="fas fa-hashtag text-sm"></i>
            رقم الطلب: {{ $order->order_number }}
        </div>
    </div>

    {{-- Order Details Card --}}
    <div class="card p-6 mb-6">
        <h2 class="text-lg font-bold text-gray-800 mb-5 pb-4 border-b border-gray-100 flex items-center gap-2">
            <i class="fas fa-receipt text-primary-500"></i>
            {{ __('messages.orders.order_details') }}
        </h2>

        {{-- Order Items --}}
        <div class="space-y-3 mb-5">
            @foreach($order->items as $item)
            <div class="flex items-center gap-4 py-2 border-b border-gray-50 last:border-0">
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-gray-800 text-sm">{{ $item->product_name }}</p>
                    @if($item->variant_details)
                    <p class="text-xs text-gray-500 mt-0.5">{{ is_array($item->variant_details) ? implode(' / ', $item->variant_details) : $item->variant_details }}</p>
                    @endif
                    <p class="text-xs text-gray-400">{{ __('messages.cart.quantity') }}: {{ $item->quantity }}</p>
                </div>
                <p class="font-bold text-gray-800 text-sm flex-shrink-0">{{ number_format($item->subtotal) }} ج.م</p>
            </div>
            @endforeach
        </div>

        {{-- Totals --}}
        <div class="space-y-2 text-sm bg-gray-50 rounded-xl p-4">
            <div class="flex justify-between text-gray-600">
                <span>{{ __('messages.cart.subtotal') }}</span>
                <span>{{ number_format($order->subtotal) }} ج.م</span>
            </div>
            @if($order->discount > 0)
            <div class="flex justify-between text-green-600">
                <span>{{ __('messages.cart.discount') }} @if($order->discount_code)<span class="text-xs bg-green-100 px-1.5 py-0.5 rounded font-mono mr-1">{{ $order->discount_code }}</span>@endif</span>
                <span>- {{ number_format($order->discount) }} ج.م</span>
            </div>
            @endif
            <div class="flex justify-between text-gray-600">
                <span>{{ __('messages.cart.shipping') }}</span>
                <span>{{ number_format($order->shipping_cost) }} ج.م</span>
            </div>
            <div class="flex justify-between font-bold text-gray-900 text-base pt-2 border-t border-gray-200">
                <span>{{ __('messages.checkout.total_paid') }}</span>
                <span class="text-primary-600 text-lg">{{ number_format($order->total) }} ج.م</span>
            </div>
        </div>
    </div>

    {{-- Shipping & Payment Info --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

        {{-- Shipping Address --}}
        <div class="card p-5">
            <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2 text-sm">
                <i class="fas fa-map-marker-alt text-primary-500"></i>
                عنوان {{ __('messages.cart.shipping') }}
            </h3>
            <div class="text-sm text-gray-600 space-y-1" dir="rtl">
                <p class="font-semibold text-gray-800">{{ $order->first_name }} {{ $order->last_name }}</p>
                <p>{{ $order->phone }}</p>
                <p>{{ $order->street_address }}{{ $order->building_number ? '، مبنى ' . $order->building_number : '' }}{{ $order->floor_number ? '، طابق ' . $order->floor_number : '' }}</p>
                <p>{{ $order->area }}، {{ $order->city }}، {{ $order->governorate }}</p>
            </div>
        </div>

        {{-- Payment & Delivery --}}
        <div class="card p-5">
            <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2 text-sm">
                <i class="fas fa-credit-card text-primary-500"></i>
                {{ __('messages.checkout.payment_delivery') }}
            </h3>
            <div class="text-sm text-gray-600 space-y-2">
                <div class="flex items-center gap-2">
                    <i class="fas fa-wallet text-gray-400 text-xs w-4"></i>
                    <span>
                        @php
                            $paymentLabels = [
                                'cod' => 'الدفع عند الاستلام',
                                'paymob' => 'Paymob - بطاقة ائتمان',
                                'fawry' => 'فوري',
                                'card' => 'محفظة إلكترونية',
                            ];
                        @endphp
                        {{ $paymentLabels[$order->payment_method] ?? $order->payment_method }}
                    </span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fas fa-truck text-gray-400 text-xs w-4"></i>
                    <span>
                        @php
                            $cairoGovs = ['القاهرة', 'الجيزة', 'القليوبية'];
                            $deliveryTime = in_array($order->governorate, $cairoGovs) ? '2 – 3 أيام عمل' : '3 – 5 أيام عمل';
                        @endphp
                        التوصيل خلال {{ $deliveryTime }}
                    </span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fas fa-info-circle text-primary-400 text-xs w-4"></i>
                    <span class="text-xs text-gray-400">ستصلك رسالة تأكيد على هاتفك</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Customer Notes --}}
    @if($order->customer_notes)
    <div class="card p-5 mb-6">
        <h3 class="font-semibold text-gray-800 mb-2 flex items-center gap-2 text-sm">
            <i class="fas fa-sticky-note text-primary-500"></i>
            {{ __('messages.orders.customer_notes') }}
        </h3>
        <p class="text-sm text-gray-600">{{ $order->customer_notes }}</p>
    </div>
    @endif

    {{-- Action Buttons --}}
    <div class="flex flex-col sm:flex-row gap-3 justify-center">
        <a href="{{ route('products.index') }}"
           class="btn-primary flex items-center justify-center gap-2 py-3 px-8">
            <i class="fas fa-shopping-bag"></i>
            {{ __('messages.checkout.continue_shopping') }}
        </a>
        <a href="{{ route('orders.show', $order) }}"
           class="btn-secondary flex items-center justify-center gap-2 py-3 px-8">
            <i class="fas fa-box"></i>
            {{ __('messages.orders.track_order') }}
        </a>
    </div>

    {{-- Trust Strip --}}
    <div class="mt-10 flex items-center justify-center gap-6 text-xs text-gray-400">
        <span class="flex items-center gap-1.5">
            <i class="fas fa-shield-alt text-green-500"></i>
            دفع آمن
        </span>
        <span class="flex items-center gap-1.5">
            <i class="fas fa-undo text-blue-500"></i>
            {{ __('messages.product.easy_returns') }}
        </span>
        <span class="flex items-center gap-1.5">
            <i class="fas fa-headset text-primary-500"></i>
            {{ __('messages.home.support') }}
        </span>
    </div>

</div>
@endsection
