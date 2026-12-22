@extends('layouts.admin')

@section('title', 'المستخدمين')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="text-lg font-bold">المستخدمين</h3>
        <a href="{{ route('control-style.users.create') }}" class="btn-primary btn-primary-gold text-sm">
            <i class="fas fa-plus"></i> إضافة مستخدم
        </a>
    </div>
    <div class="admin-card-body">
        @if(session('success'))
        <div class="mb-4 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm font-semibold">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
        @endif
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-right">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">الاسم</th>
                        <th class="px-4 py-3">البريد الإلكتروني</th>
                        <th class="px-4 py-3">الحالة</th>
                        <th class="px-4 py-3">تاريخ الإنشاء</th>
                        <th class="px-4 py-3">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $user->id }}</td>
                        <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                        <td class="px-4 py-3">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            @if($user->is_active)
                            <span class="text-green-600 text-xs font-medium">مفعل</span>
                            @else
                            <span class="text-yellow-600 text-xs font-medium">غير مفعل</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">{{ $user->created_at->format('Y-m-d') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('control-style.users.edit', $user) }}" class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('control-style.users.destroy', $user) }}" method="POST" onsubmit="const code = prompt('أدخل كود Google Authenticator لتأكيد الحذف'); if (!code) return false; this.two_factor_code.value = code; return confirm('هل أنت متأكد؟');">
                                    @csrf @method('DELETE')
                                    <input type="hidden" name="two_factor_code" value="">
                                    <button class="text-red-600 hover:text-red-900"><i class="fas fa-trash"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-8 text-gray-500">لا يوجد مستخدمين</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</div>
@endsection
