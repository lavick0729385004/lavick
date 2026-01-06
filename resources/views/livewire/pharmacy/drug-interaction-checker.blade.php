<div class="max-w-4xl mx-auto bg-white rounded-lg shadow p-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Drug Interaction Checker</h2>

    <div class="space-y-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Select Medications</label>
            <div class="bg-gray-50 p-4 rounded-lg">
                <select 
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 mb-4"
                    @change="$wire.addDrug($event.target.value)"
                >
                    <option value="">Add a medication...</option>
                    @foreach($drugs as $drug)
                        @if(!in_array($drug->id, $selectedDrugIds))
                            <option value="{{ $drug->id }}">{{ $drug->name }}</option>
                        @endif
                    @endforeach
                </select>

                <div class="space-y-2">
                    @foreach($selectedDrugs as $drug)
                        <div class="flex justify-between items-center bg-white p-3 rounded border border-blue-200">
                            <span class="font-medium">{{ $drug->name }}</span>
                            <button 
                                type="button"
                                wire:click="removeDrug({{ $drug->id }})"
                                class="text-red-600 hover:text-red-800 font-semibold"
                            >
                                ×
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        @if(count($interactions) > 0)
            <div class="border-t pt-6">
                <h3 class="font-semibold text-gray-900 mb-4">⚠️ Interactions Found ({{ count($interactions) }})</h3>
                <div class="space-y-3">
                    @foreach($interactions as $interaction)
                        <div class="p-4 rounded-lg {{ 
                            $interaction['severity'] === 'contraindicated' ? 'bg-red-50 border-l-4 border-red-600' :
                            ($interaction['severity'] === 'severe' ? 'bg-orange-50 border-l-4 border-orange-600' :
                            ($interaction['severity'] === 'moderate' ? 'bg-yellow-50 border-l-4 border-yellow-600' :
                            'bg-blue-50 border-l-4 border-blue-600'))
                        }}">
                            <div class="flex gap-4">
                                <div class="flex-1">
                                    <p class="font-semibold text-gray-900">
                                        {{ $interaction['drug1_name'] }} ↔ {{ $interaction['drug2_name'] }}
                                    </p>
                                    <p class="text-sm text-gray-700 mt-1">{{ $interaction['description'] }}</p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-sm font-semibold h-fit {{ 
                                    $interaction['severity'] === 'contraindicated' ? 'bg-red-200 text-red-900' :
                                    ($interaction['severity'] === 'severe' ? 'bg-orange-200 text-orange-900' :
                                    ($interaction['severity'] === 'moderate' ? 'bg-yellow-200 text-yellow-900' :
                                    'bg-blue-200 text-blue-900'))
                                }}">
                                    {{ ucfirst($interaction['severity']) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @elseif(count($selectedDrugs) > 1)
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-center">
                <p class="text-green-800 font-semibold">✓ No interactions found</p>
            </div>
        @endif
    </div>
</div>
