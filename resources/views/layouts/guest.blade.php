<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') - {{ config('app.name') }}</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div class="auth-wrapper">

        {{-- Panel kiri (hanya tampil di layar besar) --}}
        <div class="auth-hero d-none d-lg-flex">
            <div class="auth-hero-content">
                <div class="d-flex align-items-center gap-2 mb-4">
                    <i class="bi bi-calendar-check-fill fs-2"></i>
                    <span class="fw-bold fs-5">Cuti Karyawan</span>
                </div>
                <h1 class="fw-bold display-6">Kelola cuti lebih mudah, cepat, dan transparan.</h1>
                <p class="mt-3 mb-4 opacity-75">
                    Sistem Informasi Pengajuan Cuti Karyawan membantu karyawan dan bagian kepegawaian
                    mengelola permohonan cuti dalam satu aplikasi.
                </p>

                <div class="hero-feature">
                    <span class="hero-feature-icon"><i class="bi bi-send-check"></i></span>
                    <div>
                        <div class="fw-semibold">Pengajuan online</div>
                        <small class="opacity-75">Ajukan cuti kapan saja tanpa formulir kertas.</small>
                    </div>
                </div>
                <div class="hero-feature">
                    <span class="hero-feature-icon"><i class="bi bi-hourglass-split"></i></span>
                    <div>
                        <div class="fw-semibold">Status real-time</div>
                        <small class="opacity-75">Pantau proses verifikasi pengajuan Anda.</small>
                    </div>
                </div>
                <div class="hero-feature">
                    <span class="hero-feature-icon"><i class="bi bi-megaphone"></i></span>
                    <div>
                        <div class="fw-semibold">Pengumuman kepegawaian</div>
                        <small class="opacity-75">Dapatkan informasi terbaru dari admin.</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Panel kanan (formulir) --}}
        <div class="auth-form-panel">
            <div class="auth-form-inner">
                <div class="d-flex align-items-center gap-2 mb-4 d-lg-none">
                    <span class="avatar bg-gradient-primary" style="background: var(--gradient-primary);">
                        <i class="bi bi-calendar-check-fill"></i>
                    </span>
                    <span class="fw-bold">Cuti Karyawan</span>
                </div>

                @include('partials.alerts')

                @yield('content')
            </div>
        </div>

    </div>

    @stack('scripts')
</body>
</html>
