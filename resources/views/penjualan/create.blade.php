
@extends('layouts.app')

@section('title', 'Catat Barang Keluar')

@section('content')

<div class="actions" style="justify-content:space-between; margin-bottom:20px">
    <div>
        <h1>Catat Barang Keluar</h1>
        <p class="muted">Catat produk yang dikirim kepada pelanggan dan kurangi stok secara otomatis.</p>
    </div>

    <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali data yang dimasukkan.</strong>
        <ul style="margin:8px 0 0 20px">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('penjualan.store') }}">
    @csrf

    {{-- INFORMASI TRANSAKSI --}}
    <div class="card">
        <h2>Informasi Transaksi</h2>

        <div class="form-grid">
            <div>
                <label>Pelanggan</label>
                <select name="pelanggan_id">
                    <option value="">Pelanggan umum / tanpa pelanggan</option>
                    @foreach($pelanggan as $p)
                        <option value="{{ $p->id }}"
                            {{ old('pelanggan_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_perusahaan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Tanggal Penjualan</label>
                <input type="date" name="tanggal"
                    value="{{ old('tanggal', date('Y-m-d')) }}" required>
            </div>
        </div>

        <div style="margin-top:18px">
            <label>Keterangan</label>
            <textarea name="keterangan" rows="3"
                placeholder="Masukkan keterangan jika diperlukan">{{ old('keterangan') }}</textarea>
        </div>
    </div>

    {{-- DAFTAR PRODUK --}}
    <div class="card">
        <h2>Daftar Produk Keluar</h2>
        <p class="muted">
            Isi jumlah pada produk yang dipesan. Harga otomatis mengikuti Data Produk, tetapi masih bisa diubah.
            Produk yang tidak dipesan cukup dikosongkan.
        </p>

        <div class="table-wrapper">
            <table class="produk-table">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Stok Tersedia</th>
                        <th>Jumlah (Kg)</th>
                        <th>Harga/Kg (Rp)</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($produk as $i => $p)
                        @php
                            $stokProduk = $stok->first(function ($s) use ($p) {
                                return $s->produk_id == $p->id;
                            });

                            $oldJumlah = old("items.$i.jumlah_kg");
                            $oldHarga = old("items.$i.harga_per_kg", $p->harga_jual ?? 0);
                        @endphp

                        <tr class="produk-row"
                            data-index="{{ $i }}"
                            data-produk="{{ $p->id }}"
                            data-stok="{{ $stokProduk->jumlah_kg ?? 0 }}">

                            <td>
                                <strong>{{ $p->nama_produk }}</strong>
                                <input type="hidden" class="produk-id"
                                    value="{{ $p->id }}">
                            </td>

                            <td>
                                <span class="stok-info">
                                    {{ number_format($stokProduk->jumlah_kg ?? 0, 2, ',', '.') }} kg
                                </span>
                            </td>

                            <td>
                                <input type="number" class="jumlah-input"
                                    min="0.01" step="0.01"
                                    placeholder="0"
                                    value="{{ $oldJumlah }}">
                            </td>

                            <td>
                                <input type="number" class="harga-input"
                                    min="0" step="0.01"
                                    placeholder="0"
                                    value="{{ $oldHarga }}">
                            </td>

                            <td>
                                <strong class="subtotal">Rp0</strong>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px; padding:18px; background:#f4f6f8; border-radius:8px">
            <div class="total-row">
                <span class="muted">Total Berat Keluar</span>
                <strong id="totalBerat">0 kg</strong>
            </div>

            <div class="total-row" style="margin-top:10px">
                <span class="muted">Estimasi Total Penjualan</span>
                <h2 id="totalHarga" style="margin:0; color:#216653">
                    Rp0
                </h2>
            </div>
        </div>
    </div>

    <div class="actions" style="justify-content:flex-end">
        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">
            Batal
        </a>

        <button type="submit">
            Simpan Barang Keluar
        </button>
    </div>

</form>

<style>
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .produk-table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
        margin-top: 15px;
    }

    .produk-table th,
    .produk-table td {
        padding: 12px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
        vertical-align: middle;
    }

    .produk-table th {
        background: #f4f6f8;
        white-space: nowrap;
    }

    .produk-table input {
        width: 120px;
        min-width: 100px;
    }

    .stok-info {
        font-size: 13px;
        color: #64748b;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    @media(max-width:650px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const rows = document.querySelectorAll('.produk-row');
    const totalBerat = document.getElementById('totalBerat');
    const totalHarga = document.getElementById('totalHarga');

    function rupiah(angka) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(angka);
    }

    function updateRow(row) {
        const index = row.dataset.index;

        const jumlahInput = row.querySelector('.jumlah-input');
        const hargaInput = row.querySelector('.harga-input');
        const produkInput = row.querySelector('.produk-id');

        const jumlah = parseFloat(jumlahInput.value) || 0;
        const harga = parseFloat(hargaInput.value) || 0;

        const subtotal = jumlah * harga;

        row.querySelector('.subtotal').textContent = rupiah(subtotal);

        if (jumlah > 0) {
            produkInput.name = `items[${index}][produk_id]`;
            jumlahInput.name = `items[${index}][jumlah_kg]`;
            hargaInput.name = `items[${index}][harga_per_kg]`;

            produkInput.disabled = false;
            hargaInput.required = true;
        } else {
            produkInput.removeAttribute('name');
            jumlahInput.removeAttribute('name');
            hargaInput.removeAttribute('name');

            produkInput.disabled = true;
            hargaInput.required = false;
        }
    }

    function updateTotal() {
        let berat = 0;
        let hargaTotal = 0;

        rows.forEach(row => {
            const jumlah = parseFloat(
                row.querySelector('.jumlah-input').value
            ) || 0;

            const harga = parseFloat(
                row.querySelector('.harga-input').value
            ) || 0;

            berat += jumlah;
            hargaTotal += jumlah * harga;
        });

        totalBerat.textContent =
            berat.toLocaleString('id-ID') + ' kg';

        totalHarga.textContent = rupiah(hargaTotal);
    }

    rows.forEach(row => {

        row.querySelector('.jumlah-input').addEventListener('input', function () {
            updateRow(row);
            updateTotal();
        });

        row.querySelector('.harga-input').addEventListener('input', function () {
            updateRow(row);
            updateTotal();
        });

        updateRow(row);
    });

    updateTotal();
});
</script>

@endsection
