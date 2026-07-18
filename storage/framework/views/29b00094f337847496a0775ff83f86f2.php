<?php $__env->startSection('title', __('messages.cart.title') . ' - Style Masr'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-8">

    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900"><?php echo e(__('messages.cart.title')); ?></h1>
        <?php if(isset($cart) && $cart->items->count()): ?>
        <p class="text-sm text-gray-500 mt-1"><?php echo e($cart->items->count()); ?> <?php echo e($cart->items->count() == 1 ? 'منتج' : __('messages.cart.item_count_plural')); ?> <?php echo e(__('messages.cart.in_cart')); ?></p>
        <?php endif; ?>
    </div>

    <?php if(isset($cart) && $cart->items->count()): ?>
    <?php
        $attrValueMap = \Illuminate\Support\Facades\Cache::remember('cart_attr_values_map', 3600, function () {
            return \App\Models\AttributeValue::query()->pluck('value_ar', 'id')->toArray();
        });
    ?>

    
    <div class="flex flex-col lg:flex-row gap-6 items-start">

        
        <div class="w-full lg:w-2/3 space-y-4">

            <?php $__currentLoopData = $cart->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $isShein = $item->is_shein ?? false;
                $variantOptions = collect($item->product?->activeVariants ?? [])->map(function ($variant) use ($attrValueMap) {
                    $labels = [];
                    foreach (($variant->attributes ?? []) as $valueId) {
                        if (isset($attrValueMap[$valueId])) {
                            $labels[] = $attrValueMap[$valueId];
                        }
                    }
                    return [
                        'id' => $variant->id,
                        'name' => localized($variant, 'name') ?: '',
                        'stock' => (int) $variant->stock_quantity,
                        'labels' => $labels,
                    ];
                })->values();
            ?>
            
            <div class="relative overflow-hidden rounded-2xl"
                 x-data="{ swipeOffset: 0, swiping: false, startX: 0 }"
                 @touchstart="startX = $event.touches[0].clientX; swiping = true"
                 @touchmove.prevent="if(swiping) { let diff = startX - $event.touches[0].clientX; swipeOffset = Math.max(0, Math.min(80, diff)); }"
                 @touchend="if(swipeOffset > 40) { swipeOffset = 80 } else { swipeOffset = 0 }; swiping = false">

                
                <div class="absolute inset-y-0 start-0 w-20 bg-red-500 flex items-center justify-center rounded-l-2xl"
                     :style="'opacity: ' + (swipeOffset / 80)">
                    <form action="<?php echo e(route('cart.remove', $item)); ?>" method="POST" id="swipe-delete-form-<?php echo e($item->id); ?>">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit"
                                class="w-full h-full flex flex-col items-center justify-center gap-1 text-white"
                                title="<?php echo e(__('messages.cart.remove')); ?>">
                            <i class="fas fa-trash-alt text-xl"></i>
                            <span class="text-xs font-medium"><?php echo e(__('messages.cart.remove')); ?></span>
                        </button>
                    </form>
                </div>

                
                <div :style="'transform: translateX(-' + swipeOffset + 'px); transition: ' + (swiping ? 'none' : 'transform 0.3s ease')"
                     class="relative z-10">
                    <div class="card p-4"
                        id="cart-item-<?php echo e($item->id); ?>"
                        data-item-id="<?php echo e($item->id); ?>"
                        data-product-id="<?php echo e($item->product_id); ?>"
                        data-current-variant-id="<?php echo e($item->variant_id); ?>"
                        data-variants='<?php echo json_encode($variantOptions, 15, 512) ?>'>
                        <div class="flex gap-4 items-start">

                            
                            <div class="shrink-0">
                                <?php if($isShein): ?>
                                <a href="<?php echo e($item->shein_url ?? '#'); ?>" target="_blank" rel="noopener noreferrer">
                                    <img
                                        src="<?php echo e($item->shein_image); ?>"
                                        alt="<?php echo e($item->shein_name ?? 'منتج شي إن'); ?>"
                                        loading="lazy"
                                        decoding="async"
                                        class="w-24 h-24 rounded-xl object-cover border border-gray-100"
                                    >
                                </a>
                                <?php elseif($item->product && $item->product->primaryImage): ?>
                                <?php
                                    $imgPath = $item->product->primaryImage->thumbnail_path ?? $item->product->primaryImage->image_path;
                                    $imgUrl = str_starts_with($imgPath, 'http') ? $imgPath : asset('storage/' . $imgPath);
                                ?>
                                <a href="<?php echo e(route('products.show', $item->product->slug ?? '#')); ?>">
                                    <img
                                        src="<?php echo e($imgUrl); ?>"
                                        alt="<?php echo e(localized($item->product, 'name') ?? 'منتج'); ?>"
                                        loading="lazy"
                                        decoding="async"
                                        class="w-24 h-24 rounded-xl object-cover border border-gray-100"
                                    >
                                </a>
                                <?php else: ?>
                                <div class="w-24 h-24 rounded-xl bg-gray-100 flex items-center justify-center border border-gray-100">
                                    <i class="fas fa-image text-gray-300 text-2xl"></i>
                                </div>
                                <?php endif; ?>
                            </div>

                            
                            <div class="flex-1 min-w-0">
                                <?php if($isShein): ?>
                                <span class="inline-block bg-gradient-to-r from-orange-500 to-pink-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full mb-1">
                                    شي إن
                                </span>
                                <?php if($item->shein_color): ?>
                                <span class="inline-block bg-gray-100 text-gray-700 text-[10px] font-semibold px-2 py-0.5 rounded-full mb-1">
                                    <?php echo e($item->shein_color); ?>

                                </span>
                                <?php endif; ?>
                                <?php endif; ?>
                                <div class="flex items-start justify-between gap-2">

                                    
                                    <div class="flex-1 min-w-0">
                                        <?php if($isShein): ?>
                                        <a href="<?php echo e($item->shein_url ?? '#'); ?>" target="_blank" rel="noopener noreferrer"
                                           class="font-semibold text-gray-900 hover:text-primary-600 transition line-clamp-2 leading-snug">
                                            <?php echo e($item->shein_name ?? 'منتج شي إن'); ?>

                                        </a>
                                        <?php else: ?>
                                        <a href="<?php echo e(route('products.show', $item->product->slug ?? '#')); ?>"
                                           class="font-semibold text-gray-900 hover:text-primary-600 transition line-clamp-2 leading-snug">
                                            <?php echo e(localized($item->product, 'name') ?? 'منتج'); ?>

                                        </a>
                                        <?php endif; ?>
                                        <?php if(!$isShein && $item->variant): ?>
                                        <?php
                                            $variantLabels = [];
                                            foreach (($item->variant->attributes ?? []) as $valueId) {
                                                if (isset($attrValueMap[$valueId])) {
                                                    $variantLabels[] = $attrValueMap[$valueId];
                                                }
                                            }
                                        ?>
                                        <p class="text-sm text-gray-500 mt-1">
                                            <span class="inline-flex items-center gap-1">
                                                <i class="fas fa-tag text-xs text-gray-400"></i>
                                                <?php echo e(localized($item->variant, 'name') ?? ''); ?>

                                            </span>
                                        </p>
                                        <?php if(!empty($variantLabels)): ?>
                                        <div class="mt-1 flex flex-wrap gap-1.5">
                                            <?php $__currentLoopData = $variantLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="px-2 py-0.5 text-[11px] rounded-full bg-gray-100 text-gray-600"><?php echo e($label); ?></span>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                        <?php endif; ?>
                                        <?php endif; ?>
                                        
                                        <?php if(!$isShein && !$item->variant && ($item->shein_color || $item->shein_size)): ?>
                                        <div class="mt-1 flex flex-wrap gap-1.5">
                                            <?php if($item->shein_color): ?>
                                            <span class="px-2 py-0.5 text-[11px] rounded-full bg-gray-100 text-gray-600">اللون: <?php echo e($item->shein_color); ?></span>
                                            <?php endif; ?>
                                            <?php if($item->shein_size): ?>
                                            <span class="px-2 py-0.5 text-[11px] rounded-full bg-gray-100 text-gray-600">المقاس: <?php echo e($item->shein_size); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>

                                    
                                    <form action="<?php echo e(route('cart.remove', $item)); ?>" method="POST"
                                          onsubmit="return confirm('هل تريد ' + __('messages.cart.coupon_remove') + ' هذا المنتج من السلة؟');"
                                          class="shrink-0">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit"
                                                title="<?php echo e(__('messages.cart.remove')); ?>"
                                                class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-500 hover:bg-red-50 transition">
                                            <i class="fas fa-trash-alt text-sm"></i>
                                        </button>
                                    </form>
                                </div>

                                
                                <div class="flex flex-wrap items-center gap-x-6 gap-y-2 mt-3">

                                    
                                    <div class="text-sm text-gray-500">
                                        <span class="text-xs text-gray-400 block"><?php echo e(__('messages.cart.unit_price')); ?></span>
                                        <?php if($isShein): ?>
                                        <span class="font-medium text-gray-700"><?php echo e(number_format($item->price, 2)); ?> USD</span>
                                        <?php else: ?>
                                        <span class="font-medium text-gray-700"><?php echo e(number_format($item->price)); ?> ج.م</span>
                                        <?php endif; ?>
                                    </div>

                                    
                                    <?php if(!$isShein): ?>
                                    <div class="text-sm text-gray-500"
                                         x-data="{ qty: <?php echo e($item->quantity); ?>, loading: false }">
                                        <span class="text-xs text-gray-400 block mb-1"><?php echo e(__('messages.cart.quantity')); ?></span>
                                        <div class="flex items-center gap-2">
                                            <button type="button"
                                                    @click="if(qty > 1) { qty--; updateQty(<?php echo e($item->id); ?>, qty, $el) }"
                                                    :disabled="loading || qty <= 1"
                                                    class="w-8 h-8 rounded-lg border border-gray-200 flex items-center justify-center text-gray-600 hover:border-primary-500 hover:text-primary-600 transition disabled:opacity-40 disabled:cursor-not-allowed font-bold">
                                                -
                                            </button>
                                            <span x-text="qty" class="w-8 text-center font-semibold text-gray-800"></span>
                                            <button type="button"
                                                    @click="qty++; updateQty(<?php echo e($item->id); ?>, qty, $el)"
                                                    :disabled="loading"
                                                    class="w-8 h-8 rounded-lg border border-gray-200 flex items-center justify-center text-gray-600 hover:border-primary-500 hover:text-primary-600 transition disabled:opacity-40 font-bold">
                                                +
                                            </button>
                                            <span x-show="loading" class="text-xs text-gray-400">
                                                <i class="fas fa-spinner fa-spin"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <?php else: ?>
                                    
                                    <div class="text-sm text-gray-500">
                                        <span class="text-xs text-gray-400 block mb-1"><?php echo e(__('messages.cart.quantity')); ?></span>
                                        <span class="px-3 py-1 bg-gray-100 rounded-lg font-semibold text-gray-800"><?php echo e($item->quantity); ?></span>
                                    </div>
                                    <?php endif; ?>

                                    
                                    <div class="text-sm me-auto">
                                        <span class="text-xs text-gray-400 block"><?php echo e(__('messages.cart.total')); ?></span>
                                        <?php if($isShein): ?>
                                        <span data-item-subtotal="<?php echo e($item->id); ?>"
                                              class="font-bold text-primary-600 text-base"><?php echo e(number_format($item->subtotal, 2)); ?> USD</span>
                                        <?php else: ?>
                                        <span data-item-subtotal="<?php echo e($item->id); ?>"
                                              class="font-bold text-primary-600 text-base"><?php echo e(number_format($item->subtotal)); ?> ج.م</span>
                                        <?php endif; ?>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                

            </div>
            
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            
            <div class="pt-2">
                <a href="<?php echo e(route('products.index')); ?>"
                   class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-primary-600 transition">
                    <i class="fas fa-arrow-right text-xs"></i>
                    <?php echo e(__('messages.cart.continue_shopping')); ?>

                </a>
            </div>

        </div>
        

        
        <div class="w-full lg:w-1/3">
            <div class="card p-6 lg:sticky lg:top-24">

                <h2 class="text-lg font-bold text-gray-900 mb-5 pb-4 border-b border-gray-100"><?php echo e(__('messages.cart.order_summary')); ?></h2>

                
                <div class="space-y-3 text-sm">
                    <?php
                        $localItems = $cart->items->where('is_shein', false);
                        $sheinItems = $cart->items->where('is_shein', true);
                        $localSubtotal = $localItems->sum('subtotal');
                        $sheinSubtotal = $sheinItems->sum('subtotal');
                    ?>

                    
                    <?php if($localItems->count() > 0): ?>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">منتجات Style Masr</span>
                        <span class="font-medium text-gray-800"><?php echo e(number_format($localSubtotal)); ?> ج.م</span>
                    </div>
                    <?php endif; ?>

                    
                    <?php if($sheinItems->count() > 0): ?>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">منتجات شي إن</span>
                        <span class="font-medium text-gray-800"><?php echo e(number_format($sheinSubtotal, 2)); ?> USD</span>
                    </div>
                    <?php endif; ?>

                    
                    <div class="flex items-center justify-between border-t border-gray-100 pt-2">
                        <span class="text-gray-600"><?php echo e(__('messages.cart.subtotal')); ?></span>
                        <div class="text-left">
                            <?php if($localItems->count() > 0): ?>
                            <div class="font-medium text-gray-800"><?php echo e(number_format($localSubtotal)); ?> ج.م</div>
                            <?php endif; ?>
                            <?php if($sheinItems->count() > 0): ?>
                            <div class="font-medium text-gray-800"><?php echo e(number_format($sheinSubtotal, 2)); ?> USD</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    
                    <div id="discount-row" class="flex items-center justify-between text-green-600 <?php echo e($cart->discount > 0 ? '' : 'hidden'); ?>">
                        <span class="flex items-center gap-1">
                            <i class="fas fa-tag text-xs"></i>
                            <?php echo e(__('messages.cart.coupon_discount')); ?>

                            <?php if($cart->coupon): ?>
                            <span class="text-xs bg-green-100 text-green-700 px-1.5 py-0.5 rounded font-mono"><?php echo e($cart->coupon->code); ?></span>
                            <?php endif; ?>
                        </span>
                        <span data-cart-discount class="font-medium">- <?php echo e(number_format($cart->discount)); ?> ج.م</span>
                    </div>

                    
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600"><?php echo e(__('messages.cart.shipping')); ?></span>
                        <span class="text-gray-500 text-xs"><?php echo e(__('messages.cart.calculated_at_checkout')); ?></span>
                    </div>

                    
                    <div class="border-t border-gray-100 pt-3 mt-1">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-gray-900 text-base"><?php echo e(__('messages.cart.total')); ?></span>
                            <div class="text-left">
                                <?php if($localItems->count() > 0): ?>
                                <span data-cart-total-egp class="font-bold text-primary-600 text-xl"><?php echo e(number_format($cart->total)); ?> ج.م</span>
                                <?php endif; ?>
                                <?php if($sheinItems->count() > 0): ?>
                                <div class="font-bold text-orange-600 text-lg"><?php echo e(number_format($sheinSubtotal, 2)); ?> USD</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                </div>

                
                <div x-data="couponApp()" class="mt-5 pt-4 border-t border-gray-100">
                    <p class="text-sm font-semibold text-gray-700 mb-2"><?php echo e(__('messages.cart.coupon_placeholder')); ?></p>
                    <div class="flex gap-2">
                        <input type="text" x-model="code" placeholder="<?php echo e(__('messages.cart.coupon_placeholder')); ?>"
                               class="input-field flex-1 text-sm py-2 font-mono uppercase"
                               :disabled="loading || applied"
                               @keydown.enter.prevent="applyCoupon()">
                        <button type="button" @click="applied ? removeCoupon() : applyCoupon()"
                                :disabled="loading || (!applied && !code.trim())"
                                class="text-sm py-2 px-4 rounded-xl font-semibold transition disabled:opacity-40"
                                :class="applied ? 'bg-red-100 text-red-600 hover:bg-red-200' : 'btn-primary'">
                            <span x-show="loading"><i class="fas fa-spinner fa-spin"></i></span>
                            <span x-show="!loading" x-text="applied ? __('messages.cart.coupon_remove') : 'تطبيق'"></span>
                        </button>
                    </div>
                    <p x-show="message" x-text="message" class="text-xs mt-1.5"
                       :class="success ? 'text-green-600' : 'text-red-500'"></p>
                </div>

                
                <div class="mt-5">
                    <a href="<?php echo e(route('checkout.index')); ?>"
                       class="btn-primary w-full block text-center text-base py-3">
                        <i class="fas fa-lock text-sm me-2"></i>
                        <?php echo e(__('messages.cart.checkout')); ?>

                    </a>
                </div>

                
                <div class="mt-3 text-center">
                    <form action="<?php echo e(route('cart.clear')); ?>" method="POST" onsubmit="return confirm('هل تريد ' + __('messages.cart.clear_cart') + ' بالكامل؟');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="text-xs text-gray-400 hover:text-red-500 transition underline">
                            <?php echo e(__('messages.cart.clear_cart')); ?>

                        </button>
                    </form>
                </div>

                
                <div class="mt-4 flex items-center justify-center gap-4 text-xs text-gray-400">
                    <span class="flex items-center gap-1">
                        <i class="fas fa-shield-alt text-green-500"></i>
                        <?php echo e(__('messages.cart.secure_payment')); ?>

                    </span>
                    <span class="flex items-center gap-1">
                        <i class="fas fa-undo text-blue-500"></i>
                        <?php echo e(__('messages.cart.easy_return')); ?>

                    </span>
                    <span class="flex items-center gap-1">
                        <i class="fas fa-truck text-primary-500"></i>
                        <?php echo e(__('messages.cart.fast_shipping')); ?>

                    </span>
                </div>

            </div>
        </div>
        

    </div>

    <div id="variant-picker-modal"
         class="p-4"
         style="position: fixed; inset: 0; z-index: 99999; display: none; align-items: center; justify-content: center;">
        <div onclick="closeVariantPicker()" style="position:absolute; inset:0; background: rgba(0,0,0,.45);"></div>
        <div class="relative rounded-2xl bg-white shadow-2xl p-5" style="width: min(520px, 92vw); max-height: 86vh; overflow: auto;">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-bold text-gray-900">اختيار المتغير</h3>
                <button type="button" onclick="closeVariantPicker()" class="w-8 h-8 rounded-lg hover:bg-gray-100 text-gray-500">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <p class="text-sm text-gray-500 mb-3">اختاري اللون/المقاس قبل إضافة قطعة جديدة.</p>
            <div id="variant-picker-options" class="space-y-2 max-h-72 overflow-auto"></div>
        </div>
    </div>

    <form id="variant-add-form" method="POST" action="<?php echo e(route('cart.add')); ?>" class="hidden">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="product_id" id="variant-add-product-id">
        <input type="hidden" name="variant_id" id="variant-add-variant-id">
        <input type="hidden" name="quantity" value="1">
    </form>

    <?php else: ?>

    
    <div class="bg-white rounded-2xl shadow-soft p-12 text-center max-w-md mx-auto">
        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-shopping-cart text-gray-300 text-4xl"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2"><?php echo e(__('messages.cart.empty')); ?></h3>
        <p class="text-gray-500 mb-8">لم تقومي بإضافة أي منتج بعد.<br>اكتشفي أحدث تشكيلاتنا!</p>
        <a href="<?php echo e(route('products.index')); ?>" class="btn-primary inline-block">
            <i class="fas fa-shopping-bag me-2"></i>
            <?php echo e(__('messages.cart.shop_now')); ?>

        </a>
    </div>

    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function couponApp() {
    return {
        code: '',
        loading: false,
        applied: <?php echo e($cart->coupon_id ? 'true' : 'false'); ?>,
        message: '',
        success: false,
        applyCoupon() {
            if (!this.code.trim()) return;
            this.loading = true;
            this.message = '';
            fetch('/cart/coupon', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ code: this.code })
            })
            .then(r => r.json())
            .then(data => {
                this.loading = false;
                this.success = data.success;
                this.message = data.message;
                if (data.success) {
                    this.applied = true;
                    document.querySelectorAll('[data-cart-subtotal]').forEach(el => el.textContent = data.subtotal_formatted);
                    document.querySelectorAll('[data-cart-total-egp]').forEach(el => el.textContent = data.total_formatted);
                    document.querySelectorAll('[data-cart-discount]').forEach(el => el.textContent = '- ' + data.discount_formatted);
                    const discountRow = document.getElementById('discount-row');
                    if (discountRow) discountRow.classList.remove('hidden');
                }
            })
            .catch(() => {
                this.loading = false;
                this.message = 'حدث خطأ، حاول مرة أخرى';
                this.success = false;
            });
        },
        removeCoupon() {
            this.loading = true;
            fetch('/cart/coupon', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(r => r.json())
            .then(data => {
                this.loading = false;
                this.applied = false;
                this.code = '';
                this.message = '';
                document.querySelectorAll('[data-cart-total-egp]').forEach(el => el.textContent = data.total_formatted);
                document.querySelectorAll('[data-cart-subtotal]').forEach(el => el.textContent = data.subtotal_formatted);
                document.querySelectorAll('[data-cart-discount]').forEach(el => el.textContent = '0 ج.م');
                const discountRow = document.getElementById('discount-row');
                if (discountRow) discountRow.classList.add('hidden');
            })
            .catch(() => {
                this.loading = false;
            });
        }
    }
}
</script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
let variantPickerState = null;

