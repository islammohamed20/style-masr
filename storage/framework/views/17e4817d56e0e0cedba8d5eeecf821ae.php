
<div class="group relative bg-white rounded-2xl overflow-hidden shadow-soft hover:shadow-hover transition-all duration-300 border border-gray-50 flex flex-col">

    
    <a href="<?php echo e(route('products.show', $product->slug)); ?>" class="block relative overflow-hidden flex-shrink-0">
        <?php if($product->primaryImage): ?>
        <?php
            $imagePath = $product->primaryImage->thumbnail_path ?? $product->primaryImage->image_path;
            $imageUrl = str_starts_with($imagePath, 'http') ? $imagePath : asset('storage/' . $imagePath);
        ?>
        <img src="<?php echo e($imageUrl); ?>"
             alt="<?php echo e(localized($product, 'name')); ?>" loading="lazy"
             class="w-full h-48 md:h-60 object-cover group-hover:scale-105 transition duration-500">
        <?php else: ?>
        <div class="w-full h-48 md:h-60 bg-gradient-to-br from-gray-100 to-gray-200 flex flex-col items-center justify-center text-gray-300">
            <i class="fas fa-image text-4xl mb-2"></i>
            <span class="text-xs"><?php echo e(__('messages.products.no_image')); ?></span>
        </div>
        <?php endif; ?>

        
        <div class="absolute top-2 right-2 flex flex-col gap-1">
            <?php if(isset($badge) && $badge === 'new'): ?>
                <span class="bg-emerald-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm">
                    جديد ✨
                </span>
            <?php elseif(isset($badge) && $badge === 'bestseller'): ?>
                <span class="bg-orange-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm">
                    <?php echo e(__('messages.products.bestseller')); ?>

                </span>
            <?php endif; ?>

            <?php if($product->discount_percentage): ?>
                <span class="bg-red-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm">
                    -<?php echo e($product->discount_percentage); ?>%
                </span>
            <?php endif; ?>
        </div>

    </a>

    
    <div class="p-3 md:p-4 flex flex-col flex-1">

        
        <?php if($product->brand): ?>
        <p class="text-[10px] text-gray-400 mb-1 font-medium uppercase tracking-wider"><?php echo e(localized($product->brand, 'name')); ?></p>
        <?php endif; ?>

        
        <a href="<?php echo e(route('products.show', $product->slug)); ?>"
           class="font-semibold text-gray-800 text-sm leading-snug line-clamp-2 mb-2 hover:text-primary-600 transition flex-1 block">
            <?php echo e(localized($product, 'name')); ?>

        </a>

        
        <?php if($product->rating > 0): ?>
        <div class="flex items-center gap-1 mb-2">
            <div class="flex text-amber-400 text-xs">
                <?php for($i = 1; $i <= 5; $i++): ?>
                    <i class="fas fa-star<?php echo e($i <= round($product->rating) ? '' : ' opacity-25'); ?>"></i>
                <?php endfor; ?>
            </div>
            <span class="text-[10px] text-gray-400">(<?php echo e($product->reviews_count); ?>)</span>
        </div>
        <?php endif; ?>

        
        <div class="flex items-baseline gap-2 mb-2">
            <?php if($product->sale_price): ?>
            <span class="text-primary-600 font-bold text-sm md:text-base"><?php echo e(number_format($product->sale_price)); ?> ج.م</span>
            <span class="text-gray-300 line-through text-xs"><?php echo e(number_format($product->price)); ?></span>
            <?php else: ?>
            <span class="text-primary-600 font-bold text-sm md:text-base"><?php echo e(number_format($product->price)); ?> ج.م</span>
            <?php endif; ?>
        </div>

        
        <div class="h-5 overflow-hidden mb-1">
            <?php
                $displayedGroups = [];
                $colorValues = [];
                $sizeValues = [];
                $cardVariants = $product->relationLoaded('activeVariants') ? $product->activeVariants : ($product->variants ?? collect());
                if ($cardVariants && $cardVariants->count()) {
                    $avAttrs = \Illuminate\Support\Facades\Cache::remember('card_attributes', 3600, function() {
                        return \App\Models\Attribute::with(['values' => fn($q) => $q->orderBy('order')])
                            ->where('is_visible', true)->get()->keyBy('id');
                    });
                    $valueToAttr = \Illuminate\Support\Facades\Cache::remember('card_value_to_attr', 3600, function() {
                        return \App\Models\AttributeValue::query()->pluck('attribute_id', 'id')->toArray();
                    });
                    foreach ($cardVariants as $v) {
                        $vAttrs = $v->attributes ?? [];
                        foreach ($vAttrs as $aKey => $vid) {
                            $aid = is_numeric($aKey) ? ($valueToAttr[$vid] ?? null) : $aKey;
                            if (!$aid) continue;
                            if (!isset($avAttrs[$aid])) continue;
                            $attr = $avAttrs[$aid];
                            $val = $attr->values->firstWhere('id', $vid);
                            if (!$val) continue;
                            if ($attr->type === 'color' && $val->color_code) {
                                $key = 'c_' . $vid;
                                if (!isset($colorValues[$key])) {
                                    $colorValues[$key] = $val->color_code;
                                }
                            } else {
                                $key = 's_' . $aid . '_' . $vid;
                                if (!isset($sizeValues[$key])) {
                                    $sizeValues[$key] = $val->value_ar;
                                }
                            }
                        }
                    }
                }
            ?>
            <?php if(!empty($colorValues) || !empty($sizeValues)): ?>
            <div class="flex items-center gap-1.5 flex-nowrap overflow-hidden">
                <?php $__currentLoopData = array_slice($colorValues, 0, 5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span class="w-3.5 h-3.5 rounded-full border border-gray-300 inline-block flex-shrink-0" style="background:<?php echo e($code); ?>" title="<?php echo e($code); ?>"></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if(!empty($colorValues) && !empty($sizeValues)): ?>
                <span class="text-[10px] text-gray-300 mx-0.5">|</span>
                <?php endif; ?>
                <?php $__currentLoopData = array_slice($sizeValues, 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span class="text-[10px] font-semibold text-gray-500 uppercase flex-shrink-0"><?php echo e($label); ?></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if(count($colorValues) > 5 || count($sizeValues) > 3): ?>
                <span class="text-[10px] text-gray-400 flex-shrink-0">+<?php echo e(max(0, count($colorValues) - 5) + max(0, count($sizeValues) - 3)); ?></span>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

        
        <div class="flex gap-2 mt-auto">
            
            <button type="button"
                    onclick="addToCartAjax(<?php echo e($product->id); ?>, this)"
                    class="flex-1 bg-gray-900 hover:bg-gray-700 active:scale-95 text-white text-xs md:text-sm font-semibold py-2 md:py-2.5 rounded-xl transition-all duration-200 flex items-center justify-center gap-1.5 shadow-sm">
                <i class="fas fa-shopping-bag text-xs"></i>
                <span><?php echo e(__('messages.product.add_to_cart')); ?></span>
            </button>

            
            <button type="button"
                    onclick="toggleWishlistAjax(<?php echo e($product->id); ?>, this)"
                    class="w-9 h-9 md:w-10 md:h-10 rounded-xl border border-gray-200 flex items-center justify-center
                           text-gray-400 hover:text-red-500 hover:border-red-200 hover:bg-red-50
                           active:scale-95 transition-all duration-200"
                    title="<?php echo e(__('messages.product.add_to_wishlist')); ?>">
                <i class="fas fa-heart text-sm"></i>
            </button>
        </div>

    </div>
</div>
<?php /**PATH /var/www/style-masr/resources/views/partials/product-card.blade.php ENDPATH**/ ?>