<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BusinessRecordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkflowController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::middleware(['auth', 'tenant'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('records', BusinessRecordController::class);
    Route::post('records/{record}/transition', [BusinessRecordController::class, 'transition'])->name('records.transition');

    Route::resource('tasks', TaskController::class);

    Route::middleware('permission:manage-users')->group(function () {
        Route::resource('users', UserController::class);
    });

    Route::middleware('permission:manage-workflows')->group(function () {
        Route::resource('workflows', WorkflowController::class);
        Route::get('workflows/{workflow}/builder', [WorkflowController::class, 'builder'])->name('workflows.builder');
        Route::post('workflows/{workflow}/builder', [WorkflowController::class, 'saveBuilder'])->name('workflows.builder.save');
    });

    Route::middleware('permission:view-audit-logs')->group(function () {
        Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });

    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    Route::prefix('export')->name('export.')->group(function () {
        Route::get('records/excel', [ExportController::class, 'recordsExcel'])->name('records.excel');
        Route::get('records/pdf', [ExportController::class, 'recordsPdf'])->name('records.pdf');
        Route::get('tasks/excel', [ExportController::class, 'tasksExcel'])->name('tasks.excel');
        Route::get('tasks/pdf', [ExportController::class, 'tasksPdf'])->name('tasks.pdf');
    });
});
