
@extends('layouts.app')

@section('title', 'Catat Penerimaan')

@section('content')

<h1>Catat Penerimaan Bahan Baku</h1>
<p class="muted">Catat bahan baku yang diterima dari supplier.</p>

<div class="card">
    <form method="POST" action="{{ route('penerimaan.store') }}">
        @csrf

        <label>Supplier</label>
        <select name="supplier_id" required>
            <option value="">Pilih supplier</option>
            @foreach($suppliers as $s)
                <option value="{{ $s->id }}" {{ old('supplier_id') == $s->id ? 'selected' : '' }}>
                    {{ $s->nama_supplier }}
                </option>
            @endforeach
        </select>
        @error('supplier_id') <small style="color:red">{{ $message }}</small> @enderror

        <label>Tanggal Penerimaan</label>
        <input type="date" name="tanggal"
            value="{{ old('tanggal', date('Y-m-d')) }}" required>

        <label>Bahan Baku</label>
        <select name="bahan_baku_id" id="bahan_baku_id" required>
            <option value="">Pilih bahan</option>
            @foreach($bahan as $b)
                <option
                    value="{{ $b->id }}"
                    data-jenis="{{ $b->jenis_bahan }}"
                    {{ old('bahan_baku_id') == $b->id ? 'selected' : '' }}>
                    {{ $b->nama_bahan }}
                </option>
            @endforeach
        </select>
        @error('bahan_baku_id') <small style="color:red">{{ $message }}</small> @enderror

        {{-- KHUSUS AYAM HIDUP --}}
        <div id="formAyam" style="display:none">

            <label>Jumlah Ayam Diterima (ekor)</label>
            <input type="number" name="jumlah_ekor"
                id="jumlah_ekor" min="1"
                value="{{ old('jumlah_ekor', 0) }}">
            @error('jumlah_ekor') <small style="color:red">{{ $message }}</small> @enderror

            <label>Jumlah Ayam Mati (ekor)</label>
            <input type="number" name="jumlah_mati"
                id="jumlah_mati" min="0"
                value="{{ old('jumlah_mati', 0) }}">
            <small class="muted">
                Isi jumlah ayam yang mati saat diterima. Jika tidak ada, isi 0.
            </small>
            @error('jumlah_mati') <small style="color:red">{{ $message }}</small> @enderror

            <label>Berat Ayam Layak Produksi (kg)</label>
            <input type="number" name="berat_kg"
                id="berat_kg" min="0" step="0.01"
                value="{{ old('berat_kg', 0) }}">
            @error('berat_kg') <small style="color:red">{{ $message }}</small> @enderror

        </div>

        {{-- KHUSUS BAHAN PENDUKUNG --}}
        <div id="formPendukung" style="display:none">

            <label>Jumlah Satuan</label>
            <input type="number" name="jumlah_satuan"
                id="jumlah_satuan" min="0" step="0.01"
                value="{{ old('jumlah_satuan', 0) }}">
            @error('jumlah_satuan') <small style="color:red">{{ $message }}</small> @enderror

        </div>

        <label>Keterangan</label>
        <textarea name="keterangan">{{ old('keterangan') }}</textarea>

        <div style="margin-top:16px">
            <button type="submit">Simpan Penerimaan</button>
            <a class="btn btn-secondary"
                href="{{ route('penerimaan.index') }}">Kembali</a>
        </div>

    </form>
</div>

<script>
    const pilihanBahan = document.getElementById('bahan_baku_id');

    const formAyam = document.getElementById('formAyam');
    const formPendukung = document.getElementById('formPendukung');

    const fieldAyam = [
        'jumlah_ekor',
        'jumlah_mati',
        'berat_kg'
    ];

    const fieldPendukung = [
        'jumlah_satuan'
    ];

    function aturFormBahan() {
        const option = pilihanBahan.options[pilihanBahan.selectedIndex];
        const jenis = option ? option.dataset.jenis : '';

        const isAyam = jenis === 'ayam_hidup';
        const isPendukung = jenis === 'pendukung';

        formAyam.style.display = isAyam ? 'block' : 'none';
        formPendukung.style.display = isPendukung ? 'block' : 'none';

        fieldAyam.forEach(id => {
            document.getElementById(id).disabled = !isAyam;
        });

        fieldPendukung.forEach(id => {
            document.getElementById(id).disabled = !isPendukung;
        });
    }

    pilihanBahan.addEventListener('change', aturFormBahan);

    // Mengatur tampilan saat halaman pertama dibuka
    aturFormBahan();
</script>

@endsection
