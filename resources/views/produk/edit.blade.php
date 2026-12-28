
@extends('layouts.app')
@section('title','Edit Produk')

@section('content')
<h1>Edit Produk</h1>

<div class="card">
    <form method="POST" action="{{ route('produk.update',$item) }}">
        @csrf
        @method('PUT')

        <label>Nama Produk</label>
        <input name="nama_produk"
            value="{{ old('nama_produk', $item->nama_produk) }}" required>

        <label>Kategori</label>
        <input name="kategori"
            value="{{ old('kategori', $item->kategori) }}">

        <label>Satuan</label>
        <input name="satuan"
            value="{{ old('satuan', $item->satuan) }}" required>

        <label>Harga Jual Default (Rp/Kg)</label>
        <input type="number" name="harga_jual"
            value="{{ old('harga_jual', $item->harga_jual) }}"
            min="0" step="0.01" required>

        <label>Batas Minimum Stok (Kg)</label>
        <input type="number" name="batas_minimum_kg"
            value="{{ old('batas_minimum_kg', $item->batas_minimum_kg) }}"
            min="0" step="0.01" required>

        <label>Keterangan</label>
        <textarea name="keterangan">{{ old('keterangan', $item->keterangan) }}</textarea>

        <div class="actions" style="margin-top:18px">
            <button type="submit">Simpan</button>
            <a class="btn btn-secondary" href="{{ route('produk.index') }}">Kembali</a>
        </div>
    </form>
</div>
@endsection
