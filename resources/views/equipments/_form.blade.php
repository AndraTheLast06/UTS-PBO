<div class="mb-3">
    <label for="category_id" class="form-label">Kategori</label>
    <select name="category_id" id="category_id"
            class="form-select @error('category_id') is-invalid @enderror">
        <option value="">-- Pilih Kategori --</option>

        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                {{ old('category_id', isset($equipment) ? $equipment->category_id : '') == $category->id ? 'selected' : '' }}>
                {{ $category->category_name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="code" class="form-label">Kode Barang</label>
    <input type="text" name="code" id="code"
           class="form-control @error('code') is-invalid @enderror"
           value="{{ old('code', isset($equipment) ? $equipment->code : '') }}"
           placeholder="Contoh: INV001">
    @error('code')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="name" class="form-label">Nama Barang</label>
    <input type="text" name="name" id="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', isset($equipment) ? $equipment->name : '') }}"
           placeholder="Masukkan nama barang">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="brand" class="form-label">Merek</label>
    <input type="text" name="brand" id="brand"
           class="form-control @error('brand') is-invalid @enderror"
           value="{{ old('brand', isset($equipment) ? $equipment->brand : '') }}"
           placeholder="Masukkan merek barang">
    @error('brand')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="condition" class="form-label">Kondisi Barang</label>
    <select name="condition" id="condition"
            class="form-select @error('condition') is-invalid @enderror">
        <option value="">-- Pilih Kondisi --</option>
        <option value="baik" {{ old('condition', isset($equipment) ? $equipment->condition : '') == 'baik' ? 'selected' : '' }}>Baik</option>
        <option value="perlu servis" {{ old('condition', isset($equipment) ? $equipment->condition : '') == 'perlu servis' ? 'selected' : '' }}>Perlu Servis</option>
        <option value="rusak" {{ old('condition', isset($equipment) ? $equipment->condition : '') == 'rusak' ? 'selected' : '' }}>Rusak</option>
    </select>
    @error('condition')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">{{ $buttonText }}</button>
<a href="{{ route('equipments.index') }}" class="btn btn-secondary">Kembali</a>
