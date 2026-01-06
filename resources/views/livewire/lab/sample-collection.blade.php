<div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Sample Collection</h2>
    <p class="text-gray-600 mb-6">Lab Order: {{ $order->order_number }}</p>

    <div class="space-y-4 mb-8">
        <h3 class="font-semibold text-gray-900">Tests to Collect:</h3>
        @foreach($items as $item)
            <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-blue-500">
                <p class="font-medium text-gray-900">{{ $item->labTest->name }}</p>
                <p class="text-sm text-gray-600">{{ $item->labTest->description }}</p>
            </div>
        @endforeach
    </div>

    <button 
        wire:click="markSampleCollected" 
        class="w-full bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 font-semibold"
    >
        ✓ Confirm Samples Collected
    </button>
</div>
