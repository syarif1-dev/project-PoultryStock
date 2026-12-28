<?php
namespace App\Http\Controllers;
use App\Models\BahanBaku;
use Illuminate\Http\Request;
use App\Models\RiwayatAktivitas;

class BahanBakuController extends Controller
{
    public function index()
    {
        $items = BahanBaku::latest()->paginate(12);

        return view('bahan_baku.index', compact('items'));
    }

    public function create()
    {
        return view('bahan_baku.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_bahan' => 'required|string|max:100',
            'jenis_bahan' => 'required|in:ayam_hidup,pendukung',
            'satuan' => 'required|string|max:20',
            'keterangan' => 'nullable|string',
        ]);

        $data['stok_ekor'] = 0;
        $data['stok_kg'] = 0;

        $item = BahanBaku::create($data);

        RiwayatAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Menambahkan bahan baku ' . $item->nama_bahan,
        ]);

        return redirect()->route('bahan_baku.index')
            ->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function edit(BahanBaku $item)
    {
        return view('bahan_baku.edit', compact('item'));
    }

    public function update(Request $request, BahanBaku $item)
    {
        $data = $request->validate([
            'nama_bahan' => 'required|string|max:100',
            'jenis_bahan' => 'required|in:ayam_hidup,pendukung',
            'satuan' => 'required|string|max:20',
            'keterangan' => 'nullable|string',
        ]);

        $item->update($data);

        RiwayatAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Mengubah bahan baku ' . $item->nama_bahan,
        ]);

        return redirect()->route('bahan_baku.index')
            ->with('success', 'Bahan baku berhasil diperbarui.');
    }

    public function destroy(BahanBaku $item)
    {
        if (
            $item->detailPenerimaan()->exists() ||
            $item->pemakaianBahanBaku()->exists()
        ) {
            return back()->with(
                'error',
                'Bahan baku tidak dapat dihapus karena sudah digunakan dalam transaksi.'
            );
        }

        $nama = $item->nama_bahan;
        $item->delete();

        RiwayatAktivitas::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'Menghapus bahan baku ' . $nama,
        ]);

        return redirect()->route('bahan_baku.index')
            ->with('success', 'Bahan baku berhasil dihapus.');
    }
}

