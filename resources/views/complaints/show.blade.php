@extends('layouts.app')

@section('title', 'Tindak Lanjut ' . $complaint->ticket_number)
@section('page_title', 'Tindak Lanjut Tiket Pengaduan')

@section('content')
<div class="mb-4">
    <a href="{{ route('complaints.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pengaduan
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        @include('complaints.partials.detail-card', ['complaint' => $complaint])

        @component('complaints.partials.responses-card', ['complaint' => $complaint])
            <hr class="my-4">
            <h4 class="h6 fw-bold text-civic mb-3">
                <i class="bi bi-send-check me-1"></i> Kirim Tanggapan Resmi &amp; Bukti Penanganan
            </h4>
            <form action="{{ route('complaints.respond', $complaint) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="message" class="form-label fw-semibold small">Pesan Tanggapan <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('message') is-invalid @enderror"
                              id="message"
                              name="message"
                              rows="3"
                              placeholder="Tuliskan informasi perkembangan atau hasil penanganan untuk pelapor..."
                              required>{{ old('message') }}</textarea>
                    @error('message')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="attachment" class="form-label fw-semibold small">Foto Bukti Penanganan / Perbaikan (Opsional)</label>
                    <input type="file"
                           class="form-control @error('attachment') is-invalid @enderror"
                           id="attachment"
                           name="attachment"
                           accept=".jpg,.jpeg,.png">
                    <div class="form-text">Format: JPG, JPEG, atau PNG (maksimal 2 MB).</div>
                    @error('attachment')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-civic px-4">
                        <i class="bi bi-send me-1"></i> Kirim Tanggapan
                    </button>
                </div>
            </form>
        @endcomponent
    </div>

    <div class="col-lg-4">
        <div class="card rounded-3 shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h3 class="h6 fw-bold text-civic mb-0">
                    <i class="bi bi-arrow-left-right me-1"></i> Ubah Status Tiket
                </h3>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('complaints.status', $complaint) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label for="status" class="form-label fw-semibold small">Status Tiket Baru</label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            @foreach (\App\Models\Complaint::STATUS_META as $key => $meta)
                                <option value="{{ $key }}" {{ old('status', $complaint->status) === $key ? 'selected' : '' }}>
                                    {{ $meta['label'] }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="note" class="form-label fw-semibold small">Catatan Keterangan</label>
                        <textarea class="form-control @error('note') is-invalid @enderror"
                                  id="note"
                                  name="note"
                                  rows="3"
                                  placeholder="Jelaskan alasan atau tindak lanjut perubahan status...">{{ old('note') }}</textarea>
                        @error('note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-civic w-100 fw-semibold">
                        <i class="bi bi-check2-square me-1"></i> Simpan Status
                    </button>
                </form>
            </div>
        </div>

        @include('complaints.partials.timeline-card', ['complaint' => $complaint])
    </div>
</div>
@endsection
