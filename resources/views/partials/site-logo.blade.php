{{--
    The store's name as lettering, black on light and white on dark. No emblem: the owner had the gold one removed.
    An image uploaded in the settings wins; it may have black lettering, so it sits on white.
    $wordClass sets the height ($imageClass for an uploaded image).
--}}
@php($uploadedLogo = \App\Models\Setting::get('site_logo'))
@if($uploadedLogo)
    <img src="{{ str_starts_with($uploadedLogo, 'http') ? $uploadedLogo : asset('storage/' . $uploadedLogo) }}" alt="Style Masr"
         class="{{ $imageClass ?? 'h-9 desktop-logo' }} w-auto max-w-[180px] object-contain logo-tile rounded-[6px] p-0.5">
@else
    <img src="{{ asset('images/logo-word.webp') }}" alt="Style Masr" width="403" height="86" class="{{ $wordClass ?? 'h-[26px] lg:h-[34px]' }} w-auto brightness-0 dark:invert">
@endif
