<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;

class User extends \Illuminate\Foundation\Auth\User
{
    use HasFactory, SoftDeletes, HasRoles;

    protected $fillable = [
        'name', 'email', 'password', 'employee_id', 'phone', 'avatar', 'department_id',
        'designation', 'date_of_birth', 'gender', 'address', 'city', 'national_id',
        'hire_date', 'employment_status', 'last_login_at', 'login_count',
        'force_password_change', 'two_factor_enabled', 'two_factor_secret',
    ];

    protected $hidden = ['password', 'remember_token', 'two_factor_secret'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'date_of_birth' => 'date',
        'hire_date' => 'date',
        'two_factor_enabled' => 'boolean',
        'force_password_change' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function (self $user) {
            if (!$user->employee_id) {
                $lastUser = self::latest('id')->first();
                $nextNumber = ($lastUser?->id ?? 0) + 1;
                $user->employee_id = 'EMP-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    // Relations
    public function profile()
    {
        return $this->hasOne(UserProfile::class);
    }

    public function documents()
    {
        return $this->hasMany(UserDocument::class);
    }

    public function shifts()
    {
        return $this->hasMany(UserShift::class);
    }

    public function attendance()
    {
        return $this->hasMany(UserAttendance::class);
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function roleHistory()
    {
        return $this->hasMany(UserRoleHistory::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    public function loginLogs()
    {
        return $this->hasMany(LoginLog::class);
    }

    public function dataAccessLogs()
    {
        return $this->hasMany(DataAccessLog::class);
    }

    public function notifications()
    {
        return $this->hasMany(SystemNotification::class);
    }

    // Accessors
    public function getAvatarUrlAttribute()
    {
        return $this->avatar ? asset('storage/' . $this->avatar) : asset('images/default-avatar.png');
    }

    public function getFullNameAttribute()
    {
        return $this->name;
    }

    public function getEmploymentDurationAttribute()
    {
        return $this->hire_date ? now()->diffInMonths($this->hire_date) : 0;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('employment_status', 'active');
    }

    public function scopeByDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    public function scopeByRole($query, $roleName)
    {
        return $query->role($roleName);
    }

    public function scopeOnLeave($query)
    {
        return $query->where('employment_status', 'on_leave');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%")
            ->orWhere('employee_id', 'like', "%{$search}%")
            ->orWhere('phone', 'like', "%{$search}%");
    }

    // Methods
    public function isAdmin()
    {
        return $this->hasRole('Super Admin');
    }

    public function canAccessPatientData()
    {
        return $this->hasPermissionTo('patients.view');
    }
}
