<?php if(auth()->guard()->check()): ?>
<?php
    $canReview = !\App\Models\ProductReview::where("user_id", Auth::id())->where("product_id", $product->id)->exists();
?>
<?php if($canReview): ?>
<div class="mt-6 pt-6 border-t border-gray-100">
    <h4 class="font-bold text-gray-900 mb-3"><?php echo e(__('messages.product.write_review')); ?></h4>
    <form action="<?php echo e(route("reviews.store")); ?>" method="POST" class="space-y-3">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
        <input type="hidden" name="order_id" value="<?php echo e($order_id ?? ""); ?>">

        <div class="flex items-center gap-2 mb-2" x-data="{ rating: 0 }">
            <span class="text-sm text-gray-600 ml-2"><?php echo e(__('messages.product.your_rating')); ?>:</span>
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
            <textarea name="comment" rows="3" placeholder="<?php echo e(__('messages.product.your_review')); ?>"
                      class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:border-amber-300 focus:ring-1 focus:ring-amber-200 transition resize-none"
                      required minlength="10"></textarea>
        </div>

        <button type="submit"
                class="bg-gray-900 hover:bg-gray-800 text-white font-bold px-6 py-2.5 rounded-xl text-sm transition">
            <?php echo e(__('messages.product.submit_review')); ?>

        </button>
    </form>
</div>
<?php else: ?>
<div class="mt-6 pt-6 border-t border-gray-100">
    <p class="text-sm text-gray-400 flex items-center gap-2">
        <i class="fas fa-check-circle text-green-500"></i>
        <?php echo e(__('messages.product.already_reviewed')); ?>

    </p>
</div>
<?php endif; ?>
<?php else: ?>
<div class="mt-6 pt-6 border-t border-gray-100">
    <p class="text-sm text-gray-400">
        <a href="<?php echo e(route("login")); ?>" class="text-amber-700 hover:underline"><?php echo e(__('messages.auth.login')); ?></a> <?php echo e(__('messages.product.login_to_review')); ?>

    </p>
</div>
<?php endif; ?><?php /**PATH /var/www/style-masr/resources/views/partials/review-form.blade.php ENDPATH**/ ?>