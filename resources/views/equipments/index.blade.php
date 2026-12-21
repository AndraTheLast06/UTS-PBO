@extends('layouts.app')

@section('title', 'Data Inventaris')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Data Inventaris</h2>
        <p class="text-muted mb-0">Daftar seluruh barang inventaris.</p>
    </div>

    <a href="{{ route('equipments.create') }}" class="btn btn-primary">
        + Tambah Barang
    </a>
</div>

{{-- Form pencarian dan filter --}}
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('equipments.index') }}" method="GET">
            <div class="row g-2">
                <div class="col-md-4">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari kode, nama, atau merek..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-3">
                    <select name="category_id" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="condition" class="form-select">
                        <option value="">Semua Kondisi</option>
                        <option value="baik" {{ request('condition') == 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="perlu servis" {{ request('condition') == 'perlu servis' ? 'selected' : '' }}>Perlu Servis</option>
                        <option value="rusak" {{ request('condition') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Cari</button>
                    <a href="{{ route('equipments.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Tabel inventaris --}}
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Merek</th>
                        <th>Kondisi</th>
                        <th width="190">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($equipments as $equipment)
                        <tr>
                            <td>{{ $equipments->firstItem() + $loop->index }}</td>
                            <td>{{ $equipment->code }}</td>
                            <td>{{ $equipment->name }}</td>
                            <td>{{ $equipment->category->category_name ?? '-' }}</td>
                            <td>{{ $equipment->brand ?? '-' }}</td>
                            <td>
                                @if ($equipment->condition == 'baik')
                                    <span class="badge bg-success">Baik</span>
                                @elseif ($equipment->condition == 'perlu servis')
                                    <span class="badge bg-warning text-dark">Perlu Servis</span>
                                @else
                                    <span class="badge bg-danger">Rusak</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('equipments.show', $equipment->id) }}"
                                       class="btn btn-info btn-sm text-white">Detail</a>

                                    <a href="{{ route('equipments.edit', $equipment->id) }}"
                                       class="btn btn-warning btn-sm">Edit</a>

                                    <form action="{{ route('equipments.destroy', $equipment->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Data inventaris tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $equipments->links() }}
        </div>
    </div>
</div>
@endsection
