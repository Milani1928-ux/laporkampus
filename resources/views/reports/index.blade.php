@extends('layouts.app')

@section('title', 'Rekap & Laporan PDF')
@section('page_title', 'Rekapitulasi Pengaduan & Ekspor PDF')

@section('content')
<div class="card rounded-3 shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h2 class="h6 fw-bold text-civic mb-0">
            <i class="bi bi-funnel me-1"></i> Filter Periode &amp; Kriteria Laporan
        </h2>
        <a href="{{ route('reports.export-pdf', request()->query()) }}" class="btn btn-danger btn-sm fw-semibold rounded-3">
            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Ekspor Laporan PDF
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('reports.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="start_date" class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $filters['start_date'] }}">
            </div>
            <div class="col-md-3">
                <label for="end_date" class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $filters['end_date'] }}">
            </div>
            <div class="col-md-3">
                <label for="category_id" class="form-label small fw-semibold">Kategori Aduan</label>
                <select class="form-select" id="category_id" name="category_id">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $filters['category_id'] === $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label small fw-semibold">Status Tiket</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Semua Status</option>
                    @foreach (\App\Models\Complaint::STATUS_META as $key => $meta)
                        <option value="{{ $key }}" {{ $filters['status'] === $key ? 'selected' : '' }}>
                            {{ $meta['label'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 d-flex justify-content-end gap-2">
                <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
                </a>
                <button type="submit" class="btn btn-civic btn-sm px-4 fw-semibold">
                    <i class="bi bi-search me-1"></i> Terapkan Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl">
        <div class="card rounded-3 shadow-sm border-0">
            <div class="card-body py-3">
                <div class="text-muted small">Total Tersaring</div>
                <div class="h4 fw-bold text-civic mb-0">{{ $summary['total'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="card rounded-3 shadow-sm border-0">
            <div class="card-body py-3">
                <div class="text-muted small">Menunggu</div>
                <div class="h4 fw-bold text-warning-emphasis mb-0">{{ $summary['pending'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="card rounded-3 shadow-sm border-0">
            <div class="card-body py-3">
                <div class="text-muted small">Diproses</div>
                <div class="h4 fw-bold text-primary mb-0">{{ $summary['in_progress'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-6 col-xl">
        <div class="card rounded-3 shadow-sm border-0">
            <div class="card-body py-3">
                <div class="text-muted small">Selesai</div>
                <div class="h4 fw-bold text-success mb-0">{{ $summary['resolved'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl">
        <div class="card rounded-3 shadow-sm border-0">
            <div class="card-body py-3">
                <div class="text-muted small">Ditolak</div>
                <div class="h4 fw-bold text-danger mb-0">{{ $summary['rejected'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card rounded-3 shadow-sm border-0">
    <div class="card-header bg-white border-bottom py-3">
        <h3 class="h6 fw-bold text-civic mb-0">
            <i class="bi bi-table me-1"></i> Rincian Data Pengaduan
        </h3>
    </div>
    <div class="card-body p-0">
        @if ($complaints->isEmpty())
            <div class="text-center py-5 text-muted small">
                Tidak ada data pengaduan pada periode atau kriteria yang dipilih.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light text-muted">
                        <tr>
                            <th class="ps-4">No. Tiket</th>
                            <th>Tanggal</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Judul &amp; Lokasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($complaints as $complaint)
                            <tr>
                                <td class="ps-4 fw-semibold text-civic text-nowrap">{{ $complaint->ticket_number }}</td>
                                <td class="text-nowrap">{{ $complaint->created_at->translatedFormat('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="fw-medium">{{ $complaint->user->name }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $complaint->user->identity_number ?? '-' }}</div>
                                </td>
                                <td>{{ $complaint->category->name }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $complaint->title }}</div>
                                    <div class="text-muted">{{ $complaint->location }}</div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill {{ $complaint->statusBadgeClass() }}">
                                        {{ $complaint->statusLabel() }}
                                    </span>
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
