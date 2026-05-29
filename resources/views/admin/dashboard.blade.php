<x-app-layout>
    <x-slot name="title">Admin Dashboard</x-slot>

    <div class="mb-6">
        <span class="bg-red-50 text-red-700 text-xs font-medium px-3 py-1 rounded-full">Admin Panel</span>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-blue-50 flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Users</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $totalUsers }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-green-50 flex items-center justify-center">
                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
            <div class="w-12 h-12 rounded-lg bg-yellow-50 flex items-center justify-center">
                <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
            <div class="w-12 h-12 rounded-lg bg-purple-50 flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total Tasks</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $totalTasks }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-orange-50 flex items-center justify-center">
                <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Pending Tasks</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $pendingTasks }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-teal-50 flex items-center justify-center">
                <svg class="w-6 h-6 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-500">Deals Converted</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $dealsConverted }}</p>
            </div>
        </div>
    </div>

    <!-- Recent Users -->
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-gray-700">Recent Users</h2>
            <a href="{{ route('admin.users.index') }}" class="text-xs text-gray-400 hover:text-gray-600">View all</a>
        </div>
        @forelse($recentUsers as $user)
            <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                <div class="flex items-center gap-3">
                    <div
                        class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-xs font-medium text-gray-600">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $user->name }}</p>
                        <p class="text-xs text-gray-400">{{ $user->email }}</p>
                    </div>
                </div>
                <span class="text-xs text-gray-400">{{ $user->created_at->format('M d, Y') }}</span>
            </div>
        @empty
            <p class="text-sm text-gray-400">No users yet.</p>
        @endforelse
    </div>
    <!-- User Stats Table -->
    <div class="bg-white rounded-xl border border-gray-200 p-6 mt-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-gray-700">User Activity Overview</h2>
            <a href="{{ route('admin.users.index') }}" class="text-xs text-gray-400 hover:text-gray-600">Manage
                users</a>
        </div>
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-200 bg-gray-50">
                    <th class="text-left px-4 py-3 text-gray-500 font-medium">User</th>
                    <th class="text-left px-4 py-3 text-gray-500 font-medium">Role</th>
                    <th class="text-left px-4 py-3 text-gray-500 font-medium">Customers</th>
                    <th class="text-left px-4 py-3 text-gray-500 font-medium">Leads</th>
                    <th class="text-left px-4 py-3 text-gray-500 font-medium">Tasks</th>
                    <th class="text-left px-4 py-3 text-gray-500 font-medium">Joined</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($userStats as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-xs font-medium text-gray-600">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            @foreach($user->roles as $role)
                                <span class="px-2 py-1 rounded-full text-xs font-medium
                                        {{ $role->name === 'admin' ? 'bg-red-50 text-red-700' : 'bg-blue-50 text-blue-700' }}">
                                    {{ ucfirst($role->name) }}
                                </span>
                            @endforeach
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $user->customers_count }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $user->leads_count }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $user->tasks_count }}</td>
                        <td class="px-4 py-3 text-gray-400">{{ $user->created_at->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-400">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>