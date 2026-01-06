<div class="space-y-6">
    <!-- Search and Filters -->
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div class="flex gap-2">
            <x-input
                wire:model.live="search"
                type="text"
                placeholder="Search patients..."
                class="w-full md:w-64"
            />
        </div>
        <div class="flex gap-2">
            <select wire:model.live="status" class="rounded-lg border border-gray-300 px-3 py-2">
                <option value="">All Statuses</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                <option value="deceased">Deceased</option>
            </select>
            <select wire:model.live="gender" class="rounded-lg border border-gray-300 px-3 py-2">
                <option value="">All Genders</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </select>
            <a href="{{ route('patients.create') }}" class="inline-block rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                + New Patient
            </a>
        </div>
    </div>

    <!-- Patients Table -->
    <div class="rounded-lg border border-gray-200 overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900 cursor-pointer" wire:click="setSortField('patient_id')">
                        Patient ID
                    </th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900 cursor-pointer" wire:click="setSortField('first_name')">
                        Name
                    </th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">
                        Phone
                    </th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">
                        Gender
                    </th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">
                        Blood Group
                    </th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">
                        Status
                    </th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($patients as $patient)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $patient->patient_id }}</td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $patient->full_name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $patient->phone }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600 capitalize">{{ $patient->gender }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $patient->blood_group }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium
                                @if($patient->status === 'active') bg-green-100 text-green-800
                                @elseif($patient->status === 'inactive') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif
                            ">
                                {{ ucfirst($patient->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <div class="flex gap-2">
                                <a href="{{ route('patients.show', $patient->id) }}" class="text-blue-600 hover:text-blue-800">
                                    View
                                </a>
                                <a href="{{ route('patients.edit', $patient->id) }}" class="text-indigo-600 hover:text-indigo-800">
                                    Edit
                                </a>
                                <button 
                                    wire:click="deletePatient({{ $patient->id }})"
                                    wire:confirm="Are you sure?"
                                    class="text-red-600 hover:text-red-800"
                                >
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500">
                            No patients found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-center">
        {{ $patients->links() }}
    </div>
</div>
