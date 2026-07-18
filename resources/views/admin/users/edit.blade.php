@extends('layouts.admin')

@section('title', 'تعديل مستخدم')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="text-lg font-bold">تعديل: {{ $user->name }}</h3>
        <a href="{{ route('control-style.users.index') }}" class="btn-outline text-sm">
            <i class="fas fa-arrow-right"></i> رجوع
        </a>
    </div>
    <div class="admin-card-body">
        <form method="POST" action="{{ route('control-style.users.update', $user) }}">
            @csrf
            @method('PUT')
            @include('admin.users._form', ['user' => $user])
        </form>
    </div>
</div>
@endsection
