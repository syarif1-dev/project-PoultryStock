
@extends('layouts.app')

@section('title', 'Data Bahan Baku')

@section('content')

@php
    $isAdmin = auth()->user()->role === 'admin';
@endphp

<div class="actions" style="justify-content:space-between; margin-bottom:20px">
    <div>
        <h1>Data Bahan Baku</h1>
        <p class="muted">
            {{ $isAdmin
                ? 'Kelola data dan persediaan bahan baku.'
                : 'Lihat data dan jumlah persediaan bahan baku.' }}
        </p>
    </div>

    @if($isAdmin)
        <a class="btn" href="{{ route('bahan_baku.create') }}">
            + Tambah Bahan Baku
        </a>
    @endif
</div>

<div class="card">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama Bahan</th>
                    <th>Jenis Bahan</th>
                    <th>Satuan</th>
                    <th>Stok</th>
                    <th>Berat (Kg)</th>
                    <th>Keterangan</th>

                    @if($isAdmin)
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>

            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>{{ $item->nama_bahan }}</td>

                        <td>
                            {{ $item->jenis_bahan == 'ayam_hidup'
                                ? 'Ayam Hidup'
                                : 'Bahan Pendukung' }}
                        </td>

                        <td>{{ $item->satuan }}</td>

                        <td>
                            @if($item->jenis_bahan == 'ayam_hidup')
                                {{ number_format($item->stok_ekor, 0, ',', '.') }} ekor
                            @else
                                {{ number_format($item->stok_satuan, 2, ',', '.') }}
                                {{ $item->satuan }}
                            @endif
                        </td>

                        <td>
                            @if($item->jenis_bahan == 'ayam_hidup')
                                {{ number_format($item->stok_kg, 2, ',', '.') }} kg
                            @else
                                -
                            @endif
                        </td>

                        <td>{{ $item->keterangan ?? '-' }}</td>

                        @if($isAdmin)
                            <td>
                                <div class="actions">
                                    <a class="btn btn-secondary"
                                       href="{{ route('bahan_baku.edit', $item) }}">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('bahan_baku.destroy', $item) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus bahan baku ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $isAdmin ? 7 : 6 }}">
                            Belum ada data bahan baku.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $items->links() }}

</div>

@endsection
