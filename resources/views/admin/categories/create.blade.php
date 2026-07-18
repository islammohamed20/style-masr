@extends('layouts.admin')

@section('title', 'إضافة تصنيف')

@section('content')
<div class="admin-card">
    <div class="admin-card-body">
        <form method="POST" action="{{ route('control-style.categories.store') }}" enctype="multipart/form-data">
            @include('admin.categories._form')
        </form>
    </div>
</div>
@endsection
