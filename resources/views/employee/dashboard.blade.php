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
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div>
                <h4 class="fw-bold mb-1">Halo, {{ $user->name }}!</h4>
                <p class="mb-0 opacity-75">Selamat datang kembali di Sistem Informasi Pengajuan Cuti Karyawan.</p>
            </div>
            <div class="text-md-end">
                <div class="fw-semibold">{{ now()->translatedFormat('l, d F Y') }}</div>
                <small class="opacity-75">Waktu Indonesia Barat (WIB)</small>
            </div>
        </div>
    </div>

    {{-- Kartu statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="stat-card bg-gradient-primary d-flex justify-content-between align-items-center h-100">
                <div>
                    <div class="stat-label">Pengumuman Aktif</div>
                    <div class="stat-value">{{ $stats['published_total'] }}</div>
                </div>
                <i class="bi bi-megaphone stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card bg-gradient-secondary d-flex justify-content-between align-items-center h-100">
                <div>
                    <div class="stat-label">Baru (7 Hari)</div>
                    <div class="stat-value">{{ $stats['new_this_week'] }}</div>
                </div>
                <i class="bi bi-stars stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card bg-gradient-teal d-flex justify-content-between align-items-center h-100">
                <div>
                    <div class="stat-label">Hari Bergabung</div>
                    <div class="stat-value">{{ $stats['days_registered'] }}</div>
                </div>
                <i class="bi bi-calendar2-check stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card bg-gradient-primary d-flex justify-content-between align-items-center h-100">
                <div>
                    <div class="stat-label">Status Akun</div>
                    <div class="stat-value fs-4">Aktif</div>
                </div>
                <i class="bi bi-patch-check stat-icon"></i>
            </div>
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

        {{-- Kolom kanan: informasi --}}
        <div class="col-lg-4">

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
