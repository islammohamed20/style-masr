<section>
    <header>
        <h2 class="text-xl font-bold text-[#1A1A1A] font-poppins">
            {{ __('messages.profile.edit_profile') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('messages.profile.edit_profile_desc') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-sm font-bold text-gray-700 mb-1">{{ __('messages.auth.name') }}</label>
            <input id="name" name="name" type="text" class="input-field" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
            <x-input-error class="mt-2 text-red-600 text-sm" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="block text-sm font-bold text-gray-700 mb-1">{{ __('messages.auth.email') }}</label>
            <input id="email" name="email" type="email" class="input-field" value="{{ old('email', $user->email) }}" required autocomplete="username" />
            <x-input-error class="mt-2 text-red-600 text-sm" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2 p-3 bg-red-50 rounded-lg text-sm border border-red-100">
                    <p class="text-gray-800">
                        {{ __('messages.profile.email_unverified') }}
                        <button form="send-verification" class="text-[#C9A84C] font-bold hover:underline focus:outline-none">
                            {{ __('messages.profile.resend_verification') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-green-600">
                            {{ __('messages.profile.verification_sent') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button class="btn-primary btn-primary-solid px-8">{{ __('messages.common.save') }}</button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm font-bold text-green-600 bg-green-50 px-3 py-1 rounded-full"
                ><i class="fas fa-check-circle ml-1"></i> {{ __('messages.profile.saved') }}</p>
            @endif
        </div>
    </form>
</section>
