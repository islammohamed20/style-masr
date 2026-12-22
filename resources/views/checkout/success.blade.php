@extends('layouts.frontend')

@section('title', __('messages.checkout.success_title') . ' - Style Masr')

@section('body_bg', 'bg-ivory')

@section('content')
<div class="container mx-auto px-4 py-12 max-w-3xl">

    {{-- Success Icon & Header --}}
    <div class="text-center mb-10">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
            <i class="fas fa-check-circle text-green-500 text-5xl"></i>
        </div>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ __('messages.checkout.success_title') }}</h1>
        <p class="text-gray-500 text-lg">{{ __('messages.checkout.success_message_customer') }}</p>
        <div class="mt-4 inline-flex items-center gap-2 bg-ivory border border-line-strong text-ink px-5 py-2.5 rounded-full font-semibold">
            <i class="fas fa-hashtag text-sm"></i>
            {{ __('messages.ui.order_no') }}: {{ $order->order_number }}
        </div>
    </div>

    @if($order->payment_method !== 'cod' && $order->payment_status !== 'paid')
    <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-sm text-sm text-yellow-900" role="alert">
        {{ $order->payment_status === 'failed' ? __('messages.ui.pay_failed_order') : __('messages.ui.pay_waiting') }}
    </div>
    @endif

    @include('partials.set-password')

    {{-- Order Details Card --}}
    <div class="card p-6 mb-6">
        <h2 class="text-lg font-bold text-gray-800 mb-5 pb-4 border-b border-gray-100 flex items-center gap-2">
            <i class="fas fa-receipt text-ink"></i>
            {{ __('messages.orders.order_details') }}
        </h2>

        {{-- Order Items --}}
        <div class="space-y-3 mb-5">
            @foreach($order->items as $item)
            <div class="flex items-center gap-4 py-2 border-b border-gray-50 last:border-0">
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-gray-800 text-sm">{{ $item->product_name }}</p>
                    @if($item->variant_label)
                    <p class="text-xs text-gray-500 mt-0.5">{{ $item->variant_label }}</p>
                    @endif
                    <p class="text-xs text-muted-300">{{ __('messages.cart.quantity') }}: {{ $item->quantity }}</p>
                </div>
                <p class="font-bold text-gray-800 text-sm flex-shrink-0">{{ money($item->subtotal) }}</p>
            </div>
            @endforeach
        </div>

        {{-- Totals --}}
        <div class="space-y-2 text-sm bg-gray-50 rounded-sm p-4">
            <div class="flex justify-between text-gray-600">
                <span>{{ __('messages.cart.subtotal') }}</span>
                <span>{{ money($order->subtotal) }}</span>
            </div>
            @if($order->discount > 0)
            <div class="flex justify-between text-green-600">
                <span>{{ __('messages.cart.discount') }} @if($order->discount_code)<span class="text-xs bg-green-100 px-1.5 py-0.5 rounded font-mono mr-1">{{ $order->discount_code }}</span>@endif</span>
                <span>- {{ money($order->discount) }}</span>
            </div>
            @endif
            <div class="flex justify-between text-gray-600">
                <span>{{ __('messages.cart.shipping') }}</span>
                <span>{{ money($order->shipping_cost) }}</span>
            </div>
            <div class="flex justify-between font-bold text-gray-900 text-base pt-2 border-t border-gray-200">
                <span>{{ __('messages.checkout.total_paid') }}</span>
                <span class="text-ink text-lg">{{ money($order->total) }}</span>
            </div>
        </div>
    </div>

    {{-- Shipping & Payment Info --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

        {{-- Shipping Address --}}
        <div class="card p-5">
            <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2 text-sm">
                <i class="fas fa-map-marker-alt text-ink"></i>
                {{ __('messages.ui.ship_address') }}
            </h3>
            <div class="text-sm text-gray-600 space-y-1">
                <p class="font-semibold text-gray-800">{{ $order->first_name }} {{ $order->last_name }}</p>
                <p>{{ $order->phone }}</p>
                <p>{{ $order->street_address }}{{ $order->building_number ? ', ' . __('messages.ui.building_n') . ' ' . $order->building_number : '' }}{{ $order->floor_number ? ', ' . __('messages.ui.floor_n') . ' ' . $order->floor_number : '' }}</p>
                <p>{{ $order->area }}, {{ $order->city }}, {{ $order->governorate }}</p>
            </div>
        </div>

        {{-- Payment & Delivery --}}
        <div class="card p-5">
            <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2 text-sm">
                <i class="fas fa-credit-card text-ink"></i>
                {{ __('messages.checkout.payment_delivery') }}
            </h3>
            <div class="text-sm text-gray-600 space-y-2">
                <div class="flex items-center gap-2">
                    <i class="fas fa-wallet text-muted-300 text-xs w-4"></i>
                    <span>
                        @php
                            $paymentLabels = [
                                'cod' => __('messages.ui.cod'),
                                'paymob' => __('messages.ui.pay_paymob'),
                                'fawry' => __('messages.ui.fawry'),
                                'card' => __('messages.ui.wallet'),
                            ];
                        @endphp
                        {{ $paymentLabels[$order->payment_method] ?? $order->payment_method }}
                    </span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fas fa-truck text-muted-300 text-xs w-4"></i>
                    <span>
                        @php
                            $cairoGovs = ['القاهرة', 'الجيزة', 'القليوبية'];
                            $deliveryTime = in_array($order->governorate, $cairoGovs) ? '2-3' : '3-5';
                        @endphp
                        {{ __('messages.ui.delivery_in', ['days' => $deliveryTime]) }}
                    </span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fas fa-info-circle text-ink text-xs w-4"></i>
                    <span class="text-xs text-muted-300">{{ __('messages.ui.confirm_sms') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Customer Notes --}}
    @if($order->customer_notes)
    <div class="card p-5 mb-6">
        <h3 class="font-semibold text-gray-800 mb-2 flex items-center gap-2 text-sm">
            <i class="fas fa-sticky-note text-ink"></i>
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
    <div class="mt-10 flex items-center justify-center gap-6 text-xs text-muted-300">
        <span class="flex items-center gap-1.5">
            <i class="fas fa-shield-alt text-green-500"></i>
            {{ __('messages.ui.secure_payment') }}
        </span>
        <span class="flex items-center gap-1.5">
            <i class="fas fa-undo text-blue-500"></i>
            {{ __('messages.product.easy_returns') }}
        </span>
        <span class="flex items-center gap-1.5">
            <i class="fas fa-headset text-ink"></i>
            {{ __('messages.home.support') }}
        </span>
    </div>

</div>
@endsection
