<?php

use Illuminate\Support\Facades\Route;

// ===== IMPORT CONTROLLER DENGAN ALIAS =====
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\AuthController as SuperAdminAuthController;
use App\Http\Controllers\SuperAdmin\UserManagementController;

// ADMIN/EO
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\GuestController as AdminGuestController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;

// CLIENT
use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use App\Http\Controllers\Client\GuestController as ClientGuestController;
use App\Http\Controllers\Client\MonitoringController as ClientMonitoringController;
use App\Http\Controllers\Client\ReportController as ClientReportController;
use App\Http\Controllers\Client\AuthController as ClientAuthController;

// ========== PUBLIC / LANDING ==========
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ========== DEFAULT LOGIN REDIRECT ==========
Route::get('/login', function () {
    return redirect()->route('superadmin.login');
})->name('login');

// ========== SUPERADMIN ==========
Route::prefix('superadmin')->name('superadmin.')->group(function () {
    
    // Guest Routes (Belum Login)
    Route::middleware('guest:superadmin')->group(function () {
        Route::get('/login', [SuperAdminAuthController::class, 'create'])->name('login');
        Route::post('/login', [SuperAdminAuthController::class, 'store'])->name('login.post');
    });

    // Authenticated Routes
    Route::middleware('auth:superadmin')->group(function () {
        Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [SuperAdminAuthController::class, 'destroy'])->name('logout');
        
        // User Management
        Route::resource('users', UserManagementController::class);
        Route::post('/users/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])
            ->name('users.toggle-status');
    });
});

// ========== ADMIN (Event Organizer) ==========
Route::prefix('admin')->name('admin.')->group(function () {
    
    // Guest Routes (Belum Login)
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    });

    // Authenticated Routes
    Route::middleware('auth:admin')->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        // Event Management
        Route::resource('events', AdminEventController::class);
        
        // Guest Management (Resource Routes)
        Route::resource('guests', AdminGuestController::class);
        
        // QR Code Routes
        Route::get('/guests/{guest}/share-whatsapp', [AdminGuestController::class, 'shareWhatsapp'])
            ->name('guests.share-whatsapp');
        Route::get('/guests/{guest}/generate-qr', [AdminGuestController::class, 'generateQr'])
            ->name('guests.generate-qr');
        
        // Import Excel Routes
        Route::get('/guests-import', [AdminGuestController::class, 'importForm'])
            ->name('guests.import.form');
        Route::post('/guests-import', [AdminGuestController::class, 'import'])
            ->name('guests.import');
        Route::get('/guests-import/template', [AdminGuestController::class, 'downloadTemplate'])
            ->name('guests.import.template');
        
        // QR Scanner Routes
        Route::get('/scanner', [AdminGuestController::class, 'scannerPage'])
            ->name('scanner');
        Route::post('/scanner/verify', [AdminGuestController::class, 'verifyScan'])
            ->name('scanner.verify');
        
        // Reports Routes
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [AdminReportController::class, 'index'])->name('index');
            Route::get('/export-pdf', [AdminReportController::class, 'exportPdf'])->name('export-pdf');
            Route::get('/export-excel', [AdminReportController::class, 'exportExcel'])->name('export-excel');
        });
    });
});

// ========== CLIENT ==========
Route::prefix('client')->name('client.')->group(function () {
    
    // Guest Routes (Belum Login)
    Route::middleware('guest:client')->group(function () {
        Route::get('/login', [ClientAuthController::class, 'create'])->name('login');
        Route::post('/login', [ClientAuthController::class, 'store'])->name('login.post');
    });

    // Authenticated Routes
    Route::middleware('auth:client')->group(function () {
        Route::get('/dashboard', [ClientDashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [ClientAuthController::class, 'destroy'])->name('logout');
        
        // Guest Management
        Route::resource('guests', ClientGuestController::class);
        
        // Monitoring
        Route::get('/monitoring', [ClientMonitoringController::class, 'index'])->name('monitoring');
        
        // Reports
        Route::get('/reports', [ClientReportController::class, 'index'])->name('reports');
    });
});

// ========== TAMU UMUM (Public Guest Routes) ==========
// Route untuk tamu akses undangan via QR Code (tanpa authentication)
Route::get('/guest/{qr_code}', [AdminGuestController::class, 'dashboard'])
    ->name('guest.dashboard');

Route::post('/guest/{qr_code}/scan', [AdminGuestController::class, 'scanConfirmation'])
    ->name('guest.scan');
