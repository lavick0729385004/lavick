<div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Lab Orders Queue</h1>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input 
                    type="text" 
                    placeholder="Search orders..." 
                    wire:model.live="search"
                    class="border border-gray-300 rounded-lg px-4 py-2"
                >
                <select wire:model.live="statusFilter" class="border border-gray-300 rounded-lg px-4 py-2">
                    <option value="">All Status</option>
                    <option value="ordered">Ordered</option>
                    <option value="sample_collected">Sample Collected</option>
                    <option value="processing">Processing</option>
                    <option value="completed">Completed</option>
                </select>
                <select wire:model.live="priorityFilter" class="border border-gray-300 rounded-lg px-4 py-2">
                    <option value="">All Priority</option>
                    <option value="routine">Routine</option>
                    <option value="urgent">Urgent</option>
                    <option value="stat">STAT</option>
                </select>
            </div>
        </div>

        <!-- Orders List -->
        <div class="space-y-4">
            @forelse($orders as $order)
                <div class="bg-white rounded-lg shadow p-6 border-l-4 {{ 
                    $order->priority === 'stat' ? 'border-red-600' : 
                    ($order->priority === 'urgent' ? 'border-orange-500' : 'border-blue-500')
                }}">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                {{ $order->patient->full_name }}
                            </h3>
                            <p class="text-sm text-gray-600">Order: {{ $order->order_number }}</p>
                        </div>
                        <div class="flex gap-2">
                            <span class="px-3 py-1 rounded-full text-sm {{ 
                                $order->priority === 'stat' ? 'bg-red-100 text-red-800' :
                                ($order->priority === 'urgent' ? 'bg-orange-100 text-orange-800' :
                                'bg-blue-100 text-blue-800')
                            }}">
                                {{ ucfirst($order->priority) }}
                            </span>
                            <span class="px-3 py-1 rounded-full text-sm {{ 
                                $order->status === 'ordered' ? 'bg-red-100 text-red-800' :
                                ($order->status === 'sample_collected' ? 'bg-yellow-100 text-yellow-800' :
                                ($order->status === 'processing' ? 'bg-blue-100 text-blue-800' :
                                'bg-green-100 text-green-800'))
                            }}">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4 mb-4 text-sm">
                        <div>
                            <p class="text-gray-600">Doctor</p>
                            <p class="font-medium">{{ $order->doctor->name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Ordered</p>
                            <p class="font-medium">{{ $order->ordered_at->format('M d, Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Tests</p>
                            <p class="font-medium">{{ $order->items->count() }} items</p>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded p-3 mb-4">
                        <p class="text-sm font-medium text-gray-700 mb-2">Tests:</p>
                        <div class="grid grid-cols-2 gap-2 text-sm">
                            @foreach($order->items as $item)
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full {{ 
                                        $item->status === 'completed' ? 'bg-green-500' : 'bg-gray-400'
                                    }}"></span>
                                    {{ $item->labTest->name }}
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex gap-2">
                        @if($order->status === 'ordered')
                            <a href="/lab/orders/{{ $order->id }}/sample-collection" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                                Collect Sample
                            </a>
                        @elseif($order->status === 'sample_collected')
                            <a href="/lab/orders/{{ $order->id }}/processing" class="bg-green-600 text-white px-4 py-2 rounded text-sm hover:bg-green-700">
                                Start Processing
                            </a>
                        @endif
                        <a href="/lab/orders/{{ $order->id }}" class="bg-gray-200 text-gray-900 px-4 py-2 rounded text-sm hover:bg-gray-300">
                            View
                        </a>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-lg shadow p-8 text-center text-gray-500">
                    No lab orders found
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </div>
</div>
