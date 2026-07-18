<?php $__env->startSection('title', __('messages.products.title') . ' - Style Masr'); ?>

<?php $__env->startSection('content'); ?>


<?php if($categories->isNotEmpty()): ?>
<section class="bg-white border-b border-gray-100 py-6">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-lg md:text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="fas fa-th-large text-[#C9A84C]"></i>
                تسوقي حسب التصنيف
            </h2>
            <a href="<?php echo e(route('products.index')); ?>" class="text-sm font-semibold text-[#C9A84C] hover:text-[#b8860b] transition">
                عرض الكل <i class="fas fa-arrow-left text-xs"></i>
            </a>
        </div>
        <div class="flex gap-4 md:gap-6 overflow-x-auto pb-2 scrollbar-hide" style="scrollbar-width:none; -ms-overflow-style:none;">
            
            <a href="<?php echo e(route('products.index')); ?>"
               class="flex flex-col items-center gap-2 flex-shrink-0 group transition-transform hover:scale-105">
                <div class="w-20 h-20 md:w-24 md:h-24 rounded-full <?php echo e(!request('category') ? 'ring-3 ring-[#C9A84C] ring-offset-2' : 'ring-2 ring-gray-200'); ?> overflow-hidden bg-gradient-to-br from-gray-900 to-gray-700 flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all">
                    <i class="fas fa-th text-2xl md:text-3xl text-white"></i>
                </div>
                <span class="text-xs md:text-sm font-semibold text-gray-700 group-hover:text-[#C9A84C] transition text-center leading-tight">الكل</span>
            </a>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('products.index', ['category' => $category->slug])); ?>"
               class="flex flex-col items-center gap-2 flex-shrink-0 group transition-transform hover:scale-105">
                <div class="w-20 h-20 md:w-24 md:h-24 rounded-full <?php echo e(request('category') === $category->slug ? 'ring-3 ring-[#C9A84C] ring-offset-2' : 'ring-2 ring-gray-200'); ?> overflow-hidden shadow-lg group-hover:shadow-xl transition-all relative">
                    <?php if($category->image): ?>
                    <img src="<?php echo e(asset('storage/' . $category->image)); ?>"
                         alt="<?php echo e($category->name_ar); ?>"
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                    <?php else: ?>
                    <div class="w-full h-full bg-gradient-to-br from-[#C9A84C]/20 to-[#C9A84C]/5 flex items-center justify-center">
                        <i class="fas fa-tag text-2xl text-[#C9A84C]/60"></i>
                    </div>
                    <?php endif; ?>
                </div>
                <span class="text-xs md:text-sm font-semibold <?php echo e(request('category') === $category->slug ? 'text-[#C9A84C]' : 'text-gray-700 group-hover:text-[#C9A84C]'); ?> transition text-center leading-tight max-w-[80px] md:max-w-[100px] truncate"><?php echo e($category->name_ar); ?></span>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>


