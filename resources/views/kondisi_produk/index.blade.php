 
@extends('layouts.app')

@section('title', 'Kondisi Produk')

@section('content')

<style>
    .kondisi-container {
        max-width: 1500px;
        margin: 0 auto;
    }

    .kondisi-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .kondisi-header h2 {
        margin: 0;
        color: #263B31;
        font-size: 25px;
        font-weight: 700;
    }

    .kondisi-header p {
        margin: 6px 0 0;
        color: #66776D;
        font-size: 14px;
    }

    .btn-tambah {
        background: #28664F;
        color: white;
        padding: 11px 18px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-tambah:hover {
        background: #1F503E;
        color: white;
    }

    .kondisi-card {
        background: white;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 25px;
        box-shadow: 0 3px 12px rgba(38, 59, 49, .06);
    }

    .kondisi-card h3 {
        color: #263B31;
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 18px;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .kondisi-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .kondisi-table th {
        background: #EAF3ED;
        color: #28664F;
        font-size: 13px;
        font-weight: 700;
        padding: 14px;
        text-align: left;
        white-space: nowrap;
    }

    .kondisi-table td {
        padding: 14px;
        border-bottom: 1px solid #EDF1EE;
        color: #43564B;
        font-size: 13px;
        vertical-align: middle;
    }

    .kondisi-table tbody tr:hover {
        background: #FAFCFA;
    }

    .status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-menunggu {
        background: #FFF3D6;
        color: #946200;
    }

    .status-diolah {
        background: #E1F2E8;
        color: #28664F;
    }

    .status-lama {
        background: #EEF0F1;
        color: #667078;
    }

    .empty-data {
        text-align: center;
        padding: 30px !important;
        color: #89968E !important;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        color: #43564B;
        font-size: 13px;
        font-weight: 600;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #DCE5DE;
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: #263B31;
        font-size: 13px;
        box-sizing: border-box;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #3D8065;
        box-shadow: 0 0 0 3px rgba(61, 128, 101, .10);
    }

    .btn-simpan {
        margin-top: 18px;
        background: #28664F;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 11px 20px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-simpan:hover {
        background: #1F503E;
    }

    .alert-success {
        background: #E1F2E8;
        color: #28664F;
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .alert-error {
        background: #FCE8E8;
        color: #A83232;
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .pagination-wrapper {
        margin-top: 18px;
    }

    @media (max-width: 700px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }

        .kondisi-card {
            padding: 16px;
        }
    }
</style>

<div class="kondisi-container">

    <div class="kondisi-header">
        <div>
            <h2>Kondisi Produk</h2>
            <p>Kelola pencatatan produk rusak dan proses pengolahan ulang.</p>
        </div>

        <a href="{{ route('kondisi-produk.create') }}" class="btn-tambah">
            + Catat Produk Rusak
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 6px 0 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- TABEL KONDISI PRODUK --}}
    <div class="kondisi-card">
        <h3>Data Kondisi Produk</h3>

        <div class="table-wrapper">
            <table class="kondisi-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Berat (kg)</th>
                        <th>Kondisi</th>
                        <th>Alasan</th>
                        <th>Status Penanganan</th>
                        <th>Tanggal Dicatat</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($items as $i)
                        <tr>
                            <td>{{ $items->firstItem() + $loop->index }}</td>

                            <td>
                                <strong>
                                    {{ $i->hasilProduksi->produk->nama_produk ?? '-' }}
                                </strong>
                            </td>

                            <td>{{ number_format($i->berat_produk_kg, 2, ',', '.') }}</td>

                            <td>
                                {{ ucfirst($i->kondisi ?? '-') }}
                            </td>

                            <td>{{ $i->alasan ?? '-' }}</td>

                            <td>
                                @if($i->status_penanganan === 'menunggu')
                                    <span class="status status-menunggu">
                                        Menunggu Penanganan
                                    </span>
                                @elseif($i->status_penanganan === 'diolah_ulang')
                                    <span class="status status-diolah">
                                        Sudah Diolah Ulang
                                    </span>
                                @else
                                    <span class="status status-lama">
                                        {{ ucfirst(str_replace('_', ' ', $i->status_penanganan ?? '-')) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $i->tanggal_catat
                                    ? \Carbon\Carbon::parse($i->tanggal_catat)->format('d/m/Y')
                                    : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-data">
                                Belum ada data kondisi produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $items->links() }}
        </div>
    </div>

    {{-- FORM PENGOLAHAN ULANG --}}
    <div class="kondisi-card">
        <h3>Catat Pengolahan Ulang</h3>

        <p style="font-size:13px; color:#66776D; margin-top:-8px; margin-bottom:20px;">
            Pilih produk rusak yang masih menunggu penanganan untuk dicatat sebagai produk hasil olahan ulang.
        </p>

        @if($produkMenunggu->isEmpty())
            <div class="empty-data">
                Tidak ada produk yang menunggu pengolahan ulang.
            </div>
        @else
            <form action="{{ route('pengolahan-ulang.store') }}" method="POST">
                @csrf

                <div class="form-grid">

                    <div class="form-group full">
                        <label for="kondisi_produk_id">Produk Rusak</label>
                        <select name="kondisi_produk_id" id="kondisi_produk_id" required>
                            <option value="">-- Pilih Produk Rusak --</option>

                            @foreach($produkMenunggu as $i)
                                <option value="{{ $i->id }}"
                                    {{ old('kondisi_produk_id') == $i->id ? 'selected' : '' }}>
                                    {{ $i->hasilProduksi->produk->nama_produk ?? 'Produk tidak diketahui' }}
                                    - {{ number_format($i->berat_produk_kg, 2, ',', '.') }} kg
                                    ({{ $i->alasan }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="produk_tujuan_id">Produk Hasil Pengolahan Ulang</label>
                        <select name="produk_tujuan_id" id="produk_tujuan_id" required>
                            <option value="">-- Pilih Produk Tujuan --</option>

                            @foreach($produk as $p)
                                <option value="{{ $p->id }}"
                                    {{ old('produk_tujuan_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama_produk }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="berat_hasil_ulang_kg">Berat Hasil Pengolahan (kg)</label>
                        <input
                            type="number"
                            name="berat_hasil_ulang_kg"
                            id="berat_hasil_ulang_kg"
                            step="0.01"
                            min="0.01"
                            value="{{ old('berat_hasil_ulang_kg') }}"
                            placeholder="Masukkan berat hasil"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="tanggal">Tanggal Pengolahan</label>
                        <input
                            type="date"
                            name="tanggal"
                            id="tanggal"
                            value="{{ old('tanggal', date('Y-m-d')) }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>
                        <input
                            type="text"
                            name="keterangan"
                            id="keterangan"
                            value="{{ old('keterangan') }}"
                            placeholder="Keterangan tambahan (opsional)"
                        >
                    </div>

                </div>

                <button type="submit" class="btn-simpan">
                    Simpan Pengolahan Ulang
                </button>
            </form>
        @endif
    </div>

</div>

@endsection