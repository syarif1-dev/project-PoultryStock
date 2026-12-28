
@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<style>
.admin-dashboard {
    max-width: 1500px;
    font-family: 'Inter', sans-serif;
}

/* HEADING */
.dashboard-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 25px;
}

.dashboard-heading h1 {
    margin: 0 0 7px;
    font-size: 27px;
    font-weight: 800;
    color: #24563F;
}

.dashboard-heading .muted {
    color: #64776C;
    font-size: 14px;
}

.dashboard-date {
    background: #E5F0E8;
    color: #28664F;
    padding: 10px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    border: 1px solid #D7E8DB;
    white-space: nowrap;
}

/* WELCOME BANNER */
.dashboard-welcome {
    background: linear-gradient(120deg, #28664F, #43866B);
    color: #FFFFFF;
    padding: 29px;
    border-radius: 14px;
    margin-bottom: 28px;
    box-shadow: 0 5px 15px rgba(40,102,79,.10);
}

.dashboard-welcome h2 {
    margin: 0 0 10px;
    font-size: 23px;
    font-weight: 700;
    color: #FFFFFF !important;
}

.dashboard-welcome p {
    margin: 0;
    color: #F1F7F3 !important;
    font-size: 15px;
    line-height: 1.7;
}

/* SECTION */
.dashboard-section-title {
    font-size: 18px;
    font-weight: 700;
    color: #294B39;
    margin: 27px 0 16px;
}

/* CARDS */
.dashboard-cards {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 17px;
}

.dashboard-card {
    display: block;
    background: #FFFFFF;
    border: 1px solid #E1EAE2;
    border-radius: 13px;
    padding: 20px;
    text-decoration: none;
    color: #263B31;
    transition: .2s ease;
    min-height: 155px;
    box-shadow: 0 3px 10px rgba(40,70,50,.035);
}

.dashboard-card:hover {
    transform: translateY(-4px);
    border-color: #8DB9A0;
    box-shadow: 0 8px 22px rgba(40,102,79,.09);
}

.dashboard-card-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 19px;
}

.dashboard-icon {
    width: 42px;
    height: 42px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    background: #EAF3ED;
}

.dashboard-arrow {
    color: #91A49A;
    font-size: 18px;
}

.dashboard-label {
    color: #66776D;
    font-size: 13px;
    margin-bottom: 7px;
    font-weight: 500;
}

.dashboard-value {
    font-size: 26px;
    font-weight: 800;
    color: #24563F;
}

.dashboard-unit {
    font-size: 13px;
    color: #718078;
    font-weight: 400;
}

/* QUICK ACCESS */
.dashboard-bottom {
    margin-top: 27px;
    background: #FFFFFF;
    border: 1px solid #E1EAE2;
    border-radius: 13px;
    padding: 22px;
}

.dashboard-bottom h3 {
    font-size: 17px;
    color: #294B39;
    font-weight: 700;
    margin: 0 0 17px;
}

.dashboard-shortcuts {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 13px;
}

.dashboard-shortcut {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 14px;
    border-radius: 10px;
    background: #F3F7F3;
    border: 1px solid #E5EDE5;
    color: #365644;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: .2s;
}

.dashboard-shortcut:hover {
    background: #E5F0E8;
    color: #24563F;
    border-color: #C9DFCE;
}

.dashboard-shortcut span {
    font-size: 20px;
    color: #398064;
}

/* RESPONSIVE */
@media(max-width: 1050px) {
    .dashboard-cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 600px) {
    .dashboard-cards,
    .dashboard-shortcuts {
        grid-template-columns: 1fr;
    }

    .dashboard-heading h1 {
        font-size: 23px;
    }

    .dashboard-welcome {
        padding: 22px;
    }
}
</style>

