<div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Lab Test Catalog</h1>
            <a href="/lab/tests/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Add Test
            </a>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <input 
                    type="text" 
                    placeholder="Search tests..." 
                    wire:model.live="search"
                    class="border border-gray-300 rounded-lg px-4 py-2"
                >
                <select wire:model.live="categoryId" class="border border-gray-300 rounded-lg px-4 py-2">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Tests Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold">Code</th>
                        <th class="px-6 py-3 text-left font-semibold">Test Name</th>
                        <th class="px-6 py-3 text-left font-semibold">Category</th>
                        <th class="px-6 py-3 text-left font-semibold">Normal Range</th>
                        <th class="px-6 py-3 text-left font-semibold">Turnaround</th>
                        <th class="px-6 py-3 text-left font-semibold">Price</th>
                        <th class="px-6 py-3 text-left font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tests as $test)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-3 font-mono text-sm text-blue-600">{{ $test->test_code }}</td>
                            <td class="px-6 py-3 font-semibold">{{ $test->name }}</td>
                            <td class="px-6 py-3">{{ $test->category->name }}</td>
                            <td class="px-6 py-3 text-sm">{{ $test->normal_range }} {{ $test->unit }}</td>
                            <td class="px-6 py-3 text-sm">{{ $test->turnaround_hours }}h</td>
                            <td class="px-6 py-3 font-semibold">${{ number_format($test->price, 2) }}</td>
                            <td class="px-6 py-3">
                                <div class="flex gap-2">
                                    <a href="/lab/tests/{{ $test->id }}/edit" class="text-blue-600 text-sm hover:text-blue-800">Edit</a>
                                    <a href="/lab/tests/{{ $test->id }}" class="text-gray-600 text-sm hover:text-gray-800">View</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                No lab tests found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $tests->links() }}
        </div>
    </div>
</div>
