<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MachineController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

// Public Trouble Ticket Reporting, Tracking & Feedback (Scan QR / Operator form - no login required)
Route::controller(TicketController::class)->prefix('tickets')->name('tickets.')->group(function () {
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{ticket}/track', 'track')->name('track');
    Route::get('/{ticket}/feedback', 'feedback')->name('feedback');
    Route::post('/{ticket}/close', 'confirmClosed')->name('close');
});

Route::middleware('auth')->group(function () {
    // Dynamic Role-based Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Tickets Lifecycle Management
    Route::controller(TicketController::class)->prefix('tickets')->name('tickets.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/manage', 'manage')->name('manage');
        Route::get('/{ticket}', 'show')->name('show');
        Route::get('/{ticket}/work', 'work')->name('work');
        Route::post('/{ticket}/claim', 'claim')->name('claim');
        Route::post('/{ticket}/status', 'updateStatus')->name('update-status');
        Route::post('/{ticket}/repair-report', 'submitRepairReport')->name('submit-repair');
        Route::post('/{ticket}/intervene', 'intervene')->name('intervene');
    });

    // Machines Management
    Route::resource('machines', MachineController::class)->except(['show', 'destroy']);
    Route::controller(MachineController::class)->prefix('machines')->name('machines.')->group(function () {
        Route::get('/{machine}/qr', 'printQr')->name('print-qr');
        Route::post('/{machine}/toggle-status', 'toggleStatus')->name('toggle-status');
    });

    // Users Management (Admin)
    Route::resource('users', UserController::class)->except(['show', 'destroy']);

    // Master Organization (Plant, Departemen, Kategori Masalah)
    Route::controller(OrganizationController::class)->prefix('organization')->name('organization.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/plants', 'storePlant')->name('plants.store');
        Route::post('/plants/{plant}/toggle', 'togglePlant')->name('plants.toggle');
        Route::post('/departments', 'storeDepartment')->name('departments.store');
        Route::post('/departments/{department}/toggle', 'toggleDepartment')->name('departments.toggle');
        Route::post('/categories', 'storeProblemCategory')->name('categories.store');
        Route::post('/categories/{category}/toggle', 'toggleProblemCategory')->name('categories.toggle');
    });

    // Reports, Rekap & Audit Trail (Admin)
    Route::controller(ReportController::class)->group(function () {
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/export/excel', 'exportExcel')->name('export-excel');
            Route::get('/export/csv', 'exportCsv')->name('export-csv');
        });
        Route::get('/audit-logs', 'auditLogs')->name('reports.audit-logs');
    });

    // Profile
    Route::controller(ProfileController::class)->prefix('profile')->name('profile.')->group(function () {
        Route::get('/', 'edit')->name('edit');
        Route::patch('/', 'update')->name('update');
        Route::delete('/', 'destroy')->name('destroy');
    });
});

require __DIR__.'/auth.php';