<div class="admin-dashboard">

    <!-- HEADING -->
    <div class="dashboard-heading">
        <div>
            <h1>Dashboard Admin</h1>
            <p class="muted">
                Pantau persediaan dan aktivitas operasional PoultryStock.
            </p>
        </div>

        <div class="dashboard-date">
            <span id="dashboard-date">Memuat tanggal...</span>
        </div>
    </div>

    <!-- WELCOME -->
    <div class="dashboard-welcome">
        <h2>
            Selamat Datang, {{ auth()->user()->nama ?: auth()->user()->name }}!
        </h2>
        <p>
            Kelola data persediaan, pelanggan, supplier, serta transaksi dalam satu halaman.
        </p>
    </div>

    <!-- RINGKASAN PERSEDIAAN -->
    <div class="dashboard-section-title">Ringkasan Persediaan</div>

    <div class="dashboard-cards">

        <a href="{{ route('bahan_baku.index') }}" class="dashboard-card">
            <div class="dashboard-card-top">
                <div class="dashboard-icon">📦</div>
                <span class="dashboard-arrow">↗</span>
            </div>
            <div class="dashboard-label">Stok Bahan Baku</div>
            <div class="dashboard-value">
                {{ number_format($totalBahanBaku ?? 0, 2, ',', '.') }}
                <span class="dashboard-unit">kg</span>
            </div>
        </a>

        <a href="{{ route('bahan_baku.index') }}" class="dashboard-card">
            <div class="dashboard-card-top">
                <div class="dashboard-icon">🐔</div>
                <span class="dashboard-arrow">↗</span>
            </div>
            <div class="dashboard-label">Ayam Hidup</div>
            <div class="dashboard-value">
                {{ number_format($totalEkor ?? 0, 0, ',', '.') }}
                <span class="dashboard-unit">ekor</span>
            </div>
        </a>

        <a href="{{ route('produk.index') }}" class="dashboard-card">
            <div class="dashboard-card-top">
                <div class="dashboard-icon">🧺</div>
                <span class="dashboard-arrow">↗</span>
            </div>
            <div class="dashboard-label">Stok Produk Jadi</div>
            <div class="dashboard-value">
                {{ number_format($totalProdukJadi ?? 0, 2, ',', '.') }}
                <span class="dashboard-unit">kg</span>
            </div>
        </a>

        <a href="{{ route('suppliers.index') }}" class="dashboard-card">
            <div class="dashboard-card-top">
                <div class="dashboard-icon">🏢</div>
                <span class="dashboard-arrow">↗</span>
            </div>
            <div class="dashboard-label">Total Supplier</div>
            <div class="dashboard-value">
                {{ number_format($totalSupplier ?? 0) }}
            </div>
        </a>

        <a href="{{ route('pelanggan.index') }}" class="dashboard-card">
            <div class="dashboard-card-top">
                <div class="dashboard-icon">👥</div>
                <span class="dashboard-arrow">↗</span>
            </div>
            <div class="dashboard-label">Pelanggan Aktif</div>
            <div class="dashboard-value">
                {{ number_format($totalPelangganAktif ?? 0) }}
            </div>
        </a>

    </div>

    <!-- RINGKASAN TRANSAKSI -->
    <div class="dashboard-section-title">Ringkasan Transaksi</div>

    <div class="dashboard-cards">

        <a href="{{ route('penjualan.index') }}" class="dashboard-card">
            <div class="dashboard-card-top">
                <div class="dashboard-icon">📤</div>
                <span class="dashboard-arrow">↗</span>
            </div>
            <div class="dashboard-label">Barang Keluar</div>
            <div class="dashboard-value">
                {{ number_format($totalPenjualan ?? 0) }}
                <span class="dashboard-unit">transaksi</span>
            </div>
        </a>

    </div>

    <!-- AKSES CEPAT -->
    <div class="dashboard-bottom">
        <h3>Akses Cepat</h3>

        <div class="dashboard-shortcuts">

            <a href="{{ route('penjualan.create') }}" class="dashboard-shortcut">
                <span>＋</span> Catat Barang Keluar
            </a>

            <a href="{{ route('pelanggan.create') }}" class="dashboard-shortcut">
                <span>＋</span> Tambah Pelanggan
            </a>

            <a href="{{ route('suppliers.create') }}" class="dashboard-shortcut">
                <span>＋</span> Tambah Supplier
            </a>

        </div>
    </div>

</div>

<!-- TANGGAL OTOMATIS -->
<script>
function updateDashboardDate() {
    const sekarang = new Date();

    const tanggal = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta',
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    }).format(sekarang);

    const elemenTanggal = document.getElementById('dashboard-date');

    if (elemenTanggal) {
        elemenTanggal.textContent = tanggal;
    }
}

updateDashboardDate();
setInterval(updateDashboardDate, 60000);
</script>

@endsection
