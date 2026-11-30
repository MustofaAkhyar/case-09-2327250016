@extends('layouts.app')

@section('title', 'Detail Pengajuan Cuti')
@section('page_title', 'Detail Pengajuan Cuti')

@section('content')
    <a href="{{ route('employee.leave-requests.index') }}" class="btn btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat
    </a>

    <div class="row g-4">

        {{-- Data pengajuan --}}
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                        <div>
                            <h5 class="fw-bold mb-1">{{ $leaveRequest->leave_type_label }}</h5>
                            <span class="text-muted small">
                                Diajukan pada {{ $leaveRequest->created_at->translatedFormat('d F Y, H:i') }} WIB
                            </span>
                        </div>
                        <x-status-badge :status="$leaveRequest->status" class="fs-6" />
                    </div>

                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted fw-normal">Jenis Cuti</dt>
                        <dd class="col-sm-8">{{ $leaveRequest->leave_type_label }}</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Tanggal Mulai</dt>
                        <dd class="col-sm-8">{{ $leaveRequest->start_date->translatedFormat('l, d F Y') }}</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Tanggal Selesai</dt>
                        <dd class="col-sm-8">{{ $leaveRequest->end_date->translatedFormat('l, d F Y') }}</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Lama Cuti</dt>
                        <dd class="col-sm-8">{{ $leaveRequest->duration_days }} hari kalender</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Alasan</dt>
                        <dd class="col-sm-8 mb-0" style="white-space: pre-line;">{{ $leaveRequest->reason }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Hasil verifikasi --}}
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-clipboard-check me-1"></i> Hasil Verifikasi</h6>

                    @if ($leaveRequest->isPending())

                        <div class="alert alert-warning mb-0">
                            <i class="bi bi-hourglass-split me-1"></i>
                            Pengajuan Anda sedang <strong>menunggu verifikasi</strong> dari admin.
                        </div>

                    @else

                        <div class="alert {{ $leaveRequest->isApproved() ? 'alert-success' : 'alert-danger' }}">
                            @if ($leaveRequest->isApproved())
                                <i class="bi bi-patch-check-fill me-1"></i> Pengajuan Anda <strong>disetujui</strong>.
                            @else
                                <i class="bi bi-x-octagon-fill me-1"></i> Pengajuan Anda <strong>ditolak</strong>.
                            @endif
                        </div>

                        <dl class="row mb-0 small">
                            <dt class="col-5 text-muted fw-normal">Diverifikasi oleh</dt>
                            <dd class="col-7">{{ $leaveRequest->reviewer?->name ?? 'Admin' }}</dd>

                            <dt class="col-5 text-muted fw-normal">Waktu verifikasi</dt>
                            <dd class="col-7">
                                {{ $leaveRequest->reviewed_at?->translatedFormat('d F Y, H:i') }} WIB
                            </dd>

                            <dt class="col-5 text-muted fw-normal">Catatan admin</dt>
                            <dd class="col-7 mb-0" style="white-space: pre-line;">{{ $leaveRequest->admin_note ?: 'Tidak ada catatan.' }}</dd>
                        </dl>

                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
