@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Admin')

@section('content')
    @php
        $total = $stats['employees_total'];
        $pct = fn ($value) => $total > 0 ? round($value / $total * 100, 1) : 0;
    @endphp

    {{-- Hero --}}
    <div class="page-hero mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h4 class="fw-bold mb-1">Halo, {{ auth()->user()->name }}!</h4>
                <p class="mb-0 opacity-75">Ringkasan data karyawan, pengajuan cuti, dan pengumuman hari ini, {{ now()->translatedFormat('l, d F Y') }}.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.leave-requests.index') }}" class="btn btn-light btn-sm fw-semibold">
                    <i class="bi bi-calendar2-check me-1"></i> Verifikasi Cuti
                </a>
                <a href="{{ route('admin.registrations.index') }}" class="btn btn-outline-light btn-sm fw-semibold">
                    <i class="bi bi-person-check me-1"></i> Verifikasi Pendaftaran
                </a>
                <a href="{{ route('admin.announcements.create') }}" class="btn btn-outline-light btn-sm fw-semibold">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Pengumuman
                </a>
            </div>
        </div>
    </div>

    {{-- Statistik pengajuan cuti --}}
    <h6 class="fw-bold text-secondary mb-2">Pengajuan Cuti</h6>
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <a href="{{ route('admin.leave-requests.index', ['status' => 'semua']) }}" class="text-decoration-none">
                <div class="stat-card bg-gradient-primary d-flex justify-content-between align-items-center h-100">
                    <div>
                        <div class="stat-label">Total Pengajuan</div>
                        <div class="stat-value">{{ $stats['leave_total'] }}</div>
                    </div>
                    <i class="bi bi-calendar-week stat-icon"></i>
                </div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('admin.leave-requests.index', ['status' => 'pending']) }}" class="text-decoration-none">
                <div class="stat-card bg-gradient-secondary d-flex justify-content-between align-items-center h-100">
                    <div>
                        <div class="stat-label">Pending</div>
                        <div class="stat-value">{{ $stats['leave_pending'] }}</div>
                    </div>
                    <i class="bi bi-hourglass-split stat-icon"></i>
                </div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('admin.leave-requests.index', ['status' => 'approved']) }}" class="text-decoration-none">
                <div class="stat-card bg-gradient-teal d-flex justify-content-between align-items-center h-100">
                    <div>
                        <div class="stat-label">Approved</div>
                        <div class="stat-value">{{ $stats['leave_approved'] }}</div>
                    </div>
                    <i class="bi bi-check-circle stat-icon"></i>
                </div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('admin.leave-requests.index', ['status' => 'rejected']) }}" class="text-decoration-none">
                <div class="stat-card d-flex justify-content-between align-items-center h-100"
                     style="background: linear-gradient(135deg, #be123c 0%, #f43f5e 100%);">
                    <div>
                        <div class="stat-label">Rejected</div>
                        <div class="stat-value">{{ $stats['leave_rejected'] }}</div>
                    </div>
                    <i class="bi bi-x-circle stat-icon"></i>
                </div>
            </a>
        </div>
    </div>

    {{-- Statistik karyawan dan pengumuman --}}
    <h6 class="fw-bold text-secondary mb-2">Karyawan dan Pengumuman</h6>
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="stat-card bg-gradient-primary d-flex justify-content-between align-items-center h-100">
                <div>
                    <div class="stat-label">Total Karyawan</div>
                    <div class="stat-value">{{ $stats['employees_total'] }}</div>
                </div>
                <i class="bi bi-people stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card bg-gradient-teal d-flex justify-content-between align-items-center h-100">
                <div>
                    <div class="stat-label">Karyawan Aktif</div>
                    <div class="stat-value">{{ $stats['employees_approved'] }}</div>
                </div>
                <i class="bi bi-person-check stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('admin.registrations.index', ['status' => 'pending']) }}" class="text-decoration-none">
                <div class="stat-card bg-gradient-secondary d-flex justify-content-between align-items-center h-100">
                    <div>
                        <div class="stat-label">Pendaftar Menunggu</div>
                        <div class="stat-value">{{ $stats['employees_pending'] }}</div>
                    </div>
                    <i class="bi bi-person-lines-fill stat-icon"></i>
                </div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('admin.announcements.index') }}" class="text-decoration-none">
                <div class="stat-card bg-gradient-primary d-flex justify-content-between align-items-center h-100">
                    <div>
                        <div class="stat-label">Pengumuman Tayang</div>
                        <div class="stat-value">
                            {{ $stats['announcements_published'] }}
                            <small class="fs-6 opacity-75">/ {{ $stats['announcements_total'] }}</small>
                        </div>
                    </div>
                    <i class="bi bi-megaphone stat-icon"></i>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-4">

        {{-- Kolom kiri --}}
        <div class="col-lg-7">

            {{-- Pengajuan cuti menunggu --}}
            <div class="card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-calendar2-check me-2"></i>Pengajuan Cuti Menunggu Verifikasi</h6>
                        <a href="{{ route('admin.leave-requests.index') }}" class="small fw-semibold text-decoration-none">Lihat semua</a>
                    </div>

                    @forelse ($pendingLeaveRequests as $item)
                        <div class="d-flex align-items-center gap-3 py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                            <span class="avatar">{{ mb_strtoupper(mb_substr($item->user->name, 0, 1)) }}</span>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ $item->user->name }}</div>
                                <small class="text-muted">
                                    {{ $item->leave_type_label }} &middot;
                                    {{ $item->start_date->translatedFormat('d M') }}
                                    &ndash;
                                    {{ $item->end_date->translatedFormat('d M Y') }}
                                </small>
                            </div>
                            <a href="{{ route('admin.leave-requests.show', $item) }}" class="btn btn-sm btn-outline-primary">Tinjau</a>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-check2-circle fs-1 d-block mb-2"></i>
                            Tidak ada pengajuan cuti yang menunggu.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Distribusi status akun --}}
            <div class="card mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-bar-chart-line me-2"></i>Status Akun Karyawan</h6>

                    @if ($total > 0)
                        <div class="progress mb-3" style="height: 18px;" role="progressbar" aria-label="Status akun karyawan">
                            <div class="progress-bar bg-success" style="width: {{ $pct($stats['employees_approved']) }}%"></div>
                            <div class="progress-bar bg-warning" style="width: {{ $pct($stats['employees_pending']) }}%"></div>
                            <div class="progress-bar bg-danger" style="width: {{ $pct($stats['employees_rejected']) }}%"></div>
                        </div>
                        <div class="d-flex flex-wrap gap-4 small">
                            <span><i class="bi bi-circle-fill text-success me-1"></i>Disetujui: <strong>{{ $stats['employees_approved'] }}</strong></span>
                            <span><i class="bi bi-circle-fill text-warning me-1"></i>Menunggu: <strong>{{ $stats['employees_pending'] }}</strong></span>
                            <span><i class="bi bi-circle-fill text-danger me-1"></i>Ditolak: <strong>{{ $stats['employees_rejected'] }}</strong></span>
                        </div>
                    @else
                        <p class="text-muted mb-0">Belum ada data karyawan.</p>
                    @endif
                </div>
            </div>

            {{-- Pendaftar menunggu --}}
            <div class="card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-person-lines-fill me-2"></i>Pendaftar Menunggu Verifikasi</h6>
                        <a href="{{ route('admin.registrations.index') }}" class="small fw-semibold text-decoration-none">Lihat semua</a>
                    </div>

                    @forelse ($pendingRegistrations as $item)
                        <div class="d-flex align-items-center gap-3 py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                            <span class="avatar">{{ mb_strtoupper(mb_substr($item->name, 0, 1)) }}</span>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ $item->name }}</div>
                                <small class="text-muted">{{ $item->email }} &middot; {{ $item->created_at->diffForHumans() }}</small>
                            </div>
                            <a href="{{ route('admin.registrations.show', $item) }}" class="btn btn-sm btn-outline-primary">Tinjau</a>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-check2-circle fs-1 d-block mb-2"></i>
                            Tidak ada pendaftaran yang menunggu.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Kolom kanan: pengumuman --}}
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-megaphone me-2"></i>Pengumuman Terbaru</h6>
                        <a href="{{ route('admin.announcements.index') }}" class="small fw-semibold text-decoration-none">Kelola</a>
                    </div>

                    <div class="d-flex gap-3 small mb-3">
                        <span class="text-muted">Dipublikasikan: <strong class="text-dark">{{ $stats['announcements_published'] }}</strong></span>
                        <span class="text-muted">Draft: <strong class="text-dark">{{ $stats['announcements_draft'] }}</strong></span>
                    </div>

                    @forelse ($latestAnnouncements as $item)
                        <a href="{{ route('admin.announcements.show', $item) }}"
                           class="d-flex align-items-center gap-3 py-2 text-decoration-none text-dark {{ ! $loop->last ? 'border-bottom' : '' }}">
                            @if ($item->image_url)
                                <img src="{{ $item->image_url }}" alt="" class="rounded"
                                     style="width: 56px; height: 42px; object-fit: cover;">
                            @else
                                <span class="rounded bg-light d-inline-flex align-items-center justify-content-center text-muted"
                                      style="width: 56px; height: 42px;">
                                    <i class="bi bi-image"></i>
                                </span>
                            @endif
                            <div class="flex-grow-1">
                                <div class="fw-semibold small">{{ str($item->title)->limit(40) }}</div>
                                <small class="text-muted">{{ $item->created_at->translatedFormat('d M Y') }}</small>
                            </div>
                            <x-status-badge :status="$item->status" />
                        </a>
                    @empty
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-megaphone fs-1 d-block mb-2"></i>
                            Belum ada pengumuman.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
