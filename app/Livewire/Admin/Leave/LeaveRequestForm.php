<?php

namespace App\Livewire\Admin\Leave;

use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Livewire\Component;
use Carbon\Carbon;

class LeaveRequestForm extends Component
{
    public $leaveTypeId = '';
    public $startDate = '';
    public $endDate = '';
    public string $reason = '';
    public int $totalDays = 0;

    protected $rules = [
        'leaveTypeId' => 'required|exists:leave_types,id',
        'startDate' => 'required|date|after_or_equal:today',
        'endDate' => 'required|date|after_or_equal:startDate',
        'reason' => 'required|string|min:10',
    ];

    public function updated($property)
    {
        if (in_array($property, ['startDate', 'endDate'])) {
            $this->calculateDays();
        }
    }

    public function calculateDays()
    {
        if ($this->startDate && $this->endDate) {
            $start = Carbon::parse($this->startDate);
            $end = Carbon::parse($this->endDate);
            
            // Count business days (Monday-Friday)
            $days = 0;
            for ($date = $start; $date <= $end; $date->addDay()) {
                if ($date->isWeekday()) {
                    $days++;
                }
            }
            
            $this->totalDays = $days;
        }
    }

    public function submitRequest()
    {
        $this->validate();

        $leaveRequest = LeaveRequest::create([
            'user_id' => auth()->id(),
            'leave_type_id' => $this->leaveTypeId,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'total_days' => $this->totalDays,
            'reason' => $this->reason,
            'status' => 'pending',
        ]);

        session()->flash('message', 'Leave request submitted successfully. Reference: ' . $leaveRequest->leave_number);
        
        $this->reset();
    }

    public function render()
    {
        return view('livewire.admin.leave.leave-request-form', [
            'leaveTypes' => LeaveType::active()->get(),
        ]);
    }
}
