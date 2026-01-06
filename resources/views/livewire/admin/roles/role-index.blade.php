<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Roles Management</h1>
        @can('create', Spatie\Permission\Models\Role::class)
            <a href="{{ route('admin.roles.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Create New Role
            </a>
        @endcan
    </div>

    <!-- Search -->
    <div class="mb-6">
        <input type="text" wire:model.live="search" placeholder="Search roles..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
    </div>

    @if(session('message'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('message') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            {{ session('error') }}
        </div>
    @endif

    <!-- Roles Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($roles as $role)
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-lg font-bold">{{ $role->name }}</h3>
                    <div class="space-x-2">
                        @can('update', $role)
                            <a href="{{ route('admin.roles.edit', $role) }}" class="text-blue-600 hover:text-blue-900 text-sm">Edit</a>
                        @endcan
                        @if(!in_array($role->name, ['Super Admin', 'Admin']))
                            @can('delete', $role)
                                <button wire:click="deleteRole({{ $role->id }})" onclick="confirm('Are you sure?') || event.stopImmediatePropagation()" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                            @endcan
                        @endif
                    </div>
                </div>

                <div class="text-sm text-gray-600 mb-4">
                    <p class="mb-2"><strong>Permissions:</strong> {{ $role->permissions_count ?? $role->permissions()->count() }}</p>
                </div>

                <!-- Permissions Preview -->
                <div class="border-t pt-3">
                    <p class="text-xs font-semibold text-gray-700 mb-2">Key Permissions:</p>
                    <div class="space-y-1">
                        @foreach($role->permissions()->limit(5)->get() as $perm)
                            <span class="inline-block px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded mr-1 mb-1">
                                {{ $perm->name }}
                            </span>
                        @endforeach
                        @if(($role->permissions()->count()) > 5)
                            <span class="text-xs text-gray-600">+{{ $role->permissions()->count() - 5 }} more</span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if($roles->isEmpty())
        <div class="text-center py-12">
            <p class="text-gray-500">No roles found</p>
        </div>
    @endif
</div>
