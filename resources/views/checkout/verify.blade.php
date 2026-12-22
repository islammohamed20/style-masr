@extends('layouts.frontend')

@section('title', __('messages.ui.co_verify_title') . ' — Style Masr')

@section('content')
<div class="container-lux py-12 md:py-20">
    <div class="max-w-md mx-auto text-center">
        <h1 class="display-title text-4xl">{{ __('messages.ui.co_verify_title') }}</h1>
        <p class="mt-4 text-muted">{{ __('messages.ui.co_verify_text') }}<br><strong class="text-ink font-medium" dir="ltr">{{ $email }}</strong></p>

        @if(session('status'))
        <p class="mt-6 text-sm text-success-green" role="status">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('checkout.verify.submit') }}" class="mt-8 text-start"
              x-data="{ sending: false }" @submit="sending = true">
            @csrf
            <label for="code" class="block text-sm font-medium mb-2">{{ __('messages.ui.co_code') }}</label>
            <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="12" required autofocus dir="ltr"
                   class="input-field text-center text-2xl tracking-[0.4em] tabular-nums {{ $errors->has('code') ? '!border-sale' : '' }}"
                   @error('code') aria-invalid="true" aria-describedby="code-error" @enderror>
            @error('code')
            <p id="code-error" class="mt-2 text-sm text-sale" role="alert">{{ $message }}</p>
            @enderror

            <div class="mt-6 flex items-center justify-between border-t border-line pt-4 text-sm">
                <span class="text-muted">{{ __('messages.ui.co_total') }}</span>
                <span class="font-medium tabular-nums">{{ money($total) }}</span>
            </div>
            <button type="submit" class="btn-primary w-full mt-4" :disabled="sending">{{ __('messages.ui.co_confirm') }}</button>
        </form>

        <div class="mt-8 space-y-3 text-sm text-muted">
            <p>{{ __('messages.ui.co_spam') }}</p>
            <form method="POST" action="{{ route('checkout.verify.resend') }}" x-data="{ left: {{ (int) $resendIn }} }"
                  x-init="const t = setInterval(() => { if (left > 0) left--; else clearInterval(t) }, 1000)">
                @csrf
                <p x-show="left > 0">{{ __('messages.ui.co_resend_in') }} <span x-text="left" class="tabular-nums"></span> {{ __('messages.ui.co_seconds') }}</p>
                <button type="submit" x-show="left <= 0" x-cloak class="section-link">{{ __('messages.ui.co_resend') }}</button>
            </form>
            <p><a href="{{ route('checkout.index') }}" class="section-link">{{ __('messages.ui.co_edit') }}</a></p>
        </div>
    </div>
</div>
@endsection
