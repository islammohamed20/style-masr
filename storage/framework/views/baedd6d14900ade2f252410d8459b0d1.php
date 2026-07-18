<?php $__env->startSection('title', 'Style Masr - ' . __('messages.site_tagline')); ?>
<?php $__env->startSection('description', 'اكتشفي أحدث صيحات الموضة والأزياء العصرية من Style Masr - متجر الأزياء الأول في مصر'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $sliderInterval = \App\Models\Setting::get('slider_interval', 4000);
    $sliderDesktopInterval = \App\Models\Setting::get('slider_desktop_interval', 5000);
    $sliderEffect = \App\Models\Setting::get('slider_effect', 'fade');
    $sliderTransitionDuration = \App\Models\Setting::get('slider_transition_duration', 500);
    $quickShoppingLinks = [
        [
            'label' => __('messages.home.new_arrivals'),
            'subtitle' => 'اختيارات الموسم التي وصلت مؤخرًا',
            'href' => route('products.index', ['filter' => 'new']),
            'icon' => 'fa-solid fa-star',
        ],
        [
            'label' => __('messages.home.bestsellers'),
            'subtitle' => 'الأكثر طلبًا هذا الأسبوع',
            'href' => route('products.index', ['sort' => 'random']),
            'icon' => 'fa-solid fa-fire-flame-curved',
        ],
        [
            'label' => __('messages.home.flash_sale'),
            'subtitle' => 'أسعار أسرع قبل نفاد الكمية',
            'href' => route('products.index', ['filter' => 'sale']),
            'icon' => 'fa-solid fa-bolt',
        ],
        [
            'label' => __('messages.home.shop_by_category'),
            'subtitle' => 'ابدئي من الفئة الأقرب لأسلوبك',
            'href' => route('products.index'),
            'icon' => 'fa-solid fa-table-cells-large',
        ],
    ];
    $trustHighlights = [
        ['value' => '500+', 'label' => 'شحن مجاني بعد'],
        ['value' => '24/7', 'label' => 'دعم ومتابعة'],
        ['value' => '100%', 'label' => 'دفع آمن وسريع'],
    ];
?>



<?php if($heroBanners->isNotEmpty()): ?>

<section class="md:hidden relative w-full overflow-hidden" style="height:min(60vw,320px);">
    <div class="relative h-full w-full" id="heroSliderMobile">
        <?php $__currentLoopData = $heroBanners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="absolute inset-0 hero-slide <?php echo e($index === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0'); ?> <?php echo e($sliderEffect === 'slide' ? '' : 'transition-opacity'); ?> duration-<?php echo e($sliderTransitionDuration); ?>"
             data-slide="<?php echo e($index); ?>">
            <img src="<?php echo e(asset('storage/' . ($banner->image_mobile ?? $banner->image_desktop))); ?>"
                 alt="<?php echo e(localized($banner, 'title')); ?>"
                 loading="<?php echo e($index === 0 ? 'eager' : 'lazy'); ?>"
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent flex items-end">
                <div class="p-4 w-full">
                    <h2 class="text-white text-2xl font-black leading-tight max-w-[14rem]"><?php echo e(localized($banner, 'title')); ?></h2>
                    <?php if(localized($banner, 'description')): ?>
                    <p class="mt-1.5 text-white/80 text-xs leading-5 max-w-[16rem]"><?php echo e(localized($banner, 'description')); ?></p>
                    <?php endif; ?>
                    <?php if($banner->link_url): ?>
                    <a href="<?php echo e($banner->link_url); ?>" class="inline-flex items-center gap-1.5 mt-3 text-white text-sm font-semibold bg-white/15 backdrop-blur-sm px-4 py-2 rounded-full border border-white/15 shadow-lg shadow-black/10">
                        <span><?php echo e(localized($banner, 'link_text') ?? __('messages.home.shop_now')); ?></span>
                        <i class="fas fa-arrow-left text-[10px]"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php if($heroBanners->count() > 1): ?>
    <div class="absolute bottom-3 left-1/2 -translate-x-1/2 z-20 flex items-center gap-1.5" id="sliderDotsMobile">
        <?php $__currentLoopData = $heroBanners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span class="slider-dot <?php echo e($index === 0 ? 'active' : ''); ?>" data-index="<?php echo e($index); ?>"></span>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>
</section>


<section class="hidden md:block relative overflow-hidden home-hero-desktop" style="min-height:620px; height:76vh; max-height:760px;">
    <div class="relative h-full" id="heroSliderDesktop">
        <?php $__currentLoopData = $heroBanners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="absolute inset-0 hero-slide <?php echo e($index === 0 ? ($sliderEffect === 'fade' ? 'opacity-100 z-10' : '') : ($sliderEffect === 'fade' ? 'opacity-0 z-0' : 'hidden')); ?> <?php echo e($sliderEffect === 'slide' ? '' : 'transition-opacity'); ?> duration-<?php echo e($sliderTransitionDuration); ?>" data-slide="<?php echo e($index); ?>">
            <picture>
                <?php if(!empty($banner->image_mobile)): ?>
                    <source media="(max-width: 768px)" srcset="<?php echo e(asset('storage/' . $banner->image_mobile)); ?>">
                <?php endif; ?>
                <img src="<?php echo e(asset('storage/' . ($banner->image_desktop ?? $banner->image_mobile))); ?>"
                     alt="<?php echo e(localized($banner, 'title')); ?>"
                     loading="lazy" class="w-full h-full object-cover">
            </picture>
            <div class="absolute inset-0 bg-gradient-to-l from-black/75 via-black/45 to-black/10 flex items-center justify-end">
                <div class="text-right text-white px-8 lg:px-14 max-w-2xl me-10 lg:me-20">
                    <span class="inline-flex items-center gap-2 text-xs md:text-sm font-semibold bg-white/10 backdrop-blur-md px-4 py-2 rounded-full mb-5 tracking-wider border border-white/10">
                        <i class="fa-solid fa-star text-[#C9A84C] text-[10px]"></i>
                        <?php echo e(__('messages.home.new_season')); ?>

                    </span>
                    <h1 class="text-4xl lg:text-6xl font-black mb-4 leading-[0.95] tracking-tight"><?php echo e(localized($banner, 'title')); ?></h1>
                    <p class="text-base lg:text-xl mb-8 text-white/85 leading-relaxed max-w-xl"><?php echo e(localized($banner, 'description')); ?></p>
                    <div class="flex flex-wrap items-center gap-3 justify-end">
                        <?php if($banner->link_url): ?>
                        <a href="<?php echo e($banner->link_url); ?>"
                           class="inline-flex items-center gap-3 bg-white text-gray-900 hover:bg-[#C9A84C] hover:text-white font-bold py-3.5 px-8 rounded-full transition duration-300 shadow-xl group">
                            <span><?php echo e(localized($banner, 'link_text') ?? __('messages.home.shop_now')); ?></span>
                            <i class="fas fa-arrow-left group-hover:translate-x-1 transition-transform duration-300 text-sm"></i>
                        </a>
                        <?php endif; ?>
                        <a href="<?php echo e(route('products.index', ['filter' => 'new'])); ?>"
                           class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/15 text-white font-semibold py-3 px-6 rounded-full border border-white/15 backdrop-blur-sm transition duration-300">
                            <span><?php echo e(__('messages.home.new_arrivals')); ?></span>
                            <i class="fa-solid fa-angle-left text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php endif; ?>

<section class="px-4 relative z-20 home-discovery-shell">
    <div class="mx-auto max-w-6xl home-discovery-panel">
        <div class="home-discovery-copy">
            <span class="home-discovery-kicker">ابدئي من هنا</span>
            <h2>تسوّقي أسرع حسب ما يناسب يومك</h2>
            <p>
                اختصري وقت التصفح الطويل وادخلي مباشرة إلى أحدث القطع، الأكثر طلبًا، أو التخفيضات السريعة مع نقاط ثقة واضحة قبل قرار الشراء.
            </p>
            <div class="home-discovery-cta">
                <a href="<?php echo e(route('products.index')); ?>" class="home-primary-cta">تصفحي كل المنتجات</a>
                <a href="<?php echo e(route('products.index', ['filter' => 'sale'])); ?>" class="home-secondary-cta">شاهدي التخفيضات</a>
            </div>
            <div class="home-trust-grid">
                <?php $__currentLoopData = $trustHighlights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $highlight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="home-trust-item">
                    <strong><?php echo e($highlight['value']); ?></strong>
                    <span><?php echo e($highlight['label']); ?></span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div class="home-quick-links-grid">
            <?php $__currentLoopData = $quickShoppingLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e($link['href']); ?>" class="home-quick-link-card">
                <span class="home-quick-link-icon"><i class="<?php echo e($link['icon']); ?>"></i></span>
                <strong><?php echo e($link['label']); ?></strong>
                <span><?php echo e($link['subtitle']); ?></span>
                <em>اذهبي الآن <i class="fa-solid fa-arrow-left text-[10px]"></i></em>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php if($featuredCategories->isNotEmpty()): ?>
        <div class="home-category-peek-grid">
            <?php $__currentLoopData = $featuredCategories->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('products.index', ['category' => $category->slug])); ?>" class="home-category-peek-card">
                <div class="home-category-peek-media">
                    <?php if($category->image): ?>
                    <img src="<?php echo e(asset('storage/' . $category->image)); ?>" alt="<?php echo e(localized($category, 'name')); ?>" loading="lazy">
                    <?php else: ?>
                    <div class="home-category-peek-fallback"><i class="fa-solid fa-tag"></i></div>
                    <?php endif; ?>
                </div>
                <div class="home-category-peek-copy">
                    <strong><?php echo e(localized($category, 'name')); ?></strong>
                    <span><?php echo e($category->products_count); ?> <?php echo e(__('messages.products.title')); ?></span>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>
    </div>
