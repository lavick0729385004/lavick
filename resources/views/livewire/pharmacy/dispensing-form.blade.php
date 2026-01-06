<div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Dispense Medication</h1>
            <p class="text-gray-600 mb-8">{{ $item->drug->name }} - {{ $item->dosage }}</p>

            <!-- Drug Interaction Warnings -->
            @if(count($interactionWarnings) > 0)
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <h3 class="font-semibold text-red-900 mb-2">⚠️ Drug Interaction Alerts</h3>
                    @foreach($interactionWarnings as $warning)
                        <div class="text-sm text-red-800 mb-2">
                            <strong>{{ $warning['drug'] }}</strong> - {{ ucfirst($warning['severity']) }} severity<br>
                            <span class="text-red-700">{{ $warning['description'] }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <form wire:submit="dispense" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Batch</label>
                    <select wire:model="selectedBatchId" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                        <option value="">Choose Batch (FIFO - Oldest First)</option>
                        @foreach($batches as $batch)
                            <option value="{{ $batch->id }}">
                                {{ $batch->batch_number }} - Exp: {{ $batch->expiry_date->format('M d, Y') }} ({{ $batch->quantity_remaining }} units)
                            </option>
                        @endforeach
                    </select>
                    @error('selectedBatchId') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Quantity to Dispense</label>
                    <input 
                        type="number" 
                        wire:model="quantityToDispense" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-2"
                        max="{{ $item->quantity - $item->dispensed_quantity }}"
                    >
                    <p class="text-sm text-gray-600 mt-1">
                        Remaining: {{ $item->quantity - $item->dispensed_quantity }} units
                    </p>
                    @error('quantityToDispense') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Patient Acknowledgment</label>
                    <textarea 
                        wire:model="patientAcknowledgment" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 h-20"
                        placeholder="Patient confirmation note..."
                    ></textarea>
                    @error('patientAcknowledgment') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                        Dispense Medication
                    </button>
                    <a href="/pharmacy/prescriptions" class="bg-gray-300 text-gray-900 px-6 py-2 rounded-lg hover:bg-gray-400">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
