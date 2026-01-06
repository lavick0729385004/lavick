<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use App\Models\UserDocument;
use Livewire\Component;
use Livewire\WithFileUploads;

class UserShow extends Component
{
    use WithFileUploads;

    public User $user;
    public string $activeTab = 'info';
    public array $userRoles = [];

    public function mount(User $user)
    {
        $this->authorize('view', $user);
        $this->user = $user;
        $this->userRoles = $user->roles()->pluck('name')->toArray();
    }

    public function changeTab(string $tab)
    {
        $this->activeTab = $tab;
    }

    public function toggleRole($roleId)
    {
        $role = \Spatie\Permission\Models\Role::find($roleId);
        if ($this->user->hasRole($role->name)) {
            $this->user->removeRole($role->name);
        } else {
            $this->user->assignRole($role->name);
        }

        $this->userRoles = $this->user->roles()->pluck('name')->toArray();
        session()->flash('message', 'Role updated successfully');
    }

    public function suspendUser()
    {
        $this->authorize('update', $this->user);
        
        $this->user->update(['employment_status' => 'suspended']);
        session()->flash('message', 'User suspended successfully');
    }

    public function activateUser()
    {
        $this->authorize('update', $this->user);
        
        $this->user->update(['employment_status' => 'active']);
        session()->flash('message', 'User activated successfully');
    }

    public function render()
    {
        return view('livewire.admin.users.user-show', [
            'roles' => \Spatie\Permission\Models\Role::all(),
            'documents' => $this->user->documents,
            'auditLogs' => $this->user->auditLogs()->latest()->limit(10)->get(),
        ]);
    }
}
