<x-app-layout>
    <x-slot name="title">Analytics</x-slot>

    <!-- Period Filter -->
    <div class="flex items-center gap-3 mb-6">
        @foreach(['today' => 'Today', 'week' => 'This Week', 'month' => 'This Month', 'year' => 'This Year'] as $key => $label)
            <a href="{{ route('admin.analytics', ['period' => $key]) }}"
                class="px-4 py-2 rounded-lg text-sm font-medium
                   {{ $period === $key ? 'bg-gray-900 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- Period Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <p class="text-sm text-gray-500 mb-1">Leads Generated</p>
            <p class="text-3xl font-semibold text-gray-900">{{ $leadsInPeriod }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <p class="text-sm text-gray-500 mb-1">Deals Converted</p>
            <p class="text-3xl font-semibold text-gray-900">{{ $convertedInPeriod }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <p class="text-sm text-gray-500 mb-1">Revenue</p>
            <p class="text-3xl font-semibold text-gray-900">${{ number_format($revenueInPeriod, 2) }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <p class="text-sm text-gray-500 mb-1">Conversion Rate</p>
            <p class="text-3xl font-semibold text-gray-900">{{ $conversionRate }}%</p>
        </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Leads Per Month -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Leads Per Month</h3>
            <canvas id="leadsChart" height="120"></canvas>
        </div>

        <!-- Revenue Per Month -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Revenue Per Month</h3>
            <canvas id="revenueChart" height="120"></canvas>
        </div>
    </div>

    <!-- Charts Row 2 -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Lead Status Breakdown -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Lead Status Breakdown</h3>
            <canvas id="statusChart" height="200"></canvas>
        </div>

        <!-- Lead Source Breakdown -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Lead Sources</h3>
            <canvas id="sourceChart" height="200"></canvas>
        </div>

        <!-- Customer Growth -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Customer Growth</h3>
            <canvas id="customerChart" height="200"></canvas>
        </div>
    </div>

    <!-- Revenue Analysis -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Revenue Analysis</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <div>
                        <p class="text-sm font-medium text-gray-700">Expected Pipeline</p>
                        <p class="text-xs text-gray-400">Active leads expected value</p>
                    </div>
                    <p class="text-sm font-semibold text-blue-600">${{ number_format($totalExpectedRevenue, 2) }}</p>
                </div>
                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <div>
                        <p class="text-sm font-medium text-gray-700">Actual Revenue</p>
                        <p class="text-xs text-gray-400">Closed deals total</p>
                    </div>
                    <p class="text-sm font-semibold text-green-600">${{ number_format($totalActualRevenue, 2) }}</p>
                </div>
                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <div>
                        <p class="text-sm font-medium text-gray-700">Lost Revenue</p>
                        <p class="text-xs text-gray-400">Lost leads expected value</p>
                    </div>
                    <p class="text-sm font-semibold text-red-600">${{ number_format($totalLostRevenue, 2) }}</p>
                </div>
                <div class="flex items-center justify-between py-3">
                    <div>
                        <p class="text-sm font-medium text-gray-700">Avg Deal Size</p>
                        <p class="text-xs text-gray-400">Average closed deal value</p>
                    </div>
                    <p class="text-sm font-semibold text-purple-600">${{ number_format($avgDealSize ?? 0, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Budget -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Monthly Budget</h3>

            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if($budget)
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm text-gray-500">Budget for {{ \Carbon\Carbon::now()->format('F Y') }}</p>
                        <p class="text-sm font-semibold text-gray-900">${{ number_format($budget->amount, 2) }}</p>
                    </div>
                    @php
                        $percentage = $budget->amount > 0 ? min(($revenueInPeriod / $budget->amount) * 100, 100) : 0;
                        $barColor = $percentage >= 100 ? 'bg-green-500' : ($percentage >= 50 ? 'bg-yellow-500' : 'bg-red-500');
                    @endphp
                    <div class="w-full bg-gray-100 rounded-full h-3 mb-2">
                        <div class="{{ $barColor }} h-3 rounded-full transition-all" style="width: {{ $percentage }}%">
                        </div>
                    </div>
                    <div class="flex justify-between text-xs text-gray-400">
                        <span>Revenue: ${{ number_format($revenueInPeriod, 2) }}</span>
                        <span>{{ round($percentage) }}% of budget</span>
                    </div>

                    @if($revenueInPeriod >= $budget->amount)
                        <p class="mt-3 text-sm text-green-600 font-medium">✓ Budget target reached!</p>
                    @else
                        <p class="mt-3 text-sm text-gray-500">
                            ${{ number_format($budget->amount - $revenueInPeriod, 2) }} remaining to reach budget
                        </p>
                    @endif
                </div>
            @else
                <p class="text-sm text-gray-400 mb-4">No budget set for this month.</p>
            @endif

            <form method="POST" action="{{ route('admin.analytics.budget') }}">
                @csrf
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Set Budget for Month</label>
                        <input type="month" name="month" value="{{ \Carbon\Carbon::now()->format('Y-m') }}"
                            class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Amount ($)</label>
                        <input type="number" name="amount" step="0.01" min="0" placeholder="e.g. 10000"
                            class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-300">
                    </div>
                    <button type="submit"
                        class="w-full bg-gray-900 text-white text-sm px-4 py-2 rounded-lg hover:bg-gray-700">
                        Set Budget
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <script>
        const months = @json($months);
        const leadsPerMonth = @json($leadsPerMonth);
        const revenuePerMonth = @json($revenuePerMonth);
        const customerGrowth = @json($customerGrowth);
        const statusBreakdown = @json($statusBreakdown);
        const sourceBreakdown = @json($sourceBreakdown);

        // Leads Per Month
        new Chart(document.getElementById('leadsChart'), {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                    label: 'Leads',
                    data: leadsPerMonth,
                    backgroundColor: 'rgba(59, 130, 246, 0.5)',
                    borderColor: 'rgb(59, 130, 246)',
                    borderWidth: 1,
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });

        // Revenue Per Month
        new Chart(document.getElementById('revenueChart'), {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Revenue',
                    data: revenuePerMonth,
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderColor: 'rgb(16, 185, 129)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });

        // Lead Status Breakdown
        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: ['New', 'Contacted', 'Negotiation', 'Converted', 'Lost'],
                datasets: [{
                    data: Object.values(statusBreakdown),
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.7)',
                        'rgba(234, 179, 8, 0.7)',
                        'rgba(168, 85, 247, 0.7)',
                        'rgba(16, 185, 129, 0.7)',
                        'rgba(239, 68, 68, 0.7)',
                    ],
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } }
            }
        });

        // Lead Source Breakdown
        new Chart(document.getElementById('sourceChart'), {
            type: 'doughnut',
            data: {
                labels: ['Website', 'Referral', 'Social Media', 'Cold Call', 'Other'],
                datasets: [{
                    data: Object.values(sourceBreakdown),
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.7)',
                        'rgba(16, 185, 129, 0.7)',
                        'rgba(168, 85, 247, 0.7)',
                        'rgba(234, 179, 8, 0.7)',
                        'rgba(107, 114, 128, 0.7)',
                    ],
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } }
            }
        });

        // Customer Growth
        new Chart(document.getElementById('customerChart'), {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'New Customers',
                    data: customerGrowth,
                    backgroundColor: 'rgba(168, 85, 247, 0.1)',
                    borderColor: 'rgb(168, 85, 247)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });
    </script>
</x-app-layout>