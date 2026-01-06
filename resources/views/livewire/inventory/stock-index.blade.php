<div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Stock Management</h1>
                <p class="text-gray-600 mt-1">View and manage inventory items</p>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input 
                    type="text" 
                    placeholder="Search items..." 
                    wire:model.live="search"
                    class="border border-gray-300 rounded-lg px-4 py-2"
                >
                <select wire:model.live="category" class="border border-gray-300 rounded-lg px-4 py-2">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ ucfirst($cat) }}</option>
                    @endforeach
                </select>
                <label class="flex items-center">
                    <input type="checkbox" wire:model.live="showLowStockOnly" class="mr-2">
                    <span>Low Stock Only</span>
                </label>
            </div>
        </div>

        <!-- Stock List -->
        <div class="space-y-4">
            @forelse($items as $item)
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $item->name }}</h3>
                            <p class="text-sm text-gray-600">{{ ucfirst($item->category) }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-sm {{ 
                            $item->low_stock ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'
                        }}">
                            {{ $item->low_stock ? 'Low Stock' : 'Adequate' }}
                        </span>
                    </div>

                    <div class="grid grid-cols-4 gap-4 mb-4">
                        <div>
                            <p class="text-sm text-gray-600">Current Stock</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $item->current_stock }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Reorder Level</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $item->reorder_level }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Unit</p>
                            <p class="text-xl font-semibold text-gray-900">{{ $item->unit_of_measure }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Location</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $item->storage_location }}</p>
                        </div>
                    </div>

                    <!-- Batches -->
                    @if($item->batches->count() > 0)
                        <div class="border-t pt-4 mt-4">
                            <p class="text-sm font-semibold text-gray-700 mb-2">Batches ({{ $item->batches->count() }})</p>
                            <div class="space-y-2">
                                @foreach($item->batches->take(3) as $batch)
                                    <div class="text-sm bg-gray-50 p-2 rounded flex justify-between">
                                        <span>{{ $batch->batch_number }} - {{ $batch->quantity_remaining }} units</span>
                                        <span class="text-gray-600">Exp: {{ $batch->expiry_date->format('M d, Y') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="flex gap-2 mt-4">
                        <a href="/inventory/stock/{{ $item->id }}/adjust" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                            Adjust Stock
                        </a>
                        <a href="/inventory/stock/{{ $item->id }}" class="bg-gray-200 text-gray-900 px-4 py-2 rounded text-sm hover:bg-gray-300">
                            View Details
                        </a>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-lg shadow p-8 text-center text-gray-500">
                    No inventory items found
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $items->links() }}
        </div>
    </div>
</div>
