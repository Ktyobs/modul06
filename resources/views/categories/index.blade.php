@extends('layouts.app')

@section('content')
<div class="container mt-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">📂 Data Categories</h3>
        <a href="{{ route('categories.create') }}"
           class="btn btn-primary rounded-pill px-4 shadow-sm">
            + Tambah
        </a>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- STATISTICS CARD --}}
    <div class="bg-light rounded-3 p-3 mb-4 shadow-sm">
        <div class="d-flex align-items-center gap-4">
            <div>
                <small class="text-muted">Total Categories</small><br>
                <span class="fw-bold fs-4 text-primary">
                    {{ $totalCategory }}
                </span>
            </div>
        </div>
    </div>

    {{-- SEARCH --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('categories.index') }}">
                <div class="row g-3 align-items-center">

                    <div class="col-md-9">
                        <input type="text"
                               name="search"
                               class="form-control rounded-pill"
                               placeholder="Cari kategori..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit"
                                class="btn btn-primary rounded-pill w-100">
                            Cari
                        </button>

                        <a href="{{ route('categories.index') }}"
                           class="btn btn-outline-secondary rounded-pill w-100">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $key => $category)
                            <tr>
                                <td class="ps-4">{{ $key + 1 }}</td>

                                <td class="fw-semibold">
                                    {{ $category->nama_kategori }}
                                </td>

                                <td class="text-muted">
                                    {{ $category->deskripsi ?? '-' }}
                                </td>

                                <td class="text-center">

                                    <a href="{{ route('categories.edit',$category->id) }}"
                                       class="btn btn-sm btn-warning rounded-pill px-3">
                                        Edit
                                    </a>

                                    <form action="{{ route('categories.destroy',$category->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger rounded-pill px-3"
                                                onclick="return confirm('Yakin hapus data?')">
                                            Hapus
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4"
                                    class="text-center py-4 text-muted">
                                    Belum ada kategori
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>
@endsection