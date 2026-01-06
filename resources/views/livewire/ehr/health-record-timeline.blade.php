<div class="space-y-6">
    <h2 class="text-2xl font-bold text-gray-900">Health Records Timeline</h2>

    @if($healthRecords->count() > 0)
        <div class="space-y-4">
            @foreach($healthRecords as $record)
                <div class="rounded-lg border border-gray-200 bg-white p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $record->created_at->format('d M, Y H:i') }}</p>
                            <p class="text-sm text-gray-600">{{ $record->createdBy->name }}</p>
                        </div>
                        @if($record->visit)
                            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium bg-blue-100 text-blue-800">
                                Visit: {{ $record->visit->visit_number }}
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        @if($record->chief_complaint)
                            <div>
                                <h4 class="font-medium text-gray-900 mb-1">Chief Complaint</h4>
                                <p class="text-gray-600 text-sm">{{ $record->chief_complaint }}</p>
                            </div>
                        @endif

                        @if($record->diagnosis)
                            <div>
                                <h4 class="font-medium text-gray-900 mb-1">Diagnosis</h4>
                                <p class="text-gray-600 text-sm">{{ $record->diagnosis }}</p>
                            </div>
                        @endif
                    </div>

                    @if($record->present_illness)
                        <div class="mt-4">
                            <h4 class="font-medium text-gray-900 mb-1">History of Present Illness</h4>
                            <p class="text-gray-600 text-sm whitespace-pre-wrap">{{ $record->present_illness }}</p>
                        </div>
                    @endif

                    @if($record->physical_examination)
                        <div class="mt-4">
                            <h4 class="font-medium text-gray-900 mb-1">Physical Examination</h4>
                            <p class="text-gray-600 text-sm whitespace-pre-wrap">{{ $record->physical_examination }}</p>
                        </div>
                    @endif

                    @if($record->treatment_plan)
                        <div class="mt-4">
                            <h4 class="font-medium text-gray-900 mb-1">Treatment Plan</h4>
                            <p class="text-gray-600 text-sm whitespace-pre-wrap">{{ $record->treatment_plan }}</p>
                        </div>
                    @endif

                    @if($record->doctor_notes)
                        <div class="mt-4 rounded-lg bg-gray-50 p-3">
                            <h4 class="font-medium text-gray-900 mb-1">Doctor's Notes</h4>
                            <p class="text-gray-600 text-sm whitespace-pre-wrap">{{ $record->doctor_notes }}</p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <div class="rounded-lg border border-gray-200 bg-gray-50 p-8 text-center">
            <p class="text-gray-500">No health records found</p>
        </div>
    @endif
</div>
