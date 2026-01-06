<div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Inventory Dashboard</h1>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
                <p class="text-sm text-gray-600 mb-1">Low Stock Items</p>
                <h3 class="text-3xl font-bold text-red-600">{{ $lowStockItems }}</h3>
            </div>

            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-orange-500">
                <p class="text-sm text-gray-600 mb-1">Expiring Soon (30 days)</p>
                <h3 class="text-3xl font-bold text-orange-600">{{ $expiringItems }}</h3>
            </div>

            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-700">
                <p class="text-sm text-gray-600 mb-1">Expired Items</p>
                <h3 class="text-3xl font-bold text-red-700">{{ $expiredItems }}</h3>
            </div>

            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                <p class="text-sm text-gray-600 mb-1">Total Inventory Value</p>
                <h3 class="text-3xl font-bold text-blue-600">${{ number_format($totalValue, 2) }}</h3>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Quick Actions</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <a href="/inventory/stock" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-center">
                    View Stock
                </a>
                <a href="/inventory/purchase-orders" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 text-center">
                    Purchase Orders
                </a>
                <a href="/inventory/expiry-tracker" class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700 text-center">
                    Expiry Tracker
                </a>
                <a href="/inventory/suppliers" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 text-center">
                    Suppliers
                </a>
            </div>
        </div>
    </div>
</div>
