<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Key Performance Indicators</h1>

    <!-- Category Tabs -->
    <div class="mb-6 border-b">
        <div class="flex space-x-4 overflow-x-auto">
            @foreach($categories as $category)
                <button wire:click="filterByCategory('{{ $category }}')"
                    class="px-4 py-3 font-medium {{ $selectedCategory === $category ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-600 hover:text-gray-900' }}">
                    {{ ucfirst(str_replace('_', ' ', $category)) }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- KPI Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($kpis as $kpi)
            <livewire:dashboard.kpi-card :kpi="$kpi" />
        @endforeach
    </div>

    @if(empty($kpis))
        <div class="text-center py-12 text-gray-500">
            <p>No KPIs available in this category</p>
        </div>
    @endif
</div>
