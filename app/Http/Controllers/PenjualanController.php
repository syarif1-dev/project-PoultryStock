<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\StokProduk;
use App\Models\Produk;
use App\Models\Pelanggan;
use App\Models\RiwayatAktivitas;

class PenjualanController extends Controller
{
    // Menampilkan riwayat barang keluar
    public function index()
    {
        $items = Penjualan::with([
            'pelanggan',
            'user',
            'detailPenjualan.produk'
        ])
            ->latest()
            ->paginate(15);

        return view('penjualan.index', compact('items'));
    }

    // Menampilkan form barang keluar
    public function create()
    {
        $pelanggan = Pelanggan::where('is_active', true)
            ->orderBy('nama_perusahaan')
            ->get();

        $produk = Produk::orderBy('nama_produk')->get();

        $stok = StokProduk::with('produk')
            ->where('jumlah_kg', '>', 0)
            ->get();

        return view('penjualan.create', compact(
            'pelanggan',
            'produk',
            'stok'
        ));
    }

    // Menyimpan transaksi barang keluar
    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id' => 'nullable|exists:pelanggan,id',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.produk_id' => 'required|exists:produk,id',
            'items.*.jumlah_kg' => 'required|numeric|gt:0',
            'items.*.harga_per_kg' => 'required|numeric|gte:0',
        ]);

        DB::transaction(function () use ($data) {

            $totalHarga = 0;
            $detailItems = [];

            foreach ($data['items'] as $item) {

                $stok = StokProduk::where(
                    'produk_id',
                    $item['produk_id']
                )
                    ->lockForUpdate()
                    ->first();

                if (!$stok || $stok->jumlah_kg < $item['jumlah_kg']) {

                    $produk = Produk::find($item['produk_id']);

                    throw ValidationException::withMessages([
                        'items' => [
                            'Stok ' . ($produk->nama_produk ?? 'produk')
                            . ' tidak mencukupi.'
                        ]
                    ]);
                }

                $subtotal = $item['jumlah_kg'] * $item['harga_per_kg'];

                $totalHarga += $subtotal;

                $detailItems[] = [
                    'stok' => $stok,
                    'produk_id' => $item['produk_id'],
                    'jumlah_kg' => $item['jumlah_kg'],
                    'harga_per_kg' => $item['harga_per_kg'],
                    'subtotal' => $subtotal,
                ];
            }

            // Membuat transaksi penjualan
            $penjualan = Penjualan::create([
                'kode_penjualan' => 'BK-' . now()->format('YmdHis')
                    . '-' . strtoupper(Str::random(4)),
                'pelanggan_id' => $data['pelanggan_id'] ?? null,
                'user_id' => auth()->id(),
                'tanggal' => $data['tanggal'],
                'total_harga' => $totalHarga,
                'keterangan' => $data['keterangan'] ?? null,
            ]);

            // Menyimpan detail dan mengurangi stok
            foreach ($detailItems as $item) {

                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'produk_id' => $item['produk_id'],
                    'jumlah_kg' => $item['jumlah_kg'],
                    'harga_per_kg' => $item['harga_per_kg'],
                    'subtotal' => $item['subtotal'],
                ]);

                $item['stok']->decrement(
                    'jumlah_kg',
                    $item['jumlah_kg']
                );
            }

            // Mencatat aktivitas
            RiwayatAktivitas::create([
                'user_id' => auth()->id(),
                'aktivitas' => 'Mencatat barang keluar dengan kode '
                    . $penjualan->kode_penjualan,
            ]);
        });

        return redirect()->route('penjualan.index')
            ->with('success', 'Barang keluar berhasil dicatat.');
    }
}