</section>


<section class="md:hidden px-4 mt-5">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2.5">
            <span class="section-title-accent"></span>
            <h2 class="text-lg font-bold" style="color:var(--text-primary);"><?php echo e(__('messages.home.flash_sale')); ?></h2>
        </div>
        <a href="<?php echo e(route('products.index', ['filter' => 'sale'])); ?>" class="text-sm font-semibold" style="color:#C9A84C;"><?php echo e(__('messages.home.view_all')); ?> &gt;</a>
    </div>
    <div class="scroll-x -mx-4 px-4 pb-2">
        <div class="flex gap-3" style="min-width: max-content;">
            <?php $__empty_1 = true; $__currentLoopData = $flashSales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $flashSale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php $product = $flashSale->product; ?>
            <a href="<?php echo e(route('products.show', $product->slug)); ?>" class="block flex-shrink-0" data-pid="<?php echo e($product->id); ?>"
               style="width:150px; border:1px solid var(--border-color); border-radius:12px; overflow:hidden; background:var(--white-surface);">
                <div class="relative">
                    <?php if($product->primaryImage): ?>
                    <?php
                        $imageUrl = $product->primaryImage->thumbnail_path ?? $product->primaryImage->image_path;
                        // Use external URL directly if it's from SHEIN, otherwise use storage
                        if (str_starts_with($imageUrl, 'http')) {
                            $imageSrc = $imageUrl;
                        } else {
                            $imageSrc = asset('storage/' . $imageUrl);
                        }
                    ?>
                    <img src="<?php echo e($imageSrc); ?>"
                         alt="<?php echo e(localized($product, 'name')); ?>" loading="lazy"
                         style="width:100%; height:110px; object-fit:cover;">
                    <?php else: ?>
                    <div style="width:100%; height:110px; background:#F5F4F0; display:flex; align-items:center; justify-content:center; color:var(--text-hint);">
                        <i class="fas fa-image text-2xl"></i>
                    </div>
                    <?php endif; ?>
                    <span class="absolute top-1.5 right-1.5" style="background:var(--flash-red); color:white; font-size:9px; font-weight:700; padding:1px 6px; border-radius:4px;">Flash</span>
                </div>
                <div class="p-2">
                    <p class="text-xs font-semibold truncate" style="color:var(--text-primary);"><?php echo e(localized($product, 'name')); ?></p>
                    <div class="flex items-center gap-2 mt-1 font-poppins text-xs">
                        <span class="font-bold" style="color:var(--text-primary);">EGP <?php echo e(number_format($flashSale->sale_price, 0)); ?></span>
                        <?php if($product->price > $flashSale->sale_price): ?>
                        <span class="text-price-old">EGP <?php echo e(number_format($product->price, 0)); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="flex items-center gap-0.5 mt-1.5" data-flash-countdown="<?php echo e($flashSale->ends_at ? $flashSale->ends_at->timestamp : ''); ?>">
                        <span class="countdown-box cd-h">00</span>
                        <span class="countdown-sep">:</span>
                        <span class="countdown-box cd-m">00</span>
                        <span class="countdown-sep">:</span>
                        <span class="countdown-box cd-s">00</span>
                    </div>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="flex-shrink-0" style="width:150px; height:180px; border:1px dashed var(--border-color); border-radius:12px; display:flex; align-items:center; justify-content:center; color:var(--text-hint); font-size:12px;">
                <?php echo e(__('messages.home.coming_soon')); ?>

            </div>
            <?php endif; ?>
        </div>
    </div>
