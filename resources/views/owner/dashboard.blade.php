
@extends('layouts.app')

@section('title', 'Dashboard Owner')

@section('content')

<h1>Dashboard Owner</h1>
<p class="muted">Ringkasan penjualan, keuangan, persediaan, dan produksi PoultryStock.</p>

<style>
    .owner-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .owner-card {
        background: #fff;
        border: 1px solid #e5e9ee;
        border-radius: 10px;
        padding: 20px;
    }

    .owner-card .muted {
        font-size: 14px;
    }

    .owner-card h2 {
        margin: 12px 0 0;
        font-size: 24px;
    }

    .warning-section {
        margin-top: 24px;
        background: #fff;
        border: 1px solid #e5e9ee;
        border-radius: 10px;
        padding: 20px;
    }

    .warning-section h2 {
        margin-top: 0;
        font-size: 20px;
    }

    .warning-item {
        padding: 13px 15px;
        margin-top: 10px;
        border: 1px solid #f1d6a5;
        background: #fff9ed;
        border-radius: 8px;
    }

    .warning-item strong {
        display: block;
        margin-bottom: 5px;
    }

    .warning-empty {
        padding: 15px;
        background: #f0f8f3;
        border-radius: 8px;
        color: #246b48;
    }

    @media(max-width: 900px) {
        .owner-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 550px) {
        .owner-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="owner-grid">

    <div class="owner-card">
        <div class="muted">Penjualan Bulan Ini</div>
        <h2>Rp {{ number_format($totalPenjualanBulanIni ?? 0, 0, ',', '.') }}</h2>
    </div>

    <div class="owner-card">
        <div class="muted">Pengeluaran Operasional</div>
        <h2>Rp {{ number_format($totalPengeluaranBulanIni ?? 0, 0, ',', '.') }}</h2>
    </div>

    <div class="owner-card">
        <div class="muted">Selisih Penjualan dan Pengeluaran</div>
        <h2>Rp {{ number_format(($totalPenjualanBulanIni ?? 0) - ($totalPengeluaranBulanIni ?? 0), 0, ',', '.') }}</h2>
    </div>

    <div class="owner-card">
        <div class="muted">Stok Bahan Baku</div>
        <h2>{{ number_format($totalBahanBaku ?? 0, 2, ',', '.') }} kg</h2>
    </div>

    <div class="owner-card">
        <div class="muted">Ayam Hidup</div>
        <h2>{{ number_format($totalEkor ?? 0) }} ekor</h2>
    </div>

    <div class="owner-card">
        <div class="muted">Stok Produk Jadi</div>
        <h2>{{ number_format($totalProdukJadi ?? 0, 2, ',', '.') }} kg</h2>
    </div>

    <div class="owner-card">
        <div class="muted">Produksi Tercatat</div>
        <h2>{{ number_format($totalProduksi ?? 0) }} kali</h2>
    </div>

    <div class="owner-card">
        <div class="muted">Produk Bermasalah</div>
        <h2>{{ number_format($totalProdukBermasalah ?? 0) }}</h2>
    </div>

</div>

{{-- PERINGATAN STOK MENIPIS --}}
<div class="warning-section">

    <h2>Peringatan Stok Menipis</h2>
    <p class="muted">Daftar bahan baku dan produk yang stoknya sudah mencapai atau berada di bawah batas minimum.</p>

    @if(($stokAyamMenipis ?? collect())->isEmpty() && ($stokProdukMenipis ?? collect())->isEmpty())

        <div class="warning-empty">
            Semua stok yang dipantau masih berada di atas batas minimum.
        </div>

    @else

        @foreach($stokAyamMenipis ?? [] as $item)
            <div class="warning-item">
                <strong>Ayam Hidup - {{ $item->nama_bahan }}</strong>
                Stok saat ini: {{ number_format($item->stok_ekor) }} ekor
                <br>
                Batas minimum: {{ number_format($item->batas_minimum_ekor) }} ekor
            </div>
        @endforeach

        @foreach($stokProdukMenipis ?? [] as $item)
            <div class="warning-item">
                <strong>Produk: {{ $item->nama_produk }}</strong>
                Stok saat ini: {{ number_format($item->stok_normal_kg ?? 0, 2, ',', '.') }} kg
                <br>
                Batas minimum: {{ number_format($item->batas_minimum_kg, 2, ',', '.') }} kg
            </div>
        @endforeach

    @endif

</div>

@endsection
