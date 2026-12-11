@extends('layouts.guest')

@section('title', 'Daftar Akun Pelapor')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-9">
        <div class="card rounded-3 shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-civic mb-3" style="width: 56px; height: 56px;">
                        <i class="bi bi-person-plus-fill fs-3"></i>
                    </div>
                    <h2 class="h4 fw-bold text-civic mb-1">Pendaftaran Pelapor Baru</h2>
                    <p class="text-muted small mb-0">Lengkapi data diri Anda untuk membuat dan memantau tiket pengaduan kampus.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger rounded-3 small" role="alert">
                        <div class="fw-semibold mb-1">Periksa kembali data pendaftaran Anda:</div>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register.store') }}" method="POST" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold small">Nama Lengkap</label>
                        <input type="text"
                               class="form-control @error('name') is-invalid @enderror"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Contoh: Milani Nuril Sandi"
                               required
                               autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="identity_number" class="form-label fw-semibold small">NIM / Nomor Identitas</label>
                        <input type="text"
                               class="form-control @error('identity_number') is-invalid @enderror"
                               id="identity_number"
                               name="identity_number"
                               value="{{ old('identity_number') }}"
                               placeholder="Contoh: 231011400889"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small">Alamat Email</label>
                        <input type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="nama@kampus.ac.id"
                               required>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold small">Kata Sandi</label>
                            <input type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   id="password"
                                   name="password"
                                   placeholder="Minimal 6 karakter"
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Kata Sandi</label>
                            <input type="password"
                                   class="form-control"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   placeholder="Ulangi kata sandi"
                                   required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-civic w-100 py-2 fw-semibold rounded-3">
                        <i class="bi bi-check2-circle me-1"></i> Daftar &amp; Masuk
                    </button>
                </form>

                <hr class="my-4">

                <div class="text-center small">
                    <span class="text-muted">Sudah memiliki akun?</span>
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none text-civic ms-1">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
