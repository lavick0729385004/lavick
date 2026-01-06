<div class="max-w-6xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Leave Approval Queue</h2>

    @if(session('message'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('message') }}
        </div>
    @endif

    <div class="mb-4 flex gap-2">
        <button wire:click="$set('status', 'pending')" class="px-4 py-2 {{ $status === 'pending' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-lg">
            Pending
        </button>
        <button wire:click="$set('status', 'approved')" class="px-4 py-2 {{ $status === 'approved' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-lg">
            Approved
        </button>
        <button wire:click="$set('status', 'rejected')" class="px-4 py-2 {{ $status === 'rejected' ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700' }} rounded-lg">
            Rejected
        </button>
    </div>

    <div class="space-y-4">
        @foreach($leaveRequests as $request)
            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h3 class="font-bold">{{ $request->user->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $request->leaveType->name }} • {{ $request->leave_number }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-sm font-medium {{ 
                        $request->status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                        ($request->status === 'approved' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800')
                    }}">
                        {{ ucfirst($request->status) }}
                    </span>
                </div>

                <div class="grid grid-cols-3 gap-3 mb-3 text-sm">
                    <div>
                        <p class="text-gray-600">From</p>
                        <p class="font-medium">{{ $request->start_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">To</p>
                        <p class="font-medium">{{ $request->end_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Days</p>
                        <p class="font-medium">{{ $request->total_days }}</p>
                    </div>
                </div>

                <p class="text-sm text-gray-700 mb-3">{{ $request->reason }}</p>

                @if($request->status === 'pending')
                    <div class="flex gap-2">
                        <button wire:click="approve({{ $request->id }})" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            Approve
                        </button>
                        <button wire:click="reject({{ $request->id }}, 'Rejected')" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                            Reject
                        </button>
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    @if($leaveRequests->isEmpty())
        <div class="text-center py-12 text-gray-500">
            No leave requests found
        </div>
    @endif
</div>
