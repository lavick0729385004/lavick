<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-900">Vitals for {{ $patient->full_name }}</h2>
    </div>

    <!-- Vitals Recording Form -->
    <div class="rounded-lg border border-gray-200 bg-white p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Record New Vitals</h3>
        <form wire:submit="recordVitals" class="space-y-4">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Systolic (mmHg)</label>
                    <input 
                        type="number" 
                        wire:model="systolic"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                        placeholder="120"
                        min="60"
                        max="250"
                    />
                    @error('systolic') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Diastolic (mmHg)</label>
                    <input 
                        type="number" 
                        wire:model="diastolic"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                        placeholder="80"
                        min="40"
                        max="150"
                    />
                    @error('diastolic') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Pulse Rate (bpm)</label>
                    <input 
                        type="number" 
                        wire:model="pulseRate"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                        placeholder="72"
                        min="30"
                        max="200"
                    />
                    @error('pulseRate') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Temperature (°C)</label>
                    <input 
                        type="number" 
                        wire:model="temperature"
                        step="0.1"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                        placeholder="37.0"
                        min="35"
                        max="42"
                    />
                    @error('temperature') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Respiratory Rate (/min)</label>
                    <input 
                        type="number" 
                        wire:model="respiratoryRate"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                        placeholder="16"
                        min="5"
                        max="50"
                    />
                    @error('respiratoryRate') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">O₂ Saturation (%)</label>
                    <input 
                        type="number" 
                        wire:model="oxygenSaturation"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                        placeholder="98"
                        min="0"
                        max="100"
                    />
                    @error('oxygenSaturation') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Weight (kg)</label>
                    <input 
                        type="number" 
                        wire:model="weight"
                        step="0.1"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                        placeholder="70"
                        min="1"
                        max="500"
                    />
                    @error('weight') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Height (cm)</label>
                    <input 
                        type="number" 
                        wire:model="height"
                        step="0.1"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                        placeholder="180"
                        min="1"
                        max="300"
                    />
                    @error('height') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="flex gap-3 pt-4">
                <button 
                    type="submit"
                    class="rounded-lg bg-blue-600 px-6 py-2 text-white hover:bg-blue-700"
                >
                    Record Vitals
                </button>
                <button 
                    type="button"
                    wire:click="resetForm"
                    class="rounded-lg border border-gray-300 px-6 py-2 text-gray-700 hover:bg-gray-50"
                >
                    Clear
                </button>
            </div>
        </form>
    </div>

    <!-- Recent Vitals -->
    @if (count($recentVitals) > 0)
        <div class="rounded-lg border border-gray-200 bg-white p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Vitals</h3>
            <div class="space-y-3">
                @foreach ($recentVitals as $vital)
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3 last:border-0">
                        <div class="text-sm">
                            <p class="font-medium text-gray-900">{{ $vital->recorded_at->format('d M, Y H:i') }}</p>
                            <p class="text-gray-600">
                                BP: {{ $vital->blood_pressure_systolic }}/{{ $vital->blood_pressure_diastolic }} 
                                | HR: {{ $vital->pulse_rate }} bpm 
                                | Temp: {{ $vital->temperature }}°C
                                @if($vital->bmi)
                                    | BMI: {{ $vital->bmi }}
                                @endif
                            </p>
                        </div>
                        <span class="text-xs text-gray-500">{{ $vital->recorded_by?->name ?? 'Unknown' }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
