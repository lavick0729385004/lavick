<div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">
                {{ $drug ? 'Edit Drug' : 'Add New Drug' }}
            </h1>

            <form wire:submit="save" class="space-y-6">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Drug Name</label>
                        <input type="text" wire:model="name" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                        @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Generic Name</label>
                        <input type="text" wire:model="genericName" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                        @error('genericName') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                        <select wire:model="categoryId" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('categoryId') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Drug Type</label>
                        <select wire:model="drugType" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                            @foreach($drugTypes as $type)
                                <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Strength</label>
                        <input type="text" wire:model="strength" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                        @error('strength') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Unit</label>
                        <select wire:model="unit" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                            @foreach($units as $u)
                                <option value="{{ $u }}">{{ $u }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Reorder Level</label>
                        <input type="number" wire:model="reorderLevel" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Manufacturer</label>
                    <input type="text" wire:model="manufacturer" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <label class="flex items-center">
                        <input type="checkbox" wire:model="requiresPrescription" class="mr-2">
                        <span class="text-sm font-medium">Requires Prescription</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" wire:model="controlledSubstance" class="mr-2">
                        <span class="text-sm font-medium">Controlled Substance</span>
                    </label>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Storage Instructions</label>
                    <textarea wire:model="storageInstructions" class="w-full border border-gray-300 rounded-lg px-4 py-2 h-20"></textarea>
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                        {{ $drug ? 'Update' : 'Create' }} Drug
                    </button>
                    <a href="/pharmacy/drugs" class="bg-gray-300 text-gray-900 px-6 py-2 rounded-lg hover:bg-gray-400">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
