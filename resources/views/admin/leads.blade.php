@extends('admin.layout')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Leads</h1>
    <p class="text-gray-600">All captured leads</p>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Card</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach($leads as $lead)
            <tr>
                <td class="px-6 py-4 font-medium text-gray-800">{{ $lead->name }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $lead->email }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $lead->card->full_name }}</td>
                <td class="px-6 py-4">
                    <form action="{{ route('admin.leads.update', $lead) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <select name="status" onchange="this.form.submit()" class="text-sm border rounded px-2 py-1">
                            <option value="new" {{ $lead->status === 'new' ? 'selected' : '' }}>New</option>
                            <option value="contacted" {{ $lead->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                            <option value="converted" {{ $lead->status === 'converted' ? 'selected' : '' }}>Converted</option>
                            <option value="lost" {{ $lead->status === 'lost' ? 'selected' : '' }}>Lost</option>
                        </select>
                    </form>
                </td>
                <td class="px-6 py-4 text-gray-500 text-sm">{{ $lead->created_at->format('M d, Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="px-6 py-4">
        {{ $leads->links() }}
    </div>
</div>
@endsection
