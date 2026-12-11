<div class="card rounded-3 shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <span class="badge bg-light text-civic border border-primary-subtle fw-semibold mb-1">{{ $complaint->ticket_number }}</span>
            <h2 class="h5 fw-bold mb-0">{{ $complaint->title }}</h2>
        </div>
        <span class="badge rounded-pill px-3 py-2 {{ $complaint->statusBadgeClass() }}">
            {{ $complaint->statusLabel() }}
        </span>
    </div>
    <div class="card-body p-4">
        <div class="row g-3 mb-4 small">
            <div class="col-sm-6 col-md-4">
                <div class="text-muted">Pelapor</div>
                <div class="fw-semibold">{{ $complaint->user->name }}</div>
                @if ($complaint->user->identity_number)
                    <div class="text-muted">{{ $complaint->user->identity_number }}</div>
                @endif
            </div>
            <div class="col-sm-6 col-md-4">
                <div class="text-muted">Kategori Aduan</div>
                <div class="fw-semibold">{{ $complaint->category->name }}</div>
            </div>
            <div class="col-sm-6 col-md-4">
                <div class="text-muted">Tanggal Lapor</div>
                <div class="fw-semibold">{{ $complaint->created_at->translatedFormat('d M Y, H:i') }} WIB</div>
            </div>
            <div class="col-12">
                <div class="text-muted">Lokasi Kejadian</div>
                <div class="fw-semibold"><i class="bi bi-geo-alt text-primary me-1"></i>{{ $complaint->location }}</div>
            </div>
        </div>

        <div class="mb-4">
            <div class="text-muted small fw-semibold mb-1">Deskripsi Pengaduan</div>
            <div class="p-3 bg-light rounded-3 border" style="white-space: pre-line;">{{ $complaint->description }}</div>
        </div>

        @if ($complaint->attachment)
            <div>
                <div class="text-muted small fw-semibold mb-2">Foto Bukti Lampiran</div>
                <a href="{{ asset('storage/' . $complaint->attachment) }}" target="_blank" rel="noopener noreferrer" class="d-inline-block">
                    <img src="{{ asset('storage/' . $complaint->attachment) }}"
                         alt="Lampiran {{ $complaint->ticket_number }}"
                         class="img-fluid rounded-3 border shadow-sm"
                         style="max-height: 360px; object-fit: cover;">
                </a>
                <div class="form-text">Klik gambar untuk membuka ukuran penuh di tab baru.</div>
            </div>
        @endif
    </div>
</div>
