@extends('layouts.guest')

@section('title', 'Daftar Akun')

@section('content')
    <h3 class="fw-bold mb-1">Buat Akun Karyawan</h3>
    <p class="text-muted mb-4">Isi data berikut. Akun akan aktif setelah diverifikasi oleh admin.</p>

    <form method="POST" action="{{ route('register.store') }}" novalidate>
        @csrf

        {{-- Nama --}}
        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
            <div class="input-group has-validation">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" id="name" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" placeholder="Nama sesuai data kepegawaian"
                       autocomplete="name" autofocus required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <div class="input-group has-validation">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" id="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" placeholder="nama@perusahaan.com"
                       autocomplete="email" required>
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
                       placeholder="Minimal 8 karakter, huruf dan angka"
                       autocomplete="new-password" required>
                <button class="btn btn-outline-secondary" type="button" data-toggle-password="password"
                        aria-label="Tampilkan atau sembunyikan password">
                    <i class="bi bi-eye"></i>
                </button>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Konfirmasi password --}}
        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="form-control" placeholder="Ulangi password"
                       autocomplete="new-password" required>
                <button class="btn btn-outline-secondary" type="button" data-toggle-password="password_confirmation"
                        aria-label="Tampilkan atau sembunyikan konfirmasi password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn btn-gradient w-100 py-2">
            <i class="bi bi-person-plus me-1"></i> Daftar
        </button>
    </form>

    <p class="text-center text-muted mt-4 mb-0">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Masuk di sini</a>
    </p>
@endsection

@push('scripts')
    <script>
        // Menampilkan atau menyembunyikan password pada setiap kolom yang bertombol
        document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
            button.addEventListener('click', function () {
                const input = document.getElementById(button.dataset.togglePassword);
                const icon = button.querySelector('i');
                const isHidden = input.type === 'password';

                input.type = isHidden ? 'text' : 'password';
                icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
            });
        });
    </script>
@endpush
