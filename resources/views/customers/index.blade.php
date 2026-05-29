<x-app-layout>
    <x-slot name="title">Customers</x-slot>

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold text-gray-700">All Customers</h2>
        <a href="{{ route('customers.create') }}"
            class="bg-gray-900 text-white text-sm px-4 py-2 rounded-lg hover:bg-gray-700">
            + Add Customer
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('customers.index') }}" class="mb-4 flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Search by name, email or company..."
            class="w-full md:w-80 border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-300">
        <button type="submit" class="bg-gray-900 text-white text-sm px-4 py-2 rounded-lg hover:bg-gray-700">
            Search
        </button>
        @if(request('search'))
            <a href="{{ route('customers.index') }}" class="text-sm text-gray-500 hover:text-gray-700 px-3 py-2">Clear</a>
        @endif
    </form>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-200 bg-gray-50">
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">Name</th>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">Email</th>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">Phone</th>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">Company</th>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">Status</th>
                    <th class="text-left px-6 py-3 text-gray-500 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($customers as $customer)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900">
                            <a href="{{ route('customers.show', $customer) }}" class="hover:underline">
                                {{ $customer->name }}
                            </a>
                        </td>
                        <td class="px-6 py-4 text-gray-500">{{ $customer->email ?? '—' }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $customer->phone ?? '—' }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $customer->company ?? '—' }}</td>
                        <td class="px-6 py-4">
                            @php
                                $colors = [
                                    'active' => 'bg-green-50 text-green-700',
                                    'inactive' => 'bg-red-50 text-red-700',
                                    'prospect' => 'bg-yellow-50 text-yellow-700',
                                ];
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $colors[$customer->status] }}">
                                {{ ucfirst($customer->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('customers.edit', $customer) }}"
                                    class="text-gray-500 hover:text-gray-900 text-xs">Edit</a>
                                <form method="POST" action="{{ route('customers.destroy', $customer) }}"
                                    onsubmit="return confirm('Delete this customer?')">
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
                            @if(request('search'))
                                No customers found for "{{ request('search') }}".
                            @else
                                No customers yet. Add your first one.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($customers->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
</x-app-layout>