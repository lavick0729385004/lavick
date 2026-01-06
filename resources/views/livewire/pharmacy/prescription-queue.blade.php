<div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Prescription Queue</h1>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <input 
                    type="text" 
                    placeholder="Search patient..." 
                    wire:model.live="search"
                    class="border border-gray-300 rounded-lg px-4 py-2"
                >
                <select wire:model.live="status" class="border border-gray-300 rounded-lg px-4 py-2">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="dispensed">Dispensed</option>
                    <option value="partially_dispensed">Partially Dispensed</option>
                </select>
            </div>
        </div>

        <!-- Prescriptions List -->
        <div class="space-y-4">
            @forelse($prescriptions as $prescription)
                <div class="bg-white rounded-lg shadow p-6 border-l-4 {{ $prescription->status === 'pending' ? 'border-red-500' : 'border-green-500' }}">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                {{ $prescription->patient->full_name }}
                            </h3>
                            <p class="text-sm text-gray-600">Rx: {{ $prescription->prescription_number }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-sm {{ 
                            $prescription->status === 'pending' ? 'bg-red-100 text-red-800' : 
                            ($prescription->status === 'dispensed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800')
                        }}">
                            {{ ucfirst(str_replace('_', ' ', $prescription->status)) }}
                        </span>
                    </div>

                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-2"><strong>Diagnosis:</strong> {{ $prescription->diagnosis }}</p>
                        <p class="text-sm text-gray-600"><strong>Doctor:</strong> {{ $prescription->doctor->name }}</p>
                    </div>

                    <div class="space-y-2 mb-4">
                        @foreach($prescription->items as $item)
                            <div class="bg-gray-50 p-3 rounded flex justify-between items-center">
                                <div>
                                    <p class="font-medium">{{ $item->drug->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $item->dosage }} {{ $item->frequency }}</p>
                                </div>
                                <span class="text-sm {{ $item->is_dispensed ? 'text-green-600 font-semibold' : 'text-orange-600' }}">
                                    {{ $item->is_dispensed ? 'Dispensed' : 'Pending' }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    @if($prescription->status !== 'dispensed')
                        <div class="flex gap-2">
                            <a href="/pharmacy/prescriptions/{{ $prescription->id }}/dispense" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm">
                                Start Dispensing
                            </a>
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-lg shadow p-8 text-center text-gray-500">
                    No prescriptions to dispense
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $prescriptions->links() }}
        </div>
    </div>
</div>
