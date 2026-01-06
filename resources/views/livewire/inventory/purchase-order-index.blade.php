<div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Purchase Orders</h1>
            <a href="/inventory/purchase-orders/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Create PO
            </a>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <input 
                    type="text" 
                    placeholder="Search..." 
                    wire:model.live="search"
                    class="border border-gray-300 rounded-lg px-4 py-2"
                >
                <select wire:model.live="statusFilter" class="border border-gray-300 rounded-lg px-4 py-2">
                    <option value="">All Status</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Purchase Orders Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold">PO Number</th>
                        <th class="px-6 py-3 text-left font-semibold">Supplier</th>
                        <th class="px-6 py-3 text-left font-semibold">Items</th>
                        <th class="px-6 py-3 text-left font-semibold">Total</th>
                        <th class="px-6 py-3 text-left font-semibold">Status</th>
                        <th class="px-6 py-3 text-left font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-3 font-mono text-blue-600">{{ $order->po_number }}</td>
                            <td class="px-6 py-3">{{ $order->supplier->name }}</td>
                            <td class="px-6 py-3">{{ $order->items->count() }}</td>
                            <td class="px-6 py-3 font-semibold">${{ number_format($order->total, 2) }}</td>
                            <td class="px-6 py-3">
                                <span class="px-3 py-1 rounded-full text-sm {{ 
                                    $order->status === 'draft' ? 'bg-gray-100 text-gray-800' :
                                    ($order->status === 'sent' ? 'bg-blue-100 text-blue-800' :
                                    ($order->status === 'partial' ? 'bg-yellow-100 text-yellow-800' :
                                    ($order->status === 'received' ? 'bg-green-100 text-green-800' :
                                    'bg-red-100 text-red-800')))
                                }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-3">
                                <div class="flex gap-2">
                                    @if($order->status === 'draft')
                                        <button wire:click="approvePO({{ $order->id }})" class="text-green-600 text-sm hover:text-green-800">Approve</button>
                                    @endif
                                    @if(in_array($order->status, ['sent', 'partial']))
                                        <a href="/inventory/purchase-orders/{{ $order->id }}/receive" class="text-blue-600 text-sm hover:text-blue-800">Receive</a>
                                    @endif
                                    <a href="/inventory/purchase-orders/{{ $order->id }}" class="text-gray-600 text-sm hover:text-gray-800">View</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                No purchase orders found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </div>
</div>
