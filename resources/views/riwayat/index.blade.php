
@extends('layouts.app')

@section('title', 'Riwayat Aktivitas')

@section('content')
<h1>Riwayat Aktivitas</h1>
<p class="muted">Daftar aktivitas yang dilakukan oleh pengguna sistem PoultryStock.</p>

<div class="card">
    <h2>Aktivitas Pengguna</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Waktu</th>
                    <th>Nama Pengguna</th>
                    <th>Role</th>
                    <th>Aktivitas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($aktivitas as $a)
                    <tr>
                        <td>{{ $aktivitas->firstItem() + $loop->index }}</td>
                        <td>{{ $a->tanggal_aktivitas }}</td>
                        <td>{{ $a->user->nama ?? $a->user->name ?? 'Pengguna tidak tersedia' }}</td>
                        <td>{{ $a->user ? ucfirst($a->user->role) : '-' }}</td>
                        <td>{{ $a->aktivitas }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Belum ada aktivitas yang tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $aktivitas->links() }}
</div>
@endsection
