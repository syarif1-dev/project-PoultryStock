
@extends('layouts.app')

@section('title', 'Tambah Bahan Baku')

@section('content')
<h1>Tambah Bahan Baku</h1>

<div class="card">
    <form method="POST" action="{{ route('bahan_baku.store') }}">
        @csrf

        <label>Nama Bahan</label>
        <input
            type="text"
            name="nama_bahan"
            value="{{ old('nama_bahan') }}"
            placeholder="Contoh: Ayam Hidup, Plastik, Kardus"
            required
        >

        <label>Jenis Bahan</label>
        <select name="jenis_bahan" id="jenis_bahan" required>
            <option value="">Pilih jenis bahan</option>
            <option value="ayam_hidup" {{ old('jenis_bahan') == 'ayam_hidup' ? 'selected' : '' }}>
                Ayam Hidup
            </option>
            <option value="pendukung" {{ old('jenis_bahan') == 'pendukung' ? 'selected' : '' }}>
                Bahan Pendukung
            </option>
        </select>

        <div id="batasMinimumField" style="display:none">
            <label>Batas Minimum Ayam Hidup (Ekor)</label>
            <input
                type="number"
                name="batas_minimum_ekor"
                value="{{ old('batas_minimum_ekor', 0) }}"
                min="0"
                step="1"
            >
        </div>

        <label>Satuan</label>
        <input
            type="text"
            name="satuan"
            value="{{ old('satuan') }}"
            placeholder="Contoh: ekor, kg, pcs"
            required
        >

        <label>Keterangan</label>
        <textarea name="keterangan">{{ old('keterangan') }}</textarea>

        <div class="actions" style="margin-top:18px">
            <button type="submit">Simpan</button>
            <a class="btn btn-secondary" href="{{ route('bahan_baku.index') }}">Kembali</a>
        </div>
    </form>
</div>

<script>
    const jenisBahan = document.getElementById('jenis_bahan');
    const batasMinimumField = document.getElementById('batasMinimumField');
    const batasMinimumInput = document.querySelector('[name="batas_minimum_ekor"]');

    function toggleBatasMinimum() {
        const ayamHidup = jenisBahan.value === 'ayam_hidup';

        batasMinimumField.style.display = ayamHidup ? 'block' : 'none';
        batasMinimumInput.required = ayamHidup;
    }

    jenisBahan.addEventListener('change', toggleBatasMinimum);
    toggleBatasMinimum();
</script>
@endsection
