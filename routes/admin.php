<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\LeaveController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    
    // User Management Routes
    Route::middleware(['permission:users.view'])->group(function () {
        Route::resource('users', UserController::class)
            ->middleware(['permission:users.view'])
            ->only(['index', 'show']);
        
        Route::resource('users', UserController::class)
            ->middleware(['permission:users.create'])
            ->only(['create', 'store']);
        
        Route::resource('users', UserController::class)
            ->middleware(['permission:users.edit'])
            ->only(['edit', 'update']);
        
        Route::resource('users', UserController::class)
            ->middleware(['permission:users.delete'])
            ->only(['destroy']);

        Route::post('users/{user}/roles', [UserController::class, 'assignRoles'])
            ->middleware(['permission:users.manage_roles'])
            ->name('users.assign-roles');

        Route::post('users/{user}/suspend', [UserController::class, 'suspend'])
            ->name('users.suspend');

        Route::post('users/{user}/activate', [UserController::class, 'activate'])
            ->name('users.activate');
    });

    // Role Management Routes
    Route::middleware(['permission:roles.view'])->group(function () {
        Route::resource('roles', RoleController::class)
            ->except(['show']);

        Route::get('roles/{role}', [RoleController::class, 'show'])->name('roles.show');

        Route::post('roles/{role}/permissions', [RoleController::class, 'syncPermissions'])
            ->middleware(['permission:roles.edit'])
            ->name('roles.sync-permissions');
    });

    // Audit & Logging Routes
    Route::middleware(['permission:audit.view'])->group(function () {
        Route::get('audit-logs', [AuditController::class, 'index'])->name('audit.index');
        Route::get('audit-logs/{log}', [AuditController::class, 'show'])->name('audit.show');
        Route::delete('audit-logs', [AuditController::class, 'bulkDelete'])
            ->middleware(['permission:audit.delete'])
            ->name('audit.bulk-delete');

        Route::get('login-logs', [AuditController::class, 'loginLogs'])->name('login-logs.index');
        Route::get('data-access-logs', [AuditController::class, 'dataAccessLogs'])->name('data-access-logs.index');
    });

    // Settings Routes
    Route::middleware(['permission:settings.view'])->group(function () {
        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingsController::class, 'update'])
            ->middleware(['permission:settings.edit'])
            ->name('settings.update');

        Route::get('branches', [SettingsController::class, 'branches'])->name('branches.index');
        Route::post('branches', [SettingsController::class, 'storeBranch'])
            ->middleware(['permission:settings.edit'])
            ->name('branches.store');
        Route::put('branches/{branch}', [SettingsController::class, 'updateBranch'])
            ->middleware(['permission:settings.edit'])
            ->name('branches.update');
        Route::delete('branches/{branch}', [SettingsController::class, 'deleteBranch'])
            ->middleware(['permission:settings.edit'])
            ->name('branches.destroy');

        Route::get('email-templates', [SettingsController::class, 'emailTemplates'])->name('email-templates.index');
        Route::post('email-templates', [SettingsController::class, 'storeEmailTemplate'])
            ->middleware(['permission:settings.edit'])
            ->name('email-templates.store');
        Route::put('email-templates/{template}', [SettingsController::class, 'updateEmailTemplate'])
            ->middleware(['permission:settings.edit'])
            ->name('email-templates.update');

        Route::get('sms-templates', [SettingsController::class, 'smsTemplates'])->name('sms-templates.index');
        Route::post('sms-templates', [SettingsController::class, 'storeSmsTemplate'])
            ->middleware(['permission:settings.edit'])
            ->name('sms-templates.store');
        Route::put('sms-templates/{template}', [SettingsController::class, 'updateSmsTemplate'])
            ->middleware(['permission:settings.edit'])
            ->name('sms-templates.update');
    });

    // Attendance Routes
    Route::middleware(['permission:attendance.view'])->group(function () {
        Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('attendance/clock-in', [AttendanceController::class, 'clockIn'])
            ->name('attendance.clock-in');
        Route::post('attendance/clock-out', [AttendanceController::class, 'clockOut'])
            ->name('attendance.clock-out');

        Route::get('attendance/{user}', [AttendanceController::class, 'userAttendance'])
            ->name('attendance.user');

        Route::post('attendance/{attendance}/approve', [AttendanceController::class, 'approve'])
            ->middleware(['permission:attendance.edit'])
            ->name('attendance.approve');
    });

    // Leave Management Routes
    Route::middleware(['permission:leave.view'])->group(function () {
        Route::get('leave-requests', [LeaveController::class, 'index'])->name('leave.index');
        Route::post('leave-requests', [LeaveController::class, 'store'])
            ->name('leave.store');

        Route::get('leave-requests/{request}', [LeaveController::class, 'show'])
            ->name('leave.show');

        Route::post('leave-requests/{request}/approve', [LeaveController::class, 'approve'])
            ->middleware(['permission:leave.approve'])
            ->name('leave.approve');

        Route::post('leave-requests/{request}/reject', [LeaveController::class, 'reject'])
            ->middleware(['permission:leave.approve'])
            ->name('leave.reject');

        Route::get('leave-types', [LeaveController::class, 'leaveTypes'])
            ->name('leave-types.index');

        Route::get('user/{user}/leave-balance', [LeaveController::class, 'leaveBalance'])
            ->name('leave.balance');
    });

    // Announcements Routes
    Route::middleware(['permission:announcements.view'])->group(function () {
        Route::get('announcements', [SettingsController::class, 'announcements'])->name('announcements.index');
        Route::post('announcements', [SettingsController::class, 'storeAnnouncement'])
            ->middleware(['permission:announcements.create'])
            ->name('announcements.store');
        Route::put('announcements/{announcement}', [SettingsController::class, 'updateAnnouncement'])
            ->middleware(['permission:announcements.edit'])
            ->name('announcements.update');
        Route::delete('announcements/{announcement}', [SettingsController::class, 'deleteAnnouncement'])
            ->middleware(['permission:announcements.delete'])
            ->name('announcements.destroy');
    });
});
