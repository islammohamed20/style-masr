@extends('layouts.admin')

@section('title', 'تعديل بنر')

@section('content')
<div class="admin-card">
    <div class="admin-card-body">
        <form method="POST" action="{{ route('control-style.banners.update', $banner) }}" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.banners._form')
        </form>
    </div>
</div>
@endsection