<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-start justify-between">
        <div class="flex gap-4">
            @if ($patient->profile_photo)
                <img src="{{ asset('storage/' . $patient->profile_photo) }}" alt="{{ $patient->full_name }}" class="h-20 w-20 rounded-lg object-cover" />
            @else
                <div class="flex h-20 w-20 items-center justify-center rounded-lg bg-gray-200">
                    <span class="text-2xl font-semibold text-gray-600">{{ substr($patient->first_name, 0, 1) }}</span>
                </div>
            @endif
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $patient->full_name }}</h1>
                <p class="text-gray-600">{{ $patient->patient_id }}</p>
                <p class="text-sm text-gray-500 mt-1">{{ $patient->date_of_birth->format('d M, Y') }} • Age: {{ $patient->age }} • {{ ucfirst($patient->gender) }}</p>
            </div>
        </div>
        <a href="{{ route('patients.edit', $patient->id) }}" class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
            Edit Patient
        </a>
    </div>

    <!-- Tabs -->
    <div class="border-b border-gray-200">
        <nav class="flex gap-8">
            @foreach (['overview', 'vitals', 'medical_history', 'visits', 'appointments', 'billing'] as $tab)
                <button 
                    wire:click="switchTab('{{ $tab }}')"
                    class="px-1 py-4 border-b-2 font-medium text-sm
                        @if($activeTab === $tab) 
                            border-blue-600 text-blue-600 
                        @else 
                            border-transparent text-gray-600 hover:text-gray-900 
                        @endif
                    "
                >
                    {{ ucfirst(str_replace('_', ' ', $tab)) }}
                </button>
            @endforeach
        </nav>
    </div>

    <!-- Tab Content -->
    <div>
        <!-- Overview Tab -->
        @if ($activeTab === 'overview')
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <div class="rounded-lg border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Personal Information</h3>
                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-600">Phone</dt>
                            <dd class="text-gray-900">{{ $patient->phone }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-600">Email</dt>
                            <dd class="text-gray-900">{{ $patient->email ?: 'Not provided' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-600">Blood Group</dt>
                            <dd class="text-gray-900">{{ $patient->blood_group ?: 'Not specified' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-600">National ID</dt>
                            <dd class="text-gray-900">{{ $patient->national_id }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-lg border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Emergency Contact</h3>
                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-600">Name</dt>
                            <dd class="text-gray-900">{{ $patient->emergency_contact_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-600">Phone</dt>
                            <dd class="text-gray-900">{{ $patient->emergency_contact_phone }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-600">Address</dt>
                            <dd class="text-gray-900">{{ $patient->address ?: 'Not provided' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-600">City/County</dt>
                            <dd class="text-gray-900">{{ $patient->city ?: 'N/A' }}, {{ $patient->county ?: 'N/A' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        @endif

        <!-- Vitals Tab -->
        @if ($activeTab === 'vitals')
            <livewire:patient.vitals-recorder :patient="$patient" />
        @endif

        <!-- Medical History Tab -->
        @if ($activeTab === 'medical_history')
            <div class="space-y-4">
                @forelse($patient->medicalHistories as $history)
                    <div class="rounded-lg border border-gray-200 p-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $history->condition_name }}</p>
                                <p class="text-sm text-gray-600">{{ ucfirst($history->condition_type) }}</p>
                                @if($history->severity)
                                    <span class="mt-2 inline-block rounded-full px-2 py-1 text-xs font-medium
                                        @if($history->severity === 'severe') bg-red-100 text-red-800
                                        @elseif($history->severity === 'moderate') bg-yellow-100 text-yellow-800
                                        @else bg-green-100 text-green-800
                                        @endif
                                    ">{{ ucfirst($history->severity) }}</span>
                                @endif
                            </div>
                            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium
                                @if($history->is_active) bg-green-100 text-green-800 @else bg-gray-100 text-gray-800 @endif
                            ">
                                {{ $history->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        @if($history->notes)
                            <p class="mt-2 text-sm text-gray-600">{{ $history->notes }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-center text-gray-500">No medical history recorded</p>
                @endforelse
            </div>
        @endif

        <!-- Visits Tab -->
        @if ($activeTab === 'visits')
            <div class="space-y-4">
                @forelse($patient->visits as $visit)
                    <div class="rounded-lg border border-gray-200 p-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $visit->visit_number }}</p>
                                <p class="text-sm text-gray-600">{{ ucfirst(str_replace('_', ' ', $visit->visit_type)) }} Visit</p>
                                <p class="text-sm text-gray-500 mt-1">{{ $visit->admission_date->format('d M, Y H:i') }}</p>
                            </div>
                            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium
                                @if($visit->status === 'active') bg-blue-100 text-blue-800
                                @elseif($visit->status === 'discharged') bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800
                                @endif
                            ">
                                {{ ucfirst($visit->status) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500">No visits recorded</p>
                @endforelse
            </div>
        @endif

        <!-- Appointments Tab -->
        @if ($activeTab === 'appointments')
            <div class="space-y-4">
                @forelse($patient->appointments as $apt)
                    <div class="rounded-lg border border-gray-200 p-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $apt->appointment_number }}</p>
                                <p class="text-sm text-gray-600">{{ $apt->doctor->user->name }} - {{ $apt->department->name }}</p>
                                <p class="text-sm text-gray-500 mt-1">{{ $apt->appointment_date->format('d M, Y') }} at {{ $apt->appointment_time }}</p>
                            </div>
                            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium
                                @if($apt->status === 'scheduled') bg-blue-100 text-blue-800
                                @elseif($apt->status === 'completed') bg-green-100 text-green-800
                                @elseif($apt->status === 'cancelled') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800
                                @endif
                            ">
                                {{ ucfirst(str_replace('_', ' ', $apt->status)) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500">No appointments scheduled</p>
                @endforelse
            </div>
        @endif

        <!-- Billing Tab -->
        @if ($activeTab === 'billing')
            <p class="text-center text-gray-500">Billing information coming soon</p>
        @endif
    </div>
</div>
