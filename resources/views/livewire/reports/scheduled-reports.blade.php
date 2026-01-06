<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Scheduled Reports</h1>
    </div>

    @if(session('message'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">{{ session('message') }}</div>
    @endif

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium">Report</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Frequency</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Recipients</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Status</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Last Sent</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Next Send</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($scheduledReports as $schedule)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $schedule['saved_report']['report_definition']['name'] }}</td>
                        <td class="px-6 py-4 text-sm capitalize">{{ $schedule['frequency'] }}</td>
                        <td class="px-6 py-4 text-sm">{{ count($schedule['recipients'] ?? []) }} recipients</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-sm {{ $schedule['is_active'] ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $schedule['is_active'] ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">{{ $schedule['last_sent_at'] ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm">{{ $schedule['next_send_at'] ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            <button wire:click="toggleStatus({{ $schedule['id'] }})"
                                class="text-blue-600 hover:text-blue-900">
                                {{ $schedule['is_active'] ? 'Disable' : 'Enable' }}
                            </button>
                            <button wire:click="deleteSchedule({{ $schedule['id'] }})"
                                class="text-red-600 hover:text-red-900">
                                Delete
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if(empty($scheduledReports))
        <div class="text-center py-12 text-gray-500">
            <p>No scheduled reports yet</p>
        </div>
    @endif
</div>
