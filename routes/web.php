<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GuestController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// ========================================
// PUBLIC ROUTES
// ========================================

// Landing Page / Home
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ========================================
// AUTHENTICATION ROUTES
// ========================================

// Login Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login')
    ->middleware('guest');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest');

// Register Routes
Route::get('/register', [AuthController::class, 'showRegisterForm'])
    ->name('register')
    ->middleware('guest');

Route::post('/register', [AuthController::class, 'register'])
    ->middleware('guest');

// Logout Route
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ========================================
// ADMIN ROUTES (PROTECTED)
// ========================================

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    
    // Event Management (CRUD)
    Route::resource('events', EventController::class);
    
    // Guest Management (CRUD)
    Route::resource('guests', GuestController::class);
    
    // Additional Event Routes (optional - untuk fitur tambahan)
    Route::prefix('events')->name('events.')->group(function () {
        // Export Event Guests
        Route::get('/{event}/export', [EventController::class, 'exportGuests'])
            ->name('export');
        
        // Print Event Details
        Route::get('/{event}/print', [EventController::class, 'print'])
            ->name('print');
        
        // Duplicate Event
        Route::post('/{event}/duplicate', [EventController::class, 'duplicate'])
            ->name('duplicate');
    });
    
    // Additional Guest Routes (optional - untuk fitur tambahan)
    Route::prefix('guests')->name('guests.')->group(function () {
        // Import Guests
        Route::post('/import', [GuestController::class, 'import'])
            ->name('import');
        
        // Export Guests
        Route::get('/export', [GuestController::class, 'export'])
            ->name('export');
        
        // Bulk Delete
        Route::delete('/bulk-delete', [GuestController::class, 'bulkDelete'])
            ->name('bulk-delete');
    });
});

// ========================================
// GUEST CHECK-IN ROUTES (PUBLIC)
// ========================================

// QR Code Scanner Page
Route::get('/check-in', function () {
    return view('checkin.scanner');
})->name('checkin.scanner');

// Process Check-In via QR Code
Route::post('/check-in/{guest}', [GuestController::class, 'checkIn'])
    ->name('checkin.process');

// ========================================
// FALLBACK ROUTE (404)
// ========================================

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
