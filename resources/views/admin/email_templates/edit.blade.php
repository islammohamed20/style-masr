@extends('layouts.admin')

@section('title', 'تعديل قالب: ' . $template->name)

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="text-lg font-bold">تعديل قالب: {{ $template->name }}</h3>
        <a href="{{ route('control-style.email-templates.index') }}" class="btn-outline text-sm">
            <i class="fas fa-arrow-right"></i> رجوع
        </a>
    </div>
    <div class="admin-card-body">
        <form method="POST" action="{{ route('control-style.email-templates.update', $template) }}">
            @csrf
            @method('PUT')
            @include('admin.email_templates._form', ['template' => $template])
        </form>
    </div>
</div>
@endsection
