<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Penerimaan;
use App\Models\DetailPenerimaan;
use App\Models\Supplier;
use App\Models\BahanBaku;
use App\Models\KematianAyam;
use App\Models\RiwayatAktivitas;

class PenerimaanController extends Controller
{
    public function index(Request $request)
    {
        $details = DetailPenerimaan::with([
            'bahanBaku',
            'penerimaan.supplier'
        ])
        ->when($request->filled('search'), function ($query) use ($request) {
            $keyword = $request->search;

            $query->where(function ($q) use ($keyword) {
                $q->whereHas('penerimaan', function ($p) use ($keyword) {
                    $p->where('kode_penerimaan', 'like', "%{$keyword}%")
                        ->orWhereHas('supplier', function ($s) use ($keyword) {
                            $s->where('nama_supplier', 'like', "%{$keyword}%");
                        });
                })
                ->orWhereHas('bahanBaku', function ($b) use ($keyword) {
                    $b->where('nama_bahan', 'like', "%{$keyword}%");
                });
            });
        })
        ->when($request->filled('tanggal'), function ($query) use ($request) {
            $query->whereHas('penerimaan', function ($p) use ($request) {
                $p->whereDate('tanggal', $request->tanggal);
            });
        })
        ->latest()
        ->paginate(15)
        ->withQueryString();

        return view('penerimaan.index', compact('details'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('nama_supplier')->get();
        $bahan = BahanBaku::orderBy('nama_bahan')->get();

        return view('penerimaan.create', compact('suppliers', 'bahan'));
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'tanggal' => 'required|date',
            'bahan_baku_id' => 'required|exists:bahan_baku,id',
            'jumlah_ekor' => 'nullable|integer|min:0',
            'jumlah_mati' => 'nullable|integer|min:0',
            'berat_kg' => 'nullable|numeric|min:0',
            'jumlah_satuan' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $b = BahanBaku::findOrFail($d['bahan_baku_id']);

        $jumlahEkor = (int) ($d['jumlah_ekor'] ?? 0);
        $jumlahMati = (int) ($d['jumlah_mati'] ?? 0);
        $beratKg = (float) ($d['berat_kg'] ?? 0);
        $jumlahSatuan = (float) ($d['jumlah_satuan'] ?? 0);

        // Validasi khusus ayam hidup
        if ($b->jenis_bahan === 'ayam_hidup') {

            if ($jumlahEkor <= 0) {
                return back()
                    ->withErrors([
                        'jumlah_ekor' => 'Jumlah ayam diterima wajib diisi.'
                    ])
                    ->withInput();
            }

            if ($beratKg <= 0) {
                return back()
                    ->withErrors([
                        'berat_kg' => 'Berat ayam layak produksi wajib diisi.'
                    ])
                    ->withInput();
            }

            if ($jumlahMati > $jumlahEkor) {
                return back()
                    ->withErrors([
                        'jumlah_mati' => 'Jumlah ayam mati tidak boleh melebihi jumlah ayam diterima.'
                    ])
                    ->withInput();
            }

        } else {

            // Validasi khusus bahan pendukung
            if ($jumlahSatuan <= 0) {
                return back()
                    ->withErrors([
                        'jumlah_satuan' => 'Jumlah bahan yang diterima wajib diisi.'
                    ])
                    ->withInput();
            }

            if ($jumlahMati > 0) {
                return back()
                    ->withErrors([
                        'jumlah_mati' => 'Jumlah ayam mati hanya berlaku untuk bahan baku ayam hidup.'
                    ])
                    ->withInput();
            }
        }

        DB::transaction(function () use (
            $d,
            $jumlahEkor,
            $jumlahMati,
            $beratKg,
            $jumlahSatuan,
            $b
        ) {

            $bahanBaku = BahanBaku::where('id', $b->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Buat data penerimaan
            $p = Penerimaan::create([
                'kode_penerimaan' => 'TRM-' . str_pad(Penerimaan::max('id') + 1, 3, '0', STR_PAD_LEFT),
                'supplier_id' => $d['supplier_id'],
                'user_id' => auth()->id(),
                'tanggal' => $d['tanggal'],
                'keterangan' => $d['keterangan'] ?? null,
            ]);

            // Simpan detail penerimaan
            $detail = DetailPenerimaan::create([
                'penerimaan_id' => $p->id,
                'bahan_baku_id' => $bahanBaku->id,
                'jumlah_ekor' => $bahanBaku->jenis_bahan === 'ayam_hidup'
                    ? $jumlahEkor : 0,
                'berat_kg' => $bahanBaku->jenis_bahan === 'ayam_hidup'
                    ? $beratKg : 0,
                'jumlah_satuan' => $bahanBaku->jenis_bahan === 'pendukung'
                    ? $jumlahSatuan : 0,
            ]);

            if ($bahanBaku->jenis_bahan === 'ayam_hidup') {

                // Stok ayam hidup setelah dikurangi kematian
                $ayamTersedia = $jumlahEkor - $jumlahMati;

                $bahanBaku->increment('stok_ekor', $ayamTersedia);
                $bahanBaku->increment('stok_kg', $beratKg);

                // Catat kematian ayam
                if ($jumlahMati > 0) {
                    KematianAyam::create([
                        'detail_penerimaan_id' => $detail->id,
                        'jumlah_mati' => $jumlahMati,
                        'tanggal_catat' => $d['tanggal'],
                        'keterangan' => 'Ayam mati saat penerimaan.',
                        'user_id' => auth()->id(),
                    ]);
                }

            } else {

                // Stok bahan pendukung
                $bahanBaku->increment('stok_satuan', $jumlahSatuan);
            }

            // Catat aktivitas
            RiwayatAktivitas::create([
                'user_id' => auth()->id(),
                'aktivitas' => 'Mencatat penerimaan ' . $p->kode_penerimaan,
            ]);
        });

        return redirect()
            ->route('penerimaan.index')
            ->with('success', 'Penerimaan berhasil dicatat dan stok diperbarui.');
    }
}