</section>


<?php if($featuredCategories->isNotEmpty()): ?>
<section class="md:hidden px-4 mt-6">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2.5">
            <span class="section-title-accent"></span>
            <h2 class="text-lg font-bold" style="color:var(--text-primary);"><?php echo e(__('messages.home.shop_by_category')); ?></h2>
        </div>
        <a href="<?php echo e(route('products.index')); ?>" class="text-sm font-semibold" style="color:#C9A84C;"><?php echo e(__('messages.home.view_all')); ?> &gt;</a>
    </div>
    <div class="scroll-x -mx-4 px-4 pb-1">
        <div class="flex gap-4" style="min-width: max-content;">
            <?php $__currentLoopData = $featuredCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('products.index', ['category' => $category->slug])); ?>" class="flex flex-col items-center gap-1.5 flex-shrink-0" style="width:70px;">
                <div class="cat-circle">
                    <?php if($category->image): ?>
                    <img src="<?php echo e(asset('storage/' . $category->image)); ?>" alt="<?php echo e(localized($category, 'name')); ?>" loading="lazy">
                    <?php else: ?>
                    <i class="fas fa-tag" style="color:var(--text-hint); font-size:20px;"></i>
                    <?php endif; ?>
                </div>
                <span class="text-xs text-center leading-tight truncate w-full" style="color:var(--text-primary);"><?php echo e(localized($category, 'name')); ?></span>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section class="hidden md:block container mx-auto px-4 py-12 md:py-16">
    <div class="text-center mb-10">
        <div class="inline-flex items-center gap-2.5 mb-2">
            <span class="section-title-accent" style="height:24px;"></span>
            <h2 class="text-2xl md:text-3xl font-bold" style="color:var(--text-primary);"><?php echo e(__('messages.home.shop_by_category')); ?></h2>
        </div>
        <p class="text-sm mt-1" style="color:var(--text-secondary);"><?php echo e(__('messages.home.category_desc')); ?></p>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
        <?php $__currentLoopData = $featuredCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('products.index', ['category' => $category->slug])); ?>"
           class="group relative overflow-hidden rounded-2xl transition-all duration-500 shadow-soft hover:shadow-hover hover:-translate-y-1 block h-44 md:h-80">
            <img src="<?php echo e(asset('storage/' . $category->image)); ?>"
                 alt="<?php echo e(localized($category, 'name')); ?>"
                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-black/10 transition-opacity duration-500 group-hover:opacity-90"></div>
            
            
            <div class="absolute top-4 start-4">
                <span class="bg-black/40 backdrop-blur-md text-white text-[10px] font-bold px-3 py-1.5 rounded-full border border-white/10 tracking-wider inline-flex items-center gap-1">
                    <i class="fa-solid fa-tags text-[9px] text-[#C9A84C]"></i>
                    <span><?php echo e($category->products_count); ?> <?php echo e(__('messages.products.title')); ?></span>
                </span>
            </div>

            
            <div class="absolute bottom-0 inset-x-0 p-4">
                <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-xl p-3.5 text-center transform translate-y-2 group-hover:translate-y-0 transition-transform duration-500 shadow-lg">
                    <h3 class="text-white font-bold text-sm md:text-lg tracking-wide mb-1 transition-colors duration-300 group-hover:text-[#C9A84C]">
                        <?php echo e(localized($category, 'name')); ?>

                    </h3>
                    <div class="flex items-center justify-center gap-1.5 text-white/80 group-hover:text-white transition-colors">
                        <span class="text-[11px] font-semibold tracking-wider uppercase"><?php echo e(__('messages.home.shop_now')); ?></span>
                        <i class="fas fa-arrow-left text-[9px] transform group-hover:-translate-x-1 transition-transform duration-300"></i>
                    </div>
                </div>
            </div>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php endif; ?>


<?php if($localBrands->isNotEmpty()): ?>
<section class="md:hidden px-4 mt-6">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2.5">
            <span class="section-title-accent"></span>
            <h2 class="text-lg font-bold" style="color:var(--text-primary);"><?php echo e(__('messages.home.local_brands')); ?></h2>
        </div>
        <?php if($localBrands->count() > 1): ?>
        <a href="<?php echo e(route('products.index')); ?>" class="text-sm font-semibold" style="color:#C9A84C;"><?php echo e(__('messages.home.view_all')); ?> &gt;</a>
        <?php endif; ?>
    </div>
    <div class="scroll-x -mx-4 px-4 pb-2">
        <div class="flex gap-3" style="min-width: max-content;">
            <?php $__currentLoopData = $localBrands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $lbLink = route('products.index', ['brand' => $lb->slug]); ?>
            <a href="<?php echo e($lbLink); ?>" class="block flex-shrink-0 relative overflow-hidden" style="width:260px; background:#1A1A1A; border-radius:16px; min-height:100px; <?php echo e($lb->banner_image ? 'background-image:url(' . asset('storage/' . $lb->banner_image) . '); background-size:cover; background-position:center;' : ''); ?>">
                <div class="relative z-10 p-4 flex items-center justify-between" style="background: linear-gradient(to left, rgba(26,26,26,0.3), rgba(26,26,26,0.85)); min-height:100px;">
                    <div>
                        <h3 class="text-white font-bold" style="font-size:16px;"><?php echo e(localized($lb, 'name')); ?></h3>
                        <p class="text-white/60 text-sm mt-0.5"><?php echo e(localized($lb, 'description') ?? localized($lb, 'name') ?? ''); ?></p>
                    </div>
                    <div style="width:52px; height:52px; border-radius:50%; background:rgba(201,168,76,0.15); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                        <?php if($lb->logo): ?>
                        <img src="<?php echo e(asset('storage/' . $lb->logo)); ?>" alt="" style="width:32px; height:32px; object-fit:contain; filter:brightness(0) invert() sepia() saturate(3) hue-rotate(5deg);">
                        <?php else: ?>
                        <span style="color:#C9A84C; font-weight:bold; font-size:14px;"><?php echo e(mb_substr(localized($lb, 'name'), 0, 2)); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>


