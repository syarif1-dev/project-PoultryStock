
@extends('layouts.app')

@section('title', 'Supplier')

@section('content')

<style>
    .supplier-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
        gap: 15px;
    }

    .supplier-header h1 {
        margin: 0;
        font-size: 25px;
    }

    .supplier-desc {
        color: #7b8490;
        font-size: 13px;
        margin: 5px 0 20px;
    }

    .supplier-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        gap: 10px;
    }

    .supplier-search {
        display: flex;
        gap: 8px;
        width: 100%;
        max-width: 420px;
    }

    .supplier-search input {
        flex: 1;
        min-width: 0;
        padding: 10px 12px;
        border: 1px solid #d8dee5;
        border-radius: 6px;
        font-size: 13px;
    }

    .supplier-search button {
        padding: 9px 15px;
        border: none;
        border-radius: 6px;
        background: #edf2f5;
        color: #344054;
        cursor: pointer;
    }

    .supplier-card {
        background: white;
        border: 1px solid #e1e6eb;
        border-radius: 8px;
        padding: 12px;
        overflow: hidden;
    }

    .supplier-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .supplier-table th {
        background: #f4f6f8;
        color: #596574;
        font-weight: 600;
        text-align: left;
        padding: 13px 12px;
        border-bottom: 1px solid #e1e6eb;
    }

    .supplier-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #edf0f2;
        color: #303b49;
    }

    .supplier-table tr:last-child td {
        border-bottom: none;
    }

    .supplier-table tbody tr:hover {
        background: #f9fbfa;
    }

    .supplier-actions {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .supplier-actions a,
    .supplier-actions button {
        background: none;
        border: none;
        padding: 3px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .supplier-actions .edit-icon {
        color: #344054;
    }

    .supplier-actions .delete-icon {
        color: #dc5555;
    }

    .supplier-actions svg {
        width: 17px;
        height: 17px;
    }

    .supplier-empty {
        text-align: center;
        color: #89919b;
        padding: 25px !important;
    }

    @media(max-width: 700px) {
        .supplier-header {
            align-items: flex-start;
        }

        .supplier-toolbar {
            flex-wrap: wrap;
        }

        .supplier-table {
            min-width: 600px;
        }
    }
</style>

<div class="supplier-header">
    <h1>Supplier</h1>

    <a class="btn" href="{{ route('suppliers.create') }}">
        + Tambah Supplier
    </a>
</div>

<p class="supplier-desc">
    Kelola data supplier bahan baku PoultryStock.
</p>

<div class="supplier-card">

    <div class="supplier-toolbar">

        <div class="supplier-search">
            <input
                type="text"
                id="searchSupplier"
                placeholder="Cari nama, alamat, atau telepon..."
            >

            <button type="button" onclick="searchSupplier()">
                🔍 Cari
            </button>
        </div>

    </div>

    <div class="table-wrap">

        <table class="supplier-table" id="supplierTable">

            <thead>
                <tr>
                    <th>Nama Supplier</th>
                    <th>Alamat</th>
                    <th>No. Telepon</th>
                    <th style="width: 110px;">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($items as $item)

                <tr>
                    <td>{{ $item->nama_supplier ?? '-' }}</td>

                    <td>{{ $item->alamat ?? '-' }}</td>

                    <td>{{ $item->no_telepon ?? '-' }}</td>

                    <td>
                        <div class="supplier-actions">

                            <a
                                href="{{ route('suppliers.edit', $item) }}"
                                class="edit-icon"
                                title="Edit Supplier"
                            >
                                <svg viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 20h9"/>
                                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                </svg>
                            </a>

                            <form
                                method="POST"
                                action="{{ route('suppliers.destroy', $item) }}"
                                onsubmit="return confirm('Yakin ingin menghapus supplier ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="delete-icon"
                                    title="Hapus Supplier"
                                >
                                    <svg viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 6h18"/>
                                        <path d="M8 6V4h8v2"/>
                                        <path d="M19 6l-1 14H6L5 6"/>
                                        <path d="M10 11v5M14 11v5"/>
                                    </svg>
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="4" class="supplier-empty">
                        Belum ada data supplier.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div style="margin-top: 15px;">
        {{ $items->links() }}
    </div>

</div>

<script>
    function searchSupplier() {
        const keyword = document.getElementById('searchSupplier')
            .value.toLowerCase();

        const rows = document.querySelectorAll(
            '#supplierTable tbody tr'
        );

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();

            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    }

    document.getElementById('searchSupplier').addEventListener(
        'input',
        searchSupplier
    );
</script>

@endsection
