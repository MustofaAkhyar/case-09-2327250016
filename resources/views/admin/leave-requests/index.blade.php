@extends('layouts.app')

@section('title', 'Verifikasi Cuti')
@section('page_title', 'Verifikasi Pengajuan Cuti')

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

            {{-- Tab status dan pencarian --}}
            <div class="d-flex flex-column flex-xl-row justify-content-between gap-3 mb-3">
                <ul class="nav nav-pills gap-1 flex-wrap">
                    @foreach ($tabs as $key => [$label, $total])
                        <li class="nav-item">
                            <a href="{{ route('admin.leave-requests.index', array_filter(['status' => $key, 'q' => $search ?: null, 'type' => $type ?: null])) }}"
                               class="nav-link {{ $status === $key ? 'active bg-gradient-primary' : 'text-secondary bg-light' }}">
                                {{ $label }}
                                <span class="badge {{ $status === $key ? 'text-bg-light' : 'text-bg-secondary' }} ms-1">{{ $total }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>

                <form method="GET" action="{{ route('admin.leave-requests.index') }}" class="d-flex flex-column flex-sm-row gap-2">
                    <input type="hidden" name="status" value="{{ $status }}">

                    <select name="type" class="form-select" aria-label="Filter jenis cuti">
                        <option value="">Semua jenis cuti</option>
                        @foreach ($leaveTypes as $key => $label)
                            <option value="{{ $key }}" {{ $type === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>

                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" value="{{ $search }}" class="form-control"
                               placeholder="Cari nama atau email">
                    </div>

                    <button type="submit" class="btn btn-gradient">Cari</button>
                    @if ($search !== '' || $type !== '')
                        <a href="{{ route('admin.leave-requests.index', ['status' => $status]) }}"
                           class="btn btn-outline-secondary">Reset</a>
                    @endif
                </form>
            </div>

            {{-- Tabel pengajuan --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Karyawan</th>
                            <th>Jenis Cuti</th>
                            <th>Periode</th>
                            <th>Tgl Pengajuan</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($leaveRequests as $item)
                            <tr>
                                <td>{{ $leaveRequests->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $item->user->name }}</div>
                                    <small class="text-muted">{{ $item->user->email }}</small>
                                </td>
                                <td>{{ $item->leave_type_label }}</td>
                                <td>
                                    {{ $item->start_date->translatedFormat('d M Y') }}
                                    &ndash;
                                    {{ $item->end_date->translatedFormat('d M Y') }}
                                    <div><small class="text-muted">{{ $item->duration_days }} hari</small></div>
                                </td>
                                <td>{{ $item->created_at->translatedFormat('d M Y, H:i') }}</td>
                                <td><x-status-badge :status="$item->status" /></td>
                                <td class="text-end">
                                    <a href="{{ route('admin.leave-requests.show', $item) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i> {{ $item->isPending() ? 'Tinjau' : 'Detail' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Tidak ada data pengajuan cuti.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $leaveRequests->links() }}
            </div>
        </div>
    </div>
@endsection
