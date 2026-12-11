@extends('layouts.app')

@section('title', 'Detail Tiket ' . $complaint->ticket_number)
@section('page_title', 'Detail Tiket Pengaduan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <a href="{{ route('pelapor.dashboard') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
    </a>
    <a href="{{ route('pelapor.complaints.print', $complaint) }}" class="btn btn-sm btn-civic">
        <i class="bi bi-printer me-1"></i> Cetak Bukti Aduan
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        @include('complaints.partials.detail-card', ['complaint' => $complaint])

        @component('complaints.partials.responses-card', ['complaint' => $complaint])
            @if (in_array($complaint->status, [\App\Models\Complaint::STATUS_RESOLVED, \App\Models\Complaint::STATUS_REJECTED], true))
                <div class="alert alert-secondary rounded-3 mb-0 small d-flex align-items-center gap-2">
                    <i class="bi bi-lock-fill"></i>
                    <span>Diskusi ditutup karena status tiket pengaduan telah <strong>{{ $complaint->statusLabel() }}</strong>.</span>
                </div>
            @else
                <hr class="my-4">
                <form action="{{ route('pelapor.complaints.reply', $complaint) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="message" class="form-label fw-semibold small">Kirim Balasan / Informasi Tambahan</label>
                        <textarea class="form-control @error('message') is-invalid @enderror"
                                  id="message"
                                  name="message"
                                  rows="3"
                                  placeholder="Tuliskan pesan atau keterangan tambahan untuk petugas..."
                                  required>{{ old('message') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-civic px-4">
                            <i class="bi bi-reply-fill me-1"></i> Kirim Balasan
                        </button>
                    </div>
                </form>
            @endif
        @endcomponent
    </div>

    <div class="col-lg-4">
        @include('complaints.partials.timeline-card', ['complaint' => $complaint])
    </div>
</div>
@endsection
