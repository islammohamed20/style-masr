@extends('layouts.admin')

@section('title', 'تعديل عرض فلاش')

@section('content')
<div class="admin-card">
    <div class="admin-card-body">
        <form method="POST" action="{{ route('control-style.flash_sales.update', $flashSale) }}">
            @method('PUT')
            @include('admin.flash_sales._form')
        </form>
    </div>
</div>
@endsection
