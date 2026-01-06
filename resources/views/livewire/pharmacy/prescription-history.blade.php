<div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Prescription History</h1>

        <div class="space-y-4">
            @forelse($prescriptions as $prescription)
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Rx: {{ $prescription->prescription_number }}
                            </h3>
                            <p class="text-sm text-gray-600">{{ $prescription->created_at->format('M d, Y') }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-sm {{ 
                            $prescription->status === 'pending' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'
                        }}">
                            {{ ucfirst(str_replace('_', ' ', $prescription->status)) }}
                        </span>
                    </div>

                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-1"><strong>Diagnosis:</strong> {{ $prescription->diagnosis }}</p>
                        <p class="text-sm text-gray-600"><strong>Doctor:</strong> {{ $prescription->doctor->name }}</p>
                    </div>

                    <div class="space-y-2 mb-4">
                        @foreach($prescription->items as $item)
                            <div class="bg-gray-50 p-3 rounded">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-medium">{{ $item->drug->name }}</p>
                                        <p class="text-sm text-gray-600">{{ $item->dosage }} {{ $item->frequency }} for {{ $item->duration_days }} days</p>
                                    </div>
                                    <span class="text-sm {{ $item->is_dispensed ? 'text-green-600 font-semibold' : 'text-orange-600' }}">
                                        {{ $item->is_dispensed ? 'Dispensed' : 'Pending' }}
                                    </span>
                                </div>

                                @if($item->dispensingLogs->count() > 0)
                                    <div class="mt-2 text-xs text-gray-600 bg-white p-2 rounded">
                                        Dispensed: {{ $item->dispensingLogs->count() }} time(s)
                                        @foreach($item->dispensingLogs as $log)
                                            <div>• {{ $log->quantity_dispensed }} units on {{ $log->created_at->format('M d, Y') }}</div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-lg shadow p-8 text-center text-gray-500">
                    No prescriptions found
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $prescriptions->links() }}
        </div>
    </div>
</div>
