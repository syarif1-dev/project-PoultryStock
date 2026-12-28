@extends('layouts.app')

@section('title', 'Barang Keluar')

@section('content')

<div class="actions" style="justify-content:space-between">
    <h1>Barang Keluar</h1>

    <a href="{{ route('penjualan.create') }}" class="btn">
        + Catat Barang Keluar
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <h2>Riwayat Barang Keluar</h2>
    <p class="muted">
        Daftar transaksi penjualan dan pengeluaran produk.
    </p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode Penjualan</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Produk Keluar</th>
                    <th>Total Berat</th>
                    <th>Total Harga</th>
                    <th>Dicatat Oleh</th>
                </tr>
            </thead>

            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>{{ $item->kode_penjualan }}</td>

                        <td>
                            {{ $item->pelanggan->nama_perusahaan ?? 'Umum' }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                        </td>

                        <td>
                            @foreach($item->detailPenjualan as $detail)
                                <div style="margin-bottom:5px">
                                    {{ $detail->produk->nama_produk ?? '-' }}
                                </div>
                            @endforeach
                        </td>

                        <td>
                            {{ number_format($item->detailPenjualan->sum('jumlah_kg'), 2, ',', '.') }}
                            kg
                        </td>

                        <td>
                            Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $item->user->nama ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center">
                            Belum ada transaksi barang keluar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:15px">
        {{ $items->links() }}
    </div>
</div>

@endsection