<?php

namespace App\Livewire\Admin\Attendance;

use App\Models\UserAttendance;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Component;

class ClockInOut extends Component
{
    public ?string $clockInTime = null;
    public ?string $clockOutTime = null;
    public string $status = 'not_started';
    public User $user;

    public function mount()
    {
        $this->user = auth()->user();
        $today = Carbon::today();
        
        $attendance = UserAttendance::where('user_id', $this->user->id)
            ->where('date', $today)
            ->first();

        if ($attendance) {
            $this->clockInTime = $attendance->clock_in?->format('H:i');
            $this->clockOutTime = $attendance->clock_out?->format('H:i');
            $this->status = $attendance->status;
        }
    }

    public function clockIn()
    {
        $today = Carbon::today();
        
        // Check if already clocked in
        $existing = UserAttendance::where('user_id', $this->user->id)
            ->where('date', $today)
            ->first();

        if ($existing && $existing->clock_in) {
            session()->flash('error', 'Already clocked in today');
            return;
        }

        $attendance = UserAttendance::updateOrCreate(
            [
                'user_id' => $this->user->id,
                'date' => $today,
            ],
            [
                'clock_in' => now(),
                'clock_in_location' => $this->getLocation(),
                'status' => 'present',
            ]
        );

        $this->clockInTime = now()->format('H:i');
        $this->status = 'present';
        session()->flash('message', 'Clocked in successfully');
    }

    public function clockOut()
    {
        $today = Carbon::today();
        
        $attendance = UserAttendance::where('user_id', $this->user->id)
            ->where('date', $today)
            ->first();

        if (!$attendance || !$attendance->clock_in) {
            session()->flash('error', 'Please clock in first');
            return;
        }

        $attendance->update([
            'clock_out' => now(),
            'clock_out_location' => $this->getLocation(),
        ]);

        $this->clockOutTime = now()->format('H:i');
        session()->flash('message', 'Clocked out successfully');
    }

    private function getLocation(): array
    {
        // In a real app, use device geolocation
        return [
            'latitude' => null,
            'longitude' => null,
        ];
    }

    public function render()
    {
        return view('livewire.admin.attendance.clock-in-out');
    }
}
