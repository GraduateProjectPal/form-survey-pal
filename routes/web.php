<?php

use App\Http\Controllers\AdminDivisi\DashboardController as AdminDashboardController;
use App\Http\Controllers\AdminDivisi\FormController;
use App\Http\Controllers\Auth\LoginController; 
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\DashboardController; 
use App\Http\Controllers\User\FormController as UserFormController;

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

// Rute Publik: Halaman selamat datang
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Rute Otentikasi Manual
|--------------------------------------------------------------------------
*/

// Menampilkan halaman login. Middleware 'guest' memastikan user yang sudah
// login tidak bisa mengakses halaman ini lagi.
Route::get('login', [LoginController::class, 'create'])
    ->middleware('guest')
    ->name('login');

// Memproses data dari form login.
Route::post('login', [LoginController::class, 'store'])
    ->middleware('guest');

// Memproses logout. Middleware 'auth' memastikan hanya user yang
// sedang login yang bisa mengakses rute ini.
Route::post('logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


// Grup Rute yang Membutuhkan Otentikasi (User harus login)
Route::middleware('auth')->group(function () {
    
    //=================================================
    // RUTE UNTUK ROLE: USER
    //=================================================
    Route::middleware('role:user')->group(function() {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // USER MENGERJAKAN FORM
    Route::get('/form/{form}', [UserFormController::class, 'show'])->name('form.show');
    Route::post('/form/{form}', [UserFormController::class, 'store'])->name('form.store');
    });

    //=================================================
    // RUTE UNTUK ROLE: ADMIN DIVISI
    //=================================================
    Route::prefix('admin')
         ->middleware('role:admindivisi')
         ->name('admin.')
         ->group(function () {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
            Route::resource('forms', FormController::class);
            // Letakkan rute-rute lain khusus 'admindivisi' di sini
            Route::get('/forms/{form}/answers', [FormController::class, 'answers'])->name('forms.answers');
    });

    //=================================================
    // RUTE UNTUK ROLE: SUPER ADMIN
    //=================================================
    Route::prefix('superadmin')
         ->middleware('role:superadmin')
         ->name('superadmin.')
         ->group(function () {
            Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])->name('dashboard');
            // Letakkan rute-rute lain khusus 'superadmin' di sini
    });


    //=================================================
    // RUTE PROFIL (Bisa diakses semua role yang login)
    //=================================================
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
