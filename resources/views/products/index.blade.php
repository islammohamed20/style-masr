@extends('layouts.frontend')

@php
    $isRtl = app()->getLocale() === 'ar';
    $activeCategory = request('category') ? $categories->firstWhere('slug', request('category')) : null;
    $activeBrand = request('brand') ? $brands->firstWhere('slug', request('brand')) : null;
    $filter = request('filter');
    $pageTitle = $activeCategory ? localized($activeCategory, 'name')
        : ($activeBrand ? localized($activeBrand, 'name')
        : ($filter === 'new' ? __('messages.ui.new_in')
        : ($filter === 'sale' ? __('messages.ui.sale')
        : (request('sort') === 'popular' ? __('messages.ui.bestsellers')
        : (request('search') ? '“' . request('search') . '”' : __('messages.ui.shop_all'))))));
    $currentSort = request('sort', $filter === 'new' ? 'newest' : 'random');
    $sorts = [
        'random' => __('messages.ui.sort_recommended'),
        'newest' => __('messages.products.sort_newest'),
        'popular' => __('messages.products.sort_popular'),
        'price_low' => __('messages.products.sort_price_low'),
        'price_high' => __('messages.products.sort_price_high'),
    ];
    $hasFilters = request()->hasAny(['category', 'brand', 'min_price', 'max_price', 'search', 'filter']);
@endphp

@section('title', $pageTitle . ' — Style Masr')

@section('body_bg', 'bg-ivory')

