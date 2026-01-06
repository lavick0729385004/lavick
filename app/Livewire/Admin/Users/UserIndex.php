<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UserIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $role = '';
    public string $status = '';
    public string $sortBy = 'created_at';
    public string $sortDirection = 'desc';

    protected $queryString = ['search', 'role', 'status', 'sortBy', 'sortDirection'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingRole()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function sortBy(string $column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
    }

    public function deleteUser(User $user)
    {
        $this->authorize('delete', $user);
        
        $user->delete();
        session()->flash('message', 'User deleted successfully');
        $this->dispatch('user-deleted');
    }

    public function render()
    {
        $query = User::with('roles');

        if ($this->search) {
            $query->search($this->search);
        }

        if ($this->role) {
            $query->whereHas('roles', fn ($q) => $q->where('name', $this->role));
        }

        if ($this->status) {
            $query->where('employment_status', $this->status);
        }

        $users = $query
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(15);

        return view('livewire.admin.users.user-index', [
            'users' => $users,
            'roles' => \Spatie\Permission\Models\Role::all(),
        ]);
    }
}
