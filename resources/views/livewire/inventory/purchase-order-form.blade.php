<div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Create Purchase Order</h1>
            <p class="text-gray-600 mb-8">Add items and create a new purchase order</p>

            <form wire:submit="save" class="space-y-6">
                <!-- Supplier Selection -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Supplier</label>
                    <select wire:model="supplierId" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                        <option value="0">Choose a supplier...</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                    @error('supplierId') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Line Items -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-4">Order Items</label>
                    <div class="space-y-4">
                        @foreach($items as $index => $item)
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="grid grid-cols-3 gap-4 mb-2">
                                    <div>
                                        <label class="text-sm text-gray-600">Item</label>
                                        <select wire:model="items.{{ $index }}.inventory_item_id" class="w-full border border-gray-300 rounded px-2 py-1 text-sm">
                                            <option value="0">Select Item</option>
                                            @foreach($inventoryItems as $invItem)
                                                <option value="{{ $invItem->id }}">{{ $invItem->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="text-sm text-gray-600">Quantity</label>
                                        <input type="number" wire:model="items.{{ $index }}.quantity" class="w-full border border-gray-300 rounded px-2 py-1 text-sm">
                                    </div>
                                    <div>
                                        <label class="text-sm text-gray-600">Unit Cost</label>
                                        <input type="number" step="0.01" wire:model="items.{{ $index }}.unit_cost" class="w-full border border-gray-300 rounded px-2 py-1 text-sm">
                                    </div>
                                </div>
                                @if(count($items) > 1)
                                    <button type="button" wire:click="removeItem({{ $index }})" class="text-red-600 text-sm hover:text-red-800">
                                        Remove Item
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <button type="button" wire:click="addItem" class="mt-4 bg-gray-200 text-gray-900 px-4 py-2 rounded text-sm hover:bg-gray-300">
                        Add Item
                    </button>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea wire:model="notes" class="w-full border border-gray-300 rounded-lg px-4 py-2 h-20"></textarea>
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                        Create Order
                    </button>
                    <a href="/inventory/purchase-orders" class="bg-gray-300 text-gray-900 px-6 py-2 rounded-lg hover:bg-gray-400">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
