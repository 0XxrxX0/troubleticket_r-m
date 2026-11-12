<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MachineController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('auth')->group(function () {
    // Dynamic Role-based Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Tickets Lifecycle Management
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/claim', [TicketController::class, 'claim'])->name('tickets.claim');
    Route::post('/tickets/{ticket}/status', [TicketController::class, 'updateStatus'])->name('tickets.update-status');
    Route::post('/tickets/{ticket}/repair-report', [TicketController::class, 'submitRepairReport'])->name('tickets.submit-repair');
    Route::post('/tickets/{ticket}/close', [TicketController::class, 'confirmClosed'])->name('tickets.close');
    Route::post('/tickets/{ticket}/reject', [TicketController::class, 'rejectResolution'])->name('tickets.reject');
    Route::post('/tickets/{ticket}/intervene', [TicketController::class, 'intervene'])->name('tickets.intervene');

    // Machines Management
    Route::resource('machines', MachineController::class)->except(['show', 'destroy']);
    Route::get('/machines/{machine}/qr', [MachineController::class, 'printQr'])->name('machines.print-qr');
    Route::post('/machines/{machine}/toggle-status', [MachineController::class, 'toggleStatus'])->name('machines.toggle-status');

    // Users Management (Admin)
    Route::resource('users', UserController::class)->except(['show', 'destroy']);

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
