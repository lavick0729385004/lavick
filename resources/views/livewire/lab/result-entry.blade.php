<div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Enter Lab Result</h1>
            <p class="text-gray-600 mb-8">Test: {{ $test->name }}</p>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <p class="text-sm text-blue-800">
                    <strong>Normal Range:</strong> {{ $test->normal_range }} {{ $test->unit }}
                </p>
            </div>

            <form wire:submit="submitResult" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Result Value</label>
                    <div class="flex gap-2">
                        <input 
                            type="text" 
                            wire:model="result" 
                            class="flex-1 border border-gray-300 rounded-lg px-4 py-2"
                            placeholder="Enter result..."
                        >
                        <input 
                            type="text" 
                            value="{{ $test->unit }}" 
                            disabled
                            class="border border-gray-300 rounded-lg px-4 py-2 bg-gray-100 text-gray-600 w-24"
                        >
                    </div>
                    @error('result') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Result Status</label>
                    <select wire:model="resultStatus" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                        <option value="normal">Normal</option>
                        <option value="abnormal">Abnormal</option>
                        <option value="critical">Critical</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea 
                        wire:model="resultNotes" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 h-20"
                        placeholder="Additional notes..."
                    ></textarea>
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                        Submit for Verification
                    </button>
                    @if(auth()->user()?->can('verify-lab-results'))
                        <button 
                            type="button"
                            wire:click="verifyResult" 
                            class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700"
                        >
                            Submit & Verify
                        </button>
                    @endif
                    <a href="/lab/results" class="bg-gray-300 text-gray-900 px-6 py-2 rounded-lg hover:bg-gray-400">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