<?php if($newArrivals->isNotEmpty()): ?>
<section class="px-4 mt-6" x-data="productCarousel()">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2.5">
            <span class="section-title-accent"></span>
            <h2 class="text-lg font-bold" style="color:var(--text-primary);"><?php echo e(__('messages.home.new_arrivals')); ?></h2>
        </div>
        <div class="flex items-center gap-2">
            <button @click="next()" class="carousel-arrow-btn" aria-label="التالي"><i class="fas fa-chevron-right text-xs"></i></button>
            <button @click="prev()" class="carousel-arrow-btn" aria-label="السابق"><i class="fas fa-chevron-left text-xs"></i></button>
            <a href="<?php echo e(route('products.index', ['filter' => 'new'])); ?>" class="text-sm font-semibold" style="color:#C9A84C;"><?php echo e(__('messages.home.view_all')); ?> &gt;</a>
        </div>
    </div>
    <div class="scroll-x -mx-4 px-4 pb-2" x-ref="track" style="scroll-snap-type:x mandatory;">
        <div class="flex gap-2 md:gap-3">
        <?php $__currentLoopData = $newArrivals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="product-card flex-shrink-0" data-pid="<?php echo e($product->id); ?>" style="width:46vw;max-width:200px;min-width:140px;scroll-snap-align:start;">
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
                     alt="<?php echo e(localized($product, 'name')); ?>" loading="lazy" class="card-img">
                <?php else: ?>
                <div class="card-img flex items-center justify-center" style="background:#E8E6E2;">
                    <i class="fas fa-image text-2xl" style="color:var(--text-hint);"></i>
                </div>
                <?php endif; ?>
                <?php if($product->discount_percentage): ?>
                <span class="discount-badge">-<?php echo e($product->discount_percentage); ?>%</span>
                <?php endif; ?>
            </a>
            <button type="button" class="wishlist-btn" aria-label="<?php echo e(__('messages.product.add_to_wishlist')); ?>">
                <i class="far fa-heart"></i>
            </button>
            <div class="p-2">
                <p class="product-name"><?php echo e(localized($product, 'name')); ?></p>
                <div class="flex items-center gap-1 mt-0.5">
                    <div class="rating-stars">
                        <i class="fas fa-star<?php echo e(($product->rating_avg ?? 4) >= 1 ? '' : ' empty'); ?>"></i>
                        <i class="fas fa-star<?php echo e(($product->rating_avg ?? 4) >= 2 ? '' : ' empty'); ?>"></i>
                        <i class="fas fa-star<?php echo e(($product->rating_avg ?? 4) >= 3 ? '' : ' empty'); ?>"></i>
                        <i class="fas fa-star<?php echo e(($product->rating_avg ?? 4) >= 4 ? '' : ' empty'); ?>"></i>
                        <i class="fas fa-star<?php echo e(($product->rating_avg ?? 4) >= 5 ? '' : ' empty'); ?>"></i>
                    </div>
                    <span class="rating-count">(<?php echo e($product->reviews_count ?? $product->rating_count ?? 0); ?>)</span>
                </div>
                <div class="flex items-center justify-between mt-1">
                    <div>
                        <div class="flex items-center">
                            <span class="product-price">EGP <?php echo e(number_format($product->price, 0)); ?></span>
                            <?php if($product->compare_price): ?>
                            <span class="product-price-old">EGP <?php echo e(number_format($product->compare_price, 0)); ?></span>
                            <?php endif; ?>
                        </div>
                        <?php
                            $hColors = []; $hSizes = [];
                            if ($product->relationLoaded('variants') && $product->variants->count()) {
                                $hAttrs = \Illuminate\Support\Facades\Cache::remember('home_card_attrs', 3600, function() {
                                    return \App\Models\Attribute::with(['values' => fn($q) => $q->orderBy('order')])
                                        ->where('is_visible', true)->get()->keyBy('id');
                                });
                                foreach ($product->variants as $v) {
                                    $vAttrs = $v->attributes ?? [];
                                    foreach ($vAttrs as $aid => $vid) {
                                        if (!isset($hAttrs[$aid])) continue;
                                        $attr = $hAttrs[$aid];
                                        $val = $attr->values->firstWhere('id', $vid);
                                        if (!$val) continue;
                                        if ($attr->type === 'color' && $val->color_code) {
                                            $k = 'c_' . $vid;
                                            if (!isset($hColors[$k])) $hColors[$k] = $val->color_code;
                                        } else {
                                            $k = 's_' . $aid . '_' . $vid;
                                            if (!isset($hSizes[$k])) $hSizes[$k] = $val->value_ar;
                                        }
                                    }
                                }
                            }
                        ?>
                        <?php if(!empty($hColors) || !empty($hSizes)): ?>
                        <div class="flex items-center gap-1 mt-1 overflow-hidden" style="max-height:16px;">
                            <?php $__currentLoopData = array_slice($hColors, 0, 4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="w-2.5 h-2.5 rounded-full border border-gray-300 inline-block flex-shrink-0" style="background:<?php echo e($code); ?>"></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php if(!empty($hColors) && !empty($hSizes)): ?>
                            <span class="text-[9px] text-gray-300 mx-0.5">|</span>
                            <?php endif; ?>
                            <?php $__currentLoopData = array_slice($hSizes, 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="text-[9px] font-semibold text-gray-500 uppercase flex-shrink-0"><?php echo e($label); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php if(count($hColors) > 4 || count($hSizes) > 3): ?>
                            <span class="text-[9px] text-gray-400 flex-shrink-0">+<?php echo e((count($hColors)-4)+(count($hSizes)-3)); ?></span>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <button class="cart-btn">
                        <i class="fas fa-shopping-bag"></i>
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>


<?php if($localBrands->isNotEmpty()): ?>
<section class="px-4 mt-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <?php $__currentLoopData = $localBrands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('products.index', ['brand' => $brand->slug])); ?>"
           class="relative block overflow-hidden rounded-xl md:rounded-2xl" style="height:140px; <?php echo e($brand->banner_image ? 'background:url(' . asset('storage/' . $brand->banner_image) . ') center/cover' : 'background:#1A1A1A'); ?>;">
            <?php if($brand->banner_image): ?>
            <img src="<?php echo e(asset('storage/' . $brand->banner_image)); ?>"
                 alt="<?php echo e(localized($brand, 'name')); ?>" loading="lazy"
                 class="w-full h-full object-cover md:h-64">
            <?php endif; ?>
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-4">
                <div class="text-white">
                    <h3 class="font-bold text-base md:text-lg"><?php echo e(localized($brand, 'name')); ?></h3>
                    <?php if(!empty(localized($brand, 'description'))): ?>
                    <p class="text-xs md:text-sm text-white/80"><?php echo e(localized($brand, 'description')); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php endif; ?>


<?php if($bestsellers->isNotEmpty()): ?>
<section class="px-4 mt-6" x-data="productCarousel()">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2.5">
            <span class="section-title-accent"></span>
            <h2 class="text-lg font-bold" style="color:var(--text-primary);"><?php echo e(__('messages.home.bestsellers')); ?></h2>
        </div>
        <div class="flex items-center gap-2">
            <button @click="next()" class="carousel-arrow-btn" aria-label="التالي"><i class="fas fa-chevron-right text-xs"></i></button>
            <button @click="prev()" class="carousel-arrow-btn" aria-label="السابق"><i class="fas fa-chevron-left text-xs"></i></button>
            <a href="<?php echo e(route('products.index', ['sort' => 'random'])); ?>" class="text-sm font-semibold" style="color:#C9A84C;"><?php echo e(__('messages.home.view_all')); ?> &gt;</a>
        </div>
    </div>
    <div class="scroll-x -mx-4 px-4 pb-2" x-ref="track" style="scroll-snap-type:x mandatory;">
        <div class="flex gap-2 md:gap-3">
        <?php $__currentLoopData = $bestsellers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="product-card flex-shrink-0" style="width:46vw;max-width:200px;min-width:140px;scroll-snap-align:start;">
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
                     alt="<?php echo e(localized($product, 'name')); ?>" loading="lazy" class="card-img">
                <?php else: ?>
                <div class="card-img flex items-center justify-center" style="background:#E8E6E2;">
                    <i class="fas fa-image text-2xl" style="color:var(--text-hint);"></i>
                </div>
                <?php endif; ?>
                <?php if($product->discount_percentage): ?>
                <span class="discount-badge">-<?php echo e($product->discount_percentage); ?>%</span>
                <?php endif; ?>
            </a>
            <button type="button" class="wishlist-btn" aria-label="<?php echo e(__('messages.product.add_to_wishlist')); ?>">
                <i class="far fa-heart"></i>
            </button>
            <div class="p-2">
                <p class="product-name"><?php echo e(localized($product, 'name')); ?></p>
                <div class="flex items-center gap-1 mt-0.5">
                    <div class="rating-stars">
                        <i class="fas fa-star<?php echo e(($product->rating_avg ?? 4) >= 1 ? '' : ' empty'); ?>"></i>
                        <i class="fas fa-star<?php echo e(($product->rating_avg ?? 4) >= 2 ? '' : ' empty'); ?>"></i>
                        <i class="fas fa-star<?php echo e(($product->rating_avg ?? 4) >= 3 ? '' : ' empty'); ?>"></i>
                        <i class="fas fa-star<?php echo e(($product->rating_avg ?? 4) >= 4 ? '' : ' empty'); ?>"></i>
                        <i class="fas fa-star<?php echo e(($product->rating_avg ?? 4) >= 5 ? '' : ' empty'); ?>"></i>
                    </div>
                    <span class="rating-count">(<?php echo e($product->reviews_count ?? $product->rating_count ?? 0); ?>)</span>
                </div>
                <div class="flex items-center justify-between mt-1">
                    <div>
                        <div class="flex items-center">
                            <span class="product-price">EGP <?php echo e(number_format($product->price, 0)); ?></span>
                            <?php if($product->compare_price): ?>
                            <span class="product-price-old">EGP <?php echo e(number_format($product->compare_price, 0)); ?></span>
                            <?php endif; ?>
                        </div>
                        <?php
                            $hColors = []; $hSizes = [];
                            if ($product->relationLoaded('variants') && $product->variants->count()) {
                                $hAttrs = \Illuminate\Support\Facades\Cache::remember('home_card_attrs', 3600, function() {
                                    return \App\Models\Attribute::with(['values' => fn($q) => $q->orderBy('order')])
                                        ->where('is_visible', true)->get()->keyBy('id');
                                });
                                foreach ($product->variants as $v) {
                                    $vAttrs = $v->attributes ?? [];
                                    foreach ($vAttrs as $aid => $vid) {
                                        if (!isset($hAttrs[$aid])) continue;
                                        $attr = $hAttrs[$aid];
                                        $val = $attr->values->firstWhere('id', $vid);
                                        if (!$val) continue;
                                        if ($attr->type === 'color' && $val->color_code) {
                                            $k = 'c_' . $vid;
                                            if (!isset($hColors[$k])) $hColors[$k] = $val->color_code;
                                        } else {
                                            $k = 's_' . $aid . '_' . $vid;
                                            if (!isset($hSizes[$k])) $hSizes[$k] = $val->value_ar;
                                        }
                                    }
                                }
                            }
                        ?>
                        <?php if(!empty($hColors) || !empty($hSizes)): ?>
                        <div class="flex items-center gap-1 mt-1 overflow-hidden" style="max-height:16px;">
                            <?php $__currentLoopData = array_slice($hColors, 0, 4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="w-2.5 h-2.5 rounded-full border border-gray-300 inline-block flex-shrink-0" style="background:<?php echo e($code); ?>"></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php if(!empty($hColors) && !empty($hSizes)): ?>
                            <span class="text-[9px] text-gray-300 mx-0.5">|</span>
                            <?php endif; ?>
                            <?php $__currentLoopData = array_slice($hSizes, 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="text-[9px] font-semibold text-gray-500 uppercase flex-shrink-0"><?php echo e($label); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php if(count($hColors) > 4 || count($hSizes) > 3): ?>
                            <span class="text-[9px] text-gray-400 flex-shrink-0">+<?php echo e((count($hColors)-4)+(count($hSizes)-3)); ?></span>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <button class="cart-btn">
                        <i class="fas fa-shopping-bag"></i>
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>


<?php if(isset($featured) && $featured->isNotEmpty()): ?>
<section class="px-4 mt-6" x-data="productCarousel()">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2.5">
            <span class="section-title-accent"></span>
            <h2 class="text-lg font-bold" style="color:var(--text-primary);"><?php echo e(__('messages.home.featured_products')); ?></h2>
        </div>
        <div class="flex items-center gap-2">
            <button @click="next()" class="carousel-arrow-btn" aria-label="التالي"><i class="fas fa-chevron-right text-xs"></i></button>
            <button @click="prev()" class="carousel-arrow-btn" aria-label="السابق"><i class="fas fa-chevron-left text-xs"></i></button>
            <a href="<?php echo e(route('products.index')); ?>" class="text-sm font-semibold" style="color:#C9A84C;"><?php echo e(__('messages.home.view_all')); ?> &gt;</a>
        </div>
    </div>
    <div class="scroll-x -mx-4 px-4 pb-2" x-ref="track" style="scroll-snap-type:x mandatory;">
        <div class="flex gap-2 md:gap-3">
        <?php $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="product-card flex-shrink-0" style="width:46vw;max-width:200px;min-width:140px;scroll-snap-align:start;">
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
                     alt="<?php echo e(localized($product, 'name')); ?>" loading="lazy" class="card-img">
                <?php else: ?>
                <div class="card-img flex items-center justify-center" style="background:#E8E6E2;">
                    <i class="fas fa-image text-2xl" style="color:var(--text-hint);"></i>
                </div>
                <?php endif; ?>
                <?php if($product->discount_percentage): ?>
                <span class="discount-badge">-<?php echo e($product->discount_percentage); ?>%</span>
                <?php endif; ?>
            </a>
            <button type="button" class="wishlist-btn" aria-label="<?php echo e(__('messages.product.add_to_wishlist')); ?>">
                <i class="far fa-heart"></i>
            </button>
            <div class="p-2">
                <p class="product-name"><?php echo e(localized($product, 'name')); ?></p>
                <div class="flex items-center gap-1 mt-0.5">
                    <div class="rating-stars">
                        <i class="fas fa-star<?php echo e(($product->rating_avg ?? 4) >= 1 ? '' : ' empty'); ?>"></i>
                        <i class="fas fa-star<?php echo e(($product->rating_avg ?? 4) >= 2 ? '' : ' empty'); ?>"></i>
                        <i class="fas fa-star<?php echo e(($product->rating_avg ?? 4) >= 3 ? '' : ' empty'); ?>"></i>
                        <i class="fas fa-star<?php echo e(($product->rating_avg ?? 4) >= 4 ? '' : ' empty'); ?>"></i>
                        <i class="fas fa-star<?php echo e(($product->rating_avg ?? 4) >= 5 ? '' : ' empty'); ?>"></i>
                    </div>
                    <span class="rating-count">(<?php echo e($product->reviews_count ?? $product->rating_count ?? 0); ?>)</span>
                </div>
                <div class="flex items-center justify-between mt-1">
                    <div>
                        <span class="product-price">EGP <?php echo e(number_format($product->price, 0)); ?></span>
                        <?php if($product->compare_price): ?>
                        <span class="product-price-old">EGP <?php echo e(number_format($product->compare_price, 0)); ?></span>
                        <?php endif; ?>
                    </div>
                    <button class="cart-btn">
                        <i class="fas fa-shopping-bag"></i>
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>


<section class="mt-8" style="background:#1A1A1A;">
    <div class="px-4 py-6 md:py-10">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
            <?php
                $features = [
                    ['icon' => 'fas fa-truck-fast', 'title' => __('messages.home.free_shipping'), 'desc' => __('messages.home.free_shipping_desc')],
                    ['icon' => 'fas fa-rotate-left', 'title' => __('messages.home.special_offers'), 'desc' => __('messages.product.easy_returns')],
                    ['icon' => 'fas fa-shield-halved', 'title' => __('messages.home.secure_payment'), 'desc' => __('messages.home.secure_payment_desc')],
                    ['icon' => 'fas fa-headset', 'title' => __('messages.home.support'), 'desc' => __('messages.home.support_desc')],
                ];
            ?>
            <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="feature-item flex flex-col items-center gap-1.5 md:gap-3">
                <div class="feature-icon-wrap">
                    <i class="<?php echo e($feat['icon']); ?>"></i>
                </div>
                <h3 class="text-white text-sm md:text-base font-bold"><?php echo e($feat['title']); ?></h3>
                <p class="text-white/50 text-xs md:text-sm"><?php echo e($feat['desc']); ?></p>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<button id="homeBackToTop" class="home-back-to-top" aria-label="العودة للأعلى">
    <i class="fa-solid fa-arrow-up"></i>
</button>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('styles'); ?>
<style>
.home-hero-mobile {
    border-bottom-left-radius: 24px;
    border-bottom-right-radius: 24px;
}

.home-discovery-shell {
    margin-top: -1.4rem;
    margin-bottom: 1rem;
}

.home-discovery-panel {
    background:
        radial-gradient(circle at top left, rgba(201, 168, 76, 0.16), transparent 32%),
        linear-gradient(135deg, #fffefb 0%, #f8f4e8 100%);
    border: 1px solid rgba(201, 168, 76, 0.18);
    border-radius: 28px;
    padding: 1.25rem;
    box-shadow: 0 20px 70px -35px rgba(26, 26, 26, 0.35);
    display: grid;
    gap: 1rem;
}

.home-discovery-copy h2 {
    font-size: 1.6rem;
    font-weight: 900;
    color: var(--text-primary);
    line-height: 1.15;
    margin: 0.4rem 0 0.6rem;
}

.home-discovery-copy p {
    color: var(--text-secondary);
    font-size: 0.95rem;
    line-height: 1.8;
    margin: 0;
}

.home-discovery-kicker {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.45rem 0.8rem;
    border-radius: 999px;
    background: rgba(201, 168, 76, 0.12);
    color: var(--gold-hover);
    font-size: 0.76rem;
    font-weight: 800;
    letter-spacing: 0.03em;
}

.home-discovery-cta {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    margin-top: 1rem;
}

.home-primary-cta,
.home-secondary-cta {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 46px;
    padding: 0.8rem 1.25rem;
    border-radius: 999px;
    font-weight: 800;
    transition: all 0.2s ease;
}

.home-primary-cta {
    background: var(--black-primary);
    color: #fff;
}

.home-primary-cta:hover {
    background: #000;
}

.home-secondary-cta {
    background: #fff;
    color: var(--text-primary);
    border: 1px solid rgba(26, 26, 26, 0.08);
}

.home-secondary-cta:hover {
    border-color: rgba(201, 168, 76, 0.45);
    color: var(--gold-hover);
}

.home-trust-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 0.75rem;
    margin-top: 1rem;
}

.home-trust-item {
    background: rgba(255, 255, 255, 0.72);
    border: 1px solid rgba(201, 168, 76, 0.12);
    border-radius: 18px;
    padding: 0.85rem 0.75rem;
    text-align: center;
}

.home-trust-item strong,
.home-quick-link-card strong,
.home-category-peek-copy strong {
    display: block;
}

.home-trust-item strong {
    font-family: 'Poppins', sans-serif;
    font-size: 1rem;
    color: var(--text-primary);
}

.home-trust-item span {
    display: block;
    margin-top: 0.2rem;
    color: var(--text-secondary);
    font-size: 0.75rem;
    line-height: 1.5;
}

.home-quick-links-grid,
.home-category-peek-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.8rem;
}

.home-quick-link-card,
.home-category-peek-card {
    display: block;
    background: #fff;
    border-radius: 20px;
    border: 1px solid rgba(26, 26, 26, 0.06);
    padding: 1rem;
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
}

.home-quick-link-card:hover,
.home-category-peek-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 18px 40px -28px rgba(26, 26, 26, 0.32);
    border-color: rgba(201, 168, 76, 0.24);
}

.home-quick-link-icon {
    width: 42px;
    height: 42px;
    border-radius: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, rgba(201, 168, 76, 0.2), rgba(201, 168, 76, 0.06));
    color: var(--gold-hover);
    margin-bottom: 0.9rem;
}

.home-quick-link-card strong,
.home-category-peek-copy strong {
    color: var(--text-primary);
    font-size: 0.95rem;
    font-weight: 800;
}

.home-quick-link-card span,
.home-category-peek-copy span {
    display: block;
    color: var(--text-secondary);
    font-size: 0.78rem;
    line-height: 1.6;
    margin-top: 0.35rem;
}

.home-quick-link-card em {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    color: var(--gold-hover);
    font-style: normal;
    font-size: 0.74rem;
    font-weight: 800;
    margin-top: 0.8rem;
}

.home-category-peek-card {
    padding: 0.7rem;
}

.home-category-peek-media {
    height: 108px;
    border-radius: 14px;
    overflow: hidden;
    background: #f5f1e6;
    margin-bottom: 0.75rem;
}

.home-category-peek-media img,
.home-category-peek-fallback {
    width: 100%;
    height: 100%;
}

.home-category-peek-media img {
    object-fit: cover;
}

.home-category-peek-fallback {
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--gold-hover);
    font-size: 1.25rem;
}

