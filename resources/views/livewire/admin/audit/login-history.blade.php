<div class="max-w-6xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Login History</h2>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Search Email</label>
                <input type="text" wire:model.live="search" placeholder="Search..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select wire:model.live="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">All</option>
                    <option value="success">Success</option>
                    <option value="failed">Failed</option>
                    <option value="blocked">Blocked</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Logs Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left">
                        <button wire:click="sortBy('logged_in_at')" class="font-semibold text-gray-700 hover:text-gray-900">
                            Date/Time
                            @if($sortBy === 'logged_in_at')
                                <i class="ml-1 text-xs">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</i>
                            @endif
                        </button>
                    </th>
                    <th class="px-6 py-3 text-left font-semibold text-gray-700">Email</th>
                    <th class="px-6 py-3 text-left font-semibold text-gray-700">IP Address</th>
                    <th class="px-6 py-3 text-left font-semibold text-gray-700">Status</th>
                    <th class="px-6 py-3 text-left font-semibold text-gray-700">Duration</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $log->logged_in_at->format('M d, Y H:i:s') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $log->email_attempted }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $log->ip_address }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-2 py-1 rounded text-xs font-medium {{ 
                                $log->status === 'success' ? 'bg-green-100 text-green-800' :
                                ($log->status === 'failed' ? 'bg-red-100 text-red-800' : 'bg-orange-100 text-orange-800')
                            }}">
                                {{ ucfirst($log->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            @if($log->session_duration_minutes)
                                {{ $log->session_duration_minutes }} min
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $logs->links() }}
    </div>
</div>
