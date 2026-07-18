@extends('layouts.admin')

@section('title', 'قوالب البريد الإلكتروني')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="text-lg font-bold">قوالب البريد الإلكتروني</h3>
        <a href="{{ route('control-style.email-templates.create') }}" class="btn-primary btn-primary-solid text-sm">
            <i class="fas fa-plus"></i> قالب جديد
        </a>
    </div>
    <div class="admin-card-body p-0">
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="p-3 text-sm font-bold">الاسم</th>
                        <th class="p-3 text-sm font-bold">الموضوع (عربي)</th>
                        <th class="p-3 text-sm font-bold">الموضوع (English)</th>
                        <th class="p-3 text-sm font-bold">الحالة</th>
                        <th class="p-3 text-sm font-bold">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($templates as $template)
                        <tr class="hover:bg-gray-50">
                            <td class="p-3 text-sm">{{ $template->name }}</td>
                            <td class="p-3 text-sm">{{ $template->subject_ar }}</td>
                            <td class="p-3 text-sm">{{ $template->subject_en ?? '—' }}</td>
                            <td class="p-3 text-sm">
                                @if($template->is_active)
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">مفعل</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">معطل</span>
                                @endif
                            </td>
                            <td class="p-3 text-sm">
                                <a href="{{ route('control-style.email-templates.edit', $template) }}" class="text-amber-600 hover:text-amber-800 ml-2">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('control-style.email-templates.destroy', $template) }}" method="POST" class="inline" onsubmit="return confirm('تأكيد الحذف؟')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-6 text-center text-gray-400">لا توجد قوالب بعد</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="admin-card-footer">
        {{ $templates->links() }}
    </div>
</div>
@endsection