/* Section Title Accent */
.section-title-accent {
    display: inline-block;
    width: 4px;
    height: 20px;
    border-radius: 2px;
    background: linear-gradient(180deg, var(--gold) 0%, var(--gold-hover) 100%);
    flex-shrink: 0;
}

/* Desktop section spacing */
@media (min-width: 768px) {
    .home-discovery-shell {
        margin-top: -4.5rem;
        margin-bottom: 2rem;
    }

    .home-discovery-panel {
        grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr);
        padding: 1.8rem;
        gap: 1.25rem;
        align-items: start;
    }

    .home-discovery-copy {
        padding: 0.4rem 0.5rem 0.4rem 0;
    }

    .home-discovery-copy h2 {
        font-size: 2.35rem;
        max-width: 18ch;
    }

    .home-category-peek-grid {
        grid-column: 1 / -1;
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }

    .home-category-peek-media {
        height: 126px;
    }

    section.px-4.mt-6 { margin-top: 2.5rem; }
}

@media (max-width: 767px) {
    .home-trust-item {
        padding-inline: 0.45rem;
    }

    .home-trust-item strong {
        font-size: 0.88rem;
    }

    .home-trust-item span {
        font-size: 0.68rem;
    }

    .home-quick-links-grid,
    .home-category-peek-grid {
        grid-template-columns: 1fr;
    }
}

