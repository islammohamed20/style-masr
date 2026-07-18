@extends('layouts.admin')

@section('title', 'تعديل تصنيف')

@section('content')
<div class="admin-card">
    <div class="admin-card-body">
        <form method="POST" action="{{ route('control-style.categories.update', $category) }}" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.categories._form')
        </form>
    </div>
</div>
@endsection
