@extends('layouts.app')

@section('title', 'Dashboard Karyawan')
@section('page_title', 'Dashboard Karyawan')

@section('content')
    @php
        $featured = $announcements->first();
        $others = $announcements->skip(1);
    @endphp

    {{-- Hero --}}
    <div class="page-hero mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h4 class="fw-bold mb-1">Halo, {{ $user->name }}!</h4>
                <p class="mb-0 opacity-75">
                    {{ now()->translatedFormat('l, d F Y') }} &middot; Selamat datang kembali di Sistem Informasi Pengajuan Cuti Karyawan.
                </p>
            </div>
            <a href="{{ route('employee.leave-requests.create') }}" class="btn btn-light fw-semibold text-nowrap">
                <i class="bi bi-calendar-plus me-1"></i> Ajukan Cuti
            </a>
        </div>
    </div>

    {{-- Ringkasan pengajuan cuti --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <a href="{{ route('employee.leave-requests.index') }}" class="text-decoration-none">
                <div class="stat-card bg-gradient-primary d-flex justify-content-between align-items-center h-100">
                    <div>
                        <div class="stat-label">Total Pengajuan</div>
                        <div class="stat-value">{{ $leaveStats['total'] }}</div>
                    </div>
                    <i class="bi bi-calendar-week stat-icon"></i>
                </div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('employee.leave-requests.index', ['status' => 'pending']) }}" class="text-decoration-none">
                <div class="stat-card bg-gradient-secondary d-flex justify-content-between align-items-center h-100">
                    <div>
                        <div class="stat-label">Menunggu</div>
                        <div class="stat-value">{{ $leaveStats['pending'] }}</div>
                    </div>
                    <i class="bi bi-hourglass-split stat-icon"></i>
                </div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('employee.leave-requests.index', ['status' => 'approved']) }}" class="text-decoration-none">
                <div class="stat-card bg-gradient-teal d-flex justify-content-between align-items-center h-100">
                    <div>
                        <div class="stat-label">Disetujui</div>
                        <div class="stat-value">{{ $leaveStats['approved'] }}</div>
                    </div>
                    <i class="bi bi-check-circle stat-icon"></i>
                </div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('employee.leave-requests.index', ['status' => 'rejected']) }}" class="text-decoration-none">
                <div class="stat-card d-flex justify-content-between align-items-center h-100"
                     style="background: linear-gradient(135deg, #be123c 0%, #f43f5e 100%);">
                    <div>
                        <div class="stat-label">Ditolak</div>
                        <div class="stat-value">{{ $leaveStats['rejected'] }}</div>
                    </div>
                    <i class="bi bi-x-circle stat-icon"></i>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-4">

        {{-- Kolom kiri: pengumuman --}}
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-megaphone me-2"></i>Pengumuman Terbaru</h5>
                <a href="{{ route('employee.announcements.index') }}" class="small fw-semibold text-decoration-none">
                    Lihat semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            @if ($featured)
                {{-- Pengumuman utama --}}
                <div class="card mb-4 overflow-hidden">
                    @if ($featured->image_url)
                        <img src="{{ $featured->image_url }}" alt="{{ $featured->title }}"
                             class="w-100" style="max-height: 320px; object-fit: cover;">
                    @endif

                    <div class="card-body p-4">
                        <span class="badge text-bg-primary mb-2">Terbaru</span>
                        <h5 class="fw-bold">{{ $featured->title }}</h5>
                        <div class="text-muted small mb-3">
                            <i class="bi bi-calendar-event me-1"></i>
                            {{ $featured->published_at?->translatedFormat('d F Y, H:i') }} WIB
                        </div>

                        <p class="mb-3">{{ str($featured->content)->limit(260) }}</p>

                        @if ($featured->video_embed_url)
                            <div class="ratio ratio-16x9 mb-3">
                                <iframe src="{{ $featured->video_embed_url }}" title="Video pengumuman"
                                        allowfullscreen loading="lazy" class="rounded border-0"></iframe>
                            </div>
                        @endif

                        <a href="{{ route('employee.announcements.show', $featured) }}" class="btn btn-gradient btn-sm px-3">
                            Baca selengkapnya
                        </a>
                    </div>
                </div>

                {{-- Pengumuman lainnya --}}
                @if ($others->isNotEmpty())
                    <div class="card">
                        <div class="list-group list-group-flush rounded-4">
                            @foreach ($others as $item)
                                <a href="{{ route('employee.announcements.show', $item) }}"
                                   class="list-group-item list-group-item-action d-flex align-items-center gap-3 p-3">
                                    @if ($item->image_url)
                                        <img src="{{ $item->image_url }}" alt="" class="rounded"
                                             style="width: 72px; height: 54px; object-fit: cover;">
                                    @else
                                        <span class="rounded bg-light d-inline-flex align-items-center justify-content-center text-muted"
                                              style="width: 72px; height: 54px;">
                                            <i class="bi bi-image"></i>
                                        </span>
                                    @endif
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold">{{ $item->title }}</div>
                                        <small class="text-muted">
                                            {{ $item->published_at?->translatedFormat('d M Y') }}
                                            @if ($item->video_url)
                                                <i class="bi bi-play-btn ms-2"></i> Video
                                            @endif
                                        </small>
                                    </div>
                                    <i class="bi bi-chevron-right text-muted"></i>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            @else
                <div class="card">
                    <div class="card-body text-center text-muted py-5">
                        <i class="bi bi-megaphone fs-1 d-block mb-2"></i>
                        Belum ada pengumuman.
                    </div>
                </div>
            @endif
        </div>

        {{-- Kolom kanan --}}
        <div class="col-lg-4">

            {{-- Cuti terdekat --}}
            @if ($upcomingLeave)
                <div class="card mb-4 border-start border-4 border-success">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-2 text-success"><i class="bi bi-calendar2-heart me-2"></i>Cuti Terdekat</h6>
                        <div class="fw-semibold">{{ $upcomingLeave->leave_type_label }}</div>
                        <div class="small text-muted">
                            {{ $upcomingLeave->start_date->translatedFormat('d M Y') }}
                            &ndash;
                            {{ $upcomingLeave->end_date->translatedFormat('d M Y') }}
                            ({{ $upcomingLeave->duration_days }} hari)
                        </div>
                    </div>
                </div>
            @endif

            {{-- Pengajuan terbaru --}}
            <div class="card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2"></i>Pengajuan Terbaru</h6>
                        <a href="{{ route('employee.leave-requests.index') }}" class="small fw-semibold text-decoration-none">Riwayat</a>
                    </div>

                    @forelse ($recentLeaveRequests as $item)
                        <a href="{{ route('employee.leave-requests.show', $item) }}"
                           class="d-flex justify-content-between align-items-center gap-2 py-2 text-decoration-none text-dark {{ ! $loop->last ? 'border-bottom' : '' }}">
                            <div>
                                <div class="fw-semibold small">{{ $item->leave_type_label }}</div>
                                <small class="text-muted">
                                    {{ $item->start_date->translatedFormat('d M') }}
                                    &ndash;
                                    {{ $item->end_date->translatedFormat('d M Y') }}
                                </small>
                            </div>
                            <x-status-badge :status="$item->status" />
                        </a>
                    @empty
                        <div class="text-center text-muted py-3">
                            <i class="bi bi-calendar-x fs-2 d-block mb-1"></i>
                            <small>Belum ada pengajuan cuti.</small>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Informasi akun --}}
            <div class="card mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-person-badge me-2"></i>Informasi Akun</h6>
                    <dl class="row mb-0 small">
                        <dt class="col-5 text-muted fw-normal">Nama</dt>
                        <dd class="col-7">{{ $user->name }}</dd>

                        <dt class="col-5 text-muted fw-normal">Email</dt>
                        <dd class="col-7 text-break">{{ $user->email }}</dd>

                        <dt class="col-5 text-muted fw-normal">Peran</dt>
                        <dd class="col-7">Karyawan</dd>

                        <dt class="col-5 text-muted fw-normal">Status</dt>
                        <dd class="col-7"><x-status-badge :status="$user->registration_status" /></dd>

                        <dt class="col-5 text-muted fw-normal">Terdaftar</dt>
                        <dd class="col-7 mb-0">{{ $user->created_at->translatedFormat('d F Y') }}</dd>
                    </dl>
                </div>
            </div>

            {{-- Informasi kepegawaian --}}
            <div class="card">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Informasi Kepegawaian</h6>
                    <ul class="list-unstyled small mb-0">
                        <li class="d-flex gap-2 mb-3">
                            <i class="bi bi-megaphone text-primary"></i>
                            <span>Pengumuman resmi kepegawaian disampaikan melalui dashboard ini.</span>
                        </li>
                        <li class="d-flex gap-2 mb-3">
                            <i class="bi bi-send-check text-primary"></i>
                            <span>Pengajuan cuti dilakukan melalui aplikasi dan diverifikasi oleh admin.</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="bi bi-headset text-primary"></i>
                            <span>Jika ada kesalahan data akun, silakan hubungi admin atau bagian kepegawaian.</span>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
@endsection
