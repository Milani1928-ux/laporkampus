<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pengaduan {{ $complaint->ticket_number }} — LaporKampus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #F8FAFC;
            color: #0F172A;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
        }

        .proof-sheet {
            max-width: 820px;
            margin: 2rem auto;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            border-radius: 0.75rem;
            padding: 2.25rem;
        }

        .proof-header {
            border-bottom: 3px solid #1E3A8A;
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }

        @media print {
            body {
                background-color: #FFFFFF !important;
            }

            .no-print {
                display: none !important;
            }

            .proof-sheet {
                margin: 0;
                border: none;
                box-shadow: none !important;
                padding: 0;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container py-3">
        <div class="d-flex justify-content-between align-items-center mb-3 no-print" style="max-width: 820px; margin: 0 auto;">
            <a href="{{ route('pelapor.complaints.show', $complaint) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Detail Tiket
            </a>
            <button type="button" class="btn btn-primary btn-sm" style="background-color: #1E3A8A; border-color: #1E3A8A;" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Cetak Bukti Laporan
            </button>
        </div>

        <div class="proof-sheet shadow-sm">
            <div class="proof-header d-flex justify-content-between align-items-start gap-3">
                <div>
                    <div class="fw-bold fs-4" style="color: #1E3A8A;">LAPORKAMPUS</div>
                    <div class="small text-muted">Sistem Pengaduan Fasilitas &amp; Layanan Kampus</div>
                </div>
                <div class="text-end">
                    <div class="small text-muted">Nomor Tiket Pengaduan</div>
                    <div class="fw-bold fs-5" style="color: #1E3A8A;">{{ $complaint->ticket_number }}</div>
                    <div class="small text-muted">Dicetak: {{ now()->translatedFormat('d M Y, H:i') }} WIB</div>
                </div>
            </div>

            <h1 class="h5 fw-bold mb-3">Tanda Bukti Pengajuan Pengaduan</h1>

            <table class="table table-bordered table-sm mb-4 small">
                <tbody>
                    <tr>
                        <th class="bg-light" style="width: 30%;">Nama Pelapor</th>
                        <td>{{ $complaint->user->name }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">NIM / Identitas</th>
                        <td>{{ $complaint->user->identity_number ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Tanggal Lapor</th>
                        <td>{{ $complaint->created_at->translatedFormat('d M Y, H:i') }} WIB</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Kategori Aduan</th>
                        <td>{{ $complaint->category->name }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Lokasi Kejadian</th>
                        <td>{{ $complaint->location }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Status Terkini</th>
                        <td><strong>{{ $complaint->statusLabel() }}</strong></td>
                    </tr>
                </tbody>
            </table>

            <div class="mb-4">
                <div class="fw-semibold small text-muted mb-1">Judul Pengaduan</div>
                <div class="fw-bold mb-2">{{ $complaint->title }}</div>
                <div class="fw-semibold small text-muted mb-1">Deskripsi Pengaduan</div>
                <div class="p-3 border rounded-2 bg-light small" style="white-space: pre-line;">{{ $complaint->description }}</div>
            </div>

            @if ($complaint->logs->isNotEmpty())
                <div class="mb-4">
                    <div class="fw-bold small mb-2">Riwayat Status Tiket</div>
                    <table class="table table-bordered table-sm small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Waktu</th>
                                <th>Status</th>
                                <th>Petugas / Pelapor</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($complaint->logs as $log)
                                <tr>
                                    <td class="text-nowrap">{{ $log->created_at->translatedFormat('d/m/Y H:i') }}</td>
                                    <td>{{ $log->newStatusLabel() }}</td>
                                    <td>{{ $log->user->name }}</td>
                                    <td>{{ $log->note ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-end pt-3 border-top small text-muted">
                <div>Dokumen ini dihasilkan secara otomatis oleh sistem LaporKampus.</div>
                <div class="text-end">Status saat cetak: <strong>{{ $complaint->statusLabel() }}</strong></div>
            </div>
        </div>
    </div>
</body>
</html>
