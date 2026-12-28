<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProduksiExport implements FromCollection, WithHeadings, WithMapping
{
    protected $produksi;

    public function __construct($produksi)
    {
        $this->produksi = $produksi;
    }

    public function collection(): Collection
    {
    return $this->produksi;
    }

    public function headings(): array
    {
        return [
            'Kode Produksi',
            'Tanggal',
            'Bahan (Kg)',
            'Hasil (Kg)',
            'Yield (%)',
        ];
    }

    public function map($produksi): array
    {
        return [
            $produksi->kode_produksi,
            $produksi->tanggal,
            $produksi->total_bahan_kg,
            $produksi->total_hasil_kg,
            $produksi->yield_persen,
        ];
    }
}

