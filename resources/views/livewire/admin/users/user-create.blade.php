<div>
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Create New User</h1>

        @if($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <h4 class="font-bold mb-2">Please fix the following errors:</h4>
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Step Indicator -->
        <div class="mb-8 flex justify-between">
            <div class="flex-1">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-{{ $step >= 1 ? 'blue' : 'gray' }}-600 text-white rounded-full flex items-center justify-center font-bold">1</div>
                    <div class="ml-3">
                        <h3 class="font-semibold">Personal Information</h3>
                    </div>
                </div>
            </div>
            <div class="flex-1">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-{{ $step >= 2 ? 'blue' : 'gray' }}-600 text-white rounded-full flex items-center justify-center font-bold">2</div>
                    <div class="ml-3">
                        <h3 class="font-semibold">Password & Roles</h3>
                    </div>
                </div>
            </div>
        </div>

        <form class="bg-white rounded-lg shadow p-6">
            @if($step === 1)
                <!-- Step 1: Personal Information -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Name *</label>
                        <input type="text" wire:model="name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                            <input type="email" wire:model="email" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Phone *</label>
                            <input type="text" wire:model="phone" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            @error('phone') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Designation *</label>
                            <input type="text" wire:model="designation" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            @error('designation') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Department *</label>
                            <select wire:model="departmentId" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">Select Department</option>
                                {{-- Load departments from database --}}
                            </select>
                            @error('departmentId') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="button" wire:click="nextStep" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Next
                        </button>
                    </div>
                </div>
            @else
                <!-- Step 2: Password & Roles -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password *</label>
                        <input type="password" wire:model="password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        @error('password') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        <p class="text-xs text-gray-600 mt-2">Minimum 12 characters, must include uppercase, lowercase, number and special character</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password *</label>
                        <input type="password" wire:model="passwordConfirmation" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        @error('passwordConfirmation') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">Assign Roles *</label>
                        <div class="space-y-2">
                            @foreach($roles as $role)
                                <label class="flex items-center">
                                    <input type="checkbox" wire:model="selectedRoles" value="{{ $role->id }}" class="rounded border-gray-300 text-blue-600">
                                    <span class="ml-2 text-gray-700">{{ $role->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('selectedRoles') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-between pt-4">
                        <button type="button" wire:click="previousStep" class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                            Previous
                        </button>
                        <button type="button" wire:click="createUser" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            Create User
                        </button>
                    </div>
                </div>
            @endif
        </form>
    </div>
</div>
