{{-- Invites a returning customer who has always checked out with an email code to choose a password. --}}
@if(session('status') === 'password-updated')
<p class="mb-6 border border-line bg-ivory-100 p-4 text-sm text-center" role="status">{{ __('messages.ui.pw_saved') }}</p>
@elseif(auth()->user()?->shouldSuggestPassword())
<section class="mb-6 border border-line bg-ivory-100 p-6" x-data="{ open: true }" x-show="open">
    <p class="eyebrow mb-2">{{ __('messages.ui.pw_welcome') }}</p>
    <h2 class="font-display text-2xl font-medium">{{ __('messages.ui.pw_title') }}</h2>
    <p class="mt-1 text-sm text-muted">{{ __('messages.ui.pw_text') }} <span dir="ltr">({{ auth()->user()->email }})</span></p>
    <form method="POST" action="{{ route('password.update') }}" class="mt-5">
        @csrf
        @method('PUT')
        <input type="email" value="{{ auth()->user()->email }}" autocomplete="username" class="hidden" readonly>
        <div class="grid sm:grid-cols-2 gap-3">
            <div>
                <label for="new-password" class="block text-sm mb-1">{{ __('messages.ui.pw_new') }}</label>
                <input id="new-password" type="password" name="password" autocomplete="new-password" required minlength="8" class="input-field">
            </div>
            <div>
                <label for="new-password-confirm" class="block text-sm mb-1">{{ __('messages.ui.pw_confirm') }}</label>
                <input id="new-password-confirm" type="password" name="password_confirmation" autocomplete="new-password" required class="input-field">
            </div>
        </div>
        @foreach($errors->updatePassword->all() as $message)
        <p class="mt-2 text-sm text-sale" role="alert">{{ $message }}</p>
        @endforeach
        <div class="mt-4 flex items-center gap-5">
            <button type="submit" class="btn-primary">{{ __('messages.ui.pw_save') }}</button>
            <button type="button" @click="open = false" class="text-sm text-muted underline underline-offset-4">{{ __('messages.ui.pw_later') }}</button>
        </div>
    </form>
</section>
@endif
