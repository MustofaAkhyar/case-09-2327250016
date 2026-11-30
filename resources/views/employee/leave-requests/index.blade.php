@extends('layouts.app')

@section('title', 'Riwayat Cuti')
@section('page_title', 'Riwayat Pengajuan Cuti')

@section('content')
    @php
        $tabs = [
            'semua' => ['Semua', $counts->sum()],
            'pending' => ['Menunggu', $counts['pending'] ?? 0],
            'approved' => ['Disetujui', $counts['approved'] ?? 0],
            'rejected' => ['Ditolak', $counts['rejected'] ?? 0],
        ];
    @endphp

    <div class="card">
        <div class="card-body">

            <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-3">
                <ul class="nav nav-pills gap-1 flex-wrap">
                    @foreach ($tabs as $key => [$label, $total])
                        <li class="nav-item">
                            <a href="{{ route('employee.leave-requests.index', ['status' => $key]) }}"
                               class="nav-link {{ $status === $key ? 'active bg-gradient-primary' : 'text-secondary bg-light' }}">
                                {{ $label }}
                                <span class="badge {{ $status === $key ? 'text-bg-light' : 'text-bg-secondary' }} ms-1">{{ $total }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>

                <a href="{{ route('employee.leave-requests.create') }}" class="btn btn-gradient text-nowrap">
                    <i class="bi bi-plus-lg me-1"></i> Ajukan Cuti
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Jenis Cuti</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Mulai</th>
                            <th>Selesai</th>
                            <th>Alasan</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($leaveRequests as $item)
                            <tr>
                                <td>{{ $leaveRequests->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $item->leave_type_label }}</td>
                                <td>{{ $item->created_at->translatedFormat('d M Y') }}</td>
                                <td>{{ $item->start_date->translatedFormat('d M Y') }}</td>
                                <td>{{ $item->end_date->translatedFormat('d M Y') }}</td>
                                <td>{{ str($item->reason)->limit(40) }}</td>
                                <td>
                                    <x-status-badge :status="$item->status" />
                                    @if ($item->isRejected() && $item->admin_note)
                                        <div class="small text-danger mt-1">
                                            Catatan: {{ str($item->admin_note)->limit(40) }}
                                        </div>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('employee.leave-requests.show', $item) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">
                                    <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>
                                    Belum ada pengajuan cuti.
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
