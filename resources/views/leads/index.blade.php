<x-app-layout>
    <x-slot name="title">Leads</x-slot>

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold text-gray-700">All Leads</h2>
        <a href="{{ route('leads.create') }}"
            class="bg-gray-900 text-white text-sm px-4 py-2 rounded-lg hover:bg-gray-700">
            + Add Lead
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('leads.index') }}" class="mb-4 flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search leads..."
            class="w-full md:w-64 border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-300">

        <select name="status"
            class="border border-gray-200 rounded-lg px-4 py-2 pr-8 text-sm focus:outline-none focus:ring-2 focus:ring-gray-300 appearance-none bg-white">
            <option value="">All Statuses</option>
            <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>New</option>
            <option value="contacted" {{ request('status') == 'contacted' ? 'selected' : '' }}>Contacted</option>
            <option value="negotiation" {{ request('status') == 'negotiation' ? 'selected' : '' }}>Negotiation</option>
            <option value="converted" {{ request('status') == 'converted' ? 'selected' : '' }}>Converted</option>
            <option value="lost" {{ request('status') == 'lost' ? 'selected' : '' }}>Lost</option>
        </select>

        <button type="submit" class="bg-gray-900 text-white text-sm px-4 py-2 rounded-lg hover:bg-gray-700">
            Filter
        </button>

        @if(request('search') || request('status'))
            <a href="{{ route('leads.index') }}" class="text-sm text-gray-500 hover:text-gray-700 px-3 py-2">Clear</a>
        @endif
    </form>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-200 bg-gray-50">
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">Name</th>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">Source</th>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">Status</th>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">Expected Value</th>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">Customer</th>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($leads as $lead)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900">
                            <a href="{{ route('leads.show', $lead) }}" class="hover:underline">
                                {{ $lead->name }}
                            </a>
                        </td>
                        <td class="px-6 py-4 text-gray-500">{{ ucfirst(str_replace('_', ' ', $lead->source)) }}</td>
                        <td class="px-6 py-4">
                            @php
                                $colors = [
                                    'new' => 'bg-blue-50 text-blue-700',
                                    'contacted' => 'bg-yellow-50 text-yellow-700',
                                    'negotiation' => 'bg-purple-50 text-purple-700',
                                    'converted' => 'bg-green-50 text-green-700',
                                    'lost' => 'bg-red-50 text-red-700',
                                ];
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $colors[$lead->status] }}">
                                {{ ucfirst($lead->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-500">
                            {{ $lead->expected_value ? '$' . number_format($lead->expected_value, 2) : '—' }}
                        </td>
                        <td class="px-6 py-4 text-gray-500">
                            {{ $lead->customer->name ?? '—' }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('leads.edit', $lead) }}"
                                    class="text-gray-500 hover:text-gray-900 text-xs">Edit</a>
                                <form method="POST" action="{{ route('leads.destroy', $lead) }}"
                                    onsubmit="return confirm('Delete this lead?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-600 text-xs">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            @if(request('search') || request('status'))
                                No leads found matching your filters.
                            @else
                                No leads yet. Add your first one.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($leads->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $leads->links() }}
            </div>
        @endif
    </div>
</x-app-layout>