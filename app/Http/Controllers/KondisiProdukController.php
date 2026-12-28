<?php

namespace App\Http\Controllers;

use App\Models\KondisiProduk;
use App\Models\HasilProduksi;
use App\Models\Produk;
use App\Models\StokProduk;
use App\Models\PengolahanUlang;
use App\Models\RiwayatAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KondisiProdukController extends Controller
{
    /**
     * Menampilkan data kondisi produk dan form pengolahan ulang.
     */
    public function index()
    {
        // Data tabel kondisi produk
        $items = KondisiProduk::with([
            'hasilProduksi.produk'
        ])
            ->latest()
            ->paginate(15);

        // Semua produk untuk pilihan produk tujuan
        $produk = Produk::orderBy('nama_produk')->get();

        // Semua produk rusak yang masih menunggu penanganan
        $produkMenunggu = KondisiProduk::with([
            'hasilProduksi.produk'
        ])
            ->where('status_penanganan', 'menunggu')
            ->where('kondisi', 'rusak')
            ->latest()
            ->get();

        return view('kondisi_produk.index', compact(
            'items',
            'produk',
            'produkMenunggu'
        ));
    }


    /**
     * Menampilkan form pencatatan produk rusak.
     */
    public function create()
    {
        $hasil = HasilProduksi::with('produk')->latest()->get();

        return view('kondisi_produk.create', compact('hasil'));
    }


    /**
     * Menyimpan pencatatan produk rusak.
     */
    public function store(Request $r)
    {
        $d = $r->validate([
            'hasil_produksi_id' => 'required|exists:hasil_produksi,id',
            'berat_produk_kg' => 'required|numeric|min:0.01',
            'kondisi' => 'required|in:rusak',
            'alasan' => 'nullable|string',
            'tanggal_catat' => 'required|date',
        ]);

        DB::transaction(function () use ($d) {

            $hasil = HasilProduksi::whereKey($d['hasil_produksi_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Menghitung total produk rusak yang sudah dicatat
            $tercatat = KondisiProduk::where(
                'hasil_produksi_id',
                $hasil->id
            )->sum('berat_produk_kg');

            // Memastikan berat rusak tidak melebihi hasil produksi
            if ($tercatat + $d['berat_produk_kg'] > $hasil->berat_hasil_kg) {
                throw ValidationException::withMessages([
                    'berat_produk_kg' =>
                        'Berat produk rusak melebihi sisa hasil produksi.'
                ]);
            }

            // Mengunci stok produk
            $stok = StokProduk::where('produk_id', $hasil->produk_id)
                ->lockForUpdate()
                ->first();

            if (!$stok || $stok->jumlah_kg < $d['berat_produk_kg']) {
                throw ValidationException::withMessages([
                    'berat_produk_kg' =>
                        'Stok produk tidak mencukupi.'
                ]);
            }

            // Menyimpan data produk rusak
            KondisiProduk::create($d + [
                'user_id' => auth()->id(),
            ]);

            // Mengurangi stok produk
            $stok->decrement('jumlah_kg', $d['berat_produk_kg']);

            // Mencatat aktivitas
            RiwayatAktivitas::create([
                'user_id' => auth()->id(),
                'aktivitas' => 'Mencatat produk rusak',
            ]);
        });

        return redirect()
            ->route('kondisi-produk.index')
            ->with('success', 'Produk rusak berhasil dicatat dan stok telah disesuaikan.');
    }


    /**
     * Menyimpan proses pengolahan ulang produk rusak.
     */
    public function reprocess(Request $r)
    {
        $d = $r->validate([
            'kondisi_produk_id' => 'required|exists:kondisi_produk,id',
            'produk_tujuan_id' => 'required|exists:produk,id',
            'berat_hasil_ulang_kg' => 'required|numeric|min:0.01',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($d) {

            // Mengunci data produk rusak
            $k = KondisiProduk::whereKey($d['kondisi_produk_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Memastikan produk masih menunggu penanganan
            if (
                $k->status_penanganan !== 'menunggu' ||
                $k->kondisi !== 'rusak'
            ) {
                throw ValidationException::withMessages([
                    'kondisi_produk_id' =>
                        'Produk ini sudah ditangani atau tidak dapat diolah ulang.'
                ]);
            }

            // Memastikan berat hasil tidak melebihi berat awal
            if ($d['berat_hasil_ulang_kg'] > $k->berat_produk_kg) {
                throw ValidationException::withMessages([
                    'berat_hasil_ulang_kg' =>
                        'Berat hasil olah ulang tidak boleh melebihi berat produk rusak.'
                ]);
            }

            // Menyimpan data pengolahan ulang
            PengolahanUlang::create([
                'kondisi_produk_id' => $k->id,
                'produk_tujuan_id' => $d['produk_tujuan_id'],
                'berat_awal_kg' => $k->berat_produk_kg,
                'berat_hasil_ulang_kg' => $d['berat_hasil_ulang_kg'],
                'tanggal' => $d['tanggal'],
                'keterangan' => $d['keterangan'] ?? null,
                'user_id' => auth()->id(),
            ]);

            // Mengubah status menjadi sudah diolah ulang
            $k->update([
                'status_penanganan' => 'diolah_ulang',
            ]);

            // Menambahkan stok produk tujuan
            $stok = StokProduk::firstOrCreate(
                ['produk_id' => $d['produk_tujuan_id']],
                ['jumlah_kg' => 0]
            );

            $stok->increment(
                'jumlah_kg',
                $d['berat_hasil_ulang_kg']
            );

            // Mencatat aktivitas
            RiwayatAktivitas::create([
                'user_id' => auth()->id(),
                'aktivitas' => 'Mengolah ulang produk rusak ID ' . $k->id,
            ]);
        });

        return redirect()
            ->route('kondisi-produk.index')
            ->with('success', 'Pengolahan ulang berhasil dicatat dan stok produk tujuan diperbarui.');
    }
}