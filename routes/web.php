
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\MembershipController;

// Halaman awal
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Daftar akun
Route::post('/register', [AuthController::class, 'register'])
    ->name('register');

// Semua halaman yang membutuhkan login
Route::middleware('auth')->group(function () {

    // Dashboard semua akun
    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Semua akun boleh melihat buku
    Route::get('/books', [BookController::class, 'index'])
        ->name('books.index');

    // Petugas dan Admin mengelola buku
    Route::middleware('role:petugas,admin')->group(function () {

        Route::resource('books', BookController::class)
            ->except(['index', 'show']);

    });

    // Petugas dan Admin mengelola peminjaman
    Route::middleware('role:petugas,admin,siswa')->group(function () {

        Route::get('/loans', [LoanController::class, 'index'])
            ->name('loans.index');

        Route::patch('/loans/{loan}/kembali', [LoanController::class, 'kembali'])
            ->name('loans.kembali');

    });

    // Siswa mengajukan peminjaman dan mengakses membership
    Route::middleware('role:siswa')->group(function () {

        Route::get('/loans/create', [LoanController::class, 'create'])
            ->name('loans.create');

        Route::post('/loans', [LoanController::class, 'store'])
            ->name('loans.store');

        Route::get('/membership', [MembershipController::class, 'index'])
            ->name('membership.index');

        Route::post('/membership/free', [MembershipController::class, 'activateFree'])
            ->name('membership.free');

        Route::post('/membership/renew', [MembershipController::class, 'renew'])
            ->name('membership.renew');

    });

    // Khusus Admin
    Route::middleware('role:admin')->group(function () {

        Route::get('/membership/payments', [MembershipController::class, 'payments'])
            ->name('membership.payments');

        Route::post('/membership/payments/{id}/approve', [MembershipController::class, 'approve'])
            ->name('membership.approve');

    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
