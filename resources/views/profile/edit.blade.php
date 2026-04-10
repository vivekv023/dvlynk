@extends('layouts.app')

@section('content')
<div class="py-6 px-4">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-8">Profile Settings</h1>

        <!-- Profile Information -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-6">Profile Information</h2>
            @include('profile.partials.update-profile-information-form')
        </div>

        <!-- Password -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-6">Update Password</h2>
            @include('profile.partials.update-password-form')
        </div>

        <!-- Delete Account -->
        <div class="bg-white rounded-2xl shadow-sm border border-red-100 p-8">
            <h2 class="text-lg font-semibold text-red-600 mb-2">Delete Account</h2>
            <p class="text-gray-500 mb-6">Once your account is deleted, all of your data will be permanently removed.</p>
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection
