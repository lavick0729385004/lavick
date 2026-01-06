<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">{{ $user->name }}</h1>
        <div class="space-x-2">
            @can('update', $user)
                <a href="{{ route('admin.users.edit', $user) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Edit User
                </a>
            @endcan
            @if($user->employment_status === 'active')
                @can('update', $user)
                    <button wire:click="suspendUser" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        Suspend
                    </button>
                @endcan
            @else
                @can('update', $user)
                    <button wire:click="activateUser" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        Activate
                    </button>
                @endcan
            @endif
        </div>
    </div>

    @if(session('message'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('message') }}
        </div>
    @endif

    <!-- Tabs -->
    <div class="bg-white rounded-lg shadow">
        <div class="border-b">
            <div class="flex">
                <button wire:click="changeTab('info')" class="px-6 py-3 font-medium {{ $activeTab === 'info' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-600' }}">
                    Information
                </button>
                <button wire:click="changeTab('roles')" class="px-6 py-3 font-medium {{ $activeTab === 'roles' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-600' }}">
                    Roles & Permissions
                </button>
                <button wire:click="changeTab('documents')" class="px-6 py-3 font-medium {{ $activeTab === 'documents' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-600' }}">
                    Documents
                </button>
                <button wire:click="changeTab('activity')" class="px-6 py-3 font-medium {{ $activeTab === 'activity' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-600' }}">
                    Activity
                </button>
            </div>
        </div>

        <div class="p-6">
            @if($activeTab === 'info')
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Basic Information</h3>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm text-gray-600">Email</dt>
                                <dd class="text-gray-900">{{ $user->email }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-gray-600">Phone</dt>
                                <dd class="text-gray-900">{{ $user->phone }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-gray-600">Employee ID</dt>
                                <dd class="text-gray-900">{{ $user->employee_id }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-gray-600">Designation</dt>
                                <dd class="text-gray-900">{{ $user->designation }}</dd>
                            </div>
                        </dl>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Employment</h3>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm text-gray-600">Status</dt>
                                <dd>
                                    <span class="px-3 py-1 rounded-full text-sm font-medium {{ $user->employment_status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ ucfirst($user->employment_status) }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm text-gray-600">Hire Date</dt>
                                <dd class="text-gray-900">{{ $user->hire_date?->format('M d, Y') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-gray-600">Last Login</dt>
                                <dd class="text-gray-900">{{ $user->last_login_at?->diffForHumans() ?? 'Never' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            @elseif($activeTab === 'roles')
                <h3 class="text-lg font-semibold mb-4">Assigned Roles</h3>
                <div class="space-y-2">
                    @foreach($roles as $role)
                        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                            <input type="checkbox" wire:change="toggleRole({{ $role->id }})" 
                                {{ in_array($role->name, $userRoles) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-blue-600">
                            <div class="ml-3">
                                <span class="font-medium">{{ $role->name }}</span>
                                <p class="text-sm text-gray-600">{{ $role->permissions_count ?? 0 }} permissions</p>
                            </div>
                        </label>
                    @endforeach
                </div>
            @elseif($activeTab === 'documents')
                <h3 class="text-lg font-semibold mb-4">Documents</h3>
                <div class="grid grid-cols-3 gap-4">
                    @foreach($documents as $doc)
                        <div class="border rounded-lg p-4">
                            <p class="font-medium">{{ $doc->document_type }}</p>
                            <p class="text-sm text-gray-600">{{ $doc->document_name }}</p>
                            @if($doc->expiry_date)
                                <p class="text-xs text-gray-600 mt-2">Expires: {{ $doc->expiry_date->format('M d, Y') }}</p>
                            @endif
                            @if($doc->is_verified)
                                <span class="inline-block mt-2 px-2 py-1 bg-green-100 text-green-800 text-xs rounded">Verified</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @elseif($activeTab === 'activity')
                <h3 class="text-lg font-semibold mb-4">Recent Activity</h3>
                <div class="space-y-3">
                    @foreach($auditLogs as $log)
                        <div class="border rounded-lg p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-medium">{{ ucfirst($log->event) }}</p>
                                    <p class="text-sm text-gray-600">{{ $log->auditable_type }}</p>
                                </div>
                                <span class="text-xs text-gray-500">{{ $log->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
