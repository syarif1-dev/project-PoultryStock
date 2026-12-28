@extends('layouts.app')
@section('title', 'Tambah Akun Karyawan')
@section('content')
<h1>Tambah Akun Karyawan</h1>
<div class="card">
    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        <label>Nama Lengkap</label><input name="nama" value="{{ old('nama') }}" required>
        <label>Username</label><input name="username" value="{{ old('username') }}" required>
        <label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>
        <label>Role</label>
        <select name="role" required>
            <option value="">Pilih Role</option>
            <option value="admin" @selected(old('role') === 'admin')>Admin</option>
            <option value="produksi" @selected(old('role') === 'produksi')>Staf Produksi</option>
        </select>
        <label>Password</label><input type="password" name="password" required minlength="8">
        <label>Konfirmasi Password</label><input type="password" name="password_confirmation" required minlength="8">
        <div class="actions" style="margin-top:18px"><button type="submit">Simpan Akun</button><a class="btn btn-secondary" href="{{ route('users.index') }}">Kembali</a></div>
    </form>
</div>
@endsection