function closeVariantPicker() {
    const modal = document.getElementById('variant-picker-modal');
    modal.style.display = 'none';
    document.body.style.overflow = '';
    variantPickerState = null;
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeVariantPicker();
    }
});

function renderVariantOptions() {
    const wrap = document.getElementById('variant-picker-options');
    if (!wrap || !variantPickerState) return;

    wrap.replaceChildren();
    const usableVariants = (variantPickerState.variants || []).filter(v => Number(v.stock || 0) > 0);

    if (!usableVariants.length) {
        const empty = document.createElement('div');
        empty.className = 'rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700';
        empty.textContent = 'لا توجد متغيرات متاحة حالياً لهذا المنتج.';
        wrap.appendChild(empty);
        return;
    }

    usableVariants.forEach((variant) => {
        const isCurrent = Number(variant.id) === Number(variantPickerState.currentVariantId);
        const labels = Array.isArray(variant.labels) ? variant.labels.join(' - ') : '';

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = `w-full text-start rounded-xl border px-3 py-2 transition ${isCurrent ? 'border-primary-500 bg-primary-50' : 'border-gray-200 hover:border-primary-300'}`;

        const row = document.createElement('div');
        row.className = 'flex items-center justify-between gap-2';

        const info = document.createElement('div');
        const name = document.createElement('div');
        name.className = 'text-sm font-semibold text-gray-800';
        name.textContent = variant.name || 'متغير';
        info.appendChild(name);

        if (labels) {
            const labelsNode = document.createElement('div');
            labelsNode.className = 'text-xs text-gray-500 mt-0.5';
            labelsNode.textContent = labels;
            info.appendChild(labelsNode);
        }

        row.appendChild(info);

        if (isCurrent) {
            const current = document.createElement('span');
            current.className = 'text-xs text-primary-600 font-bold';
            current.textContent = 'الحالي';
            row.appendChild(current);
        }

        btn.appendChild(row);
        btn.addEventListener('click', () => applyVariantSelection(variant));
        wrap.appendChild(btn);
    });
}

