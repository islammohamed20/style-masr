<section>
    <header>
        <h2 class="text-xl font-bold text-ink font-poppins">
            {{ __('messages.ui.notify_title') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('messages.ui.notify_desc') }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="space-y-4">
            <!-- Email Notification -->
            <label class="flex items-center gap-4 p-4 border-2 rounded-sm cursor-pointer transition hover:border-line-strong {{ old('notify_email', $user->notify_email) ? 'border-ink bg-ivory' : 'border-gray-200' }}">
                <input type="hidden" name="notify_email" value="0">
                <input type="checkbox" name="notify_email" value="1" {{ old('notify_email', $user->notify_email) ? 'checked' : '' }} class="w-6 h-6 rounded border-gray-300 text-ink shadow-sm focus:ring-ink cursor-pointer">
                <div class="flex items-center gap-3 flex-1">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-500">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800">{{ __('messages.auth.email') }}</p>
                        <p class="text-sm text-gray-500">{{ __('messages.ui.notify_email_desc') }}</p>
                    </div>
                </div>
            </label>

            <!-- WhatsApp Notification -->
            <label class="flex items-center gap-4 p-4 border-2 rounded-sm cursor-pointer transition hover:border-line-strong {{ old('notify_whatsapp', $user->notify_whatsapp) ? 'border-ink bg-ivory' : 'border-gray-200' }}">
                <input type="hidden" name="notify_whatsapp" value="0">
                <input type="checkbox" name="notify_whatsapp" value="1" {{ old('notify_whatsapp', $user->notify_whatsapp) ? 'checked' : '' }} class="w-6 h-6 rounded border-gray-300 text-ink shadow-sm focus:ring-ink cursor-pointer">
                <div class="flex items-center gap-3 flex-1">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-500">
                        <i class="fab fa-whatsapp text-lg"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800">{{ __('messages.ui.whatsapp') }}</p>
                        <p class="text-sm text-gray-500">{{ __('messages.ui.notify_whatsapp_desc') }}</p>
                    </div>
                </div>
            </label>
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button class="btn-primary btn-primary-solid px-8">{{ __('messages.ui.notify_save') }}</button>

            @if (session('status') === 'notifications-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm font-bold text-green-600 bg-green-50 px-3 py-1 rounded-full"
                ><i class="fas fa-check-circle me-1"></i> {{ __('messages.ui.saved') }}</p>
            @endif
        </div>
    </form>
</section>
