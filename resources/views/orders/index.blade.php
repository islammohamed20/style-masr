@extends('layouts.frontend')

@section('title', __('messages.orders.my_orders') . ' - ' . config('app.name'))

@push('styles')
<style>
.order-card { transition: transform .2s, box-shadow .2s; }
.order-card:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(0,0,0,.08); }
.order-status-dot { width: 10px; height: 10px; border-radius: 9999px; display: inline-block; }
.product-thumb { transition: transform .25s; }
.order-card:hover .product-thumb { transform: scale(1.06); }
</style>
@endpush

@section('content')
<div class="py-10 bg-ivory min-h-screen">
    <div class="container-custom">
        <div class="flex items-center justify-center gap-3 mb-8">
            <div class="w-11 h-11 rounded-full bg-ink/10 flex items-center justify-center text-ink">
                <i class="fas fa-box-open text-xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-ink font-poppins">{{ __('messages.orders.my_orders') }}</h1>
        </div>

        @if(session('success'))
        <div class="mb-6 max-w-4xl mx-auto bg-green-50 text-green-800 p-4 rounded-sm flex items-center gap-3 border border-green-200">
            <i class="fas fa-check-circle text-xl"></i>
            <p class="font-bold">{{ session('success') }}</p>
        </div>
        @endif

        <div class="max-w-4xl mx-auto">
            @if($orders->count() > 0)
                <div class="space-y-5">
                    @foreach($orders as $order)
                        @php
                            $statusColor = match($order->status) {
                                'pending'   => 'bg-yellow-100 text-yellow-800',
                                'processing'=> 'bg-blue-100 text-blue-800',
                                'shipped'   => 'bg-purple-100 text-purple-800',
                                'delivered' => 'bg-green-100 text-green-800',
                                'cancelled' => 'bg-red-100 text-red-800',
                                default     => 'bg-gray-100 text-gray-800',
                            };
                            $borderColor = match($order->status) {
                                'delivered' => 'border-green-500',
                                'cancelled' => 'border-red-500',
                                default     => 'border-ink',
                            };
                            $dotColor = match($order->status) {
                                'pending'   => 'bg-yellow-500',
                                'processing'=> 'bg-blue-500',
                                'shipped'   => 'bg-purple-500',
                                'delivered' => 'bg-green-500',
                                'cancelled' => 'bg-red-500',
                                default     => 'bg-gray-400',
                            };
                        @endphp
                        <a href="{{ route('orders.show', $order) }}"
                           class="order-card card p-5 sm:p-6 border-t-4 {{ $borderColor }} block hover:shadow-lg">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-100 pb-4 mb-4">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="order-status-dot {{ $dotColor }} flex-shrink-0"></span>
                                    <div class="flex items-center -space-x-2 flex-shrink-0">
                                        @foreach($order->items->take(4) as $item)
                                            @if($item->product && $item->product->primaryImage)
                                                @php
                                                    $imgPath = $item->product->primaryImage->thumbnail_path
                                                        ?: $item->product->primaryImage->image_path;
                                                    $imgSrc = str_starts_with($imgPath, 'http')
                                                        ? $imgPath
                                                        : asset('storage/' . ltrim($imgPath, '/'));
                                                @endphp
                                                <div class="product-thumb w-12 h-12 rounded-full overflow-hidden border-2 border-white shadow-sm bg-gray-100">
                                                    <img src="{{ $imgSrc }}" class="w-full h-full object-cover" alt="{{ $item->product_name }}" onerror="this.style.display='none'">
                                                </div>
                                            @else
                                                <div class="w-12 h-12 rounded-full border-2 border-white shadow-sm bg-gray-200 flex items-center justify-center">
                                                    <i class="fas fa-box text-muted-300"></i>
                                                </div>
                                            @endif
                                        @endforeach
                                        @if($order->items->count() > 4)
                                            <div class="w-12 h-12 rounded-full border-2 border-white shadow-sm bg-gray-100 flex items-center justify-center text-xs font-bold text-gray-600">
                                                +{{ $order->items->count() - 4 }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="text-lg font-bold text-gray-900 font-poppins truncate">
                                            #{{ $order->order_number }}
                                        </h3>
                                        <p class="text-sm text-gray-500 mt-0.5">
                                            <i class="far fa-calendar-alt me-1"></i>
                                            {{ $order->created_at->translatedFormat('d M Y, h:i a') }}
                                        </p>
                                        <p class="text-xs text-muted-300 mt-0.5">
                                            {{ $order->items->sum('quantity') }} {{ $order->items->sum('quantity') == 1 ? __('messages.ui.one_item') : __('messages.cart.item_count_plural') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 sm:gap-4 flex-shrink-0">
                                    <div class="text-left">
                                        <p class="text-xs text-gray-500">{{ __('messages.orders.total') }}</p>
                                        <p class="text-xl font-bold text-ink">{{ money($order->total) }}</p>
                                    </div>
                                    <span class="px-3 py-1.5 text-sm font-bold rounded-full {{ $statusColor }} whitespace-nowrap">
                                        @if($order->status == 'pending') {{ __('messages.orders.status_pending') }}
                                        @elseif($order->status == 'processing') {{ __('messages.orders.status_processing') }}
                                        @elseif($order->status == 'shipped') {{ __('messages.orders.status_shipped') }}
                                        @elseif($order->status == 'delivered') {{ __('messages.orders.status_delivered') }}
                                        @elseif($order->status == 'cancelled') {{ __('messages.orders.status_cancelled') }}
                                        @else {{ $order->status }} @endif
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-4">
                                <span class="text-sm text-gray-500 truncate">
                                    {{ $order->items->first()->product_name ?? '' }}
                                    @if($order->items->count() > 1)
                                        <span class="text-muted-300"> +{{ $order->items->count() - 1 }}</span>
                                    @endif
                                </span>
                                <span class="btn-outline text-sm py-2 px-5 whitespace-nowrap flex-shrink-0">
                                    {{ __('messages.orders.details') }}
                                    <i class="fas fa-chevron-left mr-1 text-xs opacity-60"></i>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $orders->links() }}
                </div>
            @else
                <div class="card p-12 text-center">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-box-open text-3xl text-muted-300"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-2">{{ __('messages.orders.no_orders') }}</h2>
                    <p class="text-gray-500 mb-6">{{ __('messages.orders.no_orders_desc') }}</p>
                    <a href="{{ route('products.index') }}" class="btn-primary btn-primary-solid inline-block px-8 py-3">{{ __('messages.ui.shop_now') }}</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