<div x-data="{
    filterOpen: false,
    activeChips: [],
    toggleChip(val) {
        if (this.activeChips.includes(val)) {
            this.activeChips = this.activeChips.filter(c => c !== val);
        } else {
            this.activeChips.push(val);
        }
    }
}" class="relative">

    
    <div class="md:hidden sticky top-[68px] z-30 bg-white border-b border-gray-100 shadow-sm">
        <div class="flex items-center gap-2 px-4 py-3 overflow-x-auto scrollbar-hide" style="scrollbar-width:none;">
            
            <button @click="filterOpen = true"
                class="flex-shrink-0 flex items-center gap-2 bg-primary-500 text-white text-sm font-semibold px-4 py-2 rounded-full shadow-md whitespace-nowrap">
                <i class="fas fa-sliders-h text-xs"></i>
                <span><?php echo e(__('messages.products.filters')); ?></span>
            </button>

            
            <?php if($categories->isNotEmpty()): ?>
                <?php $__currentLoopData = $categories->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('products.index', ['category' => $cat->slug])); ?>"
                   class="flex-shrink-0 text-sm font-medium px-4 py-2 rounded-full border whitespace-nowrap transition
                          <?php echo e(request('category') === $cat->slug
                             ? 'bg-gray-900 text-white border-gray-900'
                             : 'bg-white text-gray-700 border-gray-200 hover:border-primary-500 hover:text-primary-600'); ?>">
                    <?php echo e($cat->name_ar); ?>

                </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>

            
            <a href="<?php echo e(route('products.index', array_merge(request()->except(['sort','page']), ['sort' => 'random']))); ?>"
               class="flex-shrink-0 text-sm font-medium px-4 py-2 rounded-full border whitespace-nowrap transition
                      <?php echo e((request('sort', 'random') === 'random') ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-700 border-gray-200 hover:border-primary-500'); ?>">
                <?php echo e(__('messages.products.sort_random')); ?>

            </a>
            <a href="<?php echo e(route('products.index', array_merge(request()->except(['sort','page']), ['sort' => 'price_low']))); ?>"
               class="flex-shrink-0 text-sm font-medium px-4 py-2 rounded-full border whitespace-nowrap transition
                      <?php echo e(request('sort') === 'price_low' ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-700 border-gray-200 hover:border-primary-500'); ?>">
                <?php echo e(__('messages.products.sort_price_low')); ?>

            </a>
            <a href="<?php echo e(route('products.index', array_merge(request()->except(['sort','page']), ['sort' => 'popular']))); ?>"
               class="flex-shrink-0 text-sm font-medium px-4 py-2 rounded-full border whitespace-nowrap transition
                      <?php echo e(request('sort') === 'popular' ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-700 border-gray-200 hover:border-primary-500'); ?>">
                <?php echo e(__('messages.products.sort_popular')); ?>

            </a>
            <a href="<?php echo e(route('products.index', array_merge(request()->except(['sort','page']), ['sort' => 'newest']))); ?>"
               class="flex-shrink-0 text-sm font-medium px-4 py-2 rounded-full border whitespace-nowrap transition
                      <?php echo e(request('sort') === 'newest' ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-700 border-gray-200 hover:border-primary-500'); ?>">
                <?php echo e(__('messages.products.sort_newest')); ?>

            </a>
        </div>
    </div>

    
    <div x-show="filterOpen"
         class="fixed inset-0 bg-black/50 z-50 md:hidden"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="filterOpen = false"
         x-cloak>
    </div>

    
    <div x-show="filterOpen"
         class="fixed bottom-0 left-0 right-0 z-50 bg-white rounded-t-3xl shadow-2xl max-h-[85vh] overflow-y-auto md:hidden"
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="translate-y-full"
         x-transition:enter-end="translate-y-0"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="translate-y-0"
         x-transition:leave-end="translate-y-full"
         x-cloak>

        
        <div class="flex justify-center pt-3 pb-2">
            <div class="w-12 h-1.5 bg-gray-300 rounded-full"></div>
        </div>

        <div class="flex items-center justify-between px-6 py-3 border-b border-gray-100">
            <h3 class="text-lg font-bold"><?php echo e(__('messages.products.filter_results')); ?></h3>
            <button @click="filterOpen = false" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>

        <div class="px-6 py-4">
            <form action="<?php echo e(route('products.index')); ?>" method="GET" id="mobile-filter-form">

                
                <?php if($categories->isNotEmpty()): ?>
                <div class="mb-6">
                    <h4 class="font-bold text-gray-800 mb-3"><?php echo e(__('messages.products.categories')); ?></h4>
                    <div class="flex flex-wrap gap-2">
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="cursor-pointer">
                            <input type="radio" name="category" value="<?php echo e($category->slug); ?>"
                                   <?php echo e(request('category') === $category->slug ? 'checked' : ''); ?>

                                   class="hidden peer">
                            <span class="block px-4 py-2 text-sm rounded-full border border-gray-200 font-medium
                                         peer-checked:bg-gray-900 peer-checked:text-white peer-checked:border-gray-900
                                         hover:border-primary-500 transition">
                                <?php echo e(localized($category, 'name')); ?>

                            </span>
                        </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endif; ?>

                
                <div class="mb-6">
                    <h4 class="font-bold text-gray-800 mb-3"><?php echo e(__('messages.products.price_range')); ?></h4>
                    <div class="flex gap-3">
                        <div class="flex-1">
                            <label class="text-xs text-gray-500 mb-1 block">من (جنيه)</label>
                            <input type="number" name="min_price" placeholder="0"
                                   value="<?php echo e(request('min_price')); ?>"
                                   class="input-field text-sm py-2">
                        </div>
                        <div class="flex-1">
                            <label class="text-xs text-gray-500 mb-1 block">إلى (جنيه)</label>
                            <input type="number" name="max_price" placeholder="5000"
                                   value="<?php echo e(request('max_price')); ?>"
                                   class="input-field text-sm py-2">
                        </div>
                    </div>
                </div>

                
                <div class="mb-6">
                    <h4 class="font-bold text-gray-800 mb-3"><?php echo e(__('messages.products.sort_by')); ?></h4>
                    <div class="grid grid-cols-2 gap-2">
                        <?php $__currentLoopData = [
                            ['val' => 'random', 'label' => __('messages.products.sort_random')],
                            ['val' => 'newest', 'label' => __('messages.products.sort_newest')],
                            ['val' => 'popular', 'label' => __('messages.products.sort_popular')],
                            ['val' => 'price_low', 'label' => __('messages.products.sort_price_low')],
                            ['val' => 'price_high', 'label' => __('messages.products.sort_price_high')],
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sort): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="cursor-pointer">
                            <input type="radio" name="sort" value="<?php echo e($sort['val']); ?>"
                                   <?php echo e(request('sort') === $sort['val'] ? 'checked' : ''); ?>

                                   class="hidden peer">
                            <span class="block text-center px-3 py-2 text-sm rounded-xl border border-gray-200 font-medium
                                         peer-checked:bg-primary-500 peer-checked:text-white peer-checked:border-primary-500
                                         hover:border-primary-400 transition">
                                <?php echo e($sort['label']); ?>

                            </span>
                        </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div class="flex gap-3 pb-4">
                    <a href="<?php echo e(route('products.index')); ?>"
                       class="flex-1 text-center py-3 rounded-xl border border-gray-300 font-semibold text-gray-700 hover:bg-gray-50 transition">
                        <?php echo e(__('messages.products.reset')); ?>

                    </a>
                    <button type="submit" @click="filterOpen = false"
                            class="flex-1 btn-primary py-3 rounded-xl">
                        <?php echo e(__('messages.products.show_results')); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>

    
    <div class="container mx-auto px-4 py-6">
        <div class="flex flex-col md:flex-row gap-6">

            
            <aside class="hidden md:block w-64 flex-shrink-0">
                <div class="card p-5 sticky top-24">
                    <h3 class="font-bold text-lg mb-5 flex items-center gap-2">
                        <i class="fas fa-sliders-h text-primary-500"></i>
                        <?php echo e(__('messages.products.filter_by')); ?>

                    </h3>

                    <form action="<?php echo e(route('products.index')); ?>" method="GET">
                        <?php if($categories->isNotEmpty()): ?>
                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-700 mb-3 text-sm uppercase tracking-wide"><?php echo e(__('messages.products.categories')); ?></h4>
                            <ul class="space-y-2">
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <a href="<?php echo e(route('products.index', ['category' => $category->slug])); ?>"
                                       class="flex items-center gap-2 text-sm py-1.5 px-3 rounded-lg transition
                                              <?php echo e(request('category') === $category->slug
                                                 ? 'bg-primary-50 text-primary-600 font-semibold'
                                                 : 'text-gray-600 hover:bg-gray-50 hover:text-primary-600'); ?>">
                                        <i class="fas fa-circle text-[6px]"></i>
                                        <?php echo e(localized($category, 'name')); ?>

                                    </a>
                                </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <?php if($brands->isNotEmpty()): ?>
                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-700 mb-3 text-sm uppercase tracking-wide"><?php echo e(__('messages.products.brands')); ?></h4>
                            <ul class="space-y-2">
                                <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <a href="<?php echo e(route('products.index', ['brand' => $brand->slug])); ?>"
                                       class="flex items-center gap-2 text-sm py-1.5 px-3 rounded-lg transition
                                              <?php echo e(request('brand') === $brand->slug
                                                 ? 'bg-primary-50 text-primary-600 font-semibold'
                                                 : 'text-gray-600 hover:bg-gray-50 hover:text-primary-600'); ?>">
                                        <i class="fas fa-circle text-[6px]"></i>
                                        <?php echo e(localized($brand, 'name')); ?>

                                    </a>
                                </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-700 mb-3 text-sm uppercase tracking-wide"><?php echo e(__('messages.products.price_range')); ?></h4>
                            <div class="flex gap-2 mb-3">
                                <input type="number" name="min_price" placeholder="من"
                                       value="<?php echo e(request('min_price')); ?>"
                                       class="input-field py-2 px-3 text-sm">
                                <input type="number" name="max_price" placeholder="إلى"
                                       value="<?php echo e(request('max_price')); ?>"
                                       class="input-field py-2 px-3 text-sm">
                            </div>
                            <button type="submit" class="btn-primary w-full py-2 text-sm">تطبيق</button>
                        </div>
                    </form>
                </div>
            </aside>

            
            <div class="flex-1">
                
                <div class="hidden md:flex card p-4 mb-5 justify-between items-center">
                    <p class="text-gray-600 text-sm">
                        عرض <span class="font-bold text-gray-900"><?php echo e($products->count()); ?></span>
                        من <span class="font-bold text-gray-900"><?php echo e($products->total()); ?></span> منتج
                    </p>
                    <select onchange="window.location.href=this.value" class="input-field py-2 text-sm w-auto">
                        <option value="<?php echo e(route('products.index', array_merge(request()->except('sort'), ['sort' => 'random']))); ?>" <?php echo e((request('sort', 'random') === 'random') ? 'selected' : ''); ?>><?php echo e(__('messages.products.sort_random')); ?></option>
                        <option value="<?php echo e(route('products.index', array_merge(request()->except('sort'), ['sort' => 'newest']))); ?>" <?php echo e(request('sort') === 'newest' ? 'selected' : ''); ?>><?php echo e(__('messages.products.sort_newest')); ?></option>
                        <option value="<?php echo e(route('products.index', array_merge(request()->except('sort'), ['sort' => 'price_low']))); ?>" <?php echo e(request('sort') === 'price_low' ? 'selected' : ''); ?>><?php echo e(__('messages.products.sort_price_low')); ?></option>
                        <option value="<?php echo e(route('products.index', array_merge(request()->except('sort'), ['sort' => 'price_high']))); ?>" <?php echo e(request('sort') === 'price_high' ? 'selected' : ''); ?>><?php echo e(__('messages.products.sort_price_high')); ?></option>
                        <option value="<?php echo e(route('products.index', array_merge(request()->except('sort'), ['sort' => 'popular']))); ?>" <?php echo e(request('sort') === 'popular' ? 'selected' : ''); ?>><?php echo e(__('messages.products.sort_popular')); ?></option>
                        <option value="<?php echo e(route('products.index', array_merge(request()->all(), ['sort' => 'rating']))); ?>" <?php echo e(request('sort') === 'rating' ? 'selected' : ''); ?>>الأعلى تقييماً</option>
                    </select>
                </div>

                <?php if($products->isNotEmpty()): ?>
                
                <div id="skeleton-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 gap-3 md:gap-5" aria-hidden="true">
                    <?php for($s = 0; $s < 8; $s++): ?>
                    <div class="animate-pulse bg-white rounded-2xl overflow-hidden shadow-[0_2px_12px_-2px_rgba(0,0,0,0.06)] flex flex-col">
                        <div class="bg-gray-200 h-48 md:h-64 w-full"></div>
                        <div class="p-3 md:p-4 space-y-2.5">
                            <div class="h-2.5 bg-gray-200 rounded w-1/4"></div>
                            <div class="h-4 bg-gray-200 rounded w-5/6"></div>
                            <div class="h-3.5 bg-gray-200 rounded w-3/5"></div>
                            <div class="h-5 bg-gray-200 rounded w-2/5 mt-1"></div>
                            <div class="h-9 bg-gray-200 rounded-xl w-full mt-2"></div>
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>
                
                <div id="products-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 gap-3 md:gap-5 opacity-0 transition-opacity duration-500">
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="group relative bg-white rounded-2xl overflow-hidden shadow-[0_2px_12px_-2px_rgba(0,0,0,0.06)] hover:shadow-[0_16px_40px_-8px_rgba(201,168,76,0.18)] hover:-translate-y-1 transition-all duration-300 flex flex-col">

                        
                        <a href="<?php echo e(route('products.show', $product->slug)); ?>" class="block relative overflow-hidden">
                            <?php if($product->primaryImage): ?>
                            <?php
                                $imageUrl = $product->primaryImage->thumbnail_path ?? $product->primaryImage->image_path;
                                if (str_starts_with($imageUrl, 'http')) {
                                    $imageSrc = $imageUrl;
                                } else {
                                    $imageSrc = asset('storage/' . $imageUrl);
                                }
                            ?>
                            <img src="<?php echo e($imageSrc); ?>"
                                 alt="<?php echo e(localized($product, 'name')); ?>" loading="lazy"
                                 class="w-full h-48 md:h-64 object-cover group-hover:scale-105 transition duration-500">
                            <?php else: ?>
                            <div class="w-full h-48 md:h-64 bg-gradient-to-br from-gray-100 to-gray-200 flex flex-col items-center justify-center text-gray-400">
                                <i class="fas fa-image text-4xl mb-2"></i>
                                <span class="text-xs"><?php echo e(__('messages.products.no_image')); ?></span>
                            </div>
                            <?php endif; ?>

                            
                            <div class="absolute top-2 right-2 flex flex-col gap-1">
                                <?php if($product->discount_percentage): ?>
                                <span class="bg-red-500 text-white text-[10px] md:text-xs font-bold px-2 py-0.5 rounded-full shadow">
                                    -<?php echo e($product->discount_percentage); ?>%
                                </span>
                                <?php endif; ?>
                                <?php if($product->is_new): ?>
                                <span class="bg-emerald-500 text-white text-[10px] md:text-xs font-bold px-2 py-0.5 rounded-full shadow">
                                    <?php echo e(__('messages.products.new')); ?>

                                </span>
                                <?php endif; ?>
                            </div>
                        </a>

                        
                        <div class="p-3 md:p-4 flex flex-col flex-1">
                            <?php if($product->brand): ?>
                            <p class="text-[10px] md:text-xs text-gray-400 mb-1 font-medium uppercase tracking-wide"><?php echo e(localized($product->brand, 'name')); ?></p>
                            <?php endif; ?>

                            <a href="<?php echo e(route('products.show', $product->slug)); ?>"
                               class="font-semibold text-gray-800 text-sm md:text-base line-clamp-2 leading-snug mb-2 hover:text-primary-600 transition flex-1">
                                <?php echo e(localized($product, 'name')); ?>

                            </a>

                            
                            <?php if($product->rating > 0): ?>
                            <div class="flex items-center gap-1 mb-2">
                                <div class="flex text-amber-400 text-xs">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star<?php echo e($i <= $product->rating ? '' : ' opacity-30'); ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <span class="text-[10px] text-gray-400">(<?php echo e($product->reviews_count); ?>)</span>
                            </div>
                            <?php endif; ?>

                            
                            <div class="h-5 overflow-hidden mb-2">
                                <?php
                                    $colorCodes = [];
                                    $sizeLabels = [];
                                    $attrCache = \Illuminate\Support\Facades\Cache::remember('card_attr_values_compact', 3600, function () {
                                        return \App\Models\Attribute::with(['values' => fn($q) => $q->orderBy('order')])
                                            ->where('is_visible', true)
                                            ->get()
                                            ->keyBy('id');
                                    });
                                    $valueToAttr = \Illuminate\Support\Facades\Cache::remember('card_value_to_attr_compact', 3600, function () {
                                        return \App\Models\AttributeValue::query()->pluck('attribute_id', 'id')->toArray();
                                    });
                                    foreach (($product->activeVariants ?? collect()) as $v) {
                                        $vAttrs = $v->attributes ?? [];
                                        foreach ($vAttrs as $attrKey => $valueId) {
                                            $attrId = is_numeric($attrKey) ? ($valueToAttr[$valueId] ?? null) : $attrKey;
                                            if (!$attrId) continue;
                                            if (!isset($attrCache[$attrId])) continue;
                                            $attr = $attrCache[$attrId];
                                            $val = $attr->values->firstWhere('id', $valueId);
                                            if (!$val) continue;
                                            if ($attr->type === 'color' && $val->color_code) {
                                                $colorCodes[$valueId] = $val->color_code;
                                            } else {
                                                $sizeLabels[$valueId] = $val->value_ar;
                                            }
                                        }
                                    }
                                ?>
                                <?php if(!empty($colorCodes) || !empty($sizeLabels)): ?>
                                    <div class="flex items-center gap-1.5 flex-nowrap overflow-hidden">
                                        <?php $__currentLoopData = array_slice($colorCodes, 0, 4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="w-3.5 h-3.5 rounded-full border border-gray-300 inline-block flex-shrink-0" style="background: <?php echo e($code); ?>"></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php $__currentLoopData = array_slice($sizeLabels, 0, 2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="text-[10px] font-semibold text-gray-500 uppercase flex-shrink-0"><?php echo e($label); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            
                            <div class="flex items-baseline gap-2 mb-3">
                                <?php if($product->sale_price): ?>
                                <span class="text-primary-500 font-bold text-base md:text-lg"><?php echo e(number_format($product->sale_price)); ?> ج.م</span>
                                <span class="text-gray-300 line-through text-xs md:text-sm"><?php echo e(number_format($product->price)); ?></span>
                                <?php else: ?>
                                <span class="text-primary-500 font-bold text-base md:text-lg"><?php echo e(number_format($product->price)); ?> ج.م</span>
                                <?php endif; ?>
                            </div>

                            
                            <div class="flex gap-2 mt-auto">
                                
                                <?php
                                    $variantChoices = ($product->activeVariants ?? collect())
                                        ->map(fn($v) => [
                                            'id' => $v->id,
                                            'name' => localized($v, 'name') ?: 'متغير',
                                            'stock' => (int) ($v->stock_quantity ?? 0),
                                        ])
                                        ->values();
                                ?>
                                <form id="card-cart-form-<?php echo e($product->id); ?>"
                                      action="<?php echo e(route('cart.add')); ?>"
                                      method="POST"
                                      class="flex-1"
                                      data-variants='<?php echo json_encode($variantChoices, 15, 512) ?>'>
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                                    <input type="hidden" name="variant_id" id="card-variant-id-<?php echo e($product->id); ?>" value="">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="button"
                                            onclick="handleCardAddToCart(<?php echo e($product->id); ?>)"
                                            class="w-full bg-gray-900 hover:bg-gray-700 text-white text-xs md:text-sm font-semibold py-2 md:py-2.5 rounded-xl transition duration-300 flex items-center justify-center gap-1.5 shadow-sm">
                                        <i class="fas fa-shopping-bag text-xs"></i>
                                        <span class="hidden sm:inline"><?php echo e(__('messages.product.add_to_cart')); ?></span>
                                        <span class="sm:hidden"><?php echo e(__('messages.products.add_to_cart_short')); ?></span>
                                    </button>
                                </form>

                                
                                <button type="button"
                                        onclick="toggleWishlistAjax(<?php echo e($product->id); ?>, this)"
                                        class="wishlist-btn-card w-10 h-10 rounded-xl border border-gray-200 flex items-center justify-center text-gray-400 hover:text-red-500 hover:border-red-200 hover:bg-red-50 transition duration-300"
                                        title="<?php echo e(__('messages.product.add_to_wishlist')); ?>">
                                    <i class="fas fa-heart text-sm"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                
                <?php if($products->hasMorePages()): ?>
                <div class="mt-8 pb-4 flex justify-center" id="load-more-container">
                    <button type="button" 
                            id="load-more-btn"
                            data-next-page="<?php echo e($products->currentPage() + 1); ?>"
                            class="bg-[#C9A84C] hover:bg-[#A88A3A] text-white font-bold py-3 px-8 rounded-xl transition duration-300 shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                        <span>تحميل المزيد من المنتجات</span>
                        <i class="fas fa-spinner fa-spin hidden" id="load-more-spinner"></i>
                    </button>
                </div>
                <?php endif; ?>

                <?php else: ?>
                <div class="card p-12 text-center">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-box-open text-gray-300 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-gray-800"><?php echo e(__('messages.products.empty_title')); ?></h3>
                    <p class="text-gray-500 mb-6">جرب تغيير <?php echo e(__('messages.products.filters')); ?> أو ابحثي عن منتجات أخرى</p>
                    <a href="<?php echo e(route('products.index')); ?>" class="btn-primary inline-block"><?php echo e(__('messages.products.all_products')); ?></a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div id="card-variant-picker-modal" class="fixed inset-0 z-[120] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/45" onclick="closeCardVariantPicker()"></div>
        <div class="relative w-full max-w-md rounded-2xl bg-white shadow-2xl p-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-bold text-gray-900">اختيار المتغير</h3>
                <button type="button" onclick="closeCardVariantPicker()" class="w-8 h-8 rounded-lg hover:bg-gray-100 text-gray-500">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <p class="text-sm text-gray-500 mb-3">هذا المنتج متاح بأكثر من لون/مقاس. اختاري المتغير أولاً.</p>
            <div id="card-variant-options" class="space-y-2 max-h-72 overflow-auto"></div>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<style>
.scrollbar-hide::-webkit-scrollbar { display: none; }
.scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
let cardVariantPickerState = null;

function handleCardAddToCart(productId) {
    const form = document.getElementById(`card-cart-form-${productId}`);
    if (!form) return;

    let variants = [];
    try {
        variants = JSON.parse(form.dataset.variants || '[]');
    } catch (e) {
        variants = [];
    }

    const available = variants.filter(v => Number(v.stock) > 0);
    const variantInput = document.getElementById(`card-variant-id-${productId}`);

    if (!available.length) {
        if (variantInput) variantInput.value = '';
        submitCartAjax(form);
        return;
    }

    if (available.length === 1) {
        if (variantInput) variantInput.value = available[0].id;
        submitCartAjax(form);
        return;
    }

    cardVariantPickerState = { productId, available };
    renderCardVariantOptions();
    const modal = document.getElementById('card-variant-picker-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function renderCardVariantOptions() {
    const wrap = document.getElementById('card-variant-options');
    if (!wrap || !cardVariantPickerState) return;
    wrap.innerHTML = '';

    cardVariantPickerState.available.forEach((variant) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'w-full text-start rounded-xl border border-gray-200 px-3 py-2 hover:border-primary-400 hover:bg-primary-50 transition';
        btn.innerHTML = `<div class="text-sm font-semibold text-gray-800">${variant.name || 'متغير'}</div>`;
        btn.addEventListener('click', () => submitCardVariant(variant.id));
        wrap.appendChild(btn);
    });
}

function submitCardVariant(variantId) {
    if (!cardVariantPickerState) return;
    const productId = cardVariantPickerState.productId;
    const form = document.getElementById(`card-cart-form-${productId}`);
    const variantInput = document.getElementById(`card-variant-id-${productId}`);
    if (variantInput) variantInput.value = variantId;
    closeCardVariantPicker();
    if (form) submitCartAjax(form);
}

function closeCardVariantPicker() {
    const modal = document.getElementById('card-variant-picker-modal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    cardVariantPickerState = null;
}

function submitCartAjax(form) {
    const formData = new FormData(form);
    fetch(form.action, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content, 'X-Requested-With': 'XMLHttpRequest'},
        body: formData
    }).then(function(r){return r.json()}).then(function(d){
        document.dispatchEvent(new CustomEvent('cart-updated'));
    }).catch(function(){
        if (window.showToast) window.showToast('حدث خطأ، حاولي مرة أخرى');
    });
}

// Skeleton reveal and Load More
document.addEventListener('DOMContentLoaded', function() {
    const skeleton = document.getElementById('skeleton-grid');
    const grid = document.getElementById('products-grid');
    if (skeleton && grid) {
        // Hide skeleton and show real grid with fade
        requestAnimationFrame(function() {
            skeleton.style.display = 'none';
            grid.style.opacity = '1';
        });
    }

    const loadMoreBtn = document.getElementById('load-more-btn');
    if (loadMoreBtn && grid) {
        const loadMoreSpinner = document.getElementById('load-more-spinner');
        const loadMoreContainer = document.getElementById('load-more-container');

        loadMoreBtn.addEventListener('click', function() {
            const nextPage = loadMoreBtn.getAttribute('data-next-page');
            if (!nextPage) return;

            const url = new URL(window.location.href);
            url.searchParams.set('page', nextPage);

            // UI feedback
            loadMoreSpinner.classList.remove('hidden');
            loadMoreBtn.disabled = true;

            fetch(url.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newGrid = doc.getElementById('products-grid');
                
                if (newGrid) {
                    Array.from(newGrid.children).forEach(card => {
                        grid.appendChild(card);
                    });
                }

                const newContainer = doc.getElementById('load-more-container');
                if (newContainer) {
                    const newBtn = newContainer.querySelector('#load-more-btn');
                    if (newBtn) {
                        loadMoreBtn.setAttribute('data-next-page', newBtn.getAttribute('data-next-page'));
                        loadMoreBtn.disabled = false;
                    } else {
                        loadMoreContainer.remove();
                    }
                } else {
                    loadMoreContainer.remove();
                }
            })
            .catch(err => {
                console.error('Error loading more products:', err);
                loadMoreBtn.disabled = false;
            })
            .finally(() => {
                loadMoreSpinner.classList.add('hidden');
            });
        });
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/style-masr/resources/views/products/index.blade.php ENDPATH**/ ?>