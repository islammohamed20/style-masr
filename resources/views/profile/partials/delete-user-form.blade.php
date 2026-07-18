<section class="space-y-6">
    <header>
        <h2 class="text-xl font-bold text-red-600 font-poppins">
            {{ __('messages.profile.delete_account') }}
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            بمجرد حذف حسابك، سيتم حذف جميع الموارد والبيانات الخاصة بك نهائياً. يرجى تحميل أي بيانات أو معلومات ترغب في الاحتفاظ بها قبل {{ __('messages.profile.delete_account') }}.
        </p>
    </header>

    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="bg-red-50 text-red-600 hover:bg-red-600 hover:text-white font-bold py-2.5 px-6 rounded-full transition duration-300 border border-red-200 hover:border-red-600"
    >{{ __('messages.profile.delete_account') }}</button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-xl font-bold text-red-600 font-poppins mb-4">
                {{ __('messages.profile.delete_confirm') }}
            </h2>

            <p class="mt-1 text-sm text-gray-500 mb-6">
                {{ __('messages.profile.delete_confirm_desc') }}
            </p>

            <div class="mt-6">
                <label for="password" class="sr-only">{{ __('messages.auth.password') }}</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="input-field w-full"
                    placeholder="{{ __('messages.auth.password') }}"
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-red-600 text-sm" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')" class="btn-outline">
                    {{ __('messages.common.cancel') }}
                </button>

                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-full transition shadow-md shadow-red-200">
                    {{ __('messages.profile.delete_confirm_button') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
