<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name', 'LaporKampus') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --civic-navy: #1E3A8A;
            --civic-navy-dark: #162B69;
            --slate-blue: #3B82F6;
            --civic-bg: #F8FAFC;
            --sidebar-width: 264px;
        }

        body {
            background-color: var(--civic-bg);
            color: #1E293B;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        .civic-sidebar {
            width: var(--sidebar-width);
            background-color: var(--civic-navy);
            color: #FFFFFF;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            transition: transform 0.25s ease-in-out;
            z-index: 1045;
        }

        .civic-sidebar .brand-box {
            padding: 1.25rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .civic-sidebar .nav-section-label {
            font-size: 0.7rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.55);
            padding: 0.9rem 1.25rem 0.35rem;
            font-weight: 600;
        }

        .civic-sidebar .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 1.15rem;
            margin: 0.15rem 0.75rem;
            border-radius: 0.6rem;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.93rem;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .civic-sidebar .sidebar-link:hover {
            background-color: rgba(59, 130, 246, 0.28);
            color: #FFFFFF;
        }

        .civic-sidebar .sidebar-link.active {
            background-color: var(--slate-blue);
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.18);
        }

        .app-main {
            flex-grow: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .civic-topbar {
            background-color: #FFFFFF;
            border-bottom: 1px solid #E2E8F0;
            padding: 0.85rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .btn-civic {
            background-color: var(--civic-navy);
            border-color: var(--civic-navy);
            color: #FFFFFF;
        }

        .btn-civic:hover,
        .btn-civic:focus {
            background-color: var(--civic-navy-dark);
            border-color: var(--civic-navy-dark);
            color: #FFFFFF;
        }

        .btn-slate {
            background-color: var(--slate-blue);
            border-color: var(--slate-blue);
            color: #FFFFFF;
        }

        .btn-slate:hover,
        .btn-slate:focus {
            background-color: #2563EB;
            border-color: #2563EB;
            color: #FFFFFF;
        }

        .text-civic {
            color: var(--civic-navy);
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background-color: rgba(15, 23, 42, 0.45);
            z-index: 1040;
        }

        @media (max-width: 991.98px) {
            .civic-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                transform: translateX(-100%);
            }

            .civic-sidebar.show {
                transform: translateX(0);
            }

            .sidebar-backdrop.show {
                display: block;
            }
        }

        @media print {
            .civic-sidebar,
            .civic-topbar,
            .no-print,
            footer {
                display: none !important;
            }

            body,
            .app-main {
                background-color: #FFFFFF !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $authUser = auth()->user();
        $roleBadgeClass = match ($authUser?->role) {
            'admin' => 'bg-primary-subtle text-primary-emphasis border border-primary-subtle',
            'petugas' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
            default => 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle',
        };
    @endphp

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="app-shell">
        <aside class="civic-sidebar" id="civicSidebar" aria-label="Navigasi Utama">
            <div class="brand-box d-flex align-items-center justify-content-between">
                <a href="{{ $authUser ? route($authUser->dashboardRoute()) : url('/') }}" class="text-white text-decoration-none d-flex align-items-center gap-2">
                    <span class="bg-white bg-opacity-10 rounded-3 p-2 d-inline-flex align-items-center justify-content-center">
                        <i class="bi bi-megaphone-fill fs-5"></i>
                    </span>
                    <div>
                        <div class="fw-bold lh-1 fs-5">LaporKampus</div>
                        <small class="text-white-50" style="font-size: 0.72rem;">Pengaduan Kampus</small>
                    </div>
                </a>
                <button type="button" class="btn btn-sm text-white d-lg-none" id="sidebarCloseBtn" aria-label="Tutup Menu">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <nav class="flex-grow-1 py-2 overflow-y-auto">
                @if ($authUser?->isPelapor())
                    <div class="nav-section-label">Menu Pelapor</div>
                    <a href="{{ route('pelapor.dashboard') }}" class="sidebar-link {{ request()->routeIs('pelapor.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                    @if (Route::has('pelapor.complaints.create'))
                        <a href="{{ route('pelapor.complaints.create') }}" class="sidebar-link {{ request()->routeIs('pelapor.complaints.create') ? 'active' : '' }}">
                            <i class="bi bi-plus-circle"></i>
                            <span>Buat Pengaduan Baru</span>
                        </a>
                    @endif
                @endif

                @if ($authUser?->isPetugas())
                    <div class="nav-section-label">Menu Petugas</div>
                    <a href="{{ route('petugas.dashboard') }}" class="sidebar-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                @endif

                @if ($authUser?->isAdmin())
                    <div class="nav-section-label">Menu Administrator</div>
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                @endif

                @if ($authUser && ($authUser->isAdmin() || $authUser->isPetugas()))
                    @if (Route::has('complaints.index'))
                        <a href="{{ route('complaints.index') }}" class="sidebar-link {{ request()->routeIs('complaints.*') ? 'active' : '' }}">
                            <i class="bi bi-inboxes"></i>
                            <span>Daftar Pengaduan</span>
                        </a>
                    @endif
                    @if (Route::has('reports.index'))
                        <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-pdf"></i>
                            <span>Rekap &amp; Laporan PDF</span>
                        </a>
                    @endif
                @endif

                @if ($authUser?->isAdmin())
                    <div class="nav-section-label">Master Data</div>
                    @if (Route::has('admin.categories.index'))
                        <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                            <i class="bi bi-tags"></i>
                            <span>Kategori Aduan</span>
                        </a>
                    @endif
                    @if (Route::has('admin.users.index'))
                        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <i class="bi bi-people"></i>
                            <span>Manajemen Pengguna</span>
                        </a>
                    @endif
                @endif
            </nav>

            <div class="p-3 border-top border-white border-opacity-10 small text-white-50">
                <div class="fw-semibold text-white">Panel {{ $authUser?->roleLabel() }}</div>
                <div style="font-size: 0.75rem;">Zona Waktu: Asia/Jakarta</div>
            </div>
        </aside>

        <div class="app-main">
            <header class="civic-topbar d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <button type="button" class="btn btn-outline-secondary btn-sm d-lg-none" id="sidebarToggleBtn" aria-label="Buka Menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <h1 class="h5 mb-0 fw-bold text-civic text-truncate">@yield('page_title', 'Dashboard')</h1>
                </div>

                @if ($authUser)
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-end d-none sm-block d-sm-block">
                            <div class="fw-semibold small lh-sm">{{ $authUser->name }}</div>
                            <div class="d-flex align-items-center justify-content-end gap-2 mt-1">
                                @if ($authUser->identity_number)
                                    <span class="text-muted" style="font-size: 0.75rem;">{{ $authUser->identity_number }}</span>
                                @endif
                                <span class="badge rounded-pill {{ $roleBadgeClass }}" style="font-size: 0.7rem;">
                                    {{ $authUser->roleLabel() }}
                                </span>
                            </div>
                        </div>

                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1">
                                <i class="bi bi-box-arrow-right"></i>
                                <span class="d-none d-md-inline">Keluar</span>
                            </button>
                        </form>
                    </div>
                @endif
            </header>

            <main class="flex-grow-1 p-3 p-md-4">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center gap-2" role="alert">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center gap-2" role="alert">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                        <div>{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0" role="alert">
                        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i> Terdapat kesalahan input:</div>
                        <ul class="mb-0 ps-3 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="px-4 py-3 text-muted small border-top bg-white">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                    <span>&copy; {{ date('Y') }} <strong>LaporKampus</strong> — Aplikasi Pengaduan Fasilitas &amp; Layanan Kampus</span>
                    <span>Dikembangkan oleh Milani Nuril Sandi (231011400889)</span>
                </div>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('civicSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const closeBtn = document.getElementById('sidebarCloseBtn');

            function closeSidebar() {
                if (sidebar) sidebar.classList.remove('show');
                if (backdrop) backdrop.classList.remove('show');
            }

            function openSidebar() {
                if (sidebar) sidebar.classList.add('show');
                if (backdrop) backdrop.classList.add('show');
            }

            if (toggleBtn) toggleBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (backdrop) backdrop.addEventListener('click', closeSidebar);
        });
    </script>
    @stack('scripts')
</body>
</html>
