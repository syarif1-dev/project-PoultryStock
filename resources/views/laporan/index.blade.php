
@extends('layouts.app')

@section('title', 'Laporan')

@section('content')

<style>
    .report-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin: 22px 0;
    }

    .summary-card {
        background: #183b32;
        color: #fff;
        padding: 22px;
        border-radius: 12px;
        min-height: 135px;
    }

    .summary-card .summary-label {
        color: #d1e7dd;
        font-size: 14px;
        margin-bottom: 14px;
    }

    .summary-card .summary-value {
        font-size: 28px;
        font-weight: bold;
    }

    .summary-card .summary-note {
        color: #d1e7dd;
        font-size: 12px;
        margin-top: 7px;
    }

    .report-menu {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }

    .report-menu button {
        display: block;
        width: 100%;
        padding: 18px;
        border: 1px solid #e5e9ee;
        border-radius: 10px;
        background: #fff;
        color: #243041;
        text-align: left;
        font-size: 15px;
        font-weight: bold;
        cursor: pointer;
    }

    .report-menu button:hover {
        border-color: #23634f;
        background: #eaf3ef;
    }

    .report-menu button.active {
        background: #183b32;
        color: #fff;
        border-color: #183b32;
    }

    .report-section {
        display: none;
    }

    .report-section.active {
        display: block;
    }

    @media(max-width: 750px) {
        .report-summary,
        .report-menu {
            grid-template-columns: 1fr;
        }
    }
</style>

<h1>Laporan</h1>
<p class="muted">Ringkasan informasi stok dan aktivitas produksi PoultryStock.</p>

{{-- RINGKASAN --}}
<div class="report-summary">
    <div class="summary-card">
        <div class="summary-label">Stok Ayam Hidup</div>
        <div class="summary-value">
            {{ number_format($totalStokEkor, 0, ',', '.') }}
            <span style="font-size:15px">ekor</span>
        </div>
        <div class="summary-note">Total persediaan ayam hidup</div>
    </div>

    <div class="summary-card">
        <div class="summary-label">Stok Produk Jadi</div>
        <div class="summary-value">
            {{ number_format($totalStokProduk, 2, ',', '.') }}
            <span style="font-size:15px">kg</span>
        </div>
        <div class="summary-note">Total seluruh stok produk</div>
    </div>

    <div class="summary-card">
        <div class="summary-label">Produksi Bulan Ini</div>
        <div class="summary-value">
            {{ number_format($totalProduksiBulanIni, 0, ',', '.') }}
            <span style="font-size:15px">kali</span>
        </div>
        <div class="summary-note">Jumlah pencatatan produksi bulan ini</div>
    </div>
</div>

{{-- PILIHAN LAPORAN --}}
<h2>Jenis Laporan</h2>

<div class="report-menu">
    <button type="button" class="active" data-target="stok-bahan">
        📦 Laporan Stok Bahan Baku
    </button>

    <button type="button" data-target="stok-produk">
        🍗 Laporan Stok Produk Jadi
    </button>

    <button type="button" data-target="laporan-produksi">
        🏭 Laporan Produksi
    </button>
</div>

{{-- STOK BAHAN BAKU --}}
<div class="card report-section active" id="stok-bahan">
    <h2>Stok Bahan Baku</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama Bahan</th>
                    <th>Jenis</th>
                    <th>Stok Ekor</th>
                    <th>Stok Kg</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bahan as $b)
                    <tr>
                        <td>{{ $b->nama_bahan }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $b->jenis_bahan)) }}</td>
                        <td>{{ $b->stok_ekor }}</td>
                        <td>{{ $b->stok_kg }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada data bahan baku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- STOK PRODUK JADI --}}
<div class="card report-section" id="stok-produk">
    <h2>Stok Produk Jadi</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Jumlah Stok (Kg)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stok as $s)
                    <tr>
                        <td>{{ $s->produk->nama_produk ?? '-' }}</td>
                        <td>{{ number_format($s->jumlah_kg, 2, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2">Belum ada stok produk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- LAPORAN PRODUKSI --}}
<div class="card report-section" id="laporan-produksi">
    <h2>Laporan Produksi</h2>

    <div style="display:flex; gap:10px; margin-bottom:18px; flex-wrap:wrap;">

        <a href="{{ route('laporan.produksi.pdf', request()->only('tanggal_mulai', 'tanggal_akhir')) }}"
           style="background:#b42318; color:white; padding:9px 15px; border-radius:6px; text-decoration:none;">
            Export PDF
        </a>

        <a href="{{ route('laporan.produksi.excel', request()->only('tanggal_mulai', 'tanggal_akhir')) }}"
           style="background:#198754; color:white; padding:9px 15px; border-radius:6px; text-decoration:none;">
            Export Excel
        </a>

    </div>

    {{-- FILTER LAPORAN PRODUKSI --}}
    <form method="GET" action="{{ route('laporan.index') }}"
          style="display:flex; gap:10px; flex-wrap:wrap; align-items:end; margin-bottom:16px;">

        <div>
            <label>Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai"
                   value="{{ request('tanggal_mulai') }}"
                   style="width:165px; padding:8px;">
        </div>

        <div>
            <label>Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir"
                   value="{{ request('tanggal_akhir') }}"
                   style="width:165px; padding:8px;">
        </div>

        <button type="submit" style="padding:9px 14px;">
            Terapkan Filter
        </button>

        <a href="{{ route('laporan.index') }}"
           style="padding:9px 14px; background:#e5e7eb; color:#243041; border-radius:6px; text-decoration:none;">
            Reset
        </a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode Produksi</th>
                    <th>Tanggal</th>
                    <th>Bahan (Kg)</th>
                    <th>Hasil (Kg)</th>
                    <th>Yield</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produksi as $p)
                    <tr>
                        <td>{{ $p->kode_produksi }}</td>
                        <td>{{ $p->tanggal }}</td>
                        <td>{{ $p->total_bahan_kg }}</td>
                        <td>{{ $p->total_hasil_kg }}</td>
                        <td>{{ $p->yield_persen }}%</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Belum ada data produksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $produksi->links() }}
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const buttons = document.querySelectorAll('.report-menu button');
        const sections = document.querySelectorAll('.report-section');

        buttons.forEach(button => {
            button.addEventListener('click', function () {
                const target = this.dataset.target;

                buttons.forEach(item => item.classList.remove('active'));
                sections.forEach(section => section.classList.remove('active'));

                this.classList.add('active');
                document.getElementById(target).classList.add('active');
            });
        });
    });
</script>

@endsection
