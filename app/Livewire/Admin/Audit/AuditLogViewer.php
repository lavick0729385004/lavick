<?php

namespace App\Livewire\Admin\Audit;

use App\Models\AuditLog;
use Livewire\Component;
use Livewire\WithPagination;

class AuditLogViewer extends Component
{
    use WithPagination;

    public string $search = '';
    public string $event = '';
    public string $userId = '';
    public string $sortBy = 'created_at';
    public string $sortDirection = 'desc';

    protected $queryString = ['search', 'event', 'userId', 'sortBy', 'sortDirection'];

    public function updatingSearch()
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

    public function render()
    {
        $query = AuditLog::with('user');

        if ($this->search) {
            $query->search($this->search);
        }

        if ($this->event) {
            $query->byEvent($this->event);
        }

        if ($this->userId) {
            $query->byUser($this->userId);
        }

        $logs = $query
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(20);

        return view('livewire.admin.audit.audit-log-viewer', [
            'logs' => $logs,
            'events' => AuditLog::distinct('event')->pluck('event'),
        ]);
    }
}
