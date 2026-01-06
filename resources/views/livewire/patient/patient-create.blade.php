<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-900">Register New Patient</h2>
    </div>

    <!-- Progress Steps -->
    <div class="flex items-center gap-4">
        @for ($i = 1; $i <= 4; $i++)
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full @if($step >= $i) bg-blue-600 text-white @else bg-gray-200 text-gray-600 @endif">
                    {{ $i }}
                </div>
                <span class="text-sm font-medium @if($step >= $i) text-blue-600 @else text-gray-600 @endif">
                    @switch($i)
                        @case(1)
                            Personal Info
                            @break
                        @case(2)
                            Contact Info
                            @break
                        @case(3)
                            Medical History
                            @break
                        @case(4)
                            Review
                            @break
                    @endswitch
                </span>
            </div>
            @if ($i < 4)
                <div class="h-1 w-8 @if($step > $i) bg-blue-600 @else bg-gray-200 @endif"></div>
            @endif
        @endfor
    </div>

    <form wire:submit="create" class="space-y-6 rounded-lg border border-gray-200 bg-white p-6">
        <!-- Step 1: Personal Info -->
        @if ($step === 1)
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-900">Personal Information</h3>
                
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">First Name *</label>
                        <input 
                            type="text" 
                            wire:model="firstName"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                            placeholder="John"
                        />
                        @error('firstName') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Last Name *</label>
                        <input 
                            type="text" 
                            wire:model="lastName"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                            placeholder="Doe"
                        />
                        @error('lastName') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Date of Birth *</label>
                        <input 
                            type="date" 
                            wire:model="dateOfBirth"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                        />
                        @error('dateOfBirth') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Gender *</label>
                        <select 
                            wire:model="gender"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                        >
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                        @error('gender') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Blood Group</label>
                        <input 
                            type="text" 
                            wire:model="bloodGroup"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                            placeholder="O+"
                        />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">National ID *</label>
                        <input 
                            type="text" 
                            wire:model="nationalId"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                            placeholder="00000000"
                        />
                        @error('nationalId') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        @endif

        <!-- Step 2: Contact Info -->
        @if ($step === 2)
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-900">Contact Information</h3>
                
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Phone *</label>
                        <input 
                            type="text" 
                            wire:model="phone"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                            placeholder="+254712345678"
                        />
                        @error('phone') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input 
                            type="email" 
                            wire:model="email"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                            placeholder="john@example.com"
                        />
                        @error('email') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Address</label>
                    <input 
                        type="text" 
                        wire:model="address"
                        class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                        placeholder="Street address"
                    />
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">City</label>
                        <input 
                            type="text" 
                            wire:model="city"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                            placeholder="Nairobi"
                        />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">County</label>
                        <input 
                            type="text" 
                            wire:model="county"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                            placeholder="Nairobi"
                        />
                    </div>
                </div>

                <hr class="my-4" />
                <h4 class="font-semibold text-gray-900">Emergency Contact</h4>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Contact Name *</label>
                        <input 
                            type="text" 
                            wire:model="emergencyContactName"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                            placeholder="Jane Doe"
                        />
                        @error('emergencyContactName') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Contact Phone *</label>
                        <input 
                            type="text" 
                            wire:model="emergencyContactPhone"
                            class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                            placeholder="+254712345678"
                        />
                        @error('emergencyContactPhone') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        @endif

        <!-- Step 3: Medical History -->
        @if ($step === 3)
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-900">Medical History</h3>
                
                <div class="space-y-4 rounded-lg border border-gray-200 bg-gray-50 p-4">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Condition Type</label>
                            <select 
                                wire:model="newConditionType"
                                class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                            >
                                <option value="">Select Type</option>
                                <option value="allergy">Allergy</option>
                                <option value="chronic">Chronic Condition</option>
                                <option value="surgery">Previous Surgery</option>
                                <option value="family">Family History</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Condition Name</label>
                            <input 
                                type="text" 
                                wire:model="newConditionName"
                                class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                                placeholder="e.g., Diabetes"
                            />
                        </div>
                        <div class="flex items-end gap-2">
                            <div class="flex-1">
                                <label class="block text-sm font-medium text-gray-700">Severity</label>
                                <select 
                                    wire:model="newConditionSeverity"
                                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                                >
                                    <option value="">Select</option>
                                    <option value="mild">Mild</option>
                                    <option value="moderate">Moderate</option>
                                    <option value="severe">Severe</option>
                                </select>
                            </div>
                            <button 
                                type="button"
                                wire:click="addMedicalHistory"
                                class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                            >
                                Add
                            </button>
                        </div>
                    </div>
                </div>

                @if (count($medicalHistories) > 0)
                    <div class="space-y-2">
                        <h4 class="font-semibold text-gray-900">Added Conditions:</h4>
                        @foreach ($medicalHistories as $index => $history)
                            <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white p-3">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $history['name'] }}</p>
                                    <p class="text-sm text-gray-500">{{ ucfirst($history['type']) }} - {{ ucfirst($history['severity'] ?? 'N/A') }}</p>
                                </div>
                                <button 
                                    type="button"
                                    wire:click="removeMedicalHistory({{ $index }})"
                                    class="text-red-600 hover:text-red-800"
                                >
                                    Remove
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        <!-- Step 4: Review -->
        @if ($step === 4)
            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-900">Review & Confirm</h3>
                
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                        <h4 class="font-semibold text-gray-900 mb-3">Personal Information</h4>
                        <dl class="space-y-2 text-sm">
                            <div><dt class="text-gray-600">Name:</dt><dd class="font-medium">{{ $firstName }} {{ $lastName }}</dd></div>
                            <div><dt class="text-gray-600">Date of Birth:</dt><dd class="font-medium">{{ \Carbon\Carbon::parse($dateOfBirth)->format('d M, Y') }}</dd></div>
                            <div><dt class="text-gray-600">Gender:</dt><dd class="font-medium capitalize">{{ $gender }}</dd></div>
                            <div><dt class="text-gray-600">Blood Group:</dt><dd class="font-medium">{{ $bloodGroup ?: 'Not specified' }}</dd></div>
                            <div><dt class="text-gray-600">National ID:</dt><dd class="font-medium">{{ $nationalId }}</dd></div>
                        </dl>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                        <h4 class="font-semibold text-gray-900 mb-3">Contact Information</h4>
                        <dl class="space-y-2 text-sm">
                            <div><dt class="text-gray-600">Phone:</dt><dd class="font-medium">{{ $phone }}</dd></div>
                            <div><dt class="text-gray-600">Email:</dt><dd class="font-medium">{{ $email ?: 'Not provided' }}</dd></div>
                            <div><dt class="text-gray-600">Address:</dt><dd class="font-medium">{{ $address ?: 'Not provided' }}</dd></div>
                            <div><dt class="text-gray-600">City/County:</dt><dd class="font-medium">{{ $city }}, {{ $county }}</dd></div>
                        </dl>
                    </div>
                </div>

                @if (count($medicalHistories) > 0)
                    <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                        <h4 class="font-semibold text-gray-900 mb-3">Medical History</h4>
                        <ul class="space-y-2 text-sm">
                            @foreach ($medicalHistories as $history)
                                <li class="flex justify-between">
                                    <span class="text-gray-900">{{ $history['name'] }}</span>
                                    <span class="text-gray-500">{{ ucfirst($history['type']) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        <!-- Buttons -->
        <div class="flex gap-3 pt-4">
            @if ($step > 1)
                <button 
                    type="button"
                    wire:click="previousStep"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50"
                >
                    Previous
                </button>
            @endif
            
            @if ($step < 4)
                <button 
                    type="button"
                    wire:click="nextStep"
                    class="ml-auto rounded-lg bg-blue-600 px-6 py-2 text-white hover:bg-blue-700"
                >
                    Next
                </button>
            @else
                <button 
                    type="submit"
                    class="ml-auto rounded-lg bg-green-600 px-6 py-2 text-white hover:bg-green-700"
                >
                    Create Patient
                </button>
            @endif
        </div>
    </form>
</div>
