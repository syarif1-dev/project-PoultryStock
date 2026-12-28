
@extends('layouts.app')

@section('title', 'Tambah Pelanggan')

@section('content')

<div class="actions" style="justify-content:space-between; align-items:center">
    <div>
        <h1>Tambah Pelanggan</h1>
        <p class="muted">Masukkan informasi perusahaan atau mitra baru.</p>
    </div>

    <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

<div class="card" style="max-width:750px">

    <form action="{{ route('pelanggan.store') }}" method="POST">
        @csrf

        <label>Nama Perusahaan *</label>
        <input type="text" name="nama_perusahaan"
               value="{{ old('nama_perusahaan') }}"
               placeholder="Contoh: PT Maju Bersama" required>

        <label>Nama PIC</label>
        <input type="text" name="nama_pic"
               value="{{ old('nama_pic') }}"
               placeholder="Nama penanggung jawab">

        <label>Nomor Telepon</label>
        <input type="text" name="no_telepon"
               value="{{ old('no_telepon') }}"
               placeholder="Contoh: 081234567890">

        <label>Email</label>
        <input type="email" name="email"
               value="{{ old('email') }}"
               placeholder="email@perusahaan.com">

        <label>Alamat</label>
        <textarea name="alamat" rows="4"
                  placeholder="Alamat lengkap perusahaan">{{ old('alamat') }}</textarea>

        <label>Status Pelanggan</label>
        <select name="is_active">
            <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                Aktif
            </option>
            <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>
                Nonaktif
            </option>
        </select>

        <div class="actions" style="margin-top:22px">
            <button type="submit">Simpan Pelanggan</button>

            <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
                Batal
            </a>
        </div>
    </form>

</div>

@endsection
