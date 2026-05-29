<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-blue-50 flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Customers</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $totalCustomers }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-green-50 flex items-center justify-center">
                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Leads</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $totalLeads }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-yellow-50 flex items-center justify-center">
                <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Pending Tasks</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $pendingTasks }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-purple-50 flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Deals Converted</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $dealsWon }}</p>
            </div>
        </div>
    </div>

    <!-- Recent Tasks + Latest Leads -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Tasks -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-gray-700">Recent Tasks</h2>
                <a href="{{ route('tasks.index') }}" class="text-xs text-gray-400 hover:text-gray-600">View all</a>
            </div>
            @forelse($recentTasks as $task)
                <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                    <div>
                        <p
                            class="text-sm font-medium text-gray-800 {{ $task->status === 'completed' ? 'line-through text-gray-400' : '' }}">
                            {{ $task->title }}
                        </p>
                        <p class="text-xs text-gray-400 mt-0.5">
                            {{ $task->due_date ? 'Due ' . $task->due_date->format('M d') : 'No due date' }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-50 text-yellow-700',
                                'completed' => 'bg-green-50 text-green-700',
                            ];
                        @endphp
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $statusColors[$task->status] }}">
                            {{ ucfirst($task->status) }}
                        </span>
                        @if($task->status === 'pending')
                            <form method="POST" action="{{ route('tasks.complete', $task) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="text-xs text-green-600 hover:text-green-800 border border-green-200 rounded px-2 py-1 hover:bg-green-50">
                                    ✓ Done
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-400">No tasks yet.</p>
            @endforelse
        </div>

        <!-- Latest Leads -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-gray-700">Latest Leads</h2>
                <a href="{{ route('leads.index') }}" class="text-xs text-gray-400 hover:text-gray-600">View all</a>
            </div>
            @forelse($latestLeads as $lead)
                <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $lead->name }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">
                            {{ $lead->customer->name ?? 'No customer linked' }}
                        </p>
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
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $colors[$lead->status] }}">
                        {{ ucfirst($lead->status) }}
                    </span>
                </div>
            @empty
                <p class="text-sm text-gray-400">No leads yet.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>