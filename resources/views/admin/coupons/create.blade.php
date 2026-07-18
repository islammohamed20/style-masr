@extends('layouts.admin')

@section('title', 'إضافة كوبون')

@section('content')
<div class="admin-card">
    <div class="admin-card-body">
        <form method="POST" action="{{ route('control-style.coupons.store') }}">
            @include('admin.coupons._form')
        </form>
    </div>
</div>
@endsection