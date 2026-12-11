<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl">
        <div class="card rounded-3 shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="rounded-3 p-3 bg-primary bg-opacity-10 text-civic">
                    <i class="bi bi-collection fs-4"></i>
                </span>
                <div>
                    <div class="text-muted small">Total Tiket</div>
                    <div class="h4 fw-bold mb-0">{{ $stats['total'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="card rounded-3 shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="rounded-3 p-3 bg-warning bg-opacity-25 text-warning-emphasis">
                    <i class="bi bi-hourglass-split fs-4"></i>
                </span>
                <div>
                    <div class="text-muted small">Menunggu</div>
                    <div class="h4 fw-bold mb-0">{{ $stats['pending'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="card rounded-3 shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="rounded-3 p-3 bg-info bg-opacity-10 text-primary">
                    <i class="bi bi-tools fs-4"></i>
                </span>
                <div>
                    <div class="text-muted small">Diproses</div>
                    <div class="h4 fw-bold mb-0">{{ $stats['in_progress'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-6 col-xl">
        <div class="card rounded-3 shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="rounded-3 p-3 bg-success bg-opacity-10 text-success">
                    <i class="bi bi-check-circle fs-4"></i>
                </span>
                <div>
                    <div class="text-muted small">Selesai</div>
                    <div class="h4 fw-bold mb-0">{{ $stats['resolved'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl">
        <div class="card rounded-3 shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="rounded-3 p-3 bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-x-circle fs-4"></i>
                </span>
                <div>
                    <div class="text-muted small">Ditolak</div>
                    <div class="h4 fw-bold mb-0">{{ $stats['rejected'] }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card rounded-3 shadow-sm border-0 h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center gap-2">
                <h3 class="h6 fw-bold text-civic mb-0">
                    <i class="bi bi-bell me-1"></i> Tiket Terbaru Perlu Tindak Lanjut
                </h3>
                <a href="{{ route('complaints.index') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                @if ($actionableComplaints->isEmpty())
                    <div class="text-center py-5 text-muted small">
                        <i class="bi bi-check2-all fs-2 d-block mb-2 text-success"></i>
                        Seluruh pengaduan saat ini sudah ditangani.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small text-muted">
                                <tr>
                                    <th class="ps-4">Tiket</th>
                                    <th>Judul &amp; Pelapor</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($actionableComplaints as $item)
                                    <tr>
                                        <td class="ps-4 fw-semibold text-civic small text-nowrap">{{ $item->ticket_number }}</td>
                                        <td>
                                            <div class="fw-semibold small">{{ $item->title }}</div>
                                            <div class="text-muted" style="font-size: 0.78rem;">
                                                {{ $item->user->name }} &bull; {{ $item->created_at->translatedFormat('d M Y, H:i') }}
                                            </div>
                                        </td>
                                        <td class="small">{{ $item->category->name }}</td>
                                        <td>
                                            <span class="badge rounded-pill {{ $item->statusBadgeClass() }}">
                                                {{ $item->statusLabel() }}
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="{{ route('complaints.show', $item) }}" class="btn btn-sm btn-civic">
                                                Proses
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card rounded-3 shadow-sm border-0 h-100">
            <div class="card-header bg-white border-bottom py-3">
                <h3 class="h6 fw-bold text-civic mb-0">
                    <i class="bi bi-bar-chart-line me-1"></i> Ringkasan per Kategori
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light text-muted">
                            <tr>
                                <th class="ps-4">Kategori Aduan</th>
                                <th class="text-end pe-4">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categorySummary as $cat)
                                <tr>
                                    <td class="ps-4 fw-medium">{{ $cat->name }}</td>
                                    <td class="text-end pe-4">
                                        <span class="badge bg-primary bg-opacity-10 text-civic rounded-pill px-3">
                                            {{ $cat->complaints_count }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center py-4 text-muted">Belum ada kategori.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
