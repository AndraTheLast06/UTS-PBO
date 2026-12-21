@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="mb-0">Edit Barang Inventaris</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('equipments.update', $equipment->id) }}" method="POST">
            @csrf
            @method('PUT')

            @include('equipments._form', [
                'buttonText' => 'Perbarui Barang'
            ])
        </form>
    </div>
</div>
@endsection
