@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Administrator')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="h5 fw-bold text-civic mb-1">Ringkasan Operasional LaporKampus</h2>
        <p class="text-muted small mb-0">Kelola seluruh pengaduan kampus, master kategori, akun pengguna, dan laporan rekapitulasi PDF.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-primary btn-sm rounded-3">
            <i class="bi bi-tags me-1"></i> Kategori Aduan
        </a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary btn-sm rounded-3">
            <i class="bi bi-people me-1"></i> Pengguna
        </a>
        <a href="{{ route('reports.index') }}" class="btn btn-civic btn-sm rounded-3">
            <i class="bi bi-file-earmark-pdf me-1"></i> Rekap &amp; Ekspor PDF
        </a>
    </div>
</div>

@include('staff.partials.dashboard-content')
@endsection
