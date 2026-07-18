<section>
    <header>
        <h2 class="text-xl font-bold text-[#1A1A1A] font-poppins">
            تفضيلات الإشعارات
        </h2>
        <p class="mt-1 text-sm text-gray-500">
            اختاري كيف تفضلين استقبال إشعارات طلباتك والعروض الخاصة
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="space-y-4">
            <!-- Email Notification -->
            <label class="flex items-center gap-4 p-4 border-2 rounded-xl cursor-pointer transition hover:border-primary-300 {{ old('notify_email', $user->notify_email) ? 'border-primary-500 bg-primary-50' : 'border-gray-200' }}">
                <input type="checkbox" name="notify_email" value="1" {{ old('notify_email', $user->notify_email) ? 'checked' : '' }} class="w-6 h-6 rounded border-gray-300 text-primary-500 shadow-sm focus:ring-primary-400 cursor-pointer">
                <div class="flex items-center gap-3 flex-1">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-500">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800">البريد الإلكتروني</p>
                        <p class="text-sm text-gray-500">استقبال الإشعارات والعروض عبر الإيميل</p>
                    </div>
                </div>
            </label>

            <!-- WhatsApp Notification -->
            <label class="flex items-center gap-4 p-4 border-2 rounded-xl cursor-pointer transition hover:border-primary-300 {{ old('notify_whatsapp', $user->notify_whatsapp) ? 'border-primary-500 bg-primary-50' : 'border-gray-200' }}">
                <input type="checkbox" name="notify_whatsapp" value="1" {{ old('notify_whatsapp', $user->notify_whatsapp) ? 'checked' : '' }} class="w-6 h-6 rounded border-gray-300 text-primary-500 shadow-sm focus:ring-primary-400 cursor-pointer">
                <div class="flex items-center gap-3 flex-1">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-500">
                        <i class="fab fa-whatsapp text-lg"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800">واتساب</p>
                        <p class="text-sm text-gray-500">استقبال الإشعارات والعروض عبر واتساب</p>
                    </div>
                </div>
            </label>
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button class="btn-primary btn-primary-solid px-8">حفظ التفضيلات</button>

            @if (session('status') === 'notifications-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm font-bold text-green-600 bg-green-50 px-3 py-1 rounded-full"
                ><i class="fas fa-check-circle ml-1"></i> تم الحفظ</p>
            @endif
        </div>
    </form>
</section>
