@extends('layouts.admin')

@section('title', 'تعديل ماركة')

@section('content')
<div class="admin-card">
    <div class="admin-card-body">
        <form method="POST" action="{{ route('control-style.brands.update', $brand) }}" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.brands._form')
        </form>
    </div>
</div>
@endsection
