@auth
@php
    $canReview = !\App\Models\ProductReview::where("user_id", Auth::id())->where("product_id", $product->id)->exists();
@endphp
@if($canReview)
<div class="mt-6 pt-6 border-t border-gray-100">
    <h4 class="font-bold text-gray-900 mb-3">{{ __('messages.product.write_review') }}</h4>
    <form action="{{ route("reviews.store") }}" method="POST" class="space-y-3">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <input type="hidden" name="order_id" value="{{ $order_id ?? "" }}">

        <div class="flex items-center gap-2 mb-2" x-data="{ rating: 0 }">
            <span class="text-sm text-gray-600 ml-2">{{ __('messages.product.your_rating') }}:</span>
            <div class="flex gap-1">
                <template x-for="i in 5" :key="i">
                    <button type="button" @click="rating = i"
                            class="text-xl transition-colors"
                            :class="i <= rating ? 'text-amber-400' : 'text-gray-200'">
                        <i class="fas fa-star"></i>
                    </button>
                </template>
            </div>
            <input type="hidden" name="rating" x-model="rating" value="0">
        </div>

        <div>
            <textarea name="comment" rows="3" placeholder="{{ __('messages.product.your_review') }}"
                      class="w-full border border-gray-200 rounded-sm px-4 py-3 text-sm focus:border-amber-300 focus:ring-1 focus:ring-amber-200 transition resize-none"
                      required minlength="10"></textarea>
        </div>

        <button type="submit"
                class="bg-ink hover:bg-ink-700 text-paper font-bold px-6 py-2.5 rounded-sm text-sm transition">
            {{ __('messages.product.submit_review') }}
        </button>
    </form>
</div>
@else
<div class="mt-6 pt-6 border-t border-gray-100">
    <p class="text-sm text-muted-300 flex items-center gap-2">
        <i class="fas fa-check-circle text-green-500"></i>
        {{ __('messages.product.already_reviewed') }}
    </p>
</div>
@endif
@else
<div id="review-form" class="mt-6 pt-6 border-t border-line">
    <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:justify-between rounded-sm bg-ivory px-4 py-4">
        <p class="flex items-center gap-2.5 text-sm font-bold text-ink">
            <i class="far fa-star text-base" aria-hidden="true"></i>{{ __('messages.product.login_first_to_review') }}
        </p>
        <a href="{{ route('login', ['return' => '/' . ltrim(request()->path(), '/') . '#reviews']) }}" class="btn-primary !py-2.5 text-sm shrink-0">{{ __('messages.auth.login') }}</a>
    </div>
</div>
@endauth