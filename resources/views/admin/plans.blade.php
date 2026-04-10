@extends('admin.layout')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Plans</h1>
        <p class="text-gray-600">Manage subscription plans</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    @foreach($plans as $plan)
    <div class="bg-white rounded-lg shadow p-6 {{ $plan->is_featured ? 'border-2 border-indigo-500' : '' }}">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h3 class="text-lg font-semibold text-gray-800">{{ $plan->name }}</h3>
                <p class="text-3xl font-bold text-indigo-600">₹{{ number_format($plan->price) }}</p>
            </div>
            @if($plan->is_featured)
                <span class="bg-indigo-100 text-indigo-700 text-xs px-2 py-1 rounded">Featured</span>
            @endif
        </div>
        <p class="text-gray-500 text-sm mb-4">{{ $plan->description }}</p>
        <ul class="space-y-2 text-sm mb-4">
            <li><i class="fas fa-check text-green-500 mr-2"></i> {{ $plan->cards_limit == -1 ? 'Unlimited' : $plan->cards_limit }} Cards</li>
            <li><i class="fas fa-{{ $plan->analytics ? 'check text-green-500' : 'times text-red-500' }} mr-2"></i> Analytics</li>
            <li><i class="fas fa-{{ $plan->custom_themes ? 'check text-green-500' : 'times text-red-500' }} mr-2"></i> Custom Themes</li>
            <li><i class="fas fa-{{ $plan->crm_leads ? 'check text-green-500' : 'times text-red-500' }} mr-2"></i> CRM Leads</li>
            <li><i class="fas fa-{{ $plan->priority_support ? 'check text-green-500' : 'times text-red-500' }} mr-2"></i> Priority Support</li>
        </ul>
        <div class="flex items-center justify-between mt-4 pt-4 border-t">
            <span class="px-2 py-1 text-xs rounded-full {{ $plan->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                {{ $plan->is_active ? 'Active' : 'Inactive' }}
            </span>
            <a href="{{ route('admin.features.plan', $plan->id) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                <i class="fas fa-cubes mr-1"></i> Manage Features
            </a>
        </div>
    </div>
    @endforeach
</div>
@endsection
