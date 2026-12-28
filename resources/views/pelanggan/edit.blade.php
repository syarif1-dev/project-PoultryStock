
@extends('layouts.app')

@section('title', 'Edit Pelanggan')

@section('content')

<div class="actions" style="justify-content:space-between; align-items:center">
    <div>
        <h1>Edit Pelanggan</h1>
        <p class="muted">Perbarui informasi pelanggan PoultryStock.</p>
    </div>

    <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

<div class="card" style="max-width:750px">

    <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Perusahaan *</label>
        <input type="text"
               name="nama_perusahaan"
               value="{{ old('nama_perusahaan', $pelanggan->nama_perusahaan) }}"
               required>

        <label>Nama PIC</label>
        <input type="text"
               name="nama_pic"
               value="{{ old('nama_pic', $pelanggan->nama_pic) }}">

        <label>Nomor Telepon</label>
        <input type="text"
               name="no_telepon"
               value="{{ old('no_telepon', $pelanggan->no_telepon) }}">

        <label>Email</label>
        <input type="email"
               name="email"
               value="{{ old('email', $pelanggan->email) }}">

        <label>Alamat</label>
        <textarea name="alamat" rows="4">{{ old('alamat', $pelanggan->alamat) }}</textarea>

        <label>Status Pelanggan</label>
        <select name="is_active">
            <option value="1" {{ old('is_active', $pelanggan->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>
                Aktif
            </option>
            <option value="0" {{ old('is_active', $pelanggan->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>
                Nonaktif
            </option>
        </select>

        <div class="actions" style="margin-top:22px">
            <button type="submit">Simpan Perubahan</button>

            <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
                Batal
            </a>
        </div>

    </form>

</div>

@endsection
