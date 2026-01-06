<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Operational Dashboard</h1>
    </div>

    <!-- Key Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm mb-2">Average Wait Time</p>
            <p class="text-3xl font-bold text-gray-900">{{ number_format($metrics['wait_time'], 1) }} min</p>
            <p class="text-xs text-gray-500 mt-2">Patient waiting time</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm mb-2">Bed Occupancy</p>
            <p class="text-3xl font-bold text-blue-600">{{ number_format($metrics['bed_occupancy'], 1) }}%</p>
            <p class="text-xs text-gray-500 mt-2">Ward utilization</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm mb-2">Lab TAT</p>
            <p class="text-3xl font-bold text-green-600">{{ number_format($metrics['lab_tat'], 1) }} hrs</p>
            <p class="text-xs text-gray-500 mt-2">Lab turnaround time</p>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm mb-2">Pharmacy TAT</p>
            <p class="text-3xl font-bold text-purple-600">{{ number_format($metrics['pharmacy_tat'], 1) }} min</p>
            <p class="text-xs text-gray-500 mt-2">Dispensing time</p>
        </div>
    </div>

    <!-- Performance Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold mb-4">Trend Analysis</h2>
            <div class="h-64 bg-gray-100 rounded-lg flex items-center justify-center">
                <p class="text-gray-500">Trend chart will display here</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-bold mb-4">Performance vs Target</h2>
            <div class="h-64 bg-gray-100 rounded-lg flex items-center justify-center">
                <p class="text-gray-500">Performance chart will display here</p>
            </div>
        </div>
    </div>
</div>
