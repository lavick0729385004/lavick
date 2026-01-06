<div class="max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Submit Leave Request</h2>

    @if(session('message'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit="submitRequest" class="bg-white rounded-lg shadow p-6 space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Leave Type *</label>
            <select wire:model="leaveTypeId" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">Select Leave Type</option>
                @foreach($leaveTypes as $type)
                    <option value="{{ $type->id }}">{{ $type->name }} ({{ $type->days_per_year }} days/year)</option>
                @endforeach
            </select>
            @error('leaveTypeId') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Start Date *</label>
                <input type="date" wire:model="startDate" min="{{ now()->toDateString() }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                @error('startDate') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">End Date *</label>
                <input type="date" wire:model="endDate" min="{{ $startDate ?? now()->toDateString() }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                @error('endDate') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="bg-blue-50 p-3 rounded-lg">
            <p class="text-sm text-gray-700"><strong>Total Days:</strong> {{ $totalDays }} business days</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Reason *</label>
            <textarea wire:model="reason" rows="4" placeholder="Please provide details..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
            @error('reason') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
            Submit Request
        </button>
    </form>
</div>
