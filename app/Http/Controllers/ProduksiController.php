<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Produksi;
use App\Models\BahanBaku;
use App\Models\Produk;
use App\Models\PemakaianBahanBaku;
use App\Models\HasilProduksi;
use App\Models\StokProduk;
use App\Models\RiwayatAktivitas;

class ProduksiController extends Controller
{
    public function index()
    {
        $items = Produksi::with('hasilProduksi.produk')
            ->latest()
            ->paginate(15);

        return view('produksi_data.index', compact('items'));
    }

    public function create()
    {
        $bahan = BahanBaku::all();
        $produk = Produk::all();

        return view('produksi_data.create', compact('bahan', 'produk'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => 'required|date',

            'bahan_baku_id' => 'required|exists:bahan_baku,id',
            'jumlah_ekor' => 'required|integer|min:1',
            'berat_bahan_kg' => 'required|numeric|min:0.01',

            'produk_id' => 'required|array|min:1',
            'produk_id.*' => 'required|distinct|exists:produk,id',

            'berat_hasil_kg' => 'required|array|min:1',
            'berat_hasil_kg.*' => 'required|numeric|min:0.01',

            'target_produksi_kg' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        if (count($data['produk_id']) !== count($data['berat_hasil_kg'])) {
            throw ValidationException::withMessages([
                'produk_id' => 'Jumlah jenis produk dan berat hasil produksi tidak sesuai.',
            ]);
        }

        DB::transaction(function () use ($data) {

            $bahan = BahanBaku::whereKey($data['bahan_baku_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Memeriksa ketersediaan stok ekor
            if ($bahan->stok_ekor < $data['jumlah_ekor']) {
                throw ValidationException::withMessages([
                    'jumlah_ekor' => 'Stok ayam dalam satuan ekor tidak mencukupi.',
                ]);
            }

            // Memeriksa ketersediaan stok kg
            if ($bahan->stok_kg < $data['berat_bahan_kg']) {
                throw ValidationException::withMessages([
                    'berat_bahan_kg' => 'Stok bahan baku dalam kg tidak mencukupi.',
                ]);
            }

            $totalHasil = array_sum($data['berat_hasil_kg']);
            $totalBahan = $data['berat_bahan_kg'];

            $yield = ($totalHasil / $totalBahan) * 100;

            // Membuat data produksi
            $produksi = Produksi::create([
                'kode_produksi' => 'PRD-' . now()->format('YmdHis'),
                'user_id' => auth()->id(),
                'tanggal' => $data['tanggal'],
                'target_produksi_kg' => $data['target_produksi_kg'] ?? 0,
                'total_bahan_kg' => $totalBahan,
                'total_hasil_kg' => $totalHasil,
                'yield_persen' => round($yield, 2),
                'keterangan' => $data['keterangan'] ?? null,
            ]);

            // Mencatat pemakaian bahan baku
            PemakaianBahanBaku::create([
                'produksi_id' => $produksi->id,
                'bahan_baku_id' => $bahan->id,
                'berat_kg' => $totalBahan,
            ]);

            // Mengurangi stok ekor dan kg sekaligus
            $bahan->decrement('stok_ekor', $data['jumlah_ekor']);
            $bahan->decrement('stok_kg', $totalBahan);

            // Menyimpan semua jenis hasil produksi
            foreach ($data['produk_id'] as $index => $produkId) {

                $beratHasil = $data['berat_hasil_kg'][$index];

                HasilProduksi::create([
                    'produksi_id' => $produksi->id,
                    'produk_id' => $produkId,
                    'berat_hasil_kg' => $beratHasil,
                ]);

                $stok = StokProduk::firstOrCreate(
                    ['produk_id' => $produkId],
                    ['jumlah_kg' => 0]
                );

                $stok->increment('jumlah_kg', $beratHasil);
            }

            RiwayatAktivitas::create([
                'user_id' => auth()->id(),
                'aktivitas' => 'Mencatat produksi ' . $produksi->kode_produksi,
            ]);
        });

        return redirect()->route('produksi-data.index')
            ->with('success', 'Produksi berhasil dicatat. Stok ayam dan stok produk telah diperbarui.');
    }
}
