@extends('layouts.admin')

@section('title', 'خصائص المنتج')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="text-lg font-bold">خصائص المنتج</h3>
        <a href="{{ route('control-style.attributes.create') }}" class="btn-primary btn-primary-gold text-sm">
            <i class="fas fa-plus"></i> إضافة خاصية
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
                        <th class="px-4 py-3">الاسم (عربي)</th>
                        <th class="px-4 py-3">الاسم (English)</th>
                        <th class="px-4 py-3">النوع</th>
                        <th class="px-4 py-3">القيم</th>
                        <th class="px-4 py-3">فلترة</th>
                        <th class="px-4 py-3">ترتيب</th>
                        <th class="px-4 py-3">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attributes as $attr)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $attr->id }}</td>
                        <td class="px-4 py-3 font-medium">{{ $attr->name_ar }}</td>
                        <td class="px-4 py-3">{{ $attr->name_en ?? '-' }}</td>
                        <td class="px-4 py-3">
                            @switch($attr->type)
                                @case('select') <span class="badge badge-blue">قائمة منسدلة</span> @break
                                @case('radio') <span class="badge badge-purple">اختيار واحد</span> @break
                                @case('color') <span class="badge badge-pink">لون</span> @break
                                @case('button') <span class="badge badge-green">زر</span> @break
                            @endswitch
                        </td>
                        <td class="px-4 py-3">
                            <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2 py-1 rounded">{{ $attr->values_count }}</span>
                        </td>
                        <td class="px-4 py-3">
                            @if($attr->is_filterable)
                            <span class="text-green-600"><i class="fas fa-check"></i></span>
                            @else
                            <span class="text-gray-300"><i class="fas fa-times"></i></span>
                            @endif
                        </td>
                        <td class="px-4 py-3">{{ $attr->order }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('control-style.attributes.edit', $attr) }}" class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('control-style.attributes.destroy', $attr) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذه الخاصية وجميع قيمها؟')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 hover:text-red-900"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-8 text-gray-500">لا توجد خصائص بعد. <a href="{{ route('control-style.attributes.create') }}" class="text-amber-600">أضف أول خاصية</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $attributes->links() }}
        </div>
    </div>
</div>
@endsection
