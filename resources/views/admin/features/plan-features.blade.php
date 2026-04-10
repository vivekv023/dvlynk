@extends('admin.layout')

@section('content')
<div class="py-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Plan Features: {{ $plan->name }}</h1>
            <p class="text-gray-600 mt-1">Manage feature access for this subscription plan</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.features.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg">
                All Features
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('admin.features.update-plan', $plan->id) }}" method="POST" id="featuresForm">
        @csrf
        @method('PUT')
        
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="p-4 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <span class="text-sm font-medium text-gray-700">
                        Price: <span class="text-indigo-600 font-bold">{{ $plan->price_formatted }}</span>
                    </span>
                    <span class="text-sm text-gray-500">|</span>
                    <span class="text-sm text-gray-700">
                        Cards Limit: <span class="font-medium">{{ $plan->cards_limit == -1 ? 'Unlimited' : $plan->cards_limit }}</span>
                    </span>
                </div>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg">
                    Save Changes
                </button>
            </div>

            @foreach($features->groupBy('category') as $category => $categoryFeatures)
            <div class="border-b border-gray-200">
                <div class="px-6 py-3 bg-gray-50 flex items-center justify-between">
                    <h3 class="text-lg font-medium text-gray-900 flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-{{ $categories[$category]['color'] ?? 'gray' }}-500"></span>
                        {{ $categories[$category]['name'] ?? ucfirst($category) }}
                    </h3>
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" class="category-toggle rounded border-gray-300 text-indigo-600" data-category="{{ $category }}">
                        <span class="text-gray-600">Enable All</span>
                    </label>
                </div>
                
                <table class="min-w-full divide-y divide-gray-200">
                    <tbody class="divide-y divide-gray-200">
                        @foreach($categoryFeatures as $feature)
                        @php
                        $isEnabled = $plan->features->contains($feature->id) && $plan->features->find($feature->id)->pivot->is_enabled;
                        $limit = $plan->features->find($feature->id)?->pivot->limit;
                        @endphp
                        <tr class="{{ $isEnabled ? 'bg-green-50' : '' }}">
                            <td class="px-6 py-4">
                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input type="checkbox" 
                                            name="features[{{ $loop->index }}][id]" 
                                            value="{{ $feature->id }}"
                                            {{ $isEnabled ? 'checked' : '' }}
                                            class="feature-checkbox category-{{ $category }} rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-gray-900">{{ $feature->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $feature->description }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <label class="text-xs text-gray-500">Limit:</label>
                                    <input type="number" 
                                        name="features[{{ $loop->index }}][limit]" 
                                        value="{{ $limit }}"
                                        placeholder="Unlimited"
                                        min="0"
                                        class="w-24 border border-gray-300 rounded px-2 py-1 text-sm focus:ring-indigo-500 focus:border-indigo-500"
                                        {{ !$isEnabled ? 'disabled' : '' }}>
                                    <span class="text-xs text-gray-400">(0 = disabled, empty = unlimited)</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="hidden" name="features[{{ $loop->index }}][is_enabled]" value="{{ $isEnabled ? '1' : '0' }}">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $isEnabled ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $isEnabled ? 'Enabled' : 'Disabled' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endforeach

            <div class="p-4 bg-gray-50 border-t border-gray-200 flex justify-end">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg">
                    Save Changes
                </button>
            </div>
        </div>
    </form>
</div>

<script>
document.querySelectorAll('.feature-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const row = this.closest('tr');
        const limitInput = row.querySelector('input[name$="[limit]"]');
        const hiddenEnabled = row.querySelector('input[name$="[is_enabled]"]');
        
        if (limitInput) {
            limitInput.disabled = !this.checked;
        }
        if (hiddenEnabled) {
            hiddenEnabled.value = this.checked ? '1' : '0';
        }
        
        if (this.checked) {
            row.classList.add('bg-green-50');
            row.querySelector('.rounded-full')?.classList.add('bg-green-100', 'text-green-800');
            row.querySelector('.rounded-full')?.classList.remove('bg-gray-100', 'text-gray-800');
        } else {
            row.classList.remove('bg-green-50');
            row.querySelector('.rounded-full')?.classList.remove('bg-green-100', 'text-green-800');
            row.querySelector('.rounded-full')?.classList.add('bg-gray-100', 'text-gray-800');
        }
    });
});

document.querySelectorAll('.category-toggle').forEach(toggle => {
    toggle.addEventListener('change', function() {
        const category = this.dataset.category;
        const checkboxes = document.querySelectorAll(`.category-${category}`);
        
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
            checkbox.dispatchEvent(new Event('change'));
        });
    });
});
</script>
@endsection
