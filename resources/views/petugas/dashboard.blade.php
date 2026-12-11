@extends('layouts.app')

@section('title', 'Dashboard Petugas')
@section('page_title', 'Dashboard Petugas')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="h5 fw-bold text-civic mb-1">Panel Tindak Lanjut Petugas</h2>
        <p class="text-muted small mb-0">Verifikasi laporan masuk, perbarui status penanganan, dan kirim bukti penyelesaian kepada pelapor.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('complaints.index') }}" class="btn btn-outline-primary btn-sm rounded-3">
            <i class="bi bi-inboxes me-1"></i> Daftar Pengaduan
        </a>
        <a href="{{ route('reports.index') }}" class="btn btn-civic btn-sm rounded-3">
            <i class="bi bi-file-earmark-pdf me-1"></i> Rekap &amp; Ekspor PDF
        </a>
    </div>
</div>

@include('staff.partials.dashboard-content')
@endsection
