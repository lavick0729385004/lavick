<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-900">Appointments</h2>
        <a href="{{ route('appointments.create') }}" class="inline-block rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
            + Schedule Appointment
        </a>
    </div>

    <!-- Filters -->
    <div class="flex flex-col gap-4 md:flex-row md:items-center">
        <input 
            type="text"
            wire:model.live="search"
            placeholder="Search by patient name..."
            class="flex-1 rounded-lg border border-gray-300 px-3 py-2"
        />
        <select wire:model.live="status" class="rounded-lg border border-gray-300 px-3 py-2">
            <option value="">All Statuses</option>
            <option value="scheduled">Scheduled</option>
            <option value="confirmed">Confirmed</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
        </select>
        <select wire:model.live="type" class="rounded-lg border border-gray-300 px-3 py-2">
            <option value="">All Types</option>
            <option value="consultation">Consultation</option>
            <option value="follow_up">Follow-up</option>
            <option value="emergency">Emergency</option>
            <option value="procedure">Procedure</option>
        </select>
    </div>

    <!-- Appointments List -->
    <div class="rounded-lg border border-gray-200 overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Appointment #</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Patient</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Doctor</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Date & Time</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Type</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($appointments as $appointment)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900 font-medium">{{ $appointment->appointment_number }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $appointment->patient->full_name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $appointment->doctor->user->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $appointment->appointment_date->format('d M, Y') }} at {{ $appointment->appointment_time }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600 capitalize">{{ str_replace('_', ' ', $appointment->type) }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium
                                @if($appointment->status === 'scheduled') bg-blue-100 text-blue-800
                                @elseif($appointment->status === 'confirmed') bg-green-100 text-green-800
                                @elseif($appointment->status === 'completed') bg-gray-100 text-gray-800
                                @elseif($appointment->status === 'cancelled') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800
                                @endif
                            ">
                                {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <div class="flex gap-2">
                                <a href="#" class="text-blue-600 hover:text-blue-800">View</a>
                                @if($appointment->status === 'scheduled')
                                    <button 
                                        wire:click="confirmAppointment({{ $appointment->id }})"
                                        class="text-green-600 hover:text-green-800"
                                    >
                                        Confirm
                                    </button>
                                @endif
                                @if(in_array($appointment->status, ['scheduled', 'confirmed']))
                                    <button 
                                        wire:click="cancelAppointment({{ $appointment->id }})"
                                        wire:confirm="Are you sure?"
                                        class="text-red-600 hover:text-red-800"
                                    >
                                        Cancel
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500">
                            No appointments found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-center">
        {{ $appointments->links() }}
    </div>
</div>
