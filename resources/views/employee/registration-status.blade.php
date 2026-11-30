@extends('layouts.app')

@section('title', 'Status Pendaftaran')
@section('page_title', 'Status Pendaftaran')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body p-4 p-md-5 text-center">

                    @if ($user->isApproved())
                        <i class="bi bi-patch-check-fill text-success" style="font-size: 4rem;"></i>
                        <h4 class="fw-bold mt-3">Pendaftaran Disetujui</h4>
                        <p class="text-muted">Akun Anda sudah diverifikasi oleh admin. Anda dapat menggunakan seluruh fitur aplikasi.</p>
                        <a href="{{ route('employee.dashboard') }}" class="btn btn-gradient px-4">
                            <i class="bi bi-speedometer2 me-1"></i> Ke Dashboard
                        </a>

                    @elseif ($user->isRejected())
                        <i class="bi bi-x-octagon-fill text-danger" style="font-size: 4rem;"></i>
                        <h4 class="fw-bold mt-3">Pendaftaran Ditolak</h4>
                        <p class="text-muted">Mohon maaf, pendaftaran akun Anda belum dapat disetujui.</p>
                        <div class="alert alert-danger text-start mt-4 mb-0">
                            <div class="fw-semibold mb-1">Catatan dari admin:</div>
                            {{ $user->registration_note ?: 'Tidak ada catatan yang diberikan.' }}
                        </div>

                    @else
                        <i class="bi bi-hourglass-split text-warning" style="font-size: 4rem;"></i>
                        <h4 class="fw-bold mt-3">Menunggu Verifikasi</h4>
                        <p class="text-muted mb-0">Pendaftaran Anda sedang diperiksa oleh admin. Silakan cek kembali halaman ini secara berkala.</p>
                    @endif

                </div>
            </div>

            <div class="card mt-4">
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Data Pendaftaran</h6>
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted fw-normal">Nama</dt>
                        <dd class="col-sm-8">{{ $user->name }}</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Email</dt>
                        <dd class="col-sm-8">{{ $user->email }}</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Tanggal Mendaftar</dt>
                        <dd class="col-sm-8">{{ $user->created_at->translatedFormat('d F Y, H:i') }} WIB</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Status</dt>
                        <dd class="col-sm-8 mb-0">
                            @if ($user->isApproved())
                                <span class="badge text-bg-success">Disetujui</span>
                            @elseif ($user->isRejected())
                                <span class="badge text-bg-danger">Ditolak</span>
                            @else
                                <span class="badge text-bg-warning">Menunggu verifikasi</span>
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
