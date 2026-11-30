<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LeaveRequestController as AdminLeaveRequestController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\Employee\AnnouncementController as EmployeeAnnouncementController;
use App\Http\Controllers\Employee\DashboardController as EmployeeDashboardController;
use App\Http\Controllers\Employee\LeaveRequestController as EmployeeLeaveRequestController;
use App\Http\Controllers\Employee\RegistrationStatusController;
use Illuminate\Support\Facades\Route;

// Halaman awal diarahkan ke login
Route::redirect('/', '/login');

// ---------- Halaman tamu (belum login) ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:10,1') // maksimal 10 percobaan per menit
        ->name('login.store');

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])
        ->middleware('throttle:10,1')
        ->name('register.store');
});

// ---------- Halaman yang membutuhkan login ----------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Memilih tujuan sesuai peran dan status akun
    Route::get('/dashboard', DashboardRedirectController::class)->name('dashboard');

    // ----- Khusus karyawan -----
    Route::middleware('employee')
        ->prefix('karyawan')
        ->name('employee.')
        ->group(function () {
            // Boleh diakses semua status (pending, approved, rejected)
            Route::get('/status-pendaftaran', [RegistrationStatusController::class, 'show'])
                ->name('registration.status');

            // Hanya karyawan yang sudah disetujui
            Route::middleware('approved')->group(function () {
                Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])
                    ->name('dashboard');

                Route::get('/pengumuman', [EmployeeAnnouncementController::class, 'index'])
                    ->name('announcements.index');
                Route::get('/pengumuman/{announcement}', [EmployeeAnnouncementController::class, 'show'])
                    ->name('announcements.show');

                // Pengajuan cuti (route "buat" harus sebelum route {leaveRequest})
                Route::get('/pengajuan-cuti', [EmployeeLeaveRequestController::class, 'index'])
                    ->name('leave-requests.index');
                Route::get('/pengajuan-cuti/buat', [EmployeeLeaveRequestController::class, 'create'])
                    ->name('leave-requests.create');
                Route::post('/pengajuan-cuti', [EmployeeLeaveRequestController::class, 'store'])
                    ->name('leave-requests.store');
                Route::get('/pengajuan-cuti/{leaveRequest}', [EmployeeLeaveRequestController::class, 'show'])
                    ->name('leave-requests.show');
            });
        });

    // ----- Khusus admin -----
    Route::middleware('admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])
                ->name('dashboard');

            // Verifikasi pendaftaran akun karyawan
            Route::get('/pendaftaran', [AdminRegistrationController::class, 'index'])
                ->name('registrations.index');
            Route::get('/pendaftaran/{user}', [AdminRegistrationController::class, 'show'])
                ->name('registrations.show');
            Route::post('/pendaftaran/{user}/setujui', [AdminRegistrationController::class, 'approve'])
                ->name('registrations.approve');
            Route::post('/pendaftaran/{user}/tolak', [AdminRegistrationController::class, 'reject'])
                ->name('registrations.reject');

            // Verifikasi pengajuan cuti karyawan
            Route::get('/pengajuan-cuti', [AdminLeaveRequestController::class, 'index'])
                ->name('leave-requests.index');
            Route::get('/pengajuan-cuti/{leaveRequest}', [AdminLeaveRequestController::class, 'show'])
                ->name('leave-requests.show');
            Route::post('/pengajuan-cuti/{leaveRequest}/setujui', [AdminLeaveRequestController::class, 'approve'])
                ->name('leave-requests.approve');
            Route::post('/pengajuan-cuti/{leaveRequest}/tolak', [AdminLeaveRequestController::class, 'reject'])
                ->name('leave-requests.reject');

            // Pengelolaan pengumuman (CRUD)
            Route::resource('pengumuman', AdminAnnouncementController::class)
                ->parameters(['pengumuman' => 'announcement'])
                ->names('announcements');
        });
});
