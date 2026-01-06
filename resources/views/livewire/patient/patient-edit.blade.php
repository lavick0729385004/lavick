<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-900">Edit Patient: {{ $patient->full_name }}</h2>
        <a href="{{ route('patients.show', $patient->id) }}" class="text-blue-600 hover:text-blue-800">
            Back to Patient
        </a>
    </div>

    <form wire:submit="update" class="rounded-lg border border-gray-200 bg-white p-6 space-y-6">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-gray-700">First Name</label>
                <input 
                    type="text" 
                    wire:model="firstName"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                />
                @error('firstName') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Last Name</label>
                <input 
                    type="text" 
                    wire:model="lastName"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                />
                @error('lastName') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-gray-700">Phone</label>
                <input 
                    type="text" 
                    wire:model="phone"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                />
                @error('phone') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input 
                    type="email" 
                    wire:model="email"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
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
            />
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-gray-700">City</label>
                <input 
                    type="text" 
                    wire:model="city"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">County</label>
                <input 
                    type="text" 
                    wire:model="county"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                />
            </div>
        </div>

        <hr />

        <h3 class="font-semibold text-gray-900">Emergency Contact</h3>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-gray-700">Contact Name</label>
                <input 
                    type="text" 
                    wire:model="emergencyContactName"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                />
                @error('emergencyContactName') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Contact Phone</label>
                <input 
                    type="text" 
                    wire:model="emergencyContactPhone"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
                />
                @error('emergencyContactPhone') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>
        </div>

        <hr />

        <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select 
                wire:model="status"
                class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2"
            >
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                <option value="deceased">Deceased</option>
            </select>
            @error('status') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="flex gap-3 pt-4">
            <a href="{{ route('patients.show', $patient->id) }}" class="rounded-lg border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50">
                Cancel
            </a>
            <button 
                type="submit"
                class="ml-auto rounded-lg bg-blue-600 px-6 py-2 text-white hover:bg-blue-700"
            >
                Save Changes
            </button>
        </div>
    </form>
</div>
