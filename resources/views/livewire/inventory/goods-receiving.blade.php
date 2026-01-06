<div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Receive Goods</h1>
            <p class="text-gray-600 mb-8">PO: {{ $purchaseOrder->po_number }} - {{ $purchaseOrder->supplier->name }}</p>

            <form wire:submit="receiveGoods" class="space-y-6">
                <div class="space-y-4">
                    @foreach($poItems as $item)
                        <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-blue-500">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $item->inventoryItem->name }}</h3>
                                    <p class="text-sm text-gray-600">Ordered: {{ $item->quantity_ordered }}</p>
                                </div>
                                <p class="text-sm font-medium">{{ $item->unit_cost }}/unit</p>
                            </div>

                            <div class="grid grid-cols-3 gap-4">
                                <div>
                                    <label class="text-sm text-gray-700">Already Received</label>
                                    <p class="text-lg font-semibold">{{ $item->quantity_received }}</p>
                                </div>
                                <div>
                                    <label class="text-sm text-gray-700">Still to Receive</label>
                                    <p class="text-lg font-semibold text-orange-600">{{ $item->quantity_ordered - $item->quantity_received }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Receive Now</label>
                                    <input 
                                        type="number" 
                                        wire:model="receivedQuantities.{{ $item->id }}" 
                                        class="w-full border border-gray-300 rounded px-3 py-2"
                                        max="{{ $item->quantity_ordered - $item->quantity_received }}"
                                    >
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                        Confirm Receipt
                    </button>
                    <a href="/inventory/purchase-orders" class="bg-gray-300 text-gray-900 px-6 py-2 rounded-lg hover:bg-gray-400">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
