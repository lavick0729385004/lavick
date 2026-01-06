<div class="min-h-screen bg-gray-50 p-8">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Lab History - {{ $patient->full_name }}</h1>

        <!-- Filter -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <select wire:model.live="statusFilter" class="border border-gray-300 rounded-lg px-4 py-2">
                <option value="">All Status</option>
                <option value="ordered">Ordered</option>
                <option value="sample_collected">Sample Collected</option>
                <option value="processing">Processing</option>
                <option value="completed">Completed</option>
            </select>
        </div>

        <!-- Orders Timeline -->
        <div class="space-y-6">
            @forelse($orders as $order)
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Order {{ $order->order_number }}
                            </h3>
                            <p class="text-sm text-gray-600">{{ $order->ordered_at->format('M d, Y H:i') }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-sm {{ 
                            $order->status === 'ordered' ? 'bg-red-100 text-red-800' :
                            ($order->status === 'sample_collected' ? 'bg-yellow-100 text-yellow-800' :
                            ($order->status === 'processing' ? 'bg-blue-100 text-blue-800' :
                            'bg-green-100 text-green-800'))
                        }}">
                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                        </span>
                    </div>

                    <div class="space-y-3">
                        @foreach($order->items as $item)
                            <div class="bg-gray-50 p-4 rounded">
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="font-semibold text-gray-900">{{ $item->labTest->name }}</h4>
                                    <span class="text-sm {{ 
                                        $item->status === 'completed' ? 'text-green-600 font-semibold' : 'text-gray-600'
                                    }}">
                                        {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                    </span>
                                </div>

                                @if($item->result)
                                    <div class="grid grid-cols-2 gap-4 text-sm">
                                        <div>
                                            <p class="text-gray-600">Result</p>
                                            <p class="font-mono font-semibold">{{ $item->result }} {{ $item->labTest->unit }}</p>
                                        </div>
                                        <div>
                                            <p class="text-gray-600">Status</p>
                                            <p class="font-medium {{ $item->result_status === 'critical' ? 'text-red-600' : '' }}">
                                                {{ ucfirst($item->result_status) }}
                                            </p>
                                        </div>
                                    </div>

                                    @if($item->result_notes)
                                        <p class="text-sm text-gray-600 mt-2 italic">{{ $item->result_notes }}</p>
                                    @endif

                                    @if($item->resulted_at)
                                        <p class="text-xs text-gray-500 mt-2">
                                            Resulted: {{ $item->resulted_at->format('M d, Y H:i') }}
                                            @if($item->verified_at)
                                                | Verified: {{ $item->verified_at->format('M d, Y H:i') }}
                                            @endif
                                        </p>
                                    @endif
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-lg shadow p-8 text-center text-gray-500">
                    No lab orders found for this patient
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </div>
</div>
