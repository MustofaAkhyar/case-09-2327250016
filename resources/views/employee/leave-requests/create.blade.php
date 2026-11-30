@extends('layouts.app')

@section('title', 'Ajukan Cuti')
@section('page_title', 'Pengajuan Cuti')

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1">Formulir Pengajuan Cuti</h5>
                    <p class="text-muted mb-4">Isi data berikut. Pengajuan akan diverifikasi oleh admin.</p>

                    <form method="POST" action="{{ route('employee.leave-requests.store') }}" novalidate>
                        @csrf

                        {{-- Jenis cuti --}}
                        <div class="mb-3">
                            <label for="leave_type" class="form-label fw-semibold">Jenis Cuti <span class="text-danger">*</span></label>
                            <select id="leave_type" name="leave_type"
                                    class="form-select @error('leave_type') is-invalid @enderror" required>
                                <option value="" disabled {{ old('leave_type') ? '' : 'selected' }}>Pilih jenis cuti</option>
                                @foreach ($leaveTypes as $key => $label)
                                    <option value="{{ $key }}" {{ old('leave_type') === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('leave_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tanggal --}}
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="start_date" class="form-label fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" id="start_date" name="start_date"
                                       class="form-control @error('start_date') is-invalid @enderror"
                                       value="{{ old('start_date') }}" min="{{ now()->toDateString() }}" required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="end_date" class="form-label fw-semibold">Tanggal Selesai <span class="text-danger">*</span></label>
                                <input type="date" id="end_date" name="end_date"
                                       class="form-control @error('end_date') is-invalid @enderror"
                                       value="{{ old('end_date') }}" min="{{ now()->toDateString() }}" required>
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div id="durationInfo" class="alert alert-info py-2 d-none" role="status"></div>

                        {{-- Alasan --}}
                        <div class="mb-4">
                            <label for="reason" class="form-label fw-semibold">Alasan Cuti <span class="text-danger">*</span></label>
                            <textarea id="reason" name="reason" rows="5"
                                      class="form-control @error('reason') is-invalid @enderror"
                                      placeholder="Jelaskan alasan pengajuan cuti (minimal 10 karakter)"
                                      required>{{ old('reason') }}</textarea>
                            @error('reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-gradient px-4">
                                <i class="bi bi-send me-1"></i> Kirim Pengajuan
                            </button>
                            <a href="{{ route('employee.leave-requests.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const startInput = document.getElementById('start_date');
        const endInput = document.getElementById('end_date');
        const durationInfo = document.getElementById('durationInfo');

        // Tanggal selesai tidak boleh sebelum tanggal mulai, dan tampilkan lama cuti
        function updateDuration() {
            if (startInput.value) {
                endInput.min = startInput.value;
            }

            if (startInput.value && endInput.value) {
                const days = Math.round((new Date(endInput.value) - new Date(startInput.value)) / 86400000) + 1;

                if (days > 0) {
                    durationInfo.textContent = 'Lama cuti: ' + days + ' hari kalender.';
                    durationInfo.classList.remove('d-none');
                    return;
                }
            }

            durationInfo.classList.add('d-none');
        }

        startInput.addEventListener('change', updateDuration);
        endInput.addEventListener('change', updateDuration);
        updateDuration();
    </script>
@endpush
