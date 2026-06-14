{{-- resources/views/categories/edit.blade.php --}}
@extends('layouts.master')

@section('title', 'Edit Kategori')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">
            <i class="bi bi-pencil-square text-primary me-2"></i>
            Edit Kategori
        </h4>

        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    {{-- Alert Messages --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>⚠️ Gagal Menyimpan!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0" style="border-radius:12px;">
        <div class="card-body">
            <form action="{{ route('categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Kategori <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="nameInput"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="Contoh: Elektronik, Pakaian, dll"
                        value="{{ old('name', $category->name) }}"
                        required
                        onkeyup="generateSlug()"
                    >

                    @error('name')
                        <div class="invalid-feedback d-block">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Slug <span class="text-danger">*</span>
                        <small class="text-muted fw-normal">(Edit jika diperlukan)</small>
                    </label>

                    <input
                        type="text"
                        name="slug"
                        id="slugInput"
                        class="form-control @error('slug') is-invalid @enderror"
                        placeholder="slug-kategori"
                        value="{{ old('slug', $category->slug) }}"
                        required
                    >

                    @error('slug')
                        <div class="invalid-feedback d-block">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted d-block mt-2">
                        <i class="bi bi-info-circle me-1"></i>
                        Slug digunakan untuk URL yang SEO-friendly.
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Deskripsi <span class="text-muted fw-normal">(Opsional)</span>
                    </label>

                    <textarea
                        name="description"
                        class="form-control @error('description') is-invalid @enderror"
                        rows="4"
                        placeholder="Deskripsi kategori..."
                    >{{ old('description', $category->description) }}</textarea>

                    @error('description')
                        <div class="invalid-feedback d-block">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted d-block mt-2">
                        Maksimal 1000 karakter
                    </small>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input
                            type="checkbox"
                            name="is_active"
                            id="isActiveInput"
                            class="form-check-input"
                            value="1"
                            {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                        >
                        <label class="form-check-label" for="isActiveInput">
                            Kategori Aktif
                        </label>
                    </div>

                    <small class="text-muted d-block mt-2">
                        Kategori aktif akan ditampilkan di halaman produk
                    </small>
                </div>

                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Info:</strong> Kategori ini memiliki
                    <strong>{{ $category->products()->count() }}</strong> produk.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>

                <hr class="my-4">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-check-circle me-1"></i>
                        Perbarui Kategori
                    </button>

                    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    function generateSlug() {
        const nameInput = document.getElementById('nameInput');
        const slugInput = document.getElementById('slugInput');

        let slug = nameInput.value
            .toLowerCase()
            .trim()
            .replace(/[^\w\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');

        slugInput.value = slug;
    }

    // Auto-hide alert setelah 4 detik
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => {
            bootstrap.Alert.getOrCreateInstance(el).close();
        });
    }, 4000);
</script>
@endpush
