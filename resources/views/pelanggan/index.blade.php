
@extends('layouts.app')

@section('title', 'Data Pelanggan')

@section('content')

<div class="actions" style="justify-content:space-between; align-items:center; margin-bottom:18px">
    <div>
        <h1>Data Pelanggan</h1>
        <p class="muted">Kelola data pelanggan perusahaan dan mitra PoultryStock.</p>
    </div>

    <a href="{{ route('pelanggan.create') }}" class="btn">
        + Tambah Pelanggan
    </a>
</div>

@if(session('success'))
    <div class="alert">{{ session('success') }}</div>
@endif

<div class="card">

    <form method="GET" action="{{ route('pelanggan.index') }}"
          class="actions" style="margin-bottom:18px">

        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari nama perusahaan, PIC, atau nomor telepon..."
               style="flex:1; min-width:220px">

        <button type="submit">Cari</button>

        @if(request('search'))
            <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
                Reset
            </a>
        @endif
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Perusahaan</th>
                    <th>Nama PIC</th>
                    <th>No. Telepon</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pelanggan as $item)
                    <tr>
                        <td>{{ $pelanggan->firstItem() + $loop->index }}</td>
                        <td><strong>{{ $item->nama_perusahaan }}</strong></td>
                        <td>{{ $item->nama_pic ?: '-' }}</td>
                        <td>{{ $item->no_telepon ?: '-' }}</td>
                        <td>{{ $item->email ?: '-' }}</td>
                        <td>
                            @if($item->is_active)
                                <span style="color:#16804a; font-weight:bold">Aktif</span>
                            @else
                                <span style="color:#b42318; font-weight:bold">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('pelanggan.edit', $item->id) }}"
                                   class="btn btn-secondary">
                                    Edit
                                </a>

                                <form action="{{ route('pelanggan.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:25px">
                            Belum ada data pelanggan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:18px">
        {{ $pelanggan->links() }}
    </div>

</div>

@endsection
