@extends('layouts.app')

@section('title', 'Detail Pendaftaran')
@section('page_title', 'Detail Pendaftaran')

@section('content')
    <a href="{{ route('admin.registrations.index') }}" class="btn btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>

    <div class="row g-4">

        {{-- Data pendaftar --}}
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <span class="avatar" style="width: 56px; height: 56px; font-size: 1.4rem;">
                            {{ mb_strtoupper(mb_substr($registration->name, 0, 1)) }}
                        </span>
                        <div>
                            <h5 class="fw-bold mb-0">{{ $registration->name }}</h5>
                            <span class="text-muted">{{ $registration->email }}</span>
                        </div>
                    </div>

                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted fw-normal">Nama</dt>
                        <dd class="col-sm-8">{{ $registration->name }}</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Email</dt>
                        <dd class="col-sm-8">{{ $registration->email }}</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Peran</dt>
                        <dd class="col-sm-8">Karyawan</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Tanggal Daftar</dt>
                        <dd class="col-sm-8">{{ $registration->created_at->translatedFormat('d F Y, H:i') }} WIB</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Status</dt>
                        <dd class="col-sm-8 mb-0"><x-status-badge :status="$registration->registration_status" /></dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Panel verifikasi --}}
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-clipboard-check me-1"></i> Verifikasi Pendaftaran</h6>

                    @if ($registration->isPending())

                        {{-- Setujui --}}
                        <form method="POST" action="{{ route('admin.registrations.approve', $registration) }}"
                              onsubmit="return confirm('Setujui pendaftaran {{ e($registration->name) }}?');">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 py-2">
                                <i class="bi bi-check-circle me-1"></i> Setujui Pendaftaran
                            </button>
                        </form>

                        <div class="text-center text-muted my-3">atau</div>

                        {{-- Tolak --}}
                        <form method="POST" action="{{ route('admin.registrations.reject', $registration) }}"
                              onsubmit="return confirm('Tolak pendaftaran {{ e($registration->name) }}?');" novalidate>
                            @csrf
                            <label for="registration_note" class="form-label fw-semibold">
                                Alasan Penolakan <span class="text-danger">*</span>
                            </label>
                            <textarea id="registration_note" name="registration_note" rows="4"
                                      class="form-control @error('registration_note') is-invalid @enderror"
                                      placeholder="Tuliskan alasan penolakan yang akan dilihat karyawan"
                                      required>{{ old('registration_note') }}</textarea>
                            @error('registration_note')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <button type="submit" class="btn btn-outline-danger w-100 py-2 mt-3">
                                <i class="bi bi-x-circle me-1"></i> Tolak Pendaftaran
                            </button>
                        </form>

                    @elseif ($registration->isApproved())

                        <div class="alert alert-success mb-0">
                            <i class="bi bi-patch-check-fill me-1"></i>
                            Pendaftaran ini sudah <strong>disetujui</strong>. Karyawan dapat menggunakan seluruh fitur aplikasi.
                        </div>

                    @else

                        <div class="alert alert-danger mb-0">
                            <i class="bi bi-x-octagon-fill me-1"></i>
                            Pendaftaran ini sudah <strong>ditolak</strong>.
                            <div class="mt-2 fw-semibold">Alasan penolakan:</div>
                            {{ $registration->registration_note }}
                        </div>

                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
