@extends('layouts.admin')

@section('title', 'إضافة منتج')

@section('content')
<div class="admin-card">
    <div class="admin-card-body">
        <form method="POST" action="{{ route('control-style.products.store') }}" enctype="multipart/form-data">
            @include('admin.products._form')
        </form>
    </div>
</div>
@endsection
