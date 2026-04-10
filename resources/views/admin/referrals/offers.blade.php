@extends('admin.layout')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Referral Offer Banners</h1>
        <p class="text-gray-600">Manage promotional banners for the referral program</p>
    </div>
    <button onclick="openModal()" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 flex items-center gap-2">
        <i class="fas fa-plus"></i> Add Banner
    </button>
</div>

<div class="bg-white rounded-lg shadow mb-6">
    <div class="p-4 border-b flex justify-between items-center">
        <h2 class="font-semibold text-gray-800">All Banners ({{ $offers->count() }})</h2>
    </div>
    <div class="p-4">
        @forelse($offers as $offer)
        <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
            <div class="flex items-center gap-4">
                @if($offer->banner_image)
                    <img src="{{ asset('storage/' . $offer->banner_image) }}" alt="" class="w-16 h-12 object-cover rounded">
                @else
                    <div class="w-16 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded flex items-center justify-center">
                        <i class="fas fa-image text-white"></i>
                    </div>
                @endif
                <div>
                    <h3 class="font-medium text-gray-800">{{ $offer->title }}</h3>
                    <p class="text-sm text-gray-500">{{ Str::limit($offer->description, 50) }}</p>
                    <div class="flex items-center gap-3 mt-1 text-xs text-gray-400">
                        <span><i class="fas fa-map-marker-alt mr-1"></i>{{ ucfirst($offer->position) }}</span>
                        <span><i class="fas fa-sort mr-1"></i>{{ $offer->display_order }}</span>
                        @if($offer->starts_at)
                            <span><i class="fas fa-calendar mr-1"></i>{{ $offer->starts_at->format('M d') }}</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3">
                @php
                    $statusColors = [
                        'active' => 'bg-green-100 text-green-700',
                        'inactive' => 'bg-gray-100 text-gray-700',
                        'scheduled' => 'bg-yellow-100 text-yellow-700',
                    ];
                @endphp
                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusColors[$offer->status] }}">
                    {{ ucfirst($offer->status) }}
                </span>
                <button onclick="editOffer({{ $offer->id }})" class="px-3 py-1 bg-blue-100 text-blue-700 rounded hover:bg-blue-200 text-sm">
                    <i class="fas fa-edit"></i>
                </button>
                <button onclick="toggleOffer({{ $offer->id }})" class="px-3 py-1 {{ $offer->status === 'active' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }} rounded text-sm">
                    <i class="fas fa-toggle-{{ $offer->status === 'active' ? 'off' : 'on' }}"></i>
                </button>
                <button onclick="deleteOffer({{ $offer->id }})" class="px-3 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200 text-sm">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
        @empty
        <div class="text-center py-12">
            <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                <i class="fas fa-image text-gray-400 text-2xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-800 mb-2">No banners yet</h3>
            <p class="text-gray-500 mb-4">Create your first referral offer banner</p>
            <button onclick="openModal()" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                Create Banner
            </button>
        </div>
        @endforelse
    </div>
</div>

<!-- Modal -->
<div id="offerModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl max-w-lg w-full mx-4">
        <div class="p-4 border-b flex items-center justify-between">
            <h3 id="modalTitle" class="text-lg font-bold text-gray-800">Add New Banner</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('admin.referrals.offers.store') }}" method="POST" enctype="multipart/form-data" class="p-4 space-y-4">
            @csrf
            <input type="hidden" id="editMethod" name="_method" value="POST">
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                <input type="text" name="title" id="offerTitle" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" id="offerDescription" rows="2" class="w-full px-3 py-2 border rounded-lg"></textarea>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Banner Image</label>
                <input type="file" name="banner_image" accept="image/*" class="w-full px-3 py-2 border rounded-lg">
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Button Text</label>
                    <input type="text" name="button_text" id="offerButtonText" value="Join Now" class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Button URL</label>
                    <input type="text" name="button_url" id="offerButtonUrl" value="/register" class="w-full px-3 py-2 border rounded-lg">
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Position</label>
                    <select name="position" id="offerPosition" class="w-full px-3 py-2 border rounded-lg">
                        <option value="top">Top</option>
                        <option value="middle">Middle</option>
                        <option value="bottom">Bottom</option>
                        <option value="popup">Popup</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="offerStatus" class="w-full px-3 py-2 border rounded-lg">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="scheduled">Scheduled</option>
                    </select>
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                    <input type="datetime-local" name="starts_at" id="offerStartsAt" class="w-full px-3 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                    <input type="datetime-local" name="ends_at" id="offerEndsAt" class="w-full px-3 py-2 border rounded-lg">
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="show_on_registration" value="1" checked class="rounded">
                    <span class="text-sm text-gray-700">Show on Registration</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="show_on_landing" value="1" checked class="rounded">
                    <span class="text-sm text-gray-700">Show on Landing</span>
                </label>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Display Order</label>
                <input type="number" name="display_order" value="1" min="0" class="w-full px-3 py-2 border rounded-lg">
            </div>
            
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeModal()" class="flex-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">Cancel</button>
                <button type="submit" class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
const offers = @json($offers);
const form = document.querySelector('#offerModal form');

function openModal() {
    document.getElementById('modalTitle').textContent = 'Add New Banner';
    document.getElementById('editMethod').value = 'POST';
    form.action = '{{ route("admin.referrals.offers.store") }}';
    form.reset();
    document.getElementById('offerModal').classList.remove('hidden');
    document.getElementById('offerModal').classList.add('flex');
}

function editOffer(id) {
    const offer = offers.find(o => o.id === id);
    if (!offer) return;
    
    document.getElementById('modalTitle').textContent = 'Edit Banner';
    document.getElementById('editMethod').value = 'PUT';
    form.action = '/admin/referrals/offers/' + id;
    document.getElementById('offerTitle').value = offer.title;
    document.getElementById('offerDescription').value = offer.description || '';
    document.getElementById('offerButtonText').value = offer.button_text || 'Join Now';
    document.getElementById('offerButtonUrl').value = offer.button_url || '/register';
    document.getElementById('offerPosition').value = offer.position;
    document.getElementById('offerStatus').value = offer.status;
    if (offer.starts_at) document.getElementById('offerStartsAt').value = offer.starts_at.slice(0, 16);
    if (offer.ends_at) document.getElementById('offerEndsAt').value = offer.ends_at.slice(0, 16);
    
    document.getElementById('offerModal').classList.remove('hidden');
    document.getElementById('offerModal').classList.add('flex');
}

function closeModal() {
    document.getElementById('offerModal').classList.add('hidden');
    document.getElementById('offerModal').classList.remove('flex');
}

function toggleOffer(id) {
    if (!confirm('Toggle banner status?')) return;
    
    fetch('/admin/referrals/offers/' + id + '/toggle', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error updating status');
        }
    })
    .catch(error => {
        alert('An error occurred');
    });
}

function deleteOffer(id) {
    if (!confirm('Are you sure you want to delete this banner?')) return;
    
    fetch('/admin/referrals/offers/' + id, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error deleting banner');
        }
    })
    .catch(error => {
        alert('An error occurred');
    });
}
</script>
@endsection
