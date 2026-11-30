<form method="POST" action="{{ $action }}" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    {{-- Judul --}}
    <div class="mb-3">
        <label for="title" class="form-label fw-semibold">Judul <span class="text-danger">*</span></label>
        <input type="text" id="title" name="title"
               class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $announcement->title) }}" placeholder="Judul pengumuman" required>
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Isi --}}
    <div class="mb-3">
        <label for="content" class="form-label fw-semibold">Isi Pengumuman <span class="text-danger">*</span></label>
        <textarea id="content" name="content" rows="7"
                  class="form-control @error('content') is-invalid @enderror"
                  placeholder="Tulis isi pengumuman" required>{{ old('content', $announcement->content) }}</textarea>
        @error('content')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Gambar --}}
    <div class="mb-3">
        <label for="image" class="form-label fw-semibold">Gambar</label>

        @if ($announcement->image_url)
            <div class="mb-2">
                <img src="{{ $announcement->image_url }}" alt="Gambar saat ini"
                     class="rounded border" style="max-height: 160px;">
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" name="remove_image" id="remove_image" value="1"
                           {{ old('remove_image') ? 'checked' : '' }}>
                    <label class="form-check-label text-danger" for="remove_image">Hapus gambar ini</label>
                </div>
            </div>
        @endif

        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp"
               class="form-control @error('image') is-invalid @enderror">
        @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            @if ($announcement->image_url) Pilih berkas baru untuk mengganti gambar. @endif
        </div>

        <img id="imagePreview" class="rounded border mt-2 d-none" alt="Pratinjau gambar baru" style="max-height: 160px;">
    </div>

    {{-- Video --}}
    <div class="mb-3">
        <label for="video_url" class="form-label fw-semibold">Tautan Video (YouTube)</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-youtube"></i></span>
            <input type="text" id="video_url" name="video_url"
                   class="form-control @error('video_url') is-invalid @enderror"
                   value="{{ old('video_url', $announcement->video_url) }}"
                   placeholder="https://www.youtube.com/watch?v=...">
            @error('video_url')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-text">Opsional. Gunakan tautan video YouTube.</div>
    </div>

    {{-- Status --}}
    <div class="mb-4">
        <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            @php $currentStatus = old('status', $announcement->status ?: 'draft'); @endphp
            <option value="draft" {{ $currentStatus === 'draft' ? 'selected' : '' }}>Draft (belum tampil untuk karyawan)</option>
            <option value="published" {{ $currentStatus === 'published' ? 'selected' : '' }}>Dipublikasikan (tampil untuk karyawan)</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-gradient px-4">
            <i class="bi bi-save me-1"></i> Simpan
        </button>
        <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>

@push('scripts')
    <script>
        // Pratinjau gambar yang baru dipilih
        document.getElementById('image').addEventListener('change', function () {
            const preview = document.getElementById('imagePreview');
            const file = this.files[0];

            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('d-none');
            } else {
                preview.classList.add('d-none');
            }
        });
    </script>
@endpush
