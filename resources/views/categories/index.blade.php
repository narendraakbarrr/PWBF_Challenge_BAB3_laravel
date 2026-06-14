{{-- resources/views/categories/index.blade.php --}}
@extends('layouts.master')

@section('title', 'Daftar Kategori')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-tag text-primary me-2"></i>
                Daftar Kategori
            </h4>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        Kategori
                    </li>
                </ol>
            </nav>
        </div>

        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Kategori
        </a>
    </div>

    {{-- Alert Messages --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>⚠️ Error!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>✅ Berhasil!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>❌ Error!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filter --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body">
            <form method="GET" action="{{ route('categories.index') }}" class="row g-2">
                <div class="col-md-8">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama atau slug kategori..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i>
                        Cari
                    </button>
                </div>

                <div class="col-md-2">
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary w-100">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Kategori --}}
    <div class="card border-0 shadow-sm" style="border-radius:12px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:.88rem;">
                    <thead style="background:#f8fafc;">
                        <tr>
                            <th class="px-4 py-3 border-0">#</th>
                            <th class="py-3 border-0">Nama Kategori</th>
                            <th class="py-3 border-0">Slug</th>
                            <th class="py-3 border-0">Deskripsi</th>
                            <th class="py-3 border-0 text-center">Produk</th>
                            <th class="py-3 border-0 text-center">Status</th>
                            <th class="py-3 border-0 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td class="px-4 py-3 text-muted">
                                    {{ $categories->firstItem() + $loop->index }}
                                </td>

                                <td class="py-3 fw-semibold">
                                    {{ $category->name }}
                                </td>

                                <td class="py-3">
                                    <code style="background:#f0f0f0; padding:2px 6px; border-radius:3px;">
                                        {{ $category->slug }}
                                    </code>
                                </td>

                                <td class="py-3 small text-muted">
                                    {{ Str::limit($category->description, 50) ?? '-' }}
                                </td>

                                <td class="py-3 text-center">
                                    <span class="badge bg-info">
                                        {{ $category->products()->count() }}
                                    </span>
                                </td>

                                <td class="py-3 text-center">
                                    @if ($category->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>

                                <td class="py-3 text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a
                                            href="{{ route('categories.edit', $category) }}"
                                            class="btn btn-sm btn-outline-warning"
                                            title="Edit"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteModal"
                                            data-category-id="{{ $category->id }}"
                                            data-category-name="{{ $category->name }}"
                                            data-category-products="{{ $category->products()->count() }}"
                                            onclick="setDeleteModal(this)"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>

                                    <div class="fw-semibold">
                                        Tidak ada kategori ditemukan
                                    </div>

                                    @if (request('search'))
                                        <div class="small mt-1">
                                            Tidak ada hasil untuk
                                            "<strong>{{ request('search') }}</strong>"
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if ($categories->hasPages())
            <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center py-3 px-4">
                <div class="text-muted small">
                    Menampilkan <strong>{{ $categories->firstItem() }}</strong> –
                    <strong>{{ $categories->lastItem() }}</strong> dari
                    <strong>{{ $categories->total() }}</strong> kategori
                </div>

                {{ $categories->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    {{-- Delete Confirmation Modal --}}
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0">
                <div class="modal-header bg-danger text-white border-0">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p class="mb-2">
                        Anda yakin ingin menghapus kategori <strong id="categoryName"></strong>?
                    </p>
                    <p class="mb-0 small text-muted">
                        Kategori ini memiliki <span id="productCount" class="fw-semibold"></span> produk.
                    </p>
                </div>

                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>

                    <form id="deleteForm" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i>
                            Hapus Kategori
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    function setDeleteModal(button) {
        const categoryId = button.getAttribute('data-category-id');
        const categoryName = button.getAttribute('data-category-name');
        const productCount = button.getAttribute('data-category-products');

        document.getElementById('categoryName').textContent = categoryName;
        document.getElementById('productCount').textContent = productCount;

        const form = document.getElementById('deleteForm');
        form.action = `{{ route('categories.destroy', ':id') }}`.replace(':id', categoryId);
    }

    // Auto-hide alert setelah 4 detik
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => {
            bootstrap.Alert.getOrCreateInstance(el).close();
        });
    }, 4000);
</script>
@endpush
