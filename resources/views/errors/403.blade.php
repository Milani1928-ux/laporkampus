<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Akses Ditolak | {{ config('app.name', 'LaporKampus') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100" style="background-color: #F8FAFC !important;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="card rounded-3 shadow-sm border-0 text-center p-4 p-md-5">
                    <div class="mb-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger bg-opacity-10 text-danger" style="width: 72px; height: 72px;">
                            <i class="bi bi-shield-exclamation fs-1"></i>
                        </span>
                    </div>
                    <div class="fw-bold text-danger small text-uppercase mb-1">Galat 403</div>
                    <h1 class="h3 fw-bold mb-2" style="color: #1E3A8A;">Akses Ditolak</h1>
                    <p class="text-muted mb-4">
                        Maaf, Anda tidak memiliki izin atau peran yang sesuai untuk membuka halaman ini.
                    </p>
                    <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                        @auth
                            <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="btn text-white fw-semibold px-4" style="background-color: #1E3A8A;">
                                <i class="bi bi-house-door me-1"></i> Kembali ke Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn text-white fw-semibold px-4" style="background-color: #1E3A8A;">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Halaman Masuk
                            </a>
                        @endauth
                        <button type="button" class="btn btn-outline-secondary px-4" onclick="history.back()">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
