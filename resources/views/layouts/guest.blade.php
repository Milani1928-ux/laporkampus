<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') — {{ config('app.name', 'LaporKampus') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --civic-navy: #1E3A8A;
            --slate-blue: #3B82F6;
            --civic-bg: #F8FAFC;
        }

        body {
            background-color: var(--civic-bg);
            color: #1E293B;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .civic-hero-bar {
            background: linear-gradient(135deg, var(--civic-navy) 0%, #1D4ED8 100%);
        }

        .btn-civic {
            background-color: var(--civic-navy);
            border-color: var(--civic-navy);
            color: #FFFFFF;
        }

        .btn-civic:hover,
        .btn-civic:focus {
            background-color: #172E6E;
            border-color: #172E6E;
            color: #FFFFFF;
        }

        .text-civic {
            color: var(--civic-navy);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--slate-blue);
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.18);
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="civic-hero-bar text-white py-3 shadow-sm">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="{{ url('/') }}" class="text-white text-decoration-none d-flex align-items-center gap-2 fw-bold fs-5">
                <span class="bg-white bg-opacity-10 rounded-3 p-2 d-inline-flex align-items-center justify-content-center">
                    <i class="bi bi-megaphone-fill"></i>
                </span>
                <span>LaporKampus</span>
            </a>
            <span class="small text-white-50 d-none d-sm-inline">Aplikasi Pengaduan Fasilitas &amp; Layanan Kampus</span>
        </div>
    </div>

    <main class="flex-grow-1 d-flex align-items-center py-5">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="py-3 text-center text-muted small border-top bg-white">
        <div class="container">
            &copy; {{ date('Y') }} LaporKampus — Sistem Pengaduan Fasilitas &amp; Layanan Kampus
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
