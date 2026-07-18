@extends('layouts.frontend')

@section('title', __('messages.orders.my_orders') . ' - ' . config('app.name'))

@section('content')
<div class="py-10 bg-[#FFF9EC] min-h-screen">
    <div class="container-custom">
        <h1 class="text-3xl font-bold mb-8 text-[#1A1A1A] text-center font-poppins">{{ __('messages.orders.my_orders') }}</h1>

        @if(session('success'))
        <div class="mb-6 bg-green-50 text-green-800 p-4 rounded-xl flex items-center gap-3 border border-green-200">
            <i class="fas fa-check-circle text-xl"></i>
            <p class="font-bold">{{ session('success') }}</p>
        </div>
        @endif

        <div class="max-w-4xl mx-auto">
            @if($orders->count() > 0)
                <div class="space-y-6">
                    @foreach($orders as $order)
                        <div class="card p-6 border-t-4 @if($order->status == 'delivered') border-green-500 @elseif($order->status == 'cancelled') border-red-500 @else border-[#C9A84C] @endif hover:shadow-lg transition-shadow">
                            <div class="flex flex-col md:flex-row md:items-center justify-between border-b border-gray-100 pb-4 mb-4 gap-4">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 font-poppins">{{ __('messages.orders.order_number') }} #{{ $order->order_number }}</h3>
                                    <p class="text-sm text-gray-500 mt-1"><i class="far fa-calendar-alt me-1"></i> {{ $order->created_at->translatedFormat('d M Y, h:i a') }}</p>
                                </div>
                                <div class="flex items-center gap-4">
                                    <div class="text-left">
                                        <p class="text-sm text-gray-500">{{ __('messages.orders.total') }}</p>
                                        <p class="text-xl font-bold text-[#1A1A1A]">{{ number_format($order->total_amount) }} ج.م</p>
                                    </div>
                                    <span class="px-3 py-1 text-sm font-bold rounded-full 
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
                            
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                                <div class="flex items-center">
                                    @foreach($order->items->take(4) as $item)
                                        @if($item->product && $item->product->primaryImage)
                                            <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-white shadow-sm -mr-3 first:mr-0 bg-gray-100">
                                                <img src="{{ asset('storage/' . $item->product->primaryImage->thumbnail_path) }}" class="w-full h-full object-cover" alt="صورة المنتج">
                                            </div>
                                        @else
                                            <div class="w-12 h-12 rounded-full border-2 border-white shadow-sm -mr-3 first:mr-0 bg-gray-200 flex items-center justify-center">
                                                <i class="fas fa-box text-gray-400"></i>
                                            </div>
                                        @endif
                                    @endforeach
                                    @if($order->items->count() > 4)
                                        <div class="w-12 h-12 rounded-full border-2 border-white shadow-sm -mr-3 bg-gray-100 flex items-center justify-center text-xs font-bold text-gray-600">
                                            +{{ $order->items->count() - 4 }}
                                        </div>
                                    @endif
                                </div>
                                <a href="{{ route('orders.show', $order) }}" class="btn-outline w-full sm:w-auto text-center text-sm py-2 px-6">{{ __('messages.orders.details') }}</a>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="mt-8">
                    {{ $orders->links() }}
                </div>
            @else
                <div class="card p-12 text-center">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-box-open text-3xl text-gray-400"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-2">{{ __('messages.orders.no_orders') }}</h2>
                    <p class="text-gray-500 mb-6">{{ __('messages.orders.no_orders_desc') }}</p>
                    <a href="{{ route('products.index') }}" class="btn-primary btn-primary-solid inline-block px-8 py-3">تسوقي الآن</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
