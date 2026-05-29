<x-app-layout>
    <x-slot name="title">{{ $customer->name }}</x-slot>

    <div class="max-w-3xl space-y-6">
        <!-- Customer Card -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-4">
                    <div
                        class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center text-lg font-semibold text-gray-600">
                        {{ strtoupper(substr($customer->name, 0, 1)) }}
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">{{ $customer->name }}</h2>
                        <p class="text-sm text-gray-500">{{ $customer->company ?? 'No company' }}</p>
                    </div>
                </div>
                @php
                    $colors = [
                        'active' => 'bg-green-50 text-green-700',
                        'inactive' => 'bg-red-50 text-red-700',
                        'prospect' => 'bg-yellow-50 text-yellow-700',
                    ];
                @endphp
                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $colors[$customer->status] }}">
                    {{ ucfirst($customer->status) }}
                </span>
            </div>

            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500 mb-1">Email</p>
                    <p class="text-gray-900">{{ $customer->email ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-gray-500 mb-1">Phone</p>
                    <p class="text-gray-900">{{ $customer->phone ?? '—' }}</p>
                </div>
                <div class="col-span-2">
                    <p class="text-gray-500 mb-1">Notes</p>
                    <p class="text-gray-900">{{ $customer->notes_text ?? '—' }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
                <a href="{{ route('customers.edit', $customer) }}"
                    class="bg-gray-900 text-white text-sm px-4 py-2 rounded-lg hover:bg-gray-700">
                    Edit
                </a>
                <form method="POST" action="{{ route('customers.destroy', $customer) }}"
                    onsubmit="return confirm('Delete this customer?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm text-red-500 hover:text-red-700">
                        Delete
                    </button>
                </form>
                <a href="{{ route('customers.index') }}" class="text-sm text-gray-500 hover:text-gray-700 ml-auto">
                    ← Back
                </a>
            </div>
        </div>

        <!-- Linked Leads -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Linked Leads</h3>
            @forelse($customer->leads as $lead)
                <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $lead->name }}</p>
                        <p class="text-xs text-gray-400">{{ ucfirst(str_replace('_', ' ', $lead->source)) }}</p>
                    </div>
                    @php
                        $leadColors = [
                            'new' => 'bg-blue-50 text-blue-700',
                            'contacted' => 'bg-yellow-50 text-yellow-700',
                            'negotiation' => 'bg-purple-50 text-purple-700',
                            'converted' => 'bg-green-50 text-green-700',
                            'lost' => 'bg-red-50 text-red-700',
                        ];
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $leadColors[$lead->status] }}">
                        {{ ucfirst($lead->status) }}
                    </span>
                </div>
            @empty
                <p class="text-sm text-gray-400">No leads linked to this customer.</p>
            @endforelse
        </div>

        <!-- Linked Tasks -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Linked Tasks</h3>
            @forelse($customer->tasks as $task)
                <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $task->title }}</p>
                        <p class="text-xs text-gray-400">
                            {{ $task->due_date ? 'Due ' . $task->due_date->format('M d, Y') : 'No due date' }}
                        </p>
                    </div>
                    @php
                        $statusColors = [
                            'pending' => 'bg-yellow-50 text-yellow-700',
                            'completed' => 'bg-green-50 text-green-700',
                        ];
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $statusColors[$task->status] }}">
                        {{ ucfirst($task->status) }}
                    </span>
                </div>
            @empty
                <p class="text-sm text-gray-400">No tasks linked to this customer.</p>
            @endforelse
        </div>

        <!-- Activity Timeline / Notes -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Activity Timeline</h3>

            <!-- Add Note Form -->
            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('notes.store', $customer) }}" class="mb-6">
                @csrf
                <textarea name="body" rows="3" placeholder="Log a call, meeting, update..."
                    class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-300">{{ old('body') }}</textarea>
                @error('body') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                <button type="submit"
                    class="mt-2 bg-gray-900 text-white text-sm px-4 py-2 rounded-lg hover:bg-gray-700">
                    Add Note
                </button>
            </form>

            <!-- Notes List -->
            <div class="space-y-4">
                @forelse($customer->activities as $note)
                    <div class="flex gap-3">
                        <div
                            class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-xs font-medium text-gray-600 shrink-0">
                            {{ strtoupper(substr($note->user->name, 0, 1)) }}
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-1">
                                <p class="text-xs font-medium text-gray-700">{{ $note->user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $note->created_at->format('M d, Y · g:i A') }}</p>
                            </div>
                            <p class="text-sm text-gray-600 bg-gray-50 rounded-lg px-4 py-3">{{ $note->body }}</p>
                            <form method="POST" action="{{ route('notes.destroy', $note) }}" class="mt-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-400 hover:text-red-600">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">No activity yet. Add your first note above.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>