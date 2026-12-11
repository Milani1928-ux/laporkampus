<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Pengaduan LaporKampus</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1E293B;
            margin: 18px 22px;
        }

        .kop-header {
            border-bottom: 3px solid #1E3A8A;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .kop-title {
            font-size: 18px;
            font-weight: bold;
            color: #1E3A8A;
            margin: 0;
        }

        .kop-subtitle {
            font-size: 11px;
            color: #475569;
            margin: 2px 0 0;
        }

        .report-heading {
            font-size: 13px;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            margin: 10px 0 12px;
            color: #0F172A;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .meta-table td {
            padding: 3px 6px;
            font-size: 10px;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .summary-table th,
        .summary-table td {
            border: 1px solid #CBD5E1;
            padding: 6px 8px;
            text-align: center;
            font-size: 10px;
        }

        .summary-table th {
            background-color: #EFF6FF;
            color: #1E3A8A;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #CBD5E1;
            padding: 6px 7px;
            vertical-align: top;
            font-size: 10px;
        }

        .data-table th {
            background-color: #1E3A8A;
            color: #FFFFFF;
            text-align: left;
        }

        .data-table tr:nth-child(even) td {
            background-color: #F8FAFC;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
        }

        .status-pending { background-color: #FEF3C7; color: #92400E; }
        .status-in_progress { background-color: #DBEAFE; color: #1E40AF; }
        .status-resolved { background-color: #D1FAE5; color: #065F46; }
        .status-rejected { background-color: #FEE2E2; color: #991B1B; }

        .footer-sign {
            margin-top: 18px;
            width: 100%;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="kop-header">
        <p class="kop-title">LAPORKAMPUS — UNIT SARANA PRASARANA &amp; LAYANAN KAMPUS</p>
        <p class="kop-subtitle">Sistem Pengaduan Fasilitas dan Layanan Kampus Terpadu</p>
    </div>

    <div class="report-heading">Laporan Rekapitulasi Pengaduan Fasilitas &amp; Layanan Kampus</div>

    <table class="meta-table">
        <tr>
            <td style="width: 15%;"><strong>Periode Tanggal</strong></td>
            <td style="width: 35%;">:
                @if ($filters['start_date'] || $filters['end_date'])
                    {{ $filters['start_date'] ? \Carbon\Carbon::parse($filters['start_date'])->format('d/m/Y') : 'Awal' }}
                    s.d.
                    {{ $filters['end_date'] ? \Carbon\Carbon::parse($filters['end_date'])->format('d/m/Y') : 'Sekarang' }}
                @else
                    Semua Periode
                @endif
            </td>
            <td style="width: 15%;"><strong>Dicetak Oleh</strong></td>
            <td style="width: 35%;">: {{ $printedBy }}</td>
        </tr>
        <tr>
            <td><strong>Kategori Aduan</strong></td>
            <td>: {{ $selectedCategory }}</td>
            <td><strong>Waktu Cetak</strong></td>
            <td>: {{ $printedAt->format('d/m/Y H:i') }} WIB</td>
        </tr>
        <tr>
            <td><strong>Filter Status</strong></td>
            <td>: {{ $selectedStatus }}</td>
            <td><strong>Total Data</strong></td>
            <td>: {{ $summary['total'] }} Tiket</td>
        </tr>
    </table>

    <table class="summary-table">
        <thead>
            <tr>
                <th>Total Pengaduan</th>
                <th>Menunggu</th>
                <th>Diproses</th>
                <th>Selesai</th>
                <th>Ditolak</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>{{ $summary['total'] }}</strong></td>
                <td>{{ $summary['pending'] }}</td>
                <td>{{ $summary['in_progress'] }}</td>
                <td>{{ $summary['resolved'] }}</td>
                <td>{{ $summary['rejected'] }}</td>
            </tr>
        </tbody>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 15%;">No. Tiket</th>
                <th style="width: 12%;">Tanggal Lapor</th>
                <th style="width: 16%;">Pelapor</th>
                <th style="width: 15%;">Kategori</th>
                <th style="width: 28%;">Judul &amp; Lokasi</th>
                <th style="width: 10%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($complaints as $index => $complaint)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $complaint->ticket_number }}</strong></td>
                    <td>{{ $complaint->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        {{ $complaint->user->name }}<br>
                        <span style="color: #64748B;">{{ $complaint->user->identity_number ?? '-' }}</span>
                    </td>
                    <td>{{ $complaint->category->name }}</td>
                    <td>
                        <strong>{{ $complaint->title }}</strong><br>
                        <span style="color: #64748B;">Lokasi: {{ $complaint->location }}</span>
                    </td>
                    <td>
                        <span class="status-badge status-{{ $complaint->status }}">
                            {{ $complaint->statusLabel() }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 14px; color: #64748B;">
                        Tidak ada data pengaduan pada periode atau kriteria filter ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="footer-sign">
        <tr>
            <td style="width: 65%; color: #64748B;">
                Dokumen laporan resmi dihasilkan oleh aplikasi LaporKampus.
            </td>
            <td style="width: 35%; text-align: right;">
                Penanggung Jawab,<br><br><br>
                <strong>{{ $printedBy }}</strong>
            </td>
        </tr>
    </table>
</body>
</html>
