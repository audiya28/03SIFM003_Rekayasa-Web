<?php

use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return view('page.home');
});

// Halaman mahasiswa
Route::get('/profile', [MahasiswaController::class, 'index']);

// Halaman project
Route::get('/project', [ProjectController::class, 'index'])->name('project.index');
Route::get('/project/{id}', [ProjectController::class, 'show'])->name('project.show');

// Halaman about
Route::get('/about', function () {
    return view('page.about');
});

// Login
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'actionlogin'])->name('actionlogin');
Route::post('/logout', [LoginController::class, 'actionLogout'])->name('logout');

// Halaman admin (harus login terlebih dahulu)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    Route::get('/', function () {
        return view('admin.home');
    })->name('home');

    Route::get('projects/pdf', [AdminProjectController::class, 'exportPdf'])->name('projects.pdf');

    Route::resource('projects', AdminProjectController::class);

    Route::get('users', [UserController::class, 'index'])->name('users.index');

});
