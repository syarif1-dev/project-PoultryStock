
@extends('layouts.app')
@section('title','Create Produk')

@section('content')
<h1>Create Produk</h1>

<div class="card">
    <form method="POST" action="{{ route('produk.store') }}">
        @csrf

        <label>Nama Produk</label>
        <input name="nama_produk" value="{{ old('nama_produk') }}" required>

        <label>Kategori</label>
        <input name="kategori" value="{{ old('kategori') }}">

        <label>Satuan</label>
        <input name="satuan" value="{{ old('satuan', 'kg') }}" required>

        <label>Harga Jual Default (Rp/Kg)</label>
        <input type="number" name="harga_jual"
            value="{{ old('harga_jual', 0) }}"
            min="0" step="0.01" required>

        <label>Batas Minimum Stok (Kg)</label>
        <input type="number" name="batas_minimum_kg"
            value="{{ old('batas_minimum_kg', 0) }}"
            min="0" step="0.01" required>

        <label>Keterangan</label>
        <textarea name="keterangan">{{ old('keterangan') }}</textarea>

        <div class="actions" style="margin-top:18px">
            <button type="submit">Simpan</button>
            <a class="btn btn-secondary" href="{{ route('produk.index') }}">Kembali</a>
        </div>
    </form>
</div>
@endsection
