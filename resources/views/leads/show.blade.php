<x-app-layout>
    <x-slot name="title">{{ $lead->name }}</x-slot>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">{{ $lead->name }}</h2>
                    <p class="text-sm text-gray-500">{{ ucfirst(str_replace('_', ' ', $lead->source)) }}</p>
                </div>
                @php
                    $colors = [
                        'new' => 'bg-blue-50 text-blue-700',
                        'contacted' => 'bg-yellow-50 text-yellow-700',
                        'negotiation' => 'bg-purple-50 text-purple-700',
                        'converted' => 'bg-green-50 text-green-700',
                        'lost' => 'bg-red-50 text-red-700',
                    ];
                @endphp
                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $colors[$lead->status] }}">
                    {{ ucfirst($lead->status) }}
                </span>
            </div>

            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500 mb-1">Expected Value</p>
                    <p class="text-gray-900">
                        {{ $lead->expected_value ? '$' . number_format($lead->expected_value, 2) : '—' }}
                    </p>
                </div>
                <div>
                    <p class="text-gray-500 mb-1">Linked Customer</p>
                    <p class="text-gray-900">
                        @if($lead->customer)
                            <a href="{{ route('customers.show', $lead->customer) }}" class="text-gray-900 hover:underline">
                                {{ $lead->customer->name }}
                            </a>
                        @else
                            —
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-gray-500 mb-1">Created</p>
                    <p class="text-gray-900">{{ $lead->created_at->format('M d, Y') }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
                <a href="{{ route('leads.edit', $lead) }}"
                    class="bg-gray-900 text-white text-sm px-4 py-2 rounded-lg hover:bg-gray-700">
                    Edit
                </a>
                @if($lead->status !== 'converted')
                    <form method="POST" action="{{ route('leads.convert', $lead) }}"
                        onsubmit="return confirm('Convert this lead to a customer?')">
                        @csrf
                        <button type="submit"
                            class="bg-green-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-green-700">
                            Convert to Customer
                        </button>
                    </form>
                @else
                    <span class="text-sm text-green-600 font-medium">✓ Converted</span>
                @endif
                <form method="POST" action="{{ route('leads.destroy', $lead) }}"
                    onsubmit="return confirm('Delete this lead?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm text-red-500 hover:text-red-700">
                        Delete
                    </button>
                </form>
                <a href="{{ route('leads.index') }}" class="text-sm text-gray-500 hover:text-gray-700 ml-auto">
                    ← Back
                </a>
            </div>
        </div>
    </div>
</x-app-layout>