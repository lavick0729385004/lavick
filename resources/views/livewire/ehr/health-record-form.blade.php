<div class="space-y-6">
    <h2 class="text-2xl font-bold text-gray-900">Create Health Record</h2>

    <form wire:submit="createHealthRecord" class="rounded-lg border border-gray-200 bg-white p-6 space-y-6">
        @if($patient)
            <div class="mb-4">
                <p class="text-sm text-gray-600">Patient: <span class="font-semibold text-gray-900">{{ $patient->full_name }}</span></p>
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium text-gray-700">Chief Complaint *</label>
            <textarea 
                wire:model="chiefComplaint"
                class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                rows="3"
                placeholder="Patient's main complaint..."
            ></textarea>
            @error('chiefComplaint') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">History of Present Illness</label>
            <textarea 
                wire:model="presentIllness"
                class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                rows="4"
                placeholder="Detailed description of symptoms, duration, severity..."
            ></textarea>
            @error('presentIllness') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Physical Examination</label>
            <textarea 
                wire:model="physicalExamination"
                class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                rows="4"
                placeholder="Findings from physical examination..."
            ></textarea>
            @error('physicalExamination') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Diagnosis</label>
            <textarea 
                wire:model="diagnosis"
                class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                rows="3"
                placeholder="Clinical diagnosis..."
            ></textarea>
            @error('diagnosis') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Treatment Plan</label>
            <textarea 
                wire:model="treatmentPlan"
                class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                rows="4"
                placeholder="Medications, procedures, referrals, follow-up..."
            ></textarea>
            @error('treatmentPlan') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Doctor's Notes</label>
            <textarea 
                wire:model="doctorNotes"
                class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                rows="3"
                placeholder="Additional notes and observations..."
            ></textarea>
            @error('doctorNotes') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="flex gap-3 pt-4">
            <button 
                type="button"
                wire:click="resetForm"
                class="rounded-lg border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50"
            >
                Clear
            </button>
            <button 
                type="submit"
                class="ml-auto rounded-lg bg-blue-600 px-6 py-2 text-white hover:bg-blue-700"
            >
                Create Health Record
            </button>
        </div>
    </form>
</div>