function applyVariantSelection(variant) {
    if (!variantPickerState) return;

    if (Number(variant.id) === Number(variantPickerState.currentVariantId)) {
        updateQty(variantPickerState.itemId, variantPickerState.currentQty + 1, variantPickerState.triggerEl);
        closeVariantPicker();
        return;
    }

    document.getElementById('variant-add-product-id').value = variantPickerState.productId;
    document.getElementById('variant-add-variant-id').value = variant.id;
    document.getElementById('variant-add-form').submit();
}

function updateQty(itemId, qty, triggerEl) {
    // Find the Alpine component root from the trigger element
    const stepperRoot = triggerEl ? triggerEl.closest('[x-data]') : null;
    if (stepperRoot && stepperRoot._x_dataStack) {
        stepperRoot._x_dataStack[0].loading = true;
    }

    fetch(`/cart/${itemId}`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ quantity: qty })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            // Update cart summary totals
            document.querySelectorAll('[data-cart-subtotal]').forEach(el => el.textContent = data.subtotal_formatted);
            document.querySelectorAll('[data-cart-total-egp]').forEach(el => el.textContent = data.total_formatted);
            document.querySelectorAll('[data-cart-discount]').forEach(el => el.textContent = '- ' + data.discount_formatted);

            // Update individual item subtotal
            const itemSubtotal = document.querySelector(`[data-item-subtotal="${itemId}"]`);
            if (itemSubtotal) itemSubtotal.textContent = data.item_subtotal_formatted;

            document.dispatchEvent(new CustomEvent('cart-updated'));
        }
    })
    .catch(console.error)
    .finally(() => {
        if (stepperRoot && stepperRoot._x_dataStack) {
            stepperRoot._x_dataStack[0].loading = false;
        }
    });
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/style-masr/resources/views/cart/index.blade.php ENDPATH**/ ?>