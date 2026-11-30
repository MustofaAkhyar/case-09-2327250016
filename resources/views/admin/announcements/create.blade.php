@extends('layouts.app')

@section('title', 'Tambah Pengumuman')
@section('page_title', 'Tambah Pengumuman')

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-body p-4">
                    @include('admin.announcements._form', [
                        'action' => route('admin.announcements.store'),
                        'method' => 'POST',
                        'announcement' => $announcement,
                    ])
                </div>
            </div>
        </div>
    </div>
@endsection
