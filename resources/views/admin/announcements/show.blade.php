@extends('layouts.app')

@section('title', 'Detail Pengumuman')
@section('page_title', 'Detail Pengumuman')

@section('content')
    <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>

    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="card">
                @if ($announcement->image_url)
                    <img src="{{ $announcement->image_url }}" alt="{{ $announcement->title }}"
                         class="w-100" style="max-height: 360px; object-fit: cover; border-radius: 1rem 1rem 0 0;">
                @endif

                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                        <h4 class="fw-bold mb-0">{{ $announcement->title }}</h4>
                        <x-status-badge :status="$announcement->status" />
                    </div>

                    <div class="text-muted small mb-4">
                        <i class="bi bi-person me-1"></i> {{ $announcement->creator->name }}
                        <span class="mx-2">|</span>
                        <i class="bi bi-calendar-event me-1"></i>
                        {{ $announcement->published_at ? $announcement->published_at->translatedFormat('d F Y, H:i') . ' WIB' : 'Belum dipublikasikan' }}
                    </div>

                    <div style="white-space: pre-line;">{{ $announcement->content }}</div>

                    @if ($announcement->video_embed_url)
                        <div class="ratio ratio-16x9 mt-4">
                            <iframe src="{{ $announcement->video_embed_url }}" title="Video pengumuman"
                                    allowfullscreen loading="lazy"
                                    class="rounded border-0"></iframe>
                        </div>
                    @endif

                    <hr class="my-4">
                    <a href="{{ route('admin.announcements.edit', $announcement) }}" class="btn btn-outline-warning">
                        <i class="bi bi-pencil-square me-1"></i> Ubah
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
