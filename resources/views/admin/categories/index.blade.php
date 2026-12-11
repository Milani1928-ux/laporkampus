@extends('layouts.app')

@section('title', 'Kategori Aduan')
@section('page_title', 'Manajemen Kategori Aduan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="h5 fw-bold text-civic mb-1">Daftar Kategori Pengaduan</h2>
        <p class="text-muted small mb-0">Kategori yang masih memiliki tiket pengaduan aktif atau tersimpan tidak dapat dihapus.</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-civic rounded-3 fw-semibold">
        <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
    </a>
</div>

<div class="card rounded-3 shadow-sm border-0">
    <div class="card-body p-0">
        @if ($categories->isEmpty())
            <div class="text-center py-5 text-muted small">Belum ada data kategori aduan.</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted">
                        <tr>
                            <th class="ps-4" style="width: 60px;">#</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Jumlah Tiket</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td class="ps-4 text-muted small">{{ $categories->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $category->name }}</td>
                                <td class="small text-muted">{{ $category->description ?: '-' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-primary bg-opacity-10 text-civic rounded-pill px-3">
                                        {{ $category->complaints_count }}
                                    </span>
                                </td>
                                <td class="text-end pe-4 text-nowrap">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil-square me-1"></i> Ubah
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                {{ $category->complaints_count > 0 ? 'disabled title=Kategori masih memiliki tiket pengaduan' : '' }}>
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
    @if ($categories->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $categories->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
