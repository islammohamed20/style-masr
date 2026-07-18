@extends('layouts.admin')

@section('title', 'تعديل كوبون')

@section('content')
<div class="admin-card">
    <div class="admin-card-body">
        <form method="POST" action="{{ route('control-style.coupons.update', $coupon) }}">
            @method('PUT')
            @include('admin.coupons._form')
        </form>
    </div>
</div>
@endsection