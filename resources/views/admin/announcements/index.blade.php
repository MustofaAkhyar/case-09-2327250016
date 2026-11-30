@extends('layouts.app')

@section('title', 'Pengumuman')
@section('page_title', 'Pengelolaan Pengumuman')

@section('content')
    @php
        $tabs = [
            'semua' => ['Semua', $counts->sum()],
            'published' => ['Dipublikasikan', $counts['published'] ?? 0],
            'draft' => ['Draft', $counts['draft'] ?? 0],
        ];
    @endphp

    <div class="card">
        <div class="card-body">

            <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-3">
                <ul class="nav nav-pills gap-1 flex-wrap">
                    @foreach ($tabs as $key => [$label, $total])
                        <li class="nav-item">
                            <a href="{{ route('admin.announcements.index', ['status' => $key, 'q' => $search ?: null]) }}"
                               class="nav-link {{ $status === $key ? 'active bg-gradient-primary' : 'text-secondary bg-light' }}">
                                {{ $label }}
                                <span class="badge {{ $status === $key ? 'text-bg-light' : 'text-bg-secondary' }} ms-1">{{ $total }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>

                <div class="d-flex flex-column flex-sm-row gap-2">
                    <form method="GET" action="{{ route('admin.announcements.index') }}" class="d-flex gap-2">
                        <input type="hidden" name="status" value="{{ $status }}">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" name="q" value="{{ $search }}" class="form-control"
                                   placeholder="Cari judul">
                        </div>
                        <button type="submit" class="btn btn-outline-primary">Cari</button>
                        @if ($search !== '')
                            <a href="{{ route('admin.announcements.index', ['status' => $status]) }}"
                               class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </form>

                    <a href="{{ route('admin.announcements.create') }}" class="btn btn-gradient text-nowrap">
                        <i class="bi bi-plus-lg me-1"></i> Tambah
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Pengumuman</th>
                            <th>Status</th>
                            <th>Tanggal Publikasi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($announcements as $item)
                            <tr>
                                <td>{{ $announcements->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($item->image_url)
                                            <img src="{{ $item->image_url }}" alt="Gambar pengumuman"
                                                 class="rounded" style="width: 64px; height: 48px; object-fit: cover;">
                                        @else
                                            <span class="rounded bg-light d-inline-flex align-items-center justify-content-center text-muted"
                                                  style="width: 64px; height: 48px;">
                                                <i class="bi bi-image"></i>
                                            </span>
                                        @endif
                                        <div>
                                            <div class="fw-semibold">{{ $item->title }}</div>
                                            @if ($item->video_url)
                                                <small class="text-muted"><i class="bi bi-play-btn me-1"></i>Memuat video</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td><x-status-badge :status="$item->status" /></td>
                                <td>{{ $item->published_at ? $item->published_at->translatedFormat('d M Y, H:i') : '-' }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.announcements.show', $item) }}"
                                       class="btn btn-sm btn-outline-primary" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.announcements.edit', $item) }}"
                                       class="btn btn-sm btn-outline-warning" title="Ubah">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.announcements.destroy', $item) }}"
                                          class="d-inline"
                                          onsubmit="return confirm('Hapus pengumuman ini? Tindakan tidak dapat dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <i class="bi bi-megaphone fs-1 d-block mb-2"></i>
                                    Belum ada pengumuman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $announcements->links() }}
            </div>
        </div>
    </div>
@endsection
