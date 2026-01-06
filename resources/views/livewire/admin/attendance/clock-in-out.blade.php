<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold mb-6">Time Tracking</h2>

        @if(session('message'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('message') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-2 gap-6 mb-6">
            <!-- Clock In -->
            <div class="bg-blue-50 rounded-lg p-4">
                <p class="text-gray-600 text-sm mb-2">Clock In</p>
                <p class="text-3xl font-bold text-blue-600">{{ $clockInTime ?? '--:--' }}</p>
                <button wire:click="clockIn" @disabled($clockInTime)
                    class="mt-4 w-full px-4 py-2 {{ $clockInTime ? 'bg-gray-300 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700' }} text-white rounded-lg font-medium">
                    Clock In
                </button>
            </div>

            <!-- Clock Out -->
            <div class="bg-red-50 rounded-lg p-4">
                <p class="text-gray-600 text-sm mb-2">Clock Out</p>
                <p class="text-3xl font-bold text-red-600">{{ $clockOutTime ?? '--:--' }}</p>
                <button wire:click="clockOut" @disabled(!$clockInTime || $clockOutTime)
                    class="mt-4 w-full px-4 py-2 {{ (!$clockInTime || $clockOutTime) ? 'bg-gray-300 cursor-not-allowed' : 'bg-red-600 hover:bg-red-700' }} text-white rounded-lg font-medium">
                    Clock Out
                </button>
            </div>
        </div>

        <!-- Status -->
        <div class="border-t pt-4">
            <p class="text-sm text-gray-600 mb-2">Status</p>
            <span class="inline-block px-3 py-1 rounded-full text-sm font-medium {{ 
                $status === 'present' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'
            }}">
                {{ ucfirst(str_replace('_', ' ', $status)) }}
            </span>
        </div>
    </div>
</div>
