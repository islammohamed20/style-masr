@extends('layouts.admin')

@section('title', 'إضافة ماركة')

@section('content')
<div class="admin-card">
    <div class="admin-card-body">
        <form method="POST" action="{{ route('control-style.brands.store') }}" enctype="multipart/form-data">
            @include('admin.brands._form')
        </form>
    </div>
</div>
@endsection
