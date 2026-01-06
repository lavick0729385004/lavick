<div class="grid grid-cols-1 gap-4 md:grid-cols-4">
    <!-- Total Patients -->
    <div class="rounded-lg border border-gray-200 bg-white p-6">
        <div class="text-gray-600 text-sm font-medium mb-1">Total Patients</div>
        <div class="text-3xl font-bold text-gray-900">{{ $totalPatients }}</div>
        <div class="mt-2 text-xs text-gray-500">
            <span class="text-green-600 font-medium">{{ $activePatients }}</span> active
        </div>
    </div>

    <!-- New This Month -->
    <div class="rounded-lg border border-gray-200 bg-white p-6">
        <div class="text-gray-600 text-sm font-medium mb-1">New This Month</div>
        <div class="text-3xl font-bold text-gray-900">{{ $newThisMonth }}</div>
        <div class="mt-2 text-xs text-gray-500">
            registered patients
        </div>
    </div>

    <!-- Male Patients -->
    <div class="rounded-lg border border-gray-200 bg-white p-6">
        <div class="text-gray-600 text-sm font-medium mb-1">Male</div>
        <div class="text-3xl font-bold text-gray-900">{{ $byGender['male'] ?? 0 }}</div>
        <div class="mt-2 text-xs text-gray-500">
            {{ $totalPatients > 0 ? round(($byGender['male'] ?? 0) / $totalPatients * 100, 1) : 0 }}%
        </div>
    </div>

    <!-- Female Patients -->
    <div class="rounded-lg border border-gray-200 bg-white p-6">
        <div class="text-gray-600 text-sm font-medium mb-1">Female</div>
        <div class="text-3xl font-bold text-gray-900">{{ $byGender['female'] ?? 0 }}</div>
        <div class="mt-2 text-xs text-gray-500">
            {{ $totalPatients > 0 ? round(($byGender['female'] ?? 0) / $totalPatients * 100, 1) : 0 }}%
        </div>
    </div>
</div>
