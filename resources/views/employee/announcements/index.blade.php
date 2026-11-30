@extends('layouts.app')

@section('title', 'Pengumuman')
@section('page_title', 'Pengumuman')

@section('content')
    @if ($announcements->isEmpty())
        <div class="card">
            <div class="card-body text-center text-muted py-5">
                <i class="bi bi-megaphone fs-1 d-block mb-2"></i>
                Belum ada pengumuman.
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach ($announcements as $item)
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 overflow-hidden">
                        @if ($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}"
                                 class="w-100" style="height: 180px; object-fit: cover;">
                        @else
                            <div class="bg-gradient-primary d-flex align-items-center justify-content-center text-white"
                                 style="height: 180px;">
                                <i class="bi bi-megaphone" style="font-size: 3rem; opacity: .5;"></i>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <div class="text-muted small mb-2">
                                <i class="bi bi-calendar-event me-1"></i>
                                {{ $item->published_at?->translatedFormat('d F Y') }}
                                @if ($item->video_url)
                                    <span class="ms-2"><i class="bi bi-play-btn me-1"></i>Video</span>
                                @endif
                            </div>
                            <h6 class="fw-bold">{{ $item->title }}</h6>
                            <p class="text-muted small flex-grow-1">{{ str($item->content)->limit(120) }}</p>
                            <a href="{{ route('employee.announcements.show', $item) }}"
                               class="btn btn-outline-primary btn-sm align-self-start">
                                Baca selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $announcements->links() }}
        </div>
    @endif
@endsection
