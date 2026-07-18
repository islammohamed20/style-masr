@extends('layouts.admin')

@section('title', 'إضافة بنر')

@section('content')
<div class="admin-card">
    <div class="admin-card-body">
        <form method="POST" action="{{ route('control-style.banners.store') }}" enctype="multipart/form-data">
            @include('admin.banners._form')
        </form>
    </div>
</div>
@endsection