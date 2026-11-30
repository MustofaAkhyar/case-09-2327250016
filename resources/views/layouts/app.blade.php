@php
    $user = auth()->user();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>

    @include('layouts.partials.sidebar')

    <div class="main-content d-flex flex-column min-vh-100">

        {{-- Topbar --}}
        <header class="topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-light d-lg-none" type="button"
                        data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu"
                        aria-controls="sidebarMenu" aria-label="Buka menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h5 class="mb-0 fw-semibold">@yield('page_title', 'Dashboard')</h5>
            </div>

            <div class="dropdown">
                <button class="btn btn-link text-decoration-none text-dark d-flex align-items-center gap-2 dropdown-toggle"
                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                    <span class="text-start d-none d-sm-block lh-sm">
                        <span class="d-block fw-semibold">{{ $user->name }}</span>
                        <small class="text-muted">{{ $user->isAdmin() ? 'Administrator' : 'Karyawan' }}</small>
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li class="px-3 py-2 small text-muted">{{ $user->email }}</li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        {{-- Konten halaman --}}
        <main class="flex-grow-1 p-3 p-md-4">
            @include('partials.alerts')

            @yield('content')
        </main>

        <footer class="text-center text-muted small py-3">
            &copy; {{ date('Y') }} Sistem Informasi Pengajuan Cuti Karyawan
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
