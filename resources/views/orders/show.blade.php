@extends('layouts.frontend')

@section('title', __('messages.orders.order_details') . ' #' . $order->order_number . ' - ' . config('app.name'))

@section('content')
<div class="py-10 bg-ivory min-h-screen">
    <div class="container-custom">
        <div class="max-w-4xl mx-auto">
            
            <div class="flex items-center gap-4 mb-8">
                <a href="{{ route('orders.index') }}" class="w-10 h-10 rounded-full bg-white shadow-sm flex items-center justify-center text-gray-600 hover:text-ink transition">
                    <i class="fas fa-arrow-right"></i>
                </a>
                <h1 class="text-2xl font-bold text-ink font-poppins">{{ __('messages.orders.order_details') }} #{{ $order->order_number }}</h1>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Order Details & Items -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Order Status -->
                    <div class="card p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h2 class="text-lg font-bold text-gray-900 mb-1">{{ __('messages.orders.status_label') }}</h2>
                                <p class="text-sm text-gray-500"><i class="far fa-clock me-1"></i> {{ __('messages.orders.placed_at') }} {{ $order->created_at->translatedFormat('d M Y, h:i a') }}</p>
                            </div>
                            <span class="px-4 py-2 text-sm font-bold rounded-full 
                                @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                                @elseif($order->status == 'shipped') bg-purple-100 text-purple-800
                                @elseif($order->status == 'delivered') bg-green-100 text-green-800
                                @elseif($order->status == 'cancelled') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800 @endif">
                                @if($order->status == 'pending') {{ __('messages.orders.status_pending') }}
                                @elseif($order->status == 'processing') {{ __('messages.orders.status_processing') }}
                                @elseif($order->status == 'shipped') {{ __('messages.orders.status_shipped') }}
                                @elseif($order->status == 'delivered') {{ __('messages.orders.status_delivered') }}
                                @elseif($order->status == 'cancelled') {{ __('messages.orders.status_cancelled') }}
                                @else {{ $order->status }} @endif
                            </span>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="card p-6">
                        <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-3">{{ __('messages.orders.items') }} ({{ $order->items->sum('quantity') }})</h2>
                        <div class="space-y-4">
                            @foreach($order->items as $item)
                                <div class="flex gap-4 items-center">
                                    <div class="w-20 h-24 bg-gray-100 rounded-sm overflow-hidden flex-shrink-0">
                                        @if($item->product && $item->product->primaryImage)
                                            @php
                                                $imgPath = $item->product->primaryImage->thumbnail_path
                                                    ?: $item->product->primaryImage->image_path;
                                                $imgSrc = str_starts_with($imgPath, 'http')
                                                    ? $imgPath
                                                    : asset('storage/' . ltrim($imgPath, '/'));
                                            @endphp
                                            <img src="{{ $imgSrc }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover" onerror="this.style.display='none'">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-muted-300">
                                                <i class="fas fa-image text-2xl"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-grow">
                                        <h3 class="font-bold text-gray-900 text-sm md:text-base">
                                            @if($item->product)
                                                <a href="{{ route('products.show', $item->product->slug) }}" class="hover:text-ink transition">{{ $item->product_name }}</a>
                                            @else
                                                {{ $item->product_name }}
                                            @endif
                                        </h3>
                                        @if(localized($item->variant, 'name'))
                                            <p class="text-sm text-gray-500 mt-1">{{ __('messages.product.variant') }}: {{ localized($item->variant, 'name') }}</p>
                                        @endif
                                        <div class="flex justify-between items-center mt-2">
                                            <p class="text-sm font-bold text-gray-600">@if($item->variant_label){{ $item->variant_label }} · @endif{{ __('messages.ui.qty') }}: {{ $item->quantity }}</p>
                                            <p class="font-bold text-ink">{{ money($item->price) }}</p>
                                        </div>
                                    </div>
                                </div>
                                @if(!$loop->last)
                                    <hr class="border-gray-100">
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Order Summary & Shipping Info -->
                <div class="space-y-6">
                    <!-- Summary -->
                    <div class="card p-6 bg-gray-50 border border-gray-200 shadow-none">
                        <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-200 pb-3">{{ __('messages.orders.order_summary') }}</h2>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between text-gray-600">
                                <span>{{ __('messages.orders.subtotal') }}</span>
                                <span>{{ money($order->subtotal) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>{{ __('messages.orders.shipping_fee') }}</span>
                                <span>{{ money($order->shipping_cost) }}</span>
                            </div>
                            @if($order->discount > 0)
                            <div class="flex justify-between text-green-600 font-bold">
                                <span>{{ __('messages.cart.discount') }}</span>
                                <span>-{{ money($order->discount) }}</span>
                            </div>
                            @endif
                            <div class="flex justify-between text-gray-600">
                                <span>{{ __('messages.orders.tax') }}</span>
                                <span>{{ money($order->tax) }}</span>
                            </div>
                            <hr class="border-gray-200 my-2">
                            <div class="flex justify-between items-center text-lg font-bold text-ink">
                                <span>{{ __('messages.orders.total_amount') }}</span>
                                <span>{{ money($order->total) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Address -->
                    <div class="card p-6">
                        <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-3">{{ __('messages.orders.shipping_details') }}</h2>
                        <div class="text-sm text-gray-700 space-y-2">
                            <p class="font-bold text-ink"><i class="fas fa-user me-2 text-muted-300"></i> {{ trim($order->shipping_first_name . " " . $order->shipping_last_name) }}</p>
                            <p><i class="fas fa-phone me-2 text-muted-300"></i> <span dir="ltr">{{ $order->shipping_phone }}</span></p>
                            <p class="leading-relaxed"><i class="fas fa-map-marker-alt me-2 text-muted-300"></i> {{ collect([$order->street_address, $order->area, $order->city, $order->governorate])->filter()->implode(', ') }}</p>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="card p-6">
                        <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-3">{{ __('messages.orders.payment_method') }}</h2>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
                                @if(in_array($order->payment_method, ['cod', 'cash_on_delivery']))
                                    <i class="fas fa-money-bill-wave"></i>
                                @else
                                    <i class="fas fa-credit-card"></i>
                                @endif
                            </div>
                            <div>
                                <p class="font-bold text-gray-900">
                                    @if(in_array($order->payment_method, ['cod', 'cash_on_delivery']))
                                        {{ __('messages.orders.cash_on_delivery') }}
                                    @else
                                        {{ __('messages.orders.online_payment') }}
                                    @endif
                                </p>
                                <p class="text-xs text-gray-500 mt-1">{{ __('messages.orders.payment_status') }} 
                                    <span class="font-bold @if($order->payment_status == 'paid') text-green-600 @else text-yellow-700 @endif">
                                        @if($order->payment_status == 'paid') {{ __('messages.orders.paid') }} @else {{ __('messages.orders.unpaid') }} @endif
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection
