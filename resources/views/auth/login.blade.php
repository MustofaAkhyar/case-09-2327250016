@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <h3 class="fw-bold mb-1">Selamat Datang</h3>
    <p class="text-muted mb-4">Masuk untuk mengelola pengajuan cuti Anda.</p>

    <form method="POST" action="{{ route('login.store') }}" novalidate>
        @csrf

        {{-- Email --}}
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <div class="input-group has-validation">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" id="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" placeholder="nama@perusahaan.com"
                       autocomplete="email" autofocus required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Password --}}
        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password</label>
            <div class="input-group has-validation">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Masukkan password" autocomplete="current-password" required>
                <button class="btn btn-outline-secondary" type="button" id="togglePassword"
                        aria-label="Tampilkan atau sembunyikan password">
                    <i class="bi bi-eye" id="togglePasswordIcon"></i>
                </button>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Ingat saya --}}
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>

        <button type="submit" class="btn btn-gradient w-100 py-2">
            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
        </button>
    </form>

    {{-- Tautan registrasi (muncul setelah fitur registrasi dibuat di Tahap 5) --}}
    @if (Route::has('register'))
        <p class="text-center text-muted mt-4 mb-0">
            Belum punya akun?
            <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Daftar sebagai karyawan</a>
        </p>
    @endif
@endsection

@push('scripts')
    <script>
        // Menampilkan atau menyembunyikan password
        document.getElementById('togglePassword').addEventListener('click', function () {
            const input = document.getElementById('password');
            const icon = document.getElementById('togglePasswordIcon');
            const isHidden = input.type === 'password';

            input.type = isHidden ? 'text' : 'password';
            icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    </script>
@endpush
