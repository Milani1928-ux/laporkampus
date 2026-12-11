@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="h5 fw-bold text-civic mb-1">Kelola Akun Pengguna</h2>
        <p class="text-muted small mb-0">Atur akun Admin, Petugas, dan Pelapor beserta status aktif dan reset kata sandi.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-civic rounded-3 fw-semibold">
        <i class="bi bi-person-plus me-1"></i> Tambah Pengguna
    </a>
</div>

<div class="card rounded-3 shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <form action="{{ route('admin.users.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label for="search" class="form-label small fw-semibold">Cari Nama / Email / NIM / NIP</label>
                <input type="text" class="form-control" id="search" name="search" value="{{ $search }}" placeholder="Ketik kata kunci pencarian...">
            </div>
            <div class="col-md-4">
                <label for="role" class="form-label small fw-semibold">Peran Pengguna</label>
                <select class="form-select" id="role" name="role">
                    <option value="">Semua Peran</option>
                    @foreach (\App\Models\User::ROLES as $key => $label)
                        <option value="{{ $key }}" {{ $role === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-civic flex-grow-1">
                    <i class="bi bi-search me-1"></i> Filter
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card rounded-3 shadow-sm border-0">
    <div class="card-body p-0">
        @if ($users->isEmpty())
            <div class="text-center py-5 text-muted small">Tidak ada data pengguna yang sesuai.</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted">
                        <tr>
                            <th class="ps-4">Nama &amp; Identitas</th>
                            <th>Email</th>
                            <th>Peran</th>
                            <th>Status Akun</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold">{{ $user->name }}</div>
                                    <div class="small text-muted">{{ $user->identity_number ?: '-' }}</div>
                                </td>
                                <td class="small">{{ $user->email }}</td>
                                <td>
                                    @php
                                        $badge = match ($user->role) {
                                            'admin' => 'bg-primary text-white',
                                            'petugas' => 'bg-info text-dark',
                                            default => 'bg-secondary text-white',
                                        };
                                    @endphp
                                    <span class="badge rounded-pill {{ $badge }}">{{ $user->roleLabel() }}</span>
                                </td>
                                <td>
                                    @if ($user->is_active)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Aktif</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4 text-nowrap">
                                    <button type="button"
                                            class="btn btn-sm btn-outline-secondary btn-reset-password"
                                            data-bs-toggle="modal"
                                            data-bs-target="#resetPasswordModal"
                                            data-user-name="{{ $user->name }}"
                                            data-action="{{ route('admin.users.reset-password', $user) }}"
                                            title="Reset Kata Sandi">
                                        <i class="bi bi-key"></i>
                                    </button>

                                    <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="btn btn-sm {{ $user->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                                {{ $user->id === auth()->id() ? 'disabled' : '' }}
                                                title="{{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                            <i class="bi {{ $user->is_active ? 'bi-person-slash' : 'bi-person-check' }}"></i>
                                        </button>
                                    </form>

                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary" title="Ubah Pengguna">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus akun pengguna ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" {{ $user->id === auth()->id() ? 'disabled' : '' }} title="Hapus Pengguna">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    @if ($users->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

<div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-labelledby="resetPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 border-0 shadow">
            <form id="resetPasswordForm" method="POST" action="">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h3 class="modal-title h6 fw-bold text-civic" id="resetPasswordModalLabel">Reset Kata Sandi Pengguna</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">
                        Masukkan kata sandi baru untuk akun <strong id="resetPasswordUserName">-</strong>.
                    </p>
                    <div class="mb-3">
                        <label for="reset_password" class="form-label small fw-semibold">Kata Sandi Baru</label>
                        <input type="password" class="form-control" id="reset_password" name="password" minlength="6" required>
                    </div>
                    <div class="mb-0">
                        <label for="reset_password_confirmation" class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" class="form-control" id="reset_password_confirmation" name="password_confirmation" minlength="6" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-civic btn-sm fw-semibold">Simpan Kata Sandi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalForm = document.getElementById('resetPasswordForm');
        const modalUserName = document.getElementById('resetPasswordUserName');
        const buttons = document.querySelectorAll('.btn-reset-password');

        buttons.forEach(function (button) {
            button.addEventListener('click', function () {
                if (modalForm) modalForm.action = button.getAttribute('data-action') || '';
                if (modalUserName) modalUserName.textContent = button.getAttribute('data-user-name') || '-';
            });
        });
    });
</script>
@endpush
