<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\ExaminationController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\UserController;

Route::redirect('/', '/dashboard');

/*
|--------------------------------------------------------------------------
| Route untuk TAMU (belum login)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.store');
});

/*
|--------------------------------------------------------------------------
| Route yang HARUS LOGIN (authentication)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Semua role yang sudah login
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/jadwal', [ScheduleController::class, 'index'])
        ->name('jadwal.index');

    Route::get('/jadwal/{hari}', [ScheduleController::class, 'show']);

    /*
    |----------------------------------------------------------------------
    | Khusus ADMIN: manajemen user dan data master (dokter, poli)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:admin')->group(function () {

        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/dokter', [DoctorController::class, 'index'])
            ->name('dokter.index');

        Route::get('/dokter/create', [DoctorController::class, 'create'])
            ->name('dokter.create');

        Route::post('/dokter', [DoctorController::class, 'store'])
            ->name('dokter.store');

        Route::get('/dokter/{doctor}/edit', [DoctorController::class, 'edit'])
            ->name('dokter.edit');

        Route::put('/dokter/{doctor}', [DoctorController::class, 'update'])
            ->name('dokter.update');

        Route::get('/poli', [PoliController::class, 'index'])
            ->name('poli.index');

        Route::get('/poli/{poli}', [PoliController::class, 'show'])
            ->name('poli.show');
    });

    /*
    |----------------------------------------------------------------------
    | ADMIN dan PETUGAS PENDAFTARAN: CRUD pasien + buat pendaftaran
    |----------------------------------------------------------------------
    */
    Route::middleware('role:admin,registration')->group(function () {
        Route::resource('pasien', PatientController::class);

        // Form pendaftaran dan proses simpan (Registration + Queue)
        Route::get('/pendaftaran/create', [RegistrationController::class, 'create'])
            ->name('pendaftaran.create');

        Route::post('/pendaftaran', [RegistrationController::class, 'store'])
            ->name('pendaftaran.store');
    });

    /*
    |----------------------------------------------------------------------
    | ADMIN, PETUGAS PENDAFTARAN, DOKTER: daftar pendaftaran (lihat)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:admin,registration,doctor')->group(function () {
        Route::get('/pendaftaran', [RegistrationController::class, 'index'])
            ->name('pendaftaran.index');
    });

    /*
    |----------------------------------------------------------------------
    | ADMIN dan DOKTER: pemeriksaan + ubah status
    |----------------------------------------------------------------------
    */
    Route::middleware('role:admin,doctor')->group(function () {
        Route::get('/pemeriksaan', [ExaminationController::class, 'index'])
            ->name('pemeriksaan.index');

        // waiting -> in_progress
        Route::patch('/pendaftaran/{registration}/start', [RegistrationController::class, 'start'])
            ->name('pendaftaran.start');

        // in_progress -> completed
        Route::patch('/pendaftaran/{registration}/complete', [RegistrationController::class, 'complete'])
            ->name('pendaftaran.complete');
    });
});