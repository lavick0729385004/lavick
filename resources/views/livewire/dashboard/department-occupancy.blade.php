<div class="rounded-lg border border-gray-200 bg-white p-6">
    <h2 class="text-xl font-bold text-gray-900 mb-4">Ward Occupancy</h2>

    <div class="space-y-4">
        @forelse($wards as $ward)
            <div class="border-b border-gray-100 pb-4 last:border-0">
                <div class="flex items-start justify-between mb-2">
                    <div>
                        <p class="font-medium text-gray-900">{{ $ward['name'] }}</p>
                        <p class="text-sm text-gray-600">{{ $ward['department'] }}</p>
                    </div>
                    <span class="text-sm font-semibold
                        @if($ward['occupancy_percentage'] >= 80) text-red-600
                        @elseif($ward['occupancy_percentage'] >= 60) text-yellow-600
                        @else text-green-600
                        @endif
                    ">
                        {{ $ward['occupancy_percentage'] }}%
                    </span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div 
                        class="h-2 rounded-full
                            @if($ward['occupancy_percentage'] >= 80) bg-red-500
                            @elseif($ward['occupancy_percentage'] >= 60) bg-yellow-500
                            @else bg-green-500
                            @endif
                        "
                        style="width: {{ $ward['occupancy_percentage'] }}%"
                    ></div>
                </div>
                <p class="text-xs text-gray-600 mt-2">
                    {{ $ward['occupied_beds'] }}/{{ $ward['total_beds'] }} beds occupied
                </p>
            </div>
        @empty
            <p class="text-center text-gray-500 py-4">No wards found</p>
        @endforelse
    </div>
</div>
