@extends('layouts.app')

@section('title', 'Buat Pengaduan Baru')
@section('page_title', 'Buat Pengaduan Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="mb-3">
            <a href="{{ route('pelapor.dashboard') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
            </a>
        </div>

        <div class="card rounded-3 shadow-sm border-0">
            <div class="card-header bg-white border-bottom py-3">
                <h2 class="h5 fw-bold text-civic mb-1">Formulir Pengaduan Fasilitas &amp; Layanan</h2>
                <p class="text-muted small mb-0">Isi informasi kendala secara lengkap agar petugas dapat segera menindaklanjuti laporan Anda.</p>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('pelapor.complaints.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="category_id" class="form-label fw-semibold small">Kategori Aduan <span class="text-danger">*</span></label>
                        <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                            <option value="">-- Pilih Kategori Aduan --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold small">Judul Pengaduan <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('title') is-invalid @enderror"
                               id="title"
                               name="title"
                               value="{{ old('title') }}"
                               placeholder="Contoh: Proyektor Ruang Kelas Tidak Menyala"
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label fw-semibold small">Lokasi Kejadian <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('location') is-invalid @enderror"
                               id="location"
                               name="location"
                               value="{{ old('location') }}"
                               placeholder="Contoh: Gedung B Lantai 3 Ruang 304"
                               required>
                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold small">Deskripsi Detail <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  id="description"
                                  name="description"
                                  rows="5"
                                  placeholder="Jelaskan kronologi atau kondisi kerusakan secara rinci..."
                                  required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="attachment" class="form-label fw-semibold small">Foto Lampiran Bukti (Opsional)</label>
                        <input type="file"
                               class="form-control @error('attachment') is-invalid @enderror"
                               id="attachment"
                               name="attachment"
                               accept=".jpg,.jpeg,.png">
                        <div class="form-text">Format yang diperbolehkan: JPG, JPEG, atau PNG (maksimal 2 MB).</div>
                        @error('attachment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div id="attachmentPreviewWrap" class="mt-3 d-none">
                            <div class="small text-muted mb-1">Pratinjau Lampiran:</div>
                            <img id="attachmentPreview" src="" alt="Pratinjau Foto" class="img-fluid rounded-3 border" style="max-height: 220px;">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('pelapor.dashboard') }}" class="btn btn-outline-secondary px-4">Batal</a>
                        <button type="submit" class="btn btn-civic px-4 fw-semibold">
                            <i class="bi bi-send me-1"></i> Kirim Pengaduan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('attachment');
        const wrap = document.getElementById('attachmentPreviewWrap');
        const preview = document.getElementById('attachmentPreview');

        if (input && wrap && preview) {
            input.addEventListener('change', function (event) {
                const file = event.target.files && event.target.files[0];
                if (!file) {
                    wrap.classList.add('d-none');
                    preview.src = '';
                    return;
                }
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    wrap.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            });
        }
    });
</script>
@endpush
