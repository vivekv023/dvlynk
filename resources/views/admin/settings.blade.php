@extends('admin.layout')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Settings</h1>
    <p class="text-gray-600">System configuration</p>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
    @csrf
    @method('PUT')

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">General Settings</h2>
        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">App Name</label>
                <input type="text" name="app_name" value="{{ \App\Models\Setting::get('app_name', 'DigitalVCard') }}" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Currency</label>
                <select name="currency" class="w-full border rounded px-3 py-2">
                    <option value="INR" {{ \App\Models\Setting::get('currency') === 'INR' ? 'selected' : '' }}>INR (₹)</option>
                    <option value="USD" {{ \App\Models\Setting::get('currency') === 'USD' ? 'selected' : '' }}>USD ($)</option>
                    <option value="EUR" {{ \App\Models\Setting::get('currency') === 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                </select>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Payment Settings</h2>
        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Default UPI ID</label>
                <input type="text" name="upi_id" value="{{ \App\Models\Setting::get('upi_id', '') }}" class="w-full border rounded px-3 py-2" placeholder="yourname@upi">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Razorpay Key</label>
                <input type="text" name="razorpay_key" value="{{ \App\Models\Setting::get('razorpay_key', '') }}" class="w-full border rounded px-3 py-2">
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Features</h2>
        <div class="space-y-3">
            <label class="flex items-center">
                <input type="checkbox" name="enable_appointments" value="1" {{ \App\Models\Setting::get('enable_appointments') ? 'checked' : '' }} class="rounded mr-3">
                <span class="text-gray-700">Enable Appointment Booking</span>
            </label>
            <label class="flex items-center">
                <input type="checkbox" name="enable_payments" value="1" {{ \App\Models\Setting::get('enable_payments') ? 'checked' : '' }} class="rounded mr-3">
                <span class="text-gray-700">Enable Payment Links</span>
            </label>
            <label class="flex items-center">
                <input type="checkbox" name="enable_analytics" value="1" {{ \App\Models\Setting::get('enable_analytics', true) ? 'checked' : '' }} class="rounded mr-3">
                <span class="text-gray-700">Enable Analytics</span>
            </label>
        </div>
    </div>

    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">Save Settings</button>
</form>
@endsection
