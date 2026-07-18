@extends('layouts.admin')

@section('title', 'الإشعارات')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="text-lg font-bold flex items-center gap-2">
            <i class="fas fa-bell text-[#C9A84C]"></i>
            الإشعارات
            @php $unread = $notifications->where('is_read', false)->count() @endphp
            @if($unread > 0)
            <span class="bg-red-500 text-white text-xs font-bold rounded-full px-2 py-0.5">{{ $unread }}</span>
            @endif
        </h3>
        <div class="flex gap-2">
            <form method="POST" action="{{ route('control-style.notifications.mark-all-read') }}" class="inline">
                @csrf
                <button type="submit" class="btn-primary btn-primary-outline text-sm">
                    <i class="fas fa-check-double"></i> تعليم الكل كمقروء
                </button>
            </form>
            <form method="DELETE" action="{{ route('control-style.notifications.clear-read') }}" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-sm px-3 py-2 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 transition-colors"
                        onclick="return confirm('هل تريد حذف الإشعارات المقروءة؟')">
                    <i class="fas fa-trash-alt"></i> حذف المقروءة
                </button>
            </form>
        </div>
    </div>

    {{-- Filters --}}
    <div class="p-4 border-b border-gray-200 bg-gray-50">
        <form method="GET" class="flex flex-wrap gap-3 items-center">
            <select name="type" class="text-sm border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-[#C9A84C]">
                <option value="">كل الأنواع</option>
                <option value="order" {{ request('type') === 'order' ? 'selected' : '' }}>طلبات</option>
                <option value="registration" {{ request('type') === 'registration' ? 'selected' : '' }}>تسجيلات</option>
                <option value="login" {{ request('type') === 'login' ? 'selected' : '' }}>تسجيل دخول</option>
                <option value="email" {{ request('type') === 'email' ? 'selected' : '' }}>بريد إلكتروني</option>
            </select>
            <select name="status" class="text-sm border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-[#C9A84C]">
                <option value="">الكل</option>
                <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>غير مقروء</option>
                <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>مقروء</option>
            </select>
            <button type="submit" class="text-sm px-4 py-2 bg-[#C9A84C] text-white rounded-lg hover:bg-[#8B7355] transition-colors">
                <i class="fas fa-filter ml-1"></i> تصفية
            </button>
            @if(request()->hasAny(['type', 'status']))
            <a href="{{ route('control-style.notifications.index') }}" class="text-sm text-gray-500 hover:text-gray-700">
                <i class="fas fa-times ml-1"></i> إلغاء التصفية
            </a>
            @endif
        </form>
    </div>

    <div class="admin-card-body p-0">
        @if($notifications->isEmpty())
        <div class="text-center py-16">
            <i class="fas fa-bell-slash text-5xl text-gray-300 mb-4"></i>
            <p class="text-gray-500">لا توجد إشعارات</p>
        </div>
        @else
        <div class="divide-y divide-gray-100">
            @foreach($notifications as $notification)
            <div class="flex items-start gap-4 p-4 hover:bg-gray-50 transition-colors {{ $notification->is_read ? 'opacity-70' : 'bg-blue-50/20' }}"
                 id="notification-{{ $notification->id }}">
                {{-- Icon --}}
                <div class="flex-shrink-0 mt-1">
                    @php
                        $colors = [
                            'order' => 'bg-green-500',
                            'login' => 'bg-blue-500',
                            'registration' => 'bg-purple-500',
                            'email' => 'bg-orange-500',
                            'message' => 'bg-pink-500',
                        ];
                        $color = $colors[$notification->type] ?? 'bg-gray-500';
                    @endphp
                    <div class="w-11 h-11 rounded-full {{ $color }} flex items-center justify-center">
                        <i class="{{ $notification->icon }} text-white"></i>
                    </div>
                </div>

                {{-- Content --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="font-bold text-gray-800 text-sm">{{ $notification->title }}</p>
                            <p class="text-gray-600 text-sm mt-0.5">{{ $notification->message }}</p>
                        </div>
                        @if(!$notification->is_read)
                        <span class="flex-shrink-0 w-2.5 h-2.5 bg-[#C9A84C] rounded-full mt-1.5"></span>
                        @endif
                    </div>
                    <div class="flex items-center gap-3 mt-2">
                        <span class="text-xs text-gray-400">
                            <i class="far fa-clock ml-1"></i>{{ $notification->created_at->diffForHumans() }}
                        </span>
                        @if($notification->url)
                        <a href="{{ $notification->resolved_url ?? $notification->url }}"
                           class="text-xs text-[#C9A84C] hover:underline">
                            عرض التفاصيل <i class="fas fa-external-link-alt"></i>
                        </a>
                        @endif
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-2 flex-shrink-0">
                    @if(!$notification->is_read)
                    <form method="POST" action="{{ route('control-style.notifications.mark-read', $notification->id) }}">
                        @csrf
                        <button type="submit" class="text-xs text-blue-500 hover:text-blue-700 transition-colors p-1" title="تعليم كمقروء">
                            <i class="fas fa-check"></i>
                        </button>
                    </form>
                    @endif
                    <form method="POST" action="{{ route('control-style.notifications.destroy', $notification->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-gray-400 hover:text-red-500 transition-colors p-1" title="حذف"
                                onclick="return confirm('حذف هذا الإشعار؟')">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($notifications->hasPages())
        <div class="p-4 border-t border-gray-200">
            {{ $notifications->links() }}
        </div>
        @endif
        @endif
    </div>
</div>
@endsection
