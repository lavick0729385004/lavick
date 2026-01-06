<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Saved Reports</h1>
        <button wire:click="$toggle('showForm')" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            New Saved Report
        </button>
    </div>

    @if(session('message'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">{{ session('message') }}</div>
    @endif

    <div class="space-y-4">
        @foreach($savedReports as $report)
            <div class="bg-white rounded-lg shadow p-6 flex justify-between items-center">
                <div class="flex-1">
                    <h3 class="text-lg font-bold">{{ $report['name'] }}</h3>
                    <p class="text-gray-600 text-sm">{{ $report['report_definition']['name'] }}</p>
                    <p class="text-xs text-gray-500 mt-2">
                        Last generated: {{ $report['last_generated_at'] ?? 'Never' }}
                    </p>
                </div>
                
                <div class="flex gap-2">
                    <button wire:click="toggleFavorite({{ $report['id'] }})"
                        class="px-3 py-2 {{ $report['is_favorite'] ? 'text-yellow-500' : 'text-gray-400' }} hover:text-yellow-500">
                        ★
                    </button>
                    <button class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        View
                    </button>
                    <button wire:click="deleteSavedReport({{ $report['id'] }})"
                        class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        Delete
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    @if(empty($savedReports))
        <div class="text-center py-12 text-gray-500">
            <p>No saved reports yet. Create one from Report Center.</p>
        </div>
    @endif
</div>
