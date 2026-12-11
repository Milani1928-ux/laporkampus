<div class="card rounded-3 shadow-sm border-0">
    <div class="card-header bg-white border-bottom py-3">
        <h3 class="h6 fw-bold text-civic mb-0">
            <i class="bi bi-chat-dots me-1"></i> Diskusi &amp; Tanggapan ({{ $complaint->responses->count() }})
        </h3>
    </div>
    <div class="card-body p-4">
        @if ($complaint->responses->isEmpty())
            <div class="text-center py-4 text-muted small">
                <i class="bi bi-chat-square-text fs-3 d-block mb-2 opacity-50"></i>
                Belum ada tanggapan pada tiket pengaduan ini.
            </div>
        @else
            <div class="d-flex flex-column gap-3 mb-4">
                @foreach ($complaint->responses as $response)
                    @php
                        $isStaff = $response->user->isAdmin() || $response->user->isPetugas();
                    @endphp
                    <div class="p-3 rounded-3 border {{ $isStaff ? 'bg-primary bg-opacity-10 border-primary-subtle' : 'bg-light' }}">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-semibold small">{{ $response->user->name }}</span>
                                <span class="badge {{ $isStaff ? 'bg-primary' : 'bg-secondary' }}" style="font-size: 0.7rem;">
                                    {{ $response->user->roleLabel() }}
                                </span>
                            </div>
                            <span class="text-muted" style="font-size: 0.78rem;">
                                {{ $response->created_at->translatedFormat('d M Y, H:i') }} WIB
                            </span>
                        </div>
                        <div class="small text-dark" style="white-space: pre-line;">{{ $response->message }}</div>
                        @if ($response->attachment)
                            <div class="mt-2">
                                <a href="{{ asset('storage/' . $response->attachment) }}" target="_blank" rel="noopener noreferrer" class="d-inline-block">
                                    <img src="{{ asset('storage/' . $response->attachment) }}"
                                         alt="Lampiran Tanggapan"
                                         class="img-fluid rounded-3 border"
                                         style="max-height: 220px; object-fit: cover;">
                                </a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        {{ $slot ?? '' }}
    </div>
</div>
