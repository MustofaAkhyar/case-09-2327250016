@extends('layouts.app')

@section('title', 'Verifikasi Pendaftaran')
@section('page_title', 'Verifikasi Pendaftaran')

@section('content')
    @php
        $tabs = [
            'pending' => ['Menunggu', $counts['pending'] ?? 0],
            'approved' => ['Disetujui', $counts['approved'] ?? 0],
            'rejected' => ['Ditolak', $counts['rejected'] ?? 0],
            'semua' => ['Semua', $counts->sum()],
        ];
    @endphp

    <div class="card">
        <div class="card-body">

            {{-- Tab filter dan pencarian --}}
            <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-3">
                <ul class="nav nav-pills gap-1 flex-wrap">
                    @foreach ($tabs as $key => [$label, $total])
                        <li class="nav-item">
                            <a href="{{ route('admin.registrations.index', ['status' => $key, 'q' => $search ?: null]) }}"
                               class="nav-link {{ $status === $key ? 'active bg-gradient-primary' : 'text-secondary bg-light' }}">
                                {{ $label }}
                                <span class="badge {{ $status === $key ? 'text-bg-light' : 'text-bg-secondary' }} ms-1">{{ $total }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>

                <form method="GET" action="{{ route('admin.registrations.index') }}" class="d-flex gap-2">
                    <input type="hidden" name="status" value="{{ $status }}">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" value="{{ $search }}" class="form-control"
                               placeholder="Cari nama atau email">
                    </div>
                    <button type="submit" class="btn btn-gradient">Cari</button>
                    @if ($search !== '')
                        <a href="{{ route('admin.registrations.index', ['status' => $status]) }}"
                           class="btn btn-outline-secondary">Reset</a>
                    @endif
                </form>
            </div>

            {{-- Tabel pendaftar --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($registrations as $item)
                            <tr>
                                <td>{{ $registrations->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $item->name }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->created_at->translatedFormat('d M Y, H:i') }}</td>
                                <td><x-status-badge :status="$item->registration_status" /></td>
                                <td class="text-end">
                                    <a href="{{ route('admin.registrations.show', $item) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Tidak ada data pendaftaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $registrations->links() }}
            </div>
        </div>
    </div>
@endsection
