<?php

namespace App\Livewire\Admin\Audit;

use App\Models\LoginLog;
use Livewire\Component;
use Livewire\WithPagination;

class LoginHistory extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = '';
    public string $sortBy = 'logged_in_at';
    public string $sortDirection = 'desc';

    protected $queryString = ['search', 'status', 'sortBy', 'sortDirection'];

    public function sortBy(string $column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
    }

    public function render()
    {
        $query = LoginLog::with('user');

        if ($this->search) {
            $query->where('email_attempted', 'like', "%{$this->search}%");
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        $logs = $query
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(20);

        return view('livewire.admin.audit.login-history', [
            'logs' => $logs,
        ]);
    }
}
