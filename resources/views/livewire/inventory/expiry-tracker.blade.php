<div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Expiry Tracker</h1>

        <!-- Filter -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Days Until Expiry</label>
                    <input 
                        type="number" 
                        wire:model.live="daysAhead" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-2"
                        min="1"
                        max="365"
                    >
                </div>
                <label class="flex items-center mt-8">
                    <input type="checkbox" wire:model.live="showExpiredOnly" class="mr-2">
                    <span class="font-medium">Show Expired Only</span>
                </label>
            </div>
        </div>

        <!-- Batches List -->
        <div class="space-y-4">
            @forelse($batches as $batch)
                <div class="bg-white rounded-lg shadow p-6 border-l-4 {{ $batch->is_expired ? 'border-red-600' : ($batch->is_expiring ? 'border-orange-500' : 'border-blue-500') }}">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $batch->inventoryItem->name }}</h3>
                            <p class="text-sm text-gray-600">Batch: {{ $batch->batch_number }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-sm {{ 
                            $batch->is_expired ? 'bg-red-100 text-red-800' : 
                            ($batch->is_expiring ? 'bg-orange-100 text-orange-800' : 'bg-blue-100 text-blue-800')
                        }}">
                            {{ $batch->is_expired ? 'EXPIRED' : ($batch->is_expiring ? 'EXPIRING' : 'VALID') }}
                        </span>
                    </div>

                    <div class="grid grid-cols-5 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Quantity</p>
                            <p class="text-lg font-semibold">{{ $batch->quantity_remaining }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Manufacturer</p>
                            <p class="text-lg font-semibold">{{ $batch->manufacture_date->format('M d, Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Expiry Date</p>
                            <p class="text-lg font-semibold {{ $batch->is_expired ? 'text-red-600' : '' }}">
                                {{ $batch->expiry_date->format('M d, Y') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Days Left</p>
                            <p class="text-lg font-semibold {{ $batch->is_expired ? 'text-red-600' : '' }}">
                                {{ $batch->is_expired ? 'EXPIRED' : $batch->days_to_expiry }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Supplier</p>
                            <p class="text-lg font-semibold">{{ $batch->supplier->name }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-lg shadow p-8 text-center text-gray-500">
                    No items found with current filters
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $batches->links() }}
        </div>
    </div>
</div>