@section('content')
<div x-data="{ filterOpen: false }">

    {{-- ============ PAGE HEADER ============ --}}
    <div class="container-lux pt-4 lg:pt-6 pb-3 lg:pb-4">
        <nav class="hidden md:block text-sm text-muted mb-2" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-ink">{{ __('messages.ui.home') }}</a>
            <span class="mx-1.5">/</span>
            <span class="text-ink">{{ $pageTitle }}</span>
        </nav>
        <div class="flex items-end justify-between gap-4">
            <h1 class="text-2xl lg:text-3xl font-extrabold leading-tight min-w-0 break-words">{{ $pageTitle }} <span class="text-sm font-normal text-muted whitespace-nowrap">{{ __('messages.ui.results', ['count' => $products->total()]) }}</span></h1>
            <label class="hidden lg:inline-flex items-center gap-2 text-sm shrink-0">
                <span class="text-muted">{{ __('messages.ui.sort') }}</span>
                <select onchange="window.location.href=this.value" class="h-11 rounded-[6px] border-line-strong bg-white ps-3 pe-9 text-sm font-bold focus:ring-0 focus:border-ink cursor-pointer rtl:ps-9 rtl:pe-3 rtl:[background-position:left_0.5rem_center]">
                    @foreach($sorts as $val => $label)
                    <option value="{{ route('products.index', array_merge(request()->except(['sort', 'page', 'seed', 'per']), ['sort' => $val])) }}" {{ $currentSort === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
        </div>
    </div>

    {{-- ============ FILTER BAR (mobile / tablet) ============ --}}
    <div class="lg:hidden sticky top-[108px] z-30 bg-white border-y border-line">
        <button type="button" @click="filterOpen = true" class="container-lux h-12 flex items-center justify-between text-sm font-bold">
            <span class="inline-flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M4 7h10M18 7h2M4 17h4M12 17h8M14 5v4M8 15v4"/></svg>
                {{ __('messages.ui.filter') }}
            </span>
            <span class="font-normal text-muted">{{ $sorts[$currentSort] ?? '' }}</span>
        </button>
    </div>

    <div class="container-lux pt-2 lg:pt-0 !px-2 sm:!px-5 lg:!px-6">
        <div class="lg:grid lg:grid-cols-[230px_minmax(0,1fr)] lg:gap-3.5 lg:items-start">

            {{-- ============ SIDEBAR (desktop) ============ --}}
            <aside class="hidden lg:block sticky top-[84px]">
                <div class="panel p-5 space-y-7 text-[15px] max-h-[calc(100vh-100px)] overflow-y-auto">
                    @if($categories->isNotEmpty())
                    <div>
                        <h2 class="eyebrow mb-3">{{ __('messages.ui.categories') }}</h2>
                        <ul>
                            @foreach($categories as $category)
                            <li><a href="{{ route('products.index', array_merge(request()->except(['category', 'page']), ['category' => $category->slug])) }}"
                                   class="{{ request('category') === $category->slug ? 'font-extrabold' : 'text-muted hover:text-ink' }} flex items-center min-h-[36px]">{{ localized($category, 'name') }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if($brands->isNotEmpty())
                    <div>
                        <h2 class="eyebrow mb-3">{{ __('messages.ui.brands') }}</h2>
                        <ul>
                            @foreach($brands as $brand)
                            <li><a href="{{ route('products.index', array_merge(request()->except(['brand', 'page']), ['brand' => $brand->slug])) }}"
                                   class="{{ request('brand') === $brand->slug ? 'font-extrabold' : 'text-muted hover:text-ink' }} flex items-center min-h-[36px]">{{ localized($brand, 'name') }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('products.index') }}" method="GET">
                        @foreach(request()->except(['min_price', 'max_price', 'page', 'seed', 'per']) as $k => $v)
                            @if(is_string($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
                        @endforeach
                        <h2 class="eyebrow mb-3">{{ __('messages.ui.price') }} <span class="text-muted font-normal">({{ $isRtl ? 'ج.م' : 'EGP' }})</span></h2>
                        <div class="flex items-center gap-2">
                            <input type="number" name="min_price" min="0" placeholder="{{ __('messages.ui.from') }}" value="{{ request('min_price') }}" class="input-field !py-2 !px-3 text-sm">
                            <span class="text-muted-300">–</span>
                            <input type="number" name="max_price" min="0" placeholder="{{ __('messages.ui.to') }}" value="{{ request('max_price') }}" class="input-field !py-2 !px-3 text-sm">
                        </div>
                        <button type="submit" class="btn-outline w-full mt-3 !py-2.5 text-sm">{{ __('messages.ui.apply') }}</button>
                    </form>

                    @if($hasFilters)
                    <a href="{{ route('products.index') }}" class="inline-block text-muted underline underline-offset-4 hover:text-ink">{{ __('messages.ui.clear_all') }}</a>
                    @endif
                </div>
            </aside>

            {{-- ============ GRID ============ --}}
            <div>
                @if($products->isNotEmpty())
                <div id="products-grid" class="market-grid sm:grid-cols-3 xl:grid-cols-4">
                    @foreach($products as $product)
                        @include('partials.product-card', ['product' => $product, 'eager' => $loop->index < 4])
                    @endforeach
                </div>

                @if($products->hasMorePages())
                <div class="mt-7 flex flex-col items-center gap-3" id="load-more-container">
                    <p class="text-sm text-muted" id="load-more-progress">{{ $products->lastItem() }} / {{ $products->total() }}</p>
                    <button type="button" id="load-more-btn" data-next-page="{{ $products->currentPage() + 1 }}" data-seed="{{ $randomSeed }}" class="btn-outline min-w-[220px]">
                        <span>{{ __('messages.ui.load_more') }}</span>
                        <i class="fas fa-spinner fa-spin hidden" id="load-more-spinner"></i>
                    </button>
                </div>
                @endif
                @else
                <div class="panel py-16 px-6 text-center">
                    <h2 class="display-title text-3xl">{{ __('messages.ui.no_results_title') }}</h2>
                    <p class="mt-4 text-muted">{{ __('messages.ui.no_results_text') }}</p>
                    <a href="{{ route('products.index') }}" class="btn-primary mt-8">{{ __('messages.ui.shop_all') }}</a>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ============ FILTER DRAWER (mobile / tablet) ============ --}}
    <div x-show="filterOpen" x-cloak class="fixed inset-0 z-[60] lg:hidden" role="dialog" aria-modal="true" @keydown.escape.window="filterOpen = false">
        <div class="absolute inset-0 bg-black/50" @click="filterOpen = false"></div>
        <form action="{{ route('products.index') }}" method="GET"
              class="absolute inset-y-0 end-0 w-[88%] max-w-sm bg-white flex flex-col"
              x-show="filterOpen"
              x-transition:enter="transition ease-out duration-300" x-transition:enter-start="{{ $isRtl ? '-translate-x-full' : 'translate-x-full' }}" x-transition:enter-end="translate-x-0"
              x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="{{ $isRtl ? '-translate-x-full' : 'translate-x-full' }}">
            @foreach(request()->only(['search', 'filter', 'brand']) as $k => $v)
                @if(is_string($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
            @endforeach
            <div class="flex items-center justify-between h-14 px-5 border-b border-line">
                <p class="font-extrabold text-lg">{{ __('messages.ui.filter') }}</p>
                <button type="button" @click="filterOpen = false" class="w-10 h-10 -me-2 inline-flex items-center justify-center" aria-label="{{ __('messages.ui.close') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>
            <div class="flex-1 overflow-y-auto px-5 py-6 space-y-9">
                @if($categories->isNotEmpty())
                <fieldset>
                    <legend class="eyebrow mb-3">{{ __('messages.ui.categories') }}</legend>
                    <div class="flex flex-wrap gap-2">
                        @foreach($categories as $category)
                        <label class="cursor-pointer">
                            <input type="radio" name="category" value="{{ $category->slug }}" {{ request('category') === $category->slug ? 'checked' : '' }} class="sr-only peer">
                            <span class="chip peer-checked:bg-ink peer-checked:text-paper peer-checked:border-ink">{{ localized($category, 'name') }}</span>
                        </label>
                        @endforeach
                    </div>
                </fieldset>
                @endif
                <fieldset>
                    <legend class="eyebrow mb-3">{{ __('messages.ui.price') }} ({{ $isRtl ? 'ج.م' : 'EGP' }})</legend>
                    <div class="flex items-center gap-2">
                        <input type="number" name="min_price" min="0" placeholder="{{ __('messages.ui.from') }}" value="{{ request('min_price') }}" class="input-field !py-2.5 text-sm">
                        <span class="text-muted-300">–</span>
                        <input type="number" name="max_price" min="0" placeholder="{{ __('messages.ui.to') }}" value="{{ request('max_price') }}" class="input-field !py-2.5 text-sm">
                    </div>
                </fieldset>
                <fieldset>
                    <legend class="eyebrow mb-3">{{ __('messages.ui.sort') }}</legend>
                    <div class="space-y-1">
                        @foreach($sorts as $val => $label)
                        <label class="flex items-center gap-3 py-2 cursor-pointer">
                            <input type="radio" name="sort" value="{{ $val }}" {{ $currentSort === $val ? 'checked' : '' }} class="text-ink focus:ring-ink border-line-strong">
                            <span class="text-sm">{{ $label }}</span>
                        </label>
                        @endforeach
                    </div>
                </fieldset>
            </div>
            <div class="p-5 border-t border-line grid grid-cols-2 gap-3">
                <a href="{{ route('products.index') }}" class="btn-outline !px-3">{{ __('messages.ui.clear_all') }}</a>
                <button type="submit" class="btn-primary !px-3">{{ __('messages.ui.apply') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var grid = document.getElementById('products-grid');
    var btn = document.getElementById('load-more-btn');
    if (!grid || !btn) return;
    var spinner = document.getElementById('load-more-spinner');
    var container = document.getElementById('load-more-container');
    var progress = document.getElementById('load-more-progress');

    btn.addEventListener('click', function () {
        var nextPage = btn.getAttribute('data-next-page');
        if (!nextPage) return;
        var url = new URL(window.location.href);
        url.searchParams.set('page', nextPage);
        url.searchParams.set('seed', btn.getAttribute('data-seed'));
        spinner.classList.remove('hidden');
        btn.disabled = true;

        fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.text(); })
            .then(function (html) {
                var doc = new DOMParser().parseFromString(html, 'text/html');
                var newGrid = doc.getElementById('products-grid');
                if (newGrid) Array.from(newGrid.children).forEach(function (card) { grid.appendChild(card); });
                var nextBtn = doc.getElementById('load-more-btn');
                var nextProgress = doc.getElementById('load-more-progress');
                if (nextBtn) {
                    btn.setAttribute('data-next-page', nextBtn.getAttribute('data-next-page'));
                    btn.disabled = false;
                    if (progress && nextProgress) progress.textContent = nextProgress.textContent;
                } else {
                    container.remove();
                }
            })
            .catch(function () { btn.disabled = false; })
            .finally(function () { spinner.classList.add('hidden'); });
    });
});
</script>
@endpush
