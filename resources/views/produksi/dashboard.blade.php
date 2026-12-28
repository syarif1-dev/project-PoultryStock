
@extends('layouts.app')

@section('title', 'Dashboard Produksi')

@section('content')

<style>
    .production-dashboard {
        max-width: 1500px;
    }

    .dashboard-heading {
        margin-bottom: 25px;
    }

    .dashboard-heading h1 {
        color: #263B31;
        font-size: 27px;
        font-weight: 700;
        margin: 0 0 7px;
    }

    .dashboard-heading p {
        color: #66776D;
        margin: 0;
        font-size: 14px;
    }

    .production-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .production-card {
        background: #fff;
        border-radius: 14px;
        padding: 23px;
        border: 1px solid #E5ECE7;
        box-shadow: 0 3px 12px rgba(38, 59, 49, 0.04);
    }

    .card-label {
        color: #66776D;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .production-card h2 {
        color: #28664F;
        font-size: 27px;
        font-weight: 700;
        margin: 0;
    }

    .card-description {
        color: #89978E;
        font-size: 12px;
        margin-top: 9px;
    }

    @media (max-width: 900px) {
        .production-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 550px) {
        .production-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="production-dashboard">

    {{-- SAPAAN DASHBOARD --}}
    <div class="dashboard-heading">
        <h1>Selamat Datang, {{ auth()->user()->name }}!</h1>
        <p>
            Senang melihat Anda kembali. Mari pantau persediaan dan aktivitas produksi hari ini.
        </p>
    </div>

    {{-- RINGKASAN DATA --}}
    <div class="production-grid">

        <div class="production-card">
            <div class="card-label">Stok Bahan Baku</div>
            <h2>{{ number_format($totalBahanBaku ?? 0, 2, ',', '.') }} kg</h2>
            <div class="card-description">
                Total persediaan bahan baku
            </div>
        </div>

        <div class="production-card">
            <div class="card-label">Ayam Hidup</div>
            <h2>{{ number_format($totalEkor ?? 0, 0, ',', '.') }}</h2>
            <div class="card-description">
                Jumlah ayam hidup tersedia
            </div>
        </div>

        <div class="production-card">
            <div class="card-label">Stok Produk Jadi</div>
            <h2>{{ number_format($totalProdukJadi ?? 0, 2, ',', '.') }} kg</h2>
            <div class="card-description">
                Total produk jadi tersedia
            </div>
        </div>

        <div class="production-card">
            <div class="card-label">Produksi Tercatat</div>
            <h2>{{ number_format($totalProduksi ?? 0) }}</h2>
            <div class="card-description">
                Jumlah seluruh data produksi
            </div>
        </div>

        <div class="production-card">
            <div class="card-label">Produk Menunggu Penanganan</div>
            <h2>{{ number_format($totalProdukBermasalah ?? 0) }}</h2>
            <div class="card-description">
                Produk rusak yang belum ditangani
            </div>
        </div>

    </div>

</div>

@endsection
