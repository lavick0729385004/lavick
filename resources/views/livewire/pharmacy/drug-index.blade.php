<div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Drug Catalog</h1>
                <p class="text-gray-600 mt-1">Manage hospital drug inventory</p>
            </div>
            <a href="/pharmacy/drugs/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Add Drug
            </a>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <input 
                    type="text" 
                    placeholder="Search drugs..." 
                    wire:model.live="search"
                    class="border border-gray-300 rounded-lg px-4 py-2"
                >
                <select wire:model.live="categoryId" class="border border-gray-300 rounded-lg px-4 py-2">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                <label class="flex items-center">
                    <input type="checkbox" wire:model.live="showOnlyActive" class="mr-2">
                    <span>Active Only</span>
                </label>
            </div>
        </div>

        <!-- Drugs Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-900">Code</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-900">Name</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-900">Category</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-900">Strength</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-900">Type</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-900">Status</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-900">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($drugs as $drug)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-3 font-mono text-sm text-blue-600">{{ $drug->drug_code }}</td>
                            <td class="px-6 py-3">{{ $drug->name }}</td>
                            <td class="px-6 py-3">{{ $drug->category->name }}</td>
                            <td class="px-6 py-3">{{ $drug->strength }} {{ $drug->unit }}</td>
                            <td class="px-6 py-3 text-sm">{{ ucfirst($drug->drug_type) }}</td>
                            <td class="px-6 py-3">
                                <button wire:click="toggleActive({{ $drug->id }})" class="text-sm">
                                    <span class="px-3 py-1 rounded-full {{ $drug->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $drug->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </button>
                            </td>
                            <td class="px-6 py-3">
                                <div class="flex gap-2">
                                    <a href="/pharmacy/drugs/{{ $drug->id }}/edit" class="text-blue-600 hover:text-blue-800">Edit</a>
                                    <a href="/pharmacy/drugs/{{ $drug->id }}" class="text-gray-600 hover:text-gray-800">View</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                No drugs found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $drugs->links() }}
        </div>
    </div>
</div>
