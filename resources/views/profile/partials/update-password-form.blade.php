<section>
    <header>
        <h2 class="text-xl font-bold text-ink font-poppins">
            {{ auth()->user()->has_password ? __('messages.profile.change_password') : __('messages.ui.pw_title') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ auth()->user()->has_password ? __('messages.profile.change_password_desc') : __('messages.ui.pw_text') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        @if(auth()->user()->has_password)
        <div>
            <label for="update_password_current_password" class="block text-sm font-bold text-gray-700 mb-1">{{ __('messages.profile.current_password') }}</label>
            <input id="update_password_current_password" name="current_password" type="password" class="input-field" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-red-600 text-sm" />
        </div>
        @endif

        <div>
            <label for="update_password_password" class="block text-sm font-bold text-gray-700 mb-1">{{ __('messages.profile.new_password') }}</label>
            <input id="update_password_password" name="password" type="password" class="input-field" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-red-600 text-sm" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-sm font-bold text-gray-700 mb-1">{{ __('messages.auth.confirm_password') }}</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="input-field" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-red-600 text-sm" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button class="btn-primary btn-primary-solid px-8">{{ __('messages.profile.change_password') }}</button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm font-bold text-green-600 bg-green-50 px-3 py-1 rounded-full"
                ><i class="fas fa-check-circle ml-1"></i> {{ __('messages.profile.password_changed') }}</p>
            @endif
        </div>
    </form>
</section>
