@extends('admin.layout')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.testimonials.index') }}" class="text-gray-600 hover:text-gray-900 flex items-center gap-2 mb-4">
        <i class="fas fa-arrow-left"></i> Back to Testimonials
    </a>
    <h1 class="text-2xl font-bold text-gray-800">Edit Testimonial</h1>
</div>

<div class="bg-white rounded-lg shadow">
    <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
        @csrf
        @method('PUT')
        
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                <input type="text" name="name" required value="{{ old('name', $testimonial->name) }}" class="w-full px-3 py-2 border rounded-lg @error('name') border-red-500 @enderror">
                @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Role / Position</label>
                <input type="text" name="role" value="{{ old('role', $testimonial->role) }}" placeholder="e.g. Sales Director" class="w-full px-3 py-2 border rounded-lg">
            </div>
        </div>
        
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Company</label>
                <input type="text" name="company" value="{{ old('company', $testimonial->company) }}" placeholder="e.g. TechCorp" class="w-full px-3 py-2 border rounded-lg">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                <input type="text" name="country" value="{{ old('country', $testimonial->country) }}" placeholder="e.g. United States" class="w-full px-3 py-2 border rounded-lg">
            </div>
        </div>
        
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Flag (Emoji)</label>
                <input type="text" name="flag" value="{{ old('flag', $testimonial->flag) }}" placeholder="🇺🇸" class="w-full px-3 py-2 border rounded-lg">
                <p class="text-xs text-gray-500 mt-1">Use country flag emoji</p>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Display Order</label>
                <input type="number" name="display_order" value="{{ old('display_order', $testimonial->display_order) }}" min="0" class="w-full px-3 py-2 border rounded-lg">
                <p class="text-xs text-gray-500 mt-1">Lower numbers appear first</p>
            </div>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Testimonial Content *</label>
            <textarea name="content" rows="4" required class="w-full px-3 py-2 border rounded-lg @error('content') border-red-500 @enderror">{{ old('content', $testimonial->content) }}</textarea>
            @error('content')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Avatar Image</label>
            @if($testimonial->avatar)
            <div class="mb-2">
                <img src="{{ Storage::url($testimonial->avatar) }}" alt="" class="w-20 h-20 rounded-full object-cover">
                <p class="text-xs text-gray-500 mt-1">Current image</p>
            </div>
            @endif
            <input type="file" name="avatar" accept="image/*" class="w-full px-3 py-2 border rounded-lg">
            <p class="text-xs text-gray-500 mt-1">Leave empty to keep current image. Max size: 2MB</p>
        </div>
        
        <div>
            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" {{ $testimonial->is_active ? 'checked' : '' }} class="rounded">
                <span class="text-sm text-gray-700">Active (show on website)</span>
            </label>
        </div>
        
        <div class="flex gap-3 pt-4 border-t">
            <a href="{{ route('admin.testimonials.index') }}" class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">Cancel</a>
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Update Testimonial</button>
        </div>
    </form>
</div>
@endsection
