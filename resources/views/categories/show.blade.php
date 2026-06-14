{{-- resources/views/categories/show.blade.php --}}
@extends('layouts.master')

@section('title', 'Detail Kategori')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-tag text-primary me-2"></i>
                Detail Kategori
            </h4>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item">
                        <a href="{{ route('categories.index') }}">
                            Kategori
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        {{ $category->name }}
                    </li>
                </ol>
            </nav>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
                <i class="bi bi-pencil me-1"></i>
                Edit
            </a>

            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                Kembali
            </a>
        </div>
    </div>

    <div class="row g-3">
        {{-- Info Box --}}
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">
                        Informasi Kategori
                    </h5>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label text-muted">
                            Nama Kategori
                        </label>

                        <div class="form-control bg-light">
                            {{ $category->name }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted">
                            Slug
                        </label>

                        <div class="form-control bg-light font-monospace">
                            {{ $category->slug }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted">
                            Deskripsi
                        </label>

                        <div class="form-control bg-light" style="min-height: 100px;">
                            {{ $category->description ?? '—' }}
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label text-muted">
                            Status
                        </label>

                        <div>
                            @if ($category->is_active)
                                <span class="badge bg-success fs-6">Aktif</span>
                            @else
                                <span class="badge bg-secondary fs-6">Nonaktif</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar Stats --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="fs-2 fw-bold text-primary">
                            {{ $category->products()->count() }}
                        </div>
                        <div class="text-muted small">
                            Total Produk
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <small class="text-muted">Dibuat:</small>
                        <div class="small">
                            {{ $category->created_at->format('d M Y H:i') }}
                        </div>
                    </div>

                    <div>
                        <small class="text-muted">Diperbarui:</small>
                        <div class="small">
                            {{ $category->updated_at->format('d M Y H:i') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Produk dalam kategori --}}
    @if ($category->products()->count() > 0)
        <div class="mt-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-box-seam me-2"></i>
                        Produk dalam Kategori ({{ $category->products()->count() }})
                    </h5>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" style="font-size:.88rem;">
                            <thead style="background:#f8fafc;">
                                <tr>
                                    <th class="px-3 py-2 border-0">#</th>
                                    <th class="py-2 border-0">Nama Produk</th>
                                    <th class="py-2 border-0 text-end">Harga</th>
                                    <th class="py-2 border-0 text-center">Stok</th>
                                    <th class="py-2 border-0 text-center">Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($category->products as $product)
                                    <tr>
                                        <td class="px-3 py-2 text-muted">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="py-2">
                                            <a href="{{ route('products.show', $product) }}" class="text-decoration-none">
                                                {{ $product->name }}
                                            </a>
                                        </td>

                                        <td class="py-2 text-end fw-semibold">
                                            {{ $product->formatted_price }}
                                        </td>

                                        <td class="py-2 text-center">
                                            <span class="badge {{
                                                $product->stock === 0
                                                    ? 'bg-danger'
                                                    : ($product->stock <= 5
                                                        ? 'bg-warning text-dark'
                                                        : 'bg-success')
                                            }}">
                                                {{ $product->stock }}
                                            </span>
                                        </td>

                                        <td class="py-2 text-center">
                                            <span class="badge bg-{{ $product->status->color() }}">
                                                {{ $product->status->label() }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

@endsection
