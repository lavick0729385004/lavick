<?php

namespace App\Livewire\Admin\Leave;

use App\Models\LeaveRequest;
use Livewire\Component;

class LeaveApprovalQueue extends Component
{
    public string $status = 'pending';
    public $leaveRequests;

    public function mount()
    {
        $this->loadRequests();
    }

    public function loadRequests()
    {
        $this->leaveRequests = LeaveRequest::where('status', $this->status)
            ->with('user', 'leaveType')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function approve(LeaveRequest $request)
    {
        $this->authorize('approve', $request);
        
        $request->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        session()->flash('message', 'Leave request approved');
        $this->loadRequests();
    }

    public function reject(LeaveRequest $request, string $reason = '')
    {
        $this->authorize('approve', $request);
        
        $request->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        session()->flash('message', 'Leave request rejected');
        $this->loadRequests();
    }

    public function render()
    {
        return view('livewire.admin.leave.leave-approval-queue');
    }
}
