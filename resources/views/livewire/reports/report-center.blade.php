<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Reports Center</h1>
    </div>

    <!-- Category Tabs -->
    <div class="mb-6 border-b">
        <div class="flex space-x-4 overflow-x-auto">
            @foreach($categories as $category)
                <button wire:click="selectCategory('{{ $category }}')"
                    class="px-4 py-3 font-medium {{ $selectedCategory === $category ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-600 hover:text-gray-900' }}">
                    {{ ucfirst($category) }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Reports Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($reports as $report)
            <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition">
                <h3 class="text-lg font-bold mb-2">{{ $report->name }}</h3>
                <p class="text-gray-600 text-sm mb-4">{{ $report->description }}</p>
                
                <div class="flex gap-2">
                    <a href="{{ route('admin.reports.view', $report) }}"
                        class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-center">
                        View Report
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    @if($reports->isEmpty())
        <div class="text-center py-12 text-gray-500">
            <p>No reports available in this category</p>
        </div>
    @endif
</div>
