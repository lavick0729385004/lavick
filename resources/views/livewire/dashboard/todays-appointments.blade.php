<div class="rounded-lg border border-gray-200 bg-white p-6">
    <h2 class="text-xl font-bold text-gray-900 mb-4">Today's Appointments</h2>

    @if($appointments->count() > 0)
        <div class="space-y-3">
            @foreach($appointments as $appointment)
                <div class="flex items-center justify-between border-b border-gray-100 pb-3 last:border-0">
                    <div>
                        <p class="font-medium text-gray-900">{{ $appointment->patient->full_name }}</p>
                        <p class="text-sm text-gray-600">
                            {{ $appointment->appointment_time }} • {{ $appointment->doctor->user->name }} • {{ $appointment->department->name }}
                        </p>
                    </div>
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium
                        @if($appointment->status === 'scheduled') bg-blue-100 text-blue-800
                        @elseif($appointment->status === 'confirmed') bg-green-100 text-green-800
                        @elseif($appointment->status === 'in_progress') bg-purple-100 text-purple-800
                        @else bg-gray-100 text-gray-800
                        @endif
                    ">
                        {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                    </span>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-center text-gray-500 py-4">No appointments scheduled for today</p>
    @endif

    <a href="{{ route('appointments.index') }}" class="mt-4 block text-center text-blue-600 hover:text-blue-800 text-sm font-medium">
        View All Appointments →
    </a>
</div>
