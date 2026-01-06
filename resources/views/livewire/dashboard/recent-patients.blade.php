<div class="rounded-lg border border-gray-200 bg-white p-6">
    <h2 class="text-xl font-bold text-gray-900 mb-4">Recently Registered Patients</h2>

    @if($patients->count() > 0)
        <div class="space-y-3">
            @foreach($patients as $patient)
                <a 
                    href="{{ route('patients.show', $patient->id) }}"
                    class="block border-b border-gray-100 pb-3 last:border-0 hover:bg-gray-50 -mx-6 px-6 py-2"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-medium text-gray-900">{{ $patient->full_name }}</p>
                            <p class="text-sm text-gray-600">{{ $patient->patient_id }}</p>
                            <p class="text-xs text-gray-500">{{ $patient->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium
                            @if($patient->status === 'active') bg-green-100 text-green-800
                            @elseif($patient->status === 'inactive') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800
                            @endif
                        ">
                            {{ ucfirst($patient->status) }}
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <p class="text-center text-gray-500 py-4">No patients registered yet</p>
    @endif

    <a href="{{ route('patients.index') }}" class="mt-4 block text-center text-blue-600 hover:text-blue-800 text-sm font-medium">
        View All Patients →
    </a>
</div>
