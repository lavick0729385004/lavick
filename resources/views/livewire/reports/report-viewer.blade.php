<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">{{ $report->name }}</h1>
        <div class="space-x-2">
            <button wire:click="generateReport" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Generate
            </button>
            @if($reportData)
                <div class="inline-block relative">
                    <button class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 dropdown-toggle">
                        Export
                    </button>
                    <div class="dropdown-menu hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-10">
                        <button wire:click="exportReport('pdf')" class="block w-full text-left px-4 py-2 hover:bg-gray-100">PDF</button>
                        <button wire:click="exportReport('excel')" class="block w-full text-left px-4 py-2 hover:bg-gray-100">Excel</button>
                        <button wire:click="exportReport('csv')" class="block w-full text-left px-4 py-2 hover:bg-gray-100">CSV</button>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @if(session('message'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">{{ session('message') }}</div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">{{ session('error') }}</div>
    @endif

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-lg font-bold mb-4">Filters</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @foreach($availableFilters as $key => $filter)
                <div>
                    <label class="block text-sm font-medium mb-2">{{ $filter['label'] ?? ucfirst($key) }}</label>
                    @if(($filter['type'] ?? 'text') === 'date')
                        <input type="date" wire:model="filters.{{ $key }}" class="w-full px-3 py-2 border rounded-lg">
                    @else
                        <input type="text" wire:model="filters.{{ $key }}" class="w-full px-3 py-2 border rounded-lg">
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Status -->
    @if($status === 'generating')
        <div class="text-center py-12">
            <p class="text-gray-600">Generating report...</p>
            <div class="mt-4 inline-block">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
            </div>
        </div>
    @elseif($reportData)
        <!-- Results Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        @foreach($columns as $column)
                            <th class="px-6 py-3 text-left font-medium text-gray-700">{{ $column['label'] }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportData as $row)
                        <tr class="border-b hover:bg-gray-50">
                            @foreach($columns as $column)
                                <td class="px-6 py-4 text-sm">{{ $row->{$column['key']} ?? '-' }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
