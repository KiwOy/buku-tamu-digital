<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\SettingController; // Menggunakan nama Inggris

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sinilah Anda dapat mendaftarkan rute web untuk aplikasi Anda. Rute-rute
| ini dimuat oleh RouteServiceProvider dan semuanya akan
| ditugaskan ke grup middleware "web".
|
*/

// Rute utama ('/') sekarang memanggil method 'index' di GuestController.
Route::get('/', [GuestController::class, 'index'])->name('guests.index');

// Rute sederhana untuk halaman admin.
Route::get('/admin', function () {
    // Pastikan view admin juga ada, atau arahkan ke rute admin yang sesuai.
    return view('admin.index');
})->name('admin.index');


// Route::resource secara otomatis membuat semua rute CRUD untuk 'guests'.
// Ini akan membuat rute seperti:
// - GET /guests (guests.index)
// - GET /guests/create (guests.create)
// - POST /guests (guests.store)
// - GET /guests/{guest} (guests.show)
// ...dan seterusnya.
// Kita menggunakan 'guests' (plural) sebagai URI, sesuai konvensi Laravel.
Route::resource('guests', GuestController::class);


// Route::resource untuk 'settings' (pengaturan).
Route::resource('settings', SettingController::class);

// Catatan: Pastikan Anda juga sudah membuat SettingController.php
// Jika belum, Anda bisa menghapus atau memberi komentar pada baris di atas.

