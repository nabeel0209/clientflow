<x-app-layout>
    <x-slot name="title">{{ $task->title }}</x-slot>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">{{ $task->title }}</h2>
                    <p class="text-sm text-gray-500 mt-1">{{ $task->description ?? 'No description' }}</p>
                </div>
                @php
                    $statusColors = [
                        'pending'   => 'bg-yellow-50 text-yellow-700',
                        'completed' => 'bg-green-50 text-green-700',
                    ];
                @endphp
                <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusColors[$task->status] }}">
                    {{ ucfirst($task->status) }}
                </span>
            </div>

            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500 mb-1">Priority</p>
                    @php
                        $priorityColors = [
                            'low'    => 'bg-gray-100 text-gray-600',
                            'medium' => 'bg-yellow-50 text-yellow-700',
                            'high'   => 'bg-red-50 text-red-700',
                        ];
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $priorityColors[$task->priority] }}">
                        {{ ucfirst($task->priority) }}
                    </span>
                </div>
                <div>
                    <p class="text-gray-500 mb-1">Due Date</p>
                    <p class="text-gray-900">
                        {{ $task->due_date ? $task->due_date->format('M d, Y') : '—' }}
                    </p>
                </div>
                <div>
                    <p class="text-gray-500 mb-1">Linked Customer</p>
                    <p class="text-gray-900">
                        @if($task->customer)
                            <a href="{{ route('customers.show', $task->customer) }}"
                               class="text-gray-900 hover:underline">
                                {{ $task->customer->name }}
                            </a>
                        @else
                            —
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-gray-500 mb-1">Created</p>
                    <p class="text-gray-900">{{ $task->created_at->format('M d, Y') }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-100">
                <a href="{{ route('tasks.edit', $task) }}"
                   class="bg-gray-900 text-white text-sm px-4 py-2 rounded-lg hover:bg-gray-700">
                    Edit
                </a>
                <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                      onsubmit="return confirm('Delete this task?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm text-red-500 hover:text-red-700">
                        Delete
                    </button>
                </form>
                <a href="{{ route('tasks.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700 ml-auto">
                    ← Back
                </a>
            </div>
        </div>
    </div>
</x-app-layout>