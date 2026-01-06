<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Financial Dashboard</h1>
        <button wire:click="refreshMetrics" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            Refresh
        </button>
    </div>

    <!-- Key Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm mb-2">Total Revenue</p>
            <p class="text-3xl font-bold text-gray-900">₦{{ number_format($metrics['total_revenue'], 0) }}</p>
            <p class="text-xs text-gray-500 mt-2">This month</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm mb-2">Collections</p>
            <p class="text-3xl font-bold text-green-600">₦{{ number_format($metrics['total_collections'], 0) }}</p>
            <p class="text-xs text-gray-500 mt-2">Payments received</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm mb-2">Outstanding</p>
            <p class="text-3xl font-bold text-red-600">₦{{ number_format($metrics['outstanding_balance'], 0) }}</p>
            <p class="text-xs text-gray-500 mt-2">Pending payment</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm mb-2">Avg Daily Revenue</p>
            <p class="text-3xl font-bold text-blue-600">₦{{ number_format($metrics['avg_daily_revenue'], 0) }}</p>
            <p class="text-xs text-gray-500 mt-2">Per day average</p>
        </div>
    </div>

    <!-- Charts Placeholder -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold mb-4">Revenue Trend</h2>
            <div class="h-64 bg-gray-100 rounded-lg flex items-center justify-center">
                <p class="text-gray-500">Revenue chart will display here</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold mb-4">Payment Methods</h2>
            <div class="h-64 bg-gray-100 rounded-lg flex items-center justify-center">
                <p class="text-gray-500">Payment breakdown chart will display here</p>
            </div>
        </div>
    </div>
</div>
