@extends('layouts.frontend')

@section('title', __('messages.auth.profile') . ' - ' . config('app.name'))

@section('content')
<div class="py-12 bg-[#FFF9EC] min-h-screen">
    <div class="container-custom">
        <h1 class="text-3xl font-bold mb-8 text-[#1A1A1A] text-center font-poppins">{{ __('messages.auth.profile') }}</h1>
        
        <div class="max-w-4xl mx-auto space-y-8">
            <div class="card p-6 md:p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="card p-6 md:p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.notification-preferences-form')
                </div>
            </div>

            <div class="card p-6 md:p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="card p-6 md:p-8 border border-red-100">
                <div class="max-w-2xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
