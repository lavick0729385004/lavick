<div>
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Audit Logs</h1>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow p-4 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                    <input type="text" wire:model.live="search" placeholder="Search..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Event</label>
                    <select wire:model.live="event" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">All Events</option>
                        <option value="created">Created</option>
                        <option value="updated">Updated</option>
                        <option value="deleted">Deleted</option>
                        <option value="restored">Restored</option>
                        <option value="login">Login</option>
                        <option value="logout">Logout</option>
                        <option value="exported">Exported</option>
                        <option value="printed">Printed</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">User</label>
                    <input type="text" wire:model.live="userId" placeholder="User ID..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex items-end">
                    <button wire:click="$refresh" class="w-full px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                        Refresh
                    </button>
                </div>
            </div>
        </div>

        <!-- Logs Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left">
                            <button wire:click="sortBy('created_at')" class="font-semibold text-gray-700 hover:text-gray-900">
                                Date/Time
                                @if($sortBy === 'created_at')
                                    <i class="ml-1 text-xs">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</i>
                                @endif
                            </button>
                        </th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-700">User</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Event</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-700">Model</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-700">IP Address</th>
                        <th class="px-6 py-3 text-right font-semibold text-gray-700">Details</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $log->created_at->format('M d, Y H:i:s') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $log->user?->name ?? 'System' }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-2 py-1 rounded text-xs font-medium {{ 
                                    $log->event === 'created' ? 'bg-green-100 text-green-800' :
                                    ($log->event === 'updated' ? 'bg-blue-100 text-blue-800' :
                                    ($log->event === 'deleted' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800'))
                                }}">
                                    {{ ucfirst($log->event) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ class_basename($log->auditable_type) }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $log->ip_address }}</td>
                            <td class="px-6 py-4 text-right">
                                <button class="text-blue-600 hover:text-blue-900 text-sm" onclick="alert('Old:\n' + JSON.stringify({{ json_encode($log->old_values) }}, null, 2) + '\n\nNew:\n' + JSON.stringify({{ json_encode($log->new_values) }}, null, 2))">
                                    View
                                </button>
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
</div>
