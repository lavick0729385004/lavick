<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-900">{{ $monthName }} {{ $currentYear }}</h2>
        <div class="flex gap-2">
            <button 
                wire:click="previousMonth"
                class="rounded-lg border border-gray-300 px-4 py-2 hover:bg-gray-50"
            >
                ← Previous
            </button>
            <button 
                wire:click="nextMonth"
                class="rounded-lg border border-gray-300 px-4 py-2 hover:bg-gray-50"
            >
                Next →
            </button>
        </div>
    </div>

    <!-- Calendar Grid -->
    <div class="rounded-lg border border-gray-200 bg-white p-6">
        <div class="grid grid-cols-7 gap-2 mb-4">
            @foreach(['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day)
                <div class="text-center font-semibold text-gray-700 py-2">{{ $day }}</div>
            @endforeach
        </div>

        <div class="grid grid-cols-7 gap-2">
            <!-- Empty days for start of month -->
            @for ($i = 0; $i < $firstDayOfMonth; $i++)
                <div class="p-4 bg-gray-50 rounded-lg"></div>
            @endfor

            <!-- Days of month -->
            @for ($day = 1; $day <= $daysInMonth; $day++)
                @php
                    $date = date('Y-m-d', strtotime("{$currentYear}-{$currentMonth}-{$day}"));
                    $dayAppointments = $appointments[$date] ?? [];
                @endphp
                <div class="border border-gray-200 rounded-lg p-2 min-h-24">
                    <div class="font-semibold text-gray-900 mb-1">{{ $day }}</div>
                    <div class="space-y-1">
                        @foreach($dayAppointments as $apt)
                            <a 
                                href="#" 
                                class="block text-xs bg-blue-100 text-blue-800 rounded px-2 py-1 truncate hover:bg-blue-200"
                                title="{{ $apt['patient']['full_name'] }} - {{ $apt['doctor']['user']['name'] }}"
                            >
                                {{ $apt['appointment_time'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endfor
        </div>
    </div>
</div>
