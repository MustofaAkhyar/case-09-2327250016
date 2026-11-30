@extends('layouts.app')

@section('title', 'Ubah Pengumuman')
@section('page_title', 'Ubah Pengumuman')

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-body p-4">
                    @include('admin.announcements._form', [
                        'action' => route('admin.announcements.update', $announcement),
                        'method' => 'PUT',
                        'announcement' => $announcement,
                    ])
                </div>
            </div>
        </div>
    </div>
@endsection
