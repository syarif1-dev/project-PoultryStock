@extends('layouts.app')
@section('title', 'Edit Akun Karyawan')
@section('content')
<h1>Edit Akun Karyawan</h1>
<div class="card">
    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf @method('PUT')
        <label>Nama Lengkap</label><input name="nama" value="{{ old('nama', $user->nama ?: $user->name) }}" required>
        <label>Username</label><input name="username" value="{{ old('username', $user->username) }}" required>
        <label>Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required>
        <label>Role</label>
        <select name="role" required>
            <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
            <option value="produksi" @selected(old('role', $user->role) === 'produksi')>Staf Produksi</option>
        </select>
        <label>Password Baru <span class="muted">(kosongkan jika tidak ingin mengubah)</span></label><input type="password" name="password" minlength="8">
        <label>Konfirmasi Password Baru</label><input type="password" name="password_confirmation" minlength="8">
        <div class="actions" style="margin-top:18px"><button type="submit">Simpan Perubahan</button><a class="btn btn-secondary" href="{{ route('users.index') }}">Kembali</a></div>
    </form>
</div>
@endsection
