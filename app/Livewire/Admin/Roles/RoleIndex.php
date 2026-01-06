<?php

namespace App\Livewire\Admin\Roles;

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleIndex extends Component
{
    public string $search = '';
    public string $sortBy = 'created_at';
    public string $sortDirection = 'desc';

    protected $queryString = ['search', 'sortBy', 'sortDirection'];

    public function sortBy(string $column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
    }

    public function deleteRole(Role $role)
    {
        // Cannot delete system roles
        if (in_array($role->name, ['Super Admin', 'Admin'])) {
            session()->flash('error', 'Cannot delete system roles');
            return;
        }

        $role->delete();
        session()->flash('message', 'Role deleted successfully');
    }

    public function render()
    {
        $query = Role::with('permissions');

        if ($this->search) {
            $query->where('name', 'like', "%{$this->search}%");
        }

        $roles = $query
            ->orderBy($this->sortBy, $this->sortDirection)
            ->get();

        return view('livewire.admin.roles.role-index', [
            'roles' => $roles,
        ]);
    }
}
