@extends('layouts.app')

@section('title', $announcement->title)
@section('page_title', 'Detail Pengumuman')

@section('content')
    <a href="{{ route('employee.announcements.index') }}" class="btn btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>

    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="card overflow-hidden">
                @if ($announcement->image_url)
                    <img src="{{ $announcement->image_url }}" alt="{{ $announcement->title }}"
                         class="w-100" style="max-height: 360px; object-fit: cover;">
                @endif

                <div class="card-body p-4">
                    <h4 class="fw-bold mb-2">{{ $announcement->title }}</h4>

                    <div class="text-muted small mb-4">
                        <i class="bi bi-person me-1"></i> {{ $announcement->creator->name }}
                        <span class="mx-2">|</span>
                        <i class="bi bi-calendar-event me-1"></i>
                        {{ $announcement->published_at?->translatedFormat('d F Y, H:i') }} WIB
                    </div>

                    <div style="white-space: pre-line;">{{ $announcement->content }}</div>

                    @if ($announcement->video_embed_url)
                        <div class="ratio ratio-16x9 mt-4">
                            <iframe src="{{ $announcement->video_embed_url }}" title="Video pengumuman"
                                    allowfullscreen loading="lazy" class="rounded border-0"></iframe>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
