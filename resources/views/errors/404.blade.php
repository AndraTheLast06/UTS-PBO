@extends('layouts.app')
@section('title', '404 | Data tidak ditemukan')
@section('content')
<section class="card text-center p-5 mt-4">
    <strong class="display-3 fw-bold text-danger">404</strong>
    <h2>Data tidak ditemukan</h2>
    <p class="text-secondary">Periksa kembali alamat atau pilih peralatan dari daftar inventaris.</p>
    <div><a class="btn btn-primary" href="{{ route('equipments.index') }}">Kembali ke Daftar Peralatan</a></div>
</section>
@endsection
