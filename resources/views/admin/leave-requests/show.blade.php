@extends('layouts.app')

@section('title', 'Detail Pengajuan Cuti')
@section('page_title', 'Detail Pengajuan Cuti')

@section('content')
    <a href="{{ route('admin.leave-requests.index') }}" class="btn btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>

    <div class="row g-4">

        {{-- Kolom kiri: data pengajuan --}}
        <div class="col-lg-7">
            <div class="card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <span class="avatar" style="width: 52px; height: 52px; font-size: 1.3rem;">
                                {{ mb_strtoupper(mb_substr($leaveRequest->user->name, 0, 1)) }}
                            </span>
                            <div>
                                <h5 class="fw-bold mb-0">{{ $leaveRequest->user->name }}</h5>
                                <span class="text-muted small">{{ $leaveRequest->user->email }}</span>
                            </div>
                        </div>
                        <x-status-badge :status="$leaveRequest->status" class="fs-6" />
                    </div>

                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted fw-normal">Jenis Cuti</dt>
                        <dd class="col-sm-8">{{ $leaveRequest->leave_type_label }}</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Tanggal Pengajuan</dt>
                        <dd class="col-sm-8">{{ $leaveRequest->created_at->translatedFormat('d F Y, H:i') }} WIB</dd>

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

            {{-- Pengajuan lain milik karyawan yang sama --}}
            <div class="card">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-clock-history me-2"></i>Pengajuan Lain dari Karyawan Ini</h6>

                    @forelse ($otherRequests as $other)
                        <div class="d-flex justify-content-between align-items-center gap-3 py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                            <div>
                                <a href="{{ route('admin.leave-requests.show', $other) }}" class="fw-semibold text-decoration-none">
                                    {{ $other->leave_type_label }}
                                </a>
                                <div class="small text-muted">
                                    {{ $other->start_date->translatedFormat('d M Y') }}
                                    &ndash;
                                    {{ $other->end_date->translatedFormat('d M Y') }}
                                </div>
                            </div>
                            <x-status-badge :status="$other->status" />
                        </div>
                    @empty
                        <p class="text-muted mb-0">Tidak ada pengajuan lain.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Kolom kanan: verifikasi --}}
        <div class="col-lg-5">
            <div class="card">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-clipboard-check me-1"></i> Verifikasi Pengajuan</h6>

                    @if ($leaveRequest->isPending())

                        <form method="POST" action="{{ route('admin.leave-requests.approve', $leaveRequest) }}" novalidate>
                            @csrf

                            <label for="admin_note" class="form-label fw-semibold">Catatan Verifikasi</label>
                            <textarea id="admin_note" name="admin_note" rows="5"
                                      class="form-control @error('admin_note') is-invalid @enderror"
                                      placeholder="Wajib diisi jika menolak, opsional jika menyetujui">{{ old('admin_note') }}</textarea>
                            @error('admin_note')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Catatan akan dilihat oleh karyawan.</div>

                            <div class="d-grid gap-2 mt-3">
                                <button type="submit" class="btn btn-success py-2"
                                        onclick="return confirm('Terima pengajuan cuti ini?');">
                                    <i class="bi bi-check-circle me-1"></i> Terima Pengajuan
                                </button>

                                {{-- Tombol ini mengirim form ke route penolakan --}}
                                <button type="submit" class="btn btn-outline-danger py-2"
                                        formaction="{{ route('admin.leave-requests.reject', $leaveRequest) }}"
                                        onclick="return confirm('Tolak pengajuan cuti ini?');">
                                    <i class="bi bi-x-circle me-1"></i> Tolak Pengajuan
                                </button>
                            </div>
                        </form>

                    @else

                        <div class="alert {{ $leaveRequest->isApproved() ? 'alert-success' : 'alert-danger' }}">
                            @if ($leaveRequest->isApproved())
                                <i class="bi bi-patch-check-fill me-1"></i> Pengajuan ini sudah <strong>diterima</strong>.
                            @else
                                <i class="bi bi-x-octagon-fill me-1"></i> Pengajuan ini sudah <strong>ditolak</strong>.
                            @endif
                        </div>

                        <dl class="row mb-0 small">
                            <dt class="col-5 text-muted fw-normal">Diverifikasi oleh</dt>
                            <dd class="col-7">{{ $leaveRequest->reviewer?->name ?? 'Admin (akun sudah dihapus)' }}</dd>

                            <dt class="col-5 text-muted fw-normal">Waktu verifikasi</dt>
                            <dd class="col-7">{{ $leaveRequest->reviewed_at?->translatedFormat('d F Y, H:i') }} WIB</dd>

                            <dt class="col-5 text-muted fw-normal">Catatan</dt>
                            <dd class="col-7 mb-0" style="white-space: pre-line;">{{ $leaveRequest->admin_note ?: 'Tidak ada catatan.' }}</dd>
                        </dl>

                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
