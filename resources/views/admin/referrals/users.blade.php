@extends('admin.layout')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Referral Users</h1>
    <p class="text-gray-600">Users who have made referrals</p>
</div>

<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-3 text-sm font-semibold text-gray-600">User</th>
                        <th class="text-left py-3 text-sm font-semibold text-gray-600">Referral Code</th>
                        <th class="text-center py-3 text-sm font-semibold text-gray-600">Total</th>
                        <th class="text-center py-3 text-sm font-semibold text-gray-600">Paid</th>
                        <th class="text-left py-3 text-sm font-semibold text-gray-600">Plan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                                        <span class="text-indigo-600 font-medium">{{ substr($user->name, 0, 1) }}</span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $user->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3">
                                <span class="font-mono text-sm bg-gray-100 px-2 py-1 rounded">{{ $user->referralCode->code ?? 'N/A' }}</span>
                            </td>
                            <td class="py-3 text-center">
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">{{ $user->total_referrals ?? 0 }}</span>
                            </td>
                            <td class="py-3 text-center">
                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">{{ $user->paid_referrals ?? 0 }}</span>
                            </td>
                            <td class="py-3">
                                <span class="px-2 py-1 bg-purple-100 text-purple-700 rounded text-xs">{{ $user->current_plan->name ?? 'Free' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-500">No users with referrals yet</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($users->hasPages())
    <div class="p-4">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