/* Carousel Arrow Button */
.carousel-arrow-btn {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    border: 1.5px solid #d1d5db;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #6b7280;
    background: white;
    cursor: pointer;
    transition: border-color .15s, color .15s, background .15s;
    flex-shrink: 0;
}
.carousel-arrow-btn:hover {
    border-color: var(--gold);
    color: var(--gold-hover);
    background: var(--gold-light);
}

/* Product Card Hover (desktop) */
@media (min-width: 768px) {
    .product-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 40px -8px rgba(0,0,0,0.12);
    }
    .product-card .card-img {
        transition: transform 0.5s ease;
    }
    .product-card:hover .card-img {
        transform: scale(1.06);
    }
}

/* Features Strip */
.feature-item {
    padding: 1rem 0.5rem;
    border-radius: 16px;
    transition: background 0.3s ease, transform 0.3s ease;
}
@media (min-width: 768px) {
    .feature-item:hover {
        background: rgba(201,168,76,0.06);
        transform: translateY(-2px);
    }
}
.feature-icon-wrap {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: rgba(201,168,76,0.12);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.3s ease, transform 0.3s ease;
}
@media (min-width: 768px) {
    .feature-item:hover .feature-icon-wrap {
        background: rgba(201,168,76,0.2);
        transform: scale(1.1);
    }
}
.feature-icon-wrap i {
    color: var(--gold);
    font-size: 18px;
}
@media (min-width: 768px) {
    .feature-icon-wrap i { font-size: 20px; }
}

