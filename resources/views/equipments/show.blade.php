@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="mb-0">Detail Barang Inventaris</h4>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="200">Kode Barang</th>
                <td>{{ $equipment->code }}</td>
            </tr>
            <tr>
                <th>Nama Barang</th>
                <td>{{ $equipment->name }}</td>
            </tr>
            <tr>
                <th>Kategori</th>
                <td>{{ $equipment->category->category_name ?? '-' }}</td>
            </tr>
            <tr>
                <th>Merek</th>
                <td>{{ $equipment->brand ?? '-' }}</td>
            </tr>
            <tr>
                <th>Kondisi</th>
                <td>{{ ucfirst($equipment->condition) }}</td>
            </tr>
        </table>

        <a href="{{ route('equipments.edit', $equipment->id) }}"
           class="btn btn-warning">Edit</a>

        <a href="{{ route('equipments.index') }}"
           class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
