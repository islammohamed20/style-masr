@extends('layouts.admin')

@section('title', 'إضافة قالب جديد')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="text-lg font-bold">إضافة قالب جديد</h3>
        <a href="{{ route('control-style.email-templates.index') }}" class="btn-outline text-sm">
            <i class="fas fa-arrow-right"></i> رجوع
        </a>
    </div>
    <div class="admin-card-body">
        <form method="POST" action="{{ route('control-style.email-templates.store') }}">
            @csrf
            @include('admin.email_templates._form', ['template' => null])
        </form>
    </div>
</div>
@endsection
