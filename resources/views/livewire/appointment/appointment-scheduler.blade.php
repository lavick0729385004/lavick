<div class="space-y-6">
    <h2 class="text-2xl font-bold text-gray-900">Schedule Appointment</h2>

    <form wire:submit="scheduleAppointment" class="rounded-lg border border-gray-200 bg-white p-6 space-y-6">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-gray-700">Patient *</label>
                <select 
                    wire:model="patientId"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                >
                    <option value="">Select Patient</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}">{{ $patient->full_name }} ({{ $patient->patient_id }})</option>
                    @endforeach
                </select>
                @error('patientId') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Department *</label>
                <select 
                    wire:model="departmentId"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                >
                    <option value="">Select Department</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
                @error('departmentId') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-gray-700">Doctor *</label>
                <select 
                    wire:model="doctorId"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                >
                    <option value="">Select Doctor</option>
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor['id'] }}">{{ $doctor['name'] }} - {{ $doctor['specialization'] }}</option>
                    @endforeach
                </select>
                @error('doctorId') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Appointment Type *</label>
                <select 
                    wire:model="type"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                >
                    <option value="consultation">Consultation</option>
                    <option value="follow_up">Follow-up</option>
                    <option value="emergency">Emergency</option>
                    <option value="procedure">Procedure</option>
                </select>
                @error('type') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div>
                <label class="block text-sm font-medium text-gray-700">Appointment Date *</label>
                <input 
                    type="date" 
                    wire:model="appointmentDate"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                />
                @error('appointmentDate') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Appointment Time *</label>
                <input 
                    type="time" 
                    wire:model="appointmentTime"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                />
                @error('appointmentTime') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Duration (minutes)</label>
                <input 
                    type="number" 
                    wire:model="durationMinutes"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                    min="15"
                    max="480"
                />
                @error('durationMinutes') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Reason for Appointment *</label>
            <textarea 
                wire:model="reason"
                class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                rows="3"
                placeholder="Chief complaint or reason for visit..."
            ></textarea>
            @error('reason') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Additional Notes</label>
            <textarea 
                wire:model="notes"
                class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                rows="3"
                placeholder="Any additional notes..."
            ></textarea>
            @error('notes') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="flex gap-3 pt-4">
            <a href="{{ route('appointments.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50">
                Cancel
            </a>
            <button 
                type="submit"
                class="ml-auto rounded-lg bg-blue-600 px-6 py-2 text-white hover:bg-blue-700"
            >
                Schedule Appointment
            </button>
        </div>
    </form>
</div>
