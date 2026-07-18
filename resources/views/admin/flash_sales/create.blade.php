@extends('layouts.admin')

@section('title', 'إضافة عرض فلاش')

@section('content')
<div class="admin-card">
    <div class="admin-card-body">
        <form method="POST" action="{{ route('control-style.flash_sales.store') }}">
            @include('admin.flash_sales._form')
        </form>
    </div>
</div>
@endsection
