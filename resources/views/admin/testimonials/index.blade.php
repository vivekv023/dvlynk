@extends('admin.layout')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Testimonials</h1>
        <p class="text-gray-600">Manage customer testimonials</p>
    </div>
    <a href="{{ route('admin.testimonials.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 flex items-center gap-2">
        <i class="fas fa-plus"></i> Add Testimonial
    </a>
</div>

@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif

<div class="bg-white rounded-lg shadow mb-6">
    <div class="p-4 border-b flex justify-between items-center">
        <h2 class="font-semibold text-gray-800">All Testimonials ({{ $testimonials->count() }})</h2>
    </div>
    <div class="p-4">
        @forelse($testimonials as $testimonial)
        <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
            <div class="flex items-center gap-4">
                @if($testimonial->avatar)
                    <img src="{{ Storage::url($testimonial->avatar) }}" alt="" class="w-16 h-16 rounded-full object-cover">
                @else
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold text-xl">
                        {{ substr($testimonial->name, 0, 1) }}
                    </div>
                @endif
                <div>
                    <h3 class="font-medium text-gray-800">{{ $testimonial->name }}</h3>
                    <p class="text-sm text-gray-500">{{ $testimonial->role }} {{ $testimonial->company ? ' - ' . $testimonial->company : '' }}</p>
                    <p class="text-sm text-gray-400 mt-1 max-w-md line-clamp-1">{{ Str::limit($testimonial->content, 80) }}</p>
                    <div class="flex items-center gap-2 mt-1">
                        @if($testimonial->flag)
                            <span class="text-lg">{{ $testimonial->flag }}</span>
                        @endif
                        @if($testimonial->country)
                            <span class="text-xs text-gray-400">{{ $testimonial->country }}</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $testimonial->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                    {{ $testimonial->is_active ? 'Active' : 'Inactive' }}
                </span>
                <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded text-xs">
                    Order: {{ $testimonial->display_order }}
                </span>
                <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="px-3 py-1 bg-blue-100 text-blue-700 rounded hover:bg-blue-200 text-sm">
                    <i class="fas fa-edit"></i>
                </a>
                <button onclick="toggleStatus({{ $testimonial->id }})" class="px-3 py-1 {{ $testimonial->is_active ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }} rounded text-sm">
                    <i class="fas fa-toggle-{{ $testimonial->is_active ? 'off' : 'on' }}"></i>
                </button>
                <form id="toggle-form-{{ $testimonial->id }}" action="{{ route('admin.testimonials.toggle', $testimonial) }}" method="POST" class="hidden">
                    @csrf
                </form>
                <button onclick="deleteTestimonial({{ $testimonial->id }})" class="px-3 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200 text-sm">
                    <i class="fas fa-trash"></i>
                </button>
                <form id="delete-form-{{ $testimonial->id }}" action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
        @empty
        <div class="text-center py-12">
            <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                <i class="fas fa-comments text-gray-400 text-2xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-800 mb-2">No testimonials yet</h3>
            <p class="text-gray-500 mb-4">Add your first customer testimonial</p>
            <a href="{{ route('admin.testimonials.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                Add Testimonial
            </a>
        </div>
        @endforelse
    </div>
    @if($testimonials->hasPages())
    <div class="p-4 border-t">
        {{ $testimonials->links() }}
    </div>
    @endif
</div>

<script>
function toggleStatus(id) {
    document.getElementById('toggle-form-' + id).submit();
}

function deleteTestimonial(id) {
    if (confirm('Are you sure you want to delete this testimonial?')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
@endsection