/* Back to Top */
.home-back-to-top {
    position: fixed;
    bottom: 5rem;
    inset-inline-end: 1.5rem;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--gold) 0%, var(--gold-hover) 100%);
    color: #fff;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    box-shadow: 0 4px 20px rgba(201,168,76,0.35);
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: all 0.3s ease;
    z-index: 40;
}
.home-back-to-top.visible {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}
.home-back-to-top:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 24px rgba(201,168,76,0.45);
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>

<script>
function productCarousel() {
    return {
        track: null,
        scrollStep: 210,
        init() {
            this.track = this.$refs.track;
        },
        prev() {
            if (!this.track) return;
            // RTL: positive left scrolls toward start (right side)
            this.track.scrollBy({ left: this.scrollStep, behavior: 'smooth' });
        },
        next() {
            if (!this.track) return;
            // RTL: negative left scrolls toward end (left side)
            this.track.scrollBy({ left: -this.scrollStep, behavior: 'smooth' });
        }
    };
}
</script>

<script>
(function() {
    var CONFIG = {
        interval: <?php echo e($sliderInterval); ?>,
        desktopInterval: <?php echo e($sliderDesktopInterval); ?>,
        effect: '<?php echo e($sliderEffect); ?>',
        duration: <?php echo e($sliderTransitionDuration); ?>

    };

    function initSlider(containerId, dotsId) {
        var container = document.getElementById(containerId);
        if (!container) return;
        var slides = container.querySelectorAll('.hero-slide');
        var dots = dotsId ? document.getElementById(dotsId) : null;
        if (slides.length < 2) return;
        var current = 0;
        var isSliding = false;

        function goTo(index) {
            if (isSliding) return;
            isSliding = true;

            slides.forEach(function(s, i) {
                if (CONFIG.effect === 'slide') {
                    s.style.transition = 'transform ' + CONFIG.duration + 'ms ease-in-out';
                    s.style.transform = i === index ? 'translateX(0)' : (i < index ? 'translateX(-100%)' : 'translateX(100%)');
                } else {
                    s.classList.toggle('opacity-100', i === index);
                    s.classList.toggle('z-10', i === index);
                    s.classList.toggle('opacity-0', i !== index);
                    s.classList.toggle('z-0', i !== index);
                }
            });

            if (dots) {
                var dotEls = dots.querySelectorAll('.slider-dot');
                dotEls.forEach(function(d, i) { d.classList.toggle('active', i === index); });
            }
            current = index;
            setTimeout(function() { isSliding = false; }, CONFIG.duration + 50);
        }

        setInterval(function() { goTo((current + 1) % slides.length); }, CONFIG.interval);

        if (dots) {
            dots.querySelectorAll('.slider-dot').forEach(function(dot) {
                dot.addEventListener('click', function() { goTo(parseInt(this.dataset.index)); });
            });
        }
    }
    initSlider('heroSliderMobile', 'sliderDotsMobile');

    var desktopContainer = document.getElementById('heroSliderDesktop');
    if (desktopContainer) {
        var slides = desktopContainer.querySelectorAll('.hero-slide');
        if (slides.length > 1) {
            var current = 0;
            var isSliding = false;
            function goToDesktop(index) {
                if (isSliding) return;
                isSliding = true;
                slides.forEach(function(s, i) {
                    if (CONFIG.effect === 'fade') {
                        s.classList.toggle('opacity-100', i === index);
                        s.classList.toggle('z-10', i === index);
                        s.classList.toggle('opacity-0', i !== index);
                        s.classList.toggle('z-0', i !== index);
                    } else {
                        s.classList.add('hidden');
                    }
                });
                if (CONFIG.effect !== 'fade') {
                    slides[index].classList.remove('hidden');
                }
                current = index;
                setTimeout(function() { isSliding = false; }, CONFIG.duration + 50);
            }
            setInterval(function() { goToDesktop((current + 1) % slides.length); }, CONFIG.desktopInterval);
        }
    }
})();
</script>


