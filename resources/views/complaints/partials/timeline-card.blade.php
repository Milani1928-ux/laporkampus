<div class="card rounded-3 shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-bottom py-3">
        <h3 class="h6 fw-bold text-civic mb-0">
            <i class="bi bi-clock-history me-1"></i> Riwayat Perubahan Status
        </h3>
    </div>
    <div class="card-body p-4">
        @forelse ($complaint->logs as $log)
            <div class="d-flex gap-3 {{ !$loop->last ? 'pb-3 mb-3 border-bottom' : '' }}">
                <div class="flex-shrink-0 pt-1">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-civic" style="width: 32px; height: 32px;">
                        <i class="bi bi-arrow-repeat"></i>
                    </span>
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                        <div class="d-flex flex-wrap align-items-center gap-1 small">
                            @if ($log->old_status)
                                <span class="badge {{ \App\Models\Complaint::badgeClassForStatus($log->old_status) }}">
                                    {{ $log->oldStatusLabel() }}
                                </span>
                                <i class="bi bi-arrow-right text-muted mx-1"></i>
                            @endif
                            <span class="badge {{ \App\Models\Complaint::badgeClassForStatus($log->new_status) }}">
                                {{ $log->newStatusLabel() }}
                            </span>
                        </div>
                        <span class="text-muted" style="font-size: 0.78rem;">
                            {{ $log->created_at->translatedFormat('d M Y, H:i') }} WIB
                        </span>
                    </div>
                    @if ($log->note)
                        <p class="mb-1 small text-dark">{{ $log->note }}</p>
                    @endif
                    <div class="text-muted" style="font-size: 0.78rem;">
                        Oleh: <span class="fw-semibold">{{ $log->user->name }}</span> ({{ $log->user->roleLabel() }})
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted small mb-0">Belum ada riwayat perubahan status.</p>
        @endforelse
    </div>
</div>
