<div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Adjust Stock: {{ $item->name }}</h2>

    <form wire:submit="adjustStock" class="space-y-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Current Stock</label>
            <p class="text-3xl font-bold text-gray-900">{{ $item->current_stock }} {{ $item->unit_of_measure }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Adjustment Type</label>
            <select wire:model="adjustmentType" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                <option value="adjustment">Stock Adjustment</option>
                <option value="transfer">Transfer</option>
                <option value="damage">Damage Loss</option>
                <option value="loss">Other Loss</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Quantity Change (+ or -)</label>
            <input 
                type="number" 
                wire:model="adjustmentQuantity" 
                class="w-full border border-gray-300 rounded-lg px-4 py-2"
                placeholder="Enter positive or negative quantity"
            >
            @error('adjustmentQuantity') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Reason</label>
            <textarea 
                wire:model="reason" 
                class="w-full border border-gray-300 rounded-lg px-4 py-2 h-20"
                placeholder="Explain the reason for adjustment..."
            ></textarea>
            @error('reason') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Confirm Adjustment
            </button>
            <a href="/inventory/stock" class="bg-gray-300 text-gray-900 px-6 py-2 rounded-lg hover:bg-gray-400">
                Cancel
            </a>
        </div>
    </form>
</div>