<script>
(function() {
    function pad(n) { return n < 10 ? '0' + n : '' + n; }

    function updateAll() {
        var now = new Date().getTime();
        document.querySelectorAll('[data-flash-countdown]').forEach(function(el) {
            var ts = parseInt(el.dataset.flashCountdown);
            if (!ts) return;
            var diff = Math.max(0, Math.floor((ts * 1000 - now) / 1000));
            el.querySelector('.cd-h').textContent = pad(Math.floor(diff / 3600));
            el.querySelector('.cd-m').textContent = pad(Math.floor((diff % 3600) / 60));
            el.querySelector('.cd-s').textContent = pad(diff % 60);
        });
    }
    updateAll();
    setInterval(updateAll, 1000);
})();
</script>


<script>
function wlToast(msg) {
    var t = document.getElementById('wishlist-toast') || document.getElementById('wl-toast');
    if (t) {
        t.textContent = msg;
        t.classList.remove('opacity-0', 'translate-y-4');
        clearTimeout(window.__wlT);
        window.__wlT = setTimeout(function(){ t.classList.add('opacity-0','translate-y-4'); }, 2200);
    }
}
document.addEventListener('click', function(e) {
    // Wishlist toggle
    var wBtn = e.target.closest('.wishlist-btn');
    if (wBtn) {
        e.preventDefault();
        e.stopPropagation();
        var card = wBtn.closest('[data-pid]');
        if (!card) return;
        var pid = card.dataset.pid;
        if (!pid) return;
        fetch('/wishlist/toggle', {
            method: 'POST',
            headers: {'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]')?.content,'X-Requested-With':'XMLHttpRequest'},
            body: JSON.stringify({product_id: pid})
        }).then(function(r){return r.json()}).then(function(d){
            wBtn.classList.toggle('liked', d.action === 'added');
            document.dispatchEvent(new CustomEvent('wishlist-updated'));
        }).catch(function(){
            wlToast('حدث خطأ، حاولي مرة أخرى');
            wBtn.classList.toggle('liked');
        });
        return;
    }
    // Cart add
    var cBtn = e.target.closest('.cart-btn');
    if (cBtn) {
        e.preventDefault();
        e.stopPropagation();
        var card = cBtn.closest('[data-pid]');
        if (!card) return;
        var pid = card.dataset.pid;
        if (!pid) return;
        cBtn.disabled = true;
        fetch('/cart/add', {
            method: 'POST',
            headers: {'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]')?.content,'X-Requested-With':'XMLHttpRequest'},
            body: JSON.stringify({product_id: pid, quantity: 1})
        }).then(function(r){return r.json()}).then(function(d){
            document.dispatchEvent(new CustomEvent('cart-updated'));
            if (d.message) wlToast(d.message);
        }).catch(function(){
            wlToast('حدث خطأ، حاولي مرة أخرى');
        }).finally(function(){
            cBtn.disabled = false;
        });
        return;
    }
});

// Back to Top
(function() {
    var btn = document.getElementById('homeBackToTop');
    if (!btn) return;
    window.addEventListener('scroll', function() {
        if (window.scrollY > 400) {
            btn.classList.add('visible');
        } else {
            btn.classList.remove('visible');
        }
    }, { passive: true });
    btn.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
})();
</script>


<div id="wishlist-toast" class="fixed bottom-24 left-1/2 -translate-x-1/2 translate-y-4 z-50 rounded-xl bg-gray-900 px-4 py-3 text-sm font-semibold text-white opacity-0 shadow-lg transition-all duration-300 pointer-events-none"></div>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/style-masr/resources/views/home.blade.php ENDPATH**/ ?>