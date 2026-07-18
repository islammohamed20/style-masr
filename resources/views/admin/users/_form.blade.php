@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">الاسم *</label>
        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">البريد الإلكتروني *</label>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" dir="ltr" required>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">{{ isset($user) ? 'كلمة المرور الجديدة' : 'كلمة المرور' }} *</label>
        <input type="password" name="password" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" {{ isset($user) ? '' : 'required' }}>
        @if(isset($user))
        <p class="text-xs text-gray-400 mt-1">اتركه فارغاً إذا لم ترد التغيير</p>
        @endif
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">تأكيد كلمة المرور</label>
        <input type="password" name="password_confirmation" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" {{ isset($user) ? '' : 'required' }}>
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit" class="btn-primary btn-primary-solid">
        <i class="fas fa-save"></i> حفظ
    </button>
    <a href="{{ route('control-style.users.index') }}" class="btn-outline">إلغاء</a>
</div>
