@extends('layouts.app')
@section('title', 'Manajemen Akun')
@section('content')
<div class="actions" style="justify-content:space-between;align-items:center">
    <h1>Manajemen Akun Karyawan</h1>
    <a class="btn" href="{{ route('users.create') }}">Tambah Akun</a>
</div>
<p class="muted">Owner dapat mengelola akun Admin dan Staf Produksi. Akun Owner dilindungi dan tidak dapat diedit, dinonaktifkan, atau dihapus dari halaman ini.</p>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($items as $item)
                <tr>
                    <td>{{ $item->nama ?: $item->name }}</td>
                    <td>{{ $item->username ?: '-' }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->role === 'produksi' ? 'Staf Produksi' : ucfirst($item->role) }}</td>
                    <td>
                        @if($item->role === 'owner')
                            <span style="color:#17603d;font-weight:600">Aktif · Dilindungi</span>
                        @elseif($item->is_active)
                            <span style="color:#17603d">Aktif</span>
                        @else
                            <span style="color:#b42318">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                    @if($item->role === 'owner')
                        <span class="muted">Tidak ada tindakan</span>
                    @else
                        <div class="actions">
                            <a class="btn btn-secondary" href="{{ route('users.edit', $item) }}">Edit</a>
                            <form method="POST" action="{{ route('users.status', $item) }}" onsubmit="return confirm('Ubah status akun ini?')">
                                @csrf @method('PATCH')
                                <button type="submit" class="{{ $item->is_active ? 'btn-secondary' : '' }}">{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                            </form>
                            <form method="POST" action="{{ route('users.destroy', $item) }}" onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger">Hapus</button>
                            </form>
                        </div>
                    @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada akun.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links() }}
</div>
@endsection
