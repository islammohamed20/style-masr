@php
    $isRtl = app()->getLocale() === 'ar';
    $contactPhone = \App\Models\Setting::get('contact_phone');
    $contactEmail = \App\Models\Setting::get('email');
    $whatsappNumber = \App\Models\Setting::get('whatsapp_number');
    $whatsappUrl = \App\Models\Setting::get('whatsapp_url') ?: ($whatsappNumber ? 'https://wa.me/' . preg_replace('/\D+/', '', $whatsappNumber) : null);
    $socials = array_filter([
        'instagram' => \App\Models\Setting::get('instagram_url'),
        'facebook' => \App\Models\Setting::get('facebook_url'),
        'tiktok' => \App\Models\Setting::get('tiktok_url'),
        'whatsapp' => $whatsappUrl,
    ], fn ($u) => !empty($u) && $u !== '#');
    $otherLocale = $isRtl ? 'en' : 'ar';
    $currentRoute = $currentRoute ?? (request()->route() ? request()->route()->getName() : '');
@endphp

{{-- ============ FOOTER ============ --}}
<footer class="site-footer bg-bar text-muted border-t border-line mt-10 md:mt-14">
    <div class="container-lux pt-10 pb-8">
        <div class="grid grid-cols-2 md:grid-cols-12 gap-x-6 gap-y-9">
            <div class="col-span-2 md:col-span-4">
                <a href="{{ route('home') }}" class="inline-flex" aria-label="Style Masr">@include('partials.site-logo', ['imageClass' => 'h-16', 'wordClass' => 'h-10'])</a>
                <p class="mt-4 max-w-sm text-sm leading-7">{{ __('messages.ui.footer_about') }}</p>
                @if(!empty($socials))
                <div class="mt-5 flex items-center gap-3">
                    @foreach($socials as $network => $url)
                    <a href="{{ $url }}" target="_blank" rel="noopener" class="w-11 h-11 inline-flex items-center justify-center rounded-full border border-line-strong text-ink hover:bg-ink hover:text-paper transition" aria-label="{{ ucfirst($network) }}">
                        <i class="fab fa-{{ $network === 'facebook' ? 'facebook-f' : $network }} text-sm"></i>
                    </a>
                    @endforeach
                </div>
                @endif
            </div>

            <div class="md:col-span-2">
                <h3 class="lux-footer-head">{{ __('messages.ui.footer_shop') }}</h3>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('products.index', ['filter' => 'new']) }}" class="hover:text-ink">{{ __('messages.ui.new_in') }}</a></li>
                    <li><a href="{{ route('products.index') }}" class="hover:text-ink">{{ __('messages.ui.shop_all') }}</a></li>
                    <li><a href="{{ route('products.index', ['sort' => 'popular']) }}" class="hover:text-ink">{{ __('messages.ui.bestsellers') }}</a></li>
                    <li><a href="{{ route('products.index', ['filter' => 'sale']) }}" class="hover:text-ink">{{ __('messages.ui.offers') }}</a></li>
                </ul>
            </div>

            <div class="md:col-span-3">
                <h3 class="lux-footer-head">{{ __('messages.ui.footer_help') }}</h3>
                <ul class="space-y-3 text-sm">
                    @auth
                    <li><a href="{{ route('orders.index') }}" class="hover:text-ink">{{ __('messages.ui.track_order') }}</a></li>
                    @endauth
                    <li><a href="{{ route('page.show', 'return-policy') }}" class="hover:text-ink">{{ __('messages.ui.returns') }}</a></li>
                    <li><a href="{{ route('page.show', 'privacy-policy') }}" class="hover:text-ink">{{ __('messages.ui.privacy') }}</a></li>
                    <li><a href="{{ route('page.show', 'terms-and-conditions') }}" class="hover:text-ink">{{ __('messages.ui.terms') }}</a></li>
                </ul>
            </div>

            <div class="col-span-2 md:col-span-3">
                <h3 class="lux-footer-head">{{ __('messages.ui.footer_contact') }}</h3>
                <ul class="space-y-3 text-sm">
                    @if($whatsappUrl)
                    <li><a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 hover:text-ink"><i class="fab fa-whatsapp"></i> WhatsApp</a></li>
                    @endif
                    @if($contactPhone)
                    <li><a href="tel:{{ preg_replace('/[^\d+]/', '', $contactPhone) }}" class="hover:text-ink" dir="ltr">{{ $contactPhone }}</a></li>
                    @endif
                    @if($contactEmail)
                    <li><a href="mailto:{{ $contactEmail }}" class="hover:text-ink">{{ $contactEmail }}</a></li>
                    @endif
                    <li>{{ __('messages.footer.address') }}</li>
                </ul>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-line flex flex-col md:flex-row items-center justify-between gap-5 text-sm text-muted">
            <p>&copy; {{ date('Y') }} Style Masr. {{ __('messages.ui.all_rights') }}</p>
            <div class="flex items-center gap-5">
                @foreach(app(\App\Services\Payment\PaymentService::class)->availableMethods() as $method)
                <span>{{ __('messages.ui.' . ['cod' => 'cod', 'paymob' => 'pay_paymob', 'fawry' => 'fawry'][$method]) }}</span>
                @endforeach
                <a href="{{ route('language.switch', ['locale' => $otherLocale, 'redirect' => url()->full()]) }}" class="hover:text-ink" hreflang="{{ $otherLocale }}">{{ $isRtl ? 'English' : 'العربية' }}</a>
            </div>
        </div>
    </div>
