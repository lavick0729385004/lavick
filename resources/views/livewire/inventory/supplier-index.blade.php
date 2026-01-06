<div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Suppliers</h1>
            <a href="/inventory/suppliers/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Add Supplier
            </a>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input 
                    type="text" 
                    placeholder="Search suppliers..." 
                    wire:model.live="search"
                    class="border border-gray-300 rounded-lg px-4 py-2"
                >
                <label class="flex items-center">
                    <input type="checkbox" wire:model.live="showOnlyActive" class="mr-2" checked>
                    <span>Active Only</span>
                </label>
            </div>
        </div>

        <!-- Suppliers Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold">Code</th>
                        <th class="px-6 py-3 text-left font-semibold">Name</th>
                        <th class="px-6 py-3 text-left font-semibold">Contact</th>
                        <th class="px-6 py-3 text-left font-semibold">Location</th>
                        <th class="px-6 py-3 text-left font-semibold">Rating</th>
                        <th class="px-6 py-3 text-left font-semibold">Status</th>
                        <th class="px-6 py-3 text-left font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $supplier)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-3 font-mono text-blue-600 text-sm">{{ $supplier->supplier_code }}</td>
                            <td class="px-6 py-3">{{ $supplier->name }}</td>
                            <td class="px-6 py-3 text-sm">
                                <div>{{ $supplier->contact_person }}</div>
                                <div class="text-gray-600">{{ $supplier->email }}</div>
                            </td>
                            <td class="px-6 py-3 text-sm">{{ $supplier->city }}, {{ $supplier->country }}</td>
                            <td class="px-6 py-3">
                                <span class="text-yellow-500">{{ '★' . number_format($supplier->rating, 1) }}</span>
                            </td>
                            <td class="px-6 py-3">
                                <button wire:click="toggleActive({{ $supplier->id }})" class="text-sm">
                                    <span class="px-3 py-1 rounded-full {{ $supplier->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $supplier->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </button>
                            </td>
                            <td class="px-6 py-3">
                                <div class="flex gap-2">
                                    <a href="/inventory/suppliers/{{ $supplier->id }}/edit" class="text-blue-600 text-sm hover:text-blue-800">Edit</a>
                                    <a href="/inventory/suppliers/{{ $supplier->id }}" class="text-gray-600 text-sm hover:text-gray-800">View</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                No suppliers found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $suppliers->links() }}
        </div>
    </div>
</div>
