@extends('layouts.guest')

@section('title', 'Beranda')

@section('content')
<div class="row justify-content-center align-items-center g-4">
    <div class="col-lg-8">
        <div class="card rounded-3 shadow-sm border-0 p-4 p-md-5 text-center">
            <div class="mb-3">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-civic" style="width: 68px; height: 68px;">
                    <i class="bi bi-megaphone-fill fs-2"></i>
                </span>
            </div>
            <h1 class="h2 fw-bold text-civic mb-2">Selamat Datang di LaporKampus</h1>
            <p class="text-muted mb-4 mx-auto" style="max-width: 580px;">
                Portal resmi pengaduan fasilitas dan layanan kampus. Laporkan kendala sarana prasarana, jaringan, kebersihan, atau layanan akademik dengan nomor tiket yang dapat dipantau secara transparan.
            </p>
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                <a href="{{ route('login') }}" class="btn btn-civic px-4 py-2 fw-semibold rounded-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Sistem
                </a>
                <a href="{{ route('register') }}" class="btn btn-outline-primary px-4 py-2 fw-semibold rounded-3">
                    <i class="bi bi-person-plus me-1"></i> Daftar Akun Pelapor
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