</footer>

{{-- ============ MOBILE BOTTOM BAR ============ --}}
@php
    $bagActive = in_array($currentRoute, ['cart.index', 'checkout.index', 'checkout.success']);
    $profileActive = in_array($currentRoute, ['profile.edit', 'profile.show', 'login', 'register.selection']);
@endphp
<nav class="fixed bottom-0 inset-x-0 z-40 md:hidden bg-white border-t border-line pb-[var(--safe-area-bottom)]" aria-label="{{ __('messages.ui.menu') }}">
    <div class="grid grid-cols-5 h-14 text-xs">
        <a href="{{ route('home') }}" class="lux-tab {{ $currentRoute === 'home' ? 'is-active' : '' }}">
            <svg class="w-[22px] h-[22px]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 11l8-7 8 7v9h-5v-6H9v6H4z"/></svg>
            <span>{{ __('messages.ui.home') }}</span>
        </a>
        <button type="button" @click="mobileMenuOpen = true" class="lux-tab {{ request('category') ? 'is-active' : '' }}">
            <svg class="w-[22px] h-[22px]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linejoin="round" d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/></svg>
            <span>{{ __('messages.ui.categories') }}</span>
        </button>
        <a href="{{ route('products.index', ['filter' => 'sale']) }}" class="lux-tab {{ request('filter') === 'sale' ? 'is-active' : '' }}">
            <svg class="w-[22px] h-[22px]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linejoin="round" d="M4 4h8l8 8-8 8-8-8z"/><circle cx="8.5" cy="8.5" r="1.2"/></svg>
            <span>{{ __('messages.ui.offers') }}</span>
        </a>
        <a href="{{ route('cart.index') }}" class="lux-tab {{ $bagActive ? 'is-active' : '' }}">
            <span class="relative">
                <svg class="w-[22px] h-[22px]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h13.5l-1 12H6.25l-1-12zM9 8.25V7a3 3 0 016 0v1.25"/></svg>
                <span id="cart-badge-mobile" class="lux-count {{ $navbarCartCount > 0 ? '' : 'hidden' }}">{{ $navbarCartCount }}</span>
            </span>
            <span>{{ __('messages.ui.bag') }}</span>
        </a>
        <a href="{{ auth()->check() ? route('profile.edit') : route('login') }}" class="lux-tab {{ $profileActive ? 'is-active' : '' }}">
            <svg class="w-[22px] h-[22px]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" d="M15.75 7a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.75 20.25a7.25 7.25 0 0114.5 0"/></svg>
            <span>{{ __('messages.ui.account') }}</span>
        </a>
    </div>
</nav>
