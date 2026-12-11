@extends('layouts.app')

@section('title', 'Daftar Pengaduan')
@section('page_title', 'Daftar & Tindak Lanjut Pengaduan')

@section('content')
<div class="card rounded-3 shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <form action="{{ route('complaints.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="search" class="form-label small fw-semibold">Cari Nomor Tiket / Judul / Lokasi</label>
                <input type="text" class="form-control" id="search" name="search" value="{{ $search }}" placeholder="Contoh: ADU- atau Ruang 304">
            </div>
            <div class="col-md-3">
                <label for="category_id" class="form-label small fw-semibold">Kategori Aduan</label>
                <select class="form-select" id="category_id" name="category_id">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) $categoryId === (string) $category->id ? 'selected' : '' }}>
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
                        <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>
                            {{ $meta['label'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-civic flex-grow-1">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
                <a href="{{ route('complaints.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card rounded-3 shadow-sm border-0">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <h2 class="h6 fw-bold text-civic mb-0">
            <i class="bi bi-inboxes me-1"></i> Data Seluruh Pengaduan ({{ $complaints->total() }})
        </h2>
    </div>
    <div class="card-body p-0">
        @if ($complaints->isEmpty())
            <div class="text-center py-5 text-muted small">
                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                Tidak ada pengaduan yang sesuai dengan filter pencarian.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted">
                        <tr>
                            <th class="ps-4">No. Tiket</th>
                            <th>Judul &amp; Lokasi</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($complaints as $complaint)
                            <tr>
                                <td class="ps-4 fw-semibold text-civic small text-nowrap">{{ $complaint->ticket_number }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $complaint->title }}</div>
                                    <div class="small text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $complaint->location }}</div>
                                </td>
                                <td class="small">
                                    <div>{{ $complaint->user->name }}</div>
                                    <div class="text-muted">{{ $complaint->user->identity_number ?? '-' }}</div>
                                </td>
                                <td class="small">{{ $complaint->category->name }}</td>
                                <td class="small text-muted text-nowrap">{{ $complaint->created_at->translatedFormat('d M Y, H:i') }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $complaint->statusBadgeClass() }}">
                                        {{ $complaint->statusLabel() }}
                                    </span>
                                </td>
                                <td class="text-end pe-4 text-nowrap">
                                    <a href="{{ route('complaints.show', $complaint) }}" class="btn btn-sm btn-civic">
                                        <i class="bi bi-sliders me-1"></i> Tindak Lanjut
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
