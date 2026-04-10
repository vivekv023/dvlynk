@extends('admin.layout')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Ad Settings</h1>
    <p class="text-gray-600">Configure Google AdSense for your application</p>
</div>

@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif

<form action="{{ route('admin.ads.update') }}" method="POST">
    @csrf
    @method('PUT')
    
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-6 border-b">
            <h2 class="text-lg font-semibold text-gray-800">Google AdSense Configuration</h2>
            <p class="text-sm text-gray-500 mt-1">Enter your Google AdSense publisher ID to enable ads</p>
        </div>
        <div class="p-6 space-y-6">
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div>
                    <h3 class="font-medium text-gray-800">Enable Ads</h3>
                    <p class="text-sm text-gray-500">Turn on/off all advertisements</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="ads_enabled" value="1" {{ $settings->ads_enabled ? 'checked' : '' }} class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                </label>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">AdSense Publisher ID</label>
                <input type="text" name="adsense_publisher_id" value="{{ $settings->adsense_publisher_id }}" placeholder="ca-pub-xxxxxxxxxxxxxxxx" class="w-full px-4 py-3 border rounded-lg @error('adsense_publisher_id') border-red-500 @enderror">
                <p class="text-xs text-gray-500 mt-1">Find this in your AdSense account → Settings → Account information</p>
                @error('adsense_publisher_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-6 border-b">
            <h2 class="text-lg font-semibold text-gray-800">Ad Placement Settings</h2>
            <p class="text-sm text-gray-500 mt-1">Choose where ads should be displayed</p>
        </div>
        <div class="p-6 space-y-4">
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div>
                    <h3 class="font-medium text-gray-800">Show on Landing Page</h3>
                    <p class="text-sm text-gray-500">Display ads on the homepage</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="show_on_landing" value="1" {{ $settings->show_on_landing ? 'checked' : '' }} class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                </label>
            </div>
            
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div>
                    <h3 class="font-medium text-gray-800">Show on Dashboard</h3>
                    <p class="text-sm text-gray-500">Display ads on user dashboard</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="show_on_dashboard" value="1" {{ $settings->show_on_dashboard ? 'checked' : '' }} class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                </label>
            </div>
            
            <div class="flex items-center justify-between p-4 bg-amber-50 rounded-lg border border-amber-200">
                <div>
                    <h3 class="font-medium text-gray-800">Free Users Only</h3>
                    <p class="text-sm text-gray-500">Only show ads to free plan users (recommended)</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="show_to_free_users_only" value="1" {{ $settings->show_to_free_users_only ? 'checked' : '' }} class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                </label>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="p-6 border-b">
            <h2 class="text-lg font-semibold text-gray-800">Ad Slot IDs (Optional)</h2>
            <p class="text-sm text-gray-500 mt-1">For manual ad units (if using specific ad slots)</p>
        </div>
        <div class="p-6 grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Dashboard Ad Slot</label>
                <input type="text" name="ad_slot_dashboard" value="{{ $settings->ad_slot_dashboard }}" placeholder="e.g. 1234567890" class="w-full px-4 py-3 border rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Landing Page Ad Slot</label>
                <input type="text" name="ad_slot_landing" value="{{ $settings->ad_slot_landing }}" placeholder="e.g. 0987654321" class="w-full px-4 py-3 border rounded-lg">
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-lg font-semibold text-gray-800">How to Get Your AdSense Publisher ID</h2>
        </div>
        <div class="p-6">
            <ol class="list-decimal list-inside space-y-3 text-sm text-gray-600">
                <li>Sign in to your <a href="https://www.google.com/adsense" target="_blank" class="text-indigo-600 hover:underline">Google AdSense account</a></li>
                <li>Click on <strong>Settings</strong> (gear icon)</li>
                <li>Go to <strong>Account information</strong></li>
                <li>Copy your <strong>Publisher ID</strong> (format: <code class="bg-gray-100 px-2 py-1 rounded">ca-pub-xxxxxxxxxxxxxxxx</code>)</li>
                <li>Paste it in the field above and save</li>
            </ol>
            <div class="mt-4 p-4 bg-blue-50 rounded-lg border border-blue-200">
                <p class="text-sm text-blue-800">
                    <strong>Note:</strong> After adding the Publisher ID, Google will provide you with ad code to add to your site. Once approved, ads will automatically appear based on your settings above.
                </p>
            </div>
        </div>
    </div>
    
    <div class="mt-6 flex justify-end">
        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition flex items-center gap-2">
            <i class="fas fa-save"></i>
            Save Settings
        </button>
    </div>
</form>
@endsection
