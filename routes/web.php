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
        $user = auth()->user();
        if ($user->isAdmin() || $user->isTechnician()) {
            return redirect()->route('dashboard');
        }
    }
    return redirect()->route('tickets.create');
});

// Public Trouble Ticket Reporting, Tracking & Feedback (Scan QR / Operator form - no login required)
Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
Route::get('/tickets/{ticket}/track', [TicketController::class, 'track'])->name('tickets.track');
Route::get('/tickets/{ticket}/feedback', [TicketController::class, 'feedback'])->name('tickets.feedback');
Route::post('/tickets/{ticket}/close', [TicketController::class, 'confirmClosed'])->name('tickets.close');

Route::middleware('auth')->group(function () {
    // Dynamic Role-based Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Tickets Lifecycle Management
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/manage', [TicketController::class, 'manage'])->name('tickets.manage');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::get('/tickets/{ticket}/work', [TicketController::class, 'work'])->name('tickets.work');
    Route::post('/tickets/{ticket}/claim', [TicketController::class, 'claim'])->name('tickets.claim');
    Route::post('/tickets/{ticket}/status', [TicketController::class, 'updateStatus'])->name('tickets.update-status');
    Route::post('/tickets/{ticket}/repair-report', [TicketController::class, 'submitRepairReport'])->name('tickets.submit-repair');
    Route::post('/tickets/{ticket}/reject', [TicketController::class, 'rejectResolution'])->name('tickets.reject');
    Route::post('/tickets/{ticket}/intervene', [TicketController::class, 'intervene'])->name('tickets.intervene');

    // Machines Management
    Route::resource('machines', MachineController::class)->except(['show', 'destroy']);
    Route::get('/machines/{machine}/qr', [MachineController::class, 'printQr'])->name('machines.print-qr');
    Route::post('/machines/{machine}/toggle-status', [MachineController::class, 'toggleStatus'])->name('machines.toggle-status');

    // Users Management (Admin)
    Route::resource('users', UserController::class)->except(['show', 'destroy']);

    // Master Organization (Plant, Departemen, Kategori Masalah)
    Route::get('/organization', [OrganizationController::class, 'index'])->name('organization.index');
    Route::post('/organization/plants', [OrganizationController::class, 'storePlant'])->name('organization.plants.store');
    Route::post('/organization/plants/{plant}/toggle', [OrganizationController::class, 'togglePlant'])->name('organization.plants.toggle');
    Route::post('/organization/departments', [OrganizationController::class, 'storeDepartment'])->name('organization.departments.store');
    Route::post('/organization/departments/{department}/toggle', [OrganizationController::class, 'toggleDepartment'])->name('organization.departments.toggle');
    Route::post('/organization/categories', [OrganizationController::class, 'storeProblemCategory'])->name('organization.categories.store');
    Route::post('/organization/categories/{category}/toggle', [OrganizationController::class, 'toggleProblemCategory'])->name('organization.categories.toggle');

    // Reports, Rekap & Audit Trail (Admin)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.export-excel');
    Route::get('/reports/export/csv', [ReportController::class, 'exportCsv'])->name('reports.export-csv');
    Route::get('/audit-logs', [ReportController::class, 'auditLogs'])->name('reports.audit-logs');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
