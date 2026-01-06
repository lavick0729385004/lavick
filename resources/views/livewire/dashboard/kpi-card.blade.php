<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-start mb-4">
        <div>
            <p class="text-gray-600 text-sm">{{ $kpi->name }}</p>
            <p class="text-3xl font-bold text-gray-900">{{ number_format($status['value'], 2) }} {{ $kpi->unit }}</p>
        </div>
        <span class="text-2xl {{ $status['status'] === 'positive' ? 'text-green-600' : 'text-red-600' }}">
            {{ $status['status'] === 'positive' ? '↑' : '↓' }} {{ number_format(abs($status['change']), 1) }}%
        </span>
    </div>

    @if($kpi->target_value)
        <div class="mb-3">
            <div class="flex justify-between text-xs mb-1">
                <span class="text-gray-600">Target</span>
                <span class="text-gray-900 font-medium">{{ number_format($kpi->target_value, 2) }}</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min(($status['value'] / $kpi->target_value) * 100, 100) }}%"></div>
            </div>
        </div>
    @endif

    <p class="text-xs text-gray-500">Updated {{ $status['period_date']->format('M d, Y') }}</p>
</div>
