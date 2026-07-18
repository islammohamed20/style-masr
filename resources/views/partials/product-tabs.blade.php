{{--
    Product Tabs Partial
    Variables:
    - $product    : Product model (with approvedReviews loaded)
    - $extraClass : Additional CSS classes (e.g. 'lg:hidden mt-6' or 'hidden lg:block')
--}}
<div class="card p-6" x-data="{ activeTab: 'description' }">

    {{-- Tab buttons --}}
    <div class="flex border-b border-gray-200" dir="rtl">
        <button type="button"
                class="px-5 py-3 text-sm font-medium transition-colors duration-200 focus:outline-none"
                :class="activeTab === 'description'
                    ? 'border-b-2 border-primary-500 text-primary-600 font-bold'
                    : 'text-gray-500 hover:text-gray-700 border-b-2 border-transparent'"
                @click="activeTab = 'description'">
            {{ __('messages.product.description') }}
        </button>
        <button type="button"
                class="px-5 py-3 text-sm font-medium transition-colors duration-200 focus:outline-none"
                :class="activeTab === 'reviews'
                    ? 'border-b-2 border-primary-500 text-primary-600 font-bold'
                    : 'text-gray-500 hover:text-gray-700 border-b-2 border-transparent'"
                @click="activeTab = 'reviews'">
            {{ __('messages.product.reviews') }} ({{ $product->approvedReviews->count() }})
        </button>
        <button type="button"
                class="px-5 py-3 text-sm font-medium transition-colors duration-200 focus:outline-none"
                :class="activeTab === 'shipping'
                    ? 'border-b-2 border-primary-500 text-primary-600 font-bold'
                    : 'text-gray-500 hover:text-gray-700 border-b-2 border-transparent'"
                @click="activeTab = 'shipping'">
            {{ __('messages.product.shipping_returns') }}
        </button>
    </div>

    {{-- Tab: {{ __('messages.product.description') }} --}}
    <div x-show="activeTab === 'description'" x-transition class="py-5 text-right text-gray-700" dir="rtl">
        @if(localized($product, 'description'))
            <div class="prose prose-rtl leading-relaxed">
                {!! nl2br(e(localized($product, 'description'))) !!}
            </div>
        @else
            <p class="text-gray-400">{{ __('messages.product.no_description') }}</p>
        @endif

        @if(localized($product, 'material'))
            <div class="mt-4 pt-4 border-t border-gray-100">
                <h4 class="font-semibold text-gray-800 mb-1">{{ __('messages.product.material') }}</h4>
                <p class="text-gray-600">{{ localized($product, 'material') }}</p>
            </div>
        @endif

        @if(localized($product, 'care_instructions'))
            <div class="mt-4 pt-4 border-t border-gray-100">
                <h4 class="font-semibold text-gray-800 mb-1">{{ __('messages.product.care_instructions') }}</h4>
                <p class="text-gray-600">{{ localized($product, 'care_instructions') }}</p>
            </div>
        @endif
    </div>

    {{-- Tab: {{ __('messages.product.reviews') }} --}}
    <div x-show="activeTab === 'reviews'" x-transition class="py-5" dir="rtl">
        @auth
        <a href="#review-form"
           onclick="document.querySelector('[x-data]').__x.$data.activeTab = 'reviews'; document.getElementById('review-form')?.scrollIntoView({behavior:'smooth'})"
           class="inline-flex items-center gap-2 bg-primary-500 hover:bg-primary-600 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition mb-4">
            <i class="fas fa-pen text-xs"></i> {{ __('messages.product.write_review') }}
        </a>
        @else
        <a href="{{ route('login') }}"
           class="inline-flex items-center gap-2 bg-primary-500 hover:bg-primary-600 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition mb-4">
            <i class="fas fa-sign-in-alt text-xs"></i> {{ __('messages.product.login_to_review') }}
        </a>
        @endauth

        @if($product->approvedReviews->isEmpty())
            <p class="text-gray-400 text-center py-6">{{ __('messages.product.no_reviews') }}</p>
        @else
            <div class="space-y-5">
                @foreach($product->approvedReviews as $review)
                <div class="border border-gray-100 rounded-xl p-4 bg-gray-50">
                    <div class="flex items-center justify-between mb-2">
                        <span class="font-semibold text-gray-800">
                            {{ $review->user->name ?? __('messages.product.guest') }}
                        </span>
                        <div class="flex text-primary-400 text-sm gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star{{ $i <= $review->rating ? '' : ' text-gray-300' }}"></i>
                            @endfor
                        </div>
                    </div>
                    @if($review->title)
                        <p class="font-medium text-gray-700 mb-1">{{ $review->title }}</p>
                    @endif
                    @if($review->comment)
                        <p class="text-gray-600 text-sm leading-relaxed">{{ $review->comment }}</p>
                    @endif
                    <p class="text-xs text-gray-400 mt-2">{{ $review->created_at->diffForHumans() }}</p>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Tab: {{ __('messages.product.shipping_returns') }} --}}
    <div x-show="activeTab === 'shipping'" x-transition class="py-5 text-right text-gray-700" dir="rtl">
        <div class="space-y-4">
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0 w-9 h-9 rounded-full bg-primary-50 flex items-center justify-center mt-0.5">
                    <i class="fas fa-truck text-primary-500 text-sm"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800 mb-1">{{ __('messages.product.delivery_times') }}</h4>
                    <p class="text-sm text-gray-600">{{ __('messages.product.delivery_cairo') }}</p>
                    <p class="text-sm text-gray-600">{{ __('messages.product.delivery_other') }}</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0 w-9 h-9 rounded-full bg-primary-50 flex items-center justify-center mt-0.5">
                    <i class="fas fa-tag text-primary-500 text-sm"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800 mb-1">{{ __('messages.product.free_shipping') }}</h4>
                    <p class="text-sm text-gray-600">{{ __('messages.product.free_shipping_amount') }}</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0 w-9 h-9 rounded-full bg-primary-50 flex items-center justify-center mt-0.5">
                    <i class="fas fa-undo text-primary-500 text-sm"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800 mb-1">{{ __('messages.product.return_policy') }}</h4>
                    <p class="text-sm text-gray-600">{{ __('messages.product.return_policy_desc') }}</p>
                </div>
            </div>
        </div>
    </div>

</div>
