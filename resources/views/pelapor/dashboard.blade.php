@extends('layouts.app')

@section('title', 'Dashboard Pelapor')
@section('page_title', 'Dashboard Pelapor')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="h5 fw-bold text-civic mb-1">Halo, {{ auth()->user()->name }}</h2>
        <p class="text-muted small mb-0">Pantau status pengaduan Anda atau kirim laporan kendala fasilitas kampus yang baru.</p>
    </div>
    <a href="{{ route('pelapor.complaints.create') }}" class="btn btn-civic rounded-3 fw-semibold">
        <i class="bi bi-plus-circle me-1"></i> Buat Pengaduan Baru
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card rounded-3 shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="rounded-3 p-3 bg-primary bg-opacity-10 text-civic">
                    <i class="bi bi-folder2-open fs-4"></i>
                </span>
                <div>
                    <div class="text-muted small">Total Pengaduan</div>
                    <div class="h4 fw-bold mb-0">{{ $stats['total'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card rounded-3 shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="rounded-3 p-3 bg-warning bg-opacity-25 text-warning-emphasis">
                    <i class="bi bi-hourglass-split fs-4"></i>
                </span>
                <div>
                    <div class="text-muted small">Menunggu</div>
                    <div class="h4 fw-bold mb-0">{{ $stats['pending'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card rounded-3 shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="rounded-3 p-3 bg-info bg-opacity-10 text-primary">
                    <i class="bi bi-tools fs-4"></i>
                </span>
                <div>
                    <div class="text-muted small">Diproses</div>
                    <div class="h4 fw-bold mb-0">{{ $stats['in_progress'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card rounded-3 shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="rounded-3 p-3 bg-success bg-opacity-10 text-success">
                    <i class="bi bi-check-circle fs-4"></i>
                </span>
                <div>
                    <div class="text-muted small">Selesai</div>
                    <div class="h4 fw-bold mb-0">{{ $stats['resolved'] }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card rounded-3 shadow-sm border-0">
    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h3 class="h6 fw-bold text-civic mb-0">
            <i class="bi bi-list-ul me-1"></i> Daftar Pengaduan Saya
        </h3>
        <form action="{{ route('pelapor.dashboard') }}" method="GET" class="d-flex align-items-center gap-2">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Filter status">
                <option value="">Semua Status</option>
                @foreach (\App\Models\Complaint::STATUS_META as $key => $meta)
                    <option value="{{ $key }}" {{ ($statusFilter ?? '') === $key ? 'selected' : '' }}>
                        {{ $meta['label'] }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="card-body p-0">
        @if ($complaints->isEmpty())
            <div class="text-center py-5 px-3">
                <i class="bi bi-inbox fs-1 text-muted opacity-50 d-block mb-2"></i>
                <p class="text-muted mb-3">Belum ada pengaduan yang sesuai.</p>
                <a href="{{ route('pelapor.complaints.create') }}" class="btn btn-sm btn-civic">
                    <i class="bi bi-plus-circle me-1"></i> Kirim Pengaduan Pertama
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted">
                        <tr>
                            <th class="ps-4">No. Tiket</th>
                            <th>Judul &amp; Lokasi</th>
                            <th>Kategori</th>
                            <th>Tanggal Lapor</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($complaints as $complaint)
                            <tr>
                                <td class="ps-4 fw-semibold text-civic text-nowrap">{{ $complaint->ticket_number }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $complaint->title }}</div>
                                    <div class="small text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $complaint->location }}</div>
                                </td>
                                <td class="small">{{ $complaint->category->name }}</td>
                                <td class="small text-muted text-nowrap">{{ $complaint->created_at->translatedFormat('d M Y, H:i') }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $complaint->statusBadgeClass() }}">
                                        {{ $complaint->statusLabel() }}
                                    </span>
                                </td>
                                <td class="text-end pe-4 text-nowrap">
                                    <a href="{{ route('pelapor.complaints.show', $complaint) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i> Detail
                                    </a>
                                    <a href="{{ route('pelapor.complaints.print', $complaint) }}" class="btn btn-sm btn-outline-secondary" title="Cetak Bukti">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    @if ($complaints->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $complaints->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
