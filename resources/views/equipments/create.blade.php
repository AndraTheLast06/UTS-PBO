@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="mb-0">Tambah Barang Inventaris</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('equipments.store') }}" method="POST">
            @csrf

            @include('equipments._form', [
                'buttonText' => 'Simpan Barang'
            ])
        </form>
    </div>
</div>
@endsection
