<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Menampilkan formulir registrasi.
     */
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    /**
     * Menyimpan akun karyawan baru dengan status pending.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        // Hanya data yang sudah lolos validasi dan diizinkan yang dipakai
        $user = new User($request->safe()->only(['name', 'email', 'password']));

        // role dan status diisi oleh sistem, bukan dari input pengguna
        $user->role = User::ROLE_EMPLOYEE;
        $user->registration_status = User::STATUS_PENDING;
        $user->save(); // password otomatis di-hash oleh cast 'hashed' pada model User

        // Pengguna langsung login agar bisa melihat status pendaftarannya
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('employee.registration.status')
            ->with('success', 'Registrasi berhasil. Akun Anda menunggu verifikasi dari admin.');
    }
}
