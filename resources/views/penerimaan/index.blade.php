
@extends('layouts.app')

@section('title', 'Penerimaan Bahan Baku')

@section('content')

<style>
    .filter-penerimaan {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 18px 0;
        flex-wrap: wrap;
    }

    .filter-penerimaan .search-box {
        flex: 1;
        min-width: 250px;
    }

    .filter-penerimaan .date-box {
        width: 190px;
    }

    .filter-penerimaan input {
        width: 100%;
        height: 42px;
        padding: 10px 12px;
        border: 1px solid #d5dce2;
        border-radius: 7px;
        box-sizing: border-box;
    }

    .filter-penerimaan button,
    .filter-penerimaan a {
        height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 18px;
        white-space: nowrap;
        box-sizing: border-box;
    }

    @media(max-width: 650px) {
        .filter-penerimaan .search-box,
        .filter-penerimaan .date-box {
            width: 100%;
            flex: 1 1 100%;
        }
    }
</style>

<div class="actions" style="justify-content:space-between">
    <h1>Penerimaan Bahan Baku</h1>

    <a class="btn" href="{{ route('penerimaan.create') }}">
        + Catat Penerimaan
    </a>
</div>

<div class="card">

    <h2>Riwayat Penerimaan</h2>

    <p class="muted">
        Cari dan lihat seluruh riwayat bahan baku yang diterima.
    </p>

    {{-- PENCARIAN DAN FILTER --}}
    <form method="GET"
          action="{{ route('penerimaan.index') }}"
          class="filter-penerimaan">

        <div class="search-box">
            <input
                type="text"
                name="search"
                placeholder="Cari kode, supplier, atau nama bahan..."
                value="{{ request('search') }}"
            >
        </div>

        <div class="date-box">
            <input
                type="date"
                name="tanggal"
                value="{{ request('tanggal') }}"
            >
        </div>

        <button type="submit">
            Cari
        </button>

        <a href="{{ route('penerimaan.index') }}"
           class="btn btn-secondary"
           style="text-decoration:none">
            Reset
        </a>

    </form>

    {{-- TABEL PENERIMAAN --}}
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode Penerimaan</th>
                    <th>Supplier</th>
                    <th>Tanggal</th>
                    <th>Nama Bahan</th>
                    <th>Jenis Bahan</th>
                    <th>Jumlah Diterima</th>
                    <th>Berat (Kg)</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($details as $d)
                    <tr>
                        <td>
                            {{ $d->penerimaan->kode_penerimaan ?? '-' }}
                        </td>

                        <td>
                            {{ $d->penerimaan->supplier->nama_supplier ?? '-' }}
                        </td>

                        <td>
                            {{ $d->penerimaan?->tanggal
                                ? \Carbon\Carbon::parse($d->penerimaan->tanggal)->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td>
                            {{ $d->bahanBaku->nama_bahan ?? '-' }}
                        </td>

                        <td>
                            @if(($d->bahanBaku->jenis_bahan ?? '') == 'ayam_hidup')
                                Ayam Hidup
                            @else
                                Bahan Pendukung
                            @endif
                        </td>

                        <td>
                            @if(($d->bahanBaku->jenis_bahan ?? '') == 'ayam_hidup')
                                {{ number_format($d->jumlah_ekor, 0, ',', '.') }} ekor
                            @else
                                {{ number_format($d->jumlah_satuan, 2, ',', '.') }}
                                {{ $d->bahanBaku->satuan ?? '' }}
                            @endif
                        </td>

                        <td>
                            @if(($d->bahanBaku->jenis_bahan ?? '') == 'ayam_hidup')
                                {{ number_format($d->berat_kg, 2, ',', '.') }} kg
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            {{ $d->penerimaan->keterangan ?? '-' }}
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" style="text-align:center">
                            Tidak ada data penerimaan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:15px">
        {{ $details->links() }}
    </div>

</div>

@endsection
